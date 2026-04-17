<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap');

.nav-root {
    font-family: 'Sora', sans-serif;
    background: #0d0f12;
    border-bottom: 1px solid rgba(255,255,255,.07);
    position: sticky;
    top: 0;
    z-index: 100;
}

.nav-inner {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 24px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
}

/* ── LOGO ── */
.nav-logo {
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
    flex-shrink: 0;
}

.nav-logo-mark {
    width: 34px;
    height: 34px;
    background: #2563eb;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    color: #fff;
    flex-shrink: 0;
}

.nav-logo-text {
    font-size: 15px;
    font-weight: 700;
    color: #fff;
    letter-spacing: -.01em;
}

.nav-logo-text span {
    color: #2563eb;
}

/* ── NAV LINKS (desktop) ── */
.nav-links {
    display: flex;
    align-items: center;
    gap: 2px;
    flex: 1;
    padding-left: 28px;
}

.nav-link {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 13px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 500;
    color: rgba(255,255,255,.55);
    text-decoration: none;
    transition: background .15s, color .15s;
    white-space: nowrap;
}

.nav-link i {
    font-size: 11px;
    opacity: .7;
}

.nav-link:hover {
    background: rgba(255,255,255,.07);
    color: rgba(255,255,255,.9);
}

.nav-link.active {
    background: rgba(37,99,235,.18);
    color: #60a5fa;
    font-weight: 600;
}

.nav-link.active i {
    opacity: 1;
}

/* ── RIGHT SECTION ── */
.nav-right {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}

/* Role badge */
.nav-role-badge {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .07em;
    text-transform: uppercase;
    padding: 3px 8px;
    border-radius: 99px;
    background: rgba(37,99,235,.2);
    color: #60a5fa;
    border: 1px solid rgba(37,99,235,.3);
}

.nav-role-badge.admin {
    background: rgba(124,58,237,.2);
    color: #a78bfa;
    border-color: rgba(124,58,237,.3);
}

/* User button */
.nav-user-btn {
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 6px 10px 6px 6px;
    border-radius: 10px;
    background: rgba(255,255,255,.06);
    border: 1px solid rgba(255,255,255,.09);
    cursor: pointer;
    transition: background .15s, border-color .15s;
    position: relative;
}

.nav-user-btn:hover {
    background: rgba(255,255,255,.1);
    border-color: rgba(255,255,255,.15);
}

.nav-avatar {
    width: 30px;
    height: 30px;
    border-radius: 8px;
    background: #2563eb;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    font-weight: 700;
    color: #fff;
    flex-shrink: 0;
}

.nav-user-name {
    font-size: 13px;
    font-weight: 600;
    color: rgba(255,255,255,.85);
    max-width: 120px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.nav-chevron {
    font-size: 9px;
    color: rgba(255,255,255,.35);
    transition: transform .2s;
}

.nav-user-btn.open .nav-chevron {
    transform: rotate(180deg);
}

/* Dropdown */
.nav-dropdown {
    position: absolute;
    top: calc(100% + 8px);
    right: 0;
    width: 220px;
    background: #1e2228;
    border: 1px solid rgba(255,255,255,.1);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 16px 40px rgba(0,0,0,.4);
    display: none;
    z-index: 200;
    animation: drop-in .16s ease;
}

@keyframes drop-in {
    from { opacity: 0; transform: translateY(-6px); }
    to   { opacity: 1; transform: translateY(0); }
}

.nav-dropdown.open { display: block; }

.nav-dd-header {
    padding: 14px 16px;
    border-bottom: 1px solid rgba(255,255,255,.08);
}

.nav-dd-name {
    font-size: 13.5px;
    font-weight: 600;
    color: #fff;
    margin-bottom: 2px;
}

.nav-dd-email {
    font-size: 11.5px;
    color: rgba(255,255,255,.4);
    margin-bottom: 6px;
}

.nav-dd-role {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .07em;
    text-transform: uppercase;
    color: #60a5fa;
    background: rgba(37,99,235,.2);
    padding: 2px 8px;
    border-radius: 99px;
}

.nav-dd-role.admin { color: #a78bfa; background: rgba(124,58,237,.2); }

.nav-dd-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 16px;
    font-size: 13px;
    font-weight: 500;
    color: rgba(255,255,255,.6);
    text-decoration: none;
    transition: background .12s, color .12s;
    cursor: pointer;
    border: none;
    background: none;
    width: 100%;
    font-family: 'Sora', sans-serif;
}

.nav-dd-item i {
    font-size: 11px;
    width: 14px;
    text-align: center;
    opacity: .7;
}

.nav-dd-item:hover {
    background: rgba(255,255,255,.06);
    color: rgba(255,255,255,.9);
}

.nav-dd-item.logout {
    color: #f87171;
    border-top: 1px solid rgba(255,255,255,.06);
}

.nav-dd-item.logout:hover {
    background: rgba(239,68,68,.1);
    color: #fca5a5;
}

/* ── HAMBURGER ── */
.nav-hamburger {
    display: none;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 8px;
    background: rgba(255,255,255,.07);
    border: 1px solid rgba(255,255,255,.1);
    cursor: pointer;
    color: rgba(255,255,255,.7);
    font-size: 14px;
    transition: background .14s;
    flex-shrink: 0;
}

.nav-hamburger:hover { background: rgba(255,255,255,.12); }

/* ── MOBILE DRAWER ── */
.nav-mobile {
    display: none;
    background: #13161b;
    border-top: 1px solid rgba(255,255,255,.07);
    padding: 12px 16px 16px;
}

.nav-mobile.open { display: block; }

.nav-mobile-links {
    display: flex;
    flex-direction: column;
    gap: 2px;
    margin-bottom: 12px;
}

.nav-mobile-link {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 14px;
    border-radius: 9px;
    font-size: 13.5px;
    font-weight: 500;
    color: rgba(255,255,255,.55);
    text-decoration: none;
    transition: background .14s, color .14s;
}

.nav-mobile-link i {
    font-size: 12px;
    width: 16px;
    text-align: center;
    opacity: .7;
}

.nav-mobile-link:hover {
    background: rgba(255,255,255,.07);
    color: rgba(255,255,255,.9);
}

.nav-mobile-link.active {
    background: rgba(37,99,235,.18);
    color: #60a5fa;
    font-weight: 600;
}

.nav-mobile-divider {
    height: 1px;
    background: rgba(255,255,255,.07);
    margin: 10px 0;
}

.nav-mobile-user {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 14px;
    background: rgba(255,255,255,.04);
    border-radius: 10px;
    margin-bottom: 8px;
}

.nav-mobile-avatar {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: #2563eb;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    font-weight: 700;
    color: #fff;
    flex-shrink: 0;
}

.nav-mobile-uname {
    font-size: 14px;
    font-weight: 600;
    color: #fff;
    margin-bottom: 2px;
}

.nav-mobile-uemail {
    font-size: 11.5px;
    color: rgba(255,255,255,.4);
}

/* ── RESPONSIVE ── */
@media (max-width: 768px) {
    .nav-links        { display: none; }
    .nav-role-badge   { display: none; }
    .nav-user-name    { display: none; }
    .nav-hamburger    { display: flex; }
}
</style>

<nav class="nav-root">
    <div class="nav-inner">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="nav-logo">
            <div class="nav-logo-mark">
                <i class="fas fa-qrcode"></i>
            </div>
            <span class="nav-logo-text">Cafe <span>QR</span></span>
        </a>

        {{-- Desktop Nav Links --}}
        @auth
        <div class="nav-links">
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}"
                   class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-squares-four"></i> Dashboard
                </a>
                <a href="{{ route('admin.menus.index') }}"
                   class="nav-link {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}">
                    <i class="fas fa-utensils"></i> Menu
                </a>
                <a href="{{ route('admin.tables.index') }}"
                   class="nav-link {{ request()->routeIs('admin.tables.*') ? 'active' : '' }}">
                    <i class="fas fa-chair"></i> Tables
                </a>
                <a href="{{ route('admin.orders.index') }}"
                   class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <i class="fas fa-receipt"></i> Orders
                </a>
                <a href="{{ route('admin.reports.daily') }}"
                   class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i> Reports
                </a>
            @elseif(Auth::user()->role === 'kasir')
                <a href="{{ route('kasir.dashboard') }}"
                   class="nav-link {{ request()->routeIs('kasir.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-squares-four"></i> Dashboard
                </a>
                <a href="{{ route('kasir.orders.index') }}"
                   class="nav-link {{ request()->routeIs('kasir.orders.*') ? 'active' : '' }}">
                    <i class="fas fa-receipt"></i> Orders
                </a>
                <a href="{{ route('kasir.reports.index') }}"
                   class="nav-link {{ request()->routeIs('kasir.reports.*') ? 'active' : '' }}">
                    <i class="fas fa-chart-bar"></i> Sales Reports
                </a>
            @endif
        </div>
        @endauth

        {{-- Right section --}}
        <div class="nav-right">

            @auth
                {{-- Role badge --}}
                <span class="nav-role-badge {{ Auth::user()->role === 'admin' ? 'admin' : '' }}">
                    {{ Auth::user()->role }}
                </span>

                {{-- User dropdown --}}
                <div style="position:relative" id="navUserWrap">
                    <button class="nav-user-btn" id="navUserBtn" onclick="toggleNavDropdown()">
                        <div class="nav-avatar">{{ substr(Auth::user()->name, 0, 1) }}</div>
                        <span class="nav-user-name">{{ Auth::user()->name }}</span>
                        <i class="fas fa-chevron-down nav-chevron"></i>
                    </button>

                    <div class="nav-dropdown" id="navDropdown">
                        <div class="nav-dd-header">
                            <div class="nav-dd-name">{{ Auth::user()->name }}</div>
                            <div class="nav-dd-email">{{ Auth::user()->email }}</div>
                            <span class="nav-dd-role {{ Auth::user()->role === 'admin' ? 'admin' : '' }}">
                                <i class="fas fa-circle" style="font-size:6px"></i>
                                {{ Auth::user()->role }}
                            </span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-dd-item logout">
                                <i class="fas fa-arrow-right-from-bracket"></i> Log Out
                            </button>
                        </form>
                    </div>
                </div>

            @else
                <a href="{{ route('login') }}" class="nav-link">
                    <i class="fas fa-right-to-bracket"></i> Log in
                </a>
                @if (Route::has('register'))
                <a href="{{ route('register') }}"
                   style="display:inline-flex;align-items:center;gap:6px;padding:7px 14px;border-radius:8px;background:#2563eb;color:#fff;font-size:13px;font-weight:600;text-decoration:none;transition:background .14s"
                   onmouseover="this.style.background='#1d4ed8'" onmouseout="this.style.background='#2563eb'">
                    <i class="fas fa-user-plus" style="font-size:11px"></i> Register
                </a>
                @endif
            @endauth

            {{-- Hamburger --}}
            <button class="nav-hamburger" id="navHamburger" onclick="toggleMobileNav()">
                <i class="fas fa-bars" id="navHamIcon"></i>
            </button>
        </div>

    </div>

    {{-- Mobile drawer --}}
    <div class="nav-mobile" id="navMobile">
        @auth
        <div class="nav-mobile-user">
            <div class="nav-mobile-avatar">{{ substr(Auth::user()->name, 0, 1) }}</div>
            <div>
                <div class="nav-mobile-uname">{{ Auth::user()->name }}</div>
                <div class="nav-mobile-uemail">{{ Auth::user()->email }}</div>
            </div>
        </div>

        <div class="nav-mobile-links">
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}"
                   class="nav-mobile-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-squares-four"></i> Dashboard
                </a>
                <a href="{{ route('admin.menus.index') }}"
                   class="nav-mobile-link {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}">
                    <i class="fas fa-utensils"></i> Menu
                </a>
                <a href="{{ route('admin.tables.index') }}"
                   class="nav-mobile-link {{ request()->routeIs('admin.tables.*') ? 'active' : '' }}">
                    <i class="fas fa-chair"></i> Tables
                </a>
                <a href="{{ route('admin.orders.index') }}"
                   class="nav-mobile-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <i class="fas fa-receipt"></i> Orders
                </a>
                <a href="{{ route('admin.reports.daily') }}"
                   class="nav-mobile-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i> Reports
                </a>
            @elseif(Auth::user()->role === 'kasir')
                <a href="{{ route('kasir.dashboard') }}"
                   class="nav-mobile-link {{ request()->routeIs('kasir.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-squares-four"></i> Dashboard
                </a>
                <a href="{{ route('kasir.orders.index') }}"
                   class="nav-mobile-link {{ request()->routeIs('kasir.orders.*') ? 'active' : '' }}">
                    <i class="fas fa-receipt"></i> Orders
                </a>
                <a href="{{ route('kasir.reports.index') }}"
                   class="nav-mobile-link {{ request()->routeIs('kasir.reports.*') ? 'active' : '' }}">
                    <i class="fas fa-chart-bar"></i> Sales Reports
                </a>
            @endif
        </div>

        <div class="nav-mobile-divider"></div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-mobile-link" style="width:100%;border:none;background:none;font-family:'Sora',sans-serif;color:#f87171;cursor:pointer">
                <i class="fas fa-arrow-right-from-bracket" style="opacity:1"></i> Log Out
            </button>
        </form>
        @endauth
    </div>
</nav>

<script>
(function () {
    const btn       = document.getElementById('navUserBtn');
    const dropdown  = document.getElementById('navDropdown');
    const hamburger = document.getElementById('navHamburger');
    const hamIcon   = document.getElementById('navHamIcon');
    const mobile    = document.getElementById('navMobile');

    window.toggleNavDropdown = function () {
        const isOpen = dropdown.classList.toggle('open');
        btn.classList.toggle('open', isOpen);
    };

    window.toggleMobileNav = function () {
        const isOpen = mobile.classList.toggle('open');
        hamIcon.className = isOpen ? 'fas fa-xmark' : 'fas fa-bars';
    };

    // Close dropdown when clicking outside
    document.addEventListener('click', function (e) {
        const wrap = document.getElementById('navUserWrap');
        if (wrap && !wrap.contains(e.target)) {
            dropdown.classList.remove('open');
            btn.classList.remove('open');
        }
    });
})();
</script>