<?php

namespace App\Http\Controllers;

use App\Models\ServiceCategory;
use App\Models\WorkerProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class WorkerProfileController extends Controller
{
    public function showCompleteProfile(): View|RedirectResponse
    {
        /** @var \App\Models\User $worker */
        $worker = Auth::user();

        // If they already have a profile with basic info filled in, redirect to pending
        if ($worker->workerProfile && $worker->workerProfile->phone) {
            return redirect()->route('worker.pending');
        }

        $categories = ServiceCategory::orderBy('name')->get();
        return view('worker.complete-profile', compact('worker', 'categories'));
    }

    public function storeCompleteProfile(Request $request): RedirectResponse
    {
        /** @var \App\Models\User $worker */
        $worker = Auth::user();

        $data = $request->validate([
            'full_name'           => 'required|string|max:100',
            'phone'               => 'required|string|max:20',
            'address'             => 'required|string|max:200',
            'barangay'            => 'required|string|max:100',
            'city'                => 'required|string|max:100',
            'category_id'         => 'required|exists:service_categories,id',
            'years_of_experience' => 'required|integer|min:0|max:50',
            'bio'                 => 'required|string|min:30|max:1000',
            'gov_id_type'         => 'required|string|max:50',
            'gov_id_number'       => 'required|string|max:50',
            'gov_id_upload'       => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'credential_upload'   => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'portfolio_images.*'  => 'nullable|file|mimes:jpg,jpeg,png|max:4096',
            'profile_photo'       => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Handle file uploads
        $govIdPath    = $request->file('gov_id_upload')->store('worker-ids', 'public');
        $credPath     = $request->hasFile('credential_upload')
            ? $request->file('credential_upload')->store('worker-credentials', 'public')
            : null;

        $portfolioPaths = [];
        if ($request->hasFile('portfolio_images')) {
            foreach ($request->file('portfolio_images') as $img) {
                $portfolioPaths[] = $img->store('worker-portfolio', 'public');
            }
        }

        $profilePhotoPath = $worker->profile_photo;
        if ($request->hasFile('profile_photo')) {
            $profilePhotoPath = $request->file('profile_photo')->store('profile-photos', 'public');
            $worker->update(['profile_photo' => $profilePhotoPath]);
        }

        WorkerProfile::updateOrCreate(
            ['user_id' => $worker->id],
            [
                'full_name'           => $data['full_name'],
                'phone'               => $data['phone'],
                'address'             => $data['address'],
                'barangay'            => $data['barangay'],
                'city'                => $data['city'],
                'category_id'         => $data['category_id'],
                'years_of_experience' => $data['years_of_experience'],
                'bio'                 => $data['bio'],
                'gov_id_type'         => $data['gov_id_type'],
                'gov_id_number'       => $data['gov_id_number'],
                'gov_id_upload'       => $govIdPath,
                'credential_upload'   => $credPath,
                'portfolio_images'    => $portfolioPaths ?: null,
            ]
        );

        return redirect()->route('worker.pending')
            ->with('success', 'Verification details submitted! Our team will review your application shortly.');
    }
}
