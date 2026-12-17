<x-layout title="Edit Course">

    <div class="w-full max-w-2xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6">

        <h1 class="text-2xl font-bold mb-6">Edit Course</h1>

        <form action="/courses/{{ $course->id }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <x-form-input
                label="Course Name"
                name="name"
                :value="$course->name"
            />

            <x-form-textarea
                label="Description"
                name="description"
                :value="$course->description"
                rows="4"
            />

            <x-form-input
                label="Duration (weeks)"
                name="duration"
                type="number"
                :value="$course->duration"
            />

            <x-form-input
                label="Fee"
                name="fee"
                type="number"
                step="0.01"
                :value="$course->fee"
            />

            <x-form-select label="Difficulty" name="difficulty">

                <option value="Easy" @selected(old('difficulty', $course->difficulty) == 'Easy')>
                    Easy
                </option>

                <option value="Medium" @selected(old('difficulty', $course->difficulty) == 'Medium')>
                    Medium
                </option>

                <option value="Hard" @selected(old('difficulty', $course->difficulty) == 'Hard')>
                    Hard
                </option>

            </x-form-select>

            <div>
                <label class="flex items-center gap-2">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        {{ old('is_active', $course->is_active) ? 'checked' : '' }}
                    >
                    Active
                </label>

                @error('is_active')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap gap-3 pt-4">

                <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 cursor-pointer">
                    Update Course
                </button>

                <a href="/courses"
                    class="bg-gray-200 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-300">
                    Back to Courses
                </a>

            </div>

        </form>

    </div>

</x-layout>