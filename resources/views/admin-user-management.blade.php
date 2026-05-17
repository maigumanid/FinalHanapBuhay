@extends('layouts.admin')

@section('title', 'User Management — Hanap Buhay')

@push('styles')
    @vite('resources/css/admin_user_management.css')
@endpush

@section('content')
<div class="um-page">

    {{-- Page header --}}
    <div class="um-header">
        <div>
            <h1 class="um-title">User Management</h1>
            <p class="um-sub">Manage platform users — warnings, suspensions, restrictions, and bans.</p>
        </div>
        <div class="um-toolbar">
            <select class="um-role-select" onchange="window.location=this.value">
                <option value="{{ route('admin.users') }}" {{ !request('role') ? 'selected' : '' }}>All Roles</option>
                <option value="{{ route('admin.users', ['role' => 'worker']) }}" {{ request('role') === 'worker' ? 'selected' : '' }}>Workers</option>
                <option value="{{ route('admin.users', ['role' => 'client']) }}" {{ request('role') === 'client' ? 'selected' : '' }}>Clients</option>
            </select>
            <form method="GET" action="{{ route('admin.users') }}" class="um-search-form">
                @if(request('role'))
                    <input type="hidden" name="role" value="{{ request('role') }}">
                @endif
                <div class="um-search-wrap">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="search" name="search" placeholder="Search users…" value="{{ request('search') }}">
                </div>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin-bottom:16px;border-radius:10px;">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="um-body">
        {{-- Stats sidebar --}}
        <div class="um-stats">
            <div class="um-stat-card">
                <span class="um-stat-label">Total Users</span>
                <span class="um-stat-value">{{ $userStats['total'] }}</span>
            </div>
            <div class="um-stat-card um-stat-warn">
                <span class="um-stat-label">With Warnings</span>
                <span class="um-stat-value">{{ $userStats['warning'] }}</span>
            </div>
            <div class="um-stat-card um-stat-suspend">
                <span class="um-stat-label">Suspended</span>
                <span class="um-stat-value">{{ $userStats['suspended'] }}</span>
            </div>
        </div>

        {{-- Users table --}}
        <div class="um-table-wrap">
            <table class="um-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Joined</th>
                        <th>Status / Flags</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr class="{{ $user->status === 'suspended' ? 'um-row-suspended' : '' }}">
                            <td class="td-name">{{ $user->name }}</td>
                            <td class="td-muted">{{ $user->email }}</td>
                            <td>
                                <span class="um-role-pill um-role-{{ $user->role }}">{{ ucfirst($user->role) }}</span>
                            </td>
                            <td class="td-muted">{{ $user->created_at->format('M j, Y') }}</td>
                            <td>
                                <span class="um-status-badge {{ $user->status === 'active' ? 'um-badge-active' : ($user->status === 'suspended' ? 'um-badge-suspended' : 'um-badge-pending') }}">
                                    {{ ucfirst($user->status) }}
                                    @if($user->warning_count > 0)
                                        · {{ $user->warning_count }}⚠
                                    @endif
                                </span>
                                @if($user->status === 'suspended' && $user->suspended_until)
                                    <span class="um-until-badge">until {{ $user->suspended_until->format('M j') }}</span>
                                @elseif($user->status === 'suspended' && !$user->suspended_until)
                                    <span class="um-until-badge um-until-perm">Permanent</span>
                                @endif
                            </td>
                            <td>
                                <div class="um-actions">
                                    {{-- View profile --}}
                                    <button class="um-btn um-btn-view um-moderate-btn"
                                            data-user="{{ json_encode([
                                                'id'         => $user->id,
                                                'name'       => $user->name,
                                                'email'      => $user->email,
                                                'role'       => ucfirst($user->role),
                                                'status'     => ucfirst($user->status),
                                                'joined'     => $user->created_at->format('M j, Y'),
                                                'warnings'   => $user->warning_count,
                                                'ban_reason' => $user->ban_reason,
                                                'mod_note'   => $user->moderation_note,
                                                'until'      => $user->suspended_until?->format('M j, Y g:i a'),
                                            ]) }}">
                                        Moderate
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="um-empty">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- ── Moderation Modal ─────────────────────────────────────────────────────── --}}
<div class="modal fade" id="umModModal" tabindex="-1">
    <div class="modal-dialog" style="max-width:520px;">
        <div class="modal-content" style="border-radius:16px;border:none;box-shadow:0 24px 60px rgba(0,0,0,0.16);overflow:hidden;">

            {{-- Header --}}
            <div class="um-mod-header">
                <div style="display:flex;align-items:center;gap:12px;">
                    <div class="um-mod-av" id="umm-avatar"></div>
                    <div>
                        <h5 class="um-mod-name" id="umm-name"></h5>
                        <p class="um-mod-meta" id="umm-meta"></p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            {{-- Current state chips --}}
            <div class="um-mod-state" id="umm-state"></div>

            {{-- Moderation actions --}}
            <div class="um-mod-body">

                {{-- Warn --}}
                <div class="um-mod-section">
                    <p class="um-mod-section-label">Issue Warning</p>
                    <form class="um-mod-form" id="umm-warn-form" method="POST">
                        @csrf
                        <input type="text" name="note" class="um-mod-input" placeholder="Note (optional)">
                        <button type="submit" class="um-mod-btn um-mod-btn-warn">
                            <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            Warn User
                        </button>
                    </form>
                </div>

                {{-- Suspend --}}
                <div class="um-mod-section">
                    <p class="um-mod-section-label">Suspend Account</p>
                    <form class="um-mod-form um-mod-form-grid" id="umm-suspend-form" method="POST"
                          onsubmit="return confirmAction('Suspend this user?')">
                        @csrf
                        <select name="duration" class="um-mod-select" required>
                            <option value="">Duration…</option>
                            <option value="3">3 days</option>
                            <option value="7">1 week</option>
                            <option value="14">2 weeks</option>
                            <option value="permanent">Permanent ban</option>
                            <option value="custom">Custom days…</option>
                        </select>
                        <input type="number" name="custom_days" class="um-mod-input um-mod-hidden"
                               id="umm-custom-days" placeholder="Days" min="1" max="365">
                        <input type="text" name="reason" class="um-mod-input" placeholder="Reason (optional)">
                        <button type="submit" class="um-mod-btn um-mod-btn-suspend">
                            <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                            Suspend
                        </button>
                    </form>
                </div>

                {{-- Lift suspension --}}
                <div class="um-mod-section" id="umm-lift-section" style="display:none;">
                    <p class="um-mod-section-label">Lift Suspension</p>
                    <form id="umm-unsuspend-form" method="POST">
                        @csrf
                        <button type="submit" class="um-mod-btn um-mod-btn-lift" style="width:100%;">
                            <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Lift Suspension / Restore Account
                        </button>
                    </form>
                </div>

                {{-- Delete --}}
                <div class="um-mod-section um-mod-section-danger">
                    <p class="um-mod-section-label">Danger Zone</p>
                    <form id="umm-delete-form" method="POST"
                          onsubmit="return confirmAction('Permanently delete this user? This cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="um-mod-btn um-mod-btn-delete" style="width:100%;">
                            <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6m4-6v6"/><path d="M9 6V4h6v2"/></svg>
                            Delete Account Permanently
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.um-mod-header {
    display: flex; align-items: flex-start; justify-content: space-between;
    padding: 18px 20px 14px; border-bottom: 1px solid #F3F4F6;
}
.um-mod-av {
    width: 44px; height: 44px; border-radius: 50%; flex-shrink: 0;
    background: linear-gradient(135deg,#6366f1,#8B5CF6); color:#fff;
    font-size:18px; font-weight:700; display:flex; align-items:center; justify-content:center;
}
.um-mod-name { margin:0; font-size:15px; font-weight:700; color:#111827; }
.um-mod-meta { margin:2px 0 0; font-size:12px; color:#9CA3AF; }
.um-mod-state {
    display: flex; align-items: center; gap: 8px; flex-wrap: wrap;
    padding: 10px 20px; background: #F9FAFB; border-bottom: 1px solid #F3F4F6;
    font-size: 12px; color: #374151; min-height: 36px;
}
.um-state-chip {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600;
}
.um-state-active  { background: #D1FAE5; color: #065F46; }
.um-state-warn    { background: #FEF3C7; color: #92400E; }
.um-state-suspend { background: #FEE2E2; color: #991B1B; }
.um-state-muted   { background: #EDE9FE; color: #5B21B6; }
.um-state-restrict{ background: #FEE2E2; color: #991B1B; }
.um-mod-body { display: flex; flex-direction: column; gap: 0; }
.um-mod-section {
    padding: 14px 20px; border-bottom: 1px solid #F9FAFB;
}
.um-mod-section-danger { background: #FFF5F5; }
.um-mod-section-label {
    font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px;
    color: #9CA3AF; margin: 0 0 10px;
}
.um-mod-form { display: flex; gap: 8px; flex-wrap: wrap; }
.um-mod-form-grid { display: flex; gap: 8px; flex-wrap: wrap; }
.um-mod-input {
    flex: 1; min-width: 140px; padding: 7px 10px; border: 1.5px solid #E5E7EB;
    border-radius: 8px; font-size: 13px; color: #374151;
    font-family: 'Poppins', sans-serif; outline: none;
    transition: border-color .15s;
}
.um-mod-input:focus { border-color: #00ADB5; }
.um-mod-select {
    flex: 0 0 auto; padding: 7px 10px; border: 1.5px solid #E5E7EB;
    border-radius: 8px; font-size: 13px; color: #374151;
    font-family: 'Poppins', sans-serif; outline: none; cursor: pointer;
    background: #fff;
}
.um-mod-hidden { display: none !important; }
.um-mod-btn {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 7px 14px; border-radius: 8px; font-size: 12px; font-weight: 600;
    cursor: pointer; border: none; font-family: 'Poppins', sans-serif;
    transition: opacity .15s, transform .1s; white-space: nowrap;
}
.um-mod-btn:hover { opacity: .88; }
.um-mod-btn:active { transform: scale(.98); }
.um-mod-btn-warn    { background: #FEF3C7; color: #92400E; }
.um-mod-btn-suspend { background: #FEE2E2; color: #991B1B; }
.um-mod-btn-lift    { background: #D1FAE5; color: #065F46; }
.um-mod-btn-delete  { background: #EF4444; color: #fff; }
.um-mod-toggles { display: flex; gap: 10px; flex-wrap: wrap; }
.um-mod-toggles .um-mod-btn { background: #F3F4F6; color: #374151; }
.um-mod-toggles .um-mod-btn.active { background: #EDE9FE; color: #5B21B6; }
/* Table badges */
.um-row-suspended { background: #FFF5F5; }
.um-until-badge {
    display: inline-block; font-size: 10px; font-weight: 600;
    background: #FEE2E2; color: #991B1B; padding: 1px 7px;
    border-radius: 10px; margin-left: 4px;
}
.um-until-perm { background: #111827; color: #fff; }
.um-flag { font-size: 12px; margin-left: 4px; }
.um-btn-view { background: #EFF6FF; color: #1E40AF; }
</style>
@endpush

@push('scripts')
<script>
var _userId = null;

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.um-moderate-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            showModerateModal(JSON.parse(this.dataset.user));
        });
    });
});

function showModerateModal(u) {
    _userId = u.id;

    /* Avatar + name */
    document.getElementById('umm-avatar').textContent = u.name.charAt(0).toUpperCase();
    document.getElementById('umm-name').textContent   = u.name;
    document.getElementById('umm-meta').textContent   = u.email + ' · ' + u.role + ' · Joined ' + u.joined;

    /* State chips */
    var chips = '';
    chips += '<span class="um-state-chip ' + (u.status === 'Active' ? 'um-state-active' : 'um-state-suspend') + '">' + u.status + '</span>';
    if (u.warnings > 0) chips += '<span class="um-state-chip um-state-warn">⚠ ' + u.warnings + ' warning' + (u.warnings !== 1 ? 's' : '') + '</span>';
    if (u.until)       chips += '<span class="um-state-chip um-state-suspend">Until ' + u.until + '</span>';
    if (u.ban_reason)  chips += '<span class="um-state-chip um-state-suspend" title="' + u.ban_reason + '">Reason on file</span>';
    document.getElementById('umm-state').innerHTML = chips;

    /* Wire form actions */
    var base = '/admin/users/' + u.id;
    document.getElementById('umm-warn-form').action      = base + '/warn';
    document.getElementById('umm-suspend-form').action   = base + '/suspend';
    document.getElementById('umm-unsuspend-form').action = base + '/unsuspend';
    document.getElementById('umm-delete-form').action    = base;

    /* Show/hide lift suspension */
    document.getElementById('umm-lift-section').style.display = u.status === 'Suspended' ? '' : 'none';

    new bootstrap.Modal(document.getElementById('umModModal')).show();
}

/* Show custom days field */
document.getElementById('umm-suspend-form').querySelector('select[name="duration"]')
    .addEventListener('change', function() {
        var customEl = document.getElementById('umm-custom-days');
        if (this.value === 'custom') {
            customEl.classList.remove('um-mod-hidden');
            customEl.required = true;
        } else {
            customEl.classList.add('um-mod-hidden');
            customEl.required = false;
        }
    });

function confirmAction(msg) {
    return confirm(msg);
}
</script>
@endpush

@endsection
