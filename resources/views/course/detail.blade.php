<x-layouts.app title="Course Details">
    <section class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <h1 class="mb-6 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Course Details</h1>
        <dl class="grid grid-cols-1 gap-x-8 gap-y-5 md:grid-cols-2">
            <div class="min-w-0">
                <dt class="text-sm font-medium text-gray-500">ID</dt>
                <dd class="mt-1 font-medium text-gray-900 wrap-break-word">{{ $course->id }}</dd>
            </div>
            <div class="min-w-0">
                <dt class="text-sm font-medium text-gray-500">Name</dt>
                <dd class="mt-1 font-medium text-gray-900 wrap-break-word">{{ $course->name }}</dd>
            </div>
            <div class="min-w-0 md:col-span-2">
                <dt class="text-sm font-medium text-gray-500">Description</dt>
                <dd class="mt-1 font-medium text-gray-900 wrap-break-word">{{ $course->description }}</dd>
            </div>
            <div class="min-w-0">
                <dt class="text-sm font-medium text-gray-500">Duration</dt>
                <dd class="mt-1 font-medium text-gray-900 wrap-break-word">{{ $course->duration . ' weeks' }}</dd>
            </div>
            <div class="min-w-0">
                <dt class="text-sm font-medium text-gray-500">Fee</dt>
                <dd class="mt-1 font-medium text-gray-900 wrap-break-word">{{ number_format($course->fee, 2) }}</dd>
            </div>
            <div class="min-w-0">
                <dt class="text-sm font-medium text-gray-500">Difficulty</dt>
                <dd class="mt-1 font-medium text-gray-900 wrap-break-word">{{ $course->difficulty }}</dd>
            </div>
            <div class="min-w-0">
                <dt class="text-sm font-medium text-gray-500">Active</dt>
                <dd class="mt-1 font-medium text-gray-900 wrap-break-word">{{ $course->is_active ? 'Yes' : 'No' }}</dd>
            </div>
        </dl>
        <div class="mt-6 border-t border-gray-200 pt-5 flex flex-wrap items-center gap-3">
            <a href="{{ route('courses.edit', $course) }}" class="inline-flex min-h-10 cursor-pointer items-center justify-center rounded-md bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">Edit Course</a>
            <a class="inline-flex min-h-10 items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700" href="{{ route('courses.index') }}">Back to Courses</a>
        </div>
    </section>
</x-layouts.app>
