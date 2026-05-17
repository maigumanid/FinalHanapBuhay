@extends('layouts.app')

@section('title', 'Complete Your Worker Profile — HanapBuhay')

@push('styles')
<style>
:root {
    --hb-primary: #00ADB5;
    --hb-primary-dark: #009aa2;
    --hb-dark: #111827;
    --hb-body: #374151;
    --hb-muted: #6B7280;
    --hb-bg: #F1F5F9;
    --hb-border: #E5E7EB;
    --hb-sidebar: #0F1924;
}

* { box-sizing: border-box; margin: 0; padding: 0; }
body { background: var(--hb-bg); font-family: 'Poppins', sans-serif; }

/* ── Top bar ── */
.cp-topbar {
    background: var(--hb-sidebar);
    padding: 16px 24px;
    display: flex;
    align-items: center;
    gap: 12px;
}
.cp-topbar-logo {
    display: flex; align-items: center; gap: 10px; text-decoration: none;
}
.cp-topbar-logo img { height: 32px; }
.cp-topbar-logo span { color: #fff; font-weight: 700; font-size: 1.1rem; }
.cp-topbar-logo .brand-accent { color: var(--hb-primary); }

/* ── Layout ── */
.cp-wrapper {
    max-width: 860px;
    margin: 40px auto;
    padding: 0 20px 80px;
}

/* ── Hero header ── */
.cp-hero {
    background: linear-gradient(135deg, var(--hb-primary) 0%, var(--hb-primary-dark) 100%);
    border-radius: 16px;
    padding: 36px 40px;
    color: #fff;
    margin-bottom: 32px;
    position: relative;
    overflow: hidden;
}
.cp-hero::after {
    content: '';
    position: absolute;
    right: -60px; top: -60px;
    width: 220px; height: 220px;
    background: rgba(255,255,255,0.07);
    border-radius: 50%;
}
.cp-hero h1 { font-size: 1.75rem; font-weight: 700; margin-bottom: 8px; }
.cp-hero p  { font-size: 0.95rem; opacity: .85; max-width: 520px; }

/* ── Progress steps ── */
.cp-steps {
    display: flex;
    align-items: center;
    gap: 0;
    margin-bottom: 32px;
}
.cp-step {
    display: flex;
    align-items: center;
    gap: 8px;
    flex: 1;
    position: relative;
}
.cp-step::after {
    content: '';
    flex: 1;
    height: 2px;
    background: var(--hb-border);
    margin: 0 4px;
}
.cp-step:last-child::after { display: none; }
.cp-step-num {
    width: 32px; height: 32px;
    border-radius: 50%;
    background: var(--hb-border);
    color: var(--hb-muted);
    font-weight: 600;
    font-size: 0.85rem;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    transition: all .3s;
}
.cp-step.active .cp-step-num  { background: var(--hb-primary); color: #fff; }
.cp-step.done   .cp-step-num  { background: #10B981; color: #fff; }
.cp-step-label { font-size: 0.78rem; color: var(--hb-muted); font-weight: 500; white-space: nowrap; }
.cp-step.active .cp-step-label { color: var(--hb-primary); }

/* ── Cards ── */
.cp-card {
    background: #fff;
    border-radius: 14px;
    padding: 28px 32px;
    margin-bottom: 20px;
    border: 1px solid var(--hb-border);
    box-shadow: 0 1px 4px rgba(0,0,0,.05);
}
.cp-card-title {
    font-size: 1rem;
    font-weight: 700;
    color: var(--hb-dark);
    margin-bottom: 4px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.cp-card-icon {
    width: 36px; height: 36px;
    border-radius: 8px;
    background: rgba(0,173,181,.1);
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.cp-card-icon svg { width: 18px; height: 18px; stroke: var(--hb-primary); }
.cp-card-subtitle {
    font-size: 0.82rem;
    color: var(--hb-muted);
    margin-bottom: 24px;
    padding-left: 46px;
}

/* ── Form grid ── */
.cp-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.cp-grid-3 { grid-template-columns: 1fr 1fr 1fr; }
.cp-span2 { grid-column: span 2; }
.cp-span3 { grid-column: span 3; }

/* ── Form fields ── */
.cp-field { display: flex; flex-direction: column; gap: 5px; }
.cp-field label {
    font-size: 0.82rem;
    font-weight: 600;
    color: var(--hb-dark);
}
.cp-field .req { color: #EF4444; margin-left: 2px; }
.cp-field input,
.cp-field select,
.cp-field textarea {
    padding: 10px 14px;
    border: 1.5px solid var(--hb-border);
    border-radius: 8px;
    font-size: 0.9rem;
    color: var(--hb-dark);
    font-family: 'Poppins', sans-serif;
    transition: border-color .2s;
    background: #fff;
}
.cp-field input:focus,
.cp-field select:focus,
.cp-field textarea:focus {
    outline: none;
    border-color: var(--hb-primary);
    box-shadow: 0 0 0 3px rgba(0,173,181,.1);
}
.cp-field textarea { resize: vertical; min-height: 100px; }
.cp-field .hint  {
    font-size: 0.75rem;
    color: var(--hb-muted);
}
.cp-field .error {
    font-size: 0.75rem;
    color: #EF4444;
}

/* ── Upload zone ── */
.cp-upload-zone {
    border: 2px dashed var(--hb-border);
    border-radius: 10px;
    padding: 24px;
    text-align: center;
    cursor: pointer;
    transition: border-color .2s, background .2s;
    position: relative;
}
.cp-upload-zone:hover, .cp-upload-zone.dragover {
    border-color: var(--hb-primary);
    background: rgba(0,173,181,.03);
}
.cp-upload-zone input[type="file"] {
    position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%;
}
.cp-upload-icon {
    width: 40px; height: 40px;
    border-radius: 50%;
    background: rgba(0,173,181,.1);
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 10px;
}
.cp-upload-icon svg { width: 20px; height: 20px; stroke: var(--hb-primary); }
.cp-upload-title { font-size: 0.88rem; font-weight: 600; color: var(--hb-dark); margin-bottom: 4px; }
.cp-upload-sub { font-size: 0.78rem; color: var(--hb-muted); }
.cp-upload-preview {
    display: none;
    align-items: center;
    gap: 10px;
    margin-top: 10px;
    padding: 8px 12px;
    background: #F0FDF4;
    border-radius: 6px;
    font-size: 0.8rem;
    color: #065F46;
}
.cp-upload-preview.show { display: flex; }
.cp-upload-preview svg { width: 16px; height: 16px; stroke: #10B981; flex-shrink: 0; }

/* ── Photo avatar ── */
.cp-avatar-row {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 4px;
}
.cp-avatar-preview {
    width: 72px; height: 72px;
    border-radius: 50%;
    background: #E5E7EB;
    display: flex; align-items: center; justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
    border: 2px solid var(--hb-border);
}
.cp-avatar-preview img { width: 100%; height: 100%; object-fit: cover; }
.cp-avatar-preview svg { width: 32px; height: 32px; stroke: var(--hb-muted); }
.cp-avatar-info { flex: 1; }
.cp-avatar-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    border: 1.5px solid var(--hb-primary);
    border-radius: 8px;
    color: var(--hb-primary);
    font-size: 0.82rem;
    font-weight: 600;
    cursor: pointer;
    transition: all .2s;
    background: transparent;
    position: relative;
    overflow: hidden;
}
.cp-avatar-btn input { position: absolute; inset: 0; opacity: 0; cursor: pointer; }
.cp-avatar-btn:hover { background: rgba(0,173,181,.07); }
.cp-avatar-btn svg { width: 14px; height: 14px; stroke: var(--hb-primary); }

/* ── Info alert ── */
.cp-info-box {
    background: #EFF6FF;
    border: 1px solid #BFDBFE;
    border-radius: 10px;
    padding: 14px 16px;
    display: flex;
    gap: 12px;
    align-items: flex-start;
    margin-bottom: 24px;
    font-size: 0.83rem;
    color: #1E40AF;
}
.cp-info-box svg { width: 18px; height: 18px; stroke: #3B82F6; flex-shrink: 0; margin-top: 1px; }

/* ── Submit row ── */
.cp-submit-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    padding-top: 8px;
}
.cp-btn-submit {
    padding: 13px 36px;
    background: var(--hb-primary);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 0.95rem;
    font-weight: 600;
    cursor: pointer;
    font-family: 'Poppins', sans-serif;
    transition: background .2s, transform .15s;
    display: flex;
    align-items: center;
    gap: 8px;
}
.cp-btn-submit:hover { background: var(--hb-primary-dark); transform: translateY(-1px); }
.cp-btn-submit:active { transform: translateY(0); }
.cp-btn-submit svg { width: 18px; height: 18px; stroke: #fff; }
.cp-save-note { font-size: 0.8rem; color: var(--hb-muted); display: flex; align-items: center; gap: 6px; }
.cp-save-note svg { width: 14px; height: 14px; stroke: var(--hb-muted); }

/* ── Alert ── */
.cp-alert {
    border-radius: 10px;
    padding: 14px 16px;
    margin-bottom: 24px;
    font-size: 0.85rem;
}
.cp-alert-error {
    background: #FEF2F2;
    border: 1px solid #FECACA;
    color: #B91C1C;
}

@media (max-width: 640px) {
    .cp-card { padding: 20px 18px; }
    .cp-grid { grid-template-columns: 1fr; }
    .cp-grid-3 { grid-template-columns: 1fr; }
    .cp-span2, .cp-span3 { grid-column: span 1; }
    .cp-hero { padding: 24px 20px; }
    .cp-hero h1 { font-size: 1.35rem; }
    .cp-steps { display: none; }
}
</style>
@endpush

@section('body')
{{-- Top bar --}}
<div class="cp-topbar">
    <a href="{{ route('home') }}" class="cp-topbar-logo">
        <img src="{{ asset('images/logogogo.png') }}" alt="HanapBuhay">
        <span><span class="brand-accent">Hanap</span>Buhay</span>
    </a>
</div>

<div class="cp-wrapper">

    {{-- Hero --}}
    <div class="cp-hero">
        <h1>Complete Your Worker Profile</h1>
        <p>Help us verify your identity and skills. This information stays private and is only used for account review. Most workers are approved within 24 hours.</p>
    </div>

    {{-- Steps --}}
    <div class="cp-steps">
        <div class="cp-step done">
            <div class="cp-step-num">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="width:14px;height:14px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <span class="cp-step-label">Account Created</span>
        </div>
        <div class="cp-step active">
            <div class="cp-step-num">2</div>
            <span class="cp-step-label">Verification Details</span>
        </div>
        <div class="cp-step">
            <div class="cp-step-num">3</div>
            <span class="cp-step-label">Under Review</span>
        </div>
        <div class="cp-step">
            <div class="cp-step-num">4</div>
            <span class="cp-step-label">Start Working</span>
        </div>
    </div>

    {{-- Validation errors --}}
    @if ($errors->any())
        <div class="cp-alert cp-alert-error">
            <strong>Please fix the following:</strong>
            <ul style="margin:6px 0 0 16px; line-height:1.7;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('worker.complete-profile.store') }}" enctype="multipart/form-data">
        @csrf

        {{-- ═══════════════ SECTION 1: Personal Info ═══════════════ --}}
        <div class="cp-card">
            <div class="cp-card-title">
                <div class="cp-card-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                Personal Information
            </div>
            <p class="cp-card-subtitle">Your full legal name and contact details</p>

            {{-- Profile photo --}}
            <div style="margin-bottom:24px;">
                <label style="font-size:.82rem;font-weight:600;color:var(--hb-dark);display:block;margin-bottom:8px;">
                    Profile Photo <span style="color:var(--hb-muted);font-weight:400;">(optional)</span>
                </label>
                <div class="cp-avatar-row">
                    <div class="cp-avatar-preview" id="avatarPreviewWrap">
                        @if($worker->profile_photo)
                            <img src="{{ Storage::url($worker->profile_photo) }}" id="avatarImg" alt="">
                        @else
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" id="avatarPlaceholder">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        @endif
                    </div>
                    <div class="cp-avatar-info">
                        <label class="cp-avatar-btn">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Upload Photo
                            <input type="file" name="profile_photo" accept="image/*" id="profilePhotoInput">
                        </label>
                        <p style="font-size:.75rem;color:var(--hb-muted);margin-top:6px;">JPG or PNG, max 2 MB. Square photos look best.</p>
                    </div>
                </div>
            </div>

            <div class="cp-grid">
                <div class="cp-field cp-span2">
                    <label>Full Legal Name <span class="req">*</span></label>
                    <input type="text" name="full_name" value="{{ old('full_name') }}"
                           placeholder="e.g. Juan Dela Cruz" required>
                    @error('full_name')<span class="error">{{ $message }}</span>@enderror
                </div>
                <div class="cp-field">
                    <label>Phone Number <span class="req">*</span></label>
                    <input type="tel" name="phone" value="{{ old('phone') }}"
                           placeholder="+63 9XX XXX XXXX" required>
                    @error('phone')<span class="error">{{ $message }}</span>@enderror
                </div>
                <div class="cp-field">
                    <label>City <span class="req">*</span></label>
                    <input type="text" name="city" value="{{ old('city', 'Tagum City') }}"
                           placeholder="e.g. Tagum City" required>
                    @error('city')<span class="error">{{ $message }}</span>@enderror
                </div>
                <div class="cp-field">
                    <label>Barangay <span class="req">*</span></label>
                    <input type="text" name="barangay" value="{{ old('barangay') }}"
                           placeholder="e.g. Magugpo East" required>
                    @error('barangay')<span class="error">{{ $message }}</span>@enderror
                </div>
                <div class="cp-field">
                    <label>Street Address <span class="req">*</span></label>
                    <input type="text" name="address" value="{{ old('address') }}"
                           placeholder="House/Lot/Block No. and Street" required>
                    @error('address')<span class="error">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        {{-- ═══════════════ SECTION 2: Professional Details ═══════════════ --}}
        <div class="cp-card">
            <div class="cp-card-title">
                <div class="cp-card-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                Professional Details
            </div>
            <p class="cp-card-subtitle">Tell clients about your skills and experience</p>

            <div class="cp-grid">
                <div class="cp-field">
                    <label>Service Specialization <span class="req">*</span></label>
                    <select name="category_id" required>
                        <option value="">Select a category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')<span class="error">{{ $message }}</span>@enderror
                </div>
                <div class="cp-field">
                    <label>Years of Experience <span class="req">*</span></label>
                    <select name="years_of_experience" required>
                        <option value="">Select</option>
                        <option value="0" {{ old('years_of_experience') == '0' ? 'selected' : '' }}>Less than 1 year</option>
                        @foreach(range(1, 30) as $yr)
                            <option value="{{ $yr }}" {{ old('years_of_experience') == $yr ? 'selected' : '' }}>{{ $yr }} year{{ $yr > 1 ? 's' : '' }}</option>
                        @endforeach
                    </select>
                    @error('years_of_experience')<span class="error">{{ $message }}</span>@enderror
                </div>
                <div class="cp-field cp-span2">
                    <label>About Yourself / Bio <span class="req">*</span></label>
                    <textarea name="bio" placeholder="Describe your skills, what services you offer, and why clients should hire you. Be specific and professional. (Minimum 30 characters)" required>{{ old('bio') }}</textarea>
                    <span class="hint">Minimum 30 characters · Maximum 1,000 characters</span>
                    @error('bio')<span class="error">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        {{-- ═══════════════ SECTION 3: Government ID ═══════════════ --}}
        <div class="cp-card">
            <div class="cp-card-title">
                <div class="cp-card-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                    </svg>
                </div>
                Government ID Verification
            </div>
            <p class="cp-card-subtitle">Required to verify your identity. Your ID is kept secure and private.</p>

            <div class="cp-info-box">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>We accept National ID, Driver's License, Passport, PhilHealth, SSS, UMID, Voter's ID, or PRC License. Your ID will only be viewed by our admin team.</span>
            </div>

            <div class="cp-grid">
                <div class="cp-field">
                    <label>ID Type <span class="req">*</span></label>
                    <select name="gov_id_type" required>
                        <option value="">Select ID type</option>
                        @foreach(['National ID','Driver\'s License','Passport','PhilHealth ID','SSS Card','UMID','Voter\'s ID','PRC License','Postal ID','Senior Citizen ID'] as $idType)
                            <option value="{{ $idType }}" {{ old('gov_id_type') == $idType ? 'selected' : '' }}>{{ $idType }}</option>
                        @endforeach
                    </select>
                    @error('gov_id_type')<span class="error">{{ $message }}</span>@enderror
                </div>
                <div class="cp-field">
                    <label>ID Number <span class="req">*</span></label>
                    <input type="text" name="gov_id_number" value="{{ old('gov_id_number') }}"
                           placeholder="Enter your ID number" required>
                    @error('gov_id_number')<span class="error">{{ $message }}</span>@enderror
                </div>
                <div class="cp-field cp-span2">
                    <label>Upload Government ID <span class="req">*</span></label>
                    <div class="cp-upload-zone" id="govIdZone">
                        <input type="file" name="gov_id_upload" id="govIdInput" accept="image/*,.pdf" required>
                        <div class="cp-upload-icon">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                        </div>
                        <div class="cp-upload-title">Click to upload or drag & drop</div>
                        <div class="cp-upload-sub">JPG, PNG, or PDF · Max 5 MB</div>
                    </div>
                    <div class="cp-upload-preview" id="govIdPreview">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span id="govIdPreviewName">File selected</span>
                    </div>
                    @error('gov_id_upload')<span class="error">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        {{-- ═══════════════ SECTION 4: Credentials & Portfolio ═══════════════ --}}
        <div class="cp-card">
            <div class="cp-card-title">
                <div class="cp-card-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                </div>
                Credentials & Portfolio
                <span style="margin-left:4px;font-size:.75rem;font-weight:400;color:var(--hb-muted);">(Optional but recommended)</span>
            </div>
            <p class="cp-card-subtitle">Certificates, diplomas, or work samples strengthen your profile</p>

            <div class="cp-grid">
                <div class="cp-field cp-span2">
                    <label>Proof of Skills / Certificate</label>
                    <div class="cp-upload-zone" id="credZone">
                        <input type="file" name="credential_upload" id="credInput" accept="image/*,.pdf">
                        <div class="cp-upload-icon">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                        </div>
                        <div class="cp-upload-title">Upload certificate or diploma</div>
                        <div class="cp-upload-sub">JPG, PNG, or PDF · Max 5 MB</div>
                    </div>
                    <div class="cp-upload-preview" id="credPreview">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span id="credPreviewName">File selected</span>
                    </div>
                    @error('credential_upload')<span class="error">{{ $message }}</span>@enderror
                </div>
                <div class="cp-field cp-span2">
                    <label>Portfolio / Sample Work Photos</label>
                    <div class="cp-upload-zone" id="portfolioZone">
                        <input type="file" name="portfolio_images[]" id="portfolioInput" accept="image/*" multiple>
                        <div class="cp-upload-icon">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="cp-upload-title">Upload up to 3 sample photos</div>
                        <div class="cp-upload-sub">JPG or PNG · Max 4 MB each</div>
                    </div>
                    <div class="cp-upload-preview" id="portfolioPreview">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span id="portfolioPreviewName">Files selected</span>
                    </div>
                    @error('portfolio_images.*')<span class="error">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        {{-- Submit --}}
        <div class="cp-submit-row">
            <div class="cp-save-note">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
                Your data is encrypted and kept private
            </div>
            <button type="submit" class="cp-btn-submit">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Submit Application
            </button>
        </div>

    </form>
</div>

@push('scripts')
<script>
// Profile photo preview
const photoInput = document.getElementById('profilePhotoInput');
if (photoInput) {
    photoInput.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = e => {
            const wrap = document.getElementById('avatarPreviewWrap');
            wrap.innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover;" alt="">`;
        };
        reader.readAsDataURL(file);
    });
}

// Generic upload preview helper
function wireUpload(inputId, previewId, previewNameId) {
    const input = document.getElementById(inputId);
    const preview = document.getElementById(previewId);
    const previewName = document.getElementById(previewNameId);
    if (!input) return;
    input.addEventListener('change', function () {
        if (this.files.length === 0) { preview.classList.remove('show'); return; }
        const names = Array.from(this.files).map(f => f.name).join(', ');
        previewName.textContent = names;
        preview.classList.add('show');
    });
}

wireUpload('govIdInput', 'govIdPreview', 'govIdPreviewName');
wireUpload('credInput', 'credPreview', 'credPreviewName');
wireUpload('portfolioInput', 'portfolioPreview', 'portfolioPreviewName');

// Drag-over styling
document.querySelectorAll('.cp-upload-zone').forEach(zone => {
    zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('dragover'); });
    zone.addEventListener('dragleave', ()  => zone.classList.remove('dragover'));
    zone.addEventListener('drop', e => {
        e.preventDefault();
        zone.classList.remove('dragover');
        const input = zone.querySelector('input[type=file]');
        if (input && e.dataTransfer.files.length) {
            input.files = e.dataTransfer.files;
            input.dispatchEvent(new Event('change'));
        }
    });
});
</script>
@endpush
@endsection
