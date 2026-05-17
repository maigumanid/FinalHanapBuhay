<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => 'required|exists:service_categories,id',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'price'       => 'required|numeric|min:0',
            'price_type'  => 'required|in:fixed,hourly,negotiable',
            'image'       => 'nullable|file|mimes:jpg,jpeg,png|max:3072',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('service-images', 'public');
        }

        Service::create([
            'worker_id'    => Auth::id(),
            'category_id'  => $data['category_id'],
            'title'        => $data['title'],
            'description'  => $data['description'] ?? null,
            'price'        => $data['price'],
            'price_type'   => $data['price_type'],
            'is_available' => true,
            'status'       => 'pending',  // goes into approval queue
            'image'        => $imagePath,
        ]);

        return back()->with('success', 'Listing submitted for review. It will appear publicly once approved by our team.');
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        abort_if($service->worker_id !== Auth::id(), 403);

        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string|max:1000',
            'price'        => 'required|numeric|min:0',
            'price_type'   => 'required|in:fixed,hourly,negotiable',
            'is_available' => 'nullable|boolean',
            'image'        => 'nullable|file|mimes:jpg,jpeg,png|max:3072',
        ]);

        $updateData = [
            'title'        => $data['title'],
            'description'  => $data['description'] ?? null,
            'price'        => $data['price'],
            'price_type'   => $data['price_type'],
            'is_available' => $request->boolean('is_available', $service->is_available),
            // re-submits to pending if content changed
            'status'       => 'pending',
        ];

        if ($request->hasFile('image')) {
            $updateData['image'] = $request->file('image')->store('service-images', 'public');
        }

        $service->update($updateData);

        return back()->with('success', 'Listing updated and re-submitted for review.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        abort_if($service->worker_id !== Auth::id(), 403);
        $service->delete();
        return back()->with('success', 'Service listing removed.');
    }
}
