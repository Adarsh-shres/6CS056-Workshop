<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = $this->visibleCourses($request)->latest()->orderByDesc('id')->get();

        return view('course.list', ['courses' => $courses]);
    }

    public function search(Request $request)
    {
        $value = $request->query('search', '');
        $search = is_string($value) ? trim($value) : '';
        $query = $this->visibleCourses($request);

        if ($search !== '') {
            // Escape LIKE wildcards so the search is a literal name substring.
            $term = strtr($search, ['!' => '!!', '%' => '!%', '_' => '!_']);
            $query->whereRaw("name LIKE ? ESCAPE '!'", ["%{$term}%"]);
        }

        return response()->json($query->latest()->orderByDesc('id')->get([
            'id', 'name', 'duration', 'fee', 'difficulty', 'is_active',
        ]));
    }

    private function visibleCourses(Request $request): Builder
    {
        $user = $request->user();

        return $user->role === 'admin'
            ? Course::query()
            : $user->courses()->getQuery();
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validatedData($request);
        $course = $request->user()->courses()->create($validated);

        return redirect()->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', ['course' => $course]);
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', ['course' => $course]);
    }

    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->update($this->validatedData($request));

        return redirect()->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    private function validatedData(Request $request): array
    {
        $validated = $request->validate($this->rules());
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }

    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'duration' => 'required|integer|min:1|max:2147483647',
            'fee' => 'required|numeric|min:0|max:99999999.99',
            'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active' => 'sometimes|boolean',
        ];
    }
}
