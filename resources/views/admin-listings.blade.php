@extends('layouts.admin')

@section('title', 'Service Listings — HanapBuhay Admin')

@push('styles')
    @vite('resources/css/admin-sidebar.css')
<style>
.al-page { padding: 28px 32px; }
.al-page-title { font-size: 1.4rem; font-weight: 700; color: #111827; margin-bottom: 4px; }
.al-page-sub   { font-size: 0.85rem; color: #6B7280; margin-bottom: 24px; }

/* Stats strip */
.al-stats { display: flex; gap: 14px; margin-bottom: 24px; flex-wrap: wrap; }
.al-stat {
    background: #fff;
    border-radius: 10px;
    border: 1px solid #E5E7EB;
    padding: 14px 20px;
    min-width: 120px;
    text-align: center;
}
.al-stat-num { font-size: 1.6rem; font-weight: 700; line-height: 1; }
.al-stat-num.pending  { color: #F59E0B; }
.al-stat-num.approved { color: #10B981; }
.al-stat-num.rejected { color: #EF4444; }
.al-stat-label { font-size: 0.78rem; color: #6B7280; margin-top: 4px; }

/* Toolbar */
.al-toolbar {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}
.al-search {
    flex: 1;
    min-width: 200px;
    display: flex;
    align-items: center;
    background: #fff;
    border: 1.5px solid #E5E7EB;
    border-radius: 8px;
    padding: 8px 14px;
    gap: 8px;
}
.al-search svg { width: 16px; height: 16px; stroke: #9CA3AF; flex-shrink: 0; }
.al-search input {
    border: none; outline: none;
    font-size: 0.88rem;
    color: #111827;
    font-family: 'Poppins', sans-serif;
    width: 100%;
}
.al-filter-tabs {
    display: flex;
    gap: 4px;
    background: #F3F4F6;
    border-radius: 8px;
    padding: 3px;
}
.al-tab {
    padding: 6px 14px;
    border-radius: 6px;
    font-size: 0.83rem;
    font-weight: 500;
    color: #6B7280;
    text-decoration: none;
    transition: all .2s;
    white-space: nowrap;
}
.al-tab:hover { color: #111827; }
.al-tab.active { background: #fff; color: #111827; font-weight: 600; box-shadow: 0 1px 3px rgba(0,0,0,.1); }

/* Listing cards */
.al-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 16px;
    align-items: start;
}
.al-card {
    background: #fff;
    border-radius: 12px;
    border: 1px solid #E5E7EB;
    overflow: hidden;
    transition: box-shadow .2s, transform .18s;
    display: flex;
    flex-direction: column;
    height: 100%;
}
.al-card:hover { box-shadow: 0 6px 20px rgba(0,0,0,.09); transform: translateY(-2px); }
.al-card-img {
    height: 120px;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}
.al-card-img img { width: 100%; height: 100%; object-fit: cover; position: absolute; inset: 0; }
/* Category-based gradient placeholders */
.al-card-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
.al-card-placeholder-icon {
    font-size: 32px;
    line-height: 1;
    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.15));
}
.al-card-placeholder-cat {
    font-size: 11px;
    font-weight: 600;
    color: rgba(255,255,255,0.85);
    text-transform: uppercase;
    letter-spacing: 0.6px;
    text-shadow: 0 1px 3px rgba(0,0,0,0.2);
}
.al-card-status {
    position: absolute;
    top: 10px; right: 10px;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 0.72rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .4px;
}
.al-card-status.pending  { background: #FEF3C7; color: #92400E; }
.al-card-status.approved { background: #D1FAE5; color: #065F46; }
.al-card-status.rejected { background: #FEE2E2; color: #991B1B; }

.al-card-body {
    padding: 16px;
    display: flex;
    flex-direction: column;
    flex: 1;
}
.al-card-title { font-size: 0.95rem; font-weight: 600; color: #111827; margin-bottom: 4px; }
.al-card-worker { font-size: 0.8rem; color: #6B7280; margin-bottom: 8px; display: flex; align-items: center; gap: 5px; }
.al-card-worker svg { width: 13px; height: 13px; stroke: #9CA3AF; }
.al-card-cat { font-size: 0.78rem; color: #00ADB5; font-weight: 500; background: #F0FDFE; border-radius: 20px; padding: 2px 10px; display: inline-block; margin-bottom: 8px; }
.al-card-desc {
    font-size: 0.82rem;
    color: #6B7280;
    line-height: 1.5;
    margin-bottom: 12px;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    flex: 1;
}
.al-card-price { font-size: 0.9rem; font-weight: 700; color: #111827; margin-bottom: 12px; }
.al-card-price span { font-weight: 400; color: #9CA3AF; font-size: .78rem; }
.al-card-footer {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    border-top: 1px solid #F3F4F6;
    padding-top: 12px;
    margin-top: auto;
}
.al-btn {
    flex: 1;
    padding: 8px 10px;
    border-radius: 8px;
    font-size: 0.8rem;
    font-weight: 600;
    border: none;
    cursor: pointer;
    font-family: 'Poppins', sans-serif;
    transition: all .15s;
    text-align: center;
}
.al-btn-approve { background: #D1FAE5; color: #065F46; }
.al-btn-approve:hover { background: #10B981; color: #fff; }
.al-btn-reject  { background: #FEE2E2; color: #991B1B; }
.al-btn-reject:hover  { background: #EF4444; color: #fff; }
.al-btn-done { background: #F3F4F6; color: #9CA3AF; cursor: default; }

.al-empty {
    grid-column: 1/-1;
    text-align: center;
    padding: 60px 20px;
    color: #9CA3AF;
}
.al-empty svg { width: 48px; height: 48px; stroke: #D1D5DB; margin-bottom: 12px; }
.al-empty p { font-size: 0.9rem; }

/* Rejection modal */
.al-reject-overlay {
    display: none;
    position: fixed; inset: 0;
    background: rgba(0,0,0,.5);
    z-index: 1000;
    align-items: center;
    justify-content: center;
}
.al-reject-overlay.show { display: flex; }
.al-reject-modal {
    background: #fff;
    border-radius: 14px;
    padding: 28px;
    width: 100%;
    max-width: 420px;
    margin: 20px;
}
.al-reject-modal h3 { font-size: 1rem; font-weight: 700; margin-bottom: 12px; color: #111827; }
.al-reject-modal textarea {
    width: 100%;
    border: 1.5px solid #E5E7EB;
    border-radius: 8px;
    padding: 10px 14px;
    font-family: 'Poppins', sans-serif;
    font-size: 0.88rem;
    resize: vertical;
    min-height: 100px;
    margin-bottom: 16px;
    color: #111827;
}
.al-reject-modal textarea:focus { outline: none; border-color: #EF4444; }
.al-reject-actions { display: flex; gap: 10px; justify-content: flex-end; }
.al-modal-cancel {
    padding: 9px 20px;
    border: 1.5px solid #E5E7EB;
    background: transparent;
    border-radius: 8px;
    font-family: 'Poppins', sans-serif;
    font-size: 0.85rem;
    font-weight: 600;
    color: #6B7280;
    cursor: pointer;
}
.al-modal-submit {
    padding: 9px 20px;
    background: #EF4444;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-family: 'Poppins', sans-serif;
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
}

@media(max-width:600px) {
    .al-page { padding: 16px; }
    .al-grid { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')
<div class="al-page">
    <h1 class="al-page-title">Service Listing Moderation</h1>
    <p class="al-page-sub">Review and approve service listings submitted by workers.</p>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Stats --}}
    <div class="al-stats">
        <div class="al-stat">
            <div class="al-stat-num pending">{{ $listingStats['pending'] }}</div>
            <div class="al-stat-label">Pending Review</div>
        </div>
        <div class="al-stat">
            <div class="al-stat-num approved">{{ $listingStats['approved'] }}</div>
            <div class="al-stat-label">Approved</div>
        </div>
        <div class="al-stat">
            <div class="al-stat-num rejected">{{ $listingStats['rejected'] }}</div>
            <div class="al-stat-label">Rejected</div>
        </div>
    </div>

    {{-- Toolbar --}}
    <div class="al-toolbar">
        <form class="al-search" method="GET" action="{{ route('admin.listings') }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" name="search" value="{{ $search }}" placeholder="Search listings or workers…">
            <input type="hidden" name="status" value="{{ $filter }}">
        </form>
        <div class="al-filter-tabs">
            <a href="{{ route('admin.listings', ['status' => 'pending',  'search' => $search]) }}"  class="al-tab {{ $filter === 'pending'  ? 'active' : '' }}">Pending</a>
            <a href="{{ route('admin.listings', ['status' => 'approved', 'search' => $search]) }}" class="al-tab {{ $filter === 'approved' ? 'active' : '' }}">Approved</a>
            <a href="{{ route('admin.listings', ['status' => 'rejected', 'search' => $search]) }}" class="al-tab {{ $filter === 'rejected' ? 'active' : '' }}">Rejected</a>
            <a href="{{ route('admin.listings', ['status' => 'all',     'search' => $search]) }}"  class="al-tab {{ $filter === 'all'     ? 'active' : '' }}">All</a>
        </div>
    </div>

    {{-- Listing cards --}}
    <div class="al-grid">
        @forelse($listings as $listing)
            @php
                $catName = $listing->category?->name ?? '';
                $catKey  = strtolower(str_replace([' ', '/'], '-', $catName));
                $placeholderData = [
                    'electrical'    => ['icon' => '⚡', 'bg' => 'linear-gradient(135deg,#1e3a5f,#2563EB)'],
                    'plumbing'      => ['icon' => '🔧', 'bg' => 'linear-gradient(135deg,#1e4040,#0891B2)'],
                    'cleaning'      => ['icon' => '🧹', 'bg' => 'linear-gradient(135deg,#1a3a2a,#10B981)'],
                    'carpentry'     => ['icon' => '🪚', 'bg' => 'linear-gradient(135deg,#3a2010,#D97706)'],
                    'painting'      => ['icon' => '🎨', 'bg' => 'linear-gradient(135deg,#2d1a3d,#8B5CF6)'],
                    'aircon'        => ['icon' => '❄️', 'bg' => 'linear-gradient(135deg,#0d2a3a,#0EA5E9)'],
                    'catering'      => ['icon' => '🍽️', 'bg' => 'linear-gradient(135deg,#3a1a1a,#EF4444)'],
                    'gardening'     => ['icon' => '🌿', 'bg' => 'linear-gradient(135deg,#1a3020,#16A34A)'],
                    'hauling'       => ['icon' => '🚛', 'bg' => 'linear-gradient(135deg,#2a2a1a,#CA8A04)'],
                    'welding'       => ['icon' => '🔩', 'bg' => 'linear-gradient(135deg,#2a1a1a,#DC2626)'],
                    'appliance'     => ['icon' => '🔌', 'bg' => 'linear-gradient(135deg,#1a1a3a,#4F46E5)'],
                    'construction'  => ['icon' => '🏗️', 'bg' => 'linear-gradient(135deg,#2a1a10,#B45309)'],
                ];
                $matched = null;
                foreach ($placeholderData as $key => $data) {
                    if (str_contains($catKey, $key)) { $matched = $data; break; }
                }
                if (!$matched) $matched = ['icon' => '🛠️', 'bg' => 'linear-gradient(135deg,#0F1924,#1a2d3e)'];
            @endphp
            <div class="al-card">
                <div class="al-card-img">
                    @if($listing->image)
                        <img src="{{ Storage::url($listing->image) }}" alt="{{ $listing->title }}">
                    @else
                        <div class="al-card-placeholder" style="background: {{ $matched['bg'] }};">
                            <span class="al-card-placeholder-icon">{{ $matched['icon'] }}</span>
                            @if($catName)
                                <span class="al-card-placeholder-cat">{{ $catName }}</span>
                            @endif
                        </div>
                    @endif
                    <span class="al-card-status {{ $listing->status }}">{{ ucfirst($listing->status) }}</span>
                </div>
                <div class="al-card-body">
                    <div class="al-card-title">{{ $listing->title }}</div>
                    <div class="al-card-worker">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        {{ $listing->worker?->name ?? 'Unknown Worker' }}
                    </div>
                    <span class="al-card-cat">{{ $listing->category?->name ?? 'Uncategorized' }}</span>
                    @if($listing->description)
                        <div class="al-card-desc">{{ Str::limit($listing->description, 90) }}</div>
                    @endif
                    <div class="al-card-price">
                        ₱{{ number_format($listing->price, 2) }}
                        <span>/ {{ $listing->price_type }}</span>
                    </div>

                    @if($listing->status === 'rejected' && $listing->rejection_reason)
                        <div style="background:#FEF2F2;border-radius:6px;padding:8px 10px;font-size:.78rem;color:#B91C1C;margin-bottom:12px;">
                            <strong>Rejection reason:</strong> {{ $listing->rejection_reason }}
                        </div>
                    @endif

                    <div class="al-card-footer">
                        @if($listing->status === 'pending')
                            <form method="POST" action="{{ route('admin.listings.approve', $listing) }}" style="flex:1;">
                                @csrf
                                <button class="al-btn al-btn-approve" style="width:100%;">✓ Approve</button>
                            </form>
                            <button class="al-btn al-btn-reject"
                                    onclick="openRejectModal({{ $listing->id }}, '{{ addslashes($listing->title) }}')">
                                ✕ Reject
                            </button>
                        @else
                            <div class="al-btn al-btn-done" style="flex:1;">{{ ucfirst($listing->status) }}</div>
                            @if($listing->status !== 'pending')
                                <form method="POST" action="{{ route('admin.listings.approve', $listing) }}" style="flex:1;">
                                    @csrf
                                    <button class="al-btn al-btn-approve" style="width:100%;">Re-approve</button>
                                </form>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="al-empty">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <p>No {{ $filter !== 'all' ? $filter : '' }} listings found.</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($listings->hasPages())
        <div style="margin-top:24px;">
            {{ $listings->appends(['status' => $filter, 'search' => $search])->links() }}
        </div>
    @endif
</div>

{{-- Reject modal --}}
<div class="al-reject-overlay" id="rejectOverlay">
    <div class="al-reject-modal">
        <h3>Reject Listing: <span id="rejectModalTitle" style="color:#EF4444;"></span></h3>
        <p style="font-size:.83rem;color:#6B7280;margin-bottom:12px;">Optionally provide a reason. The worker will see this feedback.</p>
        <form method="POST" id="rejectForm">
            @csrf
            <textarea name="reason" placeholder="e.g. Insufficient description, misleading price, prohibited content…"></textarea>
            <div class="al-reject-actions">
                <button type="button" class="al-modal-cancel" onclick="closeRejectModal()">Cancel</button>
                <button type="submit" class="al-modal-submit">Reject Listing</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
const rejectRoutes = {
    @foreach($listings as $listing)
    {{ $listing->id }}: "{{ route('admin.listings.reject', $listing) }}",
    @endforeach
};

function openRejectModal(id, title) {
    document.getElementById('rejectModalTitle').textContent = title;
    document.getElementById('rejectForm').action = rejectRoutes[id];
    document.getElementById('rejectOverlay').classList.add('show');
}
function closeRejectModal() {
    document.getElementById('rejectOverlay').classList.remove('show');
}
document.getElementById('rejectOverlay').addEventListener('click', function(e) {
    if (e.target === this) closeRejectModal();
});
</script>
@endpush
@endsection
