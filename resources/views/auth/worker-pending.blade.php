@extends('layouts.app')

@section('title', 'Application Submitted — HanapBuhay')

@push('styles')
<style>
body { background: #F1F5F9; font-family: 'Poppins', sans-serif; }
.pending-wrap {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
}
.pending-card {
    background: #fff;
    border-radius: 20px;
    padding: 48px 40px;
    max-width: 520px;
    width: 100%;
    text-align: center;
    box-shadow: 0 8px 32px rgba(0,0,0,.08);
}
.pending-icon {
    width: 80px; height: 80px;
    border-radius: 50%;
    background: linear-gradient(135deg, #00ADB5, #009aa2);
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 24px;
}
.pending-icon svg { width: 40px; height: 40px; stroke: #fff; }
.pending-card h1 { font-size: 1.5rem; font-weight: 700; color: #111827; margin-bottom: 12px; }
.pending-card p  { font-size: 0.9rem; color: #6B7280; line-height: 1.7; margin-bottom: 16px; }
.pending-steps {
    background: #F1F5F9;
    border-radius: 12px;
    padding: 20px;
    margin: 24px 0;
    text-align: left;
}
.pending-step-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 8px 0;
    font-size: 0.85rem;
    color: #374151;
}
.pending-step-item:not(:last-child) {
    border-bottom: 1px solid #E5E7EB;
}
.pending-dot {
    width: 28px; height: 28px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    font-size: 0.75rem;
    font-weight: 700;
}
.pending-dot.done  { background: #10B981; color: #fff; }
.pending-dot.now   { background: #F59E0B; color: #fff; }
.pending-dot.next  { background: #E5E7EB; color: #9CA3AF; }
.pending-btn-logout {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 28px;
    border-radius: 10px;
    font-family: 'Poppins', sans-serif;
    font-size: 0.88rem;
    font-weight: 600;
    cursor: pointer;
    border: 1.5px solid #E5E7EB;
    background: transparent;
    color: #6B7280;
    transition: all .2s;
    margin-top: 8px;
}
.pending-btn-logout:hover { border-color: #EF4444; color: #EF4444; }
.pending-btn-logout svg { width: 16px; height: 16px; stroke: currentColor; }

.success-banner {
    background: #F0FDF4;
    border: 1px solid #BBF7D0;
    border-radius: 10px;
    padding: 12px 16px;
    color: #065F46;
    font-size: 0.83rem;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.success-banner svg { width: 18px; height: 18px; stroke: #10B981; flex-shrink: 0; }
</style>
@endpush

@section('body')
<div class="pending-wrap">
    <div class="pending-card">

        @if(session('success'))
            <div class="success-banner">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        <div class="pending-icon">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
        </div>

        <h1>Application Under Review</h1>
        <p>Hi <strong>{{ auth()->user()->name }}</strong>! Your worker application has been submitted and is currently being reviewed by our admin team.</p>
        <p>Most applications are reviewed within <strong>24 hours</strong>.</p>

        <div class="pending-steps">
            <div class="pending-step-item">
                <div class="pending-dot done">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" style="width:14px;height:14px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <span>Account created</span>
            </div>
            <div class="pending-step-item">
                <div class="pending-dot done">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" style="width:14px;height:14px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <span>Verification details submitted</span>
            </div>
            <div class="pending-step-item">
                <div class="pending-dot now">⏳</div>
                <span>Admin review in progress — <em style="color:#F59E0B;">usually within 24 hrs</em></span>
            </div>
            <div class="pending-step-item">
                <div class="pending-dot next">4</div>
                <span>Get approved and start accepting bookings</span>
            </div>
        </div>

        <p style="font-size:.8rem;">You'll receive a notification once your account is approved. You can sign back in at any time to check your status.</p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="pending-btn-logout">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                Sign Out
            </button>
        </form>
    </div>
</div>
@endsection
