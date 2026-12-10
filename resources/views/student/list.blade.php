<x-layouts.app title="Students">
    <h1>Students</h1>

    <p>
        <a href="{{ route('students.create') }}" class="btn">
            Create Student
        </a>
    </p>

    {{-- Student Search --}}
    <div style="margin-bottom: 20px;">
        <input
            type="search"
            id="student-search"
            placeholder="Search by name, email or phone..."
            style="padding: 10px; width: 100%; max-width: 400px;"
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

    {{-- Pagination --}}
    <div style="margin-top: 20px; display: flex; align-items: center; gap: 15px;">
        <button type="button" id="student-previous" class="btn">
            Previous
        </button>

        <span id="student-page">Page 1 of 1</span>

        <button type="button" id="student-next" class="btn">
            Next
        </button>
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

                [student.id, student.name, student.email, student.phone]
                    .forEach(value => {
                        const cell = document.createElement('td');
                        cell.textContent = value ?? '';
                        row.appendChild(cell);
                    });

                const actionsCell = document.createElement('td');
                const actions = document.createElement('div');
                actions.className = 'actions';

                const viewLink = document.createElement('a');
                viewLink.href = `/students/${student.id}`;
                viewLink.textContent = 'View';

                const editLink = document.createElement('a');
                editLink.href = `/students/${student.id}/edit`;
                editLink.textContent = 'Edit';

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
                    '<tr><td colspan="5">Loading students...</td></tr>';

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
                            '<tr><td colspan="5">Unable to load students. Please try again.</td></tr>';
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
