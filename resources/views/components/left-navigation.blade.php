<ul class="navbar-nav mr-auto float-start">
    <li class="nav-item">
        <a class="nav-link" href="{{ route('home') }}">Home</a>
    </li>
    @auth
        <li class="nav-item">
            <a class="nav-link" href="{{ route('konto') }}">Konto</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('recipients.index') }}">Recipienten</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('konto.create') }}">Upload</a>
        </li>
    @endauth
</ul>
