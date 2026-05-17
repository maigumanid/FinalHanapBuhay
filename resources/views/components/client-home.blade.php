@push('styles')
    @vite('resources/css/client-home.css')
@endpush

@php
if (!function_exists('chCatEmoji')) {
    function chCatEmoji(string $icon): string {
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

<div class="ch-page">

    {{-- ── Hero ─────────────────────────────────────────────────────────────── --}}
    <div class="ch-hero">
        <div class="ch-hero-art">
            <img src="{{ asset('images/cp.png') }}" alt="HanapBuhay">
        </div>
        <div class="ch-hero-content">
            <p class="ch-hero-eyebrow">Welcome back, {{ explode(' ', Auth::user()->name)[0] }} 👋</p>
            <h1 class="ch-hero-title">Find the right service<br>for every need</h1>
            <p class="ch-hero-sub">Trusted local workers in Tagum City — book with confidence, get things done.</p>
            <form method="GET" action="{{ route('client.services') }}" class="ch-search-form">
                <svg class="ch-search-icon" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input type="text" name="search" placeholder="Search plumbing, cleaning, electrical…" autocomplete="off">
                <button type="submit">Search</button>
            </form>
            <div class="ch-hero-tags">
                @foreach($categories->take(5) as $cat)
                    <a href="{{ route('client.services', ['category' => $cat->id]) }}" class="ch-hero-tag">
                        {{ chCatEmoji($cat->icon ?? '') }} {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ── Stats strip ──────────────────────────────────────────────────────── --}}
    <div class="ch-stats-strip">
        <div class="ch-stat">
            <div class="ch-stat-icon ch-stat-icon--teal">
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
            </div>
            <div>
                <span class="ch-stat-value">{{ $stats['active'] ?? 0 }}</span>
                <span class="ch-stat-label">Active Bookings</span>
            </div>
        </div>
        <div class="ch-stat">
            <div class="ch-stat-icon ch-stat-icon--green">
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
            </div>
            <div>
                <span class="ch-stat-value">{{ $stats['completed'] ?? 0 }}</span>
                <span class="ch-stat-label">Completed</span>
            </div>
        </div>
        <div class="ch-stat">
            <div class="ch-stat-icon ch-stat-icon--blue">
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 00-3-3.87m-4-12a4 4 0 010 7.75"/>
                </svg>
            </div>
            <div>
                <span class="ch-stat-value">{{ $stats['providers'] ?? 0 }}</span>
                <span class="ch-stat-label">Available Workers</span>
            </div>
        </div>
        <div class="ch-stat">
            <div class="ch-stat-icon ch-stat-icon--amber">
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12 6 12 12 16 14"/>
                </svg>
            </div>
            <div>
                <span class="ch-stat-value">{{ $stats['upcoming'] ?? 0 }}</span>
                <span class="ch-stat-label">Upcoming This Week</span>
            </div>
        </div>
    </div>

    {{-- ── How It Works ────────────────────────────────────────────────────── --}}
    <div class="ch-hiw">
        <div class="ch-hiw-inner">
            <div class="ch-hiw-header">
                <p class="ch-hiw-tag">Simple Process</p>
                <h2 class="ch-hiw-title">How HanapBuhay Works</h2>
                <p class="ch-hiw-desc">Three easy steps — and the job gets done by someone you can trust.</p>
            </div>
            <div class="ch-hiw-steps">
                <div class="ch-hiw-step">
                    <div class="ch-hiw-num">1</div>
                    <h3>Browse Workers</h3>
                    <p>Explore verified local professionals across Tagum City — tubero, electricians, aircon technicians, and more.</p>
                </div>
                <div class="ch-hiw-line"></div>
                <div class="ch-hiw-step">
                    <div class="ch-hiw-num">2</div>
                    <h3>Book &amp; Confirm</h3>
                    <p>Choose your worker, set your schedule, and confirm your booking in minutes.</p>
                </div>
                <div class="ch-hiw-line"></div>
                <div class="ch-hiw-step">
                    <div class="ch-hiw-num">3</div>
                    <h3>Get It Done</h3>
                    <p>Your worker shows up and delivers quality service. Leave an honest review after.</p>
                </div>
            </div>
            <div class="ch-hiw-cta-wrap">
                <a href="{{ route('client.services') }}" class="ch-hiw-cta">Find a Service Now →</a>
            </div>
        </div>
    </div>

    {{-- ── Live Activity Ticker ─────────────────────────────────────────────── --}}
    @php
        $tickerBookings = \App\Models\Booking::with(['service', 'worker', 'client'])
            ->whereIn('status', ['accepted', 'completed'])
            ->whereNotNull('service_id')
            ->latest('updated_at')
            ->take(8)
            ->get();
    @endphp
    @if($tickerBookings->isNotEmpty())
    <div class="ch-ticker-wrap">
        <div class="ch-ticker-label">
            <span class="ch-ticker-dot"></span>
            Live
        </div>
        <div class="ch-ticker-track">
            <div class="ch-ticker-inner">
                @foreach($tickerBookings as $tb)
                    <span class="ch-tick-item">
                        @if($tb->status === 'completed')
                            <span class="ch-tick-icon ch-tick-icon--done"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></span>
                            <strong>{{ explode(' ', $tb->client?->name ?? 'Someone')[0] }}</strong> completed <em>{{ $tb->service?->title ?? 'a service' }}</em> · {{ $tb->updated_at->diffForHumans() }}
                        @else
                            <span class="ch-tick-icon ch-tick-icon--book"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></span>
                            <strong>{{ explode(' ', $tb->client?->name ?? 'Someone')[0] }}</strong> booked <em>{{ $tb->service?->title ?? 'a service' }}</em> · {{ $tb->created_at->diffForHumans() }}
                        @endif
                    </span>
                @endforeach
                {{-- Duplicate for seamless infinite loop --}}
                @foreach($tickerBookings as $tb)
                    <span class="ch-tick-item">
                        @if($tb->status === 'completed')
                            <span class="ch-tick-icon ch-tick-icon--done"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></span>
                            <strong>{{ explode(' ', $tb->client?->name ?? 'Someone')[0] }}</strong> completed <em>{{ $tb->service?->title ?? 'a service' }}</em> · {{ $tb->updated_at->diffForHumans() }}
                        @else
                            <span class="ch-tick-icon ch-tick-icon--book"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></span>
                            <strong>{{ explode(' ', $tb->client?->name ?? 'Someone')[0] }}</strong> booked <em>{{ $tb->service?->title ?? 'a service' }}</em> · {{ $tb->created_at->diffForHumans() }}
                        @endif
                    </span>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- ── Body ─────────────────────────────────────────────────────────────── --}}
    <div class="ch-body">

        {{-- Browse by Category --}}
        <div class="ch-section">
            <div class="ch-section-head">
                <h2 class="ch-section-title">Browse by Category</h2>
                <a href="{{ route('client.services') }}" class="ch-section-link">All services →</a>
            </div>
            <div class="ch-cat-grid">
                @foreach($categories as $cat)
                <a href="{{ route('client.services', ['category' => $cat->id]) }}" class="ch-cat-chip">
                    <span class="ch-cat-emoji">{{ chCatEmoji($cat->icon ?? '') }}</span>
                    <span class="ch-cat-name">{{ $cat->name }}</span>
                    @if(($cat->services_count ?? 0) > 0)
                        <span class="ch-cat-count">{{ $cat->services_count }}</span>
                    @endif
                </a>
                @endforeach
            </div>
        </div>

        {{-- Trending Services (most booked last 30 days) --}}
        @if($trendingServices->isNotEmpty())
        <div class="ch-section">
            <div class="ch-section-head">
                <div class="ch-section-title-wrap">
                    <h2 class="ch-section-title">🔥 Trending Now</h2>
                    <span class="ch-section-badge">Most booked this month</span>
                </div>
                <a href="{{ route('client.services') }}" class="ch-section-link">View all →</a>
            </div>
            <div class="ch-trend-grid">
                @foreach($trendingServices as $svc)
                @php
                    $tw = $svc->worker;
                    $tp = $tw->workerProfile;
                    $te = chCatEmoji($svc->category?->icon ?? '');
                    $tCity = $tp?->city ?? 'Tagum City';
                @endphp
                <div class="ch-trend-card">
                    <div class="ch-trend-rank">🔥</div>
                    <div class="ch-trend-body">
                        <div class="ch-trend-cat">{{ $svc->category?->name ?? 'Service' }}</div>
                        <h3 class="ch-trend-title">{{ $svc->title }}</h3>
                        <div class="ch-trend-meta">
                            <span class="ch-trend-price">₱{{ number_format($svc->price, 0) }}<span class="ch-trend-ptype"> / {{ $svc->price_type }}</span></span>
                            <span class="ch-trend-bookings">{{ $svc->recent_bookings_count }} booking{{ $svc->recent_bookings_count !== 1 ? 's' : '' }} this month</span>
                        </div>
                        <div class="ch-trend-worker">
                            <span class="ch-trend-av">{{ strtoupper(substr($tw->name, 0, 1)) }}</span>
                            <span class="ch-trend-wname">{{ $tw->name }}</span>
                            @if($tp?->id_verified)
                                <span class="ch-trend-verified">✓</span>
                            @endif
                        </div>
                    </div>
                    <button class="ch-trend-btn sc-book-btn"
                            data-service-id="{{ $svc->id }}"
                            data-service-title="{{ $svc->title }}"
                            data-service-price="{{ $svc->price }}"
                            data-price-type="{{ $svc->price_type }}"
                            data-worker-id="{{ $tw->id }}"
                            data-worker-name="{{ $tw->name }}"
                            data-worker-location="{{ $tCity }}"
                            data-bs-toggle="modal" data-bs-target="#ch-book-modal">
                        Book
                    </button>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Top Rated This Week --}}
        @if($topRatedThisWeek->isNotEmpty())
        <div class="ch-section">
            <div class="ch-section-head">
                <div class="ch-section-title-wrap">
                    <h2 class="ch-section-title">⭐ Top Rated This Week</h2>
                    <span class="ch-section-badge ch-section-badge-gold">Highest-rated services</span>
                </div>
                <a href="{{ route('client.services') }}" class="ch-section-link">View all →</a>
            </div>
            <div class="ch-top-grid">
                @foreach($topRatedThisWeek as $i => $svc)
                @php
                    $tw = $svc->worker;
                    $tp = $tw->workerProfile;
                    $tCity = $tp?->city ?? 'Tagum City';
                    $svcRating = $svc->service_rating;
                    $svcCount  = $svc->service_review_count;
                @endphp
                <div class="ch-top-card">
                    <div class="ch-top-rank">{{ $i + 1 }}</div>
                    <div class="ch-top-body">
                        <h3 class="ch-top-title">{{ $svc->title }}</h3>
                        <div class="ch-top-meta">
                            <span class="ch-top-stars">
                                @for($s = 1; $s <= 5; $s++)
                                    <span style="color:{{ $s <= round($svcRating) ? '#F59E0B' : '#E5E7EB' }}">★</span>
                                @endfor
                                <strong>{{ number_format($svcRating, 1) }}</strong>
                                <span class="ch-top-rv-count">({{ $svcCount }} this week)</span>
                            </span>
                        </div>
                        <div class="ch-top-price">₱{{ number_format($svc->price, 0) }} / {{ $svc->price_type }}</div>
                        <div class="ch-top-worker">
                            <span class="ch-top-av">{{ strtoupper(substr($tw->name, 0, 1)) }}</span>
                            {{ $tw->name }}
                            @if($tp?->id_verified) <span style="color:#00ADB5;font-size:10px;font-weight:700;">✓ Verified</span> @endif
                        </div>
                    </div>
                    <button class="ch-top-btn sc-book-btn"
                            data-service-id="{{ $svc->id }}"
                            data-service-title="{{ $svc->title }}"
                            data-service-price="{{ $svc->price }}"
                            data-price-type="{{ $svc->price_type }}"
                            data-worker-id="{{ $tw->id }}"
                            data-worker-name="{{ $tw->name }}"
                            data-worker-location="{{ $tCity }}"
                            data-bs-toggle="modal" data-bs-target="#ch-book-modal">
                        Book Now
                    </button>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Two-column: Recent Bookings + Top Workers --}}
        <div class="ch-two-col">

            {{-- Recent Bookings --}}
            <div class="ch-panel">
                <div class="ch-panel-head">
                    <h2 class="ch-panel-title">Recent Bookings</h2>
                    <a href="{{ route('client.bookings') }}" class="ch-panel-link">View all</a>
                </div>
                @forelse($recentBookings ?? [] as $booking)
                    @php
                        $bClass = match($booking->status) {
                            'completed'   => 'ch-badge-green',
                            'accepted'    => 'ch-badge-blue',
                            'in_progress' => 'ch-badge-blue',
                            'pending'     => 'ch-badge-amber',
                            default       => 'ch-badge-gray',
                        };
                    @endphp
                    <div class="ch-booking-row">
                        <div class="ch-booking-avatar">
                            <img src="{{ $booking->worker?->profile_photo ? asset('storage/'.$booking->worker->profile_photo) : asset('images/profile.png') }}" alt="">
                        </div>
                        <div class="ch-booking-info">
                            <span class="ch-booking-service">{{ $booking->service?->title ?? 'Service' }}</span>
                            <span class="ch-booking-worker">{{ $booking->worker?->name ?? '—' }}</span>
                        </div>
                        <div class="ch-booking-meta">
                            <span class="ch-badge {{ $bClass }}">{{ ucfirst($booking->status) }}</span>
                            <span class="ch-booking-date">{{ $booking->scheduled_at?->format('M j') ?? '—' }}</span>
                        </div>
                    </div>
                @empty
                    <div class="ch-empty">
                        <svg width="36" height="36" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2"/>
                            <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>
                        <p>No bookings yet</p>
                        <a href="{{ route('client.services') }}" class="ch-empty-cta">Browse Services</a>
                    </div>
                @endforelse
            </div>

            {{-- Top-Rated Workers --}}
            <div class="ch-panel">
                <div class="ch-panel-head">
                    <h2 class="ch-panel-title">Top-Rated Workers</h2>
                    <a href="{{ route('client.services') }}" class="ch-panel-link">See all</a>
                </div>
                @forelse($topWorkers ?? [] as $tw)
                    @php
                        $twProfile  = $tw->workerProfile;
                        $twFirstSvc = $tw->services->first();
                    @endphp
                    <div class="ch-worker-row">
                        <div class="ch-worker-avatar">{{ strtoupper(substr($tw->name, 0, 1)) }}</div>
                        <div class="ch-worker-info">
                            <span class="ch-worker-name">
                                {{ $tw->name }}
                                @if($twProfile?->id_verified)
                                    <span class="ch-verified-dot" title="Verified">✓</span>
                                @endif
                            </span>
                            <span class="ch-worker-service">{{ $twFirstSvc?->title ?? ($twProfile?->category?->name ?? 'Service Provider') }}</span>
                        </div>
                        <div class="ch-worker-right">
                            <div class="ch-worker-rating">
                                <svg width="11" height="11" viewBox="0 0 20 20" fill="#F59E0B"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                {{ number_format($twProfile?->average_rating ?? 0, 1) }}
                            </div>
                            @if($twFirstSvc)
                                <button class="ch-worker-btn sc-book-btn"
                                        data-service-id="{{ $twFirstSvc->id }}"
                                        data-service-title="{{ $twFirstSvc->title }}"
                                        data-service-price="{{ $twFirstSvc->price }}"
                                        data-price-type="{{ $twFirstSvc->price_type }}"
                                        data-worker-id="{{ $tw->id }}"
                                        data-worker-name="{{ $tw->name }}"
                                        data-worker-location="{{ $twProfile?->city ?? 'Tagum City' }}"
                                        data-bs-toggle="modal" data-bs-target="#ch-book-modal">
                                    Book
                                </button>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="ch-empty">
                        <svg width="36" height="36" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 00-3-3.87m-4-12a4 4 0 010 7.75"/>
                        </svg>
                        <p>No workers available yet</p>
                    </div>
                @endforelse
            </div>

        </div>

        {{-- Trust Section --}}
        <div class="ch-trust-section">
            <div class="ch-trust-card">
                <div class="ch-trust-icon">
                    <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="#00ADB5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                </div>
                <span class="ch-trust-label">Verified Workers</span>
                <span class="ch-trust-sub">All workers pass ID & credential verification</span>
            </div>
            <div class="ch-trust-card">
                <div class="ch-trust-icon">
                    <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="#6366f1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>
                    </svg>
                </div>
                <span class="ch-trust-label">Local Community</span>
                <span class="ch-trust-sub">Real clients & workers from Tagum City</span>
            </div>
            <div class="ch-trust-card">
                <div class="ch-trust-icon">
                    <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/>
                    </svg>
                </div>
                <span class="ch-trust-label">Easy Booking</span>
                <span class="ch-trust-sub">Book in seconds, cancel anytime</span>
            </div>
            <div class="ch-trust-card">
                <div class="ch-trust-icon">
                    <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="#F59E0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                    </svg>
                </div>
                <span class="ch-trust-label">Review System</span>
                <span class="ch-trust-sub">Honest ratings after every completed job</span>
            </div>
        </div>

        {{-- ── Impact Banner ────────────────────────────────────────────────── --}}
        @php
            $impactCompleted = \App\Models\Booking::where('status','completed')->count();
            $impactWorkers   = \App\Models\User::where('role','worker')->where('status','active')->count();
            $impactClients   = \App\Models\User::where('role','client')->count();
        @endphp
        <div class="ch-impact">
            <div class="ch-impact-bg-orb ch-impact-orb1"></div>
            <div class="ch-impact-bg-orb ch-impact-orb2"></div>
            <div class="ch-impact-inner">
                <div class="ch-impact-text">
                    <p class="ch-impact-eyebrow">Tagum City's Home Service Platform</p>
                    <h2>Your next great service<br><span>is one booking away.</span></h2>
                    <p class="ch-impact-desc">Skilled locals. Zero hassle. Just tell us what you need — we've got someone for that.</p>
                    <a href="{{ route('client.services') }}" class="ch-impact-cta">Browse All Services →</a>
                </div>
                <div class="ch-impact-stats">
                    <div class="ch-impact-stat">
                        <div class="ch-impact-num">{{ $impactCompleted }}+</div>
                        <div class="ch-impact-lbl">Jobs Done</div>
                    </div>
                    <div class="ch-impact-stat">
                        <div class="ch-impact-num">{{ $impactWorkers }}</div>
                        <div class="ch-impact-lbl">Active Workers</div>
                    </div>
                    <div class="ch-impact-stat">
                        <div class="ch-impact-num">{{ $impactClients }}+</div>
                        <div class="ch-impact-lbl">Clients Served</div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- ── Booking Modal (pre-filled, no dropdown) ─────────────────────────────── --}}
<div class="modal fade" id="ch-book-modal" tabindex="-1">
    <div class="modal-dialog sbm-dialog">
        <div class="modal-content sbm-content">
            <div class="sbm-header">
                <div class="sbm-header-left">
                    <p class="sbm-eyebrow">Booking Service</p>
                    <h5 class="sbm-service-title" id="ch-sbm-service-title">—</h5>
                    <span class="sbm-service-price" id="ch-sbm-service-price">—</span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('client.bookings.store') }}">
                @csrf
                <input type="hidden" name="worker_id" id="ch-sbm-worker-id">
                <input type="hidden" name="service_id" id="ch-sbm-service-id">
                <div class="sbm-body">
                    <div class="sbm-worker-display">
                        <div class="sbm-worker-av" id="ch-sbm-worker-av">W</div>
                        <div class="sbm-worker-text">
                            <span class="sbm-worker-name" id="ch-sbm-worker-name">—</span>
                            <span class="sbm-worker-loc" id="ch-sbm-worker-loc">—</span>
                        </div>
                        <span class="sbm-provider-tag">Service Provider</span>
                    </div>
                    <div class="sbm-field">
                        <label class="sbm-label">Your Location / Address <span class="sbm-req">*</span></label>
                        <input type="text" name="location" id="ch-sbm-location" class="sbm-input"
                               placeholder="e.g. Blk 1 Lot 2, Magugpo, Tagum City" required>
                    </div>
                    <div class="sbm-field">
                        <label class="sbm-label">Additional Notes <span class="sbm-opt">(optional)</span></label>
                        <textarea name="notes" id="ch-sbm-notes" class="sbm-textarea"
                                  placeholder="Special instructions, access details, scope of work…" rows="2"></textarea>
                    </div>
                    <div class="sbm-row-2">
                        <div class="sbm-field">
                            <label class="sbm-label">Preferred Date <span class="sbm-req">*</span></label>
                            <input type="date" name="scheduled_date" id="ch-sbm-date" class="sbm-input"
                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                        </div>
                        <div class="sbm-field">
                            <label class="sbm-label">Preferred Time <span class="sbm-req">*</span></label>
                            <input type="time" name="scheduled_time" id="ch-sbm-time" class="sbm-input" required>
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

{{-- ── Worker Profile Modal ─────────────────────────────────────────────────── --}}
<div class="modal fade" id="ch-worker-profile-modal" tabindex="-1">
    <div class="modal-dialog ch-wp-dialog">
        <div class="modal-content ch-wp-modal-content">
            <div class="ch-wp-modal-header">
                <h5 class="ch-wp-modal-title">Worker Profile</h5>
                <button type="button" class="ch-wp-close" data-bs-dismiss="modal">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <div class="ch-wp-body" id="ch-wp-body">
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
document.querySelectorAll('.sc-book-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var serviceId    = this.dataset.serviceId;
        var serviceTitle = this.dataset.serviceTitle || '—';
        var servicePrice = parseFloat(this.dataset.servicePrice || 0);
        var priceType    = this.dataset.priceType || '';
        var workerId     = this.dataset.workerId;
        var workerName   = this.dataset.workerName || '—';
        var workerLoc    = this.dataset.workerLocation || 'Tagum City';

        document.getElementById('ch-sbm-service-id').value            = serviceId;
        document.getElementById('ch-sbm-worker-id').value             = workerId;
        document.getElementById('ch-sbm-service-title').textContent   = serviceTitle;
        document.getElementById('ch-sbm-service-price').textContent   = '₱' + servicePrice.toLocaleString('en-PH', {minimumFractionDigits: 0}) + ' / ' + priceType;
        document.getElementById('ch-sbm-worker-name').textContent     = workerName;
        document.getElementById('ch-sbm-worker-loc').textContent      = workerLoc;
        document.getElementById('ch-sbm-worker-av').textContent       = workerName.charAt(0).toUpperCase();
        document.getElementById('ch-sbm-location').value              = '';
        document.getElementById('ch-sbm-notes').value                 = '';
        document.getElementById('ch-sbm-date').value                  = '';
        document.getElementById('ch-sbm-time').value                  = '';
    });
});

/* ── Worker profile modal ───────────────────────────────────────────────── */
document.querySelectorAll('.sc-worker-profile-btn').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
        e.stopPropagation();
        var profileUrl = this.dataset.profileUrl;
        var modal = document.getElementById('ch-worker-profile-modal');
        var body  = document.getElementById('ch-wp-body');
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
            + '<div class="ch-wp-svc-head">'
            + '<span class="ch-wp-svc-title">' + svc.title + '</span>'
            + (svc.category ? '<span class="ch-wp-svc-cat">' + svc.category + '</span>' : '')
            + '</div>'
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
        + '</div>'
        + '</div>'
        + '<div class="ch-wp-stats">'
        + '<div class="ch-wp-stat"><span class="ch-wp-stat-val">' + parseFloat(w.avg_rating).toFixed(1) + '</span><span class="ch-wp-stat-lbl">Overall Rating</span></div>'
        + '<div class="ch-wp-stat"><span class="ch-wp-stat-val">' + w.total_reviews + '</span><span class="ch-wp-stat-lbl">Total Reviews</span></div>'
        + '<div class="ch-wp-stat"><span class="ch-wp-stat-val">' + w.completed_jobs + '</span><span class="ch-wp-stat-lbl">Jobs Done</span></div>'
        + '<div class="ch-wp-stat"><span class="ch-wp-stat-val">' + w.years_exp + 'yr' + (w.years_exp !== 1 ? 's' : '') + '</span><span class="ch-wp-stat-lbl">Experience</span></div>'
        + '</div>'
        + (w.bio ? '<p class="ch-wp-bio">' + w.bio + '</p>' : '')
        + (svcHtml ? '<div class="ch-wp-svcs-label">Services Offered</div><div class="ch-wp-svcs">' + svcHtml + '</div>' : '');
}
</script>
@endpush
