<nav class="bg-gray-900 text-white px-4 py-4 md:px-8 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">

    {{-- Website Name --}}
    <div class="text-xl font-bold">
        <a href="{{ url('/') }}" class="hover:text-gray-300">
            Training Institute
        </a>
    </div>

    {{-- Navigation Links --}}
    <div class="flex flex-wrap items-center gap-2">

        @guest

            <a
                href="{{ route('register') }}"
                class="px-3 py-2 rounded-md hover:bg-gray-700 {{ request()->routeIs('register') ? 'bg-gray-700' : '' }}"
            >
                Register
            </a>

            <a
                href="{{ route('login') }}"
                class="px-3 py-2 rounded-md hover:bg-gray-700 {{ request()->routeIs('login') ? 'bg-gray-700' : '' }}"
            >
                Login
            </a>

        @endguest

        @auth

            <a
                href="{{ route('courses.index') }}"
                class="px-3 py-2 rounded-md hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-gray-700' : '' }}"
            >
                Courses
            </a>

            <a
                href="{{ route('students.index') }}"
                class="px-3 py-2 rounded-md hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-gray-700' : '' }}"
            >
                Students
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button
                    type="submit"
                    class="px-3 py-2 rounded-md hover:bg-gray-700 cursor-pointer"
                >
                    Logout
                </button>
            </form>

        @endauth

    </div>
</nav>