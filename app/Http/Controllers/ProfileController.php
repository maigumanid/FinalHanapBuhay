<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function updateClient(Request $request): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email,' . $user->id,
            'phone'         => 'nullable|string|max:20',
            'address'       => 'nullable|string|max:255',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $update = [
            'name'    => $data['name'],
            'email'   => $data['email'],
            'phone'   => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
        ];

        if ($request->hasFile('profile_photo')) {
            $update['profile_photo'] = $request->file('profile_photo')
                ->store('profile-photos', 'public');
        }

        $user->update($update);

        return back()->with('success', 'Profile updated.');
    }

    public function updateWorker(Request $request): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'bio'           => 'nullable|string',
            'phone'         => 'nullable|string|max:20',
            'city'          => 'nullable|string|max:100',
            'address'       => 'nullable|string|max:255',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $update = ['name' => $data['name']];

        if ($request->hasFile('profile_photo')) {
            $update['profile_photo'] = $request->file('profile_photo')
                ->store('profile-photos', 'public');
        }

        $user->update($update);

        $user->workerProfile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'bio'     => $data['bio'],
                'phone'   => $data['phone'],
                'city'    => $data['city'],
                'address' => $data['address'],
            ]
        );

        return back()->with('success', 'Profile updated.');
    }

    public function changePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->update(['password' => $request->password]);

        return back()->with('success', 'Password changed successfully.');
    }
}
