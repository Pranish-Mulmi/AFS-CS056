<nav class="navbar">
    <div class="container navbar-content">
        <a href="{{ url('/') }}" class="navbar-brand">
            Training Institute
        </a>

        <div class="navbar-links">
            <a href="{{ url('/') }}">Home</a>

            @guest
                <a href="{{ route('register') }}">Register</a>
                <a href="{{ route('login') }}">Login</a>
            @endguest

            @auth
                <a href="{{ route('courses.index') }}"
                   class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">Courses</a>
                <a href="{{ route('students.index') }}"
                   class="{{ request()->routeIs('students.*') ? 'active' : '' }}">Students</a>

                {{-- Logout must be a POST form, never a plain link --}}
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit">Log Out</button>
                </form>
            @endauth
        </div>
    </div>
</nav>
