<?php

namespace App\Http\Controllers;

use App\Http\Requests\PhoneUserRequest;
use App\Http\Resources\PhoneUserResource;
use App\Models\PhoneUser;

class PhoneUserController extends Controller
{
    public function index()
    {
        $data = PhoneUser::all();
        return PhoneUserResource::collection($data);
    }

    public function store(PhoneUserRequest $request)
    {
        $data = $request->validated();

        $phoneuser = PhoneUser::create($data);
        return new PhoneUserResource($phoneuser);
    }
}
