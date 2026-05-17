@push('styles')
    @vite('resources/css/client-booking.css')
    @vite('resources/css/client-home-modals.css')
@endpush

{{-- My Bookings header + filter --}}
<div class="mybookings-wrapper">
    <div class="mybookings-left">
        <h2 class="mybookings-title">My Bookings</h2>
        <p class="mybookings-subtitle">Manage and track all your service bookings</p>
    </div>
    <div class="mybookings-right">
        <div class="mybookings-filter-wrap" id="filterWrap">
            <button class="mybookings-filter" id="filterBtn">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3 6H21M6 12H18M10 18H14" stroke="white" stroke-width="2" stroke-linecap="round"/>
                </svg>
                Filter
                <svg class="filter-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6 9L12 15L18 9" stroke="white" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </button>
            <div class="filter-dropdown" id="filterDropdown">
                <a href="{{ route('client.bookings') }}" class="filter-option">All</a>
                <a href="{{ route('client.bookings', ['status' => 'completed']) }}" class="filter-option filter-option--completed">Completed</a>
                <a href="{{ route('client.bookings', ['status' => 'accepted']) }}" class="filter-option filter-option--accepted">Accepted</a>
                <a href="{{ route('client.bookings', ['status' => 'pending']) }}" class="filter-option filter-option--pending">Pending</a>
                <a href="{{ route('client.bookings', ['status' => 'cancelled']) }}" class="filter-option filter-option--cancelled">Cancelled</a>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin:16px 32px 0;border-radius:10px;">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Booking cards --}}
<div class="services-card-grid">

    @forelse($bookings ?? [] as $booking)
        @php
            $badgeClass = match($booking->status) {
                'completed' => 'services-card-badge-completed',
                'accepted'  => 'services-card-badge-accepted',
                'pending'   => 'services-card-badge-pending',
                default     => 'services-card-badge-cancelled',
            };
            $statusMsg = match($booking->status) {
                'completed' => 'This service has been completed successfully.',
                'accepted'  => 'Your booking has been accepted by the worker.',
                'pending'   => 'Waiting for worker confirmation.',
                'cancelled' => 'This booking was cancelled.',
                default     => ucfirst($booking->status),
            };
        @endphp
        <div class="services-card">
            <div class="services-card-header">
                <div class="services-card-profile">
                    <img class="services-card-avatar"
                         src="{{ $booking->worker?->profile_photo ? asset('storage/' . $booking->worker->profile_photo) : asset('images/profile.png') }}"
                         alt="">
                    <p class="services-card-name">{{ $booking->worker?->name ?? 'Worker' }}</p>
                </div>
                <span class="services-card-badge {{ $badgeClass }}">{{ ucfirst($booking->status) }}</span>
            </div>
            <div class="services-card-message-wrap">
                <p class="services-card-message-label">{{ $booking->service?->title ?? 'Service' }}</p>
                <p class="services-card-message">{{ $statusMsg }}</p>
            </div>
            <div class="services-card-meta">
                <span class="services-card-meta-item">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    {{ $booking->scheduled_at?->format('F j, Y') ?? '—' }}
                </span>
                <span class="services-card-meta-item">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/>
                    </svg>
                    {{ $booking->scheduled_at?->format('g:i a') ?? '—' }}
                </span>
                @if($booking->location)
                <span class="services-card-meta-item">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/><circle cx="12" cy="9" r="2.5"/>
                    </svg>
                    {{ $booking->location }}
                </span>
                @endif
            </div>
            <div class="services-card-actions">
                <button class="services-card-btn services-card-btn-outline"
                        data-bs-toggle="modal" data-bs-target="#bookingdet-{{ $booking->id }}">
                    View Details
                </button>
                @if(in_array($booking->status, ['pending', 'accepted']))
                    <form method="POST" action="{{ route('client.bookings.cancel', $booking) }}"
                          onsubmit="return confirm('Cancel this booking?')" style="display:contents;">
                        @csrf
                        <button type="submit" class="services-card-btn services-card-btn-danger">
                            Cancel
                        </button>
                    </form>
                @endif
                @if($booking->status === 'completed' && ! $booking->review)
                    <button class="services-card-btn services-card-btn-warning"
                            data-bs-toggle="modal" data-bs-target="#review-{{ $booking->id }}">
                        Leave a Review
                    </button>
                @elseif($booking->review)
                    <span class="reviewed-label">★ Reviewed ({{ $booking->review->rating }}/5)</span>
                @endif
                <button class="services-card-btn services-card-btn-muted"
                        data-bs-toggle="modal" data-bs-target="#report-{{ $booking->id }}">
                    Report
                </button>
            </div>
        </div>

        {{-- Booking Details Modal (per booking) --}}
        <div class="modal fade" id="bookingdet-{{ $booking->id }}" tabindex="-1">
            <div class="modal-dialog bd-dialog">
                <div class="modal-content bd-modal-content">
                    <div class="bd-header">
                        <div>
                            <h5 class="bd-title">Booking Details</h5>
                            <p class="bd-sub">{{ $booking->service?->title ?? 'Service' }}</p>
                        </div>
                        <button type="button" class="bd-close" data-bs-dismiss="modal" aria-label="Close">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        </button>
                    </div>
                    <div class="bd-worker-row">
                        <img class="bd-worker-avatar"
                             src="{{ $booking->worker?->profile_photo ? asset('storage/'.$booking->worker->profile_photo) : asset('images/profile.png') }}"
                             alt="">
                        <div>
                            <span class="bd-worker-name">{{ $booking->worker?->name ?? 'Worker' }}</span>
                            <span class="bd-worker-role">Service Provider</span>
                        </div>
                        <span class="bd-badge bd-badge-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span>
                    </div>
                    <div class="bd-body">
                        <div class="bd-row">
                            <span class="bd-label">Date</span>
                            <span class="bd-value">{{ $booking->scheduled_at?->format('F j, Y') ?? '—' }}</span>
                        </div>
                        <div class="bd-row">
                            <span class="bd-label">Time</span>
                            <span class="bd-value">{{ $booking->scheduled_at?->format('g:i a') ?? '—' }}</span>
                        </div>
                        <div class="bd-row">
                            <span class="bd-label">Location</span>
                            <span class="bd-value">{{ $booking->location ?? '—' }}</span>
                        </div>
                        @if($booking->notes)
                        <div class="bd-row">
                            <span class="bd-label">Notes</span>
                            <span class="bd-value">{{ $booking->notes }}</span>
                        </div>
                        @endif
                        <div class="bd-row bd-row-price">
                            <span class="bd-label">Total Price</span>
                            <span class="bd-value bd-price">₱{{ number_format($booking->total_price ?? 0, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- Review Modal --}}
        @if($booking->status === 'completed' && ! $booking->review)
        <div class="modal fade" id="review-{{ $booking->id }}" tabindex="-1">
            <div class="modal-dialog rv-dialog">
                <div class="modal-content rv-content">
                    <div class="rv-header">
                        <div>
                            <h5 class="rv-title">Leave a Review</h5>
                            <p class="rv-sub">{{ $booking->worker?->name ?? 'Worker' }} · {{ $booking->service?->title ?? 'Service' }}</p>
                        </div>
                        <button type="button" class="rv-close" data-bs-dismiss="modal" aria-label="Close">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        </button>
                    </div>
                    <form method="POST" action="{{ route('client.bookings.review', $booking) }}">
                        @csrf
                        <div class="rv-body">
                            <div class="rv-stars-wrap">
                                <span class="rv-stars-label">Your Rating</span>
                                <div class="rv-stars">
                                    @for($i = 5; $i >= 1; $i--)
                                        <input type="radio" name="rating"
                                               id="star-{{ $booking->id }}-{{ $i }}"
                                               value="{{ $i }}" class="rv-star-input" required>
                                        <label for="star-{{ $booking->id }}-{{ $i }}"
                                               class="rv-star-label"
                                               title="{{ $i }} star{{ $i !== 1 ? 's' : '' }}">★</label>
                                    @endfor
                                </div>
                            </div>
                            <div class="rv-field">
                                <label class="rv-label">Comment <span class="rv-opt">(optional)</span></label>
                                <textarea name="comment" class="rv-textarea" rows="3"
                                          placeholder="Share your experience..."></textarea>
                            </div>
                        </div>
                        <div class="rv-footer">
                            <button type="button" class="rv-btn-cancel" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="rv-btn-submit">Submit Review</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif

        {{-- Report Modal --}}
        <div class="modal fade" id="report-{{ $booking->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content" style="border-radius:14px;border:none;box-shadow:0 20px 48px rgba(0,0,0,0.13);">
                    <div class="modal-header" style="border-bottom:1px solid #F3F4F6;padding:18px 20px;">
                        <h5 class="modal-title" style="font-size:16px;font-weight:700;color:#111827;">Report Worker</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form method="POST" action="{{ route('client.reports.store') }}">
                        @csrf
                        <input type="hidden" name="reported_id" value="{{ $booking->worker_id }}">
                        <div class="modal-body" style="padding:18px 20px;">
                            <p style="font-size:13px;color:#9CA3AF;margin-bottom:16px;">
                                Reporting: <strong style="color:#374151;">{{ $booking->worker?->name ?? 'Worker' }}</strong>
                            </p>
                            <div class="mb-3">
                                <label class="form-label" style="font-size:13px;font-weight:600;color:#374151;">Reason</label>
                                <select name="reason" class="form-select" style="font-size:13px;border-radius:8px;border-color:#E5E7EB;" required>
                                    <option value="">Select a reason</option>
                                    <option value="No-show">No-show</option>
                                    <option value="Unprofessional behavior">Unprofessional behavior</option>
                                    <option value="Poor quality of work">Poor quality of work</option>
                                    <option value="Harassment">Harassment</option>
                                    <option value="Fraud">Fraud</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" style="font-size:13px;font-weight:600;color:#374151;">Details <span style="color:#9CA3AF;font-weight:400;">(optional)</span></label>
                                <textarea name="description" class="form-control" rows="3"
                                          style="font-size:13px;border-radius:8px;border-color:#E5E7EB;"
                                          placeholder="Describe what happened..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer" style="border-top:1px solid #F3F4F6;padding:14px 20px;gap:10px;justify-content:flex-end;">
                            <button type="button" class="modal-btn-cancel" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="modal-btn-danger">Submit Report</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    @empty
        <div style="padding:40px;text-align:center;color:#aaa;font-size:14px;width:100%;">
            <p>No bookings yet.</p>
            <a href="{{ route('client.services') }}" class="btn btn-primary mt-2">Browse Services</a>
        </div>
    @endforelse

</div>

{{-- Filter dropdown is handled by app.js (toggles filter-open on #filterWrap) --}}
