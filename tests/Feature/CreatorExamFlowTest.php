<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreatorExamFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_creator_exam_preservation_and_redirection(): void
    {
        // 1. Create a creator user
        $creatorEmail = 'creator_' . uniqid() . '@iskolarngbayan.pup.edu.ph';
        $creatorId = DB::table('users')->insertGetId([
            'name' => 'Professor Green',
            'email' => $creatorEmail,
            'password' => Hash::make('password123'),
            'role' => 'creator',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $creator = \App\Models\User::find($creatorId);

        // 2. Create a subject owned by this creator
        $subjectId = DB::table('subjects')->insertGetId([
            'creator_id' => $creatorId,
            'name' => 'Software Development Practices',
            'class_code' => 'SDP_404',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. View the Subject page (individual course view) and verify the FAB button
        $subjectUrl = route('subject.viewSubject', $subjectId);
        $response = $this->actingAs($creator)->get($subjectUrl);
        $response->assertStatus(200);
        $response->assertSee('fab-create-exam');
        $response->assertSee($subjectId . '/exams/create');

        // 4. View the Create Exam page
        $createExamUrl = route('exam.viewCreateExam', $subjectId);
        $response = $this->actingAs($creator)->get($createExamUrl);
        $response->assertStatus(200);

        // 4. View the Question Bank with exam parameters
        $questionBankUrl = route('question.viewQuestionBank', $subjectId) . '?' . http_build_query([
            'exam' => 'new',
            'title' => 'Preserved Title',
            'starts_date' => '2026-06-25',
            'starts_time' => '10:00',
            'ends_date' => '2026-06-25',
            'ends_time' => '12:00',
            'duration' => '120',
            'instructions' => 'Read carefully.',
            'question_ids' => [1, 2]
        ]);

        $response = $this->actingAs($creator)->get($questionBankUrl);
        $response->assertStatus(200);
        // The view should contain references to the passed query parameters
        $response->assertSee('Preserved%2520Title');

        // 5. Test create question redirection back to the question bank
        $createQuestionUrl = route('question.viewCreateQuestion', $subjectId) . '?redirect_to=' . urlencode($questionBankUrl);
        $response = $this->actingAs($creator)->get($createQuestionUrl);
        $response->assertStatus(200);

        // Submit create question with redirect_to
        $submitCreateResponse = $this->actingAs($creator)->post(
            route('question.submitCreateQuestion', $subjectId) . '?redirect_to=' . urlencode($questionBankUrl),
            [
                'prompt' => 'What is testing?',
                'choices' => [
                    'A' => 'Verification',
                    'B' => 'Coding',
                ],
                'correct_choice' => 'A',
            ]
        );
        $submitCreateResponse->assertRedirect($questionBankUrl);

        // 6. Test edit question redirection
        $newQuestionId = DB::table('questions')
            ->where('subject_id', $subjectId)
            ->where('question_text', 'What is testing?')
            ->value('id');

        $this->assertNotNull($newQuestionId);

        $editQuestionUrl = route('question.viewEditQuestion', $newQuestionId) . '?redirect_to=' . urlencode($createExamUrl);
        $response = $this->actingAs($creator)->get($editQuestionUrl);
        $response->assertStatus(200);

        $submitEditResponse = $this->actingAs($creator)->post(
            route('question.submitEditQuestion', $newQuestionId) . '?redirect_to=' . urlencode($createExamUrl),
            [
                'prompt' => 'What is software testing?',
                'choices' => [
                    'A' => 'Verification & Validation',
                    'B' => 'Debugging',
                ],
                'correct_choice' => 'A',
            ]
        );
        $submitEditResponse->assertRedirect($createExamUrl);
    }

    public function test_exam_publishing_fails_without_title(): void
    {
        $creatorEmail = 'creator_validation@iskolarngbayan.pup.edu.ph';
        $creatorId = DB::table('users')->insertGetId([
            'name' => 'Professor Red',
            'email' => $creatorEmail,
            'password' => Hash::make('password123'),
            'role' => 'creator',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $creator = \App\Models\User::find($creatorId);

        $subjectId = DB::table('subjects')->insertGetId([
            'creator_id' => $creatorId,
            'name' => 'Web Security',
            'class_code' => 'SEC_101',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->actingAs($creator)->post(
            route('exam.submitCreateExam', $subjectId),
            [
                'title' => '',
                'duration' => 60,
                'action' => 'publish'
            ]
        );

        $response->assertSessionHasErrors(['title']);
    }

    public function test_creator_cannot_create_subject_with_duplicate_name(): void
    {
        $creatorEmail = 'creator_dup@iskolarngbayan.pup.edu.ph';
        $creatorId = DB::table('users')->insertGetId([
            'name' => 'Professor Orange',
            'email' => $creatorEmail,
            'password' => Hash::make('password123'),
            'role' => 'creator',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $creator = \App\Models\User::find($creatorId);

        // Pre-insert a subject
        DB::table('subjects')->insert([
            'creator_id' => $creatorId,
            'name' => 'Unique Class Name',
            'class_code' => 'UNI_101',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Try creating another subject with the same name
        $response = $this->actingAs($creator)->post(
            route('subject.submitCreateSubject'),
            [
                'name' => 'Unique Class Name',
                'description' => 'Duplicate description',
            ]
        );

        $response->assertSessionHas('alert', 'A class with this name already exists. Class names must be unique!');
    }

    public function test_exam_publishing_fails_without_questions(): void
    {
        $creatorEmail = 'creator_validation_q@iskolarngbayan.pup.edu.ph';
        $creatorId = DB::table('users')->insertGetId([
            'name' => 'Professor Blue',
            'email' => $creatorEmail,
            'password' => Hash::make('password123'),
            'role' => 'creator',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $creator = \App\Models\User::find($creatorId);

        $subjectId = DB::table('subjects')->insertGetId([
            'creator_id' => $creatorId,
            'name' => 'Web Security II',
            'class_code' => 'SEC_102',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->actingAs($creator)->post(
            route('exam.submitCreateExam', $subjectId),
            [
                'title' => 'Important Test',
                'duration' => 60,
                'action' => 'publish',
                'question_ids' => []
            ]
        );

        $response->assertSessionHasErrors(['question_ids']);
    }
}
