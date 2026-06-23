<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;

// for showing the dashboard of the creator
class DashboardController extends Controller
{
    public function creatorDashboard(){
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

        $now = now();
        $ongoingExam = DB::table('exams')
            ->where('creator_id', Auth::id())
            ->where('status', 'published')
            ->where(function ($query) use ($now) {
                $query->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', $now);
            })
            ->where(function ($query) use ($now) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', $now);
            })
            ->orderByDesc('created_at')
            ->first();

        if ($ongoingExam) {
            $ongoingExam->starts_at_formatted = $ongoingExam->starts_at 
                ? Carbon::parse($ongoingExam->starts_at)->format('M d, Y · h:i A') 
                : 'TBA';
            $ongoingExam->ends_at_formatted = $ongoingExam->ends_at 
                ? Carbon::parse($ongoingExam->ends_at)->format('M d, Y · h:i A') 
                : 'TBA';

            if ($ongoingExam->ends_at) {
                $diff = Carbon::now()->diff(Carbon::parse($ongoingExam->ends_at));
                if ($diff->days > 0) {
                    $ongoingExam->time_left = $diff->days . 'd ' . $diff->h . 'h left';
                } elseif ($diff->h > 0) {
                    $ongoingExam->time_left = $diff->h . 'h ' . $diff->i . 'm left';
                } else {
                    $ongoingExam->time_left = $diff->i . 'm left';
                }
            } else {
                $ongoingExam->time_left = 'No end date';
            }
        }

        $recentExams = DB::table('exams')
            ->join('subjects', 'subjects.id', '=', 'exams.subject_id')
            ->where('exams.creator_id', Auth::id())
            ->orderByDesc('exams.created_at')
            ->limit(5)
            ->select(
                'exams.id',
                'exams.title',
                'exams.status',
                'exams.starts_at',
                'exams.ends_at',
                'subjects.name as subject_name'
            )
            ->get()
            ->map(function ($exam) {
                $exam->question_count = DB::table('exam_questions')
                    ->where('exam_id', $exam->id)
                    ->count();
                $exam->starts_at_formatted = $exam->starts_at 
                    ? Carbon::parse($exam->starts_at)->format('M d, Y · h:i A') 
                    : 'TBA';
                $exam->ends_at_formatted = $exam->ends_at 
                    ? Carbon::parse($exam->ends_at)->format('M d, Y · h:i A') 
                    : 'TBA';
                $exam->display_status = \App\Support\ExamStatus::for($exam);
                return $exam;
            });

        return view('dashboard.creator', compact('subjects', 'ongoingExam', 'recentExams'));
    }

    // for showing the dashboard of the taker
    public function takerDashboard()
    {
        $subjects = DB::table('enrollments')
            ->join('subjects', 'subjects.id', '=', 'enrollments.subject_id')
            ->join('users', 'users.id', '=', 'subjects.creator_id')
            ->where('enrollments.taker_id', Auth::id())
            ->select('subjects.id', 'subjects.name', 'subjects.class_code as code', 'users.name as creator_name')
            ->get();

        $subjectIds = $subjects->pluck('id')->toArray();
        $now = now();

        $activeExams = collect();
        if (!empty($subjectIds)) {
            $allExamsList = DB::table('exams')
                ->join('subjects', 'subjects.id', '=', 'exams.subject_id')
                ->whereIn('exams.subject_id', $subjectIds)
                ->where('exams.status', 'published')
                ->where(function ($q) use ($now) {
                    // only exclude exams whose end time has already passed
                    $q->whereNull('exams.ends_at')->orWhere('exams.ends_at', '>=', $now);
                })
                ->select('exams.*', 'subjects.name as subject_name')
                ->orderByDesc('exams.created_at')
                ->get();

            foreach ($allExamsList as $exam) {
                $attempt = DB::table('exam_attempts')
                    ->where('exam_id', $exam->id)
                    ->where('taker_id', Auth::id())
                    ->first();

                // skip already submitted/graded
                if ($attempt && in_array($attempt->status, ['submitted', 'graded'])) {
                    continue;
                }

                $startsAt = $exam->starts_at ? Carbon::parse($exam->starts_at) : null;
                if ($startsAt && Carbon::now()->lt($startsAt)) {
                    continue;
                }

                $qCount   = DB::table('exam_questions')->where('exam_id', $exam->id)->count();
                $now2     = Carbon::now();
                $endsAt   = $exam->ends_at   ? Carbon::parse($exam->ends_at)   : null;

                // window label
                if ($startsAt && $endsAt) {
                    $window_label = $startsAt->format('M d') . ' – ' . $endsAt->format('M d, Y');
                } elseif ($endsAt) {
                    $window_label = 'Ends ' . $endsAt->format('M d, Y');
                } elseif ($startsAt) {
                    $window_label = 'Starts ' . $startsAt->format('M d, Y');
                } else {
                    $window_label = 'Open Enrollment';
                }

                // deadline label + urgency
                if ($endsAt) {
                    $diff = $now2->diff($endsAt);
                    if ($diff->days > 0) {
                        $deadline_label = 'Ends in ' . $diff->days . 'd';
                        $is_urgent = false;
                    } elseif ($diff->h > 0) {
                        $deadline_label = 'Ends in ' . $diff->h . 'h ' . $diff->i . 'm';
                        $is_urgent = $diff->h < 6;
                    } else {
                        $deadline_label = 'Ends in ' . $diff->i . 'm';
                        $is_urgent = true;
                    }
                } else {
                    $deadline_label = 'No deadline';
                    $is_urgent = false;
                }

                $activeExams->push((object) [
                    'id'             => $exam->id,
                    'exam_id'        => $exam->id,
                    'title'          => $exam->title,
                    'subject_name'   => $exam->subject_name,
                    'duration'       => $exam->duration_minutes,
                    'question_count' => $qCount,
                    'window_label'   => $window_label,
                    'deadline_label' => $deadline_label,
                    'is_urgent'      => $is_urgent,
                    'icon_tone'      => $is_urgent ? 'amber' : 'blue',
                    'attempt_id'     => $attempt ? $attempt->id : null,
                    'starts_at'      => $exam->starts_at,
                    'ends_at'        => $exam->ends_at,
                ]);
            }
        }

        $joined = session('joined');

        return view('dashboard.taker', compact('subjects', 'activeExams', 'joined'));
    }

    // for showing the performance of the taker
    public function takerPerformance(Request $request)
    {
        $subjects = DB::table('enrollments')
            ->join('subjects', 'subjects.id', '=', 'enrollments.subject_id')
            ->where('enrollments.taker_id', Auth::id())
            ->select('subjects.id', 'subjects.name')
            ->get();

        $query = DB::table('exam_attempts')
            ->join('exams', 'exams.id', '=', 'exam_attempts.exam_id')
            ->join('subjects', 'subjects.id', '=', 'exams.subject_id')
            ->where('exam_attempts.taker_id', Auth::id())
            ->whereIn('exam_attempts.status', ['submitted', 'graded']);

        if ($request->filled('subject')) {
            $query->where('subjects.id', $request->input('subject'));
        }

        $period = $request->input('period', '30');
        if ($period == '30') {
            $query->where('exam_attempts.submitted_at', '>=', now()->subDays(30));
        } elseif ($period == '90') {
            $query->where('exam_attempts.submitted_at', '>=', now()->subDays(90));
        }

        if ($request->filled('status')) {
            $statusFilter = $request->input('status');
            $query->where(function ($q) use ($statusFilter) {
                if ($statusFilter === 'pass') {
                    $q->whereRaw('CAST(exam_attempts.score AS FLOAT) / exam_attempts.total_questions >= 0.50');
                } elseif ($statusFilter === 'fail') {
                    $q->whereRaw('CAST(exam_attempts.score AS FLOAT) / exam_attempts.total_questions < 0.50');
                }
            });
        }

        $records = $query->select(
            'exam_attempts.id as attempt_id',
            'exam_attempts.score',
            'exam_attempts.total_questions',
            'exam_attempts.submitted_at',
            'exams.id as exam_id',
            'exams.title as exam_name',
            'subjects.id as subject_id',
            'subjects.name as subject_name',
            'subjects.class_code as subject_code'
        )
        ->orderByDesc('exam_attempts.submitted_at')
        ->paginate(6)
        ->withQueryString();

        // to display the performance of the taker
        $records->getCollection()->transform(function ($r) {
            $r->score_percent = round(($r->score / ($r->total_questions ?: 1)) * 100);
            $r->status = $r->score_percent >= 50 ? 'pass' : 'fail';
            $r->date = Carbon::parse($r->submitted_at)->format('M d, Y · h:i A');
            
            $classAvg = DB::table('exam_attempts')
                ->where('exam_id', $r->exam_id)
                ->whereIn('status', ['submitted', 'graded'])
                ->get();
            if ($classAvg->isEmpty()) {
                $r->class_average = '—';
            } else {
                $avgPct = $classAvg->map(fn($att) => ($att->score / ($att->total_questions ?: 1)) * 100)->avg();
                $r->class_average = round($avgPct) . '%';
            }
            return $r;
        });
        // to check the number of submission of the taker
        $allCompleted = DB::table('exam_attempts')
            ->where('taker_id', Auth::id())
            ->whereIn('status', ['submitted', 'graded'])
            ->get();

        $totalSubmissions = $allCompleted->count();
        $passCount = 0;
        $totalPctSum = 0;
        foreach ($allCompleted as $att) {
            $pct = ($att->score / ($att->total_questions ?: 1)) * 100;
            if ($pct >= 50) $passCount++;
            $totalPctSum += $pct;
        }

        $passRate = $totalSubmissions > 0 ? round(($passCount / $totalSubmissions) * 100, 1) : 0;
        $classAverage = $totalSubmissions > 0 ? round($totalPctSum / $totalSubmissions, 1) : 0;
        $subjectCount = $subjects->count();

        $summary = [
            'pass_rate' => $passRate,
            'pass_rate_delta' => 2.4,
            'class_average' => $classAverage,
            'total_submissions' => $totalSubmissions,
            'subject_count' => $subjectCount,
        ];

        return view('performance.index', compact('records', 'subjects', 'summary'));
    }

    public function takerPerformanceExport(Request $request)
    {
        $query = DB::table('exam_attempts')
            ->join('exams', 'exams.id', '=', 'exam_attempts.exam_id')
            ->join('subjects', 'subjects.id', '=', 'exams.subject_id')
            ->where('exam_attempts.taker_id', Auth::id())
            ->whereIn('exam_attempts.status', ['submitted', 'graded']);

        if ($request->filled('subject')) {
            $query->where('subjects.id', $request->input('subject'));
        }

        $period = $request->input('period', '30');
        if ($period == '30') {
            $query->where('exam_attempts.submitted_at', '>=', now()->subDays(30));
        } elseif ($period == '90') {
            $query->where('exam_attempts.submitted_at', '>=', now()->subDays(90));
        }

        if ($request->filled('status')) {
            $statusFilter = $request->input('status');
            $query->where(function ($q) use ($statusFilter) {
                if ($statusFilter === 'pass') {
                    $q->whereRaw('CAST(exam_attempts.score AS FLOAT) / exam_attempts.total_questions >= 0.50');
                } elseif ($statusFilter === 'fail') {
                    $q->whereRaw('CAST(exam_attempts.score AS FLOAT) / exam_attempts.total_questions < 0.50');
                }
            });
        }

        $records = $query->select(
            'exam_attempts.score',
            'exam_attempts.total_questions',
            'exam_attempts.submitted_at',
            'exams.id as exam_id',
            'exams.title as exam_name',
            'subjects.name as subject_name',
            'subjects.class_code as subject_code'
        )
        ->orderByDesc('exam_attempts.submitted_at')
        ->get();

        $records->transform(function ($r) {
            $r->score_percent = round(($r->score / ($r->total_questions ?: 1)) * 100);
            $r->status = $r->score_percent >= 50 ? 'pass' : 'fail';
            $r->date = Carbon::parse($r->submitted_at)->format('M d, Y · h:i A');
            
            $classAvg = DB::table('exam_attempts')
                ->where('exam_id', $r->exam_id)
                ->whereIn('status', ['submitted', 'graded'])
                ->get();
            if ($classAvg->isEmpty()) {
                $r->class_average = '—';
            } else {
                $avgPct = $classAvg->map(fn($att) => ($att->score / ($att->total_questions ?: 1)) * 100)->avg();
                $r->class_average = round($avgPct) . '%';
            }
            return $r;
        });

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="performance_ledger.csv"',
        ];

        $callback = function () use ($records) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Subject', 'Class Code', 'Exam Name', 'Date / Time Taken', 'Score (%)', 'Class Average', 'Status']);

            foreach ($records as $r) {
                fputcsv($file, [
                    $r->subject_name,
                    $r->subject_code,
                    $r->exam_name,
                    $r->date,
                    $r->score_percent . '% (' . $r->score . '/' . $r->total_questions . ')',
                    $r->class_average,
                    ucfirst($r->status),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function creatorDashboardExport()
    {
        $exams = DB::table('exams')
            ->join('subjects', 'subjects.id', '=', 'exams.subject_id')
            ->where('exams.creator_id', Auth::id())
            ->orderByDesc('exams.created_at')
            ->select(
                'exams.id',
                'exams.title',
                'exams.status',
                'exams.starts_at',
                'exams.ends_at',
                'subjects.name as subject_name'
            )
            ->get()
            ->map(function ($exam) {
                $exam->question_count = DB::table('exam_questions')
                    ->where('exam_id', $exam->id)
                    ->count();
                $exam->starts_at_formatted = $exam->starts_at 
                    ? Carbon::parse($exam->starts_at)->format('M d, Y · h:i A') 
                    : 'TBA';
                $exam->ends_at_formatted = $exam->ends_at 
                    ? Carbon::parse($exam->ends_at)->format('M d, Y · h:i A') 
                    : 'TBA';
                $exam->display_status = \App\Support\ExamStatus::for($exam);
                return $exam;
            });

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="all_exams.csv"',
        ];

        $callback = function () use ($exams) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Exam Name', 'Class Name', 'Start Date/Time', 'End Date/Time', 'Questions', 'Status']);

            foreach ($exams as $exam) {
                fputcsv($file, [
                    $exam->title,
                    $exam->subject_name,
                    $exam->starts_at_formatted,
                    $exam->ends_at_formatted,
                    $exam->question_count,
                    ucfirst($exam->display_status),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
