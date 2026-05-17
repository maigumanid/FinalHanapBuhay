@push('styles')
    @vite('resources/css/landing-page-nav.css')
    @vite('resources/css/landing-page.css')
    @vite('resources/css/modal.css')
@endpush

{{-- ═══════════════════════════════════════════════════
     NAVBAR
     ════════════════════════════════════════════════════ --}}
<nav class="lp-nav" id="lpNav">
    <div class="lp-nav-inner">
        <a href="{{ route('home') }}" class="lp-logo">
            <img src="{{ asset('images/logogogo.png') }}" alt="HanapBuhay">
            <span class="lp-logo-name">HanapBuhay</span>
        </a>

        <div class="lp-nav-links" id="lpNavLinks">
            <a href="#" class="lp-nav-link">Home</a>
            <a href="#how-it-works" class="lp-nav-link">How It Works</a>
            <a href="#workers-section" class="lp-nav-link">Workers</a>
            <a href="#popular-section" class="lp-nav-link">Services</a>
        </div>

        <div class="lp-nav-actions">
            <button class="lp-btn-outline" data-bs-toggle="modal" data-bs-target="#login">Sign In</button>
            <button class="lp-btn-filled" data-bs-toggle="modal" data-bs-target="#signin">Sign Up</button>
        </div>

        <button class="lp-hamburger" id="lpHamburger" aria-label="Toggle menu">
            <span></span><span></span><span></span>
        </button>
    </div>

    <div class="lp-mobile-menu" id="lpMobileMenu">
        <a href="#">Home</a>
        <a href="#how-it-works">How It Works</a>
        <a href="#workers-section">Workers</a>
        <a href="#popular-section">Services</a>
        <div class="lp-mobile-cta">
            <button class="lp-btn-outline lp-mob-full" data-bs-toggle="modal" data-bs-target="#login">Sign In</button>
            <button class="lp-btn-filled lp-mob-full" data-bs-toggle="modal" data-bs-target="#signin">Sign Up</button>
        </div>
    </div>
</nav>

{{-- ═══════════════════════════════════════════════════
     LOGIN MODAL
     ════════════════════════════════════════════════════ --}}
<div class="modal fade" id="login" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="image-container">
                <img src="{{ asset('images/chicka.png') }}" alt="">
            </div>
            <div class="text-container">
                <div style="position:relative; margin-bottom:4px;">
                    <h1 id="loginModalLabel">Sign in to your account</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                            style="position:absolute;top:0;right:0;" aria-label="Close"></button>
                </div>

                @if ($errors->login->any())
                    <div class="alert alert-danger py-2 mb-3" style="font-size:0.85rem;border-radius:8px;">
                        {{ $errors->login->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}">
                    @csrf
                    <div class="custom-password">
                        <label for="login-email">Email address</label>
                        <input type="email" class="inputs" name="email" id="login-email"
                               value="{{ old('email') }}" placeholder="you@email.com" required autocomplete="email">
                    </div>
                    <div class="custom-password">
                        <label for="login-password">Password</label>
                        <div class="lp-pw-wrap">
                            <input type="password" class="inputs" name="password" id="login-password"
                                   placeholder="••••••••" required autocomplete="current-password">
                            <button type="button" class="lp-pw-toggle" aria-label="Toggle password visibility"
                                    onclick="togglePw('login-password', this)">
                                <svg class="lp-eye-open" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg class="lp-eye-closed" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="forgot">
                        <a href="#" data-switch-to="forgot_pass">Forgot password?</a>
                    </div>
                    <div class="submit">
                        <button type="submit">Sign in</button>
                    </div>
                </form>

                <div class="last-text">
                    <p>Don't have an account? <a href="#" data-switch-to="signin">Create one here</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════
     FORGOT PASSWORD MODAL
     ════════════════════════════════════════════════════ --}}
<div class="modal fade" id="forgot_pass" tabindex="-1" aria-labelledby="forgotModalLabel" aria-hidden="true">
    <div class="modal-dialog" id="custom-modal">
        <div class="modal-content">
            <div class="signin-email-container">
                <div class="back-container">
                    <a href="#" data-switch-to="login">← Back to Sign In</a>
                </div>
                <div class="custom-h1">
                    <h1 id="forgotModalLabel">Reset your password</h1>
                </div>
                <div class="custom-description">
                    <p>Enter your email address and we'll send you a link to reset your password.</p>
                </div>

                @if ($errors->forgot->any())
                    <div class="alert alert-danger py-2 mb-3" style="font-size:0.85rem;border-radius:8px;">
                        {{ $errors->forgot->first() }}
                    </div>
                @endif

                @if (session('status'))
                    <div class="alert alert-success py-2 mb-3" style="font-size:0.85rem;border-radius:8px;">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <div class="custom-password">
                        <label for="forgot-email">Email address</label>
                        <input type="email" class="inputs" name="email" id="forgot-email"
                               placeholder="you@email.com" value="{{ old('email') }}" required autocomplete="email">
                    </div>
                    <div class="custom-submit">
                        <button type="submit">Send Reset Link</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════
     HERO SECTION — Redesigned (no floating image)
     ════════════════════════════════════════════════════ --}}
<section class="lp-hero">
    <div class="lp-hero-inner">
        {{-- Left: Copy + Search --}}
        <div class="lp-hero-text">
            <div class="lp-hero-tag">
                <span class="lp-hero-dot"></span>
                Serving Tagum City, Davao del Norte
            </div>

            <h1 class="lp-hero-title">
                Your <span class="lp-hero-title-accent">Hanapbuhay</span><br>
                Starts Here.
            </h1>

            <p class="lp-hero-subtitle">
                Connect with verified local workers in Tagum City. Whether you need a tubero, electrician, or catering — the right person is already here.
            </p>

            <div class="lp-hero-search">
                <span class="lp-search-icon">
                    <svg width="18" height="18" viewBox="0 0 20 20" fill="none"><circle cx="9" cy="9" r="6.5" stroke="#9CA3AF" stroke-width="1.8"/><path d="M14.5 14.5L18 18" stroke="#9CA3AF" stroke-width="1.8" stroke-linecap="round"/></svg>
                </span>
                <input type="text" id="hero-search-input" placeholder="What service do you need?" autocomplete="off">
                <button type="button" id="hero-search-btn" class="lp-hero-search-btn">Search</button>
            </div>

            <div class="lp-hero-cta-row">
                <button class="lp-cta-primary" data-bs-toggle="modal" data-bs-target="#signin">
                    Find a Worker
                </button>
                <button class="lp-cta-ghost" id="heroBecomeWorker">
                    Offer Your Skills →
                </button>
            </div>

            <div class="lp-hero-trust">
                <span class="lp-trust-pill">Admin-Verified Workers</span>
                <span class="lp-trust-pill">Safe Booking</span>
                <span class="lp-trust-pill">Tagum City Local</span>
            </div>
        </div>

        {{-- Right: Social proof card composition --}}
        <div class="lp-hero-visual">
            <div class="lp-hero-card lp-hero-card-main">
                <div class="lp-hcard-label">Active in Tagum City</div>
                <div class="lp-hcard-avatars">
                    @php $wSlice = $featuredWorkers->take(4); @endphp
                    @forelse($wSlice as $hw)
                        <div class="lp-hcard-avatar" title="{{ $hw->name }}">
                            {{ strtoupper(substr($hw->name, 0, 1)) }}
                        </div>
                    @empty
                        <div class="lp-hcard-avatar">D</div>
                        <div class="lp-hcard-avatar">M</div>
                        <div class="lp-hcard-avatar">L</div>
                        <div class="lp-hcard-avatar">J</div>
                    @endforelse
                    @if($featuredWorkers->count() > 4)
                        <div class="lp-hcard-avatar lp-hcard-more">+{{ $featuredWorkers->count() - 4 }}</div>
                    @endif
                </div>
                <div class="lp-hcard-stat">
                    <span class="lp-hcard-num">{{ \App\Models\User::where('role','worker')->where('status','active')->count() }}+</span>
                    <span class="lp-hcard-sub">verified workers</span>
                </div>
            </div>

            <div class="lp-hero-card lp-hero-card-booking">
                <div class="lp-hb-icon">✓</div>
                <div class="lp-hb-text">
                    <span class="lp-hb-title">Booking Confirmed</span>
                    <span class="lp-hb-sub">Aircon Cleaning · Today</span>
                </div>
            </div>

            <div class="lp-hero-card lp-hero-card-rating">
                <span class="lp-hr-star">★</span>
                <span class="lp-hr-num">4.8</span>
                <span class="lp-hr-label">Avg. Rating</span>
            </div>

            <div class="lp-hero-card lp-hero-card-jobs">
                <span class="lp-hj-num">{{ \App\Models\Booking::where('status','completed')->count() }}+</span>
                <span class="lp-hj-label">Jobs Done</span>
            </div>
        </div>
    </div>

    {{-- Stats Strip --}}
    <div class="lp-hero-stats">
        <div class="lp-stat-item">
            <span class="lp-stat-num">{{ \App\Models\User::where('role','worker')->where('status','active')->count() }}+</span>
            <span class="lp-stat-label">Verified Workers</span>
        </div>
        <div class="lp-stat-divider"></div>
        <div class="lp-stat-item">
            <span class="lp-stat-num">{{ \App\Models\Booking::where('status','completed')->count() }}+</span>
            <span class="lp-stat-label">Jobs Completed</span>
        </div>
        <div class="lp-stat-divider"></div>
        <div class="lp-stat-item">
            <span class="lp-stat-num">{{ \App\Models\ServiceCategory::count() }}+</span>
            <span class="lp-stat-label">Service Types</span>
        </div>
        <div class="lp-stat-divider"></div>
        <div class="lp-stat-item">
            <span class="lp-stat-num">4.8★</span>
            <span class="lp-stat-label">Average Rating</span>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════
     ROLE SELECTION MODAL
     ════════════════════════════════════════════════════ --}}
<div class="modal fade" id="signin" tabindex="-1" aria-labelledby="signinModalLabel" aria-hidden="true">
    <div class="modal-dialog" id="roles-modal">
        <div class="modal-content">
            <div class="roles-content">
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                        style="position:absolute;top:16px;right:20px;" aria-label="Close"></button>
                <h1 id="signinModalLabel">What brings you to HanapBuhay?</h1>
                <p>We'll personalise your experience based on your role.</p>
                <div class="buttons-container">
                    <div class="client-button">
                        <button type="button" class="client"
                                data-switch-to="signup"
                                data-role="client">
                            <span class="role-btn-icon">👤</span>
                            I'm a Client
                            <span class="role-btn-sub">I need to hire someone</span>
                        </button>
                    </div>
                    <div class="worker-button">
                        <button type="button" class="worker"
                                data-switch-to="signup"
                                data-role="worker">
                            <span class="role-btn-icon">🔧</span>
                            I'm a Worker
                            <span class="role-btn-sub">I want to offer services</span>
                        </button>
                    </div>
                </div>
                <p class="roles-signin-prompt">Already have an account? <a href="#" data-switch-to="login">Sign in here</a></p>
            </div>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════
     HOW IT WORKS
     ════════════════════════════════════════════════════ --}}
<section class="lp-how" id="how-it-works">
    <div class="lp-how-inner">
        <div class="lp-how-header">
            <p class="lp-section-tag">Simple Process</p>
            <h2 class="lp-section-title">How HanapBuhay Works</h2>
            <p class="lp-section-desc">Three easy steps — and the job gets done by someone you can trust.</p>
        </div>
        <div class="lp-steps">
            <div class="lp-step">
                <div class="lp-step-num">1</div>
                <h3>Browse Workers</h3>
                <p>Explore verified local professionals across Tagum City — tubero, electricians, aircon technicians, and more.</p>
            </div>
            <div class="lp-step-line"></div>
            <div class="lp-step">
                <div class="lp-step-num">2</div>
                <h3>Book &amp; Confirm</h3>
                <p>Choose your worker, set your schedule, message them directly, and confirm your booking in minutes.</p>
            </div>
            <div class="lp-step-line"></div>
            <div class="lp-step">
                <div class="lp-step-num">3</div>
                <h3>Get It Done</h3>
                <p>Your worker shows up and delivers quality service. Leave an honest review and build community trust.</p>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════
     FEATURED WORKERS
     ════════════════════════════════════════════════════ --}}
<section class="lp-workers" id="workers-section">
    <div class="lp-workers-inner">
        <div class="lp-workers-header">
            <div>
                <p class="lp-section-tag">Trusted Professionals</p>
                <h2 class="lp-section-title">Meet the Workers Behind HanapBuhay</h2>
                <p class="lp-section-desc">Every worker is admin-verified. Real people. Real skills. Right here in Tagum City.</p>
            </div>
            <button class="lp-btn-outline lp-workers-cta" data-bs-toggle="modal" data-bs-target="#signin">
                View All Workers
            </button>
        </div>

        <div class="lp-workers-grid">
            @forelse($featuredWorkers->take(6) as $fw)
                @php
                    $rating   = $fw->workerProfile?->average_rating ?? 0;
                    $rounded  = round($rating);
                    $initial  = strtoupper(substr($fw->name, 0, 1));
                    $loc      = $fw->workerProfile?->address ?? 'Tagum City';
                    $bio      = $fw->workerProfile?->bio ?? '';
                    $specialty = $fw->services->first()?->category?->name ?? 'General Services';
                    $jobsDone  = $fw->completed_count ?? 0;
                @endphp
                <div class="lp-worker-card">
                    <div class="lp-wc-top">
                        <div class="lp-wc-avatar">{{ $initial }}</div>
                        <div class="lp-wc-badge">✓ Verified</div>
                    </div>
                    <h3 class="lp-wc-name">{{ $fw->name }}</h3>
                    <div class="lp-wc-specialty">{{ $specialty }}</div>
                    <div class="lp-wc-loc">📍 {{ Str::limit($loc, 35) }}</div>

                    @if($bio)
                        <p class="lp-wc-bio">{{ Str::limit($bio, 80) }}</p>
                    @endif

                    <div class="lp-wc-footer">
                        <div class="lp-wc-rating">
                            <div class="lp-stars-row">
                                @for($i = 1; $i <= 5; $i++)
                                    <span class="lp-star {{ $i <= $rounded ? 'filled' : '' }}">★</span>
                                @endfor
                            </div>
                            <span class="lp-rating-val">{{ number_format($rating, 1) }}</span>
                        </div>
                        <div class="lp-wc-jobs">{{ $jobsDone }} jobs</div>
                    </div>

                    <button class="lp-wc-book-btn" data-bs-toggle="modal" data-bs-target="#login">
                        Book this Worker
                    </button>
                </div>
            @empty
                <div class="lp-workers-empty">
                    Workers are joining soon. <a href="#" data-switch-to="signup" data-role="worker">Be the first!</a>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════
     POPULAR SERVICES (with live filter)
     ════════════════════════════════════════════════════ --}}
<section class="lp-services" id="popular-section">
    <div class="lp-services-inner">
        <div class="lp-services-header">
            <p class="lp-section-tag">Top Booked</p>
            <h2 class="lp-section-title">Popular Services in Tagum City</h2>
            <p class="lp-section-desc" style="margin:0 auto;">The services clients book most — all from verified local workers.</p>
        </div>

        {{-- Live Filter Chips --}}
        <div class="lp-filter-row" id="lpFilterChips" role="group" aria-label="Filter by category">
            <button class="lp-filter-chip active" data-cat-filter="all">All Services</button>
            @foreach($categories as $cat)
                @if($popularServices->where('category_id', $cat->id)->count() > 0)
                    <button class="lp-filter-chip" data-cat-filter="{{ $cat->id }}">{{ $cat->name }}</button>
                @endif
            @endforeach
        </div>

        <div class="lp-services-grid" id="lpServicesGrid">
            @forelse($popularServices as $service)
                @php
                    $rating  = $service->worker?->workerProfile?->average_rating ?? 0;
                    $rounded = round($rating);
                    $initial = strtoupper(substr($service->worker?->name ?? 'W', 0, 1));
                    $address = $service->worker?->workerProfile?->address ?? 'Tagum City';
                @endphp
                <div class="lp-service-card" data-cat-id="{{ $service->category_id }}">
                    <div class="lp-sc-header">
                        <div class="lp-sc-avatar">{{ $initial }}</div>
                        <div class="lp-sc-worker-info">
                            <span class="lp-sc-worker-name">{{ $service->worker?->name ?? 'Worker' }}</span>
                            <span class="lp-sc-worker-loc">📍 {{ Str::limit($address, 28) }}</span>
                        </div>
                        @if($service->category)
                            <span class="lp-sc-cat-badge">{{ $service->category->name }}</span>
                        @endif
                    </div>

                    <h3 class="lp-sc-title">{{ $service->title }}</h3>
                    <p class="lp-sc-desc">{{ Str::limit($service->description, 72) }}</p>

                    <hr class="lp-sc-divider">

                    <div class="lp-sc-meta">
                        <div class="lp-sc-stars">
                            <div class="lp-stars-row">
                                @for($i = 1; $i <= 5; $i++)
                                    <span class="lp-star {{ $i <= $rounded ? 'filled' : '' }}">★</span>
                                @endfor
                            </div>
                            <span class="lp-rating-val">{{ number_format($rating, 1) }}</span>
                        </div>
                        <div class="lp-sc-price">
                            <span class="lp-price-amount">₱{{ number_format($service->price, 0) }}</span>
                            <span class="lp-price-type">{{ $service->price_type === 'hourly' ? '/hr' : ' fixed' }}</span>
                        </div>
                    </div>

                    <button class="lp-sc-book-btn" data-bs-toggle="modal" data-bs-target="#login">
                        Book Now
                    </button>
                </div>
            @empty
                <div class="lp-services-empty">
                    No services listed yet. Be the first to offer one!
                </div>
            @endforelse
        </div>

        <div class="lp-filter-empty" id="lpFilterEmpty">
            <div class="lp-filter-empty-icon">🔍</div>
            <p>No services found in this category yet.</p>
            <button class="lp-filter-reset" id="lpFilterReset">Show All Services</button>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════
     TESTIMONIALS
     ════════════════════════════════════════════════════ --}}
@if($testimonials->count() > 0)
<section class="lp-testimonials">
    <div class="lp-testi-inner">
        <div class="lp-testi-header">
            <p class="lp-section-tag">Client Reviews</p>
            <h2 class="lp-section-title">What Clients in Tagum City Say</h2>
            <p class="lp-section-desc" style="margin:0 auto;">Real reviews from real people who booked through HanapBuhay.</p>
        </div>
        <div class="lp-testi-grid">
            @foreach($testimonials->take(6) as $review)
                @php
                    $clientName = $review->client?->name ?? 'Anonymous';
                    $clientInitial = strtoupper(substr($clientName, 0, 1));
                    $workerName = $review->booking?->service?->worker?->name ?? '';
                    $serviceTitle = $review->booking?->service?->title ?? '';
                @endphp
                <div class="lp-testi-card">
                    <div class="lp-testi-stars">
                        @for($i = 1; $i <= 5; $i++)
                            <span class="lp-star {{ $i <= $review->rating ? 'filled' : '' }}">★</span>
                        @endfor
                    </div>
                    <p class="lp-testi-comment">"{{ Str::limit($review->comment, 120) }}"</p>
                    <div class="lp-testi-author">
                        <div class="lp-testi-avatar">{{ $clientInitial }}</div>
                        <div class="lp-testi-info">
                            <span class="lp-testi-name">{{ $clientName }}</span>
                            @if($serviceTitle)
                                <span class="lp-testi-service">Booked: {{ $serviceTitle }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ═══════════════════════════════════════════════════
     WHY HANAPBUHAY
     ════════════════════════════════════════════════════ --}}
<section class="lp-why">
    <div class="lp-why-inner">
        <div class="lp-why-header">
            <p class="lp-section-tag">Why HanapBuhay</p>
            <h2 class="lp-section-title">Built for Tagum City. Built for People.</h2>
            <p class="lp-section-desc" style="margin:0 auto;">Not just a booking platform — a community that supports local livelihoods.</p>
        </div>
        <div class="lp-why-grid">
            <div class="lp-why-item">
                <div class="lp-why-icon-wrap">🔍</div>
                <div class="lp-why-title">Admin-Verified Only</div>
                <div class="lp-why-desc">Every worker is reviewed and approved before appearing on the platform. No unverified strangers — only trusted community members.</div>
            </div>
            <div class="lp-why-item">
                <div class="lp-why-icon-wrap">📅</div>
                <div class="lp-why-title">Easy Booking</div>
                <div class="lp-why-desc">Book any service in minutes. Clear confirmation, direct scheduling, and no confusing middlemen.</div>
            </div>
            <div class="lp-why-item">
                <div class="lp-why-icon-wrap">💬</div>
                <div class="lp-why-title">Direct Communication</div>
                <div class="lp-why-desc">Talk to your worker before and after booking. No hidden fees, no miscommunication — just straight, honest talk.</div>
            </div>
            <div class="lp-why-item">
                <div class="lp-why-icon-wrap">⭐</div>
                <div class="lp-why-title">Honest Reviews</div>
                <div class="lp-why-desc">Only clients who actually booked a service can leave a review. Real feedback that helps the whole community grow.</div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════
     COMMUNITY IMPACT STRIP
     ════════════════════════════════════════════════════ --}}
<section class="lp-impact">
    <div class="lp-impact-inner">
        <div class="lp-impact-text">
            <p class="lp-section-tag" style="color:rgba(255,255,255,0.6)">Our Mission</p>
            <h2>Supporting Local Workers,<br>One Booking at a Time</h2>
            <p>HanapBuhay was built with one goal: to make it easier for skilled workers in Tagum City to find clients — and for clients to find people they can trust. Every booking is a livelihood supported.</p>
        </div>
        <div class="lp-impact-stats">
            <div class="lp-impact-stat">
                <span class="lp-impact-num">{{ \App\Models\User::where('role','worker')->where('status','active')->count() }}</span>
                <span class="lp-impact-label">Active Workers</span>
            </div>
            <div class="lp-impact-stat">
                <span class="lp-impact-num">{{ \App\Models\Booking::where('status','completed')->count() }}</span>
                <span class="lp-impact-label">Livelihoods Supported</span>
            </div>
            <div class="lp-impact-stat">
                <span class="lp-impact-num">{{ \App\Models\ServiceCategory::count() }}</span>
                <span class="lp-impact-label">Service Categories</span>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════
     CTA BANNER
     ════════════════════════════════════════════════════ --}}
<section class="lp-cta-section">
    <div class="lp-cta-inner">
        <p class="lp-section-tag">Get Started Today</p>
        <h2>Find your next trusted worker — or grow your hanapbuhay.</h2>
        <p>Join thousands of clients and skilled workers already connecting through HanapBuhay in Tagum City.</p>
        <div class="lp-cta-btns">
            <button class="lp-cta-white" data-bs-toggle="modal" data-bs-target="#signin">
                Find a Worker Now
            </button>
            <button class="lp-cta-outline-white" id="ctaBecomeWorker">
                Register as a Worker
            </button>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════
     FOOTER
     ════════════════════════════════════════════════════ --}}
<footer class="lp-footer">
    <div class="lp-footer-inner">
        <div class="lp-footer-brand">
            <div class="lp-footer-logo">
                <img src="{{ asset('images/logogogo.png') }}" alt="HanapBuhay">
                <span>HanapBuhay</span>
            </div>
            <p>Connecting skilled local workers with clients across Tagum City, Davao del Norte. Every booking is a livelihood supported.</p>
            <div class="lp-footer-tagline">Made for Tagum City 🌿</div>
        </div>
        <div class="lp-footer-col">
            <h4>Platform</h4>
            <a href="#" data-bs-toggle="modal" data-bs-target="#login">Find Workers</a>
            <a href="#" id="footerBecomeWorker">Become a Worker</a>
            <a href="#workers-section">Browse Workers</a>
            <a href="#popular-section">Popular Services</a>
            <a href="#how-it-works">How It Works</a>
        </div>
        <div class="lp-footer-col">
            <h4>Account</h4>
            <a href="#" data-bs-toggle="modal" data-bs-target="#login">Sign In</a>
            <a href="#" data-bs-toggle="modal" data-bs-target="#signin">Create Account</a>
        </div>
    </div>
    <div class="lp-footer-bottom">
        <span>© {{ date('Y') }} HanapBuhay. All rights reserved.</span>
        <span>Tagum City, Davao del Norte</span>
    </div>
</footer>

{{-- ═══════════════════════════════════════════════════
     SIGN UP MODAL
     ════════════════════════════════════════════════════ --}}
<div class="modal fade" id="signup" tabindex="-1" aria-labelledby="signupModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="image-container">
                <img src="{{ asset('images/chicka.png') }}" alt="">
            </div>
            <div class="text-container">
                <div style="position:relative; margin-bottom:4px;">
                    <h1 id="signupModalLabel">Create your account</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                            style="position:absolute;top:0;right:0;" aria-label="Close"></button>
                </div>

                @if ($errors->register->any())
                    <div class="alert alert-danger py-2 mb-3" style="font-size:0.85rem;border-radius:8px;">
                        {{ $errors->register->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <input type="hidden" name="role" id="signup-role" value="client">

                    <div class="lp-role-indicator" id="signupRoleIndicator">
                        <span id="signupRoleText">Signing up as: <strong>Client</strong></span>
                    </div>

                    <div class="custom-password">
                        <label for="signup-name">Full name</label>
                        <input type="text" class="inputs" name="name" id="signup-name"
                               value="{{ old('name') }}" placeholder="Your full name" autocomplete="name">
                    </div>
                    <div class="custom-password">
                        <label for="signup-email">Email address</label>
                        <input type="email" class="inputs" name="email" id="signup-email"
                               value="{{ old('email') }}" placeholder="you@email.com" required autocomplete="email">
                    </div>
                    <div class="custom-password">
                        <label for="signup-password">Password</label>
                        <input type="password" class="inputs" name="password" id="signup-password"
                               placeholder="••••••••" required autocomplete="new-password" minlength="8">
                    </div>
                    <div class="custom-password">
                        <label for="signup-confirm">Confirm password</label>
                        <input type="password" class="inputs" name="password_confirmation" id="signup-confirm"
                               placeholder="••••••••" required autocomplete="new-password">
                    </div>
                    <div class="submit">
                        <button type="submit">Create Account</button>
                    </div>
                </form>

                <div class="last-text">
                    <p>Already have an account? <a href="#" data-switch-to="login">Sign in</a></p>
                    <p id="workerVerifyNote" style="color:#9CA3AF;font-size:12px;margin-top:6px;display:none;">
                        Workers require admin verification before accessing the platform.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Session values for JS --}}
<script>
window.__hbSession = {
    authModal:  {!! json_encode(session('auth_modal')) !!},
    successMsg: {!! json_encode(session('success')) !!}
};
</script>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ── Modal helpers ─────────────────────────────────────────────────────── */
    const roleInput     = document.getElementById('signup-role');
    const roleIndicator = document.getElementById('signupRoleIndicator');
    const roleText      = document.getElementById('signupRoleText');
    const workerNote    = document.getElementById('workerVerifyNote');

    function getOrCreateModal(id) {
        const el = document.getElementById(id);
        if (!el) return null;
        return bootstrap.Modal.getOrCreateInstance(el);
    }

    function openModal(id) {
        const modal = getOrCreateModal(id);
        if (modal) modal.show();
    }

    function switchModal(fromId, toId, role) {
        const fromEl  = document.getElementById(fromId);
        const toModal = getOrCreateModal(toId);
        if (!fromEl || !toModal) return;

        const fromModal = bootstrap.Modal.getInstance(fromEl);
        if (role && roleInput) setSignupRole(role);

        if (fromModal) {
            fromEl.addEventListener('hidden.bs.modal', function handler() {
                fromEl.removeEventListener('hidden.bs.modal', handler);
                toModal.show();
            });
            fromModal.hide();
        } else {
            toModal.show();
        }
    }

    function setSignupRole(role) {
        if (!roleInput) return;
        roleInput.value = role;
        if (roleIndicator) {
            const label = role === 'worker' ? 'Worker' : 'Client';
            roleText.innerHTML = 'Signing up as: <strong>' + label + '</strong>';
            roleIndicator.className = 'lp-role-indicator lp-role-' + role;
        }
        if (workerNote) workerNote.style.display = role === 'worker' ? 'block' : 'none';
    }

    /* ── data-switch-to ────────────────────────────────────────────────────── */
    document.addEventListener('click', function(e) {
        const el = e.target.closest('[data-switch-to]');
        if (!el) return;
        e.preventDefault();

        const targetId  = el.dataset.switchTo;
        const role      = el.dataset.role || null;
        const fromModal = el.closest('.modal');

        if (fromModal) {
            switchModal(fromModal.id, targetId, role);
        } else {
            if (role) setSignupRole(role);
            openModal(targetId);
        }
    });

    /* ── Become a Worker buttons ───────────────────────────────────────────── */
    function becomeWorker() {
        setSignupRole('worker');
        openModal('signup');
    }

    ['navBecomeWorker','mobileBecomeWorker','heroBecomeWorker','ctaBecomeWorker','footerBecomeWorker']
        .forEach(function(id) {
            const el = document.getElementById(id);
            if (el) el.addEventListener('click', becomeWorker);
        });

    /* ── Navbar scroll ─────────────────────────────────────────────────────── */
    const lpNav = document.getElementById('lpNav');
    window.addEventListener('scroll', function () {
        lpNav.classList.toggle('scrolled', window.scrollY > 20);
    }, { passive: true });

    /* ── Mobile hamburger ──────────────────────────────────────────────────── */
    const hamburger  = document.getElementById('lpHamburger');
    const mobileMenu = document.getElementById('lpMobileMenu');

    if (hamburger) {
        hamburger.addEventListener('click', function () {
            const isOpen = mobileMenu.classList.toggle('open');
            hamburger.classList.toggle('open', isOpen);
        });
        mobileMenu.querySelectorAll('a, button').forEach(function (el) {
            el.addEventListener('click', function () {
                mobileMenu.classList.remove('open');
                hamburger.classList.remove('open');
            });
        });
    }

    /* ── Hero search → scroll + filter services ───────────────────────────── */
    const heroSearch = document.getElementById('hero-search-input');
    const heroBtn    = document.getElementById('hero-search-btn');

    function heroSearchAction() {
        const term = (heroSearch ? heroSearch.value.trim().toLowerCase() : '');
        const popularSection = document.getElementById('popular-section');
        if (popularSection) {
            popularSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        if (term) {
            setTimeout(function() {
                const allCards = document.querySelectorAll('[data-cat-id]');
                const allChips = document.querySelectorAll('[data-cat-filter]');
                allChips.forEach(c => c.classList.remove('active'));
                const allChip = document.querySelector('[data-cat-filter="all"]');
                if (allChip) allChip.classList.add('active');
                let visible = 0;
                allCards.forEach(function(card) {
                    const title    = (card.querySelector('.lp-sc-title')?.textContent  || '').toLowerCase();
                    const worker   = (card.querySelector('.lp-sc-worker-name')?.textContent || '').toLowerCase();
                    const category = (card.querySelector('.lp-sc-cat-badge')?.textContent  || '').toLowerCase();
                    const matches  = title.includes(term) || worker.includes(term) || category.includes(term);
                    card.classList.toggle('lp-hidden', !matches);
                    if (matches) visible++;
                });
                const filterEmpty = document.getElementById('lpFilterEmpty');
                if (filterEmpty) filterEmpty.style.display = visible === 0 ? 'flex' : 'none';
            }, 400);
        }
    }

    if (heroSearch) {
        heroSearch.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') { e.preventDefault(); heroSearchAction(); }
        });
    }
    if (heroBtn) heroBtn.addEventListener('click', heroSearchAction);

    /* ── Live category filter ──────────────────────────────────────────────── */
    const filterChips  = document.querySelectorAll('[data-cat-filter]');
    const serviceCards = document.querySelectorAll('[data-cat-id]');
    const filterEmpty  = document.getElementById('lpFilterEmpty');
    const filterReset  = document.getElementById('lpFilterReset');

    function applyFilter(filter) {
        let visible = 0;
        filterChips.forEach(c => c.classList.toggle('active', c.dataset.catFilter === filter));
        serviceCards.forEach(function(card) {
            const matches = filter === 'all' || String(card.dataset.catId) === String(filter);
            card.classList.toggle('lp-hidden', !matches);
            if (matches) visible++;
        });
        if (filterEmpty) filterEmpty.style.display = visible === 0 ? 'flex' : 'none';
    }

    filterChips.forEach(function(chip) {
        chip.addEventListener('click', function () { applyFilter(this.dataset.catFilter); });
    });
    if (filterReset) filterReset.addEventListener('click', function() { applyFilter('all'); });

    /* ── Auto-open modal from session ──────────────────────────────────────── */
    if (window.__hbSession && window.__hbSession.authModal) {
        openModal(window.__hbSession.authModal);
    }

    if (window.__hbSession && window.__hbSession.successMsg) {
        const t = document.createElement('div');
        t.className = 'lp-toast';
        t.textContent = window.__hbSession.successMsg;
        document.body.appendChild(t);
        setTimeout(function() { t.classList.add('show'); }, 10);
        setTimeout(function() {
            t.classList.remove('show');
            setTimeout(function() { t.remove(); }, 400);
        }, 3500);
    }

});

/* ── Password visibility toggle (global) ──────────────────────────────────── */
function togglePw(inputId, btn) {
    const input = document.getElementById(inputId);
    if (!input) return;
    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    const open   = btn.querySelector('.lp-eye-open');
    const closed = btn.querySelector('.lp-eye-closed');
    if (open)   open.style.display   = isHidden ? 'none'  : '';
    if (closed) closed.style.display = isHidden ? ''      : 'none';
}
</script>
@endpush
