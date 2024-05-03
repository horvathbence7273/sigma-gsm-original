<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    public function getUser()
    {
        $user =  auth('sanctum')->user();
        return new UserResource($user);
    }

    public function update(UserRequest $request, string $id)
    {
        $user = User::findOrFail($id);
        Gate::authorize("users.update",$user);
        
        $data = $request->validated();
        $user->update($data);
    

        $resource =  new UserResource($user);
        return $resource;
    }
}
