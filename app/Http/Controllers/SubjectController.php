<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ChecksOwnership;
use App\Support\ExamStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SubjectController extends Controller
{
    use ChecksOwnership;

    // This route is used by the sidebar and subject pages.
    public function viewAllSubjects()
    {
        Log::info('GET: View All Subjects Called');

        $subjects = DB::table('subjects')
            ->where('creator_id', Auth::id())
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($subject) {
                $subject->enrolled_count = DB::table('enrollments')
                    ->where('subject_id', $subject->id)
                    ->count();

                return $subject;
            });

        return view('subjects.index', compact('subjects'));
    }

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
                $question->prompt = $question->question_text;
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
                $exam->datetime = $exam->starts_at
                    ? Carbon::parse($exam->starts_at)->format('M d, Y · h:i A')
                    : 'TBA';
                $exam->meta = $exam->duration_minutes . ' min · ' . $exam->question_count . ' Questions';

                $scored = DB::table('exam_attempts')
                    ->where('exam_id', $exam->id)
                    ->whereIn('status', ['submitted', 'graded'])
                    ->whereNotNull('score')
                    ->get();
                if ($scored->isEmpty()) {
                    $exam->average_score = '—';
                } else {
                    $percentages = $scored->map(function ($attempt) {
                        return ($attempt->score / ($attempt->total_questions ?: 1)) * 100;
                    });
                    $exam->average_score = round($percentages->avg(), 1) . '%';
                }

                return $exam;
            });

        $stats = [
            'question_count' => $questions->count(),
            'exam_count'     => $exams->count(),
            'student_count'  => DB::table('enrollments')->where('subject_id', $subject->id)->count(),
        ];

        return view('subjects.show', compact('subject', 'questions', 'exams', 'stats'));
    }

    // Powers the enrolled students page and the enroll form.
    public function viewEnrolledStudents(Request $request, $subjectId)
    {
        $subject = $this->findOwnedSubject($subjectId);

        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'email' => 'required|email',
            ]);

            $student = DB::table('users')
                ->where('email', $validated['email'])
                ->where('role', 'taker')
                ->first();

            if ($student === null) {
                return back()->withErrors(['email' => 'No taker account exists for that email address.'])->withInput();
            }

            DB::table('enrollments')->updateOrInsert(
                ['subject_id' => $subject->id, 'taker_id' => $student->id],
                ['enrolled_at' => now(), 'updated_at' => now(), 'created_at' => now()]
            );

            return back()->with('status', 'Student enrolled successfully.');
        }

        $students = DB::table('enrollments')
            ->join('users', 'users.id', '=', 'enrollments.taker_id')
            ->where('enrollments.subject_id', $subject->id)
            ->orderBy('users.name')
            ->select('users.id', 'users.name', 'users.email', 'enrollments.enrolled_at')
            ->get()
            ->map(function ($student) use ($subject) {
                $student->exams_total = DB::table('exams')
                    ->where('subject_id', $subject->id)
                    ->count();

                $student->exams_taken = DB::table('exam_attempts')
                    ->join('exams', 'exams.id', '=', 'exam_attempts.exam_id')
                    ->where('exams.subject_id', $subject->id)
                    ->where('exam_attempts.taker_id', $student->id)
                    ->count();

                $student->missing_exams = max(0, $student->exams_total - $student->exams_taken);

                $student->overall_avg = DB::table('exam_attempts')
                    ->join('exams', 'exams.id', '=', 'exam_attempts.exam_id')
                    ->where('exams.subject_id', $subject->id)
                    ->where('exam_attempts.taker_id', $student->id)
                    ->whereNotNull('exam_attempts.score')
                    ->avg('exam_attempts.score');

                $student->overall_avg = $student->overall_avg !== null ? round($student->overall_avg, 1) : 0;

                return $student;
            });

        return view('subjects.students', compact('subject', 'students'));
    }

    public function deleteStudent($subjectId, $studentId)
    {
        Log::info('POST: Delete Student Enrollment Submitted');

        $subject = $this->findOwnedSubject($subjectId);

        DB::table('enrollments')
            ->where('subject_id', $subject->id)
            ->where('taker_id', $studentId)
            ->delete();

        return back()->with('status', 'Student unenrolled successfully.');
    }

    public function viewEditSubject($subjectId)
    {
        Log::info('GET: Edit Subject Called');
        $subject = $this->findOwnedSubject($subjectId);
        return view('subjects.create', compact('subject'));
    }

    public function submitEditSubject(Request $request, $subjectId)
    {
        Log::info('POST: Edit Subject Submitted');
        $subject = $this->findOwnedSubject($subjectId);

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        DB::table('subjects')->where('id', $subject->id)->update([
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'updated_at'  => now(),
        ]);

        return redirect()->route('subject.viewSubject', $subject->id)
            ->with('status', 'Subject updated successfully.');
    }

    public function submitBatchDeleteSubjects(Request $request)
    {
        Log::info('POST: Batch Delete Subjects Submitted');

        $validated = $request->validate([
            'subject_ids' => 'required|array',
            'subject_ids.*' => 'integer',
        ]);

        $subjectIds = $validated['subject_ids'];

        // Get subjects owned by current user to delete.
        $ownedSubjects = DB::table('subjects')
            ->where('creator_id', Auth::id())
            ->whereIn('id', $subjectIds)
            ->get();

        if ($ownedSubjects->isEmpty()) {
            return back()->withErrors(['subject_ids' => 'No valid subjects selected or you do not have permission to delete them.']);
        }

        $ownedSubjectIds = $ownedSubjects->pluck('id')->toArray();

        // Perform the deletion. Due to cascade constraints, related data will be deleted automatically.
        DB::table('subjects')
            ->whereIn('id', $ownedSubjectIds)
            ->delete();

        Log::info('POST: Batch Delete Subjects successfully completed for IDs: ' . implode(', ', $ownedSubjectIds));

        $count = count($ownedSubjectIds);
        return redirect()->route('subject.viewAllSubjects')
            ->with('status', "Successfully deleted {$count} subject(s).");
    }
}
