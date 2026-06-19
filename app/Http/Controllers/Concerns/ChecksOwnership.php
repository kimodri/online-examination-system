<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Manual ownership guards for the creator-facing controllers (Query Builder, no policies).
 * Each helper 404s when the row is missing and 403s when it is not owned by the
 * logged-in Creator.
 */
trait ChecksOwnership
{
    protected function findOwnedSubject(int|string $subjectId): object
    {
        $subject = DB::table('subjects')->find($subjectId);

        abort_if($subject === null, 404);
        abort_if((int) $subject->creator_id !== Auth::id(), 403);

        return $subject;
    }

    protected function findOwnedQuestion(int|string $questionId): object
    {
        $question = DB::table('questions')
            ->whereNull('deleted_at')
            ->find($questionId);

        abort_if($question === null, 404);
        $this->findOwnedSubject($question->subject_id); // 403s if the subject is not the Creator's

        return $question;
    }

    protected function findOwnedExam(int|string $examId): object
    {
        $exam = DB::table('exams')->find($examId);

        abort_if($exam === null, 404);
        abort_if((int) $exam->creator_id !== Auth::id(), 403);

        return $exam;
    }
}
