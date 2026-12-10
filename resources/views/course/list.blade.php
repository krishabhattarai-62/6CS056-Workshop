
<x-layouts.app title="Courses">

    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}" class="btn">Create Course</a>

    <!-- Search Input -->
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
                            <td colspan="7">No courses found.</td>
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
                            <td colspan="7" style="color: red; text-align: center;">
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
                <tr>
                    <td>${course.id}</td>
                    <td>${course.name}</td>
                    <td>${course.duration} weeks</td>
                    <td>${Number(course.fee).toFixed(2)}</td>
                    <td>${course.difficulty}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>
                    <td>
                        <a href="/courses/${course.id}">View</a>
                        <a href="/courses/${course.id}/edit">Edit</a>

                        <form action="/courses/${course.id}" method="POST" class="inline-form"
                            onsubmit="return confirm('Are you sure you want to delete this record?')">

                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit" class="btn">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

    </script>

</x-layouts.app>
