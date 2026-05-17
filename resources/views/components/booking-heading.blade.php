@push('styles')
    @vite('resources/css/booking-heading.css')
@endpush

<div class="custom-head container-fluid">

    <div class="logo">
        <a href="{{ route('landing') }}">
            <img src="{{ asset('images/logogogo.png') }}" width="45px" alt="Hanap Buhay"> Hanap Buhay
        </a>
    </div>

    <div class="head-profile">
        <div class="custom-status">
            <p>status: active</p>
            <img src="{{ asset('images/bell.png') }}" alt="notifications" class="notif-img">
            <img src="{{ auth()->user()->profile_photo ? asset('storage/' . auth()->user()->profile_photo) : asset('images/profile.png') }}"
                 alt="profile" class="custom-profile-img">
        </div>
        <div class="custom-name">
            <p>{{ auth()->user()->name }}</p>
            <p class="custom-email">{{ auth()->user()->email }}</p>
        </div>
    </div>

</div>
