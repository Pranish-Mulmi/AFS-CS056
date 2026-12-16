<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex w-full max-w-5xl flex-col gap-3 px-4 py-3 md:flex-row md:items-center md:justify-between md:px-6">

        <a href="{{ url('/') }}" class="text-xl font-bold tracking-tight">
            Training Institute
        </a>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ url('/') }}"
               class="rounded-md px-3 py-2 text-sm hover:bg-gray-700 {{ request()->routeIs('home') ? 'bg-gray-700 font-semibold' : 'text-gray-300' }}">Home</a>

            @guest
                <a href="{{ route('register') }}"
                   class="rounded-md px-3 py-2 text-sm hover:bg-gray-700 {{ request()->routeIs('register') ? 'bg-gray-700 font-semibold' : 'text-gray-300' }}">Register</a>
                <a href="{{ route('login') }}"
                   class="rounded-md px-3 py-2 text-sm hover:bg-gray-700 {{ request()->routeIs('login') ? 'bg-gray-700 font-semibold' : 'text-gray-300' }}">Login</a>
            @endguest

            @auth
                <a href="{{ route('courses.index') }}"
                   class="rounded-md px-3 py-2 text-sm hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-gray-700 font-semibold' : 'text-gray-300' }}">Courses</a>
                <a href="{{ route('students.index') }}"
                   class="rounded-md px-3 py-2 text-sm hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-gray-700 font-semibold' : 'text-gray-300' }}">Students</a>

                {{-- Logout must be a POST form, never a plain link --}}
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                            class="cursor-pointer rounded-md px-3 py-2 text-sm text-gray-300 hover:bg-gray-700">Log Out</button>
                </form>
            @endauth
        </div>
    </div>
</nav>