
<x-layouts.app title="Students">

    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">Create Student</a>

    <!-- Search Input -->
    <div class="form-group">
        <label for="student-search">Search Students</label>

        <input
            type="search"
            id="student-search"
            placeholder="Search by student name..."
        >
    </div>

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

        <tbody id="student-table-body">
            <tr>
                <td colspan="5">Loading students...</td>
            </tr>
        </tbody>
    </table>

    <!-- Pagination Controls -->
    <div class="pagination">

        <button type="button" id="previous-page" class="btn" disabled>
            Previous
        </button>

        <span id="page-info">Page 1 of 1</span>

        <button type="button" id="next-page" class="btn" disabled>
            Next
        </button>

    </div>

    <script>

        const searchInput = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');

        const previousButton = document.querySelector('#previous-page');
        const nextButton = document.querySelector('#next-page');
        const pageInfo = document.querySelector('#page-info');

        let currentStudentPage = 1;
        let lastStudentPage = 1;

        let searchTimeout;
        let studentController;

        async function loadStudents(search = searchInput.value, page = currentStudentPage) {

            const params = new URLSearchParams({
                search: search,
                page: page
            });

            // Cancel previous request
            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            try {
                const response = await fetch(`/students/data?${params}`, {
                    signal: studentController.signal
                });

                if (!response.ok) {
                    throw new Error("Request failed");
                }

                const data = await response.json();

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                studentTableBody.innerHTML = '';

                if (data.students.length === 0) {
                    studentTableBody.innerHTML = `
                        <tr>
                            <td colspan="5">No students found.</td>
                        </tr>
                    `;
                } else {
                    data.students.forEach(student => {
                        studentTableBody.innerHTML += buildTableRow(student);
                    });
                }

                // Update pagination
                pageInfo.textContent = `Page ${currentStudentPage} of ${lastStudentPage}`;

                previousButton.disabled = currentStudentPage <= 1;
                nextButton.disabled = currentStudentPage >= lastStudentPage;

            } catch (error) {

                if (error.name === 'AbortError') {

                    console.log('Previous request cancelled');

                } else {

                    console.log('Error occurred:', error.message);

                    // Display error message to the user
                    studentTableBody.innerHTML = `
                        <tr>
                            <td colspan="5" style="color: red; text-align: center;">
                                Unable to load students.
                                Please check your internet connection and try again.
                            </td>
                        </tr>
                    `;

                }

            }
        }

        // Search students with debounce
        searchInput.addEventListener('input', function() {

            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                currentStudentPage = 1;
                loadStudents(this.value, currentStudentPage);
            }, 300);

        });

        // Previous page
        previousButton.addEventListener('click', function() {

            if (currentStudentPage > 1) {
                currentStudentPage--;
                loadStudents(searchInput.value, currentStudentPage);
            }

        });

        // Next page
        nextButton.addEventListener('click', function() {

            if (currentStudentPage < lastStudentPage) {
                currentStudentPage++;
                loadStudents(searchInput.value, currentStudentPage);
            }

        });

        // Build student table row
        function buildTableRow(student) {

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            return `
                <tr>
                    <td>${student.id}</td>
                    <td>${student.name}</td>
                    <td>${student.email}</td>
                    <td>${student.phone}</td>
                    <td>
                        <a href="/students/${student.id}">View</a>
                        <a href="/students/${student.id}/edit">Edit</a>

                        <form action="/students/${student.id}" method="POST" class="inline-form"
                            onsubmit="return confirm('Are you sure you want to delete this record?')">

                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit" class="btn">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

        // Load students when the page opens
        loadStudents();

    </script>

</x-layouts.app>
