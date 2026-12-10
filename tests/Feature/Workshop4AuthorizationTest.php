<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Workshop4AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_assigns_default_user_role_and_hashes_password(): void
    {
        $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ])->assertRedirect(route('courses.index'));

        $user = User::where('email', 'test@example.com')->firstOrFail();

        $this->assertEquals('user', $user->role);
        $this->assertTrue(Hash::check('Password123', $user->password));
    }

    public function test_user_can_login(): void
    {
        $user = User::factory()->create([
            'password' => 'Password123',
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'Password123',
        ])->assertRedirect(route('courses.index'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_login_is_rejected(): void
    {
        $this->post('/login', [
            'email' => 'wrong@example.com',
            'password' => 'wrongpassword',
        ])->assertSessionHasErrors('email');
    }

    public function test_guest_cannot_access_courses(): void
    {
        $this->get(route('courses.index'))
            ->assertRedirect(route('login'));
    }

    public function test_logout_ends_authenticated_session(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_user_can_create_course_with_own_user_id(): void
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();

        $this->actingAs($user)
            ->post(route('courses.store'), [
                'name' => 'Networking',
                'description' => 'Networking course',
                'duration' => 30,
                'fee' => 5000,
                'is_active' => 1,
                'user_id' => $anotherUser->id,
            ])
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('courses', [
            'name' => 'Networking',
            'user_id' => $user->id,
        ]);
    }

    public function test_user_cannot_manage_another_users_course(): void
    {
        $owner = User::factory()->create();
        $anotherUser = User::factory()->create();

        $course = Course::create([
            'name' => 'Private Course',
            'duration' => 30,
            'fee' => 5000,
            'is_active' => true,
            'user_id' => $owner->id,
        ]);

        $this->actingAs($anotherUser)
            ->get(route('courses.edit', $course))
            ->assertForbidden();
    }

    public function test_admin_can_manage_another_users_course(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $owner = User::factory()->create();

        $course = Course::create([
            'name' => 'Admin Managed Course',
            'duration' => 30,
            'fee' => 5000,
            'is_active' => true,
            'user_id' => $owner->id,
        ]);

        $this->actingAs($admin)
            ->get(route('courses.edit', $course))
            ->assertSuccessful();
    }

    public function test_registration_cannot_assign_admin_role(): void
    {
        $this->post('/register', [
            'name' => 'New User',
            'email' => 'newuser@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'role' => 'admin',
        ])->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'newuser@example.com',
            'role' => 'user',
        ]);
    }

    public function test_registration_rejects_invalid_details(): void
    {
        $this->post('/register', [
            'name' => '',
            'email' => 'invalid-email',
            'password' => 'short',
            'password_confirmation' => 'different',
        ])->assertSessionHasErrors([
            'name',
            'email',
            'password',
        ]);
    }

    public function test_guest_cannot_access_students(): void
    {
        $this->get(route('students.index'))
            ->assertRedirect(route('login'));
    }

    public function test_students_are_shared_between_authenticated_users(): void
    {
        User::factory()->create();
        $secondUser = User::factory()->create();

        $student = Student::create([
            'name' => 'Shared Student',
            'email' => 'shared@example.com',
            'phone' => '9800000000',
        ]);

        $this->actingAs($secondUser)
            ->get(route('students.index'))
            ->assertSuccessful();

        $this->get(route('students.show', $student))
            ->assertSuccessful();

        $this->put(route('students.update', $student), [
            'name' => 'Updated Student',
            'email' => 'shared@example.com',
            'phone' => '9800000001',
        ])->assertRedirect(route('students.show', $student));

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Updated Student',
        ]);

        $this->delete(route('students.destroy', $student))
            ->assertRedirect(route('students.index'));

        $this->assertDatabaseMissing('students', [
            'id' => $student->id,
        ]);
    }
}
