<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function getUser()
    {
        $user =  auth('sanctum')->user();
        return new UserResource($user);
    }
}
