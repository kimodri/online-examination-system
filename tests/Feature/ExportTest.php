<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ExportTest extends TestCase
{
    use RefreshDatabase;

    private $student;
    private $creator;
    private $otherCreator;
    private $subject;
    private $exam;
    private $attempt;

    protected function setUp(): void
    {
        parent::setUp();

        // Create student
        $studentEmail = 'student_' . uniqid() . '@iskolarngbayan.pup.edu.ph';
        $studentId = DB::table('users')->insertGetId([
            'name' => 'Taker Student',
            'email' => $studentEmail,
            'password' => Hash::make('password123'),
            'role' => 'taker',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->student = \App\Models\User::find($studentId);

        // Create creator
        $creatorEmail = 'creator_' . uniqid() . '@iskolarngbayan.pup.edu.ph';
        $creatorId = DB::table('users')->insertGetId([
            'name' => 'Faculty Creator',
            'email' => $creatorEmail,
            'password' => Hash::make('password123'),
            'role' => 'creator',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->creator = \App\Models\User::find($creatorId);

        // Create other creator
        $otherCreatorEmail = 'other_' . uniqid() . '@iskolarngbayan.pup.edu.ph';
        $otherCreatorId = DB::table('users')->insertGetId([
            'name' => 'Other Creator',
            'email' => $otherCreatorEmail,
            'password' => Hash::make('password123'),
            'role' => 'creator',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->otherCreator = \App\Models\User::find($otherCreatorId);

        // Create subject owned by creator
        $subjectId = DB::table('subjects')->insertGetId([
            'creator_id' => $creatorId,
            'name' => 'Math 101',
            'class_code' => 'MATH101',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->subject = DB::table('subjects')->find($subjectId);

        // Enroll student
        DB::table('enrollments')->insert([
            'subject_id' => $subjectId,
            'taker_id' => $studentId,
            'enrolled_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create exam
        $examId = DB::table('exams')->insertGetId([
            'subject_id' => $subjectId,
            'creator_id' => $creatorId,
            'title' => 'Midterm Exam',
            'duration_minutes' => 30,
            'status' => 'published',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->exam = DB::table('exams')->find($examId);

        // Create attempt
        $this->attempt = DB::table('exam_attempts')->insertGetId([
            'exam_id' => $examId,
            'taker_id' => $studentId,
            'score' => 8,
            'total_questions' => 10,
            'status' => 'submitted',
            'started_at' => now()->subMinutes(15),
            'submitted_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_taker_can_export_performance_csv(): void
    {
        $response = $this->actingAs($this->student)
            ->get(route('taker.performance.export'));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $response->assertHeader('Content-Disposition', 'attachment; filename="performance_ledger.csv"');
        
        ob_start();
        $response->sendContent();
        $content = ob_get_clean();

        $this->assertStringContainsString('Math 101', $content);
        $this->assertStringContainsString('Midterm Exam', $content);
    }

    public function test_creator_can_export_dashboard_exams_csv(): void
    {
        $response = $this->actingAs($this->creator)
            ->get(route('creator.dashboard.export'));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $response->assertHeader('Content-Disposition', 'attachment; filename="all_exams.csv"');

        ob_start();
        $response->sendContent();
        $content = ob_get_clean();

        $this->assertStringContainsString('Midterm Exam', $content);
        $this->assertStringContainsString('Math 101', $content);
    }

    public function test_creator_can_export_exam_results_csv(): void
    {
        $response = $this->actingAs($this->creator)
            ->get(route('exam.results.export', $this->exam->id));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $response->assertHeader('Content-Disposition', 'attachment; filename="exam_results_midterm_exam.csv"');

        ob_start();
        $response->sendContent();
        $content = ob_get_clean();

        $this->assertStringContainsString($this->student->name, $content);
        $this->assertStringContainsString($this->student->email, $content);
    }

    public function test_creator_cannot_export_other_creator_exam_results(): void
    {
        $response = $this->actingAs($this->otherCreator)
            ->get(route('exam.results.export', $this->exam->id));

        $response->assertStatus(403);
    }

    public function test_creator_can_export_enrolled_students_csv(): void
    {
        $response = $this->actingAs($this->creator)
            ->get(route('subject.students.export', $this->subject->id));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $response->assertHeader('Content-Disposition', 'attachment; filename="enrolled_students_math_101.csv"');

        ob_start();
        $response->sendContent();
        $content = ob_get_clean();

        $this->assertStringContainsString($this->student->name, $content);
        $this->assertStringContainsString($this->student->email, $content);
    }

    public function test_creator_cannot_export_other_creator_enrolled_students(): void
    {
        $response = $this->actingAs($this->otherCreator)
            ->get(route('subject.students.export', $this->subject->id));

        $response->assertStatus(403);
    }
}
