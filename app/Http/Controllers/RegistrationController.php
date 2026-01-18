<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function store(Event $event)
    {
        $user = auth()->user();

        // Vérifier que l'événement est actif
        if ($event->status !== 'active') {
            return back()->with('error', 'Cet événement n\'est plus disponible.');
        }

        // Vérifier que l'événement n'est pas passé
        if ($event->start_date < now()) {
            return back()->with('error', 'Les inscriptions pour cet événement sont closes.');
        }

        if ($event->isFull()) {
            return back()->with('error', 'Désolé, cet événement est complet.');
        }

        if ($event->isUserRegistered($user->id)) {
            return back()->with('error', 'Vous êtes déjà inscrit à cet événement.');
        }

        Registration::create([
            'user_id' => $user->id,
            'event_id' => $event->id,
        ]);

        return back()->with('success', 'Inscription réussie !');
    }

    public function destroy(Event $event)
    {
        $user = auth()->user();

        $registration = Registration::where('user_id', $user->id)
            ->where('event_id', $event->id)
            ->first();

        if (!$registration) {
            return back()->with('error', 'Vous n\'êtes pas inscrit à cet événement.');
        }

        // Vérifier si l'événement n'a pas déjà commencé
        if ($event->start_date < now()) {
            return back()->with('error', 'Impossible de se désinscrire d\'un événement qui a déjà commencé.');
        }

        $registration->delete();

        return back()->with('success', 'Désinscription réussie !');
    }

    public function myRegistrations()
    {
        $user = auth()->user();
        $registrations = $user->registrations()
            ->with(['event.category', 'event.creator'])
            ->latest('registrations.created_at')
            ->get();

        return view('user.my-registrations', compact('registrations'));
    }

    public function adminIndex()
    {
        $registrations = Registration::with(['user', 'event.category'])
            ->latest()
            ->paginate(20);

        return view('admin.registrations', compact('registrations'));
    }
}