<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_students_can_be_listed(): void
    {
        Student::create([
            'name' => 'John Smith',
            'email' => 'john@example.com',
            'phone' => '9800000000',
        ]);

        $response = $this->getJson('/api/students');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }

    public function test_student_can_be_created(): void
    {
        $response = $this->postJson('/api/students', [
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'phone' => '9811111111',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'Jane Smith');

        $this->assertDatabaseHas('students', [
            'email' => 'jane@example.com',
        ]);
    }

    public function test_student_creation_requires_valid_data(): void
    {
        $response = $this->postJson('/api/students', [
            'name' => '',
            'email' => 'invalid-email',
            'phone' => '',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'phone']);
    }

    public function test_a_single_student_can_be_retrieved(): void
    {
        $student = Student::create([
            'name' => 'John Smith',
            'email' => 'john@example.com',
            'phone' => '9800000000',
        ]);

        $response = $this->getJson('/api/students/' . $student->id);

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $student->id);
    }

    public function test_missing_student_returns_404(): void
    {
        $response = $this->getJson('/api/students/999');

        $response->assertStatus(404);
    }

    public function test_student_can_be_updated(): void
    {
        $student = Student::create([
            'name' => 'John Smith',
            'email' => 'john@example.com',
            'phone' => '9800000000',
        ]);

        $response = $this->putJson('/api/students/' . $student->id, [
            'name' => 'John Updated',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'John Updated');
    }

    public function test_student_update_requires_valid_data(): void
    {
        $student = Student::create([
            'name' => 'John Smith',
            'email' => 'john@example.com',
            'phone' => '9800000000',
        ]);

        $response = $this->putJson('/api/students/' . $student->id, [
            'name' => '',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name']);
    }

    public function test_student_can_be_deleted(): void
    {
        $student = Student::create([
            'name' => 'John Smith',
            'email' => 'john@example.com',
            'phone' => '9800000000',
        ]);

        $response = $this->deleteJson('/api/students/' . $student->id);

        $response->assertStatus(204);

        $this->assertDatabaseMissing('students', [
            'id' => $student->id,
        ]);
    }

    public function test_deleted_student_cannot_be_retrieved(): void
    {
        $student = Student::create([
            'name' => 'John Smith',
            'email' => 'john@example.com',
            'phone' => '9800000000',
        ]);

        $student->delete();

        $response = $this->getJson('/api/students/' . $student->id);

        $response->assertStatus(404);
    }
}
