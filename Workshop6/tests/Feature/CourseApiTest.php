<?php

namespace Tests\Feature;

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_courses_can_be_listed(): void
    {
        Course::create([
            'name' => 'Web Development',
            'duration' => 12,
            'fee' => 15000,
            'difficulty' => 'Medium',
        ]);

        $response = $this->getJson('/api/courses');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }

    public function test_course_can_be_created(): void
    {
        $response = $this->postJson('/api/courses', [
            'name' => 'Database Management',
            'description' => 'Introduction to databases',
            'duration' => 10,
            'fee' => 12000,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'Database Management');

        $this->assertDatabaseHas('courses', [
            'name' => 'Database Management',
        ]);
    }

    public function test_course_creation_requires_valid_data(): void
    {
        $response = $this->postJson('/api/courses', [
            'name' => '',
            'duration' => 0,
            'fee' => -100,
            'difficulty' => 'Very Hard',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'name',
                'duration',
                'fee',
                'difficulty',
            ]);
    }

    public function test_a_single_course_can_be_retrieved(): void
    {
        $course = Course::create([
            'name' => 'Web Development',
            'duration' => 12,
            'fee' => 15000,
            'difficulty' => 'Medium',
        ]);

        $response = $this->getJson('/api/courses/' . $course->id);

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $course->id);
    }

    public function test_missing_course_returns_404(): void
    {
        $response = $this->getJson('/api/courses/999');

        $response->assertStatus(404);
    }

    public function test_course_can_be_updated(): void
    {
        $course = Course::create([
            'name' => 'Web Development',
            'duration' => 12,
            'fee' => 15000,
            'difficulty' => 'Medium',
        ]);

        $response = $this->putJson('/api/courses/' . $course->id, [
            'name' => 'Advanced Web Development',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'Advanced Web Development');
    }

    public function test_course_update_requires_valid_data(): void
    {
        $course = Course::create([
            'name' => 'Web Development',
            'duration' => 12,
            'fee' => 15000,
            'difficulty' => 'Medium',
        ]);

        $response = $this->putJson('/api/courses/' . $course->id, [
            'duration' => 0,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['duration']);
    }

    public function test_course_can_be_deleted(): void
    {
        $course = Course::create([
            'name' => 'Web Development',
            'duration' => 12,
            'fee' => 15000,
            'difficulty' => 'Medium',
        ]);

        $response = $this->deleteJson('/api/courses/' . $course->id);

        $response->assertStatus(204);

        $this->assertDatabaseMissing('courses', [
            'id' => $course->id,
        ]);
    }
}
