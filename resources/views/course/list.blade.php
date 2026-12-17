<x-layouts.app title="Courses">

    <h1>Courses</h1>

    <!-- Create Course Button -->
    <a href="{{ route('courses.create') }}"
       class="inline-block rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
        Create Course
    </a>

    <!-- Search Input -->
    <div class="mt-4 mb-4">
        <label for="course-search" class="mb-1 block font-medium text-gray-700">
            Search Courses
        </label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
        >
    </div>

    <!-- Courses Table -->
    <div class="overflow-x-auto">
        <table class="w-full min-w-[700px] border-collapse text-left">

            <thead class="bg-gray-100">
                <tr>
                    <th class="border-b px-4 py-3">ID</th>
                    <th class="border-b px-4 py-3">Name</th>
                    <th class="border-b px-4 py-3">Duration</th>
                    <th class="border-b px-4 py-3">Fee</th>
                    <th class="border-b px-4 py-3">Difficulty</th>
                    <th class="border-b px-4 py-3">Active</th>
                    <th class="border-b px-4 py-3">Actions</th>
                </tr>
            </thead>

            <tbody id="course-results">

                @forelse($courses as $course)

                    <tr class="hover:bg-gray-50">

                        <td class="border-b px-4 py-3">{{ $course->id }}</td>

                        <td class="border-b px-4 py-3">{{ $course->name }}</td>

                        <td class="border-b px-4 py-3">{{ $course->duration }} weeks</td>

                        <td class="border-b px-4 py-3">
                            {{ number_format($course->fee, 2) }}
                        </td>

                        <td class="border-b px-4 py-3">{{ $course->difficulty }}</td>

                        <td class="border-b px-4 py-3">
                            {{ $course->is_active ? 'Yes' : 'No' }}
                        </td>

                        <td class="border-b px-4 py-3 whitespace-nowrap">

                            <a href="{{ route('courses.show', $course) }}"
                               class="text-blue-600 hover:text-blue-800 hover:underline">
                                View
                            </a>

                            <a href="{{ route('courses.edit', $course) }}"
                               class="ml-2 text-blue-600 hover:text-blue-800 hover:underline">
                                Edit
                            </a>

                            <x-delete-form :action="route('courses.destroy', $course)" />

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="px-4 py-4 text-center text-gray-500">
                            No courses found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>

    <script>

        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout;
        let controller;

        async function searchCourses(search) {

            const params = new URLSearchParams({
                search: search
            });

            // Cancel previous request
            if (controller) {
                controller.abort();
            }

            controller = new AbortController();

            try {

                const response = await fetch(`/courses/search?${params}`, {
                    signal: controller.signal
                });

                if (!response.ok) {
                    throw new Error("Request failed");
                }

                const courses = await response.json();

                courseResults.innerHTML = '';

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7" class="py-4 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>
                    `;
                    return;
                }

                courses.forEach(course => {
                    courseResults.innerHTML += buildTableRow(course);
                });

            } catch (error) {

                if (error.name === 'AbortError') {

                    console.log('Previous request cancelled');

                } else {

                    console.log('Error occurred:', error.message);

                    // Display error message to the user
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7" class="py-3 text-center text-red-600">
                                Unable to search courses.
                                Please check your internet connection and try again.
                            </td>
                        </tr>
                    `;
                }

            }
        }

        // Debounce search input
        searchInput.addEventListener('input', function() {

            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 300);

        });

        // Build course table rows
        function buildTableRow(course) {

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            return `
                <tr class="hover:bg-gray-50">

                    <td class="border-b px-4 py-3">${course.id}</td>

                    <td class="border-b px-4 py-3">${course.name}</td>

                    <td class="border-b px-4 py-3">${course.duration} weeks</td>

                    <td class="border-b px-4 py-3">${Number(course.fee).toFixed(2)}</td>

                    <td class="border-b px-4 py-3">${course.difficulty}</td>

                    <td class="border-b px-4 py-3">${course.is_active ? 'Yes' : 'No'}</td>

                    <td class="border-b px-4 py-3 whitespace-nowrap">

                        <a href="/courses/${course.id}"
                           class="text-blue-600 hover:text-blue-800 hover:underline">
                            View
                        </a>

                        <a href="/courses/${course.id}/edit"
                           class="ml-2 text-blue-600 hover:text-blue-800 hover:underline">
                            Edit
                        </a>

                        <form action="/courses/${course.id}" method="POST" class="inline"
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

    </script>

</x-layouts.app>
