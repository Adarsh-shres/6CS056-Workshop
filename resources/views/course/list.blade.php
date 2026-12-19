<x-layouts.app title="Courses">
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Courses</h1>
            <p class="mt-1 text-sm text-gray-600">Search and manage training courses.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="inline-flex min-h-10 cursor-pointer items-center justify-center rounded-md bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700 self-start">Create Course</a>
    </div>
    <section class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <div class="max-w-md">
            <label class="mb-1.5 block text-sm font-medium text-gray-800" for="course-search">Search Courses</label>
            <input class="block min-w-0 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600" type="search" id="course-search" placeholder="Search by course name..."
                   data-url="{{ route('courses.search') }}">
        </div>
        <p id="course-search-error" class="mt-1.5 text-sm text-red-700" role="alert" hidden></p>
        <div class="mt-4 overflow-x-auto rounded-md border border-gray-200 focus-visible:outline-2 focus-visible:outline-blue-700"
             tabindex="0" role="region" aria-label="Courses table">
            <table class="w-full min-w-[44rem] text-left text-sm [&_th]:px-3 [&_th]:py-3 [&_th]:font-semibold [&_td]:px-3 [&_td]:py-2 [&_tbody_tr]:border-b [&_tbody_tr]:border-gray-200 [&_tbody_tr:last-child]:border-b-0 [&_tbody_tr:hover]:bg-gray-50">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Duration</th>
                        <th>Fee</th>
                        <th>Difficulty</th>
                        <th>Active</th>
                        <th class="whitespace-nowrap">Actions</th>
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
                                <div class="flex items-center gap-3 whitespace-nowrap">
                                    <a class="rounded-sm font-medium text-blue-700 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700" href="{{ route('courses.show', $course) }}">View</a>
                                    <a class="rounded-sm font-medium text-blue-700 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700" href="{{ route('courses.edit', $course) }}">Edit</a>
                                    <x-delete-form :action="route('courses.destroy', $course)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7">No courses found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <template id="course-row-template">
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>
                <div class="flex items-center gap-3 whitespace-nowrap">
                    <a class="rounded-sm font-medium text-blue-700 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700" href="{{ route('courses.show', '__id__') }}">View</a>
                    <a class="rounded-sm font-medium text-blue-700 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700" href="{{ route('courses.edit', '__id__') }}">Edit</a>
                    <x-delete-form :action="route('courses.destroy', '__id__')" />
                </div>
            </td>
        </tr>
    </template>
    <script src="{{ asset('js/courses.js') }}" defer></script>
</x-layouts.app>
