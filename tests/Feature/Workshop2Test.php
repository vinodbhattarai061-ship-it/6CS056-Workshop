<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Workshop2Test extends TestCase
{
    use RefreshDatabase;

    private function actingAsUser(): User
    {
        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user);

        return $user;
    }

    public function test_student_and_course_pages_render_shared_navbar_and_footer(): void
    {
        $this->actingAsUser();

        $studentList = $this->get(route('students.index'));
        $studentList->assertOk()
            ->assertSee('Training Institute')
            ->assertSee('Training Institute Management System')
            ->assertSee(route('students.index'))
            ->assertSee(route('courses.index'))
            ->assertSee('css/app.css');

        $courseList = $this->get(route('courses.index'));
        $courseList->assertOk()
            ->assertSee('Training Institute')
            ->assertSee('Training Institute Management System')
            ->assertSee(route('students.index'))
            ->assertSee(route('courses.index'));
    }

    public function test_create_and_edit_pages_render_forms_with_components(): void
    {
        $user = $this->actingAsUser();

        $student = Student::create([
            'name'          => 'Ajendra Rai',
            'email'         => 'ajendra@example.com',
            'phone'         => '+9779800000000',
            'address'       => 'Kathmandu',
            'date_of_birth' => '2000-01-15',
        ]);

        $this->get(route('students.create'))
            ->assertOk()
            ->assertSee('Create Student')
            ->assertSee('name="date_of_birth"', false);

        $this->get(route('students.edit', $student))
            ->assertOk()
            ->assertSee('Edit Student')
            ->assertSee('value="2000-01-15"', false);

        $course = $user->courses()->create([
            'name'        => 'Full-Stack Web Development',
            'description' => 'Laravel & Blade',
            'duration'    => 12,
            'fee'         => 499.00,
            'difficulty'  => 'Medium',
            'is_active'   => true,
        ]);

        $this->get(route('courses.create'))
            ->assertOk()
            ->assertSee('Create Course')
            ->assertSee('Difficulty');

        $this->get(route('courses.edit', $course))
            ->assertOk()
            ->assertSee('Edit Course')
            ->assertSee('Full-Stack Web Development');
    }

    public function test_duplicate_student_email_is_rejected_on_store_and_other_student_update(): void
    {
        $this->actingAsUser();

        $first = Student::create([
            'name'  => 'First Student',
            'email' => 'shared@example.com',
            'phone' => '1111111111',
        ]);

        $second = Student::create([
            'name'  => 'Second Student',
            'email' => 'second@example.com',
            'phone' => '2222222222',
        ]);

        $this->post(route('students.store'), [
            'name'  => 'Duplicate Student',
            'email' => 'shared@example.com',
            'phone' => '3333333333',
        ])->assertSessionHasErrors('email');

        // Updating a student with another student's email fails validation
        $this->put(route('students.update', $second), [
            'name'  => 'Second Student',
            'email' => $first->email,
            'phone' => '2222222222',
        ])->assertSessionHasErrors('email');

        // Updating a student while keeping their own email succeeds
        $this->put(route('students.update', $first), [
            'name'  => 'First Student Updated',
            'email' => $first->email,
            'phone' => '1111111111',
        ])->assertRedirect(route('students.show', $first));
    }

    public function test_missing_student_or_course_returns_404_via_route_model_binding(): void
    {
        $this->actingAsUser();

        $this->get('/students/9999')->assertNotFound();
        $this->get('/courses/9999')->assertNotFound();
    }

    public function test_student_model_casts_date_of_birth_and_computes_age(): void
    {
        $this->actingAsUser();

        $student = Student::create([
            'name'          => 'Age Test',
            'email'         => 'age@example.com',
            'phone'         => '1234567890',
            'date_of_birth' => now()->subYears(22)->format('Y-m-d'),
        ]);

        $this->assertSame(22, $student->age);

        $this->get(route('students.show', $student))
            ->assertOk()
            ->assertSee($student->date_of_birth->format('d M Y'))
            ->assertSee('22');
    }

    public function test_course_can_be_marked_inactive_with_checkbox_zero_value(): void
    {
        $user = $this->actingAsUser();

        $course = $user->courses()->create([
            'name'        => 'DevOps',
            'description' => 'CI/CD',
            'duration'    => 8,
            'fee'         => 399.00,
            'difficulty'  => 'Hard',
            'is_active'   => true,
        ]);

        $this->put(route('courses.update', $course), [
            'name'        => 'DevOps',
            'description' => 'CI/CD',
            'duration'    => 8,
            'fee'         => 399.00,
            'difficulty'  => 'Hard',
            'is_active'   => '0',
        ])->assertRedirect(route('courses.show', $course));

        $this->assertFalse($course->fresh()->is_active);
    }
}
