<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Voyage;
use App\Models\Reservation;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
class ReservationController extends Controller
{
     use AuthorizesRequests;
    /**
     * Afficher la liste des réservations (ou des voyages à réserver).
     */
    public function index()
    {
        $recommendedFlights = Voyage::inRandomOrder()->take(5)->get();
        $flights = Voyage::all();

        return Inertia::render('Reservation', [
            'voyages' => $flights,
            'recommandations' => $recommendedFlights,
        ]);
    }

    /**
     * Afficher une réservation spécifique.
     */
    public function show($id)
    {
        $reservation = Reservation::findOrFail($id);

        return Inertia::render('Reservations/Show', [
            'reservation' => $reservation
        ]);
    }

    /**
     * Formulaire de création de réservation.
     */
    public function create()
    {
        return Inertia::render('Reservations/Create');
    }

    /**
     * Enregistrer une nouvelle réservation.
     */
    public function store(Request $request)
    {
        $request->validate([
            'destination' => 'required|string|max:255',
            'departure'   => 'required|date',
            'return'      => 'nullable|date|after_or_equal:departure',
            'travellers'  => 'required|integer|min:1',
            'price'       => 'required|numeric|min:0',
        ]);

        Reservation::create($request->all());

        return redirect()->route('reservations.index')->with('success', 'Réservation enregistrée !');
    }

    /**
     * Formulaire d'édition (optionnel).
     */
    public function edit($id)
    {
        $reservation = Reservation::findOrFail($id);

        return Inertia::render('Reservations/Edit', [
            'reservation' => $reservation
        ]);
    }

    /**
     * Mettre à jour une réservation.
     */
    public function update(Request $request, Reservation $reservation)
    {
        $this->authorize('update', $reservation);

        $request->validate([
            'destination' => 'required|string|max:255',
            'departure'   => 'required|date',
            'return'      => 'nullable|date|after_or_equal:departure',
            'travellers'  => 'required|integer|min:1',
            'price'       => 'required|numeric|min:0',
        ]);

        $reservation->update($request->all());

        return redirect()->route('reservations.index')->with('success', 'Réservation mise à jour !');
    }

    /**
     * Supprimer une réservation.
     */
    public function destroy($id)
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->delete();

        return redirect()->route('reservations.index')->with('success', 'Réservation supprimée.');
    }
}
