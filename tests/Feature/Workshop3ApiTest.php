<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class Workshop3ApiTest extends TestCase
{
    public function createApplication()
    {
        $app = parent::createApplication();
        $app['config']->set([
            'database.default' => 'workshop3_testing',
            'database.connections.workshop3_testing' => [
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
        Artisan::call('migrate', ['--database' => 'workshop3_testing', '--force' => true]);
    }

    private function studentData(array $overrides = []): array
    {
        return array_replace([
            'name' => 'API Student',
            'email' => 'api.student@example.test',
            'phone' => '9800000000',
            'address' => 'API test address',
            'date_of_birth' => '2001-01-01',
        ], $overrides);
    }

    private function courseData(array $overrides = []): array
    {
        return array_replace([
            'name' => 'API Course',
            'description' => 'An API testing course',
            'duration' => 8,
            'fee' => '125.50',
            'difficulty' => 'Medium',
            'is_active' => true,
        ], $overrides);
    }

    public function test_empty_api_collections_and_web_route_names_coexist(): void
    {
        $this->getJson('/api/students')->assertOk()->assertExactJson(['data' => []]);
        $this->getJson('/api/courses')->assertOk()->assertExactJson(['data' => []]);
        foreach (['students', 'courses'] as $resource) {
            $this->assertSame(url('/'.$resource), route($resource.'.index'));
            $this->assertSame(url('/api/'.$resource), route('api.'.$resource.'.index'));
            $this->get('/'.$resource)->assertOk()->assertSee('Training Institute Management System');
            $this->get('/'.$resource.'/create')->assertOk()->assertSee('name="_token"', false);
        }
    }

    public function test_student_creation_collection_and_resource_serialization(): void
    {
        $this->travelTo(Carbon::parse('2026-11-28'));
        $response = $this->postJson('/api/students', $this->studentData(['id' => 500, 'age' => 99]));
        $response->assertCreated()->assertJsonPath('data.name', 'API Student')
            ->assertJsonPath('data.date_of_birth', '2001-01-01')->assertJsonPath('data.age', 25)
            ->assertJsonCount(7, 'data')->assertJsonMissingPath('data.created_at');
        $id = $response->json('data.id');
        $this->assertNotSame(500, $id);
        $this->assertDatabaseHas('students', ['id' => $id, 'email' => 'api.student@example.test']);
        $this->getJson('/api/students/'.$id)->assertOk()->assertExactJson($response->json());
        $this->getJson('/api/students')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $id);
    }

    public function test_student_put_and_patch_allow_unchanged_email_and_persist(): void
    {
        $student = Student::create($this->studentData());
        foreach (['putJson', 'patchJson'] as $method) {
            $this->{$method}('/api/students/'.$student->id, $this->studentData(['name' => $method]))
                ->assertOk()->assertJsonPath('data.name', $method)->assertJsonPath('data.email', $student->email);
            $this->assertSame($method, $student->fresh()->name);
        }
    }

    public function test_duplicate_email_on_create_and_update_returns_422(): void
    {
        Student::create($this->studentData());
        $other = Student::create($this->studentData(['email' => 'other@example.test']));
        $this->postJson('/api/students', $this->studentData())->assertUnprocessable()->assertJsonValidationErrors('email');
        $this->putJson('/api/students/'.$other->id, $this->studentData())->assertUnprocessable()->assertJsonValidationErrors('email');
        $this->assertSame('other@example.test', $other->fresh()->email);
        $this->assertDatabaseCount('students', 2);
    }

    public function test_student_validation_and_nullable_date(): void
    {
        $this->postJson('/api/students', [])->assertUnprocessable()->assertJsonValidationErrors(['name', 'email', 'phone']);
        $this->postJson('/api/students', $this->studentData([
            'email' => 'not-email', 'phone' => str_repeat('1', 21),
            'address' => str_repeat('x', 501), 'date_of_birth' => 'invalid-date',
        ]))->assertUnprocessable()->assertJsonValidationErrors(['email', 'phone', 'address', 'date_of_birth']);
        $this->assertDatabaseCount('students', 0);
        $this->postJson('/api/students', $this->studentData(['date_of_birth' => null, 'address' => null]))
            ->assertCreated()->assertJsonPath('data.date_of_birth', null)->assertJsonPath('data.age', null);
    }

    public function test_student_delete_returns_empty_204_and_then_404(): void
    {
        $student = Student::create($this->studentData());
        $this->deleteJson('/api/students/'.$student->id)->assertNoContent();
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
        $this->getJson('/api/students/'.$student->id)->assertNotFound()->assertJsonStructure(['message']);
    }

    public function test_course_creation_collection_and_resource_serialization(): void
    {
        $response = $this->postJson('/api/courses', $this->courseData());
        $response->assertCreated()->assertJsonPath('data.fee', '125.50')->assertJsonPath('data.is_active', true)
            ->assertJsonPath('data.duration', 8)->assertJsonCount(7, 'data')->assertJsonMissingPath('data.created_at');
        $id = $response->json('data.id');
        $this->assertDatabaseHas('courses', ['id' => $id, 'difficulty' => 'Medium']);
        $this->getJson('/api/courses/'.$id)->assertOk()->assertExactJson($response->json());
        $this->getJson('/api/courses')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $id);
    }

    public function test_course_put_patch_and_optional_active_status(): void
    {
        $data = $this->courseData();
        unset($data['is_active']);
        $response = $this->postJson('/api/courses', $data)->assertCreated()->assertJsonPath('data.is_active', true);
        $id = $response->json('data.id');
        $this->putJson('/api/courses/'.$id, $this->courseData(['name' => 'Updated', 'is_active' => false]))
            ->assertOk()->assertJsonPath('data.name', 'Updated')->assertJsonPath('data.is_active', false);
        $this->patchJson('/api/courses/'.$id, $data)->assertOk()->assertJsonPath('data.is_active', false);
        $this->assertFalse(Course::findOrFail($id)->is_active);
        $this->patchJson('/api/courses/'.$id, $this->courseData(['is_active' => 1]))
            ->assertOk()->assertJsonPath('data.is_active', true);
    }

    public function test_course_validation_matches_schema_and_all_difficulty_values(): void
    {
        $this->postJson('/api/courses', [])->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'description', 'duration', 'fee', 'difficulty']);
        $this->postJson('/api/courses', $this->courseData([
            'name' => str_repeat('n', 256), 'description' => str_repeat('d', 256),
            'duration' => 0, 'fee' => -1, 'difficulty' => 'Advanced', 'is_active' => 'on',
        ]))->assertUnprocessable()->assertJsonValidationErrors(['name', 'description', 'duration', 'fee', 'difficulty', 'is_active']);
        $this->postJson('/api/courses', $this->courseData(['duration' => 2147483648, 'fee' => 100000000]))
            ->assertUnprocessable()->assertJsonValidationErrors(['duration', 'fee']);
        $this->assertDatabaseCount('courses', 0);
        foreach (['Easy', 'Medium', 'Hard'] as $difficulty) {
            $this->postJson('/api/courses', $this->courseData(['difficulty' => $difficulty]))
                ->assertCreated()->assertJsonPath('data.difficulty', $difficulty);
        }
    }

    public function test_course_delete_returns_empty_204_and_then_404(): void
    {
        $course = Course::create($this->courseData());
        $this->deleteJson('/api/courses/'.$course->id)->assertNoContent();
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
        $this->getJson('/api/courses/'.$course->id)->assertNotFound()->assertJsonStructure(['message']);
    }

    public function test_all_missing_bound_records_return_json_404(): void
    {
        foreach (['students', 'courses'] as $resource) {
            $url = '/api/'.$resource.'/999999999';
            $this->getJson($url)->assertNotFound()->assertJsonStructure(['message']);
            $this->putJson($url, [])->assertNotFound()->assertJsonStructure(['message']);
            $this->patchJson($url, [])->assertNotFound()->assertJsonStructure(['message']);
            $this->deleteJson($url)->assertNotFound()->assertJsonStructure(['message']);
        }
    }

    public function test_invalid_updates_do_not_change_existing_records(): void
    {
        $student = Student::create($this->studentData());
        $course = Course::create($this->courseData());
        $this->putJson('/api/students/'.$student->id, [])->assertUnprocessable()->assertJsonValidationErrors(['name', 'email', 'phone']);
        $this->patchJson('/api/courses/'.$course->id, [])->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'description', 'duration', 'fee', 'difficulty']);
        $this->assertSame('API Student', $student->fresh()->name);
        $this->assertSame('API Course', $course->fresh()->name);
    }
}
