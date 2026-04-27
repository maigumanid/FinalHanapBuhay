<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite('resources/css/calendar-main.css')

</head>
<body>

    <div class="calendar-main-container">

        <div class="calendar-heading">
            <h1>Schedule</h1>
            <p>Stay Organize and On Track with your Personalized  Schedule</p>
        </div>

        <div>
            @php
    // ── Which month/year to show ──────────────────────
    $month = request('month', date('n'));  // default: current month
    $year  = request('year',  date('Y'));  // default: current year
 
    // Carbon makes date math easy
    $date        = \Carbon\Carbon::createFromDate($year, $month, 1);
    $daysInMonth = $date->daysInMonth;     // e.g. 31
    $startDay    = $date->dayOfWeek;       // 0=Sun ... 6=Sat
 
    // Sample tasks – replace with your DB query later
    $tasks = [
        1  => [['title' => 'Wedding video', 'time' => '08:00 a.m – 03:00 p.m']],
        4  => [['title' => 'Wedding video', 'time' => '08:00 a.m – 03:00 p.m']],
        9  => [['title' => 'Wedding video', 'time' => '06:00 a.m – 03:00 p.m']],
        15 => [['title' => 'Wedding video', 'time' => '08:00 a.m – 03:00 p.m']],
        25 => [['title' => 'Wedding video', 'time' => '08:00 a.m – 03:00 p.m']],
    ];
 
    // Sample reminders – replace with your DB query later
    $reminders = [
        ['name' => 'John Doe', 'note' => 'Completed Job client', 'date' => 'January 2, 2026'],
    ];
 
    // Prev / Next month links
    $prevMonth = $month - 1 < 1  ? 12 : $month - 1;
    $prevYear  = $month - 1 < 1  ? $year - 1 : $year;
    $nextMonth = $month + 1 > 12 ? 1  : $month + 1;
    $nextYear  = $month + 1 > 12 ? $year + 1 : $year;
@endphp
 
{{-- TOP BAR --}}
<div class="top-bar">
    <button class="btn">Month ▾</button>
    <button class="btn" onclick="document.getElementById('modal').style.display='flex'">add task +</button>
    <h1 class="month-title" style="color: #393E46; font-size: 33px; margin-right:50px; margin-bottom: 0; padding-bottom: 0;">{{ $date->format('F, Y') }}</h1>
</div>
 
{{-- MAIN LAYOUT --}}
<div class="layout">
 
    {{-- BIG CALENDAR --}}
    <div class="calendar">
        <div class="grid">
 
            {{-- Day headers --}}
            @foreach(['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $d)
                <div class="day-header">{{ $d }}</div>
            @endforeach
 
            {{-- Blank cells before day 1 --}}
            @for($i = 0; $i < $startDay; $i++)
                <div class="day-cell"></div>
            @endfor
 
            {{-- Day cells --}}
            @for($day = 1; $day <= $daysInMonth; $day++)
                <div class="day-cell">
                    <span class="day-num">{{ $day }}</span>
 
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
 
    {{-- SIDEBAR --}}
    <div class="sidebar">
 
        {{-- MINI CALENDAR --}}
        <div class="mini-card" style="margin-top: -20px;">
            <div class="mini-nav">
                <a href="?month={{ $prevMonth }}&year={{ $prevYear }}">‹</a>
                <span>{{ $date->format('M Y') }}</span>
                <a href="?month={{ $nextMonth }}&year={{ $nextYear }}">›</a>
            </div>
            <div class="mini-grid">
                @foreach(['Su','Mo','Tu','We','Th','Fr','Sa'] as $d)
                    <div class="mini-label">{{ $d }}</div>
                @endforeach
 
                @for($i = 0; $i < $startDay; $i++)
                    <div></div>
                @endfor
 
                @for($d = 1; $d <= $daysInMonth; $d++)
                    @php $isToday = ($d == date('j') && $month == date('n') && $year == date('Y')); @endphp
                    <div class="mini-day {{ $isToday ? 'today' : '' }}">{{ $d }}</div>
                @endfor
            </div>
        </div>
 
        {{-- REMINDERS --}}
        <div class="reminders-card">
            <div class="rem-header">
                <span>Reminders</span>
                <button class="btn-clear">Clear</button>
            </div>
            @forelse($reminders as $r)
                <div class="rem-item">
                    <div>
                        <span class="rem-name">{{ $r['name'] }}</span>
                        <span class="rem-note">{{ $r['note'] }}</span>
                    </div>
                    <span class="rem-date">{{ $r['date'] }}</span>
                </div>
            @empty
                <p style="font-size:.85rem;color:#a0aab4;text-align:center;padding:12px 0">No reminders.</p>
            @endforelse
        </div>
 
    </div>
 
</div>
 
{{-- ADD TASK MODAL --}}
<div class="modal-overlay" id="modal">
    <div class="modal-box">
        <h2>Add New Task</h2>
        <div class="field">
            <label>Task Title</label>
            <input type="text" placeholder="e.g. Wedding video shoot">
        </div>
        <div class="field">
            <label>Date</label>
            <input type="date">
        </div>
        <div class="field-row">
            <div class="field">
                <label>Start Time</label>
                <input type="time">
            </div>
            <div class="field">
                <label>End Time</label>
                <input type="time">
            </div>
        </div>
        <div class="modal-actions">
            <button class="btn-cancel" onclick="document.getElementById('modal').style.display='none'">Cancel</button>
            <button class="btn">Save Task</button>
        </div>
    </div>
</div>
 
           
        </div>
    </div>
    
 {{-- Close modal when clicking outside --}}
<script>
    document.getElementById('modal').addEventListener('click', function(e) {
        if (e.target === this) this.style.display = 'none';
    });
</script>
    
</body>
</html>










