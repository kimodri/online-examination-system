<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SubjectController extends Controller
{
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
}
