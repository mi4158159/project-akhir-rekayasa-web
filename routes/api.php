<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KelasController;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

// 1. RUTE LOGIN (Buat dapet Token)
Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    if (! $user || ! Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'Login gagal'], 401);
    }

    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'message' => 'Login sukses',
        'access_token' => $token,
        'token_type' => 'Bearer'
    ], 200);
});

// 2. GROUP RUTE YANG DIKUNCI (Wajib Pake Token)
Route::middleware('auth:sanctum')->group(function () {

    // === ROUTES SISWA ===
    Route::get('/siswa/read', [SiswaController::class, 'index']);
    Route::post('/siswa/create', [SiswaController::class, 'store']);
    Route::post('/siswa/update/{id}', [SiswaController::class, 'update']);
    Route::delete('/siswa/delete/{id}', [SiswaController::class, 'destroy']);

    // === ROUTES GURU ===
    Route::get('/guru/read', [GuruController::class, 'index']);
    Route::post('/guru/create', [GuruController::class, 'store']);
    Route::post('/guru/update/{id}', [GuruController::class, 'update']);
    Route::delete('/guru/delete/{id}', [GuruController::class, 'destroy']);

    // === ROUTES KELAS ===
    Route::get('/kelas/read', [KelasController::class, 'index']);
    Route::post('/kelas/create', [KelasController::class, 'store']);
    Route::post('/kelas/update/{id}', [KelasController::class, 'update']);
    Route::delete('/kelas/delete/{id}', [KelasController::class, 'destroy']);

    // Logout
    Route::post('/logout', function (Request $request) {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logout sukses']);
    });
});