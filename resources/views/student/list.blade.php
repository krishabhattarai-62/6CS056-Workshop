<x-layouts.app title="Students">

    <h1>Students</h1>

    <!-- Create Student Button -->
    <a href="{{ route('students.create') }}"
       class="inline-block rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
        Create Student
    </a>

    <!-- Search Input -->
    <div class="mt-4 mb-4">

        <label for="student-search" class="mb-1 block font-medium text-gray-700">
            Search Students
        </label>

        <input
            type="search"
            id="student-search"
            placeholder="Search by student name..."
            class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
        >

    </div>

    <!-- Students Table -->
    <div class="overflow-x-auto">

        <table class="w-full min-w-[600px] border-collapse text-left">

            <thead class="bg-gray-100">
                <tr>
                    <th class="border-b px-4 py-3">ID</th>
                    <th class="border-b px-4 py-3">Name</th>
                    <th class="border-b px-4 py-3">Email</th>
                    <th class="border-b px-4 py-3">Phone</th>
                    <th class="border-b px-4 py-3">Actions</th>
                </tr>
            </thead>

            <tbody id="student-table-body">

                <tr>
                    <td colspan="5" class="px-4 py-4 text-center text-gray-500">
                        Loading students...
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

    <!-- Pagination Controls -->
    <div class="mt-4 flex flex-wrap items-center justify-center gap-4">

        <button
            type="button"
            id="previous-page"
            class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-300 disabled:text-gray-500"
            disabled
        >
            Previous
        </button>

        <span id="page-info" class="font-medium text-gray-700">
            Page 1 of 1
        </span>

        <button
            type="button"
            id="next-page"
            class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-300 disabled:text-gray-500"
            disabled
        >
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
                            <td colspan="5" class="px-4 py-4 text-center text-gray-500">
                                No students found.
                            </td>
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
                            <td colspan="5" class="py-3 text-center text-red-600">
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
                <tr class="hover:bg-gray-50">

                    <td class="border-b px-4 py-3">${student.id}</td>

                    <td class="border-b px-4 py-3">${student.name}</td>

                    <td class="border-b px-4 py-3">${student.email}</td>

                    <td class="border-b px-4 py-3">${student.phone}</td>

                    <td class="border-b px-4 py-3 whitespace-nowrap">

                        <a href="/students/${student.id}"
                           class="text-blue-600 hover:text-blue-800 hover:underline">
                            View
                        </a>

                        <a href="/students/${student.id}/edit"
                           class="ml-2 text-blue-600 hover:text-blue-800 hover:underline">
                            Edit
                        </a>

                        <form action="/students/${student.id}" method="POST" class="inline"
                            onsubmit="return confirm('Are you sure you want to delete this record?')">

                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit"
                                class="ml-2 rounded-md bg-red-600 px-3 py-1 text-white hover:bg-red-700">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>
            `;
        }

        // Load students when the page opens
        loadStudents();

    </script>

</x-layouts.app>
