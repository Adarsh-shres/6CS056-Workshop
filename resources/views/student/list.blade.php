<x-layouts.app title="Students">
    <h1>Students</h1>
    <a href="{{ route('students.create') }}" class="btn">Create Student</a>
    <div class="form-group list-search">
        <label for="student-search">Search Students</label>
        <input type="search" id="student-search" placeholder="Search by student name..."
               data-url="{{ route('students.data') }}">
    </div>
    <p id="student-search-error" class="error" role="alert" hidden></p>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body"></tbody>
    </table>
    <div id="student-pagination" class="student-pagination" aria-label="Student pagination">
        <button type="button" id="student-previous" class="btn" disabled>Previous</button>
        <span id="student-page" aria-live="polite">Page 1</span>
        <button type="button" id="student-next" class="btn" disabled>Next</button>
    </div>
    <template id="student-row-template">
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>
                <a href="{{ route('students.show', '__id__') }}">View</a>
                <a href="{{ route('students.edit', '__id__') }}">Edit</a>
                <x-delete-form :action="route('students.destroy', '__id__')" />
            </td>
        </tr>
    </template>
    <script src="{{ asset('js/students.js') }}" defer></script>
</x-layouts.app>
