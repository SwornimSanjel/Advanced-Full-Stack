<!DOCTYPE html>
<html>
<head>
    <title>Courses</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

<h1>Courses</h1>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<a href="/courses/create">Create Course</a>

<br><br>

<div class="form-group">
    <label for="course-search">Search Courses</label>

    <input
        type="search"
        id="course-search"
        placeholder="Search by course name..."
    >
</div>

<br>

<table border="1" cellpadding="10">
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
                <td>{{ $course->duration }}</td>
                <td>Rs. {{ number_format($course->fee, 2, '.', '') }}</td>
                <td>{{ $course->difficulty }}</td>
                <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>

                <td>
                    <a href="/courses/{{ $course->id }}">View</a>

                    <a href="/courses/{{ $course->id }}/edit">Edit</a>

                    <form
                        action="/courses/{{ $course->id }}"
                        method="POST"
                        style="display:inline"
                        onsubmit="return confirm('Are you sure you want to delete this record?')"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit">Delete</button>
                    </form>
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
                        <td colspan="7">No courses found.</td>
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
                    <td colspan="7">Failed to load courses.</td>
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

        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute('content');

        return `
            <tr>
                <td>${course.id}</td>
                <td>${escapeHtml(course.name)}</td>
                <td>${escapeHtml(course.duration)}</td>
                <td>Rs. ${Number(course.fee).toFixed(2)}</td>
                <td>${escapeHtml(course.difficulty)}</td>
                <td>${Number(course.is_active) ? 'Yes' : 'No'}</td>

                <td>
                    <a href="/courses/${course.id}">View</a>

                    <a href="/courses/${course.id}/edit">Edit</a>

                    <form
                        action="/courses/${course.id}"
                        method="POST"
                        style="display:inline"
                        onsubmit="return confirm('Are you sure you want to delete this record?')"
                    >
                        <input type="hidden" name="_token" value="${csrfToken}">

                        <input type="hidden" name="_method" value="DELETE">

                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        `;
    }
</script>

</body>
</html>