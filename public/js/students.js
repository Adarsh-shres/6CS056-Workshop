const studentSearch = document.querySelector('#student-search');
const studentTableBody = document.querySelector('#student-table-body');
const studentTemplate = document.querySelector('#student-row-template');
const previousButton = document.querySelector('#student-previous');
const nextButton = document.querySelector('#student-next');
const pageLabel = document.querySelector('#student-page');
const studentError = document.querySelector('#student-search-error');

let currentStudentPage = 1;
let lastStudentPage = 1;
let studentController = null;
let searchTimeout;
let loadedSearch = '';

function renderStudents(data) {
    studentTableBody.replaceChildren();

    if (data.students.length === 0) {
        const cell = studentTableBody.insertRow().insertCell();
        cell.colSpan = 5;
        cell.textContent = 'No students found.';
        return;
    }

    for (const student of data.students) {
        const row = studentTemplate.content.firstElementChild.cloneNode(true);
        const values = [student.id, student.name, student.email, student.phone];
        values.forEach((value, index) => { row.cells[index].textContent = value; });

        const id = encodeURIComponent(student.id);
        row.querySelectorAll('a[href]').forEach(link => {
            link.href = link.getAttribute('href').replace('__id__', id);
        });
        const form = row.querySelector('form');
        form.action = form.getAttribute('action').replace('__id__', id);
        studentTableBody.append(row);
    }
}

function updateStudentPagination() {
    const searchChanged = loadedSearch !== studentSearch.value.trim();
    previousButton.disabled = searchChanged || currentStudentPage <= 1;
    nextButton.disabled = searchChanged || currentStudentPage >= lastStudentPage;
    pageLabel.textContent = `Page ${currentStudentPage}`;
}

async function loadStudents(page = 1) {
    studentController?.abort();
    const request = new AbortController();
    studentController = request;
    const search = studentSearch.value.trim();
    const params = new URLSearchParams({ search, page });
    previousButton.disabled = true;
    nextButton.disabled = true;
    studentError.hidden = true;

    try {
        const response = await fetch(`${studentSearch.dataset.url}?${params}`, {
            signal: request.signal,
            headers: { Accept: 'application/json' },
        });
        if (!response.ok) throw new Error(`HTTP ${response.status}`);
        const data = await response.json();
        if (request.signal.aborted || studentController !== request) return;

        renderStudents(data);
        loadedSearch = search;
        currentStudentPage = data.current_page;
        lastStudentPage = data.last_page;
    } catch (error) {
        if (error.name === 'AbortError' || request.signal.aborted || studentController !== request) return;
        studentError.textContent = 'Unable to load students. Please try again.';
        studentError.hidden = false;
    } finally {
        if (!request.signal.aborted && studentController === request) updateStudentPagination();
    }
}

document.addEventListener('DOMContentLoaded', () => loadStudents());

nextButton.addEventListener('click', () => {
    if (currentStudentPage < lastStudentPage) loadStudents(currentStudentPage + 1);
});

previousButton.addEventListener('click', () => {
    if (currentStudentPage > 1) loadStudents(currentStudentPage - 1);
});

studentSearch.addEventListener('input', () => {
    clearTimeout(searchTimeout);
    studentController?.abort();
    previousButton.disabled = true;
    nextButton.disabled = true;
    studentError.hidden = true;
    searchTimeout = setTimeout(() => loadStudents(1), 300);
});
