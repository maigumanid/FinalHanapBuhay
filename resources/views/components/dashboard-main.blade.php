@push('styles')
    @vite('resources/css/dashboard-main.css')
@endpush

<div class="dashboard-main-container container-fluid">

    {{-- ── Page heading ────────────────────────────────────────────────────── --}}
    <div class="dashboard-heading">
        <div>
            <p class="dm-eyebrow">Worker Dashboard</p>
            <h1>Welcome back, {{ explode(' ', Auth::user()->name)[0] }}!</h1>
            <p class="dm-sub">Here's your service activity at a glance.</p>
        </div>
        <div class="dh-actions">
            <a href="{{ route('worker.bookings') }}" class="dh-cta-btn dh-cta-secondary">
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/>
                </svg>
                View Bookings
            </a>
            <a href="{{ route('worker.profile') }}" class="dh-cta-btn">
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14m7-7H5"/></svg>
                Add Service
            </a>
        </div>
    </div>

    {{-- ── Stat cards (5-card grid) ────────────────────────────────────────── --}}
    <div class="card-container">

        {{-- Completed Jobs --}}
        <div class="custom-card dc-card-teal">
            <div class="dc-icon dc-icon--teal">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
            </div>
            <p class="dc-label">Completed Jobs</p>
            <div class="dc-value-row">
                <span class="dc-value">{{ $stats['completed'] ?? 0 }}</span>
            </div>
            <p class="dc-sub">All time</p>
        </div>

        {{-- Accepted Jobs --}}
        <div class="custom-card2 dc-card-indigo">
            <div class="dc-icon dc-icon--indigo">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="10"/>
                </svg>
            </div>
            <p class="dc-label">Active Jobs</p>
            <div class="dc-value-row">
                <span class="dc-value">{{ $stats['accepted'] ?? 0 }}</span>
            </div>
            <p class="dc-sub">In progress now</p>
        </div>

        {{-- Pending Requests --}}
        <div class="custom-card2 dc-pending dc-card-amber">
            <div class="dc-icon dc-icon--amber">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12 6 12 12 16 14"/>
                </svg>
            </div>
            <p class="dc-label">Pending Requests</p>
            <div class="dc-value-row">
                <span class="dc-value">{{ $stats['pending'] ?? 0 }}</span>
                @if(($stats['pending'] ?? 0) > 0)
                    <span class="dc-alert-dot"></span>
                @endif
            </div>
            <p class="dc-sub">Awaiting action</p>
        </div>

        {{-- Average Rating --}}
        <div class="custom-card2 dc-card-green">
            <div class="dc-icon dc-icon--green">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"
                          fill="currentColor"/>
                </svg>
            </div>
            <p class="dc-label">Average Rating</p>
            <div class="dc-value-row">
                <span class="dc-value">{{ number_format($stats['rating'] ?? 0, 1) }}</span>
                <span class="dc-value-sub">/ 5</span>
            </div>
            <p class="dc-sub">Based on all reviews</p>
        </div>

    </div>

    {{-- ── Pending action banner (if any) ─────────────────────────────────── --}}
    @if(($stats['pending'] ?? 0) > 0)
    <div class="dm-pending-banner">
        <div class="dm-pending-left">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <span>You have <strong>{{ $stats['pending'] }} new booking request{{ $stats['pending'] !== 1 ? 's' : '' }}</strong> waiting for your response.</span>
        </div>
        <a href="{{ route('worker.bookings') }}" class="dm-pending-action">Review Now →</a>
    </div>
    @endif

    {{-- ── Lower section: Bookings + Clients ──────────────────────────────── --}}
    <div class="low-section">

        {{-- Recent Bookings --}}
        <div class="booking-container">
            <div class="booking-head">
                <p>Recent Bookings</p>
                <a href="{{ route('worker.bookings') }}" class="booking-head-link">View all</a>
            </div>
            @forelse($recentBookings ?? [] as $booking)
                @php
                    $dbBadge = match($booking->status) {
                        'pending'   => 'db-badge-pending',
                        'accepted'  => 'db-badge-accepted',
                        'completed' => 'db-badge-completed',
                        default     => 'db-badge-cancelled',
                    };
                @endphp
                <div class="mock-data">
                    <div style="min-width:0;">
                        <p style="margin:0;font-size:13px;font-weight:600;color:#111827;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                            {{ $booking->service?->title ?? 'Service' }}
                        </p>
                        <p style="margin:0;font-size:11px;color:#9CA3AF;">{{ $booking->client?->name ?? '—' }}</p>
                    </div>
                    <div style="display:flex;flex-direction:column;align-items:flex-end;gap:3px;flex-shrink:0;">
                        <span class="db-badge {{ $dbBadge }}">{{ ucfirst($booking->status) }}</span>
                        <span style="font-size:11px;color:#9CA3AF;">
                            @if($booking->total_price)
                                ₱{{ number_format($booking->total_price, 0) }} ·
                            @endif
                            {{ $booking->scheduled_at?->format('M j') ?? '—' }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <svg width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    <span>No bookings yet. Add a service to get started.</span>
                </div>
            @endforelse
        </div>

        {{-- Recent Clients --}}
        <div class="recent-container">
            <div class="booking-head">
                <p>Recent Clients</p>
                <a href="{{ route('worker.clients') }}" class="booking-head-link">View all</a>
            </div>
            @forelse($recentBookings ?? [] as $booking)
                <div class="mock-data">
                    <div class="dc-client-row-left">
                        <div class="dc-client-avatar">
                            @if($booking->client?->profile_photo)
                                <img src="{{ asset('storage/' . $booking->client->profile_photo) }}" alt="">
                            @else
                                {{ strtoupper(substr($booking->client?->name ?? 'C', 0, 1)) }}
                            @endif
                        </div>
                        <div style="min-width:0;">
                            <p style="margin:0;font-size:13px;font-weight:600;color:#111827;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                {{ $booking->client?->name ?? 'Client' }}
                            </p>
                            <p style="margin:0;font-size:11px;color:#9CA3AF;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                {{ $booking->service?->title ?? '—' }}
                            </p>
                        </div>
                    </div>
                    <div style="display:flex;flex-direction:column;align-items:flex-end;gap:3px;flex-shrink:0;">
                        <span class="db-badge {{ match($booking->status) {
                            'pending' => 'db-badge-pending',
                            'accepted' => 'db-badge-accepted',
                            'completed' => 'db-badge-completed',
                            default => 'db-badge-cancelled'
                        } }}">{{ ucfirst($booking->status) }}</span>
                        <span style="font-size:11px;color:#9CA3AF;flex-shrink:0;">{{ $booking->scheduled_at?->format('M j') ?? '—' }}</span>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <svg width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>No client activity yet.</span>
                </div>
            @endforelse
        </div>

    </div>

</div>
