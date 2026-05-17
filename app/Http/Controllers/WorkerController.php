<?php

namespace App\Http\Controllers;

use App\Models\CalendarTask;
use App\Models\Message;
use App\Models\ServiceCategory;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class WorkerController extends Controller
{
    private function guardPending(): ?RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($user->status === 'pending') {
            return redirect()->route('worker.pending');
        }
        return null;
    }

    public function dashboard(): View|RedirectResponse
    {
        if ($r = $this->guardPending()) return $r;

        /** @var \App\Models\User $worker */
        $worker = Auth::user();

        $now = now();
        $stats = [
            'completed'       => $worker->bookingsAsWorker()->where('status', 'completed')->count(),
            'accepted'        => $worker->bookingsAsWorker()->where('status', 'accepted')->count(),
            'pending'         => $worker->bookingsAsWorker()->where('status', 'pending')->count(),
            'rating'          => $worker->workerProfile?->average_rating ?? 0,
            'earnings_month'  => (float) $worker->bookingsAsWorker()
                ->where('status', 'completed')
                ->whereYear('scheduled_at', $now->year)
                ->whereMonth('scheduled_at', $now->month)
                ->sum('total_price'),
            'jobs_month'      => $worker->bookingsAsWorker()
                ->where('status', 'completed')
                ->whereYear('scheduled_at', $now->year)
                ->whereMonth('scheduled_at', $now->month)
                ->count(),
        ];

        $recentBookings = $worker->bookingsAsWorker()
            ->with(['client', 'service'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentBookings'));
    }

    public function bookings(): View|RedirectResponse
    {
        if ($r = $this->guardPending()) return $r;

        /** @var \App\Models\User $worker */
        $worker   = Auth::user();
        $bookings = $worker->bookingsAsWorker()
            ->with(['client', 'service'])
            ->latest()
            ->get();

        $stats = [
            'pending'   => $bookings->where('status', 'pending')->count(),
            'accepted'  => $bookings->where('status', 'accepted')->count(),
            'completed' => $bookings->where('status', 'completed')->count(),
            'cancelled' => $bookings->where('status', 'cancelled')->count(),
        ];

        return view('bookings', compact('bookings', 'stats'));
    }

    public function profile(): View|RedirectResponse
    {
        if ($r = $this->guardPending()) return $r;

        /** @var \App\Models\User $worker */
        $worker        = Auth::user();
        $workerProfile = $worker->workerProfile;
        $services      = $worker->services()->with(['category', 'reviews'])->get();
        $categories    = ServiceCategory::all();
        $reviews       = $worker->reviewsReceived()->with(['client', 'service'])->latest()->take(10)->get();

        return view('profile', compact('worker', 'workerProfile', 'services', 'categories', 'reviews'));
    }

    public function messages(Request $request): View|RedirectResponse
    {
        if ($r = $this->guardPending()) return $r;

        /** @var \App\Models\User $worker */
        $worker         = Auth::user();
        $conversations  = $this->getConversations($worker->id);

        $activeUserId   = $request->query('user');
        $activeUser     = null;
        $activeMessages = collect();

        if ($activeUserId) {
            $activeUser = User::find($activeUserId);
            if ($activeUser) {
                $activeMessages = Message::where(function ($q) use ($worker, $activeUserId) {
                    $q->where('sender_id', $worker->id)->where('receiver_id', $activeUserId);
                })->orWhere(function ($q) use ($worker, $activeUserId) {
                    $q->where('sender_id', $activeUserId)->where('receiver_id', $worker->id);
                })->orderBy('created_at')->get();

                Message::where('sender_id', $activeUserId)
                    ->where('receiver_id', $worker->id)
                    ->whereNull('read_at')
                    ->update(['read_at' => now()]);
            }
        }

        return view('messages', compact('conversations', 'activeUser', 'activeMessages'));
    }

    public function clients(): View|RedirectResponse
    {
        if ($r = $this->guardPending()) return $r;

        /** @var \App\Models\User $worker */
        $worker = Auth::user();

        $bookingStats = $worker->bookingsAsWorker()
            ->selectRaw('client_id, COUNT(*) as booking_count, MAX(scheduled_at) as last_booking')
            ->groupBy('client_id')
            ->get()
            ->keyBy('client_id');

        $recentBookings = $worker->bookingsAsWorker()
            ->with('service:id,title')
            ->whereIn('client_id', $bookingStats->keys())
            ->orderByDesc('scheduled_at')
            ->get()
            ->groupBy('client_id');

        $clients = User::whereIn('id', $bookingStats->keys())->get()->map(function ($client) use ($bookingStats, $recentBookings) {
            $stat = $bookingStats->get($client->id);
            $client->booking_count   = $stat?->booking_count ?? 0;
            $client->last_booking    = $stat?->last_booking;
            $client->recent_bookings = $recentBookings->get($client->id, collect())->take(5);
            return $client;
        });

        return view('clients', compact('clients'));
    }

    public function calendar(): View|RedirectResponse
    {
        if ($r = $this->guardPending()) return $r;

        /** @var \App\Models\User $worker */
        $worker = Auth::user();
        $month  = (int) request('month', date('n'));
        $year   = (int) request('year', date('Y'));

        $calendarTasks = $worker->calendarTasks()
            ->whereYear('scheduled_at', $year)
            ->whereMonth('scheduled_at', $month)
            ->get();

        $tasks = $calendarTasks
            ->groupBy(fn ($t) => $t->scheduled_at->day)
            ->map(fn ($group) => $group->map(fn ($t) => [
                'title' => $t->title,
                'time'  => $t->scheduled_at->format('g:i a'),
            ])->toArray())
            ->toArray();

        $monthBookings = $worker->bookingsAsWorker()
            ->with(['client', 'service'])
            ->whereIn('status', ['accepted', 'in_progress', 'pending'])
            ->whereYear('scheduled_at', $year)
            ->whereMonth('scheduled_at', $month)
            ->whereNotNull('scheduled_at')
            ->get();

        $bookingsByDay = $monthBookings
            ->groupBy(fn ($b) => $b->scheduled_at->day)
            ->map(fn ($group) => $group->map(fn ($b) => [
                'client'  => explode(' ', $b->client?->name ?? 'Client')[0],
                'service' => $b->service?->title ?? 'Booking',
                'time'    => $b->scheduled_at->format('g:i a'),
                'status'  => $b->status,
            ])->toArray())
            ->toArray();

        $upcomingBookings = $worker->bookingsAsWorker()
            ->with(['client', 'service'])
            ->whereIn('status', ['accepted', 'in_progress', 'pending'])
            ->where('scheduled_at', '>=', now())
            ->whereNotNull('scheduled_at')
            ->orderBy('scheduled_at')
            ->take(5)
            ->get();

        return view('calendar', compact('tasks', 'bookingsByDay', 'upcomingBookings', 'monthBookings'));
    }

    public function storeTask(Request $request): RedirectResponse
    {
        if ($r = $this->guardPending()) return $r;

        /** @var \App\Models\User $worker */
        $worker = Auth::user();

        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'scheduled_at' => 'required|date',
            'description'  => 'nullable|string|max:500',
        ]);

        CalendarTask::create([
            'user_id'      => $worker->id,
            'title'        => $data['title'],
            'scheduled_at' => $data['scheduled_at'],
            'description'  => $data['description'],
        ]);

        return back()->with('success', 'Task added.');
    }

    private function getConversations(int $userId): \Illuminate\Support\Collection
    {
        $sentIds     = Message::where('sender_id', $userId)->pluck('receiver_id');
        $receivedIds = Message::where('receiver_id', $userId)->pluck('sender_id');
        $allIds      = $sentIds->merge($receivedIds)->unique();

        return User::whereIn('id', $allIds)->get()->map(function ($user) use ($userId) {
            $user->last_message = Message::where(function ($q) use ($userId, $user) {
                $q->where('sender_id', $userId)->where('receiver_id', $user->id);
            })->orWhere(function ($q) use ($userId, $user) {
                $q->where('sender_id', $user->id)->where('receiver_id', $userId);
            })->latest()->first();
            return $user;
        });
    }
}
