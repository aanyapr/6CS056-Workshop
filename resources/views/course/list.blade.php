
<x-layouts.app title="Courses">

    <h1>Courses</h1>

    {{-- Course Search --}}
    <div class="form-group">
        <label for="course-search">Search Courses</label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >
    </div>

    <a href="{{ route('courses.create') }}" class="btn">Create Course</a>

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
                    <td>{{ $course->duration }} weeks</td>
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
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Course Search JavaScript --}}
    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        const searchUrl = @json(route('courses.search'));
        const csrfToken = @json(csrf_token());

        let searchTimeout;
        let searchController = null;

        // Search courses using Fetch API
        async function searchCourses(search) {

            // Cancel previous request
            if (searchController) {
                searchController.abort();
            }

            // Create new AbortController
            searchController = new AbortController();

            try {
                // Build URL parameters
                const params = new URLSearchParams({
                    search: search
                });

                // Send Fetch request
                const response = await fetch(`${searchUrl}?${params}`, {
                    signal: searchController.signal
                });

                // Check response status
                if (!response.ok) {
                    throw new Error('Failed to fetch courses.');
                }

                // Convert response to JSON
                const courses = await response.json();

                // Clear previous results
                courseResults.innerHTML = '';

                // Display message if no courses found
                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7">No courses found.</td>
                        </tr>
                    `;
                    return;
                }

                // Display matching courses
                courses.forEach(course => {
                    courseResults.innerHTML += buildTableRow(course);
                });

            } catch (error) {

                // Ignore cancelled requests
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Search error:', error);

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7">
                            Unable to load courses. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        // Build HTML table row
        function buildTableRow(course) {

            // Escape text before inserting into HTML
            const escapeHTML = (value) => String(value ?? '').replace(/[&<>"']/g, char => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[char]);

            const id = Number(course.id);

            return `
                <tr>
                    <td>${id}</td>
                    <td>${escapeHTML(course.name)}</td>
                    <td>${escapeHTML(course.duration)} weeks</td>
                    <td>${Number(course.fee).toFixed(2)}</td>
                    <td>${escapeHTML(course.difficulty)}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>

                    <td>
                        <a href="/courses/${id}">View</a>

                        <a href="/courses/${id}/edit">Edit</a>

                        <form action="/courses/${id}"
                              method="POST"
                              style="display:inline"
                              onsubmit="return confirm('Are you sure you want to delete this course?')">

                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit" class="btn">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

        // Debouncing
        searchInput.addEventListener('input', function() {

            // Clear previous timeout
            clearTimeout(searchTimeout);

            // Start a new timeout
            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 500);

        });

    </script>

</x-layouts.app>
