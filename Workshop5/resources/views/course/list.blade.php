<x-layouts.app title="Courses">
    <h1>Courses</h1>

    <p>Welcome, {{ auth()->user()->name }}!</p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>

    <br>

    <a href="{{ route('courses.create') }}" class="btn">Create Course</a>

    {{-- Course Search --}}
    <div class="form-group">
        <label for="course-search">Search Courses</label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >
    </div>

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

                        @if(auth()->id() === $course->user_id)
                            <a href="{{ route('courses.edit', $course) }}">Edit</a>
                            <x-delete-form :action="route('courses.destroy', $course)" />
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Fetch API Course Search --}}
    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        const searchUrl = @json(route('courses.search'));
        const currentUserId = @json(auth()->id());

        // Store the current AbortController
        let searchController = null;

        async function searchCourses(search) {

            // Cancel the previous request if it is still running
            if (searchController) {
                searchController.abort();
            }

            // Create a new AbortController for this request
            searchController = new AbortController();

            // Build URLSearchParams with the search term
            const params = new URLSearchParams({
                search: search
            });

            try {
                // Send fetch request to Laravel
                const response = await fetch(`${searchUrl}?${params.toString()}`, {
                    signal: searchController.signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                // Check whether the server returned a successful response
                if (!response.ok) {
                    throw new Error(`Server error: ${response.status}`);
                }

                // Get matching courses as JSON
                const courses = await response.json();

                // Update the table
                courseResults.innerHTML = courses.length
                    ? courses.map(buildTableRow).join('')
                    : '<tr><td colspan="7">No courses found.</td></tr>';

            } catch (error) {

                // Ignore errors caused by intentionally cancelled requests
                if (error.name === 'AbortError') {
                    return;
                }

                // Handle other network or server errors
                console.error('Search error:', error);

                courseResults.innerHTML =
                    '<tr><td colspan="7">Unable to load courses. Please try again.</td></tr>';
            }
        }

        // Debouncing
        let searchTimeout;

        searchInput.addEventListener('input', function () {

            // Clear the previous timeout
            clearTimeout(searchTimeout);

            // Wait 500 milliseconds before searching
            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 500);

        });

        // Escape HTML before displaying course information
        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[char];
            });
        }

        // Build a table row for each course
        function buildTableRow(course) {

            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            )?.getAttribute('content') || '';

            const isOwner = Number(course.user_id) === Number(currentUserId);

            return `
                <tr>
                    <td>${escapeHtml(course.id)}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${escapeHtml(course.duration)} weeks</td>
                    <td>Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>
                    <td>
                        <a href="/courses/${encodeURIComponent(course.id)}">View</a>

                        ${isOwner ? `
                            <a href="/courses/${encodeURIComponent(course.id)}/edit">Edit</a>

                            <form action="/courses/${encodeURIComponent(course.id)}"
                                  method="POST"
                                  class="inline-form"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">

                                <input type="hidden" name="_token"
                                       value="${escapeHtml(csrfToken)}"
                                       autocomplete="off">

                                <input type="hidden" name="_method" value="DELETE">

                                <button type="submit" class="btn">Delete</button>
                            </form>
                        ` : ''}
                    </td>
                </tr>
            `;
        }
    </script>

</x-layouts.app>
