<div class="sidebar" id="workerSidebar">

    {{-- Logo --}}
    <div class="logo">
        <a href="{{ route('home') }}">
            <img src="{{ asset('images/logogogo.png') }}" alt="HanapBuhay">
            <span><span class="logo-brand">Hanap</span>Buhay</span>
        </a>
    </div>

    <p class="sidebar-section-label">Main Menu</p>

    <a href="{{ route('worker.dashboard') }}"
       class="nav-link {{ request()->routeIs('worker.dashboard') ? 'active' : '' }}">
        <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <rect x="3" y="3" width="7" height="7" rx="1"/>
            <rect x="14" y="3" width="7" height="7" rx="1"/>
            <rect x="14" y="14" width="7" height="7" rx="1"/>
            <rect x="3" y="14" width="7" height="7" rx="1"/>
        </svg>
        Dashboard
    </a>

    <a href="{{ route('worker.bookings') }}"
       class="nav-link {{ request()->routeIs('worker.bookings') ? 'active' : '' }}">
        <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        Bookings
        @php
            $pendingCount = auth()->user()->bookingsAsWorker()->where('status','pending')->count();
        @endphp
        @if($pendingCount > 0)
            <span class="sb-badge">{{ $pendingCount }}</span>
        @endif
    </a>

    <a href="{{ route('worker.messages') }}"
       class="nav-link {{ request()->routeIs('worker.messages') ? 'active' : '' }}">
        <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
        </svg>
        Messages
    </a>

    <a href="{{ route('worker.clients') }}"
       class="nav-link {{ request()->routeIs('worker.clients') ? 'active' : '' }}">
        <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
        </svg>
        Clients
    </a>

    <a href="{{ route('worker.calendar') }}"
       class="nav-link {{ request()->routeIs('worker.calendar') ? 'active' : '' }}">
        <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        Calendar
    </a>

    <p class="sidebar-section-label" style="margin-top:8px;">Account</p>

    <a href="{{ route('worker.profile') }}"
       class="nav-link {{ request()->routeIs('worker.profile') ? 'active' : '' }}">
        <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
        </svg>
        Profile & Services
        @php
            $pendingServices = auth()->user()->services()->where('status','pending')->count();
        @endphp
        @if($pendingServices > 0)
            <span class="sb-badge sb-badge-amber">{{ $pendingServices }}</span>
        @endif
    </a>

    <div class="sidebar-spacer"></div>

    {{-- Worker identity area --}}
    <div class="sb-user-area">
        <div class="sb-user-avatar">
            @if(auth()->user()->profile_photo)
                <img src="{{ asset('storage/'.auth()->user()->profile_photo) }}" alt="">
            @else
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            @endif
        </div>
        <div class="sb-user-info">
            <span class="sb-user-name">{{ auth()->user()->name }}</span>
            <span class="sb-user-role">Service Provider</span>
        </div>
    </div>

    <div class="logout-wrap">
        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
            @csrf
            <button type="submit" class="logout">
                <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                Sign Out
            </button>
        </form>
    </div>

</div>
