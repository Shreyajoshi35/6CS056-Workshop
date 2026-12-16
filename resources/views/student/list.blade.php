<x-layouts.app title="Students">

    <div class="w-full space-y-6">

        {{-- Page Heading --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    Students
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Manage all registered students.
                </p>
            </div>

            <a
                href="{{ route('students.create') }}"
                class="inline-block bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 text-center"
            >
                Create Student
            </a>

        </div>

        {{-- Student Search --}}
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">

            <label for="student-search" class="block text-sm font-medium text-gray-700 mb-2">
                Search Students
            </label>

            <input
                type="search"
                id="student-search"
                placeholder="Search by name, email or phone..."
                class="w-full max-w-md px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            >

        </div>

        {{-- Students Table --}}
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="px-4 py-3 font-semibold">ID</th>
                            <th class="px-4 py-3 font-semibold">Name</th>
                            <th class="px-4 py-3 font-semibold">Email</th>
                            <th class="px-4 py-3 font-semibold">Phone</th>
                            <th class="px-4 py-3 font-semibold">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="student-table-body" class="divide-y divide-gray-200">
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                Loading students...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4">

            <span id="student-page" class="text-sm text-gray-600">
                Page 1 of 1
            </span>

            <div class="flex items-center gap-3">

                <button
                    type="button"
                    id="student-previous"
                    class="bg-gray-200 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-300 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    Previous
                </button>

                <button
                    type="button"
                    id="student-next"
                    class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    Next
                </button>

            </div>

        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('student-search');
            const tableBody = document.getElementById('student-table-body');
            const previousButton = document.getElementById('student-previous');
            const nextButton = document.getElementById('student-next');
            const pageDisplay = document.getElementById('student-page');

            let currentStudentPage = 1;
            let lastStudentPage = 1;
            let studentController = null;
            let debounceTimer = null;

            function updateStudentPagination(currentPage, lastPage) {
                pageDisplay.textContent = `Page ${currentPage} of ${lastPage}`;

                previousButton.disabled = currentPage <= 1;
                nextButton.disabled = currentPage >= lastPage;
            }

            function buildStudentRow(student) {
                const row = document.createElement('tr');
                row.className = 'hover:bg-gray-50';

                [student.id, student.name, student.email, student.phone]
                    .forEach(value => {
                        const cell = document.createElement('td');
                        cell.className = 'px-4 py-3';
                        cell.textContent = value ?? '';
                        row.appendChild(cell);
                    });

                const actionsCell = document.createElement('td');
                actionsCell.className = 'px-4 py-3 whitespace-nowrap';

                const actions = document.createElement('div');
                actions.className = 'flex items-center gap-3';

                const viewLink = document.createElement('a');
                viewLink.href = `/students/${student.id}`;
                viewLink.textContent = 'View';
                viewLink.className = 'text-blue-600 hover:text-blue-800';

                const editLink = document.createElement('a');
                editLink.href = `/students/${student.id}/edit`;
                editLink.textContent = 'Edit';
                editLink.className = 'text-green-600 hover:text-green-800';

                actions.appendChild(viewLink);
                actions.appendChild(editLink);

                actionsCell.appendChild(actions);
                row.appendChild(actionsCell);

                return row;
            }

            function renderStudents(students) {
                tableBody.innerHTML = '';

                if (students.length === 0) {
                    const row = document.createElement('tr');
                    const cell = document.createElement('td');

                    cell.colSpan = 5;
                    cell.className = 'px-4 py-6 text-center text-gray-500';
                    cell.textContent = 'No students found.';

                    row.appendChild(cell);
                    tableBody.appendChild(row);

                    return;
                }

                students.forEach(student => {
                    tableBody.appendChild(buildStudentRow(student));
                });
            }

            async function loadStudents() {
                if (studentController) {
                    studentController.abort();
                }

                studentController = new AbortController();

                const params = new URLSearchParams({
                    search: searchInput.value.trim(),
                    page: currentStudentPage
                });

                tableBody.innerHTML =
                    '<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Loading students...</td></tr>';

                try {
                    const response = await fetch(
                        `{{ route('students.data') }}?${params.toString()}`,
                        {
                            headers: {
                                'Accept': 'application/json'
                            },
                            signal: studentController.signal
                        }
                    );

                    if (!response.ok) {
                        throw new Error('Failed to load students.');
                    }

                    const data = await response.json();

                    currentStudentPage = data.current_page;
                    lastStudentPage = data.last_page;

                    renderStudents(data.students);

                    updateStudentPagination(
                        currentStudentPage,
                        lastStudentPage
                    );

                } catch (error) {
                    if (error.name !== 'AbortError') {
                        console.error(error);

                        tableBody.innerHTML =
                            '<tr><td colspan="5" class="px-4 py-6 text-center text-red-600">Unable to load students. Please try again.</td></tr>';
                    }
                }
            }

            searchInput.addEventListener('input', function () {
                clearTimeout(debounceTimer);

                debounceTimer = setTimeout(function () {
                    currentStudentPage = 1;
                    loadStudents();
                }, 300);
            });

            previousButton.addEventListener('click', function () {
                if (currentStudentPage > 1) {
                    currentStudentPage--;
                    loadStudents();
                }
            });

            nextButton.addEventListener('click', function () {
                if (currentStudentPage < lastStudentPage) {
                    currentStudentPage++;
                    loadStudents();
                }
            });

            // Load the first page when the page opens
            loadStudents();
        });
    </script>
</x-layouts.app>