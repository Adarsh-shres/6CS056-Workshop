<x-layouts.app title="Courses">
    <h1>Courses</h1>
    <a href="{{ route('courses.create') }}" class="btn">Create Course</a>
    <div class="form-group list-search">
        <label for="course-search">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search by course name..."
               data-url="{{ route('courses.search') }}">
    </div>
    <p id="course-search-error" class="error" role="alert" hidden></p>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration . ' weeks' }}</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">No courses found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <template id="course-row-template">
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>
                <a href="{{ route('courses.show', '__id__') }}">View</a>
                <a href="{{ route('courses.edit', '__id__') }}">Edit</a>
                <x-delete-form :action="route('courses.destroy', '__id__')" />
            </td>
        </tr>
    </template>
    <script src="{{ asset('js/courses.js') }}" defer></script>
</x-layouts.app>
