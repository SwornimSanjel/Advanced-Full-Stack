<x-layout title="Student List">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

        <div>
            <h1 class="text-2xl font-bold">Students</h1>
            <p class="text-gray-500 text-sm mt-1">
                View and manage students.
            </p>
        </div>

        <a href="/students/create"
            class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 text-center">
            Create New Student
        </a>

    </div>

    <x-alert />

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">

        <div class="mb-4">

            <label for="student-search" class="block font-medium mb-1">
                Search Students
            </label>

            <input
                type="search"
                id="student-search"
                placeholder="Search students..."
                class="w-full md:max-w-sm border border-gray-300 rounded-md px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
            >

        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[900px] text-left text-sm">

                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Phone</th>
                        <th class="px-4 py-3">Address</th>
                        <th class="px-4 py-3">Age</th>
                        <th class="px-4 py-3">Action</th>
                    </tr>
                </thead>

                <tbody id="student-table-body">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>

            </table>

        </div>

        <div id="student-pagination"
            class="flex flex-wrap items-center justify-center gap-3 mt-6">

            <button
                type="button"
                id="student-previous"
                class="bg-gray-200 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-300 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                disabled
            >
                Previous
            </button>

            <span id="student-page" class="text-sm font-medium">
                Page 1
            </span>

            <button
                type="button"
                id="student-next"
                class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                disabled
            >
                Next
            </button>

        </div>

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
                        <td colspan="7" class="px-4 py-6 text-center text-red-600">
                            Failed to load students.
                        </td>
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
                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                            No students found.
                        </td>
                    </tr>
                `;

            }

            data.students.forEach(student => {

                studentTableRows += `
                    <tr class="border-b border-gray-200 hover:bg-gray-50">

                        <td class="px-4 py-3">${student.id}</td>
                        <td class="px-4 py-3">${escapeHtml(student.name)}</td>
                        <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(student.email)}</td>
                        <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(student.phone)}</td>
                        <td class="px-4 py-3">${escapeHtml(student.address)}</td>
                        <td class="px-4 py-3">${escapeHtml(student.age)}</td>

                        <td class="px-4 py-3 whitespace-nowrap">

                            <div class="flex items-center gap-2">

                                <form
                                    action="/students/${student.id}"
                                    method="POST"
                                    class="inline"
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

                                    <button type="submit"
                                        class="bg-red-600 text-white px-3 py-2 rounded-md hover:bg-red-700 cursor-pointer">
                                        Delete
                                    </button>

                                </form>

                                <a href="/students/${student.id}/edit"
                                    class="bg-blue-600 text-white px-3 py-2 rounded-md hover:bg-blue-700">
                                    Edit
                                </a>

                                <a href="/students/${student.id}"
                                    class="bg-gray-200 text-gray-800 px-3 py-2 rounded-md hover:bg-gray-300">
                                    Details
                                </a>

                            </div>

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