<x-layout title="Student List">

    <h1>Students</h1>

    @if (session('success'))
        <div>{{ session('success') }}</div>
    @endif

    <a href="/students/create">Create New Student</a>

    <br><br>

    <label for="student-search">Search Students</label>

    <input
        type="search"
        id="student-search"
        placeholder="Search students..."
    >

    <br><br>

    <table border="1" cellpadding="10">

        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Age</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>

    </table>

    <br>

    <div id="student-pagination">

        <button
            type="button"
            id="student-previous"
            disabled
        >
            Previous
        </button>

        <span id="student-page">Page 1</span>

        <button
            type="button"
            id="student-next"
            disabled
        >
            Next
        </button>

    </div>

    <script>

        const searchInput = document.querySelector('#student-search');

        const studentTableBody = document.querySelector('#student-table-body');

        const previousButton = document.querySelector('#student-previous');

        const nextButton = document.querySelector('#student-next');

        const csrfToken = @json(csrf_token());

        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let searchTimeout;

        async function loadStudents(page = 1) {

            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            const controller = studentController;

            previousButton.disabled = true;
            nextButton.disabled = true;

            const search = searchInput.value;

            const params = new URLSearchParams({
                search: search,
                page: page
            });

            try {

                const response = await fetch(`/students/data?${params}`, {
                    signal: controller.signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error('Request failed');
                }

                const data = await response.json();

                if (controller.signal.aborted) {
                    return;
                }

                studentTableBody.innerHTML = renderStudents(data);

                currentStudentPage = data.current_page;

                lastStudentPage = data.last_page;

                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="7">Failed to load students.</td>
                    </tr>
                `;

                console.error(error);

            }
        }

        function escapeHtml(value) {

            const element = document.createElement('div');

            element.textContent = value ?? '';

            return element.innerHTML;
        }

        function renderStudents(data) {

            let studentTableRows = '';

            if (data.students.length === 0) {

                return `
                    <tr>
                        <td colspan="7">No students found.</td>
                    </tr>
                `;

            }

            data.students.forEach(student => {

                studentTableRows += `
                    <tr>
                        <td>${student.id}</td>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone)}</td>
                        <td>${escapeHtml(student.address)}</td>
                        <td>${escapeHtml(student.age)}</td>

                        <td>

                            <form
                                action="/students/${student.id}"
                                method="POST"
                                style="display:inline"
                                onsubmit="return confirm('Are you sure you want to delete this student?')"
                            >

                                <input
                                    type="hidden"
                                    name="_token"
                                    value="${csrfToken}"
                                >

                                <input
                                    type="hidden"
                                    name="_method"
                                    value="DELETE"
                                >

                                <button type="submit">Delete</button>

                            </form>

                            <a href="/students/${student.id}/edit">
                                Edit
                            </a>

                            <a href="/students/${student.id}">
                                Details
                            </a>

                        </td>
                    </tr>
                `;

            });

            return studentTableRows;
        }

        function updateStudentPagination(
            currentStudentPage,
            lastStudentPage
        ) {

            previousButton.disabled = currentStudentPage === 1;

            nextButton.disabled = currentStudentPage === lastStudentPage;

            document.querySelector('#student-page').textContent =
                `Page ${currentStudentPage}`;

        }

        document.addEventListener('DOMContentLoaded', function () {

            loadStudents(1);

        });

        nextButton.addEventListener('click', function () {

            if (currentStudentPage < lastStudentPage) {

                loadStudents(currentStudentPage + 1);

            }

        });

        previousButton.addEventListener('click', function () {

            if (currentStudentPage > 1) {

                loadStudents(currentStudentPage - 1);

            }

        });

        searchInput.addEventListener('input', function () {

            clearTimeout(searchTimeout);

            if (studentController) {
                studentController.abort();
            }

            previousButton.disabled = true;
            nextButton.disabled = true;

            searchTimeout = setTimeout(() => {

                loadStudents(1);

            }, 400);

        });

    </script>

</x-layout>