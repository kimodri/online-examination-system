<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ChecksOwnership;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class ExamController extends Controller
{
    use ChecksOwnership;

    // This route is used by the sidebar and must exist for the exams list page.
    public function viewAllExams()
    {
        Log::info('GET: View All Exams Called');

        $exams = DB::table('exams')
            ->join('subjects', 'subjects.id', '=', 'exams.subject_id')
            ->where('exams.creator_id', Auth::id())
            ->orderByDesc('exams.created_at')
            ->select(
                'exams.id',
                'exams.subject_id',
                'exams.title',
                'exams.duration_minutes',
                'exams.starts_at',
                'exams.ends_at',
                'exams.status',
                'subjects.name as subject_name'
            )
            ->get()
            ->map(function ($exam) {
                $exam->question_count = DB::table('exam_questions')
                    ->where('exam_id', $exam->id)
                    ->count();

                $exam->datetime = $exam->starts_at
                    ? Carbon::parse($exam->starts_at)->format('M d, Y · h:i A')
                    : 'TBA';

                $exam->display_status = \App\Support\ExamStatus::for($exam);

                return $exam;
            });

        $subjects = DB::table('subjects')
            ->where('creator_id', Auth::id())
            ->orderBy('name')
            ->get();

        return view('exams.index', compact('exams', 'subjects'));
    }

    // FIX: opens an existing exam in the editor instead of sending the user to a new-exam flow.
    public function viewEditExam(Request $request, $examId)
    {
        $exam = $this->findOwnedExam($examId);
        $subject = $this->findOwnedSubject($exam->subject_id);

        $exam->duration = $exam->duration_minutes;
        $exam->starts_date = $exam->starts_at ? Carbon::parse($exam->starts_at)->toDateString() : null;
        $exam->starts_time = $exam->starts_at ? Carbon::parse($exam->starts_at)->format('H:i') : null;
        $exam->ends_date = $exam->ends_at ? Carbon::parse($exam->ends_at)->toDateString() : null;
        $exam->ends_time = $exam->ends_at ? Carbon::parse($exam->ends_at)->format('H:i') : null;

        $questionIds = [];
        if ($request->has('random_count') && $request->input('random_count') > 0) {
            $randomCount = (int) $request->input('random_count');
            $questionIds = DB::table('questions')
                ->where('subject_id', $subject->id)
                ->whereNull('deleted_at')
                ->inRandomOrder()
                ->limit($randomCount)
                ->pluck('id')
                ->all();
        } elseif ($request->has('question_ids')) {
            $questionIds = (array) $request->input('question_ids', []);
        } else {
            $questionIds = DB::table('exam_questions')
                ->where('exam_id', $exam->id)
                ->orderBy('sort_order')
                ->pluck('question_id')
                ->all();
        }

        $questions = [];
        if (!empty($questionIds)) {
            $questions = DB::table('questions')
                ->where('subject_id', $subject->id)
                ->whereNull('deleted_at')
                ->whereIn('id', $questionIds)
                ->get()
                ->map(function ($question) {
                    $question->prompt = $question->question_text;
                    $choices = DB::table('question_choices')
                        ->where('question_id', $question->id)
                        ->orderBy('id')
                        ->get();
                    $question->choices = collect(['A', 'B', 'C', 'D'])
                        ->mapWithKeys(function ($letter, $index) use ($choices) {
                            return [$letter => $choices[$index]->choice_text ?? ''];
                        })
                        ->all();
                    $correctIndex = $choices->search(fn ($choice) => (bool) $choice->is_correct);
                    $question->correct_choice = $correctIndex !== false ? ['A', 'B', 'C', 'D'][$correctIndex] : 'A';
                    return $question;
                })
                ->sortBy(function ($question) use ($questionIds) {
                    return array_search($question->id, $questionIds);
                })
                ->values();
        }

        return view('exams.create', compact('subject', 'exam', 'questions'));
    }

    public function viewCreateExam(Request $request, $subjectId){
        $subject = $this->findOwnedSubject($subjectId);

        $questionIds = [];
        if ($request->has('random_count') && $request->input('random_count') > 0) {
            $randomCount = (int) $request->input('random_count');
            $questionIds = DB::table('questions')
                ->where('subject_id', $subject->id)
                ->whereNull('deleted_at')
                ->inRandomOrder()
                ->limit($randomCount)
                ->pluck('id')
                ->all();
        } elseif ($request->has('question_ids')) {
            $questionIds = (array) $request->input('question_ids', []);
        }

        $questions = [];
        if (!empty($questionIds)) {
            $questions = DB::table('questions')
                ->where('subject_id', $subject->id)
                ->whereNull('deleted_at')
                ->whereIn('id', $questionIds)
                ->get()
                ->map(function ($question) {
                    $question->prompt = $question->question_text;
                    $choices = DB::table('question_choices')
                        ->where('question_id', $question->id)
                        ->orderBy('id')
                        ->get();
                    $question->choices = collect(['A', 'B', 'C', 'D'])
                        ->mapWithKeys(function ($letter, $index) use ($choices) {
                            return [$letter => $choices[$index]->choice_text ?? ''];
                        })
                        ->all();
                    $correctIndex = $choices->search(fn ($choice) => (bool) $choice->is_correct);
                    $question->correct_choice = $correctIndex !== false ? ['A', 'B', 'C', 'D'][$correctIndex] : 'A';
                    return $question;
                })
                ->sortBy(function ($question) use ($questionIds) {
                    return array_search($question->id, $questionIds);
                })
                ->values();
        }

        return view('exams.create', compact('subject', 'questions'));
    }

    public function submitCreateExam(Request $request, $subjectId){
        Log::info('POST: Create Exam Submitted');

        $subject = $this->findOwnedSubject($subjectId);

        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'starts_date'  => 'nullable|date',
            'starts_time'  => 'nullable',
            'ends_date'    => 'nullable|date',
            'ends_time'    => 'nullable',
            'duration'     => 'required|integer|min:1',
            'instructions' => 'nullable|string',
            'question_ids'   => 'array',
            'question_ids.*' => 'integer',
        ]);

        $startsAt = null;
        if (!empty($validated['starts_date'])) {
            $startsAt = Carbon::parse($validated['starts_date'] . ' ' . ($validated['starts_time'] ?? '00:00'));
        }

        $endsAt = null;
        if (!empty($validated['ends_date'])) {
            $endsAt = Carbon::parse($validated['ends_date'] . ' ' . ($validated['ends_time'] ?? '23:59'));
        }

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
            'duration_minutes' => $validated['duration'],
            'starts_at'        => $startsAt,
            'ends_at'          => $endsAt,
            'status'           => $status,
            'instructions'     => $validated['instructions'] ?? null,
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

    // FIX: update an existing exam when the creator opens the editor from an exam row.
    public function submitEditExam(Request $request, $examId)
    {
        Log::info('POST: Edit Exam Submitted');

        $exam = $this->findOwnedExam($examId);

        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'starts_date'  => 'nullable|date',
            'starts_time'  => 'nullable',
            'ends_date'    => 'nullable|date',
            'ends_time'    => 'nullable',
            'duration'     => 'required|integer|min:1',
            'instructions' => 'nullable|string',
            'question_ids'   => 'array',
            'question_ids.*' => 'integer',
        ]);

        $startsAt = null;
        if (!empty($validated['starts_date'])) {
            $startsAt = Carbon::parse($validated['starts_date'] . ' ' . ($validated['starts_time'] ?? '00:00'));
        }

        $endsAt = null;
        if (!empty($validated['ends_date'])) {
            $endsAt = Carbon::parse($validated['ends_date'] . ' ' . ($validated['ends_time'] ?? '23:59'));
        }

        $action = $request->input('action');
        $status = $action === 'publish' ? 'published' : ($action === 'draft' ? 'draft' : $exam->status);

        $selectedIds = $request->input('question_ids', []);
        $validIds = DB::table('questions')
            ->where('subject_id', $exam->subject_id)
            ->whereNull('deleted_at')
            ->whereIn('id', $selectedIds ?: [0])
            ->pluck('id')
            ->all();

        if ($status === 'published' && count($validIds) < 1) {
            throw ValidationException::withMessages([
                'question_ids' => 'An exam needs at least one question before it can be published.',
            ]);
        }

        DB::table('exams')->where('id', $exam->id)->update([
            'title'            => $validated['title'],
            'duration_minutes' => $validated['duration'],
            'starts_at'        => $startsAt,
            'ends_at'          => $endsAt,
            'status'           => $status,
            'instructions'     => $validated['instructions'] ?? null,
            'updated_at'       => now(),
        ]);

        // Sync exam questions
        DB::table('exam_questions')->where('exam_id', $exam->id)->delete();
        $sortOrder = 0;
        foreach ($validIds as $questionId) {
            DB::table('exam_questions')->insert([
                'exam_id'     => $exam->id,
                'question_id' => $questionId,
                'sort_order'  => $sortOrder++,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }

        return redirect()->route('exam.viewPreviewExam', $exam->id)
            ->with('status', $status === 'published' ? 'Exam published.' : 'Exam saved as draft.');
    }

    public function viewPreviewExam($examId){
        $exam = $this->findOwnedExam($examId);
        
        $subject = DB::table('subjects')->find($exam->subject_id);
        $exam->subject_name = $subject ? $subject->name : '';
        $exam->display_status = \App\Support\ExamStatus::for($exam);

        // Ordered questions for this exam with their choices.
        $questions = DB::table('exam_questions')
            ->join('questions', 'questions.id', '=', 'exam_questions.question_id')
            ->where('exam_questions.exam_id', $exam->id)
            ->orderBy('exam_questions.sort_order')
            ->select('questions.id', 'questions.question_text')
            ->get()
            ->map(function ($question) {
                $question->prompt = $question->question_text;
                $choices = DB::table('question_choices')
                    ->where('question_id', $question->id)
                    ->orderBy('id')
                    ->get();
                $question->choices = collect(['A', 'B', 'C', 'D'])
                    ->mapWithKeys(function ($letter, $index) use ($choices) {
                        return [$letter => $choices[$index]->choice_text ?? ''];
                    })
                    ->all();
                $correctIndex = $choices->search(fn ($choice) => (bool) $choice->is_correct);
                $question->correct_choice = $correctIndex !== false ? ['A', 'B', 'C', 'D'][$correctIndex] : 'A';
                return $question;
            });

        return view('exams.preview', compact('exam', 'questions'));
    }

    public function viewExamResults($examId){
        $exam = $this->findOwnedExam($examId);

        $subject = DB::table('subjects')->find($exam->subject_id);
        $exam->subject_name = $subject ? $subject->name : '';
        $exam->display_status = \App\Support\ExamStatus::for($exam);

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
                'users.email',
                'exam_attempts.score',
                'exam_attempts.total_questions',
                'exam_attempts.submitted_at'
            )
            ->get();

        $studentResults = $attempts->map(function ($attempt) {
            $total = $attempt->total_questions ?: 1;
            $pct = round(($attempt->score / $total) * 100);
            
            $result = new \stdClass();
            $result->name = $attempt->name;
            $result->email = $attempt->email;
            $result->score = $attempt->score . '/' . $attempt->total_questions;
            $result->percentage = $pct;
            $result->status = $pct >= 50 ? 'pass' : 'fail';
            $result->submitted_at = $attempt->submitted_at 
                ? Carbon::parse($attempt->submitted_at)->format('M d, Y · h:i A') 
                : 'N/A';
            return $result;
        });

        // Enrolled count
        $totalStudents = DB::table('enrollments')
            ->where('subject_id', $exam->subject_id)
            ->count();

        $submissionsCount = $attempts->count();
        $percentages = $studentResults->pluck('percentage');

        $summary = [
            'average' => $percentages->isEmpty() ? 0 : round($percentages->avg()),
            'highest' => $percentages->isEmpty() ? 0 : $percentages->max(),
            'lowest' => $percentages->isEmpty() ? 0 : $percentages->min(),
            'submissions' => $submissionsCount,
            'total_students' => max($totalStudents, $submissionsCount),
        ];

        // Question breakdown
        $questions = DB::table('exam_questions')
            ->join('questions', 'questions.id', '=', 'exam_questions.question_id')
            ->where('exam_questions.exam_id', $exam->id)
            ->orderBy('exam_questions.sort_order')
            ->select('questions.id', 'questions.question_text')
            ->get();

        $questionBreakdown = $questions->map(function ($q) use ($exam) {
            $attemptIds = DB::table('exam_attempts')
                ->where('exam_id', $exam->id)
                ->whereIn('status', ['submitted', 'graded'])
                ->pluck('id')
                ->all();

            $totalCount = 0;
            $correctCount = 0;

            if (!empty($attemptIds)) {
                $totalCount = DB::table('attempt_answers')
                    ->whereIn('attempt_id', $attemptIds)
                    ->where('question_id', $q->id)
                    ->count();

                $correctCount = DB::table('attempt_answers')
                    ->whereIn('attempt_id', $attemptIds)
                    ->where('question_id', $q->id)
                    ->where('is_correct', true)
                    ->count();
            }

            $pct = $totalCount > 0 ? round(($correctCount / $totalCount) * 100) : 0;

            $breakdown = new \stdClass();
            $breakdown->prompt = $q->question_text;
            $breakdown->correct_count = $correctCount;
            $breakdown->total_count = $totalCount;
            $breakdown->percent_correct = $pct;

            return $breakdown;
        });

        return view('exams.results', compact('exam', 'summary', 'studentResults', 'questionBreakdown'));
    }

    public function submitDeleteExam($examId)
    {
        Log::info('POST: Delete Exam Submitted');

        $exam = $this->findOwnedExam($examId);

        DB::table('exams')->where('id', $exam->id)->delete();

        return redirect()->route('subject.viewSubject', $exam->subject_id)
            ->with('status', 'Exam deleted.');
    }
}
