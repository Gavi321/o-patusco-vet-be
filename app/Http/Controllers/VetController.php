<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Resources\UserResource;
use App\Models\User;

class VetController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('index', User::class);

        return UserResource::collection(
            User::where('role', 'vet')->get()
        );
    }
}
