<?php

namespace App\Http\Controllers;

use App\Models\Flight;
use Illuminate\Http\Request;

class FlightController extends Controller
{
    // Page d'accueil (héros + hotels + recommended flights)
    public function landing()
    {
        $recommendedFlights = Flight::orderBy('price', 'asc')->take(6)->get();
        return view('reservation', compact('recommendedFlights'));
    }

    // Liste des vols (avec boutons admin)
    public function index()
    {
        $flights = Flight::latest()->get();
    $recommendedFlights = Flight::orderBy('price', 'asc')->take(6)->get();

    return view('app', compact('flights', 'recommendedFlights'));
    }


    public function create()
    {
        return view('flights.create'); // optionnel si tu veux le formulaire
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'destination' => 'required|string|max:255',
            'departure'   => 'required|date',
            'price'       => 'required|numeric|min:0',
        ]);
        Flight::create($data);
        return redirect()->route('flights.index')->with('status', 'Vol ajouté.');
    }

    public function destroy(Flight $flight)
    {
        $flight->delete();
        return back()->with('status', 'Vol supprimé.');
    }
}
