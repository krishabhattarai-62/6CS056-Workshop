<nav class="bg-gray-900 text-white px-4 py-4">

    <div class="flex flex-col items-center justify-between gap-4 md:flex-row">

        <!-- Application Brand -->
        <a href="{{ url('/') }}"
           class="text-xl font-bold tracking-wide hover:text-blue-300">
            Training Institute
        </a>

        <!-- Navigation Links -->
        <div class="flex flex-col items-center gap-3 sm:flex-row sm:gap-4">

            @auth

                <a href="{{ route('students.index') }}"
                   class="rounded-md px-3 py-2 hover:bg-gray-700 hover:text-white
                   {{ request()->routeIs('students.*') ? 'bg-blue-600 text-white' : 'text-gray-300' }}">
                    Students
                </a>

                <a href="{{ route('courses.index') }}"
                   class="rounded-md px-3 py-2 hover:bg-gray-700 hover:text-white
                   {{ request()->routeIs('courses.*') ? 'bg-blue-600 text-white' : 'text-gray-300' }}">
                    Courses
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                            class="rounded-md bg-red-600 px-3 py-2 text-white hover:bg-red-700">
                        Log Out
                    </button>
                </form>

            @endauth

            @guest

                <a href="{{ route('register') }}"
                   class="rounded-md px-3 py-2 text-gray-300 hover:bg-gray-700 hover:text-white">
                    Register
                </a>

                <a href="{{ route('login') }}"
                   class="rounded-md px-3 py-2 text-gray-300 hover:bg-gray-700 hover:text-white">
                    Login
                </a>

            @endguest

        </div>

    </div>

</nav>
