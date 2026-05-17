@push('styles')
    @vite('resources/css/calendar-main.css')
@endpush

<div class="calendar-main-container">

    <div class="calendar-heading">
        <h1>Schedule</h1>
        <p>Your bookings and personal tasks — all in one place.</p>
    </div>

    <div>
        @php
            $month = request('month', date('n'));
            $year  = request('year',  date('Y'));

            $date        = \Carbon\Carbon::createFromDate($year, $month, 1);
            $daysInMonth = $date->daysInMonth;
            $startDay    = $date->dayOfWeek;

            $tasks         = $tasks         ?? [];
            $bookingsByDay = $bookingsByDay  ?? [];

            $prevMonth = $month - 1 < 1  ? 12 : $month - 1;
            $prevYear  = $month - 1 < 1  ? $year - 1 : $year;
            $nextMonth = $month + 1 > 12 ? 1  : $month + 1;
            $nextYear  = $month + 1 > 12 ? $year + 1 : $year;

            $todayDay   = (int) date('j');
            $todayMonth = (int) date('n');
            $todayYear  = (int) date('Y');

            $totalBookings = ($monthBookings ?? collect())->count();
            $totalTasks    = array_sum(array_map('count', $tasks));
        @endphp

        {{-- Top bar --}}
        <div class="top-bar">
            <div class="cal-month-nav">
                <a href="?month={{ $prevMonth }}&year={{ $prevYear }}" class="cal-nav-btn" title="Previous month">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M15 18l-6-6 6-6"/></svg>
                </a>
                <h2 class="month-title">{{ $date->format('F Y') }}</h2>
                <a href="?month={{ $nextMonth }}&year={{ $nextYear }}" class="cal-nav-btn" title="Next month">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M9 18l6-6-6-6"/></svg>
                </a>
            </div>
            <div class="cal-top-actions">
                <a href="?month={{ date('n') }}&year={{ date('Y') }}" class="cal-today-btn">Today</a>
                <button class="btn" onclick="document.getElementById('taskModal').style.display='flex'">
                    <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14m7-7H5"/></svg>
                    Add Task
                </button>
            </div>
        </div>

        {{-- Main layout --}}
        <div class="layout">

            {{-- Big calendar --}}
            <div class="calendar">
                <div class="grid">

                    @foreach(['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $d)
                        <div class="day-header">{{ $d }}</div>
                    @endforeach

                    @for($i = 0; $i < $startDay; $i++)
                        <div class="day-cell day-cell--empty"></div>
                    @endfor

                    @for($day = 1; $day <= $daysInMonth; $day++)
                        @php
                            $isToday = ($day === $todayDay && (int)$month === $todayMonth && (int)$year === $todayYear);
                        @endphp
                        <div class="day-cell {{ $isToday ? 'day-cell--today' : '' }}">
                            <span class="day-num {{ $isToday ? 'day-num--today' : '' }}">{{ $day }}</span>

                            {{-- Bookings --}}
                            @if(isset($bookingsByDay[$day]))
                                @foreach($bookingsByDay[$day] as $bk)
                                    @php
                                        $bkClass = match($bk['status']) {
                                            'accepted'    => 'booking--accepted',
                                            'in_progress' => 'booking--progress',
                                            default       => 'booking--pending',
                                        };
                                    @endphp
                                    <div class="booking {{ $bkClass }}" title="{{ $bk['client'] }} · {{ $bk['service'] }}">
                                        <span class="booking-client">{{ $bk['client'] }}</span>
                                        <span class="booking-time">{{ $bk['time'] }}</span>
                                    </div>
                                @endforeach
                            @endif

                            {{-- Tasks --}}
                            @if(isset($tasks[$day]))
                                @foreach($tasks[$day] as $task)
                                    <div class="task">
                                        <span class="task-title">{{ $task['title'] }}</span>
                                        <span class="task-time">{{ $task['time'] }}</span>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    @endfor

                </div>
            </div>

            {{-- Right sidebar --}}
            <div class="cal-sidebar">

                {{-- Month summary --}}
                <div class="cal-summary-card">
                    <div class="cal-summary-title">{{ $date->format('F') }} Overview</div>
                    <div class="cal-summary-stats">
                        <div class="cal-summary-stat">
                            <span class="cal-summary-num cal-summary-num--teal">{{ $totalBookings }}</span>
                            <span class="cal-summary-lbl">Bookings</span>
                        </div>
                        <div class="cal-summary-divider"></div>
                        <div class="cal-summary-stat">
                            <span class="cal-summary-num cal-summary-num--slate">{{ $totalTasks }}</span>
                            <span class="cal-summary-lbl">Tasks</span>
                        </div>
                    </div>
                    <div class="cal-legend">
                        <span class="cal-legend-item"><span class="cal-legend-dot cal-legend-dot--booking"></span> Booking</span>
                        <span class="cal-legend-item"><span class="cal-legend-dot cal-legend-dot--task"></span> Task</span>
                    </div>
                </div>

                {{-- Upcoming bookings --}}
                <div class="cal-upcoming-card">
                    <div class="cal-upcoming-title">Upcoming Bookings</div>
                    @forelse($upcomingBookings ?? [] as $ub)
                        @php
                            $ubStatusClass = match($ub->status) {
                                'accepted'    => 'cal-ub-dot--accepted',
                                'in_progress' => 'cal-ub-dot--progress',
                                default       => 'cal-ub-dot--pending',
                            };
                            $ubStatusLabel = match($ub->status) {
                                'accepted'    => 'Accepted',
                                'in_progress' => 'In Progress',
                                default       => 'Pending',
                            };
                        @endphp
                        <div class="cal-ub-row">
                            <div class="cal-ub-dot {{ $ubStatusClass }}"></div>
                            <div class="cal-ub-info">
                                <span class="cal-ub-service">{{ Str::limit($ub->service?->title ?? 'Booking', 28) }}</span>
                                <span class="cal-ub-client">{{ $ub->client?->name ?? '—' }}</span>
                                <span class="cal-ub-date">{{ $ub->scheduled_at?->format('M j · g:i a') }}</span>
                            </div>
                            <span class="cal-ub-status">{{ $ubStatusLabel }}</span>
                        </div>
                    @empty
                        <p class="cal-upcoming-empty">No upcoming bookings.</p>
                    @endforelse
                </div>

            </div>

        </div>

        {{-- Add Task Modal --}}
        <div class="modal-overlay" id="taskModal">
            <div class="modal-box">
                <div class="modal-box-header">
                    <h2>Add Task</h2>
                    <button type="button" class="modal-box-close" onclick="document.getElementById('taskModal').style.display='none'">
                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>
                @if(session('success'))
                    <div class="cal-toast-success">{{ session('success') }}</div>
                @endif
                <form method="POST" action="{{ route('worker.calendar.tasks.store') }}">
                    @csrf
                    <div class="field">
                        <label>Task Title</label>
                        <input type="text" name="title" placeholder="e.g. Prepare tools for job" required>
                    </div>
                    <div class="field">
                        <label>Date &amp; Time</label>
                        <input type="datetime-local" name="scheduled_at" required>
                    </div>
                    <div class="field">
                        <label>Notes <span style="font-weight:400;color:#9CA3AF;">(optional)</span></label>
                        <input type="text" name="description" placeholder="Any details...">
                    </div>
                    <div class="modal-actions">
                        <button type="button" class="btn-cancel" onclick="document.getElementById('taskModal').style.display='none'">Cancel</button>
                        <button type="submit" class="btn">Save Task</button>
                    </div>
                </form>
            </div>
        </div>

    </div>

</div>

@push('scripts')
<script>
    document.getElementById('taskModal').addEventListener('click', function (e) {
        if (e.target === this) this.style.display = 'none';
    });
</script>
@endpush
