<?php

namespace Tests\Feature;

use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use ReflectionMethod;
use Tests\TestCase;

class Workshop2Test extends TestCase
{
    public function createApplication()
    {
        $app = parent::createApplication();

        // Every test gets its own in-memory connection, even if .env uses MySQL.
        $app['config']->set([
            'database.default' => 'workshop2_testing',
            'database.connections.workshop2_testing' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
                'foreign_key_constraints' => true,
            ],
            'cache.default' => 'array',
            'session.driver' => 'array',
            'app.key' => str_repeat('t', 32),
        ]);

        return $app;
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        // Run existing migrations only on this new, empty in-memory database.
        Artisan::call('migrate', ['--database' => 'workshop2_testing', '--force' => true]);
        $this->actingAs(User::factory()->create());
    }

    private function studentData(array $overrides = []): array
    {
        return array_replace([
            'name' => 'Workshop Student',
            'email' => 'student@example.test',
            'phone' => '0123456789',
            'address' => 'Test address',
            'date_of_birth' => '2000-01-15',
        ], $overrides);
    }

    private function courseData(array $overrides = []): array
    {
        return array_replace([
            'name' => 'Laravel Workshop',
            'description' => 'An MVC course',
            'duration' => 8,
            'fee' => '125.50',
            'difficulty' => 'Medium',
            'is_active' => '1',
        ], $overrides);
    }

    public function test_all_fourteen_named_resource_routes_and_model_bindings(): void
    {
        foreach (['students' => StudentController::class, 'courses' => CourseController::class] as $resource => $controller) {
            $extra = $resource === 'students' ? 'students.data' : 'courses.search';
            $routes = collect(Route::getRoutes())->filter(fn ($route) => str_starts_with($route->getName() ?? '', $resource.'.')
                && $route->getName() !== $extra);
            $this->assertCount(7, $routes);

            foreach (['index', 'create', 'store', 'show', 'edit', 'update', 'destroy'] as $method) {
                $route = Route::getRoutes()->getByName($resource.'.'.$method);
                $this->assertSame($controller.'@'.$method, $route->getActionName());
            }

            $model = $resource === 'students' ? Student::class : Course::class;
            foreach (['show', 'edit', 'update', 'destroy'] as $method) {
                $parameter = collect((new ReflectionMethod($controller, $method))->getParameters())->last();
                $this->assertSame($model, $parameter->getType()->getName());
            }
        }
    }

    public function test_all_pages_render_shared_navigation_footer_and_forms(): void
    {
        $student = Student::create($this->studentData());
        $course = auth()->user()->courses()->create($this->courseData());

        foreach (['students' => $student, 'courses' => $course] as $resource => $record) {
            foreach (['index', 'create', 'show', 'edit'] as $page) {
                $response = $this->get(route($resource.'.'.$page, in_array($page, ['show', 'edit']) ? $record : []));
                $response->assertOk()->assertSee('Training Institute Management System')
                    ->assertSee('Students')->assertSee('Courses');
                $this->assertMatchesRegularExpression(
                    '~href="'.preg_quote(route($resource.'.index'), '~').'"\s+aria-current="page"~',
                    $response->getContent(),
                );
                $other = $resource === 'students' ? 'courses' : 'students';
                $this->assertDoesNotMatchRegularExpression(
                    '~href="'.preg_quote(route($other.'.index'), '~').'"\s+aria-current="page"~',
                    $response->getContent(),
                );
                if (in_array($page, ['create', 'edit'])) {
                    $response->assertSee('name="name"', false)->assertSee('name="_token"', false);
                }
            }
        }
        $this->get(route('students.edit', $student))->assertSee('value="2000-01-15"', false);
        $this->get(route('students.show', $student))->assertSee('15 Jan 2000')->assertSee((string) $student->age);
        $this->get(route('students.index'))->assertSee(route('students.create'))
            ->assertSee('name="_method" value="DELETE"', false);
        $this->get(route('courses.index'))->assertSee('125.50')
            ->assertSee('name="_method" value="DELETE"', false);
    }

    public function test_empty_resource_lists_render(): void
    {
        $this->get(route('students.index'))->assertOk()->assertSee('<tbody id="student-table-body"></tbody>', false);
        $this->getJson(route('students.data'))->assertExactJson(['students' => [], 'current_page' => 1, 'last_page' => 1]);
        $this->get(route('courses.index'))->assertOk()->assertSee('No courses found.');
    }

    public function test_student_create_update_with_same_email_and_delete(): void
    {
        $this->post(route('students.store'), $this->studentData())
            ->assertRedirect(route('students.index'))->assertSessionHas('success');
        $student = Student::firstOrFail();
        $this->assertSame('student@example.test', $student->email);
        $this->followingRedirects()->get(route('students.index'))->assertSee('role="status"', false)->assertSee('created successfully!');

        $this->put(route('students.update', $student), $this->studentData(['name' => 'Updated Student']))
            ->assertRedirect(route('students.show', $student))->assertSessionHasNoErrors();
        $this->assertSame('Updated Student', $student->fresh()->name);
        $this->delete(route('students.destroy', $student))->assertRedirect(route('students.index'))->assertSessionHas('success');
        $this->assertDatabaseCount('students', 0);
    }

    public function test_invalid_student_form_preserves_input_and_renders_errors(): void
    {
        $this->from(route('students.create'))->post(route('students.store'), $this->studentData([
            'name' => '', 'email' => 'invalid-email', 'phone' => '', 'date_of_birth' => 'invalid-date',
        ]))->assertRedirect(route('students.create'));
        $this->get(route('students.create'))->assertOk()->assertSee('invalid-email')->assertSee('Test address')
            ->assertSee('The name field is required.')->assertSee('The email field must be a valid email address.')
            ->assertSee('The phone field is required.')->assertSee('The date of birth field must be a valid date.')
            ->assertSee('text-red-700', false);
        $this->assertDatabaseCount('students', 0);
    }

    public function test_duplicate_student_email_is_rejected_for_create_and_update(): void
    {
        $student = Student::create($this->studentData());
        $other = Student::create($this->studentData(['email' => 'other@example.test']));
        $this->post(route('students.store'), $this->studentData())->assertSessionHasErrors('email');
        $this->put(route('students.update', $other), $this->studentData())->assertSessionHasErrors('email');
        $this->assertDatabaseCount('students', 2);
        $this->assertSame('other@example.test', $other->fresh()->email);
        $this->assertSame($student->email, $student->fresh()->email);
    }

    public function test_optional_student_fields_and_age_accessor(): void
    {
        $this->post(route('students.store'), $this->studentData(['address' => '', 'date_of_birth' => '']))
            ->assertSessionHasNoErrors();
        $student = Student::firstOrFail();
        $this->assertNull($student->date_of_birth);
        $this->assertNull($student->age);
        $this->get(route('students.show', $student))->assertOk()->assertSee('Not available');
        $this->travelTo(Carbon::parse('2026-11-19'));
        $this->assertSame(26, (new Student(['date_of_birth' => '2000-01-15']))->age);
    }

    public function test_course_create_update_active_status_and_delete(): void
    {
        $this->post(route('courses.store'), $this->courseData())->assertRedirect(route('courses.index'))->assertSessionHas('success');
        $course = Course::firstOrFail();
        $this->assertTrue($course->is_active);
        $this->assertSame('125.50', $course->fee);
        $this->put(route('courses.update', $course), $this->courseData(['name' => 'Updated Course', 'is_active' => '0']))
            ->assertRedirect(route('courses.show', $course))->assertSessionHasNoErrors();
        $this->assertFalse($course->fresh()->is_active);
        $this->assertSame('Updated Course', $course->fresh()->name);
        $data = $this->courseData();
        unset($data['is_active']);
        $this->put(route('courses.update', $course), $data)->assertSessionHasNoErrors();
        $this->assertFalse($course->fresh()->is_active);
        $this->put(route('courses.update', $course), $this->courseData())->assertSessionHasNoErrors();
        $this->assertTrue($course->fresh()->is_active);
        $this->delete(route('courses.destroy', $course))->assertRedirect(route('courses.index'))->assertSessionHas('success');
        $this->assertDatabaseCount('courses', 0);
    }

    public function test_missing_course_checkbox_creates_an_inactive_course(): void
    {
        $data = $this->courseData();
        unset($data['is_active']);
        $this->post(route('courses.store'), $data)->assertSessionHasNoErrors();
        $this->assertFalse(Course::firstOrFail()->is_active);
    }

    public function test_invalid_course_form_preserves_input_and_unchecked_checkbox(): void
    {
        $this->from(route('courses.create'))->post(route('courses.store'), $this->courseData([
            'description' => '', 'duration' => 0, 'fee' => -1, 'difficulty' => 'Advanced', 'is_active' => '0',
        ]))->assertRedirect(route('courses.create'));
        $response = $this->get(route('courses.create'))->assertOk()->assertSee('Laravel Workshop')
            ->assertSee('The description field is required.')->assertSee('The duration field must be at least 1.')
            ->assertSee('The fee field must be at least 0.')->assertSee('The selected difficulty is invalid.')
            ->assertSee('text-red-700', false);
        $this->assertDoesNotMatchRegularExpression('~type="checkbox"[^>]*checked~', $response->getContent());
        $this->assertDatabaseCount('courses', 0);
    }

    public function test_course_schema_limits_and_invalid_checkbox_are_validated(): void
    {
        $this->post(route('courses.store'), $this->courseData([
            'name' => '', 'description' => str_repeat('x', 256), 'duration' => 2147483648,
            'fee' => '100000000.00', 'is_active' => 'invalid',
        ]))->assertSessionHasErrors(['name', 'description', 'duration', 'fee', 'is_active']);
        foreach (['Easy', 'Medium', 'Hard'] as $difficulty) {
            $this->post(route('courses.store'), $this->courseData(['difficulty' => $difficulty]))->assertSessionHasNoErrors();
        }
        $this->assertDatabaseCount('courses', 3);
    }

    public function test_missing_records_return_404_for_all_bound_actions(): void
    {
        foreach (['students', 'courses'] as $resource) {
            $this->get(route($resource.'.show', 999999))->assertNotFound();
            $this->get(route($resource.'.edit', 999999))->assertNotFound();
            $this->put(route($resource.'.update', 999999), [])->assertNotFound();
            $this->delete(route($resource.'.destroy', 999999))->assertNotFound();
        }
    }

    public function test_async_routes_require_authentication(): void
    {
        auth()->forgetGuards();
        $this->getJson(route('courses.search'))->assertUnauthorized();
        $this->getJson(route('students.data'))->assertUnauthorized();
    }

    public function test_course_search_preserves_ownership_and_matches_literal_terms(): void
    {
        $mine = auth()->user()->courses()->create($this->courseData(['name' => 'Laravel 100%']));
        $other = User::factory()->create()->courses()->create($this->courseData(['name' => 'Laravel 100 hours']));

        $this->getJson(route('courses.search', ['search' => 'arav']))->assertOk()->assertJsonCount(1)->assertJsonPath('0.id', $mine->id);
        $this->getJson(route('courses.search'))->assertOk()->assertJsonCount(1);
        $this->get(route('courses.show', $other))->assertForbidden();

        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->getJson(route('courses.search', ['search' => 'Laravel']))->assertOk()->assertJsonCount(2);
        $this->getJson(route('courses.search', ['search' => '100%']))->assertOk()->assertJsonCount(1)->assertJsonPath('0.id', $mine->id);
    }

    public function test_student_index_does_not_query_students(): void
    {
        Student::create($this->studentData());
        DB::enableQueryLog();
        $this->get(route('students.index'))->assertOk()->assertDontSee('Workshop Student');
        $queries = DB::getQueryLog();
        DB::disableQueryLog();
        $this->assertFalse(collect($queries)->contains(fn ($query) => str_contains(strtolower($query['query']), 'students')));
    }

    public function test_student_data_filters_before_pagination_and_clamps_pages(): void
    {
        Student::create($this->studentData(['name' => 'Unrelated Student']));
        for ($number = 1; $number <= 12; $number++) {
            Student::create($this->studentData(['name' => "Match $number", 'email' => "student$number@example.test"]));
        }

        $this->getJson(route('students.data', ['search' => 'Mat', 'page' => -2]))
            ->assertOk()->assertJsonCount(10, 'students')->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 2)->assertJsonPath('students.0.name', 'Match 1');
        $this->getJson(route('students.data', ['search' => 'Mat', 'page' => 50]))
            ->assertOk()->assertJsonCount(2, 'students')->assertJsonPath('current_page', 2)
            ->assertJsonPath('last_page', 2)->assertJsonPath('students.0.name', 'Match 11');
        $this->getJson(route('students.data', ['search' => '_', 'page' => 'invalid']))
            ->assertExactJson(['students' => [], 'current_page' => 1, 'last_page' => 1]);
    }
}
