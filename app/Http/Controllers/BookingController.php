<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\CalendarTask;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'worker_id'      => 'required|exists:users,id',
            'service_id'     => 'required|exists:services,id',
            'location'       => 'nullable|string|max:255',
            'notes'          => 'nullable|string',
            'scheduled_date' => 'required|date|after:today',
            'scheduled_time' => 'required|date_format:H:i',
        ]);

        $service = Service::findOrFail($data['service_id']);

        abort_if($service->worker_id !== (int) $data['worker_id'], 422, 'Service does not belong to this worker.');
        abort_if(!$service->is_available, 422, 'This service is not currently available.');
        /** @var \App\Models\User $authUser */
        $authUser = Auth::user();
        abort_if($authUser->booking_restricted, 403, 'Your account is currently restricted from creating bookings.');

        $scheduledAt = $data['scheduled_date'] . ' ' . $data['scheduled_time'] . ':00';

        Booking::create([
            'client_id'    => Auth::id(),
            'worker_id'    => $service->worker_id,
            'service_id'   => $service->id,
            'location'     => $data['location'] ?? null,
            'notes'        => $data['notes'] ?? null,
            'scheduled_at' => $scheduledAt,
            'total_price'  => $service->price,
            'status'       => 'pending',
        ]);

        return redirect()->route('client.bookings')->with('success', 'Booking submitted! Waiting for worker confirmation.');
    }

    public function accept(Booking $booking): RedirectResponse
    {
        abort_if($booking->worker_id !== Auth::id(), 403);
        $booking->update(['status' => 'accepted']);

        if (! $booking->calendarTask()->exists()) {
            CalendarTask::create([
                'user_id'      => Auth::id(),
                'booking_id'   => $booking->id,
                'title'        => ($booking->service->title ?? 'Service') . ' – ' . ($booking->client->name ?? 'Client'),
                'scheduled_at' => $booking->scheduled_at,
            ]);
        }

        return back()->with('success', 'Booking accepted.');
    }

    public function reject(Booking $booking): RedirectResponse
    {
        abort_if($booking->worker_id !== Auth::id(), 403);
        $booking->update(['status' => 'cancelled']);
        return back()->with('success', 'Booking rejected.');
    }

    public function cancel(Booking $booking): RedirectResponse
    {
        abort_if($booking->client_id !== Auth::id(), 403);
        abort_if(!in_array($booking->status, ['pending', 'accepted']), 403);
        $booking->update(['status' => 'cancelled']);
        return back()->with('success', 'Booking cancelled.');
    }

    public function complete(Booking $booking): RedirectResponse
    {
        abort_if($booking->worker_id !== Auth::id(), 403);
        abort_if($booking->status !== 'accepted', 403);
        $booking->update(['status' => 'completed']);
        return back()->with('success', 'Booking marked as completed.');
    }
}
