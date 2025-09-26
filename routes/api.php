<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VoyageController;
use App\Models\Voyage;


Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});
Route::get('/voyages', [VoyageController::class, 'index']);
Route::post('/save-choice', function (\Illuminate\Http\Request $request) {
    // On récupère la valeur envoyée par Vue.js
    $choice = $request->input('choice');
return response()->json(['message' => 'Choix enregistré', 'value' => $choice]);
});
Route::get('/voyages', function () {
    return Voyage::all(); // ou une structure personnalisée
});
