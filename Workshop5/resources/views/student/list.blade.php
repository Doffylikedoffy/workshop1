<x-layouts.app title="Students">
    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">Create Student</a>

    {{-- Student Search --}}
    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search by name, email or phone..."
        >
    </div>

    {{-- Student Table --}}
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

        <tbody id="student-results">
            <tr>
                <td colspan="5">Loading students...</td>
            </tr>
        </tbody>
    </table>

    {{-- Pagination --}}
    <div id="pagination" class="form-group">
        <button type="button" id="previous-page" disabled>
            Previous
        </button>

        <span id="page-info">Page 1</span>

        <button type="button" id="next-page" disabled>
            Next
        </button>
    </div>

    <script>
        const studentResults = document.querySelector('#student-results');
        const studentSearch = document.querySelector('#student-search');

        const previousButton = document.querySelector('#previous-page');
        const nextButton = document.querySelector('#next-page');
        const pageInfo = document.querySelector('#page-info');

        const dataUrl = @json(route('students.data'));
        const csrfToken = @json(csrf_token());

        let currentPage = 1;
        let searchTimeout;
        let searchController = null;

        // Load student data from Laravel
        async function loadStudents(page = 1) {

            // Cancel previous request
            if (searchController) {
                searchController.abort();
            }

            searchController = new AbortController();

            const params = new URLSearchParams({
                page: page,
                search: studentSearch.value
            });

            try {
                const response = await fetch(
                    `${dataUrl}?${params.toString()}`,
                    {
                        signal: searchController.signal,
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                if (!response.ok) {
                    throw new Error(`Server error: ${response.status}`);
                }

                const result = await response.json();

                currentPage = result.current_page;

                // Display student records
                studentResults.innerHTML = result.students.length
                    ? result.students.map(buildStudentRow).join('')
                    : '<tr><td colspan="5">No students found.</td></tr>';

                // Update pagination
                pageInfo.textContent =
                    `Page ${result.current_page} of ${result.last_page}`;

                previousButton.disabled = result.current_page <= 1;
                nextButton.disabled =
                    result.current_page >= result.last_page;

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Student loading error:', error);

                studentResults.innerHTML =
                    '<tr><td colspan="5">Unable to load students.</td></tr>';

                pageInfo.textContent = 'Unable to load pagination.';
                previousButton.disabled = true;
                nextButton.disabled = true;
            }
        }

        // Escape HTML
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

        // Build student table row
        function buildStudentRow(student) {

            const studentId = encodeURIComponent(student.id);

            return `
                <tr>
                    <td>${escapeHtml(student.id)}</td>
                    <td>${escapeHtml(student.name)}</td>
                    <td>${escapeHtml(student.email)}</td>
                    <td>${escapeHtml(student.phone)}</td>
                    <td>
                        <a href="/students/${studentId}">View</a>

                        <a href="/students/${studentId}/edit">Edit</a>

                        <form action="/students/${studentId}"
                              method="POST"
                              class="inline-form"
                              onsubmit="return confirm('Are you sure you want to delete this student?')">

                            <input type="hidden"
                                   name="_token"
                                   value="${escapeHtml(csrfToken)}">

                            <input type="hidden"
                                   name="_method"
                                   value="DELETE">

                            <button type="submit" class="btn">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

        // Debounced search
        studentSearch.addEventListener('input', function () {

            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(function () {
                loadStudents(1);
            }, 500);

        });

        // Previous page
        previousButton.addEventListener('click', function () {
            if (currentPage > 1) {
                loadStudents(currentPage - 1);
            }
        });

        // Next page
        nextButton.addEventListener('click', function () {
            loadStudents(currentPage + 1);
        });

        // Initial loading
        loadStudents(1);
    </script>

</x-layouts.app>
