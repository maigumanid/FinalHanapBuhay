<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'reported_id' => 'required|exists:users,id',
            'reason'      => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
        ]);

        abort_if((int) $data['reported_id'] === auth()->id(), 403);

        Report::create([
            'reporter_id' => auth()->id(),
            'reported_id' => $data['reported_id'],
            'reason'      => $data['reason'],
            'description' => $data['description'],
            'status'      => 'pending',
        ]);

        return back()->with('success', 'Report submitted. Our team will review it shortly.');
    }
}
