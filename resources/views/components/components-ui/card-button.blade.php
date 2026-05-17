@push('styles')
    @vite('resources/css/button-component.css')
@endpush

<span class="card-button">{{ $text ?? 'Completed' }}</span>
