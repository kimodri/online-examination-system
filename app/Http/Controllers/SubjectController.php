<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ChecksOwnership;
use App\Support\ExamStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SubjectController extends Controller
{
    use ChecksOwnership;

    public function viewCreateSubject(){
        Log::info('GET: Create Subject Called');
        return view('subjects.create');
    }

    public function submitCreateSubject(Request $request){
        Log::info('POST: Create Subject Submitted');

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        // Generate a system-wide unique 6-char uppercase alphanumeric code.
        // The loop guards against the rare collision; the UNIQUE column is the backstop.
        do {
            $code = Str::upper(Str::random(6));
        } while (DB::table('subjects')->where('class_code', $code)->exists());

        DB::table('subjects')->insert([
            'creator_id'  => Auth::id(),
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'class_code'  => $code,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        Log::info('POST: Subject successfully inserted to DB');

        return redirect()->route('creator.dashboard')
            ->with('status', "Subject created. Class code: {$code}");
    }

    public function viewSubject($subjectId){
        Log::info('GET: View Subject Called');

        $subject = $this->findOwnedSubject($subjectId);

        // Question bank (exclude soft-deleted) with a choice count per question.
        $questions = DB::table('questions')
            ->where('subject_id', $subject->id)
            ->whereNull('deleted_at')
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($question) {
                $question->choice_count = DB::table('question_choices')
                    ->where('question_id', $question->id)
                    ->count();
                return $question;
            });

        // Exams under this subject with a question count each.
        $exams = DB::table('exams')
            ->where('subject_id', $subject->id)
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($exam) {
                $exam->question_count = DB::table('exam_questions')
                    ->where('exam_id', $exam->id)
                    ->count();
                $exam->display_status = ExamStatus::for($exam);
                return $exam;
            });

        return view('subjects.show', compact('subject', 'questions', 'exams'));
    }
}
