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

    //  route for showing all the exams for the creator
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

                $exam->display_status = \App\Support\ExamStatus::for($exam);

                return $exam;
            });

        $subjects = DB::table('subjects')
            ->where('creator_id', Auth::id())
            ->orderBy('name')
            ->get();

        return view('exams.index', compact('exams', 'subjects'));
    }

    //  route for editing the exam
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

    // for creating the exam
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

    // for submitting the exam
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

        // publishing requires at least one question; drafts may be empty.
        $publishing = $request->input('action') === 'publish';
        $status = $publishing ? 'published' : 'draft';

        // keep only ids that belong to this subject and are not soft-deleted.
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

    //  update an existing exam when the creator opens the editor from an exam row.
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

    // for showing the preview of the exam
    public function viewPreviewExam($examId){
        $exam = $this->findOwnedExam($examId);
        
        $subject = DB::table('subjects')->find($exam->subject_id);
        $exam->subject_name = $subject ? $subject->name : '';
        $exam->display_status = \App\Support\ExamStatus::for($exam);
        $exam->duration = $exam->duration_minutes;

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

    // for showing the results of the exam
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
            $result->attempt_id = $attempt->id;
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

    // for deleting the exam
    public function submitDeleteExam($examId)
    {
        Log::info('POST: Delete Exam Submitted');

        $exam = $this->findOwnedExam($examId);

        DB::table('exams')->where('id', $exam->id)->delete();

        return redirect()->route('subject.viewSubject', $exam->subject_id)
            ->with('status', 'Exam deleted.');
    }

    // for showing all the exams of the taker
    public function takerIndex()
    {
        $enrolledSubjectIds = DB::table('enrollments')
            ->where('taker_id', Auth::id())
            ->pluck('subject_id')
            ->toArray();

        $activeExams = collect();
        $allExams = collect();

        if (!empty($enrolledSubjectIds)) {
            $exams = DB::table('exams')
                ->join('subjects', 'subjects.id', '=', 'exams.subject_id')
                ->whereIn('exams.subject_id', $enrolledSubjectIds)
                ->where('exams.status', 'published')
                ->select('exams.*', 'subjects.name as subject_name')
                ->orderByDesc('exams.created_at')
                ->get();

            foreach ($exams as $exam) {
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
                    'subject_name' => $exam->subject_name,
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
                    $activeExams->push($examObj);
                }
            }
        }

        return view('exams.taker-index', compact('activeExams', 'allExams'));
    }

    // for showing the instructions of the exam
    public function takerInstructions($examId)
    {
        $exam = DB::table('exams')
            ->where('id', $examId)
            ->where('status', 'published')
            ->first();

        if (!$exam) abort(404);

        if ($exam->starts_at && Carbon::now()->lt(Carbon::parse($exam->starts_at))) {
            abort(403, 'This exam has not started yet.');
        }

        $enrolled = DB::table('enrollments')
            ->where('subject_id', $exam->subject_id)
            ->where('taker_id', Auth::id())
            ->exists();

        if (!$enrolled) abort(403);

        $exam->question_count = DB::table('exam_questions')->where('exam_id', $examId)->count();

        if ($exam->instructions) {
            $exam->instructions = array_filter(array_map('trim', explode("\n", $exam->instructions)));
        } else {
            $exam->instructions = [];
        }

        return view('exams.instructions', compact('exam'));
    }

    // for starting the exam
    public function takerStart($examId)
    {
        $exam = DB::table('exams')
            ->where('id', $examId)
            ->where('status', 'published')
            ->first();

        if (!$exam) abort(404);

        if ($exam->starts_at && Carbon::now()->lt(Carbon::parse($exam->starts_at))) {
            abort(403, 'This exam has not started yet.');
        }

        $enrolled = DB::table('enrollments')
            ->where('subject_id', $exam->subject_id)
            ->where('taker_id', Auth::id())
            ->exists();

        if (!$enrolled) abort(403);

        $attempt = DB::table('exam_attempts')
            ->where('exam_id', $examId)
            ->where('taker_id', Auth::id())
            ->first();

        if ($attempt) {
            if (in_array($attempt->status, ['submitted', 'graded'])) {
                return redirect()->route('taker.exams.result', $attempt->id);
            }
            return redirect()->route('taker.exams.live', $attempt->id);
        }

        $attemptId = DB::table('exam_attempts')->insertGetId([
            'exam_id' => $examId,
            'taker_id' => Auth::id(),
            'started_at' => now(),
            'status' => 'in_progress',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('taker.exams.live', $attemptId);
    }

    // for showing the live exam
    public function takerLive($attemptId)
    {
        $attempt = DB::table('exam_attempts')->find($attemptId);
        if (!$attempt || $attempt->taker_id != Auth::id()) abort(403);

        if (in_array($attempt->status, ['submitted', 'graded'])) {
            return redirect()->route('taker.exams.result', $attemptId);
        }

        $exam = DB::table('exams')->find($attempt->exam_id);
        $attempt->exam_title = $exam->title;
        $attempt->duration_minutes = $exam->duration_minutes;

        $startedAt = Carbon::parse($attempt->started_at);
        $elapsedSeconds = now()->timestamp - $startedAt->timestamp;
        $totalSeconds = $exam->duration_minutes * 60;
        $remainingSeconds = max(0, $totalSeconds - $elapsedSeconds);

        $questions = DB::table('exam_questions')
            ->join('questions', 'questions.id', '=', 'exam_questions.question_id')
            ->where('exam_questions.exam_id', $exam->id)
            ->orderBy('exam_questions.sort_order')
            ->select('questions.id', 'questions.question_text')
            ->get()
            ->map(function ($question) {
                $question->prompt = $question->question_text;
                $question->choices = DB::table('question_choices')
                    ->where('question_id', $question->id)
                    ->orderBy('id')
                    ->get();
                return $question;
            });

        $savedAnswers = DB::table('attempt_answers')
            ->where('attempt_id', $attemptId)
            ->pluck('selected_choice_id', 'question_id')
            ->all();

        return view('exams.live', compact('attempt', 'questions', 'remainingSeconds', 'savedAnswers'));
    }

    // for saving the answers of the taker
    public function saveAnswer(Request $request, $attemptId)
    {
        $attempt = DB::table('exam_attempts')->find($attemptId);
        if (!$attempt || $attempt->taker_id != Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if (in_array($attempt->status, ['submitted', 'graded'])) {
            return response()->json(['error' => 'Exam already submitted'], 400);
        }

        $questionId = $request->input('question_id');
        $choiceId = $request->input('choice_id');

        $validQuestion = DB::table('exam_questions')
            ->where('exam_id', $attempt->exam_id)
            ->where('question_id', $questionId)
            ->exists();

        if (!$validQuestion) {
            return response()->json(['error' => 'Invalid question'], 400);
        }

        $isCorrect = null;
        if ($choiceId !== null) {
            $choice = DB::table('question_choices')
                ->where('question_id', $questionId)
                ->where('id', $choiceId)
                ->first();
            if ($choice) {
                $isCorrect = (bool) $choice->is_correct;
            }
        }

        DB::table('attempt_answers')->updateOrInsert(
            ['attempt_id' => $attemptId, 'question_id' => $questionId],
            [
                'selected_choice_id' => $choiceId,
                'is_correct' => $isCorrect,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        return response()->json(['success' => true]);
    }

    // for submitting the exam
    public function takerSubmit(Request $request, $attemptId)
    {
        $attempt = DB::table('exam_attempts')->find($attemptId);
        if (!$attempt || $attempt->taker_id != Auth::id()) abort(403);

        if (in_array($attempt->status, ['submitted', 'graded'])) {
            return redirect()->route('taker.exams.result', $attemptId);
        }

        $examQuestions = DB::table('exam_questions')
            ->where('exam_id', $attempt->exam_id)
            ->orderBy('sort_order')
            ->pluck('question_id')
            ->all();

        $answers = [];
        if ($request->has('answers')) {
            $decoded = json_decode($request->input('answers'), true);
            if (is_array($decoded)) {
                $answers = $decoded;
            }
        }

        $exam = DB::table('exams')->find($attempt->exam_id);
        $startedAt = Carbon::parse($attempt->started_at);
        $elapsedSeconds = now()->timestamp - $startedAt->timestamp;
        $totalSeconds = $exam->duration_minutes * 60;
        $remainingSeconds = max(0, $totalSeconds - $elapsedSeconds);

        $totalQuestions = count($examQuestions);
        $nonNullAnswersCount = 0;
        foreach ($examQuestions as $index => $questionId) {
            if (isset($answers[$index]) && $answers[$index] !== null && $answers[$index] !== '') {
                $nonNullAnswersCount++;
            }
        }

        if ($remainingSeconds > 0 && $nonNullAnswersCount < $totalQuestions) {
            return redirect()->route('taker.exams.live', $attemptId)
                ->with('error', 'You must answer all questions before submitting.');
        }

        foreach ($examQuestions as $index => $questionId) {
            $choiceId = $answers[$index] ?? null;
            $isCorrect = null;
            if ($choiceId !== null) {
                $choice = DB::table('question_choices')
                    ->where('question_id', $questionId)
                    ->where('id', $choiceId)
                    ->first();
                if ($choice) {
                    $isCorrect = (bool) $choice->is_correct;
                }
            }

            DB::table('attempt_answers')->updateOrInsert(
                ['attempt_id' => $attemptId, 'question_id' => $questionId],
                [
                    'selected_choice_id' => $choiceId,
                    'is_correct' => $isCorrect,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }

        $totalQuestions = DB::table('exam_questions')->where('exam_id', $attempt->exam_id)->count();
        $score = DB::table('attempt_answers')
            ->where('attempt_id', $attemptId)
            ->where('is_correct', true)
            ->count();

        DB::table('exam_attempts')->where('id', $attemptId)->update([
            'submitted_at' => now(),
            'status' => 'graded',
            'score' => $score,
            'total_questions' => $totalQuestions,
            'updated_at' => now()
        ]);

        return redirect()->route('taker.exams.result', $attemptId);
    }

    // for showing the results of the exam
    public function takerResult($attemptId)
    {
        $attempt = DB::table('exam_attempts')->find($attemptId);
        if (!$attempt || $attempt->taker_id != Auth::id()) abort(403);

        $exam = DB::table('exams')->find($attempt->exam_id);
        $attempt->exam_title = $exam->title;

        $total = $attempt->total_questions ?: 1;
        $attempt->percentage = round(($attempt->score / $total) * 100);
        $attempt->status = $attempt->percentage >= 50 ? 'pass' : 'fail';

        $attempt->correct_count = DB::table('attempt_answers')
            ->where('attempt_id', $attemptId)
            ->where('is_correct', true)
            ->count();

        $attempt->incorrect_count = DB::table('attempt_answers')
            ->where('attempt_id', $attemptId)
            ->where('is_correct', false)
            ->count();

        $attempt->unattempted_count = max(0, $total - ($attempt->correct_count + $attempt->incorrect_count));

        $started = Carbon::parse($attempt->started_at);
        $submitted = Carbon::parse($attempt->submitted_at);
        $diffSeconds = $started->diffInSeconds($submitted);
        $m = floor($diffSeconds / 60);
        $s = $diffSeconds % 60;
        $attempt->duration_label = sprintf('%02d:%02d', $m, $s);

        return view('exams.result', compact('attempt'));
    }

    // for showing the review of the exam
    public function takerReview($attemptId)
    {
        $attempt = DB::table('exam_attempts')->find($attemptId);
        if (!$attempt || $attempt->taker_id != Auth::id()) abort(403);

        return $this->showAttemptReview($attempt);
    }

    public function creatorReview($attemptId)
    {
        $attempt = DB::table('exam_attempts')->find($attemptId);
        if (!$attempt) abort(404);

        $exam = $this->findOwnedExam($attempt->exam_id);

        return $this->showAttemptReview($attempt);
    }

    private function showAttemptReview($attempt)
    {
        $exam = DB::table('exams')->find($attempt->exam_id);
        $attempt->exam_title = $exam ? $exam->title : 'Untitled Exam';

        $scores = DB::table('exam_attempts')
            ->where('exam_id', $attempt->exam_id)
            ->whereIn('status', ['submitted', 'graded'])
            ->select('taker_id', DB::raw('MAX(score) as max_score'))
            ->groupBy('taker_id')
            ->orderByDesc('max_score')
            ->get();

        $rank = 1;
        foreach ($scores as $s) {
            if ($s->taker_id == $attempt->taker_id) {
                break;
            }
            $rank++;
        }
        $attempt->rank = $rank;
        $attempt->rank_total = $scores->count();

        $taker = DB::table('users')->find($attempt->taker_id);
        $attempt->student_name = $taker ? $taker->name : 'Unknown Student';

        $total = $attempt->total_questions ?: 1;
        $attempt->percentage = round(($attempt->score / $total) * 100);

        $attempt->correct_count = DB::table('attempt_answers')
            ->where('attempt_id', $attempt->id)
            ->where('is_correct', true)
            ->count();

        $attempt->incorrect_count = DB::table('attempt_answers')
            ->where('attempt_id', $attempt->id)
            ->where('is_correct', false)
            ->count();

        $attempt->unattempted_count = max(0, $total - ($attempt->correct_count + $attempt->incorrect_count));

        $started = Carbon::parse($attempt->started_at);
        $submitted = Carbon::parse($attempt->submitted_at);
        $diffSeconds = $started->diffInSeconds($submitted);
        $m = floor($diffSeconds / 60);
        $s = $diffSeconds % 60;
        $attempt->duration_label = "{$m}m {$s}s";

        $breakdown = DB::table('exam_questions')
            ->join('questions', 'questions.id', '=', 'exam_questions.question_id')
            ->where('exam_questions.exam_id', $attempt->exam_id)
            ->orderBy('exam_questions.sort_order')
            ->select('questions.id', 'questions.question_text')
            ->get()
            ->map(function ($q) use ($attempt) {
                $answer = DB::table('attempt_answers')
                    ->where('attempt_id', $attempt->id)
                    ->where('question_id', $q->id)
                    ->first();

                $correctChoice = DB::table('question_choices')
                    ->where('question_id', $q->id)
                    ->where('is_correct', true)
                    ->first();

                $selectedChoice = null;
                if ($answer && $answer->selected_choice_id) {
                    $selectedChoice = DB::table('question_choices')
                        ->find($answer->selected_choice_id);
                }

                $item = new \stdClass();
                $item->prompt = $q->question_text;
                $item->your_answer = $selectedChoice ? $selectedChoice->choice_text : null;
                $item->correct_answer = $correctChoice ? $correctChoice->choice_text : 'N/A';

                if (!$answer || !$answer->selected_choice_id) {
                    $item->status = 'unattempted';
                } else {
                    $item->status = $answer->is_correct ? 'correct' : 'incorrect';
                }

                return $item;
            });

        return view('exams.review', compact('attempt', 'breakdown'));
    }

    public function exportExamResults($examId)
    {
        $exam = $this->findOwnedExam($examId);

        $attempts = DB::table('exam_attempts')
            ->join('users', 'users.id', '=', 'exam_attempts.taker_id')
            ->where('exam_attempts.exam_id', $exam->id)
            ->whereIn('exam_attempts.status', ['submitted', 'graded'])
            ->orderByDesc('exam_attempts.score')
            ->select(
                'exam_attempts.score',
                'exam_attempts.total_questions',
                'users.name',
                'users.email',
                'exam_attempts.submitted_at'
            )
            ->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="exam_results_' . strtolower(str_replace(' ', '_', $exam->title)) . '.csv"',
        ];

        $callback = function () use ($attempts) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Student Name', 'Student Email', 'Score', 'Percentage (%)', 'Status', 'Submitted At']);

            foreach ($attempts as $attempt) {
                $total = $attempt->total_questions ?: 1;
                $pct = round(($attempt->score / $total) * 100);
                $status = $pct >= 50 ? 'Pass' : 'Fail';
                $submitted_at = $attempt->submitted_at 
                    ? Carbon::parse($attempt->submitted_at)->format('M d, Y · h:i A') 
                    : 'N/A';

                fputcsv($file, [
                    $attempt->name,
                    $attempt->email,
                    $attempt->score . '/' . $attempt->total_questions,
                    $pct . '%',
                    $status,
                    $submitted_at,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}