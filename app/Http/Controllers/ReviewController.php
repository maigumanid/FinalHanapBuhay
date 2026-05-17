<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Booking $booking): RedirectResponse
    {
        abort_if($booking->client_id !== Auth::id(), 403);
        abort_if($booking->status !== 'completed', 403);
        abort_if($booking->review()->exists(), 403);

        $data = $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        Review::create([
            'booking_id' => $booking->id,
            'client_id'  => Auth::id(),
            'worker_id'  => $booking->worker_id,
            'service_id' => $booking->service_id,
            'rating'     => $data['rating'],
            'comment'    => $data['comment'],
        ]);

        // Recompute worker overall average from all their reviews
        $profile = $booking->worker->workerProfile;
        if ($profile) {
            $allReviews = $booking->worker->reviewsReceived();
            $profile->update([
                'average_rating' => round($allReviews->avg('rating') ?? 0, 2),
                'total_reviews'  => $allReviews->count(),
            ]);
        }

        return back()->with('success', 'Review submitted. Thank you for your feedback!');
    }
}
