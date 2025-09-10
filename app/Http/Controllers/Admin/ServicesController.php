<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ServicesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $services = Service::ordered()->get();
            return view('backend.services.index', compact('services'));
        } catch (\Exception $e) {
            Toastr::error('Something went wrong!', 'Error');
            return redirect()->back();
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.services.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'short_description' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'icon' => 'nullable|string|max:100',
            'price' => 'nullable|numeric|min:0',
            'duration' => 'nullable|string|max:100',
            'is_featured' => 'boolean',
            'status' => 'boolean',
            'sort_order' => 'nullable|integer|min:0'
        ]);

        try {
            $data = $request->all();
            
            // Handle image upload
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . Str::slug($request->title) . '.' . $image->getClientOriginalExtension();
                $image->storeAs('public/services', $imageName);
                $data['image'] = 'services/' . $imageName;
            }

            // Generate slug if not provided
            if (empty($data['slug'])) {
                $data['slug'] = Str::slug($request->title);
            }

            // Ensure unique slug
            $originalSlug = $data['slug'];
            $counter = 1;
            while (Service::where('slug', $data['slug'])->exists()) {
                $data['slug'] = $originalSlug . '-' . $counter;
                $counter++;
            }

            Service::create($data);

            Toastr::success('Service created successfully!', 'Success');
            return redirect()->route('admin.services.index');
        } catch (\Exception $e) {
            Toastr::error('Something went wrong!', 'Error');
            return redirect()->back()->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        return view('backend.services.show', compact('service'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Service $service)
    {
        return view('backend.services.edit', compact('service'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Service $service)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'short_description' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'icon' => 'nullable|string|max:100',
            'price' => 'nullable|numeric|min:0',
            'duration' => 'nullable|string|max:100',
            'is_featured' => 'boolean',
            'status' => 'boolean',
            'sort_order' => 'nullable|integer|min:0'
        ]);

        try {
            $data = $request->all();
            
            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image
                if ($service->image && Storage::exists('public/' . $service->image)) {
                    Storage::delete('public/' . $service->image);
                }
                
                $image = $request->file('image');
                $imageName = time() . '_' . Str::slug($request->title) . '.' . $image->getClientOriginalExtension();
                $image->storeAs('public/services', $imageName);
                $data['image'] = 'services/' . $imageName;
            }

            // Generate slug if not provided or if title changed
            if (empty($data['slug']) || $service->title !== $request->title) {
                $data['slug'] = Str::slug($request->title);
            }

            // Ensure unique slug (excluding current service)
            $originalSlug = $data['slug'];
            $counter = 1;
            while (Service::where('slug', $data['slug'])->where('id', '!=', $service->id)->exists()) {
                $data['slug'] = $originalSlug . '-' . $counter;
                $counter++;
            }

            $service->update($data);

            Toastr::success('Service updated successfully!', 'Success');
            return redirect()->route('admin.services.index');
        } catch (\Exception $e) {
            Toastr::error('Something went wrong!', 'Error');
            return redirect()->back()->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service)
    {
        try {
            // Delete image if exists
            if ($service->image && Storage::exists('public/' . $service->image)) {
                Storage::delete('public/' . $service->image);
            }

            $service->delete();

            // Check if request expects JSON response
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Service deleted successfully!'
                ]);
            }

            Toastr::success('Service deleted successfully!', 'Success');
            return redirect()->route('admin.services.index');
        } catch (\Exception $e) {
            // Check if request expects JSON response
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong!'
                ], 500);
            }

            Toastr::error('Something went wrong!', 'Error');
            return redirect()->back();
        }
    }

    /**
     * Toggle service status
     */
    public function toggleStatus(Service $service)
    {
        try {
            $service->update(['status' => !$service->status]);
            
            $status = $service->status ? 'activated' : 'deactivated';
            Toastr::success("Service {$status} successfully!", 'Success');
            return redirect()->back();
        } catch (\Exception $e) {
            Toastr::error('Something went wrong!', 'Error');
            return redirect()->back();
        }
    }

    /**
     * Toggle featured status
     */
    public function toggleFeatured(Service $service)
    {
        try {
            $service->update(['is_featured' => !$service->is_featured]);
            
            $status = $service->is_featured ? 'featured' : 'unfeatured';
            Toastr::success("Service {$status} successfully!", 'Success');
            return redirect()->back();
        } catch (\Exception $e) {
            Toastr::error('Something went wrong!', 'Error');
            return redirect()->back();
        }
    }
}
