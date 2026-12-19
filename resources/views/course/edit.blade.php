<x-layouts.app title="Edit Course">
    <section class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <h1 class="mb-5 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Edit Course</h1>
        <form class="space-y-4" action="{{ route('courses.update', $course) }}" method="POST">
            @csrf
            @method('PUT')
            @include('course._form')
            <div class="flex flex-wrap items-center gap-3 pt-2">
                <button type="submit" class="inline-flex min-h-10 cursor-pointer items-center justify-center rounded-md bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">Update Course</button>
                <a class="inline-flex min-h-10 items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700" href="{{ route('courses.show', $course) }}">Cancel</a>
            </div>
        </form>
    </section>
</x-layouts.app>
