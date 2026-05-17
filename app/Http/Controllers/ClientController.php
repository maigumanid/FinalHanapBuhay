<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function home(): View
    {
        /** @var \App\Models\User $client */
        $client = Auth::user();

        $stats = [
            'active'    => $client->bookingsAsClient()
                ->whereIn('status', ['pending', 'accepted', 'in_progress'])
                ->count(),
            'completed' => $client->bookingsAsClient()->where('status', 'completed')->count(),
            'providers' => User::where('role', 'worker')->where('status', 'active')->count(),
            'upcoming'  => $client->bookingsAsClient()
                ->whereIn('status', ['pending', 'accepted'])
                ->where('scheduled_at', '>=', now())
                ->where('scheduled_at', '<=', now()->addWeek())
                ->count(),
        ];

        $approvedWorkerScope = fn($q) => $q->where('status', 'active')
            ->whereHas('workerApproval', fn($qa) => $qa->where('status', 'approved'));

        // Individual featured service listings (1 card = 1 service)
        $featuredServices = Service::where('status', 'approved')
            ->where('is_available', true)
            ->whereHas('worker', $approvedWorkerScope)
            ->with(['worker.workerProfile', 'category'])
            ->inRandomOrder()
            ->take(6)
            ->get();

        // Trending: most-booked services in the past 30 days
        $trendingServices = Service::where('status', 'approved')
            ->where('is_available', true)
            ->whereHas('worker', $approvedWorkerScope)
            ->with(['worker.workerProfile', 'category'])
            ->withCount(['bookings as recent_bookings_count' => fn($q) => $q->where('created_at', '>=', now()->subDays(30))])
            ->orderByDesc('recent_bookings_count')
            ->take(4)
            ->get()
            ->filter(fn($s) => $s->recent_bookings_count > 0);

        // Top-rated this week: services with highest avg rating from reviews this week
        $topRatedThisWeek = Service::where('status', 'approved')
            ->where('is_available', true)
            ->whereHas('worker', $approvedWorkerScope)
            ->whereHas('reviews', fn($q) => $q->where('created_at', '>=', now()->subWeek()))
            ->with(['worker.workerProfile', 'category', 'reviews'])
            ->withCount('reviews')
            ->get()
            ->sortByDesc(fn($s) => $s->service_rating)
            ->take(4)
            ->values();

        // Top-rated workers spotlight (panel list)
        $topWorkers = User::where('role', 'worker')
            ->where('status', 'active')
            ->whereHas('workerApproval', fn($q) => $q->where('status', 'approved'))
            ->whereHas('services', fn($q) => $q->where('status', 'approved')->where('is_available', true))
            ->with(['workerProfile.category', 'services' => fn($q) => $q->where('status', 'approved')->where('is_available', true)])
            ->get()
            ->sortByDesc(fn($w) => $w->workerProfile?->average_rating ?? 0)
            ->take(4)
            ->values();

        $recentBookings = $client->bookingsAsClient()
            ->with(['worker', 'service'])
            ->latest()
            ->take(3)
            ->get();

        $categories = ServiceCategory::withCount([
            'services' => fn($q) => $q->where('status', 'approved')->where('is_available', true),
        ])->get();

        return view('client-home', compact(
            'stats', 'featuredServices', 'trendingServices',
            'topRatedThisWeek', 'topWorkers', 'recentBookings', 'categories'
        ));
    }

    public function bookings(Request $request): View
    {
        /** @var \App\Models\User $client */
        $client = Auth::user();
        $query  = $client->bookingsAsClient()->with(['worker', 'service', 'review'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->get();

        return view('client-booking', compact('bookings'));
    }

    public function services(Request $request): View
    {
        $query = Service::where('status', 'approved')
            ->where('is_available', true)
            ->whereHas('worker', fn($q) => $q->where('status', 'active')
                ->whereHas('workerApproval', fn($qa) => $qa->where('status', 'approved')))
            ->with(['worker.workerProfile', 'category']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                  ->orWhere('description', 'like', "%$search%")
                  ->orWhereHas('worker', fn($wq) => $wq->where('name', 'like', "%$search%"));
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $services   = $query->latest()->get();
        $categories = ServiceCategory::all();

        return view('client-services', compact('services', 'categories'));
    }

    public function messages(Request $request): View
    {
        /** @var \App\Models\User $client */
        $client        = Auth::user();
        $conversations = $this->getConversations($client->id);

        $activeUserId   = $request->query('user');
        $activeUser     = null;
        $activeMessages = collect();

        if ($activeUserId) {
            $activeUser = User::find($activeUserId);
            if ($activeUser) {
                $activeMessages = Message::where(function ($q) use ($client, $activeUserId) {
                    $q->where('sender_id', $client->id)->where('receiver_id', $activeUserId);
                })->orWhere(function ($q) use ($client, $activeUserId) {
                    $q->where('sender_id', $activeUserId)->where('receiver_id', $client->id);
                })->orderBy('created_at')->get();

                Message::where('sender_id', $activeUserId)
                    ->where('receiver_id', $client->id)
                    ->whereNull('read_at')
                    ->update(['read_at' => now()]);
            }
        }

        return view('client-message', compact('conversations', 'activeUser', 'activeMessages'));
    }

    public function profile(): View
    {
        /** @var \App\Models\User $client */
        $client = Auth::user();
        return view('client-profile', compact('client'));
    }

    public function workerProfile(User $worker): JsonResponse
    {
        abort_if($worker->role !== 'worker', 404);

        $profile  = $worker->workerProfile;
        $services = $worker->services()
            ->with(['category', 'reviews' => fn($q) => $q->with('client')->latest()->limit(5)])
            ->where('status', 'approved')
            ->where('is_available', true)
            ->get()
            ->map(fn($svc) => [
                'id'           => $svc->id,
                'title'        => $svc->title,
                'description'  => $svc->description,
                'price'        => $svc->price,
                'price_type'   => $svc->price_type,
                'category'     => $svc->category?->name,
                'svc_rating'   => $svc->service_rating,
                'svc_reviews'  => $svc->service_review_count,
                'reviews'      => $svc->reviews->map(fn($r) => [
                    'client'  => $r->client?->name ?? 'Anonymous',
                    'rating'  => $r->rating,
                    'comment' => $r->comment,
                    'date'    => $r->created_at->format('M j, Y'),
                ]),
            ]);

        $completedJobs = $worker->bookingsAsWorker()->where('status', 'completed')->count();

        return response()->json([
            'id'            => $worker->id,
            'name'          => $worker->name,
            'bio'           => $profile?->bio,
            'city'          => $profile?->city ?? 'Tagum City',
            'barangay'      => $profile?->barangay,
            'phone'         => $profile?->phone,
            'years_exp'     => $profile?->years_of_experience ?? 0,
            'id_verified'   => $profile?->id_verified ?? false,
            'avg_rating'    => $profile?->average_rating ?? 0,
            'total_reviews' => $profile?->total_reviews ?? 0,
            'completed_jobs'=> $completedJobs,
            'services'      => $services,
        ]);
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
