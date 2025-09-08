<?php

namespace App\Http\Controllers;

use App\Models\RendezVou;
use App\Models\Patient;
use Illuminate\Http\Request;


class RendezvousController extends Controller
{
    public function index()
    {
        $rendezvous = RendezVou::with('patient')->latest()->get();
        return view('rendezvous.index', compact('rendezvous'));
    }

    public function create()
    {
        $patients = Patient::all();
        return view('rendezvous.create', compact('patients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'motif' => 'required|string',
            'date' => 'required|date',
            'heure' => 'required|string',
        ]);

        Rendezvou::create($validated);

        return redirect()->route('rendezvous.index')->with('success', 'Rendez-vous ajouté avec succès.');
    }

    public function edit(Rendezvou $rendezvous)
    {
        $patients = Patient::all();
        return view('rendezvous.edit', compact('rendezvous', 'patients'));
    }

    public function update(Request $request, Rendezvou $rendezvous)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'motif' => 'required|string',
            'date' => 'required|date',
            'heure' => 'required|string',
        ]);

        $rendezvous->update($validated);

        return redirect()->route('rendezvous.index')->with('success', 'Rendez-vous mis à jour avec succès.');
    }

    public function destroy(Rendezvou $rendezvous)
    {
        $rendezvous->delete();
        return redirect()->route('rendezvous.index')->with('success', 'Rendez-vous supprimé.');
    }
    public function show(Rendezvou $rendezvous)
    {
        $rendezvous->load('patient'); // Charge aussi les infos du patient lié
        return view('rendezvous.show', compact('rendezvous'));
    }
}
