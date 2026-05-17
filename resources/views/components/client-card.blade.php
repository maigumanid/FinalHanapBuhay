@push('styles')
    @vite('resources/css/client-main.css')
@endpush

<div class="card-container">
    <div class="profile-container">
        <div class="img-container">
            <img src="{{ asset('images/profile.png') }}" alt="">
            <span>Fullname</span>
        </div>
        <div class="profile-status">
            <x-components-ui.card-button text="Cancelled" variant="1" />
        </div>
    </div>
    <div class="message-container">
        <span>Status message</span>
    </div>
    <div class="status-message">
        <p>You cancelled this booking.</p>
    </div>
    <div class="sub-info">
        <div>
            <img src="{{ asset('images/calendar.png') }}" alt="">
            <p>march 10, 2026</p>
        </div>
        <div>
            <img src="{{ asset('images/clock.png') }}" alt="">
            <p>3:56 pm</p>
        </div>
        <div>
            <img src="{{ asset('images/location.png') }}" alt="">
            <p>Maco, Poblacion</p>
        </div>
    </div>
    <div>
        <button>View Details</button>
    </div>
</div>
