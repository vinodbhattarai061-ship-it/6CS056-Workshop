<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Workshop4Test extends TestCase
{
    use RefreshDatabase;

    public function test_register_successfully_creates_authenticated_user(): void
    {
        $response = $this->post('/register', [
            'name'                  => 'Staff One',
            'email'                 => 'staff1@example.com',
            'password'              => 'Secret123!',
            'password_confirmation' => 'Secret123!',
        ]);

        $response->assertRedirect(route('courses.index'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name'  => 'Staff One',
            'email' => 'staff1@example.com',
        ]);
    }

    public function test_registration_validation_rejects_invalid_inputs(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        // Missing fields
        $this->post('/register', [])
            ->assertSessionHasErrors(['name', 'email', 'password']);

        // Invalid email
        $this->post('/register', [
            'name'                  => 'Bad Email',
            'email'                 => 'not-an-email',
            'password'              => 'Secret123!',
            'password_confirmation' => 'Secret123!',
        ])->assertSessionHasErrors(['email']);

        // Duplicate email
        $this->post('/register', [
            'name'                  => 'Duplicate',
            'email'                 => 'taken@example.com',
            'password'              => 'Secret123!',
            'password_confirmation' => 'Secret123!',
        ])->assertSessionHasErrors(['email']);

        // Mismatched passwords
        $this->post('/register', [
            'name'                  => 'Mismatch',
            'email'                 => 'mismatch@example.com',
            'password'              => 'Secret123!',
            'password_confirmation' => 'Different123!',
        ])->assertSessionHasErrors(['password']);

        $this->assertGuest();
    }

    public function test_newly_registered_user_always_receives_user_role(): void
    {
        $this->post('/register', [
            'name'                  => 'Sneaky User',
            'email'                 => 'sneaky@example.com',
            'password'              => 'Secret123!',
            'password_confirmation' => 'Secret123!',
            'role'                  => 'admin',
        ])->assertRedirect(route('courses.index'));

        $user = User::where('email', 'sneaky@example.com')->firstOrFail();
        $this->assertSame('user', $user->role);
    }

    public function test_login_successfully_authenticates_user(): void
    {
        $user = User::factory()->create([
            'email'    => 'login@example.com',
            'password' => 'Secret123!',
            'role'     => 'user',
        ]);

        $response = $this->post('/login', [
            'email'    => 'login@example.com',
            'password' => 'Secret123!',
        ]);

        $response->assertRedirect(route('courses.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_login_is_rejected_without_leaking_user_existence(): void
    {
        User::factory()->create([
            'email'    => 'exists@example.com',
            'password' => 'Secret123!',
        ]);

        $wrongPassword = $this->post('/login', [
            'email'    => 'exists@example.com',
            'password' => 'WrongPass!',
        ]);
        $wrongPassword->assertSessionHasErrors('email');
        $this->assertGuest();

        $unknownEmail = $this->post('/login', [
            'email'    => 'missing@example.com',
            'password' => 'WrongPass!',
        ]);
        $unknownEmail->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->assertSame(
            session('errors')->first('email'),
            'The provided credentials do not match our records.'
        );
    }

    public function test_protected_routes_require_authentication(): void
    {
        $owner = User::factory()->create();
        $course = $owner->courses()->create([
            'name'       => 'Private Course',
            'duration'   => 6,
            'fee'        => 150,
            'difficulty' => 'Easy',
            'is_active'  => true,
        ]);
        $student = Student::create([
            'name'  => 'Student One',
            'email' => 'student1@example.com',
            'phone' => '1234567890',
        ]);

        $this->get('/courses')->assertRedirect(route('login'));
        $this->get('/courses/create')->assertRedirect(route('login'));
        $this->post('/courses', [])->assertRedirect(route('login'));
        $this->get("/courses/{$course->id}")->assertRedirect(route('login'));
        $this->get("/courses/{$course->id}/edit")->assertRedirect(route('login'));
        $this->put("/courses/{$course->id}", [])->assertRedirect(route('login'));
        $this->delete("/courses/{$course->id}")->assertRedirect(route('login'));

        $this->get('/students')->assertRedirect(route('login'));
        $this->get('/students/create')->assertRedirect(route('login'));
        $this->post('/students', [])->assertRedirect(route('login'));
        $this->get("/students/{$student->id}")->assertRedirect(route('login'));
        $this->get("/students/{$student->id}/edit")->assertRedirect(route('login'));
        $this->put("/students/{$student->id}", [])->assertRedirect(route('login'));
        $this->delete("/students/{$student->id}")->assertRedirect(route('login'));
    }

    public function test_logout_invalidates_session_and_blocks_protected_pages(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user);

        $oldToken = session()->token();

        $response = $this->post('/logout');
        $response->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertNotSame($oldToken, session()->token());

        $this->get('/courses')->assertRedirect(route('login'));
        $this->get('/students')->assertRedirect(route('login'));
    }

    public function test_session_is_regenerated_on_login(): void
    {
        User::factory()->create([
            'email'    => 'regen@example.com',
            'password' => 'Secret123!',
            'role'     => 'user',
        ]);

        $this->get('/login');
        $sessionIdBefore = session()->getId();

        $this->post('/login', [
            'email'    => 'regen@example.com',
            'password' => 'Secret123!',
        ])->assertRedirect(route('courses.index'));

        $this->assertNotSame($sessionIdBefore, session()->getId());
    }

    public function test_password_is_stored_hashed_never_plain_text(): void
    {
        $this->post('/register', [
            'name'                  => 'Hash Check',
            'email'                 => 'hash@example.com',
            'password'              => 'PlainText99!',
            'password_confirmation' => 'PlainText99!',
        ])->assertRedirect(route('courses.index'));

        $user = User::where('email', 'hash@example.com')->firstOrFail();
        $this->assertNotSame('PlainText99!', $user->password);
        $this->assertTrue(Hash::check('PlainText99!', $user->password));
    }

    public function test_owner_isolation_prevents_accessing_other_users_courses_while_students_are_shared(): void
    {
        $userA = User::factory()->create(['name' => 'User A', 'role' => 'user']);
        $userB = User::factory()->create(['name' => 'User B', 'role' => 'user']);

        $courseA = $userA->courses()->create([
            'name'        => 'User A Course',
            'description' => 'Owned by A',
            'duration'    => 10,
            'fee'         => 200.00,
            'difficulty'  => 'Medium',
            'is_active'   => true,
        ]);

        $courseB = $userB->courses()->create([
            'name'        => 'User B Course',
            'description' => 'Owned by B',
            'duration'    => 8,
            'fee'         => 150.00,
            'difficulty'  => 'Easy',
            'is_active'   => true,
        ]);

        $student = Student::create([
            'name'  => 'Shared Institute Student',
            'email' => 'shared.student@example.com',
            'phone' => '9800000001',
        ]);

        $this->actingAs($userB);

        // User B only sees their own course in the list
        $this->get('/courses')
            ->assertOk()
            ->assertSee('User B Course')
            ->assertDontSee('User A Course');

        // User B cannot view, edit, update, or delete User A's course
        $this->get("/courses/{$courseA->id}")->assertForbidden();
        $this->get("/courses/{$courseA->id}/edit")->assertForbidden();
        $this->put("/courses/{$courseA->id}", [
            'name'       => 'Hijacked',
            'duration'   => 5,
            'fee'        => 10,
            'difficulty' => 'Easy',
        ])->assertForbidden();
        $this->delete("/courses/{$courseA->id}")->assertForbidden();
        $this->assertDatabaseHas('courses', ['id' => $courseA->id, 'name' => 'User A Course']);

        // Shared Student access works for User B
        $this->get('/students')->assertOk()->assertSee('Shared Institute Student');
        $this->get("/students/{$student->id}")->assertOk()->assertSee('Shared Institute Student');
    }

    public function test_admin_seeder_and_admin_has_full_access_to_all_courses(): void
    {
        $this->seed(AdminSeeder::class);

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('Admin@123', $admin->password));

        $userA = User::factory()->create(['name' => 'User A', 'role' => 'user']);
        $userB = User::factory()->create(['name' => 'User B', 'role' => 'user']);

        $courseA = $userA->courses()->create([
            'name'       => 'Alpha Course',
            'duration'   => 6,
            'fee'        => 100,
            'difficulty' => 'Easy',
            'is_active'  => true,
        ]);
        $courseB = $userB->courses()->create([
            'name'       => 'Beta Course',
            'duration'   => 12,
            'fee'        => 300,
            'difficulty' => 'Hard',
            'is_active'  => true,
        ]);

        $this->actingAs($admin);

        // Admin sees all courses
        $this->get('/courses')
            ->assertOk()
            ->assertSee('Alpha Course')
            ->assertSee('Beta Course');

        // Admin can view, edit, update, and delete any user's course
        $this->get("/courses/{$courseA->id}")->assertOk()->assertSee('Alpha Course');
        $this->get("/courses/{$courseA->id}/edit")->assertOk()->assertSee('Alpha Course');

        $this->put("/courses/{$courseA->id}", [
            'name'        => 'Alpha Updated By Admin',
            'description' => 'Admin edit',
            'duration'    => 7,
            'fee'         => 120,
            'difficulty'  => 'Medium',
            'is_active'   => '1',
        ])->assertRedirect(route('courses.show', $courseA));

        $this->assertDatabaseHas('courses', [
            'id'      => $courseA->id,
            'name'    => 'Alpha Updated By Admin',
            'user_id' => $userA->id,
        ]);

        $this->delete("/courses/{$courseB->id}")->assertRedirect(route('courses.index'));
        $this->assertDatabaseMissing('courses', ['id' => $courseB->id]);
    }

    public function test_correct_owner_id_is_set_when_creating_course(): void
    {
        $userA = User::factory()->create(['role' => 'user']);
        $userB = User::factory()->create(['role' => 'user']);

        $this->actingAs($userA);

        // Attempt to pass spoofed user_id in request
        $this->post('/courses', [
            'name'        => 'Laravel Security',
            'description' => 'Gates and Middleware',
            'duration'    => 8,
            'fee'         => 250.00,
            'difficulty'  => 'Medium',
            'is_active'   => '1',
            'user_id'     => $userB->id,
        ])->assertRedirect(route('courses.index'));

        $course = Course::where('name', 'Laravel Security')->firstOrFail();
        $this->assertSame($userA->id, $course->user_id);
        $this->assertNotSame($userB->id, $course->user_id);
    }

    public function test_navbar_displays_guest_and_authenticated_links(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Register')
            ->assertSee('Login')
            ->assertDontSee('Log Out');

        $user = User::factory()->create(['name' => 'Navbar User', 'role' => 'user']);
        $this->actingAs($user);

        $this->get('/courses')
            ->assertOk()
            ->assertSee('Courses')
            ->assertSee('Students')
            ->assertSee('Log Out')
            ->assertDontSee(route('register'));
    }
}
