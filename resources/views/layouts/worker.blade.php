@extends('layouts.app')

@push('styles')
    @vite('resources/css/worker-sidebar.css')
@endpush

@section('body-style', 'overflow-x: hidden;')

@section('body')
    {{-- Mobile sidebar toggle button --}}
    <button class="sidebar-toggle" id="workerSidebarToggle" aria-label="Open menu">&#9776;</button>
    <div class="sidebar-overlay" id="workerSidebarOverlay"></div>

    @include('components.side-bar')

    {{-- flex:1 takes remaining space next to the sidebar --}}
    <div style="flex: 1; min-width: 0; overflow-x: hidden;">
        @if(request()->routeIs('worker.profile'))
            @include('components.moderation-banner')
        @endif
        @yield('content')
    </div>
@endsection

@push('scripts')
<script>
    const toggleBtn  = document.getElementById('workerSidebarToggle');
    const overlay    = document.getElementById('workerSidebarOverlay');
    const sidebar    = document.querySelector('.sidebar');

    function openSidebar() {
        sidebar.classList.add('open');
        overlay.classList.add('show');
    }
    function closeSidebar() {
        sidebar.classList.remove('open');
        overlay.classList.remove('show');
    }

    toggleBtn.addEventListener('click', openSidebar);
    overlay.addEventListener('click', closeSidebar);
</script>
@endpush
