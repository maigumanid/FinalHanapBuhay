@php /** @var \App\Models\User $authUser */ $authUser = Auth::user(); @endphp

@if($authUser && $authUser->status === 'suspended')
<div class="mod-banner mod-banner-suspended">
    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>
    </svg>
    <div class="mod-banner-text">
        <strong>Account Suspended.</strong>
        @if($authUser->suspended_until)
            Your account is suspended until <strong>{{ $authUser->suspended_until->format('F j, Y \a\t g:i a') }}</strong>.
        @else
            Your account has been permanently banned from HanapBuhay.
        @endif
        @if($authUser->ban_reason)
            <span class="mod-banner-reason">Reason: {{ $authUser->ban_reason }}</span>
        @endif
    </div>
</div>
@endif

@if($authUser && $authUser->warning_count > 0 && $authUser->status !== 'suspended')
<div class="mod-banner mod-banner-warning">
    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
    </svg>
    <div class="mod-banner-text">
        <strong>Account Warning.</strong>
        Your account has received <strong>{{ $authUser->warning_count }} warning{{ $authUser->warning_count !== 1 ? 's' : '' }}</strong>.
        @if($authUser->moderation_note)
            <span class="mod-banner-reason">Note: {{ $authUser->moderation_note }}</span>
        @endif
        Continued violations may result in suspension.
    </div>
</div>
@endif

<style>
.mod-banner {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px 20px;
    font-size: 13px;
    line-height: 1.55;
}
.mod-banner-suspended { background: #FEF2F2; color: #991B1B; border-bottom: 1px solid #FECACA; }
.mod-banner-warning   { background: #FFFBEB; color: #92400E; border-bottom: 1px solid #FDE68A; }
.mod-banner svg { flex-shrink: 0; margin-top: 1px; }
.mod-banner-text strong { font-weight: 700; }
.mod-banner-reason {
    display: block;
    margin-top: 2px;
    font-style: italic;
    opacity: .8;
}
</style>
