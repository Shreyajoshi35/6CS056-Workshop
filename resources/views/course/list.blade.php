<x-layouts.app title="Courses">
    <h1>Courses</h1>

    <p>
        <a href="{{ route('courses.create') }}" class="btn">
            Create Course
        </a>
    </p>

    {{-- Course Search --}}
    <div class="form-group">
    <label for="course-search">Search Courses</label>
    <input
        type="search"
        id="course-search"
        placeholder="Search by course name..."
    >
    </div>

    {{-- Courses Table --}}
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">
            @forelse ($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ $course->fee }}</td>
                    <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('courses.show', $course) }}">View</a>
                            <a href="{{ route('courses.edit', $course) }}">Edit</a>
                            <x-delete-form :action="route('courses.destroy', $course)" />
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('course-search');
            const courseResults = document.getElementById('course-results');

            let debounceTimer;
            let searchController = null;

            // Build a course table row
            function buildTableRow(course) {
                const row = document.createElement('tr');

                const values = [
                    course.id,
                    course.name,
                    course.duration + ' weeks',
                    course.fee,
                    course.is_active ? 'Active' : 'Inactive'
                ];

                values.forEach(value => {
                    const cell = document.createElement('td');
                    cell.textContent = value ?? '';
                    row.appendChild(cell);
                });

                // Actions
                const actionsCell = document.createElement('td');
                const actions = document.createElement('div');
                actions.className = 'actions';

                // View link
                const viewLink = document.createElement('a');
                viewLink.href = `/courses/${course.id}`;
                viewLink.textContent = 'View';

                // Edit link
                const editLink = document.createElement('a');
                editLink.href = `/courses/${course.id}/edit`;
                editLink.textContent = 'Edit';

                actions.appendChild(viewLink);
                actions.appendChild(editLink);

                // Delete form
                const deleteForm = document.createElement('form');
                deleteForm.method = 'POST';
                deleteForm.action = `/courses/${course.id}`;
                deleteForm.style.display = 'inline';

                deleteForm.onsubmit = function () {
                    return confirm('Are you sure you want to delete this record?');
                };

                const csrfToken = document.querySelector(
                    'meta[name="csrf-token"]'
                );

                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = csrfToken ? csrfToken.content : '';

                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';

                const deleteButton = document.createElement('button');
                deleteButton.type = 'submit';
                deleteButton.textContent = 'Delete';
                deleteButton.className = 'btn';
                deleteButton.style.background = '#dc2626';

                deleteForm.appendChild(csrfInput);
                deleteForm.appendChild(methodInput);
                deleteForm.appendChild(deleteButton);

                actionsCell.appendChild(actions);
                actionsCell.appendChild(deleteForm);

                row.appendChild(actionsCell);

                return row;
            }

            // Search courses from the server
            async function searchCourses() {
                const searchTerm = searchInput.value.trim();

                if (searchController) {
                    searchController.abort();
                }

                searchController = new AbortController();

                const params = new URLSearchParams({
                    search: searchTerm
                });

                try {
                    const response = await fetch(
                        `{{ route('courses.search') }}?${params.toString()}`,
                        {
                            headers: {
                                'Accept': 'application/json'
                            },
                            signal: searchController.signal
                        }
                    );

                    if (!response.ok) {
                        throw new Error('Failed to search courses.');
                    }

                    const courses = await response.json();

                    courseResults.innerHTML = '';

                    if (courses.length === 0) {
                        const row = document.createElement('tr');
                        const cell = document.createElement('td');

                        cell.colSpan = 6;
                        cell.textContent = 'No courses found.';

                        row.appendChild(cell);
                        courseResults.appendChild(row);

                        return;
                    }

                    courses.forEach(course => {
                        courseResults.appendChild(buildTableRow(course));
                    });

                } catch (error) {
                    if (error.name !== 'AbortError') {
                        console.error(error);

                        courseResults.innerHTML =
                            '<tr><td colspan="6">Unable to load courses. Please try again.</td></tr>';
                    }
                }
            }

            // Debounce search input
            searchInput.addEventListener('input', function () {
                clearTimeout(debounceTimer);

                debounceTimer = setTimeout(searchCourses, 300);
            });
        });
    </script>
</x-layouts.app>
