<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PageController extends Controller
{
    // -------------------------------------------------------
    // Profile — dispatches to the correct view by role
    // -------------------------------------------------------
    public function profile()
    {
        $user = Auth::user();

        if ($user->role === 'creator') {
            // Stats
            $subjects = DB::table('subjects')
                ->where('creator_id', $user->id)
                ->get();

            $stats = [
                'active_classes'  => $subjects->count(),
                'total_students'  => DB::table('enrollments')
                    ->whereIn('subject_id', $subjects->pluck('id'))
                    ->count(),
                'exams_created'   => DB::table('exams')
                    ->where('creator_id', $user->id)
                    ->count(),
            ];

            $classes = $subjects->map(function ($s) {
                $s->code           = $s->class_code ?? null;
                $s->credits        = $s->credits ?? null;
                $s->enrolled_count = DB::table('enrollments')
                    ->where('subject_id', $s->id)
                    ->count();
                return $s;
            });

            return view('profile.faculty', compact('stats', 'classes'));
        }

        // Taker profile
        $subjectIds = DB::table('enrollments')
            ->where('taker_id', $user->id)
            ->pluck('subject_id');

        $attempts = DB::table('exam_attempts')
            ->join('exams', 'exams.id', '=', 'exam_attempts.exam_id')
            ->where('exam_attempts.taker_id', $user->id)
            ->whereIn('exam_attempts.status', ['submitted', 'graded'])
            ->select('exam_attempts.*', 'exams.title')
            ->orderByDesc('exam_attempts.submitted_at')
            ->get();

        $stats = [
            'classes_enrolled' => $subjectIds->count(),
            'exams_taken'      => $attempts->count(),
            'missed_exams'     => DB::table('exams')
                ->join('subjects', 'subjects.id', '=', 'exams.subject_id')
                ->whereIn('exams.subject_id', $subjectIds)
                ->where('exams.status', 'published')
                ->where('exams.ends_at', '<', now())
                ->whereNotIn('exams.id', DB::table('exam_attempts')
                    ->where('taker_id', $user->id)
                    ->whereIn('status', ['submitted', 'graded'])
                    ->pluck('exam_id'))
                ->count(),
        ];

        $activity = $attempts->take(5)->map(function ($att) {
            $pct = $att->total_questions > 0
                ? round(($att->score / $att->total_questions) * 100)
                : 0;
            return (object) [
                'title'        => $att->title,
                'completed_on' => Carbon::parse($att->submitted_at)->format('M d, Y'),
                'score'        => $att->score,
                'total'        => $att->total_questions,
                'grade'        => $pct . '%',
                'grade_tone'   => $pct >= 50 ? 'good' : 'bad',
            ];
        });

        return view('profile.student', compact('stats', 'activity'));
    }

    // -------------------------------------------------------
    // Settings — dispatches to the correct view by role
    // -------------------------------------------------------
    public function settings()
    {
        $user = Auth::user();

        if ($user->role === 'creator') {
            return view('settings.faculty');
        }

        return view('settings.student');
    }

    // POST: update name / email / password
    public function updateSettings(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'name'  => 'sometimes|string|max:255',
            'email' => 'sometimes|email|max:255|unique:users,email,' . $user->id,
        ];

        if ($request->filled('password')) {
            $rules['password']              = 'min:8|confirmed';
            $rules['current_password']      = 'required';
        }

        $validated = $request->validate($rules);

        if ($request->filled('current_password')) {
            if (!\Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.']);
            }
            $validated['password'] = \Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['updated_at'] = now();
        DB::table('users')->where('id', $user->id)->update($validated);

        return back()->with('success', 'Profile updated successfully.');
    }

    // -------------------------------------------------------
    // Static public pages (no auth required)
    // -------------------------------------------------------
    public function helpCenter()
    {
        if (Auth::check()) {
            return view('help-center-portal', ['role' => Auth::user()->role]);
        }
        return view('help-center');
    }

    public function about()
    {
        if (Auth::check()) {
            return view('about-portal', ['role' => Auth::user()->role]);
        }
        return view('about');
    }

    public function terms()
    {
        if (Auth::check()) {
            return view('terms-portal', ['role' => Auth::user()->role]);
        }
        return view('terms');
    }
}
