<x-layout title="Register">

    <div class="w-full max-w-md mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6">

        <h1 class="text-2xl font-bold text-center mb-6">Register</h1>

        <form method="POST" action="{{ url('/register') }}" class="space-y-4">
            @csrf

            <x-form-input
                label="Name"
                name="name"
            />

            <x-form-input
                label="Email"
                name="email"
                type="email"
            />

            <x-form-input
                label="Password"
                name="password"
                type="password"
            />

            <x-form-input
                label="Confirm Password"
                name="password_confirmation"
                type="password"
            />

            <button type="submit"
                class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 cursor-pointer">
                Register
            </button>

        </form>

        <p class="text-center text-sm text-gray-600 mt-6">
            Already have an account?

            <a href="{{ url('/login') }}"
                class="text-blue-600 hover:underline">
                Login
            </a>
        </p>

    </div>

</x-layout>