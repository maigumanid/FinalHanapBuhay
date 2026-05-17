@push('styles')
    @vite('resources/css/dashboard-head.css')
@endpush

@php
    $user = auth()->user();
    $statusColor = match($user->status) {
        'active'    => 'dh-status--active',
        'pending'   => 'dh-status--pending',
        'suspended' => 'dh-status--suspended',
        default     => 'dh-status--active',
    };
    $statusLabel = match($user->status) {
        'active'    => 'Active',
        'pending'   => 'Pending',
        'suspended' => 'Suspended',
        default     => ucfirst($user->status),
    };
@endphp

<div class="dh-topbar">

    {{-- Left: greeting --}}
    <div class="dh-greeting">
        <span class="dh-greeting-hi">Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 17 ? 'afternoon' : 'evening') }},</span>
        <span class="dh-greeting-name">{{ $user->name }}</span>
    </div>

    {{-- Right: status + profile --}}
    <div class="dh-topbar-right">
        <span class="dh-status {{ $statusColor }}">
            <span class="dh-status-dot"></span>
            {{ $statusLabel }}
        </span>

        <a href="{{ route('worker.profile') }}" class="dh-profile-link" title="My Profile">
            @if($user->profile_photo)
                <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="{{ $user->name }}" class="dh-profile-avatar">
            @else
                <div class="dh-profile-initial">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
            @endif
            <div class="dh-profile-text">
                <span class="dh-profile-name">{{ $user->name }}</span>
                <span class="dh-profile-email">{{ $user->email }}</span>
            </div>
        </a>
    </div>

</div>
