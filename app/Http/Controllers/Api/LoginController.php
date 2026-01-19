<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    /**
     * Placeholder API login controller
     * Add your API authentication logic here
     */
    public function login(Request $request)
    {
        return response()->json(['message' => 'API login not implemented'], 501);
    }

    public function logout(Request $request)
    {
        return response()->json(['message' => 'API logout not implemented'], 501);
    }
}
