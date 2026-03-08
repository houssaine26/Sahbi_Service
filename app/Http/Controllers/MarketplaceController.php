<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\ServicePost;
use App\Models\Service;
use Illuminate\Support\Facades\Auth;

class MarketplaceController extends Controller
{
    public function offers()
    {
        $offers = ServicePost::where('type', 'offer')->where('status', 'active')->latest()->get();
        return view('marketplace.offers', compact('offers'));
    }

    public function requests()
    {
        $requests = ServicePost::where('type', 'request')->where('status', 'active')->latest()->get();
        return view('marketplace.requests', compact('requests'));
    }

    public function acceptOffer(Request $request, ServicePost $post)
    {
        if ($post->type !== 'offer' || $post->status !== 'active') abort(404);

        $client = Auth::user()->client;
        if (!$client) abort(403, 'Only clients can accept offers.');

        $service = Service::create([
            'title' => 'Mission: ' . $post->title,
            'description' => 'Contrat généré suite à l\'acceptation de l\'offre « ' . $post->title . ' » sur le Marketplace.',
            'service_post_id' => $post->id,
            'client_id' => $client->id,
            'prestataire_id' => $post->user->prestataire->id,
            'start_date' => now(),
            'status' => 'pending',
            'amount' => $post->price ?? 0,
        ]);

        $post->update(['status' => 'closed']);

        return redirect()->route('dashboard')->with('success', 'Offer accepted and contract created.');
    }

    public function acceptRequest(Request $request, ServicePost $post)
    {
        if ($post->type !== 'request' || $post->status !== 'active') abort(404);

        $prestataire = Auth::user()->prestataire;
        if (!$prestataire) abort(403, 'Only prestataires can accept requests.');

        // Error fix: Ensure the user who created the request handles it as a client
        $client = $post->user->client;
        if (!$client) {
            return redirect()->back()->with('error', 'The requester does not have a valid client profile.');
        }

        $service = Service::create([
            'title' => 'Mission: ' . $post->title,
            'description' => 'Contrat généré suite à l\'acceptation de la demande « ' . $post->title . ' » sur le Marketplace.',
            'service_post_id' => $post->id,
            'client_id' => $client->id,
            'prestataire_id' => $prestataire->id,
            'start_date' => now(),
            'status' => 'pending',
            'amount' => $post->price ?? 0,
        ]);

        $post->update(['status' => 'closed']);

        return redirect()->route('dashboard')->with('success', 'Request accepted and contract created.');
    }

    public function createOffer()
    {
        if (Auth::user()->role === 'client') {
            return redirect()->route('dashboard')->with('error', 'Clients cannot create offers.');
        }
        return view('marketplace.create_offer');
    }

    public function storeOffer(Request $request)
    {
        if (Auth::user()->role === 'client') {
            return redirect()->route('dashboard')->with('error', 'Clients cannot create offers.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
        ]);

        Auth::user()->servicePosts()->create([
            'type' => 'offer',
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
        ]);

        return redirect()->route('dashboard')->with('success', 'Offer created successfully.');
    }

    public function createRequest()
    {
        if (Auth::user()->role === 'prestataire') {
            return redirect()->route('dashboard')->with('error', 'Prestataires cannot create requests.');
        }
        return view('marketplace.create_request');
    }

    public function storeRequest(Request $request)
    {
        if (Auth::user()->role === 'prestataire') {
            return redirect()->route('dashboard')->with('error', 'Prestataires cannot create requests.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
        ]);

        Auth::user()->servicePosts()->create([
            'type' => 'request',
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
        ]);

        return redirect()->route('dashboard')->with('success', 'Request created successfully.');
    }
}
