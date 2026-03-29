<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\UpdateServiceRequest;
use App\Models\Client;
use App\Models\Prestataire;
use App\Models\Service;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ServiceController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $query = Service::with(['client', 'prestataire']);
        
        $user = Auth::user();
        if ($user->role === 'client') {
            $query->where('client_id', $user->client->id ?? -1);
        } elseif ($user->role === 'prestataire') {
            $query->where(function($q) use ($user) {
                $q->where('prestataire_id', $user->prestataire->id ?? -1)
                  ->orWhereNull('prestataire_id');
            });
        }

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('client',      fn($c) => $c->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('prestataire', fn($p) => $p->where('name', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($pid = $request->get('prestataire_id')) {
            $query->where('prestataire_id', $pid);
        }

        if ($cid = $request->get('client_id')) {
            $query->where('client_id', $cid);
        }

        $services     = $query->latest()->paginate(config('sa7bi.pagination.services'))->withQueryString();
        $statuses     = config('sa7bi.service_statuses');

        return view('services.index', compact('services', 'statuses'));
    }

    public function create()
    {
        $statuses = config('sa7bi.service_statuses');
        $preselectedPrestataire = null;

        if ($pid = request('prestataire_id')) {
            $preselectedPrestataire = Prestataire::find($pid);
        }

        return view('services.create', compact('statuses', 'preselectedPrestataire'));
    }

    public function store(StoreServiceRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')
                ->store(config('sa7bi.storage.services_images'), 'public');
        }

        $service = Service::create($validated);

        return redirect()->route('services.show', $service)
            ->with('success', "Mission « {$service->title} » créée avec succès.");
    }

    public function show(Service $service)
    {
        $service->load(['client', 'prestataire']);
        return view('services.show', compact('service'));
    }

    public function edit(Service $service)
    {
        $user = Auth::user();
        if ($user->role === 'client' && $service->client_id !== ($user->client->id ?? -1)) abort(403, 'Accès refusé.');
        if ($user->role === 'prestataire') abort(403, 'Accès refusé.');

        $statuses = config('sa7bi.service_statuses');
        return view('services.edit', compact('service', 'statuses'));
    }

    public function update(UpdateServiceRequest $request, Service $service)
    {
        $user = $request->user();
        if ($user->role === 'client' && $service->client_id !== ($user->client->id ?? -1)) abort(403, 'Accès refusé.');
        if ($user->role === 'prestataire') abort(403, 'Accès refusé.');

        $validated = $request->validated();
        if ($user->role === 'client') {
            $validated['client_id'] = $user->client->id;
        }

        if ($request->hasFile('image')) {
            if ($service->image_path) {
                Storage::disk('public')->delete($service->image_path);
            }
            $validated['image_path'] = $request->file('image')
                ->store(config('sa7bi.storage.services_images'), 'public');
        }

        $service->update($validated);

        return redirect()->route('services.show', $service)
            ->with('success', "Mission « {$service->title} » mise à jour.");
    }

    public function destroy(Service $service)
    {
        $user = Auth::user();
        if ($user->role === 'client' && $service->client_id !== ($user->client->id ?? -1)) abort(403, 'Accès refusé.');
        if ($user->role === 'prestataire') abort(403, 'Accès refusé.');

        $title = $service->title;

        if ($service->image_path) {
            Storage::disk('public')->delete($service->image_path);
        }

        $service->delete();

        return redirect()->route('services.index')
            ->with('success', "Mission « {$title} » supprimée.");
    }
    public function accept(Service $service)
    {
        $user = \Illuminate\Support\Facades\Auth::user();

        if ($user->role !== 'prestataire' || !$user->prestataire) {
            return back()->with('error', 'Vous devez compléter votre profil de prestataire pour accepter des missions.');
        }

        if ($service->prestataire_id !== null) {
            return back()->with('error', 'Cette mission a déjà été assignée à un autre prestataire.');
        }

        $service->update([
            'prestataire_id' => $user->prestataire->id,
            'status' => 'ongoing'
        ]);

        // Automated welcome message
        $service->messages()->create([
            'user_id'   => $user->id,
            'content'   => 'Bonjour ! J\'accepte cette mission avec grand plaisir. Je suis à votre disposition pour discuter des détails et convenir d\'un créneau.',
            'is_system' => false,
        ]);

        return redirect()->route('services.show', $service)->with('success', 'Vous avez accepté la mission ! Vous pouvez maintenant discuter avec le client.');
    }

    public function cancel(\Illuminate\Http\Request $request, Service $service)
    {
        $user = Auth::user();
        
        $isClient = $user->role === 'client' && $user->client && $service->client_id === $user->client->id;
        $isPrestataire = $user->role === 'prestataire' && $user->prestataire && $service->prestataire_id === $user->prestataire->id;
        
        if (!$isClient && !$isPrestataire && $user->role !== 'admin') {
            abort(403);
        }

        if ($service->status !== 'ongoing') {
            return back()->with('error', 'Impossible d\'annuler cette mission dans son état actuel.');
        }

        if ($isPrestataire) {
            // Prestataire se désiste : on libère la mission (retour pending)
            $service->update([
                'prestataire_id' => null,
                'status' => 'pending'
            ]);
            $msgContent = "Le prestataire s'est désisté. La mission est à nouveau ouverte.";
        } else {
            // Client annule : on marque la mission entièrement comme annulée
            $service->update([
                'status' => 'cancelled'
            ]);
            $msgContent = "La mission a été annulée par le client.";
        }

        $service->messages()->create([
            'user_id' => $user->id,
            'content' => $msgContent,
            'is_system' => true,
        ]);

        return back()->with('success', 'La mission a été annulée/désistée avec succès.');
    }

    public function complete(\Illuminate\Http\Request $request, Service $service)
    {
        $user = Auth::user();
        
        $isClient = $user->role === 'client' && $user->client && $service->client_id === $user->client->id;
        $isPrestataire = $user->role === 'prestataire' && $user->prestataire && $service->prestataire_id === $user->prestataire->id;
        
        if (!$isClient && !$isPrestataire && $user->role !== 'admin') {
            abort(403);
        }

        if ($service->status !== 'ongoing') {
            return back()->with('error', 'Seule une mission en cours peut être terminée.');
        }

        if ($isClient) {
            $request->validate([
                'rating' => 'required|integer|min:1|max:5',
                'review' => 'nullable|string|max:1000'
            ]);

            $service->update([
                'status' => 'completed',
                'rating' => $request->rating,
                'review' => $request->review,
                'end_date' => now(),
            ]);

            $service->messages()->create([
                'user_id' => $user->id,
                'content' => 'Le client a marqué la mission comme terminée et vous a laissé une excellente note !',
                'is_system' => true,
            ]);

            return back()->with('success', 'Mission terminée et prestataire évalué !');
        } else {
            // Un prestataire peut "demander" la complétion ou la finaliser de son côté sans note
            $service->update([
                'status' => 'completed',
                'end_date' => now(),
            ]);

            $service->messages()->create([
                'user_id' => $user->id,
                'content' => 'Le prestataire a marqué la mission comme terminée depuis son espace.',
                'is_system' => true,
            ]);

            return back()->with('success', 'Vous avez marqué la mission comme terminée.');
        }
    }
}
