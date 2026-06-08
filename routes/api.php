<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Api\AlbumApiController;
use App\Models\User;

// Ruta pública de prueba
Route::get('/ping', function () {
    return response()->json(['status' => 'ok']);
});

// Ruta pública para obtener token
Route::post('/login', function (Request $request) {
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required'
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'Credenciales incorrectas'], 401);
    }

    $token = $user->createToken('api-token')->plainTextToken;

    return response()->json([
        'message' => 'Login exitoso',
        'token'   => $token,
        'user'    => $user
    ]);
});

// Rutas protegidas con Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('albums', AlbumApiController::class)
         ->only(['index', 'store', 'show', 'destroy']);
});