<x-layout title="Courses">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

        <div>
            <h1 class="text-2xl font-bold">Courses</h1>
            <p class="text-gray-500 text-sm mt-1">
                View and manage courses.
            </p>
        </div>

        <a href="/courses/create"
            class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 text-center">
            Create Course
        </a>

    </div>

    <x-alert />

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">

        <div class="mb-4">
            <label for="course-search" class="block font-medium mb-1">
                Search Courses
            </label>

            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                class="w-full md:max-w-sm border border-gray-300 rounded-md px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
            >
        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[700px] text-left text-sm">

                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Duration</th>
                        <th class="px-4 py-3">Fee</th>
                        <th class="px-4 py-3">Difficulty</th>
                        <th class="px-4 py-3">Active</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results">

                    @forelse($courses as $course)

                        <tr class="border-b border-gray-200 hover:bg-gray-50">

                            <td class="px-4 py-3">{{ $course->id }}</td>
                            <td class="px-4 py-3">{{ $course->name }}</td>
                            <td class="px-4 py-3">{{ $course->duration }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                Rs. {{ number_format($course->fee, 2, '.', '') }}
                            </td>
                            <td class="px-4 py-3">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3">
                                {{ $course->is_active ? 'Yes' : 'No' }}
                            </td>

                            <td class="px-4 py-3 whitespace-nowrap">

                                <div class="flex items-center gap-2">

                                    <a href="/courses/{{ $course->id }}"
                                        class="bg-gray-200 text-gray-800 px-3 py-2 rounded-md hover:bg-gray-300">
                                        View
                                    </a>

                                    <a href="/courses/{{ $course->id }}/edit"
                                        class="bg-blue-600 text-white px-3 py-2 rounded-md hover:bg-blue-700">
                                        Edit
                                    </a>

                                    <form
                                        action="/courses/{{ $course->id }}"
                                        method="POST"
                                        class="inline"
                                        onsubmit="return confirm('Are you sure you want to delete this record?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="bg-red-600 text-white px-3 py-2 rounded-md hover:bg-red-700 cursor-pointer">
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout;
        let courseController = null;

        async function searchCourses(search) {

            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();

            const params = new URLSearchParams({
                search: search
            });

            try {
                const response = await fetch(`/courses/search?${params}`, {
                    signal: courseController.signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error('Request failed');
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>
                    `;
                    return;
                }

                courseResults.innerHTML = courses
                    .map(buildTableRow)
                    .join('');

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-red-600">
                            Failed to load courses.
                        </td>
                    </tr>
                `;

                console.error(error);
            }
        }

        searchInput.addEventListener('input', function () {

            clearTimeout(searchTimeout);

            if (courseController) {
                courseController.abort();
            }

            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 400);

        });

        function escapeHtml(value) {
            const element = document.createElement('div');
            element.textContent = value ?? '';
            return element.innerHTML;
        }

        function buildTableRow(course) {

            const csrfToken = @json(csrf_token());

            return `
                <tr class="border-b border-gray-200 hover:bg-gray-50">

                    <td class="px-4 py-3">${course.id}</td>
                    <td class="px-4 py-3">${escapeHtml(course.name)}</td>
                    <td class="px-4 py-3">${escapeHtml(course.duration)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        Rs. ${Number(course.fee).toFixed(2)}
                    </td>
                    <td class="px-4 py-3">${escapeHtml(course.difficulty)}</td>
                    <td class="px-4 py-3">${Number(course.is_active) ? 'Yes' : 'No'}</td>

                    <td class="px-4 py-3 whitespace-nowrap">

                        <div class="flex items-center gap-2">

                            <a href="/courses/${course.id}"
                                class="bg-gray-200 text-gray-800 px-3 py-2 rounded-md hover:bg-gray-300">
                                View
                            </a>

                            <a href="/courses/${course.id}/edit"
                                class="bg-blue-600 text-white px-3 py-2 rounded-md hover:bg-blue-700">
                                Edit
                            </a>

                            <form
                                action="/courses/${course.id}"
                                method="POST"
                                class="inline"
                                onsubmit="return confirm('Are you sure you want to delete this record?')"
                            >
                                <input type="hidden" name="_token" value="${csrfToken}">
                                <input type="hidden" name="_method" value="DELETE">

                                <button type="submit"
                                    class="bg-red-600 text-white px-3 py-2 rounded-md hover:bg-red-700 cursor-pointer">
                                    Delete
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>
            `;
        }
    </script>

</x-layout>