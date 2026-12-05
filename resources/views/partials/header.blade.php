<header class="site-header">
    <nav class="navbar navbar-expand-lg" aria-label="Navigasi utama">
        <div class="container">
            <a class="navbar-brand" href="{{ route('projects.index') }}" aria-label="Uniteda Arkato, beranda">
                <img src="{{ asset('image/arkato-logo.png') }}" width="200" height="50" alt="Uniteda Arkato">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main-navigation" aria-controls="main-navigation" aria-expanded="false" aria-label="Buka menu navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="main-navigation">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link" href="{{ route('projects.index') }}" @if(request()->routeIs('projects.index')) aria-current="page" @endif>Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('projects.index') }}#daftar-proyek">Portofolio</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('company.profile') }}" @if(request()->routeIs('company.profile')) aria-current="page" @endif>Profil</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('company.equipment') }}" @if(request()->routeIs('company.equipment')) aria-current="page" @endif>Armada</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('company.safety') }}" @if(request()->routeIs('company.safety')) aria-current="page" @endif>K3LL</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('company.journal') }}" @if(request()->routeIs('company.journal')) aria-current="page" @endif>Kabar</a></li>
                    <li class="nav-item"><a class="nav-cta" href="{{ route('company.contact') }}" @if(request()->routeIs('company.contact')) aria-current="page" @endif>Hubungi kami</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>
