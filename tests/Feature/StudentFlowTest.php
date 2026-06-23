<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StudentFlowTest extends TestCase
{
    use RefreshDatabase;
    public function test_full_student_flow(): void
    {
        // 1. Register a new student
        $email = 'studenttest_' . uniqid() . '@iskolarngbayan.pup.edu.ph';
        $registerResponse = $this->post(route('registration.submitRegistration'), [
            'name' => 'Student Test',
            'email' => $email,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $registerResponse->assertRedirect(route('role.selection'));

        // 2. Select taker role
        $roleResponse = $this->post(route('role.choose'), [
            'role' => 'taker',
        ]);

        $roleResponse->assertRedirect(route('taker.dashboard'));

        // 3. Setup a mock class/subject and exam in database using DB query builder
        $student = DB::table('users')->where('email', $email)->first();
        $this->assertNotNull($student);
        $this->assertEquals('taker', $student->role);

        // Create a creator user
        $creatorEmail = 'creator_' . uniqid() . '@iskolarngbayan.pup.edu.ph';
        $creatorId = DB::table('users')->insertGetId([
            'name' => 'Dr. Eleanor Vance',
            'email' => $creatorEmail,
            'password' => Hash::make('password123'),
            'role' => 'creator',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create a subject
        $classCode = 'CS_' . strtoupper(uniqid());
        $subjectId = DB::table('subjects')->insertGetId([
            'creator_id' => $creatorId,
            'name' => 'Theory of Computation',
            'class_code' => $classCode,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create a question
        $questionId = DB::table('questions')->insertGetId([
            'subject_id' => $subjectId,
            'question_text' => 'What is 2+2?',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create choices
        $choiceId = DB::table('question_choices')->insertGetId([
            'question_id' => $questionId,
            'choice_text' => '4',
            'is_correct' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create an exam
        $examId = DB::table('exams')->insertGetId([
            'subject_id' => $subjectId,
            'creator_id' => $creatorId,
            'title' => 'TOC Quiz 1',
            'duration_minutes' => 30,
            'status' => 'published',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Associate question to exam
        DB::table('exam_questions')->insert([
            'exam_id' => $examId,
            'question_id' => $questionId,
            'sort_order' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 4. Access Student Dashboard
        $dashboardResponse = $this->actingAs(\App\Models\User::find($student->id))
            ->get(route('taker.dashboard'));
        $dashboardResponse->assertStatus(200);

        // 5. Join the subject/class
        $joinResponse = $this->actingAs(\App\Models\User::find($student->id))
            ->post(route('taker.subjects.join'), [
                'class_code' => $classCode,
            ]);
        $joinResponse->assertRedirect(route('taker.dashboard'));
        $joinResponse->assertSessionHas('joined');

        // 6. Access Classes Index
        $classesResponse = $this->actingAs(\App\Models\User::find($student->id))
            ->get(route('taker.subjects.index'));
        $classesResponse->assertStatus(200);
        $classesResponse->assertSee('Theory of Computation');

        // 7. Access Class Details
        $classDetailsResponse = $this->actingAs(\App\Models\User::find($student->id))
            ->get(route('taker.subjects.show', $subjectId));
        $classDetailsResponse->assertStatus(200);
        $classDetailsResponse->assertSee('TOC Quiz 1');

        // 8. Access Exam Instructions
        $instructionsResponse = $this->actingAs(\App\Models\User::find($student->id))
            ->get(route('taker.exams.instructions', $examId));
        $instructionsResponse->assertStatus(200);
        $instructionsResponse->assertSee('TOC Quiz 1');
        $instructionsResponse->assertDontSee('Advanced SQL optimization');

        // 9. Start Exam (creates attempt)
        $startResponse = $this->actingAs(\App\Models\User::find($student->id))
            ->post(route('taker.exams.start', $examId));

        $attempt = DB::table('exam_attempts')
            ->where('exam_id', $examId)
            ->where('taker_id', $student->id)
            ->first();
        $this->assertNotNull($attempt);
        $startResponse->assertRedirect(route('taker.exams.live', $attempt->id));

        // 10. Access Live Exam View
        $liveResponse = $this->actingAs(\App\Models\User::find($student->id))
            ->get(route('taker.exams.live', $attempt->id));
        $liveResponse->assertStatus(200);

        // 11. Save an Answer
        $saveResponse = $this->actingAs(\App\Models\User::find($student->id))
            ->postJson(route('taker.exams.saveAnswer', $attempt->id), [
                'question_id' => $questionId,
                'choice_id' => $choiceId,
            ]);
        $saveResponse->assertStatus(200);
        $saveResponse->assertJson(['success' => true]);

        // 12. Submit the Exam
        $submitResponse = $this->actingAs(\App\Models\User::find($student->id))
            ->post(route('taker.exams.submit', $attempt->id), [
                'answers' => json_encode(['0' => $choiceId]),
            ]);
        $submitResponse->assertRedirect(route('taker.exams.result', $attempt->id));

        // 13. View Results
        $resultResponse = $this->actingAs(\App\Models\User::find($student->id))
            ->get(route('taker.exams.result', $attempt->id));
        $resultResponse->assertStatus(200);
        $resultResponse->assertSee('Passed');

        // 14. View Review
        $reviewResponse = $this->actingAs(\App\Models\User::find($student->id))
            ->get(route('taker.exams.review', $attempt->id));
        $reviewResponse->assertStatus(200);
        $reviewResponse->assertSee('Correct');

        // 15. View Performance
        $performanceResponse = $this->actingAs(\App\Models\User::find($student->id))
            ->get(route('taker.performance'));
        $performanceResponse->assertStatus(200);
        $performanceResponse->assertSee('Theory of Computation');

        // Clean up created records
        DB::table('attempt_answers')->where('attempt_id', $attempt->id)->delete();
        DB::table('exam_attempts')->where('id', $attempt->id)->delete();
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        DB::table('exams')->where('id', $examId)->delete();
        DB::table('question_choices')->where('question_id', $questionId)->delete();
        DB::table('questions')->where('id', $questionId)->delete();
        DB::table('enrollments')->where('subject_id', $subjectId)->delete();
        DB::table('subjects')->where('id', $subjectId)->delete();
        DB::table('users')->whereIn('id', [$student->id, $creatorId])->delete();
    }

    public function test_already_enrolled_redirects_with_session(): void
    {
        // Create student
        $email = 'studenttest_enroll_' . uniqid() . '@iskolarngbayan.pup.edu.ph';
        $studentId = DB::table('users')->insertGetId([
            'name' => 'Enroll Test Student',
            'email' => $email,
            'password' => Hash::make('password123'),
            'role' => 'taker',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create creator
        $creatorEmail = 'creator_enroll_' . uniqid() . '@iskolarngbayan.pup.edu.ph';
        $creatorId = DB::table('users')->insertGetId([
            'name' => 'Enroll Test Creator',
            'email' => $creatorEmail,
            'password' => Hash::make('password123'),
            'role' => 'creator',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create subject
        $classCode = 'CS_ENROLL_' . strtoupper(uniqid());
        $subjectId = DB::table('subjects')->insertGetId([
            'creator_id' => $creatorId,
            'name' => 'Enrollment Testing',
            'class_code' => $classCode,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Enroll student first
        DB::table('enrollments')->insert([
            'subject_id' => $subjectId,
            'taker_id' => $studentId,
            'enrolled_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Act as student and post to join route
        $response = $this->actingAs(\App\Models\User::find($studentId))
            ->from(route('taker.dashboard'))
            ->post(route('taker.subjects.join'), [
                'class_code' => $classCode,
            ]);

        // Should redirect back (to taker.dashboard) with session already_enrolled
        $response->assertRedirect(route('taker.dashboard'));
        $response->assertSessionHas('already_enrolled');
        $this->assertEquals('Enrollment Testing', session('already_enrolled')['name']);

        // Clean up
        DB::table('enrollments')->where('subject_id', $subjectId)->delete();
        DB::table('subjects')->where('id', $subjectId)->delete();
        DB::table('users')->whereIn('id', [$studentId, $creatorId])->delete();
    }

    public function test_creator_can_view_student_attempt_review(): void
    {
        // 1. Create a student user and a creator user
        $studentEmail = 'student_' . uniqid() . '@iskolarngbayan.pup.edu.ph';
        $studentId = DB::table('users')->insertGetId([
            'name' => 'Taker Student',
            'email' => $studentEmail,
            'password' => Hash::make('password123'),
            'role' => 'taker',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $creatorEmail = 'creator_' . uniqid() . '@iskolarngbayan.pup.edu.ph';
        $creatorId = DB::table('users')->insertGetId([
            'name' => 'Faculty Creator',
            'email' => $creatorEmail,
            'password' => Hash::make('password123'),
            'role' => 'creator',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Another creator (who doesn't own the exam)
        $otherCreatorEmail = 'other_creator_' . uniqid() . '@iskolarngbayan.pup.edu.ph';
        $otherCreatorId = DB::table('users')->insertGetId([
            'name' => 'Other Faculty Creator',
            'email' => $otherCreatorEmail,
            'password' => Hash::make('password123'),
            'role' => 'creator',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Create a subject owned by the creator
        $subjectId = DB::table('subjects')->insertGetId([
            'creator_id' => $creatorId,
            'name' => 'Creator Access Test Subject',
            'class_code' => 'CS_' . strtoupper(uniqid()),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. Create an exam
        $examId = DB::table('exams')->insertGetId([
            'subject_id' => $subjectId,
            'creator_id' => $creatorId,
            'title' => 'Creator Access Test Exam',
            'duration_minutes' => 30,
            'status' => 'published',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 4. Create an exam attempt for the student
        $attemptId = DB::table('exam_attempts')->insertGetId([
            'exam_id' => $examId,
            'taker_id' => $studentId,
            'score' => 5,
            'total_questions' => 10,
            'status' => 'submitted',
            'started_at' => now()->subMinutes(10),
            'submitted_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 5. Act as the creator, get the review route
        $response = $this->actingAs(\App\Models\User::find($creatorId))
            ->get(route('exam.attempts.review', $attemptId));

        $response->assertStatus(200);
        $response->assertSee('Back to Exam Results');
        $response->assertSee("Student's Answer"); // Let Laravel handle escaping

        // 6. Act as another creator who doesn't own the exam
        $unauthResponse = $this->actingAs(\App\Models\User::find($otherCreatorId))
            ->get(route('exam.attempts.review', $attemptId));
        $unauthResponse->assertStatus(403);

        // 7. Act as the student (since this is the creator-only route, it should fail role:creator check or return 403/redirect)
        $studentResponse = $this->actingAs(\App\Models\User::find($studentId))
            ->get(route('exam.attempts.review', $attemptId));
        // role middleware redirects if unauthorized
        $this->assertFalse($studentResponse->isSuccessful());

        // 8. Clean up
        DB::table('exam_attempts')->where('id', $attemptId)->delete();
        DB::table('exams')->where('id', $examId)->delete();
        DB::table('subjects')->where('id', $subjectId)->delete();
        DB::table('users')->whereIn('id', [$studentId, $creatorId, $otherCreatorId])->delete();
    }

    public function test_timer_over_and_unattempted_questions(): void
    {
        // 1. Create a student user
        $email = 'studenttest_timer_' . uniqid() . '@iskolarngbayan.pup.edu.ph';
        $studentId = DB::table('users')->insertGetId([
            'name' => 'Timer Test Student',
            'email' => $email,
            'password' => Hash::make('password123'),
            'role' => 'taker',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create a creator user
        $creatorEmail = 'creator_timer_' . uniqid() . '@iskolarngbayan.pup.edu.ph';
        $creatorId = DB::table('users')->insertGetId([
            'name' => 'Dr. Eleanor Vance',
            'email' => $creatorEmail,
            'password' => Hash::make('password123'),
            'role' => 'creator',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create a subject
        $classCode = 'CS_TIMER_' . strtoupper(uniqid());
        $subjectId = DB::table('subjects')->insertGetId([
            'creator_id' => $creatorId,
            'name' => 'Theory of Computation',
            'class_code' => $classCode,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create question 1
        $question1Id = DB::table('questions')->insertGetId([
            'subject_id' => $subjectId,
            'question_text' => 'What is 2+2?',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $choice1Id = DB::table('question_choices')->insertGetId([
            'question_id' => $question1Id,
            'choice_text' => '4',
            'is_correct' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create question 2
        $question2Id = DB::table('questions')->insertGetId([
            'subject_id' => $subjectId,
            'question_text' => 'What is 3+3?',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $choice2Id = DB::table('question_choices')->insertGetId([
            'question_id' => $question2Id,
            'choice_text' => '6',
            'is_correct' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create an exam
        $examId = DB::table('exams')->insertGetId([
            'subject_id' => $subjectId,
            'creator_id' => $creatorId,
            'title' => 'TOC Timer Quiz',
            'duration_minutes' => 30,
            'status' => 'published',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Associate questions to exam
        DB::table('exam_questions')->insert([
            ['exam_id' => $examId, 'question_id' => $question1Id, 'sort_order' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['exam_id' => $examId, 'question_id' => $question2Id, 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Join the subject/class
        DB::table('enrollments')->insert([
            'subject_id' => $subjectId,
            'taker_id' => $studentId,
            'enrolled_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create attempt
        $attemptId = DB::table('exam_attempts')->insertGetId([
            'exam_id' => $examId,
            'taker_id' => $studentId,
            'started_at' => now()->subMinutes(31),
            'status' => 'in_progress',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // Act as student and save answer to Question 1 only
        $saveResponse = $this->actingAs(\App\Models\User::find($studentId))
            ->postJson(route('taker.exams.saveAnswer', $attemptId), [
                'question_id' => $question1Id,
                'choice_id' => $choice1Id,
            ]);
        $saveResponse->assertStatus(200);

        // Submit the exam with Question 2 left unanswered (key '1' is null or not present)
        // This simulates a timer-over submit where only Q1 has an answer.
        $submitResponse = $this->actingAs(\App\Models\User::find($studentId))
            ->post(route('taker.exams.submit', $attemptId), [
                'answers' => json_encode(['0' => $choice1Id]), // only question index 0 has a choice
            ]);

        $submitResponse->assertRedirect(route('taker.exams.result', $attemptId));

        // Check DB representation
        $attempt = DB::table('exam_attempts')->find($attemptId);
        $this->assertEquals('graded', $attempt->status);
        $this->assertEquals(1, $attempt->score);
        $this->assertEquals(2, $attempt->total_questions);

        // Verify attempt_answers contains Q1 correct, Q2 unattempted (selected_choice_id null)
        $ans1 = DB::table('attempt_answers')->where('attempt_id', $attemptId)->where('question_id', $question1Id)->first();
        $this->assertNotNull($ans1);
        $this->assertEquals($choice1Id, $ans1->selected_choice_id);
        $this->assertTrue((bool)$ans1->is_correct);

        $ans2 = DB::table('attempt_answers')->where('attempt_id', $attemptId)->where('question_id', $question2Id)->first();
        $this->assertNotNull($ans2);
        $this->assertNull($ans2->selected_choice_id);
        $this->assertNull($ans2->is_correct);

        // Clean up
        DB::table('attempt_answers')->where('attempt_id', $attemptId)->delete();
        DB::table('exam_attempts')->where('id', $attemptId)->delete();
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        DB::table('exams')->where('id', $examId)->delete();
        DB::table('question_choices')->whereIn('question_id', [$question1Id, $question2Id])->delete();
        DB::table('questions')->whereIn('id', [$question1Id, $question2Id])->delete();
        DB::table('enrollments')->where('subject_id', $subjectId)->delete();
        DB::table('subjects')->where('id', $subjectId)->delete();
        DB::table('users')->whereIn('id', [$studentId, $creatorId])->delete();
    }

    public function test_student_cannot_submit_with_unanswered_questions_when_time_remains(): void
    {
        // 1. Create a student user
        $email = 'studenttest_block_' . uniqid() . '@iskolarngbayan.pup.edu.ph';
        $studentId = DB::table('users')->insertGetId([
            'name' => 'Block Test Student',
            'email' => $email,
            'password' => Hash::make('password123'),
            'role' => 'taker',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create a creator user
        $creatorEmail = 'creator_block_' . uniqid() . '@iskolarngbayan.pup.edu.ph';
        $creatorId = DB::table('users')->insertGetId([
            'name' => 'Dr. Eleanor Vance',
            'email' => $creatorEmail,
            'password' => Hash::make('password123'),
            'role' => 'creator',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create a subject
        $classCode = 'CS_BLOCK_' . strtoupper(uniqid());
        $subjectId = DB::table('subjects')->insertGetId([
            'creator_id' => $creatorId,
            'name' => 'Theory of Computation',
            'class_code' => $classCode,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create question 1
        $question1Id = DB::table('questions')->insertGetId([
            'subject_id' => $subjectId,
            'question_text' => 'What is 2+2?',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $choice1Id = DB::table('question_choices')->insertGetId([
            'question_id' => $question1Id,
            'choice_text' => '4',
            'is_correct' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create question 2
        $question2Id = DB::table('questions')->insertGetId([
            'subject_id' => $subjectId,
            'question_text' => 'What is 3+3?',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $choice2Id = DB::table('question_choices')->insertGetId([
            'question_id' => $question2Id,
            'choice_text' => '6',
            'is_correct' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create an exam
        $examId = DB::table('exams')->insertGetId([
            'subject_id' => $subjectId,
            'creator_id' => $creatorId,
            'title' => 'TOC Block Quiz',
            'duration_minutes' => 30,
            'status' => 'published',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Associate questions to exam
        DB::table('exam_questions')->insert([
            ['exam_id' => $examId, 'question_id' => $question1Id, 'sort_order' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['exam_id' => $examId, 'question_id' => $question2Id, 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Join the subject/class
        DB::table('enrollments')->insert([
            'subject_id' => $subjectId,
            'taker_id' => $studentId,
            'enrolled_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create attempt with started_at as now (time still remains)
        $attemptId = DB::table('exam_attempts')->insertGetId([
            'exam_id' => $examId,
            'taker_id' => $studentId,
            'started_at' => now(),
            'status' => 'in_progress',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // Act as student and save answer to Question 1 only
        $saveResponse = $this->actingAs(\App\Models\User::find($studentId))
            ->postJson(route('taker.exams.saveAnswer', $attemptId), [
                'question_id' => $question1Id,
                'choice_id' => $choice1Id,
            ]);
        $saveResponse->assertStatus(200);

        // Submit the exam with Question 2 left unanswered
        // Since there is still time, this should redirect back to live exam page
        $submitResponse = $this->actingAs(\App\Models\User::find($studentId))
            ->post(route('taker.exams.submit', $attemptId), [
                'answers' => json_encode(['0' => $choice1Id]), // only question index 0 has a choice
            ]);

        $submitResponse->assertRedirect(route('taker.exams.live', $attemptId));

        // Clean up
        DB::table('attempt_answers')->where('attempt_id', $attemptId)->delete();
        DB::table('exam_attempts')->where('id', $attemptId)->delete();
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        DB::table('exams')->where('id', $examId)->delete();
        DB::table('question_choices')->whereIn('question_id', [$question1Id, $question2Id])->delete();
        DB::table('questions')->whereIn('id', [$question1Id, $question2Id])->delete();
        DB::table('enrollments')->where('subject_id', $subjectId)->delete();
        DB::table('subjects')->where('id', $subjectId)->delete();
        DB::table('users')->whereIn('id', [$studentId, $creatorId])->delete();
    }

    public function test_scheduled_and_completed_exam_handling(): void
    {
        // 1. Register student
        $studentEmail = 'studenttest_sch_' . uniqid() . '@iskolarngbayan.pup.edu.ph';
        $studentId = DB::table('users')->insertGetId([
            'name' => 'Sch Student',
            'email' => $studentEmail,
            'password' => Hash::make('password123'),
            'role' => 'taker',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Create creator
        $creatorEmail = 'creator_sch_' . uniqid() . '@iskolarngbayan.pup.edu.ph';
        $creatorId = DB::table('users')->insertGetId([
            'name' => 'Sch Creator',
            'email' => $creatorEmail,
            'password' => Hash::make('password123'),
            'role' => 'creator',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. Create subject
        $classCode = 'CS_SCH_' . strtoupper(uniqid());
        $subjectId = DB::table('subjects')->insertGetId([
            'creator_id' => $creatorId,
            'name' => 'Scheduling Logic Subject',
            'class_code' => $classCode,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Enroll student
        DB::table('enrollments')->insert([
            'subject_id' => $subjectId,
            'taker_id' => $studentId,
            'enrolled_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 4. Create a scheduled exam (starts 1 day in the future)
        $scheduledExamId = DB::table('exams')->insertGetId([
            'subject_id' => $subjectId,
            'creator_id' => $creatorId,
            'title' => 'Scheduled TOC Quiz',
            'duration_minutes' => 30,
            'status' => 'published',
            'starts_at' => now()->addDay(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $studentModel = \App\Models\User::find($studentId);

        // A. Assert student cannot get instructions
        $instructionsResponse = $this->actingAs($studentModel)
            ->get(route('taker.exams.instructions', $scheduledExamId));
        $instructionsResponse->assertStatus(403);

        // B. Assert student cannot start the exam
        $startResponse = $this->actingAs($studentModel)
            ->post(route('taker.exams.start', $scheduledExamId));
        $startResponse->assertStatus(403);

        // C. Assert student dashboard does not display it in active exams list
        $dashboardResponse = $this->actingAs($studentModel)
            ->get(route('taker.dashboard'));
        $dashboardResponse->assertStatus(200);
        $activeExams = $dashboardResponse->viewData('activeExams');
        $this->assertFalse($activeExams->contains('id', $scheduledExamId));

        // D. Create a completed exam
        $completedExamId = DB::table('exams')->insertGetId([
            'subject_id' => $subjectId,
            'creator_id' => $creatorId,
            'title' => 'Completed TOC Quiz',
            'duration_minutes' => 30,
            'status' => 'published',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $attemptId = DB::table('exam_attempts')->insertGetId([
            'exam_id' => $completedExamId,
            'taker_id' => $studentId,
            'score' => 5,
            'total_questions' => 5,
            'status' => 'submitted',
            'started_at' => now()->subMinutes(10),
            'submitted_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // E. Assert that Completed exam is displayed on taker exams index and subject details with status "completed" not "closed"
        $myExamsResponse = $this->actingAs($studentModel)
            ->get(route('taker.exams.index'));
        $myExamsResponse->assertStatus(200);
        $allExamsMy = $myExamsResponse->viewData('allExams');
        $completedMy = $allExamsMy->firstWhere('id', $completedExamId);
        $this->assertNotNull($completedMy);
        $this->assertEquals('completed', $completedMy->status);

        $subjectShowResponse = $this->actingAs($studentModel)
            ->get(route('taker.subjects.show', $subjectId));
        $subjectShowResponse->assertStatus(200);
        $allExamsSub = $subjectShowResponse->viewData('allExams');
        $completedSub = $allExamsSub->firstWhere('id', $completedExamId);
        $this->assertNotNull($completedSub);
        $this->assertEquals('completed', $completedSub->status);

        // Clean up
        DB::table('exam_attempts')->where('id', $attemptId)->delete();
        DB::table('exams')->whereIn('id', [$scheduledExamId, $completedExamId])->delete();
        DB::table('enrollments')->where('subject_id', $subjectId)->delete();
        DB::table('subjects')->where('id', $subjectId)->delete();
        DB::table('users')->whereIn('id', [$studentId, $creatorId])->delete();
    }

    public function test_registration_and_login_validation_messages(): void
    {
        // 1. Create a user to cause a duplicate email
        $duplicateEmail = 'duplicate_' . uniqid() . '@iskolarngbayan.pup.edu.ph';
        $userId = DB::table('users')->insertGetId([
            'name' => 'Existing User',
            'email' => $duplicateEmail,
            'password' => Hash::make('password123'),
            'role' => 'taker',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Try registering with the duplicate email, assert "account already exists"
        $registerResponse = $this->post(route('registration.submitRegistration'), [
            'name' => 'New User',
            'email' => $duplicateEmail,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $registerResponse->assertSessionHasErrors(['email' => 'account already exists']);

        // 3. Try logging in with invalid credentials, assert "wrong credentials. try again"
        $loginResponse = $this->post(route('login.submitLogin'), [
            'email' => $duplicateEmail,
            'password' => 'wrongpassword',
        ]);
        $loginResponse->assertSessionHasErrors(['email' => 'wrong credentials. try again']);
        $loginResponse->assertSessionHasErrors(['password' => 'wrong credentials. try again']);

        // Clean up
        DB::table('users')->where('id', $userId)->delete();
    }
}
