<?php

namespace App\Http\Controllers;

use App\Http\Requests\ServiceUserRequest;
use App\Http\Resources\ServiceUserResource;
use App\Models\ServiceUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ServiceUserController extends Controller
{
    public function index()
    {
        $data = ServiceUser::all();
        return ServiceUserResource::collection($data);
    }

    public function store(ServiceUserRequest $request)
    {
        

        $data = $request->validated();

        $serviceuser = ServiceUser::create($data);
        return new ServiceUserResource($serviceuser);
    }
}
