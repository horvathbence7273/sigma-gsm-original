<?php

namespace App\Http\Controllers;

use App\Http\Requests\ServiceRequest;
use App\Http\Resources\ServiceResource;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Service::all();
        return ServiceResource::collection($data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ServiceRequest $request)
    {
        if (!Gate::allows("services.store")) {
            abort(403);
        }

        $data = $request->validated();

        $service = Service::create($data);
        return new ServiceResource($service);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = Service::findOrFail($id);

        return new ServiceResource($data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ServiceRequest $request, string $id)
    {
        $service = Service::findOrFail($id);
        Gate::authorize("services.update",$service);
        
        $data = $request->validated();
        $service->update($data);
        
        $service->load("user");

        $resource =  new ServiceResource($service);
        return $resource;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        
        $data = Service::findOrFail($id);
        Gate::authorize("services.destroy",$data);
        $data->delete();
        return response()->noContent();
    }
}
