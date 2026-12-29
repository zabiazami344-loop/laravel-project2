<nav class="navbar navbar-expand-lg bg-body-tertiary" aria-label="Main navigation">
    <div class="container-fluid">
        <ul class="navbar-nav flex-row gap-3">
            <li class="nav-item">
                <a @class(['nav-link', 'active' => request()->routeIs('home')]) href="{{ route('home') }}">Home</a>
            </li>
            <li class="nav-item">
                <a @class(['nav-link', 'active' => request()->routeIs('about')]) href="{{ route('about') }}">About</a>
            </li>
            <li class="nav-item">
                <a @class(['nav-link', 'active' => request()->routeIs('contact')]) href="{{ route('contact') }}">Contact</a>
            </li>
        </ul>
    </div>
</nav>
