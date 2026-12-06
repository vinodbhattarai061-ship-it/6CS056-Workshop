<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_list_create_view_edit_and_delete(): void
    {
        $this->get('/students')
            ->assertStatus(200)
            ->assertSee('No students found.');

        $this->get('/students/create')
            ->assertStatus(200)
            ->assertSee('Create Student');

        $response = $this->post('/students', [
            'name' => 'Alice Sharma',
            'email' => 'alice@example.com',
            'phone' => '9800000001',
            'address' => 'Kathmandu',
            'date_of_birth' => '2002-05-10',
        ]);

        $response->assertRedirect('/students')
            ->assertSessionHas('success', 'Student Alice Sharma created successfully!');

        $student = Student::firstOrFail();

        $this->get('/students')
            ->assertStatus(200)
            ->assertSee('Alice Sharma')
            ->assertSee('alice@example.com');

        $this->get("/students/{$student->id}")
            ->assertStatus(200)
            ->assertSee('Alice Sharma')
            ->assertSee('Kathmandu');

        $this->get("/students/{$student->id}/edit")
            ->assertStatus(200)
            ->assertSee('Edit Student')
            ->assertSee('Alice Sharma');

        $updateResponse = $this->put("/students/{$student->id}", [
            'name' => 'Alice K. Sharma',
            'email' => 'alice@example.com', // unchanged email should pass unique rule
            'phone' => '9800000002',
            'address' => 'Pokhara',
            'date_of_birth' => '2002-05-10',
        ]);

        $updateResponse->assertRedirect("/students/{$student->id}")
            ->assertSessionHas('success', 'Student updated successfully!');

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Alice K. Sharma',
            'phone' => '9800000002',
            'address' => 'Pokhara',
        ]);

        $deleteResponse = $this->delete("/students/{$student->id}");
        $deleteResponse->assertRedirect('/students')
            ->assertSessionHas('success', 'Student deleted successfully!');

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_student_validation_and_unique_email(): void
    {
        Student::create([
            'name' => 'Existing Student',
            'email' => 'existing@example.com',
            'phone' => '9811111111',
        ]);

        $this->post('/students', [
            'name' => '',
            'email' => 'existing@example.com',
            'phone' => '',
        ])->assertSessionHasErrors(['name', 'email', 'phone']);

        $this->get('/students/99999')->assertStatus(404);
    }
}
