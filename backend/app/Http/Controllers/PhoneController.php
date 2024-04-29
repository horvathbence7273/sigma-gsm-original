<?php

namespace App\Http\Controllers;

use App\Http\Requests\PhoneRequest;
use App\Http\Resources\PhoneResource;
use App\Models\Phone;
use GuzzleHttp\Promise\Create;
use GuzzleHttp\Psr7\Query;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PhoneController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $query = Phone::query();

    if ($request->has('price_sort')) {
        $priceSort = $request->input('price_sort');
        if ($priceSort === 'asc') {
            $query->orderBy('price', 'asc');
        } elseif ($priceSort === 'desc') {
            $query->orderBy('price', 'desc');
        }
    }

    if ($request->has('name_sort')) {
        $nameSort = $request->input('name_sort');
        if ($nameSort === 'asc') {
            $query->orderBy('name', 'asc');
        } elseif ($nameSort === 'desc') {
            $query->orderBy('name', 'desc');
        }
    }

    $data = $query->paginate(9)->withPath("phones");
    
    return PhoneResource::collection($data);
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(PhoneRequest $request)
    {
        if (!Gate::allows("phones.store")) {
            abort(403);
        }

        $data = $request->validated();

        $phone = Phone::create($data);
        return new PhoneResource($phone);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = Phone::findOrFail($id);

        return new PhoneResource($data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PhoneRequest $request, string $id)
    {
        $phone = Phone::findOrFail($id);
        Gate::authorize("phones.update",$phone);
        
        $data = $request->validated();
        $phone->update($data);
        
        $phone->load("user");

        $resource =  new PhoneResource($phone);
        return $resource;

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if (!Gate::allows("phones.destroy")) {
            abort(403);
        }

        $data = Phone::findOrFail($id);
        $data->delete();
        return response()->noContent();
    }
}
