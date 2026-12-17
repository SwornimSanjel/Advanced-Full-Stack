<x-layout title="Edit Student">

    <div class="w-full max-w-2xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6">

        <h1 class="text-2xl font-bold mb-6">Edit Student</h1>

        <form action="/students/{{ $student->id }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <x-form-input
                label="Name"
                name="name"
                :value="$student->name"
            />

            <x-form-input
                label="Email"
                name="email"
                :value="$student->email"
            />

            <x-form-input
                label="Phone"
                name="phone"
                :value="$student->phone"
            />

            <x-form-textarea
                label="Address"
                name="address"
                :value="$student->address"
                rows="3"
            />

            <x-form-input
                label="Date of Birth"
                name="date_of_birth"
                type="date"
                :value="$student->date_of_birth->format('Y-m-d')"
            />

            <div class="flex flex-wrap gap-3 pt-4">

                <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 cursor-pointer">
                    Edit
                </button>

                <a href="/students"
                    class="bg-gray-200 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-300">
                    Back to Students
                </a>

            </div>

        </form>

    </div>

</x-layout>