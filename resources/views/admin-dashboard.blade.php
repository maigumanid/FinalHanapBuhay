@extends('layouts.admin')

@section('title', 'Admin Dashboard — Hanap Buhay')

@push('styles')
    @vite('resources/css/admin-dashboard.css')
@endpush

@section('content')
<div class="ad-page">

    {{-- ── Welcome banner ─────────────────────────────────────────────────── --}}
    <div class="ad-banner">
        <div class="ad-banner-text">
            <p class="ad-banner-eyebrow">Admin Panel — HanapBuhay</p>
            <h1 class="ad-banner-title">Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 17 ? 'afternoon' : 'evening') }}, {{ explode(' ', auth()->user()->name)[0] }}!</h1>
            <p class="ad-banner-sub">Here's a live overview of the HanapBuhay platform · {{ now()->format('F j, Y') }}</p>
        </div>
        <div class="ad-banner-art">
            <img src="{{ asset('images/girllalouu.png') }}" alt="">
        </div>
    </div>

    {{-- ── Pending action alerts ───────────────────────────────────────────── --}}
    @if($stats['pending_approvals'] > 0 || $stats['pending_listings'] > 0 || $stats['open_reports'] > 0)
    <div class="ad-alerts">
        @if($stats['pending_approvals'] > 0)
        <a href="{{ route('admin.approval') }}" class="ad-alert ad-alert-amber">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <div>
                <span class="ad-alert-val">{{ $stats['pending_approvals'] }}</span>
                <span class="ad-alert-lbl">worker approval{{ $stats['pending_approvals'] !== 1 ? 's' : '' }} pending</span>
            </div>
            <span class="ad-alert-action">Review →</span>
        </a>
        @endif
        @if($stats['pending_listings'] > 0)
        <a href="{{ route('admin.listings') }}" class="ad-alert ad-alert-blue">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <div>
                <span class="ad-alert-val">{{ $stats['pending_listings'] }}</span>
                <span class="ad-alert-lbl">listing{{ $stats['pending_listings'] !== 1 ? 's' : '' }} awaiting review</span>
            </div>
            <span class="ad-alert-action">Review →</span>
        </a>
        @endif
        @if($stats['open_reports'] > 0)
        <a href="{{ route('admin.reports') }}" class="ad-alert ad-alert-red">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <div>
                <span class="ad-alert-val">{{ $stats['open_reports'] }}</span>
                <span class="ad-alert-lbl">open report{{ $stats['open_reports'] !== 1 ? 's' : '' }}</span>
            </div>
            <span class="ad-alert-action">View →</span>
        </a>
        @endif
    </div>
    @endif

    {{-- ── Stats grid (6 cards) ────────────────────────────────────────────── --}}
    <div class="ad-stats-grid">

        <div class="ad-stat-card">
            <div class="ad-stat-icon ad-stat-icon--teal">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 00-3-3.87m-4-12a4 4 0 010 7.75"/>
                </svg>
            </div>
            <div class="ad-stat-body">
                <span class="ad-stat-val">{{ $stats['total'] }}</span>
                <span class="ad-stat-lbl">Total Users</span>
            </div>
        </div>

        <div class="ad-stat-card">
            <div class="ad-stat-icon ad-stat-icon--indigo">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <div class="ad-stat-body">
                <span class="ad-stat-val">{{ $stats['active_workers'] }}</span>
                <span class="ad-stat-lbl">Active Workers</span>
            </div>
            <a href="{{ route('admin.users', ['role' => 'worker']) }}" class="ad-stat-action">Manage</a>
        </div>

        <div class="ad-stat-card">
            <div class="ad-stat-icon ad-stat-icon--blue">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <div class="ad-stat-body">
                <span class="ad-stat-val">{{ $stats['clients'] }}</span>
                <span class="ad-stat-lbl">Clients</span>
            </div>
            <a href="{{ route('admin.users', ['role' => 'client']) }}" class="ad-stat-action">View</a>
        </div>

        <div class="ad-stat-card">
            <div class="ad-stat-icon ad-stat-icon--green">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
            </div>
            <div class="ad-stat-body">
                <span class="ad-stat-val">{{ $stats['completed_bookings'] }}</span>
                <span class="ad-stat-lbl">Completed Jobs</span>
            </div>
        </div>

        <div class="ad-stat-card {{ $stats['suspended_users'] > 0 ? 'ad-stat-card--warn' : '' }}">
            <div class="ad-stat-icon ad-stat-icon--red">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
            </div>
            <div class="ad-stat-body">
                <span class="ad-stat-val">{{ $stats['warned_users'] }}</span>
                <span class="ad-stat-lbl">Flagged / Warned</span>
            </div>
            <a href="{{ route('admin.users') }}" class="ad-stat-action">View</a>
        </div>

    </div>

    {{-- ── Lower: table + top workers ─────────────────────────────────────── --}}
    <div class="ad-lower">

        {{-- Most Popular Services --}}
        <div class="ad-table-panel">
            <div class="ad-panel-head">
                <h3 class="ad-panel-title">Most Popular Services</h3>
                <a href="{{ route('admin.listings') }}" class="ad-panel-link">All listings</a>
            </div>
            <div class="ad-table-wrap">
                <table class="ad-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Service</th>
                            <th>Category</th>
                            <th>Worker</th>
                            <th>Bookings</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($popularServices as $i => $service)
                            <tr>
                                <td class="ad-td-rank">{{ $i + 1 }}</td>
                                <td class="ad-td-title">{{ $service->title }}</td>
                                <td>
                                    <span class="ad-cat-pill">{{ $service->category?->name ?? '—' }}</span>
                                </td>
                                <td style="font-size:12.5px;color:#6B7280;">{{ $service->worker?->name ?? '—' }}</td>
                                <td class="ad-td-count">{{ $service->bookings_count }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="ad-table-empty">No services yet</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Top Workers --}}
        <div class="ad-workers-panel">
            <div class="ad-panel-head">
                <h3 class="ad-panel-title">Top Workers</h3>
                <a href="{{ route('admin.users', ['role' => 'worker']) }}" class="ad-panel-link">View all</a>
            </div>
            <div class="ad-workers-list">
                @forelse($topWorkers as $w)
                    <div class="ad-worker-row">
                        <div class="ad-worker-avatar">
                            @if($w->profile_photo)
                                <img src="{{ asset('storage/'.$w->profile_photo) }}" alt="">
                            @else
                                {{ strtoupper(substr($w->name, 0, 1)) }}
                            @endif
                        </div>
                        <div class="ad-worker-info">
                            <span class="ad-worker-name">{{ $w->name }}</span>
                            <span class="ad-worker-meta">
                                <svg width="10" height="10" viewBox="0 0 20 20" fill="#F59E0B"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                {{ number_format($w->workerProfile?->average_rating ?? 0, 1) }}
                                · {{ $w->workerProfile?->total_reviews ?? 0 }} reviews
                            </span>
                        </div>
                        <a href="{{ route('admin.users', ['role' => 'worker', 'search' => $w->name]) }}" class="ad-worker-btn">View</a>
                    </div>
                @empty
                    <div class="ad-workers-empty">No active workers yet.</div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection
