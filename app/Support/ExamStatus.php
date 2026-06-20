<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/**
 * Derives the display status of an exam from its stored enum and availability
 * window. The SRS dashboard wants Draft / Active / Closed; "Active" is computed
 * (published AND currently within [starts_at, ends_at]).
 */
class ExamStatus
{
    /**
     * @return 'draft'|'scheduled'|'active'|'closed'
     */
    public static function for(object $exam): string
    {
        if ($exam->status === 'draft' || $exam->status === 'closed') {
            return $exam->status;
        }

        // status === 'published' — resolve against the availability window.
        $now = Carbon::now();

        if ($exam->starts_at !== null && $now->lt(Carbon::parse($exam->starts_at))) {
            return 'scheduled';
        }

        if ($exam->ends_at !== null && $now->gt(Carbon::parse($exam->ends_at))) {
            return 'closed';
        }

        return 'active';
    }
}
