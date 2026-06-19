<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ChecksOwnership;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class QuestionController extends Controller
{
    use ChecksOwnership;

    public function viewCreateQuestion($subjectId){
        $subject = $this->findOwnedSubject($subjectId);
        return view('questions.create', ['subject' => $subject]);
    }

    public function submitCreateQuestion(Request $request, $subjectId){
        Log::info('POST: Create Question Submitted');

        $subject = $this->findOwnedSubject($subjectId);

        $request->validate(['question_text' => 'required|string']);
        $choices = $this->normalizeChoices($request);

        $questionId = DB::table('questions')->insertGetId([
            'subject_id'    => $subject->id,
            'question_text' => $request->input('question_text'),
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        foreach ($choices as $choice) {
            DB::table('question_choices')->insert([
                'question_id' => $questionId,
                'choice_text' => $choice['text'],
                'is_correct'  => $choice['is_correct'],
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }

        return redirect()->route('subject.viewSubject', $subject->id)
            ->with('status', 'Question added to the bank.');
    }

    public function viewEditQuestion($questionId){
        $question = $this->findOwnedQuestion($questionId);
        $choices = DB::table('question_choices')
            ->where('question_id', $question->id)
            ->orderBy('id')
            ->get();

        return view('questions.edit', compact('question', 'choices'));
    }

    public function submitEditQuestion(Request $request, $questionId){
        Log::info('POST: Edit Question Submitted');

        $question = $this->findOwnedQuestion($questionId);

        $request->validate(['question_text' => 'required|string']);
        $choices = $this->normalizeChoices($request);

        DB::table('questions')->where('id', $question->id)->update([
            'question_text' => $request->input('question_text'),
            'updated_at'    => now(),
        ]);

        // Clear correctness on all existing choices first, so exactly one ends up correct.
        // Rows are UPDATED in place (never deleted) to preserve past attempt_answers references.
        DB::table('question_choices')->where('question_id', $question->id)->update(['is_correct' => false]);

        foreach ($choices as $choice) {
            if ($choice['id'] !== null) {
                // Guard: only update choices that actually belong to this question.
                DB::table('question_choices')
                    ->where('id', $choice['id'])
                    ->where('question_id', $question->id)
                    ->update([
                        'choice_text' => $choice['text'],
                        'is_correct'  => $choice['is_correct'],
                        'updated_at'  => now(),
                    ]);
            } else {
                DB::table('question_choices')->insert([
                    'question_id' => $question->id,
                    'choice_text' => $choice['text'],
                    'is_correct'  => $choice['is_correct'],
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);
            }
        }

        return redirect()->route('subject.viewSubject', $question->subject_id)
            ->with('status', 'Question updated.');
    }

    public function submitDeleteQuestion($questionId){
        Log::info('POST: Delete Question Submitted');

        $question = $this->findOwnedQuestion($questionId);

        // Soft delete: hide from the bank and future exam builders while preserving
        // choices and any past attempt_answers that reference them.
        DB::table('questions')->where('id', $question->id)->update(['deleted_at' => now()]);

        return redirect()->route('subject.viewSubject', $question->subject_id)
            ->with('status', 'Question deleted.');
    }

    /**
     * Validate and normalize the submitted choice slots.
     *
     * Parallel arrays: choice_ids[] (existing row id or empty for new),
     * choice_texts[], and a single `correct` radio holding the slot index.
     * Enforces FR-2.2: at least two non-blank choices and exactly one correct.
     *
     * @return array<int, array{id: ?int, text: string, is_correct: bool}>
     */
    private function normalizeChoices(Request $request): array
    {
        $ids   = $request->input('choice_ids', []);
        $texts = $request->input('choice_texts', []);
        $correct = $request->input('correct'); // slot index of the correct choice

        $result = [];
        foreach ($texts as $index => $text) {
            $text = trim((string) $text);
            if ($text === '') {
                continue; // blank slots are ignored
            }
            $result[] = [
                'id'         => isset($ids[$index]) && $ids[$index] !== '' ? (int) $ids[$index] : null,
                'text'       => $text,
                'is_correct' => (string) $correct === (string) $index,
            ];
        }

        if (count($result) < 2) {
            throw ValidationException::withMessages([
                'choices' => 'A question needs at least two non-empty choices.',
            ]);
        }

        if (count(array_filter($result, fn ($c) => $c['is_correct'])) !== 1) {
            throw ValidationException::withMessages([
                'choices' => 'Select exactly one correct answer (must be a non-empty choice).',
            ]);
        }

        return $result;
    }
}
