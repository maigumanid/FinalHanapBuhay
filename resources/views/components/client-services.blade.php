@push('styles')
    @vite('resources/css/client-services.css')
@endpush

@php
if (!function_exists('csCatEmoji')) {
    function csCatEmoji(string $icon): string {
        return match($icon) {
            'home'       => '🏠',
            'tools'      => '🔧',
            'bolt'       => '⚡',
            'wind'       => '❄️',
            'utensils'   => '🍽️',
            'person'     => '✂️',
            'truck'      => '🚚',
            'paint'      => '🎨',
            'leaf'       => '🌿',
            'motorcycle' => '🏍️',
            default      => '⚙️',
        };
    }
}
@endphp

{{-- ── Sticky Search + Filter Bar ───────────────────────────────────────── --}}
<div class="cs-topbar">
    <form method="GET" action="{{ route('client.services') }}" class="cs-search-form" id="cs-search-form">
        <input type="hidden" name="category" id="cs-active-cat" value="{{ request('category') }}">
        <div class="cs-search-bar">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#9CA3AF" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            <input type="text" name="search" id="cs-search-input"
                   placeholder="Search services, workers, categories…"
                   value="{{ request('search') }}" autocomplete="off">
            @if(request('search') || request('category'))
                <a href="{{ route('client.services') }}" class="cs-clear-btn" title="Clear">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </a>
            @endif
            <button type="submit" class="cs-search-btn">Search</button>
        </div>
    </form>

    {{-- Category filter chips --}}
    <div class="cs-cats-strip">
        <a href="{{ route('client.services', array_filter(['search' => request('search')])) }}"
           class="cs-cat-pill {{ !request('category') ? 'active' : '' }}">
            All Services
        </a>
        @foreach($categories as $cat)
            <a href="{{ route('client.services', array_filter(['category' => $cat->id, 'search' => request('search')])) }}"
               class="cs-cat-pill {{ request('category') == $cat->id ? 'active' : '' }}">
                {{ csCatEmoji($cat->icon ?? '') }} {{ $cat->name }}
            </a>
        @endforeach
    </div>
</div>

{{-- Flash messages --}}
@if(session('success'))
    <div class="cs-alert cs-alert-success">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
        </svg>
        {{ session('success') }}
    </div>
@endif

{{-- Results header --}}
<div class="cs-results-header">
    <span class="cs-results-count">
        @if($services->isNotEmpty())
            {{ $services->count() }} service{{ $services->count() !== 1 ? 's' : '' }}
            @if(request('category'))
                @php $activeCat = $categories->firstWhere('id', request('category')); @endphp
                in <strong>{{ $activeCat?->name ?? 'this category' }}</strong>
            @elseif(request('search'))
                matching <strong>"{{ request('search') }}"</strong>
            @else
                available in Tagum City
            @endif
        @else
            No services found
        @endif
    </span>
    @if(request('search') || request('category'))
        <a href="{{ route('client.services') }}" class="cs-reset-link">Clear filters</a>
    @endif
</div>

{{-- ── Service Cards Grid ─────────────────────────────────────────────────── --}}
<div class="cs-grid-wrap">
    <div class="cs-grid">

        @forelse($services as $service)
        @php
            $svcWorker   = $service->worker;
            $svcProfile  = $svcWorker->workerProfile;
            $svcEmoji    = csCatEmoji($service->category?->icon ?? '');
            $svcRating   = number_format($svcProfile?->average_rating ?? 0, 1);
            $svcReviews  = $svcProfile?->total_reviews ?? 0;
            $svcCity     = $svcProfile?->city ?? 'Tagum City';
            $svcBarangay = $svcProfile?->barangay ?? '';
            $svcVerified = $svcProfile?->id_verified ?? false;
            $gradIdx     = $service->id % 6;
        @endphp

        <div class="cs-card">
            {{-- Image area --}}
            <div class="cs-card-image">
                @if($service->image)
                    <img src="{{ asset('storage/'.$service->image) }}" alt="{{ $service->title }}" class="cs-service-img">
                @else
                    <div class="cs-service-placeholder cs-grad-{{ $gradIdx }}">
                        <span class="cs-placeholder-emoji">{{ $svcEmoji }}</span>
                    </div>
                @endif
                {{-- Badges --}}
                <div class="cs-image-badges">
                    <span class="cs-category-chip">{{ $service->category?->name ?? 'Service' }}</span>
                    @if($svcVerified)
                        <span class="cs-verified-chip">
                            <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            Verified
                        </span>
                    @endif
                </div>
            </div>

            {{-- Card body --}}
            <div class="cs-card-body">
                <div class="cs-card-main">
                    <h3 class="cs-service-title">{{ $service->title }}</h3>
                    @if($service->description)
                        <p class="cs-service-desc">{{ Str::limit($service->description, 90) }}</p>
                    @endif
                </div>

                {{-- Price --}}
                <div class="cs-price-block">
                    <div class="cs-price-row">
                        <span class="cs-price">₱{{ number_format($service->price, 0) }}</span>
                        <span class="cs-price-type">/ {{ $service->price_type }}</span>
                    </div>
                </div>

                {{-- Worker info — clickable → worker profile modal --}}
                <div class="cs-worker-block">
                    <button class="cs-worker-left cs-worker-profile-btn"
                            data-worker-id="{{ $svcWorker->id }}"
                            data-profile-url="{{ route('client.workers.profile', $svcWorker) }}"
                            title="View worker profile">
                        <div class="cs-worker-av">{{ strtoupper(substr($svcWorker->name, 0, 1)) }}</div>
                        <div class="cs-worker-text">
                            <div class="cs-worker-nameline">
                                <span class="cs-worker-name">{{ $svcWorker->name }}</span>
                                @if($svcVerified)
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="#00ADB5" stroke="none"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                @endif
                            </div>
                            <div class="cs-worker-meta">
                                @if($svcRating > 0)
                                    <span class="cs-rating-star">★ {{ $svcRating }}</span>
                                    @if($svcReviews > 0)
                                        <span class="cs-rating-count">({{ $svcReviews }})</span>
                                    @endif
                                    <span class="cs-meta-dot">·</span>
                                @endif
                                <span class="cs-location">
                                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/><circle cx="12" cy="9" r="2.5"/></svg>
                                    {{ $svcBarangay ? $svcBarangay.', '.$svcCity : $svcCity }}
                                </span>
                            </div>
                        </div>
                        <svg class="cs-worker-chevron" width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M9 18l6-6-6-6"/></svg>
                    </button>
                    <a href="{{ route('client.messages', ['user' => $svcWorker->id]) }}" class="cs-msg-btn" title="Message Worker">
                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>
                        </svg>
                    </a>
                </div>

                {{-- Book button --}}
                <button class="cs-book-btn"
                        data-service-id="{{ $service->id }}"
                        data-service-title="{{ $service->title }}"
                        data-service-price="{{ $service->price }}"
                        data-price-type="{{ $service->price_type }}"
                        data-worker-id="{{ $svcWorker->id }}"
                        data-worker-name="{{ $svcWorker->name }}"
                        data-worker-location="{{ $svcBarangay ? $svcBarangay.', '.$svcCity : $svcCity }}"
                        data-bs-toggle="modal" data-bs-target="#cs-book-modal">
                    Book Now
                </button>
            </div>
        </div>

        @empty
            <div class="cs-empty">
                <div class="cs-empty-icon">🔍</div>
                <h3 class="cs-empty-title">No services found</h3>
                <p class="cs-empty-sub">
                    @if(request('search'))
                        Try a different keyword, or
                    @elseif(request('category'))
                        No approved services in this category yet.
                    @else
                        No services are available at the moment.
                    @endif
                </p>
                <a href="{{ route('client.services') }}" class="cs-empty-cta">Browse All Services</a>
            </div>
        @endforelse

    </div>
</div>

{{-- ── Booking Modal (pre-filled, no service dropdown) ──────────────────── --}}
<div class="modal fade" id="cs-book-modal" tabindex="-1">
    <div class="modal-dialog sbm-dialog">
        <div class="modal-content sbm-content">
            <div class="sbm-header">
                <div class="sbm-header-left">
                    <p class="sbm-eyebrow">Booking Service</p>
                    <h5 class="sbm-service-title" id="cs-sbm-service-title">—</h5>
                    <span class="sbm-service-price" id="cs-sbm-service-price">—</span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('client.bookings.store') }}">
                @csrf
                <input type="hidden" name="worker_id" id="cs-sbm-worker-id">
                <input type="hidden" name="service_id" id="cs-sbm-service-id">
                <div class="sbm-body">
                    <div class="sbm-worker-display">
                        <div class="sbm-worker-av" id="cs-sbm-worker-av">W</div>
                        <div class="sbm-worker-text">
                            <span class="sbm-worker-name" id="cs-sbm-worker-name">—</span>
                            <span class="sbm-worker-loc" id="cs-sbm-worker-loc">—</span>
                        </div>
                        <span class="sbm-provider-tag">Service Provider</span>
                    </div>
                    <div class="sbm-field">
                        <label class="sbm-label">Your Location / Address <span class="sbm-req">*</span></label>
                        <input type="text" name="location" id="cs-sbm-location" class="sbm-input"
                               placeholder="e.g. Blk 1 Lot 2, Magugpo, Tagum City" required>
                    </div>
                    <div class="sbm-field">
                        <label class="sbm-label">Additional Notes <span class="sbm-opt">(optional)</span></label>
                        <textarea name="notes" id="cs-sbm-notes" class="sbm-textarea"
                                  placeholder="Special instructions, access details, scope of work…" rows="2"></textarea>
                    </div>
                    <div class="sbm-row-2">
                        <div class="sbm-field">
                            <label class="sbm-label">Preferred Date <span class="sbm-req">*</span></label>
                            <input type="date" name="scheduled_date" id="cs-sbm-date" class="sbm-input"
                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                        </div>
                        <div class="sbm-field">
                            <label class="sbm-label">Preferred Time <span class="sbm-req">*</span></label>
                            <input type="time" name="scheduled_time" id="cs-sbm-time" class="sbm-input" required>
                        </div>
                    </div>
                </div>
                <div class="sbm-footer">
                    <button type="button" class="sbm-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="sbm-submit">Confirm Booking</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ── Worker Profile Modal (shared with cs page) ──────────────────────────── --}}
<div class="modal fade" id="cs-worker-profile-modal" tabindex="-1">
    <div class="modal-dialog ch-wp-dialog">
        <div class="modal-content ch-wp-modal-content">
            <div class="ch-wp-modal-header">
                <h5 class="ch-wp-modal-title">Worker Profile</h5>
                <button type="button" class="ch-wp-close" data-bs-dismiss="modal">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <div class="ch-wp-body" id="cs-wp-body">
                <div class="ch-wp-loading">
                    <div class="ch-wp-spinner"></div>
                    <p>Loading profile…</p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
/* ── Booking modal pre-fill ─────────────────────────────────────────────── */
document.querySelectorAll('.cs-book-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var serviceId    = this.dataset.serviceId;
        var serviceTitle = this.dataset.serviceTitle || '—';
        var servicePrice = parseFloat(this.dataset.servicePrice || 0);
        var priceType    = this.dataset.priceType || '';
        var workerId     = this.dataset.workerId;
        var workerName   = this.dataset.workerName || '—';
        var workerLoc    = this.dataset.workerLocation || 'Tagum City';

        document.getElementById('cs-sbm-service-id').value          = serviceId;
        document.getElementById('cs-sbm-worker-id').value           = workerId;
        document.getElementById('cs-sbm-service-title').textContent = serviceTitle;
        document.getElementById('cs-sbm-service-price').textContent = '₱' + servicePrice.toLocaleString('en-PH', {minimumFractionDigits: 0}) + ' / ' + priceType;
        document.getElementById('cs-sbm-worker-name').textContent   = workerName;
        document.getElementById('cs-sbm-worker-loc').textContent    = workerLoc;
        document.getElementById('cs-sbm-worker-av').textContent     = workerName.charAt(0).toUpperCase();
        document.getElementById('cs-sbm-location').value            = '';
        document.getElementById('cs-sbm-notes').value               = '';
        document.getElementById('cs-sbm-date').value                = '';
        document.getElementById('cs-sbm-time').value                = '';
    });
});

/* ── Worker profile modal ───────────────────────────────────────────────── */
document.querySelectorAll('.cs-worker-profile-btn').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
        e.stopPropagation();
        var profileUrl = this.dataset.profileUrl;
        var modal = document.getElementById('cs-worker-profile-modal');
        var body  = document.getElementById('cs-wp-body');
        body.innerHTML = '<div class="ch-wp-loading"><div class="ch-wp-spinner"></div><p>Loading profile…</p></div>';
        new bootstrap.Modal(modal).show();

        fetch(profileUrl, {headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'}})
            .then(function(r) { return r.json(); })
            .then(function(w) { renderWorkerProfile(w, body); })
            .catch(function() {
                body.innerHTML = '<p style="padding:20px;color:#EF4444;text-align:center;">Could not load profile.</p>';
            });
    });
});

function renderWorkerProfile(w, container) {
    var stars = function(r) {
        var s = ''; var rnd = Math.round(r);
        for (var i = 1; i <= 5; i++) s += i <= rnd ? '★' : '☆';
        return s;
    };
    var verified = w.id_verified
        ? '<span class="ch-wp-verified"><svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> ID Verified</span>'
        : '';
    var svcHtml = '';
    (w.services || []).forEach(function(svc) {
        var rvHtml = '';
        (svc.reviews || []).slice(0,3).forEach(function(rv) {
            rvHtml += '<div class="ch-wp-review">'
                + '<div class="ch-wp-rv-meta"><span class="ch-wp-rv-stars">' + stars(rv.rating) + '</span>'
                + '<span class="ch-wp-rv-name">' + rv.client + '</span>'
                + '<span class="ch-wp-rv-date">' + rv.date + '</span></div>'
                + (rv.comment ? '<p class="ch-wp-rv-comment">' + rv.comment + '</p>' : '')
                + '</div>';
        });
        svcHtml += '<div class="ch-wp-svc">'
            + '<div class="ch-wp-svc-head"><span class="ch-wp-svc-title">' + svc.title + '</span>'
            + (svc.category ? '<span class="ch-wp-svc-cat">' + svc.category + '</span>' : '') + '</div>'
            + '<div class="ch-wp-svc-meta">'
            + '<span class="ch-wp-svc-price">₱' + parseFloat(svc.price).toLocaleString('en-PH', {minimumFractionDigits: 0}) + ' / ' + svc.price_type + '</span>'
            + (svc.svc_rating > 0 ? '<span class="ch-wp-svc-rating">★ ' + parseFloat(svc.svc_rating).toFixed(1) + ' <em>(' + svc.svc_reviews + ' reviews)</em></span>' : '')
            + '</div>'
            + (rvHtml ? '<div class="ch-wp-reviews">' + rvHtml + '</div>' : '')
            + '</div>';
    });
    container.innerHTML =
        '<div class="ch-wp-hero">'
        + '<div class="ch-wp-av">' + (w.name || '?').charAt(0).toUpperCase() + '</div>'
        + '<div class="ch-wp-hero-info">'
        + '<div class="ch-wp-name-row"><h4 class="ch-wp-name">' + w.name + '</h4>' + verified + '</div>'
        + '<p class="ch-wp-location"><svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/><circle cx="12" cy="9" r="2.5"/></svg>'
        + (w.barangay ? w.barangay + ', ' : '') + w.city + '</p>'
        + '</div></div>'
        + '<div class="ch-wp-stats">'
        + '<div class="ch-wp-stat"><span class="ch-wp-stat-val">' + parseFloat(w.avg_rating).toFixed(1) + '</span><span class="ch-wp-stat-lbl">Overall Rating</span></div>'
        + '<div class="ch-wp-stat"><span class="ch-wp-stat-val">' + w.total_reviews + '</span><span class="ch-wp-stat-lbl">Reviews</span></div>'
        + '<div class="ch-wp-stat"><span class="ch-wp-stat-val">' + w.completed_jobs + '</span><span class="ch-wp-stat-lbl">Jobs Done</span></div>'
        + '<div class="ch-wp-stat"><span class="ch-wp-stat-val">' + w.years_exp + 'yr' + (w.years_exp !== 1 ? 's' : '') + '</span><span class="ch-wp-stat-lbl">Experience</span></div>'
        + '</div>'
        + (w.bio ? '<p class="ch-wp-bio">' + w.bio + '</p>' : '')
        + (svcHtml ? '<div class="ch-wp-svcs-label">Services Offered</div><div class="ch-wp-svcs">' + svcHtml + '</div>' : '');
}

/* ── Search on Enter ──────────────────────────────────────────────────────── */
document.getElementById('cs-search-input').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') { e.preventDefault(); this.closest('form').submit(); }
});
</script>
@endpush
