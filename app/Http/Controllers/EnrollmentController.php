<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EnrollmentController extends Controller
{
    public function submitEnroll(Request $request){
        $validated = $request->validate([
            'class_code' => 'required|string|exists:subjects,class_code',
        ]);

        $subject = DB::table('subjects')
            ->where('class_code', $validated['class_code'])
            ->first();

        // Check if the user is already enrolled
        $alreadyEnrolled = DB::table('enrollments')
            ->where('user_id', Auth::id())
            ->where('subject_id', $subject->id)
            ->exists();

        if ($alreadyEnrolled) {
            return redirect()->back()->withErrors([
                'class_code' => 'You are already enrolled in this subject.',
            ]);
        }

        // Create enrollment
        DB::table('enrollments')->insert([
            'user_id'    => Auth::id(),
            'subject_id' => $subject->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('taker.dashboard')
            ->with('success', 'Successfully enrolled in the subject.');
    }
}
