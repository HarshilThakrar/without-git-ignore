<?php

namespace Modules\Services\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Services\Entities\Service;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Storage;

class ServicesController extends Controller
{
public function index()
{
    try {
        $services = [];

        if (isModuleActive('Org')) {
            // Agar Org module active hai to Org specific view
            $data['services'] = \Modules\Services\Entities\Service::all();
            return view('org::services.org_service_list', $data);
        }

        // Normal backend services view
        $services = \Modules\Services\Entities\Service::all();
        return view('services::service_list', compact('services'));

    } catch (\Exception $e) {
        Toastr::error(trans('common.Operation failed'), trans('common.Failed'));
        return redirect()->back();
    }
}



    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->only(['title', 'description']);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('services', 'public');
            $data['image'] = $path;
        }

        $service = Service::create($data);
        return response()->json($service, 201);
    }

    public function show($id)
    {
        return response()->json(Service::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $request->validate([
            'title'       => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->only(['title', 'description']);

        if ($request->hasFile('image')) {
            // Purana image delete karna ho to:
            if ($service->image && Storage::disk('public')->exists($service->image)) {
                Storage::disk('public')->delete($service->image);
            }
            $path = $request->file('image')->store('services', 'public');
            $data['image'] = $path;
        }

        $service->update($data);
        return response()->json($service);
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);

        if ($service->image && Storage::disk('public')->exists($service->image)) {
            Storage::disk('public')->delete($service->image);
        }

        $service->delete();
        return response()->json(null, 204);
    }
    public function getAllServicesData(Request $request)
{
    $services = Service::query();

    return datatables()->of($services)
        ->addIndexColumn()
        ->editColumn('status', function ($row) {
            return $row->status == 1 ? 'Active' : 'Inactive';
        })
        ->addColumn('action', function ($row) {
            $btn = '';
            if (permissionCheck('services.edit')) {
                $btn .= '<a href="'.route('services.edit', $row->id).'" class="btn btn-sm btn-info">Edit</a> ';
            }
            if (permissionCheck('services.destroy')) {
                $btn .= '<a href="#" data-id="'.$row->id.'" class="btn btn-sm btn-danger deleteServiceBtn">Delete</a>';
            }
            return $btn;
        })
        ->rawColumns(['status','action'])
        ->make(true);
}

}
