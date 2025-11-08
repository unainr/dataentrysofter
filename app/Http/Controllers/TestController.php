<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class TestController extends Controller
{
    public function testUsers()
    {
        $currentUser = Auth::user();
        $allUsers = User::all();
        
        $data = [
            'current_user' => $currentUser ? $currentUser->toArray() : 'Not logged in',
            'all_users' => $allUsers->toArray(),
            'user_count' => $allUsers->count(),
            'roles' => $allUsers->pluck('role')->unique()->values(),
        ];
        
        return response()->json($data, 200, [], JSON_PRETTY_PRINT);
    }
}