<nav class="cn-nav">
    {{-- Logo --}}
    <a href="{{ route('home') }}" class="cn-logo">
        <img src="{{ asset('images/newlogo.png') }}" alt="Hanap Buhay">
    </a>

    {{-- Desktop nav links --}}
    <div class="cn-links">
        <a href="{{ route('client.home') }}"
           class="cn-link {{ request()->routeIs('client.home') ? 'active' : '' }}">Home</a>
        <a href="{{ route('client.bookings') }}"
           class="cn-link {{ request()->routeIs('client.bookings') ? 'active' : '' }}">Bookings</a>
        <a href="{{ route('client.services') }}"
           class="cn-link {{ request()->routeIs('client.services') ? 'active' : '' }}">Services</a>
        <a href="{{ route('client.messages') }}"
           class="cn-link {{ request()->routeIs('client.messages') ? 'active' : '' }}">Messages</a>
    </div>

    {{-- Right area: user dropdown --}}
    <div class="cn-right">
        <div class="cn-user-menu" id="cnUserMenu">
            <button class="cn-user-btn" id="cnUserBtn" aria-expanded="false" aria-haspopup="true">
                @if(auth()->user()->profile_photo)
                    <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}" alt="" class="cn-user-avatar">
                @else
                    <span class="cn-user-initial">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                @endif
                <span class="cn-user-label">{{ auth()->user()->name }}</span>
                <svg class="cn-chevron" width="13" height="13" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                    <path d="M6 9l6 6 6-6"/>
                </svg>
            </button>
            <div class="cn-dropdown" id="cnDropdown" role="menu">
                <div class="cn-drop-header">
                    <span class="cn-drop-name">{{ auth()->user()->name }}</span>
                    <span class="cn-drop-email">{{ auth()->user()->email }}</span>
                </div>
                <div class="cn-drop-divider"></div>
                <a href="{{ route('client.profile') }}" class="cn-drop-item" role="menuitem">
                    <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/>
                    </svg>
                    My Profile
                </a>
                <a href="{{ route('client.bookings') }}" class="cn-drop-item" role="menuitem">
                    <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    My Bookings
                </a>
                <div class="cn-drop-divider"></div>
                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="cn-drop-item cn-drop-logout" role="menuitem">
                        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/>
                            <polyline points="16 17 21 12 16 7"/>
                            <line x1="21" y1="12" x2="9" y2="12"/>
                        </svg>
                        Sign Out
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Mobile hamburger --}}
    <button class="cn-hamburger" id="cnHamburger" aria-label="Open menu">
        <span></span><span></span><span></span>
    </button>
</nav>

{{-- Mobile drawer --}}
<div class="cn-drawer" id="cnDrawer" aria-hidden="true">
    <div class="cn-drawer-user">
        <span class="cn-drawer-initial">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
        <div>
            <div class="cn-drawer-name">{{ auth()->user()->name }}</div>
            <div class="cn-drawer-email">{{ auth()->user()->email }}</div>
        </div>
    </div>
    <div class="cn-drawer-sep"></div>
    <a href="{{ route('client.home') }}"
       class="cn-drawer-link {{ request()->routeIs('client.home') ? 'active' : '' }}">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
        </svg>
        Home
    </a>
    <a href="{{ route('client.bookings') }}"
       class="cn-drawer-link {{ request()->routeIs('client.bookings') ? 'active' : '' }}">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="4" width="18" height="18" rx="2"/>
            <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
        </svg>
        Bookings
    </a>
    <a href="{{ route('client.services') }}"
       class="cn-drawer-link {{ request()->routeIs('client.services') ? 'active' : '' }}">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
        Services
    </a>
    <a href="{{ route('client.messages') }}"
       class="cn-drawer-link {{ request()->routeIs('client.messages') ? 'active' : '' }}">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>
        </svg>
        Messages
    </a>
    <a href="{{ route('client.profile') }}"
       class="cn-drawer-link {{ request()->routeIs('client.profile') ? 'active' : '' }}">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/>
        </svg>
        My Profile
    </a>
    <div class="cn-drawer-sep"></div>
    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
        @csrf
        <button type="submit" class="cn-drawer-logout">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/>
                <polyline points="16 17 21 12 16 7"/>
                <line x1="21" y1="12" x2="9" y2="12"/>
            </svg>
            Sign Out
        </button>
    </form>
</div>
<div class="cn-overlay" id="cnOverlay"></div>

@push('scripts')
<script>
(function () {
    const hamburger = document.getElementById('cnHamburger');
    const drawer    = document.getElementById('cnDrawer');
    const overlay   = document.getElementById('cnOverlay');
    const userBtn   = document.getElementById('cnUserBtn');
    const dropdown  = document.getElementById('cnDropdown');

    function openDrawer()  { hamburger.classList.add('open'); drawer.classList.add('open'); overlay.classList.add('show'); drawer.setAttribute('aria-hidden','false'); }
    function closeDrawer() { hamburger.classList.remove('open'); drawer.classList.remove('open'); overlay.classList.remove('show'); drawer.setAttribute('aria-hidden','true'); }

    hamburger.addEventListener('click', () => drawer.classList.contains('open') ? closeDrawer() : openDrawer());
    overlay.addEventListener('click', closeDrawer);

    userBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        const open = dropdown.classList.toggle('show');
        userBtn.setAttribute('aria-expanded', open);
    });
    document.addEventListener('click', (e) => {
        if (!userBtn.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.classList.remove('show');
            userBtn.setAttribute('aria-expanded', 'false');
        }
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') { closeDrawer(); dropdown.classList.remove('show'); }
    });
})();
</script>
@endpush
