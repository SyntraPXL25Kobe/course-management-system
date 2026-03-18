<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="/">Course Manager</a>

        <div class="navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ Request::path() === '/' ? 'active' : '' }}" href="/">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::path() === 'addcourse' ? 'active' : '' }}" href="/addcourse">Nieuwe
                        cursus</a>
                </li>
            </ul>
        </div>
    </div>
</nav>