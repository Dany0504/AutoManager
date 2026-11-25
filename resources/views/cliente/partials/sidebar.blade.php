<aside class="sidebar">

    <div class="sidebar-top">

        <div class="brand">
            <div class="brand-box">A</div>

            <div class="brand-text">
                <h2>AutoManager</h2>
                <p>Cliente</p>
            </div>
        </div>

        <nav class="menu">
            @include('cliente.partials.menu')
        </nav>

    </div>

    <div class="sidebar-bottom">
        <p>Sesión activa</p>

        <h4>{{ auth()->user()->name }}</h4>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">◦ Cerrar sesión</button>
        </form>
    </div>

</aside>