<nav class="navbar">
    <div class="nav-brand">HONDA</div>
    <div class="nav-links">
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('motor.create') }}">Tambah Motor</a>
        <a href="{{ route('about') }}">Katalog</a>
        
        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="btn-logout-nav">Logout</button>
        </form>
    </div>
</nav>