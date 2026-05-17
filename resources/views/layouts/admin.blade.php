@extends('layouts.app')

@push('styles')
    @vite('resources/css/admin-sidebar.css')
@endpush

@section('body-style', 'overflow-x: hidden;')

@section('body')
    {{-- Mobile toggle --}}
    <button class="adm-toggle" id="admToggle" aria-label="Open menu">
        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
            <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
        </svg>
    </button>
    <div class="adm-overlay" id="admOverlay"></div>

    @include('components.admin-sidebar')

    <div class="adm-content" id="admContent">
        @yield('content')
    </div>
@endsection

@push('scripts')
<script>
(function () {
    const toggle  = document.getElementById('admToggle');
    const overlay = document.getElementById('admOverlay');
    const sidebar = document.getElementById('admSidebar');

    function open()  { sidebar.classList.add('open'); overlay.classList.add('show'); }
    function close() { sidebar.classList.remove('open'); overlay.classList.remove('show'); }

    toggle.addEventListener('click', open);
    overlay.addEventListener('click', close);
    document.addEventListener('keydown', e => { if (e.key === 'Escape') close(); });
})();
</script>
@endpush
