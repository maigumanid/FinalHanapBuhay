@push('styles')
    @vite('resources/css/client-main.css')
@endpush

<div class="booking-heading">
    <div>
        <div class="headdd">
            <span>Client</span>
            <p>Manage all your work details here.</p>
        </div>
    </div>
    {{ $slot }}
</div>
