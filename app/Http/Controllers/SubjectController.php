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

        $exists = DB::table('subjects')->where('name', $request->input('name'))->exists();
        if ($exists) {
            return back()->with('alert', 'A class with this name already exists. Class names must be unique!')->withInput();
        }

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
        // Ensure subject ID is passed to the view for routing links
        $subjectId = $subjectId;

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
                $starts = $exam->starts_at ? Carbon::parse($exam->starts_at) : null;
                $ends = $exam->ends_at ? Carbon::parse($exam->ends_at) : null;
                if ($starts && $ends) {
                    if ($starts->format('Y-m-d') === $ends->format('Y-m-d')) {
                        $exam->datetime = $starts->format('M d, Y');
                    } else {
                        $exam->datetime = $starts->format('M d, Y') . ' – ' . $ends->format('M d, Y');
                    }
                } elseif ($starts) {
                    $exam->datetime = $starts->format('M d, Y') . ' – TBA';
                } elseif ($ends) {
                    $exam->datetime = 'TBA – ' . $ends->format('M d, Y');
                } else {
                    $exam->datetime = 'TBA';
                }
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

                $attempts = DB::table('exam_attempts')
                    ->join('exams', 'exams.id', '=', 'exam_attempts.exam_id')
                    ->where('exams.subject_id', $subject->id)
                    ->where('exam_attempts.taker_id', $student->id)
                    ->whereNotNull('exam_attempts.score')
                    ->select('exam_attempts.score', 'exam_attempts.total_questions')
                    ->get();

                if ($attempts->isEmpty()) {
                    $student->overall_avg = 0;
                } else {
                    $percentages = $attempts->map(function ($attempt) {
                        $total = $attempt->total_questions > 0 ? $attempt->total_questions : 1;
                        return ($attempt->score / $total) * 100;
                    });
                    $student->overall_avg = round($percentages->avg(), 1);
                }

                return $student;
            });

        return view('subjects.show', compact('subject', 'questions', 'exams', 'stats', 'subjectId', 'students'));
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

                $attempts = DB::table('exam_attempts')
                    ->join('exams', 'exams.id', '=', 'exam_attempts.exam_id')
                    ->where('exams.subject_id', $subject->id)
                    ->where('exam_attempts.taker_id', $student->id)
                    ->whereNotNull('exam_attempts.score')
                    ->select('exam_attempts.score', 'exam_attempts.total_questions')
                    ->get();

                if ($attempts->isEmpty()) {
                    $student->overall_avg = 0;
                } else {
                    $percentages = $attempts->map(function ($attempt) {
                        $total = $attempt->total_questions > 0 ? $attempt->total_questions : 1;
                        return ($attempt->score / $total) * 100;
                    });
                    $student->overall_avg = round($percentages->avg(), 1);
                }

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

        $exists = DB::table('subjects')
            ->where('name', $request->input('name'))
            ->where('id', '!=', $subject->id)
            ->exists();
        if ($exists) {
            return back()->with('alert', 'A class with this name already exists. Class names must be unique!')->withInput();
        }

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

    public function takerIndex()
    {
        $subjects = DB::table('enrollments')
            ->join('subjects', 'subjects.id', '=', 'enrollments.subject_id')
            ->join('users', 'users.id', '=', 'subjects.creator_id')
            ->where('enrollments.taker_id', Auth::id())
            ->select('subjects.id', 'subjects.name', 'subjects.class_code as code', 'users.name as creator_name')
            ->get();

        return view('subjects.taker-index', compact('subjects'));
    }

    public function takerJoin(Request $request)
    {
        $request->validate([
            'class_code' => 'required|string',
        ]);

        $subject = DB::table('subjects')
            ->where('class_code', strtoupper($request->input('class_code')))
            ->first();

        if (!$subject) {
            return back()->withErrors(['class_code' => 'No class exists with that code.'])->withInput();
        }

        $alreadyEnrolled = DB::table('enrollments')
            ->where('subject_id', $subject->id)
            ->where('taker_id', Auth::id())
            ->exists();

        if ($alreadyEnrolled) {
            return back()->with('already_enrolled', [
                'name' => $subject->name
            ])->withInput();
        }

        DB::table('enrollments')->updateOrInsert(
            ['subject_id' => $subject->id, 'taker_id' => Auth::id()],
            ['enrolled_at' => now(), 'created_at' => now(), 'updated_at' => now()]
        );

        $creator = DB::table('users')->find($subject->creator_id);

        return redirect()->route('taker.dashboard')->with('joined', [
            'name' => $subject->name,
            'creator' => $creator ? $creator->name : 'Unknown Faculty'
        ]);
    }

    public function takerShow($subjectId)
    {
        $subject = DB::table('subjects')
            ->join('users', 'users.id', '=', 'subjects.creator_id')
            ->where('subjects.id', $subjectId)
            ->select('subjects.*', 'users.name as creator_name', 'users.email as creator_email')
            ->first();

        if (!$subject) {
            abort(404);
        }

        $enrolled = DB::table('enrollments')
            ->where('subject_id', $subjectId)
            ->where('taker_id', Auth::id())
            ->exists();

        if (!$enrolled) {
            abort(403, 'You are not enrolled in this class.');
        }

        $subjectAttempts = DB::table('exam_attempts')
            ->join('exams', 'exams.id', '=', 'exam_attempts.exam_id')
            ->where('exams.subject_id', $subjectId)
            ->where('exam_attempts.taker_id', Auth::id())
            ->whereIn('exam_attempts.status', ['submitted', 'graded'])
            ->get();

        if ($subjectAttempts->isEmpty()) {
            $performance = ['percent' => 0];
        } else {
            $avg = $subjectAttempts->map(fn($att) => ($att->score / ($att->total_questions ?: 1)) * 100)->avg();
            $performance = ['percent' => round($avg)];
        }

        $allExamsList = DB::table('exams')
            ->where('subject_id', $subjectId)
            ->where('status', 'published')
            ->orderByDesc('created_at')
            ->get();

        $upcomingExams = collect();
        $allExams = collect();

        foreach ($allExamsList as $exam) {
            $attempt = DB::table('exam_attempts')
                ->where('exam_id', $exam->id)
                ->where('taker_id', Auth::id())
                ->first();

            $qCount = DB::table('exam_questions')->where('exam_id', $exam->id)->count();

            $hasSubmitted = $attempt && in_array($attempt->status, ['submitted', 'graded']);
            $now = Carbon::now();
            $endsAt = $exam->ends_at ? Carbon::parse($exam->ends_at) : null;
            $startsAt = $exam->starts_at ? Carbon::parse($exam->starts_at) : null;

            $isClosed = $endsAt && $now->greaterThan($endsAt);
            $isScheduled = $startsAt && $now->lessThan($startsAt);

            if ($hasSubmitted) {
                $status = 'completed';
                $score_label = round(($attempt->score / ($attempt->total_questions ?: 1)) * 100) . '%';
            } else {
                $score_label = '—';
                if ($isScheduled) {
                    $status = 'scheduled';
                } elseif ($isClosed) {
                    $status = 'overdue';
                } else {
                    $status = 'active';
                }
            }

            $window_label = '';
            if ($startsAt && $endsAt) {
                $window_label = $startsAt->format('M d') . ' – ' . $endsAt->format('M d, Y');
            } elseif ($endsAt) {
                $window_label = 'Ends ' . $endsAt->format('M d, Y');
            } elseif ($startsAt) {
                $window_label = 'Starts ' . $startsAt->format('M d, Y');
            } else {
                $window_label = 'Open Enrollment';
            }

            $examObj = (object) [
                'id' => $exam->id,
                'exam_id' => $exam->id,
                'title' => $exam->title,
                'duration' => $exam->duration_minutes,
                'question_count' => $qCount,
                'window_label' => $window_label,
                'status' => $status,
                'score_label' => $score_label,
                'attempt_id' => $attempt ? $attempt->id : null,
            ];

            $allExams->push($examObj);

            if ($status === 'active' && !$hasSubmitted) {
                if ($endsAt) {
                    $diff = $now->diff($endsAt);
                    if ($diff->days > 0) {
                        $examObj->deadline_label = 'Ends in ' . $diff->days . 'd';
                        $examObj->is_urgent = false;
                    } else {
                        $examObj->deadline_label = 'Ends in ' . $diff->h . 'h ' . $diff->i . 'm';
                        $examObj->is_urgent = $diff->h < 6;
                    }
                } else {
                    $examObj->deadline_label = 'No deadline';
                    $examObj->is_urgent = false;
                }
                $examObj->icon_tone = $examObj->is_urgent ? 'amber' : 'blue';
                $examObj->tag_label = 'Weighted Exam';
                $upcomingExams->push($examObj);
            }
        }

        return view('subjects.taker-show', compact('subject', 'performance', 'upcomingExams', 'allExams'));
    }

    public function exportEnrolledStudents($subjectId)
    {
        $subject = $this->findOwnedSubject($subjectId);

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

                $attempts = DB::table('exam_attempts')
                    ->join('exams', 'exams.id', '=', 'exam_attempts.exam_id')
                    ->where('exams.subject_id', $subject->id)
                    ->where('exam_attempts.taker_id', $student->id)
                    ->whereNotNull('exam_attempts.score')
                    ->select('exam_attempts.score', 'exam_attempts.total_questions')
                    ->get();

                if ($attempts->isEmpty()) {
                    $student->overall_avg = 0;
                } else {
                    $percentages = $attempts->map(function ($attempt) {
                        $total = $attempt->total_questions > 0 ? $attempt->total_questions : 1;
                        return ($attempt->score / $total) * 100;
                    });
                    $student->overall_avg = round($percentages->avg(), 1);
                }

                return $student;
            });

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="enrolled_students_' . strtolower(str_replace(' ', '_', $subject->name)) . '.csv"',
        ];

        $callback = function () use ($students) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Student Name', 'Student Email', 'Exams Taken', 'Missing Exams', 'Performance (%)']);

            foreach ($students as $student) {
                fputcsv($file, [
                    $student->name,
                    $student->email,
                    $student->exams_taken . '/' . $student->exams_total,
                    $student->missing_exams,
                    $student->overall_avg . '%',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
