@push('styles')
    @vite('resources/css/booking-main.css')
@endpush

<div class="booking-main-container">

    {{-- Left: main booking content --}}
    <div class="booking-heading">
        <div class="headdd">
            <span>Bookings</span>
            <p>Manage all your work details here.</p>
        </div>

        {{-- Stat cards --}}
        <div class="card-container">
            <div class="custom-card">
                <div class="bm-icon bm-icon--amber">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                    </svg>
                </div>
                <p>{{ $stats['pending'] ?? 0 }}</p>
                <span>Pending Requests</span>
            </div>
            <div class="custom-card">
                <div class="bm-icon bm-icon--indigo">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="10"/>
                    </svg>
                </div>
                <p>{{ $stats['accepted'] ?? 0 }}</p>
                <span>Accepted</span>
            </div>
            <div class="custom-card">
                <div class="bm-icon bm-icon--teal">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                </div>
                <p>{{ $stats['completed'] ?? 0 }}</p>
                <span>Completed</span>
            </div>
            <div class="custom-card">
                <div class="bm-icon bm-icon--gray">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>
                    </svg>
                </div>
                <p>{{ $stats['cancelled'] ?? 0 }}</p>
                <span>Cancelled</span>
            </div>
        </div>

        {{-- Banner --}}
        <div class="filler">
            <div class="filler-detail">
                <p class="head">Manage Bookings with Confidence</p>
                <p class="head2">Review, approve, and organize requests all in one place.</p>
            </div>
            <div class="filler-img">
                <img src="{{ asset('images/chicka.png') }}" alt="">
            </div>
        </div>

        {{-- Flash message --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin-bottom:12px;">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Table header --}}
        <div class="booking-table-head">
            <span>All Bookings</span>
        </div>

        {{-- Booking table --}}
        <div class="booking-table-wrap">
            <div class="booking-table-row booking-table-header">
                <span>CLIENT NAME</span>
                <span>SERVICE</span>
                <span>SCHEDULE</span>
                <span>LOCATION</span>
                <span>STATUS</span>
                <span>ACTION</span>
            </div>

            @forelse($bookings ?? [] as $booking)
                @php
                    $statusClass = match($booking->status) {
                        'pending'   => 'badge-pending',
                        'accepted'  => 'badge-accepted',
                        'completed' => 'badge-completed',
                        default     => 'badge-cancelled',
                    };
                @endphp
                <div class="booking-table-row">
                    <span class="cell-primary">{{ $booking->client?->name ?? '—' }}</span>
                    <span>{{ $booking->service?->title ?? '—' }}</span>
                    <span class="cell-datetime">
                        <span>{{ $booking->scheduled_at?->format('M j, Y') ?? '—' }}</span>
                        @if($booking->scheduled_at && $booking->scheduled_at->format('H:i') !== '00:00')
                            <span class="cell-time">{{ $booking->scheduled_at->format('g:i a') }}</span>
                        @endif
                    </span>
                    <span class="cell-muted">{{ $booking->location ?? '—' }}</span>
                    <span><span class="status-badge {{ $statusClass }}">{{ ucfirst($booking->status) }}</span></span>
                    <span class="cell-actions">
                        <button type="button" class="action-btn action-btn-details bm-details-btn"
                                data-booking="{{ json_encode([
                                    'id'           => $booking->id,
                                    'client'       => $booking->client?->name ?? '—',
                                    'client_email' => $booking->client?->email ?? '—',
                                    'service'      => $booking->service?->title ?? '—',
                                    'category'     => $booking->service?->category?->name ?? '—',
                                    'price'        => $booking->total_price ? '₱'.number_format($booking->total_price, 2) : '—',
                                    'status'       => ucfirst($booking->status),
                                    'date'         => $booking->scheduled_at?->format('F j, Y') ?? '—',
                                    'time'         => ($booking->scheduled_at && $booking->scheduled_at->format('H:i') !== '00:00') ? $booking->scheduled_at->format('g:i a') : '—',
                                    'location'     => $booking->location ?? '—',
                                    'notes'        => $booking->notes ?? '',
                                    'created'      => $booking->created_at?->format('M j, Y \a\t g:i a') ?? '—',
                                ]) }}">
                            View Details
                        </button>
                        @if($booking->status === 'pending')
                            <form method="POST" action="{{ route('worker.bookings.accept', $booking) }}" style="display:inline">
                                @csrf
                                <button class="action-btn action-btn-accept" type="submit">Accept</button>
                            </form>
                            <form method="POST" action="{{ route('worker.bookings.reject', $booking) }}" style="display:inline">
                                @csrf
                                <button class="action-btn action-btn-reject" type="submit">Reject</button>
                            </form>
                        @elseif($booking->status === 'accepted')
                            <form method="POST" action="{{ route('worker.bookings.complete', $booking) }}" style="display:inline">
                                @csrf
                                <button class="action-btn action-btn-complete" type="submit">Complete</button>
                            </form>
                        @else
                            <span class="cell-muted" style="font-size:12px;">{{ ucfirst($booking->status) }}</span>
                        @endif
                    </span>
                </div>
            @empty
                <div class="booking-table-empty">
                    No bookings found.
                </div>
            @endforelse
        </div>
    </div>

    {{-- Booking Details Modal --}}
    <div class="modal fade" id="bmDetailsModal" tabindex="-1">
        <div class="modal-dialog" style="max-width:500px;">
            <div class="modal-content bm-detail-modal">

                <div class="bm-dm-header">
                    <div>
                        <h5 class="bm-dm-title">Booking Details</h5>
                        <p class="bm-dm-sub" id="bm-dm-id"></p>
                    </div>
                    <button type="button" class="bm-dm-close" data-bs-dismiss="modal">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>

                <div class="bm-dm-status-bar">
                    <span class="bm-dm-status-chip" id="bm-dm-status"></span>
                </div>

                <div class="bm-dm-body">

                    <div class="bm-dm-section">
                        <p class="bm-dm-section-label">Client Information</p>
                        <div class="bm-dm-row">
                            <span class="bm-dm-key">Name</span>
                            <span class="bm-dm-val" id="bm-dm-client"></span>
                        </div>
                        <div class="bm-dm-row">
                            <span class="bm-dm-key">Email</span>
                            <span class="bm-dm-val" id="bm-dm-email"></span>
                        </div>
                    </div>

                    <div class="bm-dm-section">
                        <p class="bm-dm-section-label">Service Booked</p>
                        <div class="bm-dm-row">
                            <span class="bm-dm-key">Service</span>
                            <span class="bm-dm-val" id="bm-dm-service"></span>
                        </div>
                        <div class="bm-dm-row">
                            <span class="bm-dm-key">Category</span>
                            <span class="bm-dm-val" id="bm-dm-category"></span>
                        </div>
                        <div class="bm-dm-row">
                            <span class="bm-dm-key">Price</span>
                            <span class="bm-dm-val bm-dm-price" id="bm-dm-price"></span>
                        </div>
                    </div>

                    <div class="bm-dm-section">
                        <p class="bm-dm-section-label">Schedule & Location</p>
                        <div class="bm-dm-row">
                            <span class="bm-dm-key">Date</span>
                            <span class="bm-dm-val" id="bm-dm-date"></span>
                        </div>
                        <div class="bm-dm-row" id="bm-dm-time-row">
                            <span class="bm-dm-key">Time</span>
                            <span class="bm-dm-val" id="bm-dm-time"></span>
                        </div>
                        <div class="bm-dm-row">
                            <span class="bm-dm-key">Location</span>
                            <span class="bm-dm-val" id="bm-dm-location"></span>
                        </div>
                    </div>

                    <div class="bm-dm-section" id="bm-dm-notes-section">
                        <p class="bm-dm-section-label">Notes from Client</p>
                        <p class="bm-dm-notes" id="bm-dm-notes"></p>
                    </div>

                    <div class="bm-dm-section bm-dm-section-meta">
                        <div class="bm-dm-row">
                            <span class="bm-dm-key">Booking Created</span>
                            <span class="bm-dm-val bm-dm-muted" id="bm-dm-created"></span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- Right sidebar --}}
    <div class="right-side">
        <div class="right-head">
            <span>Booking Status Summary</span>
        </div>

        <div class="booking-container" style="margin-top:12px;">
            <div class="booking-head">
                <p>Recent Requests</p>
            </div>
            @forelse(($bookings ?? collect())->where('status', 'pending')->take(5) as $booking)
                <div class="mock-data">
                    <p>{{ $booking->service?->title ?? 'Service' }}<br>
                        <span style="opacity:0.5;font-size:12px;">{{ $booking->client?->name }}</span></p>
                    <p style="text-align:right;">
                        {{ $booking->scheduled_at?->format('M j') }}<br>
                        @if($booking->scheduled_at && $booking->scheduled_at->format('H:i') !== '00:00')
                            <span style="font-size:10px;opacity:0.6;">{{ $booking->scheduled_at->format('g:i a') }}</span>
                        @endif
                    </p>
                </div>
            @empty
                <div style="padding:10px;color:#afafaf;font-size:13px;">No pending requests.</div>
            @endforelse
        </div>

        <div class="booking-container">
            <div class="booking-head">
                <p>Accepted</p>
            </div>
            @forelse(($bookings ?? collect())->where('status', 'accepted')->take(5) as $booking)
                <div class="mock-data">
                    <p>{{ $booking->service?->title ?? 'Service' }}<br>
                        <span style="opacity:0.5;font-size:12px;">{{ $booking->client?->name }}</span></p>
                    <p>{{ $booking->scheduled_at?->format('M j') }}</p>
                </div>
            @empty
                <div style="padding:10px;color:#afafaf;font-size:13px;">No accepted bookings.</div>
            @endforelse
        </div>
    </div>

</div>

@push('styles')
<style>
/* ── View Details button ─────────────────────────────────────────────────── */
.action-btn-details {
    background: #EFF6FF;
    color: #1D4ED8;
    border: 1px solid #BFDBFE;
    font-size: 11.5px;
    padding: 5px 10px;
    border-radius: 7px;
    cursor: pointer;
    font-weight: 600;
    font-family: 'Poppins', sans-serif;
    transition: background .15s, color .15s;
    white-space: nowrap;
}
.action-btn-details:hover { background: #DBEAFE; color: #1E40AF; }

/* ── Booking Detail Modal ────────────────────────────────────────────────── */
.bm-detail-modal {
    border-radius: 16px;
    border: none;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0,0,0,0.15);
}
.bm-dm-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 20px 22px 14px;
    border-bottom: 1px solid #F3F4F6;
}
.bm-dm-title {
    font-size: 15px;
    font-weight: 700;
    color: #111827;
    margin: 0 0 2px;
}
.bm-dm-sub {
    font-size: 12px;
    color: #9CA3AF;
    margin: 0;
}
.bm-dm-close {
    background: none;
    border: none;
    cursor: pointer;
    padding: 4px;
    color: #6B7280;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background .15s;
}
.bm-dm-close:hover { background: #F3F4F6; color: #111827; }
.bm-dm-status-bar {
    padding: 10px 22px;
    background: #F9FAFB;
    border-bottom: 1px solid #F3F4F6;
}
.bm-dm-status-chip {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .3px;
}
.bm-dm-status-chip.s-pending   { background: #FEF3C7; color: #92400E; }
.bm-dm-status-chip.s-accepted  { background: #DBEAFE; color: #1E40AF; }
.bm-dm-status-chip.s-completed { background: #D1FAE5; color: #065F46; }
.bm-dm-status-chip.s-cancelled, .bm-dm-status-chip.s-rejected { background: #FEE2E2; color: #991B1B; }
.bm-dm-body { padding: 0; }
.bm-dm-section {
    padding: 14px 22px;
    border-bottom: 1px solid #F9FAFB;
}
.bm-dm-section-meta { border-bottom: none; padding-bottom: 20px; }
.bm-dm-section-label {
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .6px;
    color: #9CA3AF;
    margin: 0 0 10px;
}
.bm-dm-row {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 7px;
}
.bm-dm-row:last-child { margin-bottom: 0; }
.bm-dm-key {
    font-size: 12.5px;
    font-weight: 600;
    color: #6B7280;
    min-width: 110px;
    flex-shrink: 0;
}
.bm-dm-val {
    font-size: 12.5px;
    color: #111827;
    font-weight: 500;
    line-height: 1.4;
}
.bm-dm-price { color: #00ADB5; font-weight: 700; font-size: 13px; }
.bm-dm-muted { color: #9CA3AF; font-weight: 400; }
.bm-dm-notes {
    font-size: 13px;
    color: #374151;
    background: #F9FAFB;
    border-radius: 8px;
    padding: 10px 14px;
    margin: 0;
    line-height: 1.55;
    font-style: italic;
}
</style>
@endpush

@push('scripts')
<script>
document.querySelectorAll('.bm-details-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var b = JSON.parse(this.dataset.booking);

        document.getElementById('bm-dm-id').textContent      = 'Booking #' + b.id;
        document.getElementById('bm-dm-client').textContent  = b.client;
        document.getElementById('bm-dm-email').textContent   = b.client_email;
        document.getElementById('bm-dm-service').textContent = b.service;
        document.getElementById('bm-dm-category').textContent= b.category;
        document.getElementById('bm-dm-price').textContent   = b.price;
        document.getElementById('bm-dm-date').textContent    = b.date;
        document.getElementById('bm-dm-location').textContent= b.location;
        document.getElementById('bm-dm-created').textContent = b.created;

        var timeRow = document.getElementById('bm-dm-time-row');
        if (b.time && b.time !== '—') {
            document.getElementById('bm-dm-time').textContent = b.time;
            timeRow.style.display = '';
        } else {
            timeRow.style.display = 'none';
        }

        var notesSection = document.getElementById('bm-dm-notes-section');
        if (b.notes) {
            document.getElementById('bm-dm-notes').textContent = b.notes;
            notesSection.style.display = '';
        } else {
            notesSection.style.display = 'none';
        }

        var chip = document.getElementById('bm-dm-status');
        chip.textContent = b.status;
        chip.className = 'bm-dm-status-chip s-' + b.status.toLowerCase();

        new bootstrap.Modal(document.getElementById('bmDetailsModal')).show();
    });
});
</script>
@endpush
