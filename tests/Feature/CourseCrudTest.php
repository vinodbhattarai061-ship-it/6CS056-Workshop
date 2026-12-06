<?php

namespace Tests\Feature;

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_list_create_view_edit_and_delete(): void
    {
        $this->get('/courses')
            ->assertStatus(200)
            ->assertSee('No courses found.');

        $this->get('/courses/create')
            ->assertStatus(200)
            ->assertSee('Create Course');

        $response = $this->post('/courses', [
            'name' => 'Full-Stack Laravel',
            'description' => 'Learn Laravel, Blade, and MySQL.',
            'duration' => 12,
            'fee' => '15000.00',
            'difficulty' => 'Medium',
            'is_active' => '1',
        ]);

        $response->assertRedirect('/courses')
            ->assertSessionHas('success', 'Course Full-Stack Laravel created successfully!');

        $course = Course::firstOrFail();
        $this->assertTrue($course->is_active);

        $this->get('/courses')
            ->assertStatus(200)
            ->assertSee('Full-Stack Laravel')
            ->assertSee('Medium');

        $this->get("/courses/{$course->id}")
            ->assertStatus(200)
            ->assertSee('Full-Stack Laravel')
            ->assertSee('12 weeks')
            ->assertSee('Active');

        $this->get("/courses/{$course->id}/edit")
            ->assertStatus(200)
            ->assertSee('Edit Course');

        $updateResponse = $this->put("/courses/{$course->id}", [
            'name' => 'Advanced Laravel',
            'description' => 'Deep dive into Laravel architecture.',
            'duration' => 8,
            'fee' => '20000.50',
            'difficulty' => 'Hard',
            'is_active' => '0',
        ]);

        $updateResponse->assertRedirect("/courses/{$course->id}")
            ->assertSessionHas('success', 'Course updated successfully!');

        $course->refresh();
        $this->assertSame('Advanced Laravel', $course->name);
        $this->assertSame(8, $course->duration);
        $this->assertSame('Hard', $course->difficulty);
        $this->assertFalse($course->is_active);

        $deleteResponse = $this->delete("/courses/{$course->id}");
        $deleteResponse->assertRedirect('/courses')
            ->assertSessionHas('success', 'Course deleted successfully!');

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_course_validation_rejects_invalid_difficulty_and_missing_fields(): void
    {
        $this->post('/courses', [
            'name' => '',
            'duration' => 0,
            'fee' => -10,
            'difficulty' => 'Extreme',
        ])->assertSessionHasErrors(['name', 'duration', 'fee', 'difficulty']);

        $this->get('/courses/99999')->assertStatus(404);
    }
}
