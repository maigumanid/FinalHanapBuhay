@extends('layouts.admin')

@section('title', 'Worker Approvals — HanapBuhay Admin')

@push('styles')
    @vite('resources/css/admin-sidebar.css')
<style>
.wa-page { padding: 28px 32px; }
.wa-page-title { font-size: 1.4rem; font-weight: 700; color: #111827; margin-bottom: 4px; }
.wa-page-sub   { font-size: 0.85rem; color: #6B7280; margin-bottom: 24px; }

/* Stats */
.wa-stats { display: flex; gap: 14px; margin-bottom: 24px; flex-wrap: wrap; }
.wa-stat {
    background: #fff;
    border-radius: 10px;
    border: 1px solid #E5E7EB;
    padding: 14px 20px;
    min-width: 120px;
    text-align: center;
}
.wa-stat-num { font-size: 1.6rem; font-weight: 700; line-height: 1; }
.wa-stat-num.pending  { color: #F59E0B; }
.wa-stat-num.approved { color: #10B981; }
.wa-stat-num.rejected { color: #EF4444; }
.wa-stat-num.total    { color: #00ADB5; }
.wa-stat-label { font-size: 0.78rem; color: #6B7280; margin-top: 4px; }

/* Filter tabs */
.wa-tabs { display: flex; gap: 4px; background: #F3F4F6; border-radius: 8px; padding: 3px; margin-bottom: 20px; width: fit-content; }
.wa-tab {
    padding: 7px 18px;
    border-radius: 6px;
    font-size: 0.83rem;
    font-weight: 500;
    color: #6B7280;
    text-decoration: none;
    transition: all .2s;
}
.wa-tab:hover { color: #111827; }
.wa-tab.active { background: #fff; color: #111827; font-weight: 600; box-shadow: 0 1px 3px rgba(0,0,0,.1); }

/* Application cards */
.wa-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 16px; }

.wa-card {
    background: #fff;
    border-radius: 14px;
    border: 1px solid #E5E7EB;
    overflow: hidden;
    transition: box-shadow .2s, border-color .2s;
}
.wa-card:hover { box-shadow: 0 4px 20px rgba(0,0,0,.08); border-color: #D1D5DB; }

.wa-card-header {
    padding: 18px 20px;
    border-bottom: 1px solid #F3F4F6;
    display: flex;
    align-items: center;
    gap: 14px;
    overflow: hidden;
}
.wa-avatar {
    width: 52px; height: 52px;
    border-radius: 50%;
    background: linear-gradient(135deg, #00ADB5, #009aa2);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem;
    font-weight: 700;
    color: #fff;
    flex-shrink: 0;
    overflow: hidden;
}
.wa-avatar img { width: 100%; height: 100%; object-fit: cover; }
.wa-worker-name { font-size: 0.95rem; font-weight: 600; color: #111827; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.wa-worker-email { font-size: 0.78rem; color: #6B7280; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.wa-badge {
    margin-left: auto;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 0.72rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .4px;
    flex-shrink: 0;
}
.wa-badge.pending  { background: #FEF3C7; color: #92400E; }
.wa-badge.approved { background: #D1FAE5; color: #065F46; }
.wa-badge.rejected { background: #FEE2E2; color: #991B1B; }

.wa-card-body { padding: 16px 20px; max-height: 260px; overflow-y: auto; }
.wa-info-row {
    display: flex;
    gap: 8px;
    margin-bottom: 8px;
    font-size: 0.82rem;
    align-items: flex-start;
}
.wa-info-label { color: #9CA3AF; min-width: 80px; flex-shrink: 0; }
.wa-info-value { color: #374151; font-weight: 500; }
.wa-cat-pill {
    background: #F0FDFE;
    color: #00ADB5;
    border-radius: 20px;
    padding: 2px 10px;
    font-size: 0.78rem;
    font-weight: 500;
    display: inline-block;
}
.wa-bio {
    font-size: 0.82rem;
    color: #6B7280;
    line-height: 1.6;
    margin: 10px 0;
    background: #F9FAFB;
    border-radius: 8px;
    padding: 10px 12px;
    border-left: 3px solid #E5E7EB;
}

/* Upload preview chips */
.wa-uploads { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 8px; }
.wa-upload-chip {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #EFF6FF;
    border: 1px solid #BFDBFE;
    border-radius: 6px;
    padding: 5px 10px;
    font-size: 0.75rem;
    color: #1D4ED8;
    text-decoration: none;
    transition: background .15s;
}
.wa-upload-chip:hover { background: #DBEAFE; }
.wa-upload-chip svg { width: 13px; height: 13px; stroke: #3B82F6; }

.wa-card-footer {
    padding: 14px 20px;
    border-top: 1px solid #F3F4F6;
    display: flex;
    gap: 8px;
}
.wa-btn {
    flex: 1;
    padding: 9px 10px;
    border-radius: 8px;
    font-size: 0.82rem;
    font-weight: 600;
    border: none;
    cursor: pointer;
    font-family: 'Poppins', sans-serif;
    transition: all .15s;
    display: flex; align-items: center; justify-content: center; gap: 5px;
}
.wa-btn svg { width: 14px; height: 14px; stroke: currentColor; }
.wa-btn-approve { background: #D1FAE5; color: #065F46; }
.wa-btn-approve:hover { background: #10B981; color: #fff; }
.wa-btn-reject  { background: #FEE2E2; color: #991B1B; }
.wa-btn-reject:hover { background: #EF4444; color: #fff; }
.wa-btn-done { background: #F3F4F6; color: #9CA3AF; cursor: default; }

.wa-applied { font-size: 0.75rem; color: #9CA3AF; text-align: center; padding: 6px 0 0; }

.wa-empty {
    grid-column: 1/-1;
    text-align: center;
    padding: 64px 20px;
    color: #9CA3AF;
}
.wa-empty svg { width: 48px; height: 48px; stroke: #D1D5DB; margin-bottom: 12px; }

@media(max-width:600px) {
    .wa-page { padding: 16px; }
    .wa-grid { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')
<div class="wa-page">
    <h1 class="wa-page-title">Worker Approval Queue</h1>
    <p class="wa-page-sub">Review worker applications and their verification details before approving.</p>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Stats --}}
    <div class="wa-stats">
        <div class="wa-stat">
            <div class="wa-stat-num pending">{{ $approvalStats['pending'] }}</div>
            <div class="wa-stat-label">Pending</div>
        </div>
        <div class="wa-stat">
            <div class="wa-stat-num approved">{{ $approvalStats['approved'] }}</div>
            <div class="wa-stat-label">Approved</div>
        </div>
        <div class="wa-stat">
            <div class="wa-stat-num rejected">{{ $approvalStats['rejected'] }}</div>
            <div class="wa-stat-label">Rejected</div>
        </div>
        <div class="wa-stat">
            <div class="wa-stat-num total">{{ $approvalStats['total'] }}</div>
            <div class="wa-stat-label">Total</div>
        </div>
    </div>

    {{-- Filter tabs --}}
    <div class="wa-tabs">
        <a href="{{ route('admin.approval') }}"                             class="wa-tab {{ !request('status') ? 'active' : '' }}">All</a>
        <a href="{{ route('admin.approval', ['status' => 'pending']) }}"   class="wa-tab {{ request('status') === 'pending' ? 'active' : '' }}">Pending</a>
        <a href="{{ route('admin.approval', ['status' => 'approved']) }}"  class="wa-tab {{ request('status') === 'approved' ? 'active' : '' }}">Approved</a>
        <a href="{{ route('admin.approval', ['status' => 'rejected']) }}"  class="wa-tab {{ request('status') === 'rejected' ? 'active' : '' }}">Rejected</a>
    </div>

    {{-- Application cards --}}
    <div class="wa-grid">
        @forelse($approvals as $approval)
            @php $worker = $approval->worker; $profile = $worker?->workerProfile; @endphp
            <div class="wa-card">

                {{-- Header: avatar + name + badge --}}
                <div class="wa-card-header">
                    <div class="wa-avatar">
                        @if($worker?->profile_photo)
                            <img src="{{ Storage::url($worker->profile_photo) }}" alt="">
                        @else
                            {{ strtoupper(substr($worker?->name ?? 'W', 0, 1)) }}
                        @endif
                    </div>
                    <div style="min-width:0;flex:1;">
                        <div class="wa-worker-name">{{ $worker?->name ?? 'Unknown' }}</div>
                        <div class="wa-worker-email">{{ $worker?->email ?? '—' }}</div>
                    </div>
                    <span class="wa-badge {{ $approval->status }}">{{ ucfirst($approval->status) }}</span>
                </div>

                {{-- Body: verification details --}}
                <div class="wa-card-body">

                    @if($profile)
                        {{-- Location --}}
                        @if($profile->city || $profile->barangay)
                            <div class="wa-info-row">
                                <span class="wa-info-label">Location</span>
                                <span class="wa-info-value">
                                    {{ collect([$profile->barangay, $profile->city])->filter()->implode(', ') }}
                                </span>
                            </div>
                        @endif

                        {{-- Phone --}}
                        @if($profile->phone)
                            <div class="wa-info-row">
                                <span class="wa-info-label">Phone</span>
                                <span class="wa-info-value">{{ $profile->phone }}</span>
                            </div>
                        @endif

                        {{-- Specialization --}}
                        @if($profile->category)
                            <div class="wa-info-row">
                                <span class="wa-info-label">Category</span>
                                <span class="wa-cat-pill">{{ $profile->category->name }}</span>
                            </div>
                        @endif

                        {{-- Experience --}}
                        @if($profile->years_of_experience !== null)
                            <div class="wa-info-row">
                                <span class="wa-info-label">Experience</span>
                                <span class="wa-info-value">
                                    {{ $profile->years_of_experience == 0 ? 'Less than 1 year' : $profile->years_of_experience . ' year' . ($profile->years_of_experience > 1 ? 's' : '') }}
                                </span>
                            </div>
                        @endif

                        {{-- Gov ID --}}
                        @if($profile->gov_id_type)
                            <div class="wa-info-row">
                                <span class="wa-info-label">Gov ID</span>
                                <span class="wa-info-value">{{ $profile->gov_id_type }} — {{ $profile->gov_id_number }}</span>
                            </div>
                        @endif

                        {{-- Bio --}}
                        @if($profile->bio)
                            <div class="wa-bio">{{ Str::limit($profile->bio, 180) }}</div>
                        @endif

                        {{-- File uploads --}}
                        <div class="wa-uploads">
                            @if($profile->gov_id_upload)
                                <a href="{{ Storage::url($profile->gov_id_upload) }}" target="_blank" class="wa-upload-chip">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5"/>
                                    </svg>
                                    Government ID
                                </a>
                            @endif
                            @if($profile->credential_upload)
                                <a href="{{ Storage::url($profile->credential_upload) }}" target="_blank" class="wa-upload-chip">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    Credential
                                </a>
                            @endif
                            @if($profile->portfolio_images)
                                @foreach($profile->portfolio_images as $i => $imgPath)
                                    <a href="{{ Storage::url($imgPath) }}" target="_blank" class="wa-upload-chip">
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14"/>
                                        </svg>
                                        Portfolio {{ $i + 1 }}
                                    </a>
                                @endforeach
                            @endif
                            @if(!$profile->gov_id_upload && !$profile->credential_upload)
                                <span style="font-size:.78rem;color:#F59E0B;">⚠ No documents uploaded yet</span>
                            @endif
                        </div>

                    @else
                        <p style="font-size:.83rem;color:#9CA3AF;padding:8px 0;">
                            ⚠ No verification profile submitted yet.
                        </p>
                    @endif

                    <div class="wa-applied">Applied {{ $approval->created_at->diffForHumans() }}</div>
                </div>

                {{-- Footer: action buttons --}}
                <div class="wa-card-footer">
                    @if($approval->status === 'pending')
                        <form method="POST" action="{{ route('admin.workers.approve', $worker) }}" style="flex:1;">
                            @csrf
                            <button class="wa-btn wa-btn-approve" style="width:100%;">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                Approve
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.workers.reject', $worker) }}" style="flex:1;"
                              onsubmit="return confirm('Reject {{ $worker?->name }}? This will suspend their account.')">
                            @csrf
                            <button class="wa-btn wa-btn-reject" style="width:100%;">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Reject
                            </button>
                        </form>
                    @else
                        <div class="wa-btn wa-btn-done" style="flex:1;">{{ ucfirst($approval->status) }}</div>
                        @if($approval->status === 'rejected')
                            <form method="POST" action="{{ route('admin.workers.approve', $worker) }}" style="flex:1;">
                                @csrf
                                <button class="wa-btn wa-btn-approve" style="width:100%;">Re-approve</button>
                            </form>
                        @endif
                    @endif
                </div>

            </div>
        @empty
            <div class="wa-empty">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p>No applications to review.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
