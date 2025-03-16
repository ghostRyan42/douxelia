<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function loginAdmin(Request $request)
    {
        // Validation des données
        $validated_data = Validator::make($request->all(), [
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8'],
        ],[
            'email.required'=>'l\email est requis',
            'password.required'=>'le mot de passe est requis'
        ]);

        // Vérification des erreurs de validation
        if ($validated_data->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validated_data->errors()
            ], 422);
        }

        // Tentative d'authentification pour le rôle "Admin"
        if (Auth::guard('admin')->attempt($request->only('email', 'password'))) {
            $admin = Auth::guard('admin')->user();
            // $token = $admin->createToken('AdminToken')->plainTextToken;

            return response()->json([
                'message' => 'Login successful',
                'admin' => $admin,
                // 'token' => $token
            ], 200);
        }

        // Retour en cas d'échec d'authentification
        return response()->json([
            'message' => 'Invalid email or password'
        ], 401);
    }
}

