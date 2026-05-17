<aside class="adm-sidebar" id="admSidebar">

    {{-- Logo --}}
    <div class="adm-logo">
        <a href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('images/logogogo.png') }}" alt="HanapBuhay">
            <span><span class="adm-logo-brand">Hanap</span>Buhay</span>
        </a>
    </div>

    <p class="adm-nav-label">Main Menu</p>

    <nav class="adm-nav">

        <a href="{{ route('admin.dashboard') }}"
           class="adm-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <svg class="adm-nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <rect x="3" y="3" width="7" height="7" rx="1"/>
                <rect x="14" y="3" width="7" height="7" rx="1"/>
                <rect x="14" y="14" width="7" height="7" rx="1"/>
                <rect x="3" y="14" width="7" height="7" rx="1"/>
            </svg>
            Dashboard
        </a>

        <a href="{{ route('admin.approval') }}"
           class="adm-nav-link {{ request()->routeIs('admin.approval') ? 'active' : '' }}">
            <svg class="adm-nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
            Worker Approvals
            @php $pendingWorkers = \App\Models\WorkerApproval::where('status','pending')->count(); @endphp
            @if($pendingWorkers > 0)
                <span class="adm-badge">{{ $pendingWorkers }}</span>
            @endif
        </a>

        <a href="{{ route('admin.listings') }}"
           class="adm-nav-link {{ request()->routeIs('admin.listings') ? 'active' : '' }}">
            <svg class="adm-nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            Service Listings
            @php $pendingListings = \App\Models\Service::where('status','pending')->count(); @endphp
            @if($pendingListings > 0)
                <span class="adm-badge adm-badge-amber">{{ $pendingListings }}</span>
            @endif
        </a>

        <a href="{{ route('admin.users') }}"
           class="adm-nav-link {{ request()->routeIs('admin.users') ? 'active' : '' }}">
            <svg class="adm-nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            User Management
        </a>

        <a href="{{ route('admin.reports') }}"
           class="adm-nav-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}">
            <svg class="adm-nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            Reports
            @php $pendingReports = \App\Models\Report::where('status','pending')->count(); @endphp
            @if($pendingReports > 0)
                <span class="adm-badge adm-badge-red">{{ $pendingReports }}</span>
            @endif
        </a>

        <a href="{{ route('admin.profile') }}"
           class="adm-nav-link {{ request()->routeIs('admin.profile') ? 'active' : '' }}">
            <svg class="adm-nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            My Profile
        </a>

    </nav>

    <div class="adm-sidebar-spacer"></div>

    {{-- User footer --}}
    <div class="adm-footer">
        <a href="{{ route('admin.profile') }}" class="adm-footer-user" style="text-decoration:none;">
            <div class="adm-footer-avatar">
                @if(auth()->user()->profile_photo)
                    <img src="{{ asset('storage/'.auth()->user()->profile_photo) }}" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                @else
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                @endif
            </div>
            <div class="adm-footer-info">
                <span class="adm-footer-name">{{ auth()->user()->name }}</span>
                <span class="adm-footer-role">Administrator</span>
            </div>
        </a>
        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
            @csrf
            <button type="submit" class="adm-logout-btn" title="Sign Out">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                Sign Out
            </button>
        </form>
    </div>

</aside>
