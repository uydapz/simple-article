<header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

        <a href="/dashboard/home" class="logo d-flex align-items-center me-auto">
            <h4 class="sitename m-2">Sandya Abyakta</h4>
        </a>

        <nav id="navmenu" class="navmenu">
            <ul>
                <li><a href="/" class="{{ $title == 'Beranda' ? 'active' : '' }}">Beranda</a></li>
                <li class="dropdown"><a href="#"><span>Profil</span> <i
                            class="bi bi-chevron-down toggle-dropdown"></i></a>
                    <ul>
                        <li><a href="/visi-misi">Visi Misi</a></li>
                        <li><a href="/daftar-kabinet">Daftar Kabinet</a></li>
                        <li><a href="/struktur-kabinet">Struktur Kabinet</a></li>
                    </ul>
                </li>
                </li>
                <li><a href="/article" class="{{ $title == 'lorem' ? 'active' : '' }}">Artikel</a></li>
                <li><a href="https://www.unigamalang.ac.id/" class="{{ $title == 'lorem' ? 'active' : '' }}">Informasi Beasiswa</a></li>
                <li><a href="/login" class="{{ $title == 'Login' ? 'active' : '' }}"><button style=" background-color:#960b0b; border: none;"
                            class="badge">Login</button></a></li>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

        <a class="btn-getstarted" href="/feedback" {{ auth()->check() ? 'style=display:none;' : '' }}>Ask Something!</a>
        @auth
            <a class="btn-getstarted" href="/dashboard/home">Kembali Ke Dashboard</a>
        @endauth

    </div>
</header>
