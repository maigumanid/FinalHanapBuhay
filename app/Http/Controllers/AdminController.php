<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Report;
use App\Models\Service;
use App\Models\User;
use App\Models\WorkerApproval;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $stats = [
            'total'              => User::whereIn('role', ['client', 'worker'])->count(),
            'workers'            => User::where('role', 'worker')->count(),
            'active_workers'     => User::where('role', 'worker')->where('status', 'active')->count(),
            'clients'            => User::where('role', 'client')->count(),
            'pending_approvals'  => WorkerApproval::where('status', 'pending')->count(),
            'pending_listings'   => Service::where('status', 'pending')->count(),
            'open_reports'       => Report::where('status', 'pending')->count(),
            'completed_bookings' => Booking::where('status', 'completed')->count(),
            'suspended_users'    => User::where('status', 'suspended')->count(),
            'warned_users'       => User::where('warning_count', '>', 0)->count(),
        ];

        $topWorkers = User::where('role', 'worker')
            ->where('status', 'active')
            ->with('workerProfile')
            ->get()
            ->sortByDesc(fn($u) => $u->workerProfile?->average_rating ?? 0)
            ->take(5);

        $popularServices = Service::with(['worker', 'category'])
            ->withCount('bookings')
            ->orderByDesc('bookings_count')
            ->take(5)
            ->get();

        return view('admin-dashboard', compact('stats', 'topWorkers', 'popularServices'));
    }

    public function approval(Request $request): View
    {
        $filter = $request->query('status', 'all');

        $query = WorkerApproval::with('worker')->latest();

        if ($filter !== 'all') {
            $query->where('status', $filter);
        }

        $approvals     = $query->get();
        $approvalStats = [
            'pending'  => WorkerApproval::where('status', 'pending')->count(),
            'approved' => WorkerApproval::where('status', 'approved')->count(),
            'rejected' => WorkerApproval::where('status', 'rejected')->count(),
            'total'    => WorkerApproval::count(),
        ];

        return view('admin-approval', compact('approvals', 'approvalStats'));
    }

    public function approveWorker(User $user): RedirectResponse
    {
        $user->update(['status' => 'active']);
        $user->workerApproval()->updateOrCreate(
            ['worker_id' => $user->id],
            ['status' => 'approved', 'admin_id' => Auth::id(), 'reviewed_at' => now()]
        );
        return back()->with('success', "{$user->name} has been approved as a worker.");
    }

    public function rejectWorker(User $user, Request $request): RedirectResponse
    {
        $request->validate(['notes' => 'nullable|string|max:500']);
        $user->update(['status' => 'suspended']);
        $user->workerApproval()->updateOrCreate(
            ['worker_id' => $user->id],
            [
                'status'      => 'rejected',
                'admin_id'    => Auth::id(),
                'reviewed_at' => now(),
                'notes'       => $request->notes,
            ]
        );
        return back()->with('success', "{$user->name}'s application has been rejected.");
    }

    public function users(Request $request): View
    {
        $filter = $request->query('role', 'all');
        $search = $request->query('search', '');

        $query = User::whereIn('role', ['client', 'worker'])->latest();

        if ($filter !== 'all') {
            $query->where('role', $filter);
        }

        if ($search) {
            $query->where(fn($q) => $q->where('name', 'like', "%$search%")
                ->orWhere('email', 'like', "%$search%"));
        }

        $users     = $query->get();
        $userStats = [
            'warning'   => User::whereIn('role', ['client', 'worker'])->where('warning_count', '>', 0)->count(),
            'suspended' => User::whereIn('role', ['client', 'worker'])->where('status', 'suspended')->count(),
            'muted'     => User::whereIn('role', ['client', 'worker'])->where('messaging_muted', true)->count(),
            'total'     => User::whereIn('role', ['client', 'worker'])->count(),
        ];

        return view('admin-user-management', compact('users', 'userStats'));
    }

    public function warnUser(User $user, Request $request): RedirectResponse
    {
        $request->validate(['note' => 'nullable|string|max:500']);
        $user->increment('warning_count');
        if ($request->filled('note')) {
            $user->update(['moderation_note' => $request->note]);
        }
        return back()->with('success', "Warning issued to {$user->name} (total: {$user->warning_count}).");
    }

    public function suspendUser(User $user, Request $request): RedirectResponse
    {
        $request->validate([
            'duration' => 'required|in:3,7,14,permanent,custom',
            'reason'   => 'nullable|string|max:500',
            'custom_days' => 'nullable|integer|min:1|max:365',
        ]);

        $suspendedUntil = null;
        if ($request->duration !== 'permanent') {
            $days = $request->duration === 'custom'
                ? (int) $request->custom_days
                : (int) $request->duration;
            $suspendedUntil = now()->addDays($days);
        }

        $user->update([
            'status'          => 'suspended',
            'suspended_until' => $suspendedUntil,
            'ban_reason'      => $request->reason,
        ]);

        $label = $suspendedUntil ? 'until ' . $suspendedUntil->format('M j, Y') : 'permanently';
        return back()->with('success', "{$user->name} has been suspended {$label}.");
    }

    public function unsuspendUser(User $user): RedirectResponse
    {
        $user->update([
            'status'          => 'active',
            'suspended_until' => null,
            'ban_reason'      => null,
        ]);
        return back()->with('success', "{$user->name} has been unsuspended.");
    }

    public function deleteUser(User $user): RedirectResponse
    {
        abort_if($user->role === 'admin', 403, 'Cannot delete admin accounts.');
        $user->delete();
        return back()->with('success', 'User has been deleted.');
    }

    public function reports(Request $request): View
    {
        $filter = $request->query('status', 'all');

        $query = Report::with(['reporter', 'reported'])->latest();

        if ($filter !== 'all') {
            $query->where('status', $filter);
        }

        $reports     = $query->get();
        $reportStats = [
            'pending'   => Report::where('status', 'pending')->count(),
            'resolved'  => Report::where('status', 'resolved')->count(),
            'dismissed' => Report::where('status', 'dismissed')->count(),
            'total'     => Report::count(),
        ];

        return view('admin-report-profile', compact('reports', 'reportStats'));
    }

    public function listings(Request $request): View
    {
        $filter = $request->query('status', 'pending');
        $search = $request->query('search', '');

        $query = Service::with(['worker', 'category'])->latest();

        if ($filter !== 'all') {
            $query->where('status', $filter);
        }

        if ($search) {
            $query->where(fn ($q) => $q
                ->where('title', 'like', "%$search%")
                ->orWhereHas('worker', fn ($wq) => $wq->where('name', 'like', "%$search%"))
            );
        }

        $listings = $query->paginate(15);

        $listingStats = [
            'pending'  => Service::where('status', 'pending')->count(),
            'approved' => Service::where('status', 'approved')->count(),
            'rejected' => Service::where('status', 'rejected')->count(),
        ];

        return view('admin-listings', compact('listings', 'listingStats', 'filter', 'search'));
    }

    public function approveListing(Service $service): RedirectResponse
    {
        $service->update([
            'status'           => 'approved',
            'approved_by'      => Auth::id(),
            'approved_at'      => now(),
            'rejection_reason' => null,
        ]);
        return back()->with('success', "\"{$service->title}\" has been approved and is now publicly visible.");
    }

    public function rejectListing(Service $service, Request $request): RedirectResponse
    {
        $request->validate(['reason' => 'nullable|string|max:500']);
        $service->update([
            'status'           => 'rejected',
            'approved_by'      => Auth::id(),
            'approved_at'      => now(),
            'rejection_reason' => $request->reason,
        ]);
        return back()->with('success', "\"{$service->title}\" has been rejected.");
    }

    public function takedownListing(Service $service, Request $request): RedirectResponse
    {
        $request->validate(['reason' => 'nullable|string|max:500']);
        $service->update([
            'status'           => 'rejected',
            'is_available'     => false,
            'approved_by'      => Auth::id(),
            'approved_at'      => now(),
            'rejection_reason' => $request->reason ?? 'Admin takedown.',
        ]);
        return back()->with('success', "\"{$service->title}\" has been taken down.");
    }

    public function resolveReport(Report $report, Request $request): RedirectResponse
    {
        $request->validate([
            'action'   => 'required|in:warn,suspend,dismiss',
            'duration' => 'nullable|in:3,7,14,permanent',
            'note'     => 'nullable|string|max:500',
        ]);

        if ($request->action === 'warn') {
            $report->reported->increment('warning_count');
            if ($request->filled('note')) {
                $report->reported->update(['moderation_note' => $request->note]);
            }
            $report->update(['status' => 'resolved']);
        } elseif ($request->action === 'suspend') {
            $suspendedUntil = null;
            if ($request->duration && $request->duration !== 'permanent') {
                $suspendedUntil = now()->addDays((int) $request->duration);
            }
            $report->reported->update([
                'status'          => 'suspended',
                'suspended_until' => $suspendedUntil,
                'ban_reason'      => $request->note ?? "Suspended following report #{$report->id}.",
            ]);
            $report->update(['status' => 'resolved']);
        } else {
            $report->update(['status' => 'dismissed']);
        }

        return back()->with('success', 'Report has been resolved.');
    }

    public function adminProfile(): View
    {
        return view('admin-profile', ['admin' => Auth::user()]);
    }

    public function adminProfileUpdate(Request $request): RedirectResponse
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'profile_photo' => 'nullable|image|max:2048',
        ]);

        $data = ['name' => $request->name];

        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->store('profile-photos', 'public');
            $data['profile_photo'] = $path;
        }

        Auth::user()->update($data);
        return back()->with('success', 'Profile updated successfully.');
    }

    public function adminPasswordChange(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        Auth::user()->update([
            'password' => bcrypt($request->password),
        ]);

        return back()->with('success', 'Password changed successfully.');
    }

    public function workerProfile(User $user): View
    {
        abort_if($user->role !== 'worker', 404);
        $workerProfile = $user->workerProfile;
        $services      = $user->services()->with(['category', 'reviews.client'])->where('status', 'approved')->get();
        $reviews       = $user->reviewsReceived()->with(['client', 'service'])->latest()->take(20)->get();
        return view('admin-worker-profile', compact('user', 'workerProfile', 'services', 'reviews'));
    }
}
