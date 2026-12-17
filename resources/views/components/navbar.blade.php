<nav class="bg-gray-900 text-white px-4 py-4 flex flex-col md:flex-row items-center justify-between gap-4">

    <a href="/" class="text-xl font-bold">
        Student Course App
    </a>

    <div class="flex flex-wrap items-center justify-center gap-3">
        @guest
            <a href="/register" class="px-3 py-2 rounded hover:bg-gray-700 {{ request()->is('register') ? 'bg-gray-700' : '' }}">
                Register
            </a>

            <a href="/login" class="px-3 py-2 rounded hover:bg-gray-700 {{ request()->is('login') ? 'bg-gray-700' : '' }}">
                Login
            </a>
        @endguest

        @auth
            <a href="/courses" class="px-3 py-2 rounded hover:bg-gray-700 {{ request()->is('courses*') ? 'bg-gray-700' : '' }}">
                Courses
            </a>

            <a href="/students" class="px-3 py-2 rounded hover:bg-gray-700 {{ request()->is('students*') ? 'bg-gray-700' : '' }}">
                Students
            </a>

            <form method="POST" action="/logout">
                @csrf
                <button type="submit" class="px-3 py-2 rounded hover:bg-gray-700 cursor-pointer">
                    Log Out
                </button>
            </form>
        @endauth
    </div>

</nav>