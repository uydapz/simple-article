<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="/" class="app-brand-link">
            <span class="app-brand-logo demo">
                <img src="{{ asset('assets/img/icon.png') }}" alt="Logo" width="35">
            </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2">BEM UNIGA</span>
        </a>
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link d-block">
            <i class="fa fa-angle-left fa-l align-middle" style="padding: 5px"></i>
        </a>
    </div>


    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <li class="menu-item {{ $title == 'Home' ? 'active' : '' }}">
            <a href="/dashboard/home" class="menu-link">
                <i class="menu-icon fa fa-door-open"></i>
                <div data-i18n="Analytics">Gerbang Utama</div>
            </a>
        </li>
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Menu</span>
        </li>
        <li class="menu-item {{ $title == 'Bilik Konten' ? 'active' : '' }}">
            <a href="/dashboard/konten" class="menu-link">
                <i class="menu-icon fa fa-newspaper"></i>
                <div data-i18n="Bilik Konten">Bilik Konten</div>
            </a>
        </li>
        <li class="menu-item {{ $title == 'Bilik Artikel' ? 'active' : '' }}">
            <a href="/dashboard/artikel" class="menu-link">
                <i class="menu-icon fa fa-thumbs-up"></i>
                <div data-i18n="Bilik Artikel">Bilik Artikel</div>
            </a>
        </li>
    </ul>
</aside>
