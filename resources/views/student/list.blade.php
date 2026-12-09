
<x-layouts.app title="Students">

    <h1>Students</h1>

    {{-- Student Search --}}
    <div class="form-group">
        <label for="student-search">Search Students</label>

        <input
            type="search"
            id="student-search"
            placeholder="Search by student name..."
        >
    </div>

    <a href="{{ route('students.create') }}" class="btn">Create Student</a>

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

        {{-- JavaScript will insert student rows here --}}
        <tbody id="student-table-body">
            <tr>
                <td colspan="5">Loading students...</td>
            </tr>
        </tbody>
    </table>

    {{-- Pagination Controls --}}
    <div class="pagination">
        <button type="button" id="previous-page" disabled>
            Previous
        </button>

        <span id="page-info">Page 1 of 1</span>

        <button type="button" id="next-page" disabled>
            Next
        </button>
    </div>

    {{-- Student Search and Pagination JavaScript --}}
    <script>
        const studentSearch = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');

        const previousButton = document.querySelector('#previous-page');
        const nextButton = document.querySelector('#next-page');
        const pageInfo = document.querySelector('#page-info');

        const dataUrl = @json(route('students.data'));
        const csrfToken = @json(csrf_token());

        let currentStudentPage = 1;
        let lastStudentPage = 1;

        let searchTimeout;
        let studentController = null;

        // Load students from the server
        async function loadStudents(page = 1) {

            // Cancel the previous request
            if (studentController) {
                studentController.abort();
            }

            // Create a new AbortController
            studentController = new AbortController();

            try {

                // Build URL parameters
                const params = new URLSearchParams({
                    search: studentSearch.value,
                    page: page
                });

                // Fetch student data
                const response = await fetch(`${dataUrl}?${params}`, {
                    signal: studentController.signal
                });

                // Check response status
                if (!response.ok) {
                    throw new Error('Failed to fetch students.');
                }

                // Convert response to JSON
                const data = await response.json();

                // Update pagination information
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                // Display students
                renderStudents(data.students);

                // Update pagination buttons
                updateStudentPagination();

            } catch (error) {

                // Ignore cancelled requests
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Student loading error:', error);

                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="5">
                            Unable to load students. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        // Display student rows
        function renderStudents(students) {

            studentTableBody.innerHTML = '';

            if (students.length === 0) {
                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                `;
                return;
            }

            students.forEach(student => {
                studentTableBody.innerHTML += buildStudentRow(student);
            });
        }

        // Build HTML for each student
        function buildStudentRow(student) {

            // Escape text before inserting into HTML
            const escapeHTML = (value) => String(value ?? '').replace(/[&<>"']/g, char => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[char]);

            const id = Number(student.id);

            return `
                <tr>
                    <td>${id}</td>
                    <td>${escapeHTML(student.name)}</td>
                    <td>${escapeHTML(student.email)}</td>
                    <td>${escapeHTML(student.phone)}</td>

                    <td>
                        <a href="/students/${id}">View</a>

                        <a href="/students/${id}/edit">Edit</a>

                        <form action="/students/${id}"
                              method="POST"
                              style="display:inline"
                              onsubmit="return confirm('Are you sure you want to delete this student?')">

                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit" class="btn">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

        // Update pagination buttons and page information
        function updateStudentPagination() {

            pageInfo.textContent =
                `Page ${currentStudentPage} of ${lastStudentPage}`;

            previousButton.disabled = currentStudentPage <= 1;

            nextButton.disabled =
                currentStudentPage >= lastStudentPage;
        }

        // Previous page button
        previousButton.addEventListener('click', function() {

            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }

        });

        // Next page button
        nextButton.addEventListener('click', function() {

            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }

        });

        // Search students with debouncing
        studentSearch.addEventListener('input', function() {

            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 500);

        });

        // Load the first page when the document is ready
        document.addEventListener('DOMContentLoaded', function() {
            loadStudents(1);
        });

    </script>

</x-layouts.app>
