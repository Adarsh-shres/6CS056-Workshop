<x-layouts.app title="Create Student">
    <section class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <h1 class="mb-5 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Create Student</h1>
        <form class="space-y-4" action="{{ route('students.store') }}" method="POST">
            @csrf
            <x-students.form :student="new \App\Models\Student()" />
            <div class="flex flex-wrap items-center gap-3 pt-2">
                <button type="submit" class="inline-flex min-h-10 cursor-pointer items-center justify-center rounded-md bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">Create Student</button>
                <a class="inline-flex min-h-10 items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700" href="{{ route('students.index') }}">Cancel</a>
            </div>
        </form>
    </section>
</x-layouts.app>
