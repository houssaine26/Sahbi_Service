<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function store(Request $request, Service $service)
    {
        $request->validate(['content' => 'required|string|max:1000']);
        $user = Auth::user();

        // Ensure user is authorized
        $userClient = $user->client;
        $userPrestataire = $user->prestataire;

        $isClient = $user->role === 'client' && $userClient && $service->client_id === $userClient->id;
        $isPrestataire = $user->role === 'prestataire' && $userPrestataire && $service->prestataire_id === $userPrestataire->id;

        if (!$isClient && (!$isPrestataire) && $user->role !== 'admin') {
            abort(403, 'Accès non autorisé à cette discussion.');
        }

        $service->messages()->create([
            'user_id' => $user->id,
            'content' => $request->content,
            'is_system' => false,
        ]);

        return redirect()->route('services.show', $service)->with('success', 'Message envoyé.');
    }
}
