<x-layout title="Course Details">

    <div class="w-full max-w-3xl mx-auto">

        <h1 class="text-2xl font-bold mb-6">Course Details</h1>

        <x-alert />

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <p class="text-sm text-gray-500">ID</p>
                    <p class="font-medium text-gray-900">{{ $course->id }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Name</p>
                    <p class="font-medium text-gray-900">{{ $course->name }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Duration</p>
                    <p class="font-medium text-gray-900">{{ $course->duration }} weeks</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Fee</p>
                    <p class="font-medium text-gray-900">Rs. {{ $course->fee }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Difficulty</p>
                    <p class="font-medium text-gray-900">{{ $course->difficulty }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Active</p>
                    <p class="font-medium text-gray-900">
                        {{ $course->is_active ? 'Yes' : 'No' }}
                    </p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-sm text-gray-500">Description</p>
                    <p class="font-medium text-gray-900">{{ $course->description }}</p>
                </div>

            </div>

            <div class="flex flex-wrap gap-3 mt-6">

                <a href="/courses/{{ $course->id }}/edit"
                    class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                    Edit Course
                </a>

                <a href="/courses"
                    class="bg-gray-200 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-300">
                    Back to Courses
                </a>

            </div>

        </div>

    </div>

</x-layout>