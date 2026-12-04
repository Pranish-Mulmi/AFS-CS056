<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Workshop5Test extends TestCase
{
    use RefreshDatabase;

    private function course(User $owner, string $name): Course
    {
        return $owner->courses()->create([
            'name' => $name, 'description' => 'd', 'duration' => 4,
            'fee' => 100, 'difficulty' => 'Easy', 'is_active' => true,
        ]);
    }

    private function students(int $n): void
    {
        for ($i = 1; $i <= $n; $i++) {
            Student::create(['name' => "Student $i", 'email' => "s$i@example.com", 'phone' => "98$i"]);
        }
    }

    // ---------- Course search ----------

    public function test_course_search_requires_login(): void
    {
        $this->getJson('/courses/search?search=x')->assertUnauthorized();
        $this->get('/courses/search?search=x')->assertRedirect('/login');
    }

    public function test_course_search_matches_name_and_is_case_insensitive(): void
    {
        $u = User::factory()->create();
        $this->course($u, 'Laravel Basics');
        $this->course($u, 'Advanced LARAVEL');
        $this->course($u, 'Python');

        $names = $this->actingAs($u)->getJson('/courses/search?search=laravel')
            ->assertOk()->json('*.name');

        $this->assertEqualsCanonicalizing(['Laravel Basics', 'Advanced LARAVEL'], $names);
        $this->actingAs($u)->getJson('/courses/search?search=zzz')->assertOk()->assertExactJson([]);
    }

    public function test_empty_search_returns_all_own_courses(): void
    {
        $u = User::factory()->create();
        $this->course($u, 'A');
        $this->course($u, 'B');
        $this->actingAs($u)->getJson('/courses/search?search=')->assertOk()->assertJsonCount(2);
        $this->actingAs($u)->getJson('/courses/search')->assertOk()->assertJsonCount(2);
    }

    public function test_normal_user_cannot_search_other_users_courses_but_admin_can(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $this->course($a, 'Secret Laravel');

        $this->actingAs($b)->getJson('/courses/search?search=laravel')->assertOk()->assertExactJson([]);

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->getJson('/courses/search?search=laravel')->assertOk()->assertJsonCount(1);
    }

    public function test_search_route_is_not_swallowed_by_resource_route(): void
    {
        $u = User::factory()->create();
        // would be 404 (no course with id "search") if the route order were wrong
        $this->actingAs($u)->getJson('/courses/search')->assertOk();
    }

    // ---------- Student data ----------

    public function test_students_page_does_not_contain_students_and_uses_fetch(): void
    {
        $this->students(3);
        $html = $this->actingAs(User::factory()->create())->get('/students')->assertOk()->getContent();
        $this->assertStringNotContainsString('s1@example.com', $html);
        $this->assertStringContainsString('student-table-body', $html);
        $this->assertStringContainsString(route('students.data'), $html);
    }

    public function test_student_data_requires_login(): void
    {
        $this->getJson('/students/data')->assertUnauthorized();
    }

    public function test_student_pagination_pages(): void
    {
        $this->students(47);
        $this->actingAs(User::factory()->create());

        $this->getJson('/students/data?page=1')->assertOk()
            ->assertJsonPath('current_page', 1)->assertJsonPath('last_page', 5)
            ->assertJsonCount(10, 'students')->assertJsonPath('students.0.name', 'Student 1');

        $this->getJson('/students/data?page=5')->assertOk()
            ->assertJsonCount(7, 'students')->assertJsonPath('current_page', 5);
    }

    public function test_student_page_is_clamped(): void
    {
        $this->students(12);
        $this->actingAs(User::factory()->create());
        $this->getJson('/students/data?page=99')->assertJsonPath('current_page', 2);
        $this->getJson('/students/data?page=0')->assertJsonPath('current_page', 1);
        $this->getJson('/students/data?page=abc')->assertJsonPath('current_page', 1);
    }

    public function test_student_search_and_empty_result(): void
    {
        $this->students(25);
        $this->actingAs(User::factory()->create());

        $this->getJson('/students/data?search=Student 2')->assertOk()
            ->assertJsonPath('last_page', 1)->assertJsonCount(7, 'students'); // 2, 20-25

        $this->getJson('/students/data?search=nobody')->assertOk()
            ->assertJsonCount(0, 'students')->assertJsonPath('last_page', 1)->assertJsonPath('current_page', 1);
    }

    public function test_data_route_is_not_swallowed_by_resource_route(): void
    {
        $this->actingAs(User::factory()->create())->getJson('/students/data')->assertOk();
    }
}
