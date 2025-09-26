<?php

namespace App\Http\Controllers;
use App\Models\Voyage;
use Inertia\Inertia;

class VoyageController extends Controller
{
     public function index()
    {
        $voyages = Voyage::all(); // ou données statiques pour tester
        return Inertia::render('Voyages', ['voyages' => $voyages]);
    }
}
