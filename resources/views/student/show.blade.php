<x-layout title="Student Details">

    <div class="w-full max-w-3xl mx-auto">

        <h1 class="text-2xl font-bold mb-6">Student Details</h1>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <p class="text-sm text-gray-500">ID</p>
                    <p class="font-medium text-gray-900">{{ $student->id }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Name</p>
                    <p class="font-medium text-gray-900">{{ $student->name }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Email</p>
                    <p class="font-medium text-gray-900 break-all">{{ $student->email }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Phone</p>
                    <p class="font-medium text-gray-900">{{ $student->phone }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Date of Birth</p>
                    <p class="font-medium text-gray-900">
                        {{ $student->date_of_birth->format('Y-m-d') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Age</p>
                    <p class="font-medium text-gray-900">{{ $student->age }}</p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-sm text-gray-500">Address</p>
                    <p class="font-medium text-gray-900">{{ $student->address }}</p>
                </div>

            </div>

            <div class="flex flex-wrap gap-3 mt-6">

                <a href="/students/{{ $student->id }}/edit"
                    class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                    Edit Student
                </a>

                <a href="/students"
                    class="bg-gray-200 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-300">
                    Back to Students
                </a>

            </div>

        </div>

    </div>

</x-layout>