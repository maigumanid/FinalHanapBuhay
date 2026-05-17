@extends('layouts.admin')

@section('title', 'Admin Profile — HanapBuhay')

@push('styles')
<style>
.ap-page { padding: 32px 36px 56px; max-width: 900px; }

.ap-header {
    margin-bottom: 28px;
}
.ap-header h1 { font-size: 1.5rem; font-weight: 800; color: #111827; margin: 0 0 4px; }
.ap-header p  { font-size: 0.88rem; color: #6B7280; margin: 0; }

/* ── Profile card ───────────────────────────────────────────────────────── */
.ap-card {
    background: #fff;
    border: 1px solid #E5E7EB;
    border-radius: 16px;
    overflow: hidden;
    margin-bottom: 20px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.04);
}

.ap-card-header {
    padding: 20px 24px 16px;
    border-bottom: 1px solid #F3F4F6;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}
.ap-card-title {
    font-size: 0.95rem;
    font-weight: 700;
    color: #111827;
    margin: 0;
}
.ap-card-sub {
    font-size: 0.8rem;
    color: #9CA3AF;
    margin: 2px 0 0;
}

/* ── Avatar row ─────────────────────────────────────────────────────────── */
.ap-avatar-row {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 20px 24px;
    border-bottom: 1px solid #F9FAFB;
}
.ap-avatar {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    flex-shrink: 0;
    overflow: hidden;
    background: linear-gradient(135deg,#00ADB5,#0097A7);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    font-weight: 800;
    color: #fff;
    letter-spacing: -1px;
}
.ap-avatar img { width: 100%; height: 100%; object-fit: cover; }
.ap-avatar-info h3 {
    font-size: 1.05rem;
    font-weight: 700;
    color: #111827;
    margin: 0 0 3px;
}
.ap-avatar-info p {
    font-size: 0.82rem;
    color: #6B7280;
    margin: 0 0 10px;
}
.ap-role-chip {
    display: inline-block;
    padding: 3px 12px;
    background: rgba(0,173,181,0.1);
    color: #00ADB5;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .5px;
}

/* ── Form body ──────────────────────────────────────────────────────────── */
.ap-form-body { padding: 20px 24px; }
.ap-field { margin-bottom: 16px; }
.ap-field:last-child { margin-bottom: 0; }
.ap-label {
    display: block;
    font-size: 0.8rem;
    font-weight: 600;
    color: #374151;
    margin-bottom: 6px;
}
.ap-opt { font-weight: 400; color: #9CA3AF; font-size: 0.75rem; }
.ap-input {
    width: 100%;
    padding: 9px 14px;
    border: 1.5px solid #E5E7EB;
    border-radius: 9px;
    font-size: 0.875rem;
    font-family: 'Poppins', sans-serif;
    color: #111827;
    background: #fff;
    transition: border-color .15s, box-shadow .15s;
    outline: none;
}
.ap-input:focus {
    border-color: #00ADB5;
    box-shadow: 0 0 0 3px rgba(0,173,181,0.1);
}
.ap-input[readonly] {
    background: #F9FAFB;
    color: #6B7280;
    cursor: not-allowed;
}
.ap-input-hint {
    font-size: 0.75rem;
    color: #9CA3AF;
    margin: 4px 0 0;
}

/* 2-col grid */
.ap-grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

/* ── Card footer (save button) ─────────────────────────────────────────── */
.ap-card-footer {
    padding: 14px 24px;
    border-top: 1px solid #F3F4F6;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    background: #FAFAFA;
}
.ap-btn-primary {
    padding: 9px 22px;
    background: #00ADB5;
    color: #fff;
    border: none;
    border-radius: 9px;
    font-size: 0.85rem;
    font-weight: 600;
    font-family: 'Poppins', sans-serif;
    cursor: pointer;
    transition: background .15s, box-shadow .15s, transform .1s;
}
.ap-btn-primary:hover {
    background: #009aa2;
    box-shadow: 0 4px 14px rgba(0,173,181,0.32);
    transform: translateY(-1px);
}
.ap-btn-primary:active { transform: translateY(0); }

/* ── Alert ──────────────────────────────────────────────────────────────── */
.ap-alert {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 11px 16px;
    border-radius: 10px;
    font-size: 0.85rem;
    margin-bottom: 20px;
}
.ap-alert-success { background: #D1FAE5; color: #065F46; border: 1px solid #A7F3D0; }
.ap-alert-error   { background: #FEE2E2; color: #991B1B; border: 1px solid #FECACA; }

/* ── Account info strip ─────────────────────────────────────────────────── */
.ap-info-strip {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 0;
    border-bottom: 1px solid #F3F4F6;
}
.ap-info-item {
    padding: 16px 24px;
    border-right: 1px solid #F3F4F6;
}
.ap-info-item:last-child { border-right: none; }
.ap-info-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .6px; color: #9CA3AF; margin: 0 0 4px; }
.ap-info-val   { font-size: 0.9rem; font-weight: 600; color: #111827; margin: 0; }

@media (max-width: 640px) {
    .ap-page { padding: 20px 16px 40px; }
    .ap-grid-2 { grid-template-columns: 1fr; }
    .ap-info-strip { grid-template-columns: 1fr; }
    .ap-info-item { border-right: none; border-bottom: 1px solid #F3F4F6; }
    .ap-info-item:last-child { border-bottom: none; }
}
</style>
@endpush

@section('content')
<div class="ap-page">

    <div class="ap-header">
        <h1>Admin Profile</h1>
        <p>Manage your account information and credentials.</p>
    </div>

    @if(session('success'))
        <div class="ap-alert ap-alert-success">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- ── Profile Info Card ─────────────────────────────────────────────── --}}
    <div class="ap-card">
        <div class="ap-card-header">
            <div>
                <p class="ap-card-title">Profile Information</p>
                <p class="ap-card-sub">Update your display name and profile photo.</p>
            </div>
        </div>

        {{-- Avatar display --}}
        <div class="ap-avatar-row">
            <div class="ap-avatar">
                @if($admin->profile_photo)
                    <img src="{{ asset('storage/' . $admin->profile_photo) }}" alt="{{ $admin->name }}">
                @else
                    {{ strtoupper(substr($admin->name, 0, 1)) }}
                @endif
            </div>
            <div class="ap-avatar-info">
                <h3>{{ $admin->name }}</h3>
                <p>{{ $admin->email }}</p>
                <span class="ap-role-chip">Administrator</span>
            </div>
        </div>

        {{-- Account info strip --}}
        <div class="ap-info-strip">
            <div class="ap-info-item">
                <p class="ap-info-label">Role</p>
                <p class="ap-info-val">Administrator</p>
            </div>
            <div class="ap-info-item">
                <p class="ap-info-label">Status</p>
                <p class="ap-info-val">{{ ucfirst($admin->status) }}</p>
            </div>
            <div class="ap-info-item">
                <p class="ap-info-label">Member Since</p>
                <p class="ap-info-val">{{ $admin->created_at->format('F j, Y') }}</p>
            </div>
        </div>

        {{-- Edit form --}}
        <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
            @csrf
            <div class="ap-form-body">
                <div class="ap-field">
                    <label class="ap-label" for="ap-photo">Profile Photo <span class="ap-opt">(optional)</span></label>
                    <input type="file" name="profile_photo" id="ap-photo" class="ap-input" accept="image/*">
                    <p class="ap-input-hint">JPG or PNG, max 2MB</p>
                </div>
                <div class="ap-field">
                    <label class="ap-label" for="ap-name">Full Name</label>
                    <input type="text" name="name" id="ap-name" class="ap-input"
                           value="{{ old('name', $admin->name) }}" required>
                </div>
                <div class="ap-field">
                    <label class="ap-label">Email Address</label>
                    <input type="email" class="ap-input" value="{{ $admin->email }}" readonly>
                    <p class="ap-input-hint">Email cannot be changed.</p>
                </div>
            </div>
            <div class="ap-card-footer">
                <button type="submit" class="ap-btn-primary">Save Changes</button>
            </div>
        </form>
    </div>

    {{-- ── Change Password Card ─────────────────────────────────────────── --}}
    <div class="ap-card">
        <div class="ap-card-header">
            <div>
                <p class="ap-card-title">Change Password</p>
                <p class="ap-card-sub">Choose a strong password — minimum 8 characters.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.profile.password') }}">
            @csrf
            <div class="ap-form-body">
                <div class="ap-grid-2">
                    <div class="ap-field">
                        <label class="ap-label" for="ap-pw">New Password</label>
                        <input type="password" name="password" id="ap-pw" class="ap-input"
                               placeholder="Min. 8 characters" required minlength="8">
                    </div>
                    <div class="ap-field">
                        <label class="ap-label" for="ap-pw-confirm">Confirm Password</label>
                        <input type="password" name="password_confirmation" id="ap-pw-confirm"
                               class="ap-input" placeholder="Re-enter password" required>
                    </div>
                </div>
            </div>
            <div class="ap-card-footer">
                <button type="submit" class="ap-btn-primary">Change Password</button>
            </div>
        </form>
    </div>

</div>
@endsection
