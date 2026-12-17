<x-layout title="Login">

    <div class="w-full max-w-md mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6">

        <h1 class="text-2xl font-bold text-center mb-6">Login</h1>

        <form method="POST" action="{{ url('/login') }}" class="space-y-4">
            @csrf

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

            <button type="submit"
                class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 cursor-pointer">
                Login
            </button>

        </form>

        <p class="text-center text-sm text-gray-600 mt-6">
            Don't have an account?

            <a href="{{ url('/register') }}"
                class="text-blue-600 hover:underline">
                Create an account
            </a>
        </p>

    </div>

</x-layout>