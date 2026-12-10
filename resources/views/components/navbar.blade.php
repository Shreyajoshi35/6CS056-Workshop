<nav class="navbar">
    <div class="navbar-brand">
        <a href="{{ url('/') }}">Training Institute</a>
    </div>

    <div class="navbar-links">
        @guest
            <a href="{{ route('register') }}" class="nav-button">Register</a>
            <a href="{{ route('login') }}" class="nav-button">Login</a>
        @endguest

        @auth
            <a href="{{ route('courses.index') }}" class="nav-button">Courses</a>
            <a href="{{ route('students.index') }}" class="nav-button">Students</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-button">Logout</button>
            </form>
        @endauth
    </div>
</nav>