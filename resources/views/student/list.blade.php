<x-layouts.app title="Students">
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Students</h1>
            <p class="mt-1 text-sm text-gray-600">Search and manage student records.</p>
        </div>
        <a href="{{ route('students.create') }}" class="inline-flex min-h-10 cursor-pointer items-center justify-center rounded-md bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700 self-start">Create Student</a>
    </div>
    <section class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <div class="max-w-md">
            <label class="mb-1.5 block text-sm font-medium text-gray-800" for="student-search">Search Students</label>
            <input class="block min-w-0 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600" type="search" id="student-search" placeholder="Search by student name..."
                   data-url="{{ route('students.data') }}">
        </div>
        <p id="student-search-error" class="mt-1.5 text-sm text-red-700" role="alert" hidden></p>
        <div class="mt-4 overflow-x-auto rounded-md border border-gray-200 focus-visible:outline-2 focus-visible:outline-blue-700"
             tabindex="0" role="region" aria-label="Students table">
            <table class="w-full min-w-[44rem] text-left text-sm [&_th]:px-3 [&_th]:py-3 [&_th]:font-semibold [&_td]:px-3 [&_td]:py-2 [&_tbody_tr]:border-b [&_tbody_tr]:border-gray-200 [&_tbody_tr:last-child]:border-b-0 [&_tbody_tr:hover]:bg-gray-50">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th class="whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body"></tbody>
            </table>
        </div>
        <div id="student-pagination" class="mt-4 flex flex-wrap items-center gap-2 text-sm font-medium text-gray-700" aria-label="Student pagination">
            <button type="button" id="student-previous" class="inline-flex min-h-10 items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700 cursor-pointer disabled:cursor-not-allowed disabled:opacity-50 disabled:hover:bg-white" disabled>Previous</button>
            <span id="student-page" aria-live="polite">Page 1</span>
            <button type="button" id="student-next" class="inline-flex min-h-10 items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700 cursor-pointer disabled:cursor-not-allowed disabled:opacity-50 disabled:hover:bg-white" disabled>Next</button>
        </div>
    </section>
    <template id="student-row-template">
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>
                <div class="flex items-center gap-3 whitespace-nowrap">
                    <a class="rounded-sm font-medium text-blue-700 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700" href="{{ route('students.show', '__id__') }}">View</a>
                    <a class="rounded-sm font-medium text-blue-700 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700" href="{{ route('students.edit', '__id__') }}">Edit</a>
                    <x-delete-form :action="route('students.destroy', '__id__')" />
                </div>
            </td>
        </tr>
    </template>
    <script src="{{ asset('js/students.js') }}" defer></script>
</x-layouts.app>
