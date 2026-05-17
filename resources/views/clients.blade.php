@extends('layouts.worker')

@section('title', 'Clients — Hanap Buhay')

@section('content')

@push('styles')
    @vite('resources/css/clients-main.css')
@endpush

<div class="cm-page">

    {{-- Page header --}}
    <div class="cm-header">
        <div>
            <h1 class="cm-title">My Clients</h1>
            <p class="cm-subtitle">People who've booked your services</p>
        </div>
        @if($clients->count() > 0)
            <span class="cm-count-badge">{{ $clients->count() }} {{ $clients->count() === 1 ? 'client' : 'clients' }}</span>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show cm-alert" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($clients->isEmpty())
        <div class="cm-empty">
            <svg width="52" height="52" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <p class="cm-empty-title">No clients yet</p>
            <p class="cm-empty-sub">Clients will appear here once they book your services.</p>
        </div>
    @else
        <div class="cm-grid">
            @foreach($clients as $client)
            <div class="cm-card">
                {{-- Clickable top section opens detail modal --}}
                <div class="cm-card-top-link" data-bs-toggle="modal" data-bs-target="#det-{{ $client->id }}">
                    <div class="cm-card-top">
                        <div class="cm-avatar-wrap">
                            @if($client->profile_photo)
                                <img class="cm-avatar-img" src="{{ asset('storage/' . $client->profile_photo) }}" alt="">
                            @else
                                <div class="cm-avatar-initial">{{ strtoupper(substr($client->name, 0, 1)) }}</div>
                            @endif
                        </div>
                        <div class="cm-card-info">
                            <p class="cm-client-name">{{ $client->name }}</p>
                            <p class="cm-client-meta">
                                {{ $client->booking_count }} {{ $client->booking_count === 1 ? 'booking' : 'bookings' }}
                                @if($client->last_booking)
                                    &middot; Last {{ \Carbon\Carbon::parse($client->last_booking)->format('M j') }}
                                @endif
                            </p>
                        </div>
                    </div>
                    <p class="cm-card-hint">
                        <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        View booking history
                    </p>
                </div>
                <div class="cm-card-actions">
                    <a href="{{ route('worker.messages', ['user' => $client->id]) }}" class="cm-btn cm-btn-primary">
                        <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        Message
                    </a>
                    <button class="cm-btn cm-btn-ghost" data-bs-toggle="modal" data-bs-target="#rpt-{{ $client->id }}">
                        <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        Report
                    </button>
                </div>
            </div>

            {{-- Client Detail Modal --}}
            <div class="modal fade" id="det-{{ $client->id }}" tabindex="-1">
                <div class="modal-dialog cm-det-dialog">
                    <div class="modal-content cm-det-content">
                        <div class="cm-det-header">
                            @if($client->profile_photo)
                                <img class="cm-det-avatar-lg" src="{{ asset('storage/' . $client->profile_photo) }}" alt="">
                            @else
                                <div class="cm-det-initial-lg">{{ strtoupper(substr($client->name, 0, 1)) }}</div>
                            @endif
                            <div class="cm-det-info">
                                <p class="cm-det-name">{{ $client->name }}</p>
                                <div class="cm-det-stats-row">
                                    <span class="cm-det-stat-chip">
                                        <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                        {{ $client->booking_count }} {{ $client->booking_count === 1 ? 'booking' : 'bookings' }}
                                    </span>
                                    @if($client->last_booking)
                                    <span class="cm-det-stat-chip">
                                        <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                        Last: {{ \Carbon\Carbon::parse($client->last_booking)->format('M j, Y') }}
                                    </span>
                                    @endif
                                </div>
                            </div>
                            <button type="button" class="cm-det-close" data-bs-dismiss="modal">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                            </button>
                        </div>

                        <div class="cm-det-body">
                            <p class="cm-det-section-label">Booking History</p>
                            @forelse($client->recent_bookings as $booking)
                            <div class="cm-booking-row">
                                <span class="cm-booking-service">{{ $booking->service?->title ?? 'Unnamed Service' }}</span>
                                @php
                                    $bStatus = strtolower($booking->status ?? 'pending');
                                @endphp
                                <span class="cm-booking-badge cm-booking-badge-{{ $bStatus }}">
                                    {{ ucfirst($bStatus) }}
                                </span>
                                <span class="cm-booking-date">{{ \Carbon\Carbon::parse($booking->scheduled_at)->format('M j') }}</span>
                            </div>
                            @empty
                            <p class="cm-det-empty">No booking details found.</p>
                            @endforelse
                        </div>

                        <div class="cm-det-footer">
                            <a href="{{ route('worker.messages', ['user' => $client->id]) }}" class="cm-det-btn cm-det-btn-primary">
                                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                Message
                            </a>
                            <button class="cm-det-btn cm-det-btn-ghost"
                                onclick="switchModal('det-{{ $client->id }}', 'rpt-{{ $client->id }}')">
                                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                Report
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Report Modal --}}
            <div class="modal fade" id="rpt-{{ $client->id }}" tabindex="-1">
                <div class="modal-dialog cm-rpt-dialog">
                    <div class="modal-content cm-rpt-content">
                        <div class="cm-rpt-header">
                            <div>
                                <h5 class="cm-rpt-title">Report Client</h5>
                                <p class="cm-rpt-sub">Reporting: <strong>{{ $client->name }}</strong></p>
                            </div>
                            <button type="button" class="cm-rpt-close" data-bs-dismiss="modal">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                            </button>
                        </div>
                        <form method="POST" action="{{ route('worker.reports.store') }}">
                            @csrf
                            <input type="hidden" name="reported_id" value="{{ $client->id }}">
                            <div class="cm-rpt-body">
                                <div class="cm-rpt-field">
                                    <label class="cm-rpt-label">Reason</label>
                                    <select name="reason" class="cm-rpt-select" required>
                                        <option value="">Select a reason</option>
                                        <option value="Abusive behavior">Abusive behavior</option>
                                        <option value="Harassment">Harassment</option>
                                        <option value="Fraud">Fraud</option>
                                        <option value="Non-payment">Non-payment</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                <div class="cm-rpt-field">
                                    <label class="cm-rpt-label">Details <span class="cm-rpt-opt">(optional)</span></label>
                                    <textarea name="description" class="cm-rpt-textarea" rows="3"
                                              placeholder="Describe what happened..."></textarea>
                                </div>
                            </div>
                            <div class="cm-rpt-footer">
                                <button type="button" class="cm-rpt-btn-cancel" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="cm-rpt-btn-danger">Submit Report</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif

</div>

@push('scripts')
<script>
function switchModal(fromId, toId) {
    var fromEl = document.getElementById(fromId);
    var fromModal = bootstrap.Modal.getInstance(fromEl);
    fromEl.addEventListener('hidden.bs.modal', function handler() {
        fromEl.removeEventListener('hidden.bs.modal', handler);
        new bootstrap.Modal(document.getElementById(toId)).show();
    }, { once: true });
    fromModal.hide();
}
</script>
@endpush

@endsection
