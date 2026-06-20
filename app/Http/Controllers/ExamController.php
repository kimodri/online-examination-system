<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ChecksOwnership;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class ExamController extends Controller
{
    use ChecksOwnership;

    public function viewCreateExam($subjectId){
        $subject = $this->findOwnedSubject($subjectId);

        // Only non-deleted bank questions can be picked.
        $questions = DB::table('questions')
            ->where('subject_id', $subject->id)
            ->whereNull('deleted_at')
            ->orderByDesc('created_at')
            ->get();

        return view('exams.create', compact('subject', 'questions'));
    }

    public function submitCreateExam(Request $request, $subjectId){
        Log::info('POST: Create Exam Submitted');

        $subject = $this->findOwnedSubject($subjectId);

        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'duration_minutes' => 'required|integer|min:1',
            'starts_at'        => 'nullable|date',
            'ends_at'          => 'nullable|date|after_or_equal:starts_at',
            'question_ids'     => 'array',
            'question_ids.*'   => 'integer',
        ]);

        // Publishing requires at least one question; drafts may be empty.
        $publishing = $request->input('action') === 'publish';
        $status = $publishing ? 'published' : 'draft';

        // Keep only ids that belong to this subject and are not soft-deleted.
        $selectedIds = $request->input('question_ids', []);
        $validIds = DB::table('questions')
            ->where('subject_id', $subject->id)
            ->whereNull('deleted_at')
            ->whereIn('id', $selectedIds ?: [0])
            ->pluck('id')
            ->all();

        if ($publishing && count($validIds) < 1) {
            throw ValidationException::withMessages([
                'question_ids' => 'An exam needs at least one question before it can be published.',
            ]);
        }

        $examId = DB::table('exams')->insertGetId([
            'subject_id'       => $subject->id,
            'creator_id'       => Auth::id(),
            'title'            => $validated['title'],
            'duration_minutes' => $validated['duration_minutes'],
            'starts_at'        => $validated['starts_at'] ?? null,
            'ends_at'          => $validated['ends_at'] ?? null,
            'status'           => $status,
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        $sortOrder = 0;
        foreach ($validIds as $questionId) {
            DB::table('exam_questions')->insert([
                'exam_id'     => $examId,
                'question_id' => $questionId,
                'sort_order'  => $sortOrder++,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }

        return redirect()->route('subject.viewSubject', $subject->id)
            ->with('status', $publishing ? 'Exam published.' : 'Exam saved as draft.');
    }

    public function viewPreviewExam($examId){
        $exam = $this->findOwnedExam($examId);

        // Ordered questions for this exam with their choices.
        // Correct answers are deliberately NOT exposed to the preview view.
        $questions = DB::table('exam_questions')
            ->join('questions', 'questions.id', '=', 'exam_questions.question_id')
            ->where('exam_questions.exam_id', $exam->id)
            ->orderBy('exam_questions.sort_order')
            ->select('questions.id', 'questions.question_text')
            ->get()
            ->map(function ($question) {
                $question->choices = DB::table('question_choices')
                    ->where('question_id', $question->id)
                    ->orderBy('id')
                    ->pluck('choice_text');
                return $question;
            });

        return view('exams.preview', compact('exam', 'questions'));
    }

    public function viewExamResults($examId){
        $exam = $this->findOwnedExam($examId);

        // Completed attempts with the Taker's name, best score first.
        $attempts = DB::table('exam_attempts')
            ->join('users', 'users.id', '=', 'exam_attempts.taker_id')
            ->where('exam_attempts.exam_id', $exam->id)
            ->whereIn('exam_attempts.status', ['submitted', 'graded'])
            ->orderByDesc('exam_attempts.score')
            ->select(
                'exam_attempts.id',
                'exam_attempts.taker_id',
                'users.name',
                'exam_attempts.score',
                'exam_attempts.total_questions',
                'exam_attempts.submitted_at'
            )
            ->get()
            ->map(function ($attempt) {
                // Per-question breakdown: selected vs correct answer, with correctness.
                $attempt->breakdown = DB::table('attempt_answers as aa')
                    ->join('questions as q', 'q.id', '=', 'aa.question_id')
                    ->leftJoin('question_choices as sc', 'sc.id', '=', 'aa.selected_choice_id')
                    ->leftJoin('question_choices as cc', function ($join) {
                        $join->on('cc.question_id', '=', 'q.id')->where('cc.is_correct', '=', true);
                    })
                    ->where('aa.attempt_id', $attempt->id)
                    ->select(
                        'q.question_text',
                        'aa.is_correct',
                        'sc.choice_text as selected_text',
                        'cc.choice_text as correct_text'
                    )
                    ->get();
                return $attempt;
            });

        // Stats over attempts that have a numeric score. Recomputed on each load.
        $scored = $attempts->whereNotNull('score');
        $stats = $scored->isEmpty() ? null : [
            'count'   => $scored->count(),
            'average' => round($scored->avg('score'), 2),
            'highest' => $scored->max('score'),
            'lowest'  => $scored->min('score'),
        ];

        return view('exams.results', compact('exam', 'attempts', 'stats'));
    }
}
