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

    private const CHOICE_LETTERS = ['A', 'B', 'C', 'D'];

    // for showing the question bank
    public function viewQuestionBank(Request $request, $subjectId)
    {
        $subject = $this->findOwnedSubject($subjectId);

        $questions = DB::table('questions')
            ->where('subject_id', $subject->id)
            ->whereNull('deleted_at')
            ->orderByDesc('created_at')
            ->paginate(12);

        $questions->getCollection()->transform(function ($question) {
            $choices = DB::table('question_choices')
                ->where('question_id', $question->id)
                ->orderBy('id')
                ->get();

            $question->prompt = $question->question_text;
            $question->choices = collect(self::CHOICE_LETTERS)
                ->mapWithKeys(function ($letter, $index) use ($choices) {
                    return [$letter => $choices[$index]->choice_text ?? ''];
                })
                ->all();

            $correctIndex = $choices->search(fn ($choice) => (bool) $choice->is_correct);
            $question->correct_choice = $correctIndex !== false ? self::CHOICE_LETTERS[$correctIndex] : 'A';

            return $question;
        });

        $examId = $request->input('exam');
        $selectedIds = [];
        if ($examId && $examId !== 'new') {
            $selectedIds = DB::table('exam_questions')
                ->where('exam_id', $examId)
                ->pluck('question_id')
                ->all();
        } elseif ($request->has('question_ids')) {
            $selectedIds = (array) $request->input('question_ids', []);
        }

        return view('questions.index', compact('subject', 'questions', 'selectedIds'));
    }

    // for creating a question
    public function viewCreateQuestion($subjectId){
        $subject = $this->findOwnedSubject($subjectId);
        return view('questions.create', ['subject' => $subject]);
    }

    public function submitCreateQuestion(Request $request, $subjectId){
        Log::info('POST: Create Question Submitted');

        $subject = $this->findOwnedSubject($subjectId);

        $request->validate(['prompt' => 'required|string']);
        $choices = $this->normalizeChoices($request);

        $questionId = DB::table('questions')->insertGetId([
            'subject_id'    => $subject->id,
            'question_text' => $request->input('prompt'),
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

        $redirectTo = $request->input('redirect_to');
        if ($redirectTo) {
            return redirect($redirectTo)->with('status', 'Question added to the bank.');
        }

        return redirect()->route('subject.viewSubject', $subject->id)
            ->with('status', 'Question added to the bank.');
    }

    // for editing a question
    public function viewEditQuestion($questionId){
        $question = $this->findOwnedQuestion($questionId);
        $choices = DB::table('question_choices')
            ->where('question_id', $question->id)
            ->orderBy('id')
            ->get();

        $question->prompt = $question->question_text;
        $question->choices = collect(self::CHOICE_LETTERS)
            ->mapWithKeys(function ($letter, $index) use ($choices) {
                return [$letter => $choices[$index]->choice_text ?? ''];
            })
            ->all();

        $correctIndex = $choices->search(fn ($choice) => (bool) $choice->is_correct);
        $question->correct_choice = $correctIndex !== false ? self::CHOICE_LETTERS[$correctIndex] : 'A';

        return view('questions.edit', compact('question', 'choices'));
    }

    // for submitting edit question
    public function submitEditQuestion(Request $request, $questionId){
        Log::info('POST: Edit Question Submitted');

        $question = $this->findOwnedQuestion($questionId);

        $request->validate(['prompt' => 'required|string']);
        $choices = $this->normalizeChoices($request);

        DB::table('questions')->where('id', $question->id)->update([
            'question_text' => $request->input('prompt'),
            'updated_at'    => now(),
        ]);

        // Get existing choices to update in-place or add new
        $existingChoices = DB::table('question_choices')
            ->where('question_id', $question->id)
            ->orderBy('id')
            ->get();

        $index = 0;
        foreach ($choices as $choice) {
            if (isset($existingChoices[$index])) {
                DB::table('question_choices')
                    ->where('id', $existingChoices[$index]->id)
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
            $index++;
        }

        // Delete any extra choices
        for ($i = $index; $i < count($existingChoices); $i++) {
            DB::table('question_choices')
                ->where('id', $existingChoices[$i]->id)
                ->delete();
        }

        $redirectTo = $request->input('redirect_to');
        if ($redirectTo) {
            return redirect($redirectTo)->with('status', 'Question updated.');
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
        $texts = $request->input('choices', []);
        $correct = $request->input('correct_choice');

        $result = [];
        foreach (self::CHOICE_LETTERS as $letter) {
            $text = trim((string) ($texts[$letter] ?? ''));
            if ($text === '') {
                continue;
            }

            $result[] = [
                'id' => null,
                'text' => $text,
                'is_correct' => (string) $correct === (string) $letter,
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
