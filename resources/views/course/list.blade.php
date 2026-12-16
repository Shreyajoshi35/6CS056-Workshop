<x-layouts.app title="Courses">

    <div class="w-full min-w-0 space-y-6">

        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 min-w-0">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    Courses
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Manage all available courses.
                </p>
            </div>

            <a
                href="{{ route('courses.create') }}"
                class="inline-block bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 text-center"
            >
                Create Course
            </a>
        </div>

        {{-- Course Search --}}
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4 min-w-0">

            <label for="course-search" class="block text-sm font-medium text-gray-700 mb-2">
                Search Courses
            </label>

            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                class="w-full min-w-0 px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            >

        </div>

        {{-- Courses Table --}}
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm min-w-0 overflow-hidden">

            <div class="w-full overflow-x-auto">

                <table class="w-full min-w-[650px] text-sm text-left">

                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="px-4 py-3 font-semibold">ID</th>
                            <th class="px-4 py-3 font-semibold">Name</th>
                            <th class="px-4 py-3 font-semibold">Duration</th>
                            <th class="px-4 py-3 font-semibold">Fee</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-4 py-3 font-semibold">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="course-results" class="divide-y divide-gray-200">

                        @forelse ($courses as $course)

                            <tr class="hover:bg-gray-50">

                                <td class="px-4 py-3">{{ $course->id }}</td>

                                <td class="px-4 py-3 font-medium text-gray-900">
                                    {{ $course->name }}
                                </td>

                                <td class="px-4 py-3">
                                    {{ $course->duration }} weeks
                                </td>

                                <td class="px-4 py-3">
                                    {{ $course->fee }}
                                </td>

                                <td class="px-4 py-3">
                                    {{ $course->is_active ? 'Active' : 'Inactive' }}
                                </td>

                                <td class="px-4 py-3 whitespace-nowrap">

                                    <div class="flex items-center gap-3">

                                        <a
                                            href="{{ route('courses.show', $course) }}"
                                            class="text-blue-600 hover:text-blue-800"
                                        >
                                            View
                                        </a>

                                        <a
                                            href="{{ route('courses.edit', $course) }}"
                                            class="text-green-600 hover:text-green-800"
                                        >
                                            Edit
                                        </a>

                                        <x-delete-form :action="route('courses.destroy', $course)" />

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                    No courses found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    {{-- Search Functionality --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const searchInput = document.getElementById('course-search');
            const courseResults = document.getElementById('course-results');

            let debounceTimer;
            let searchController = null;

            // Build a course table row
            function buildTableRow(course) {

                const row = document.createElement('tr');
                row.className = 'hover:bg-gray-50';

                const values = [
                    course.id,
                    course.name,
                    course.duration + ' weeks',
                    course.fee,
                    course.is_active ? 'Active' : 'Inactive'
                ];

                values.forEach(value => {

                    const cell = document.createElement('td');
                    cell.className = 'px-4 py-3';
                    cell.textContent = value ?? '';

                    row.appendChild(cell);

                });

                // Actions
                const actionsCell = document.createElement('td');
                actionsCell.className = 'px-4 py-3 whitespace-nowrap';

                const actions = document.createElement('div');
                actions.className = 'flex items-center gap-3';

                // View link
                const viewLink = document.createElement('a');
                viewLink.href = `/courses/${course.id}`;
                viewLink.textContent = 'View';
                viewLink.className = 'text-blue-600 hover:text-blue-800';

                // Edit link
                const editLink = document.createElement('a');
                editLink.href = `/courses/${course.id}/edit`;
                editLink.textContent = 'Edit';
                editLink.className = 'text-green-600 hover:text-green-800';

                actions.appendChild(viewLink);
                actions.appendChild(editLink);

                // Delete form
                const deleteForm = document.createElement('form');
                deleteForm.method = 'POST';
                deleteForm.action = `/courses/${course.id}`;
                deleteForm.className = 'inline';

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
                deleteButton.className =
                    'bg-red-600 text-white px-3 py-2 rounded-md hover:bg-red-700 cursor-pointer';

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
                        cell.className = 'px-4 py-6 text-center text-gray-500';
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
                            '<tr><td colspan="6" class="px-4 py-6 text-center text-red-600">Unable to load courses. Please try again.</td></tr>';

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