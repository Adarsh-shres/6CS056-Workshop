const searchInput = document.querySelector('#course-search');
const courseResults = document.querySelector('#course-results');
const courseTemplate = document.querySelector('#course-row-template');
const courseError = document.querySelector('#course-search-error');
let searchTimeout;
let courseController = null;

function buildTableRow(course) {
    const row = courseTemplate.content.firstElementChild.cloneNode(true);
    const fee = Number(course.fee).toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });
    const values = [course.id, course.name, `${course.duration} weeks`, fee,
        course.difficulty, course.is_active ? 'Yes' : 'No'];

    values.forEach((value, index) => { row.cells[index].textContent = value; });
    const id = encodeURIComponent(course.id);
    row.querySelectorAll('a[href]').forEach(link => {
        link.href = link.getAttribute('href').replace('__id__', id);
    });
    const form = row.querySelector('form');
    form.action = form.getAttribute('action').replace('__id__', id);

    return row;
}

async function searchCourses(search) {
    courseController?.abort();
    const request = new AbortController();
    courseController = request;
    const params = new URLSearchParams({ search });
    courseError.hidden = true;

    try {
        const response = await fetch(`${searchInput.dataset.url}?${params}`, {
            signal: request.signal,
            headers: { Accept: 'application/json' },
        });
        if (!response.ok) throw new Error(`HTTP ${response.status}`);
        const courses = await response.json();
        if (request.signal.aborted || courseController !== request) return;

        if (courses.length === 0) {
            courseResults.replaceChildren();
            const cell = courseResults.insertRow().insertCell();
            cell.colSpan = 7;
            cell.textContent = 'No courses found.';
        } else {
            courseResults.replaceChildren(...courses.map(buildTableRow));
        }
    } catch (error) {
        if (error.name === 'AbortError' || request.signal.aborted || courseController !== request) return;
        courseError.textContent = 'Unable to search courses. Please try again.';
        courseError.hidden = false;
    }
}

searchInput.addEventListener('input', () => {
    clearTimeout(searchTimeout);
    // Invalidate old results immediately, even while the next search is waiting.
    courseController?.abort();
    courseError.hidden = true;
    searchTimeout = setTimeout(() => searchCourses(searchInput.value), 300);
});
