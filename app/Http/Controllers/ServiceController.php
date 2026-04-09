<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'short_description' => 'required|string',
            'full_description' => 'required|string',
            'price_details' => 'nullable|string|max:255',
            'duration' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'is_active' => 'boolean'
        ]);

        $service = new Service();
        $service->name = $validated['name'];
        $service->slug = Str::slug($validated['name']) . '-' . uniqid();
        $service->short_description = $validated['short_description'];
        $service->full_description = $validated['full_description'];
        $service->price_details = $validated['price_details'];
        $service->duration = $validated['duration'];
        $service->is_active = $request->has('is_active');

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('services', 'public');
            $service->image_path = $path;
        }

        $service->save();

        return redirect()->route('admin.services.index')->with('success', 'Service created successfully.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'short_description' => 'required|string',
            'full_description' => 'required|string',
            'price_details' => 'nullable|string|max:255',
            'duration' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'is_active' => 'boolean'
        ]);

        $service->name = $validated['name'];
        // Update slug if name changes
        if ($service->isDirty('name')) {
            $service->slug = Str::slug($validated['name']) . '-' . uniqid();
        }
        
        $service->short_description = $validated['short_description'];
        $service->full_description = $validated['full_description'];
        $service->price_details = $validated['price_details'];
        $service->duration = $validated['duration'];
        $service->is_active = $request->has('is_active');

        if ($request->hasFile('image')) {
            // Delete old image
            if ($service->image_path && Storage::disk('public')->exists($service->image_path)) {
                Storage::disk('public')->delete($service->image_path);
            }
            $path = $request->file('image')->store('services', 'public');
            $service->image_path = $path;
        }

        $service->save();

        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service)
    {
        if ($service->image_path && Storage::disk('public')->exists($service->image_path)) {
            Storage::disk('public')->delete($service->image_path);
        }
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Service deleted successfully.');
    }
}
