<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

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

    public function takerDashboard(){
        // return view('taker.dashboard');
        return 'dashboard';
    }
}
