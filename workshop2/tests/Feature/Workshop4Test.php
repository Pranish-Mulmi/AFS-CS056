<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Workshop4Test extends TestCase
{
    use RefreshDatabase;

    private function course(User $owner, string $name = 'Laravel'): Course
    {
        return $owner->courses()->create([
            'name' => $name, 'description' => 'd', 'duration' => 4,
            'fee' => 100, 'difficulty' => 'Easy', 'is_active' => true,
        ]);
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_01_register_successfully(): void
    {
        $this->post('/register', [
            'name' => 'Test', 'email' => 't@example.com',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertRedirect(route('courses.index'));
        $this->assertAuthenticated();
    }

    public function test_02_registration_validation_and_errors_are_shown(): void
    {
        User::factory()->create(['email' => 'dup@example.com']);
        $bad = [
            ['name' => 'A', 'email' => 'dup@example.com', 'password' => 'password123', 'password_confirmation' => 'password123'],
            ['name' => 'A', 'email' => 'not-an-email', 'password' => 'password123', 'password_confirmation' => 'password123'],
            ['name' => '', 'email' => '', 'password' => '', 'password_confirmation' => ''],
            ['name' => 'A', 'email' => 'x@example.com', 'password' => 'password123', 'password_confirmation' => 'different'],
        ];
        foreach ($bad as $data) {
            $this->from('/register')->post('/register', $data)->assertSessionHasErrors();
        }
        // the error must actually be visible on the page
        $html = $this->from('/register')->followingRedirects()->post('/register', $bad[0])->getContent();
        $this->assertStringContainsString('has already been taken', $html);
    }

    public function test_03_default_role_is_user(): void
    {
        $this->post('/register', ['name' => 'T', 'email' => 't@example.com', 'password' => 'password123', 'password_confirmation' => 'password123']);
        $this->assertSame('user', User::latest('id')->first()->role);
    }

    public function test_04_role_cannot_be_forced(): void
    {
        $this->post('/register', ['name' => 'T', 'email' => 't@example.com', 'password' => 'password123', 'password_confirmation' => 'password123', 'role' => 'admin']);
        $this->assertSame('user', User::where('email', 't@example.com')->first()->role);
    }

    public function test_05_login_successfully_and_navbar(): void
    {
        User::factory()->create(['email' => 'a@example.com']);
        $this->post('/login', ['email' => 'a@example.com', 'password' => 'password'])->assertRedirect(route('courses.index'));
        $html = $this->get('/courses')->assertOk()->getContent();
        $this->assertStringContainsString('Courses', $html);
        $this->assertStringContainsString('Students', $html);
        $this->assertMatchesRegularExpression('/Log ?out/i', $html);
    }

    public function test_06_invalid_login_generic_error_shown(): void
    {
        User::factory()->create(['email' => 'a@example.com']);
        $a = $this->from('/login')->followingRedirects()->post('/login', ['email' => 'a@example.com', 'password' => 'wrong'])->getContent();
        $b = $this->from('/login')->followingRedirects()->post('/login', ['email' => 'nobody@example.com', 'password' => 'wrong'])->getContent();
        $this->assertStringContainsString('The provided credentials are incorrect.', $a);
        $this->assertStringContainsString('The provided credentials are incorrect.', $b);
    }

    public function test_07_protected_routes(): void
    {
        $this->get('/courses')->assertRedirect('/login');
        $this->get('/students')->assertRedirect('/login');
    }

    public function test_08_logout(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post('/logout')->assertRedirect();
        $this->assertGuest();
        $this->get('/courses')->assertRedirect('/login');
    }

    public function test_10_password_is_hashed(): void
    {
        $this->post('/register', ['name' => 'T', 'email' => 't@example.com', 'password' => 'password123', 'password_confirmation' => 'password123']);
        $this->assertStringStartsWith('$2y$', User::where('email', 't@example.com')->first()->password);
    }

    public function test_11_owner_isolation(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $c = $this->course($a);
        $this->actingAs($b);
        $this->get("/courses/{$c->id}")->assertForbidden();
        $this->get("/courses/{$c->id}/edit")->assertForbidden();
        $this->delete("/courses/{$c->id}")->assertForbidden();
        $this->assertDatabaseHas('courses', ['id' => $c->id]);
        $this->get('/courses')->assertOk()->assertDontSee('Laravel');
    }

    public function test_12_admin_has_all_access(): void
    {
        $a = User::factory()->create();
        $c = $this->course($a);
        $this->actingAs($this->admin());
        $this->get('/courses')->assertOk()->assertSee('Laravel');
        $this->get("/courses/{$c->id}")->assertOk();
        $this->get("/courses/{$c->id}/edit")->assertOk();
        $this->delete("/courses/{$c->id}")->assertRedirect();
        $this->assertDatabaseMissing('courses', ['id' => $c->id]);
    }

    public function test_13_owner_id_set_and_user_id_not_forgeable(): void
    {
        $u = User::factory()->create();
        $this->actingAs($u)->post('/courses', [
            'name' => 'X', 'duration' => 2, 'fee' => 10, 'difficulty' => 'Easy', 'is_active' => 1, 'user_id' => 999,
        ])->assertRedirect(route('courses.index'));
        $this->assertSame($u->id, Course::first()->user_id);
    }

    public function test_students_shared_and_deletable_from_ui(): void
    {
        $s = Student::create(['name' => 'S', 'email' => 's@example.com', 'phone' => '1']);
        $this->actingAs(User::factory()->create());
        $html = $this->get('/students')->assertOk()->assertSee('s@example.com')->getContent();
        $this->assertStringContainsString('Delete', $html, 'Student list needs a Delete button');
    }

    public function test_course_list_has_delete_button_for_owner(): void
    {
        $u = User::factory()->create();
        $this->course($u);
        $html = $this->actingAs($u)->get('/courses')->getContent();
        $this->assertStringContainsString('Delete', $html, 'Course list needs a Delete button');
    }

    public function test_guest_pages_and_no_redirect_loop(): void
    {
        $this->get('/')->assertOk();
        $this->actingAs(User::factory()->create());
        $this->get('/')->assertStatus(200); // or a single redirect into the app
        $r = $this->get('/login');
        $r->assertRedirect(); // guest middleware
        $this->followingRedirects()->get('/login')->assertOk();
    }

    public function test_named_auth_routes_exist(): void
    {
        foreach (['login', 'login.submit', 'register', 'register.submit', 'logout'] as $n) {
            $this->assertTrue(\Illuminate\Support\Facades\Route::has($n), "Route name [$n] missing");
        }
    }

    public function test_login_page_and_register_page_render(): void
    {
        $this->get('/login')->assertOk()->assertSee('Login');
        $this->get('/register')->assertOk()->assertSee('Register');
    }
}
