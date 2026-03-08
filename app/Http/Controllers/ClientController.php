<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = Client::with(['user'])->withCount('services');

        if ($search = $request->get('search')) {
            $query->where(function (\Illuminate\Database\Eloquent\Builder $q) use ($search) {
                $q->whereHas('user', function(\Illuminate\Database\Eloquent\Builder $qu) use ($search) {
                    $qu->where('name', 'like', "%{$search}%")
                       ->orWhere('email', 'like', "%{$search}%");
                })->orWhere('company', 'like', "%{$search}%");
            });
        }

        $clients = $query->latest()->paginate(10)->withQueryString();

        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:users,email',
            'phone'   => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'company' => 'nullable|string|max:255',
            'password' => 'required|string|min:8',
        ]);

        $user = \App\Models\User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
            'role' => 'client',
        ]);

        $client = $user->client()->create([
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'company' => $validated['company'],
        ]);

        return redirect()
            ->route('clients.show', $client)
            ->with('success', "Client « {$user->name} » créé avec succès.");
    }

    public function show(Client $client)
    {
        $client->load(['services.prestataire']);
        return view('clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => "required|email|unique:users,email,{$client->user_id}",
            'phone'   => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'company' => 'nullable|string|max:255',
        ]);

        $client->user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        $client->update([
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'company' => $validated['company'],
        ]);

        return redirect()
            ->route('clients.show', $client)
            ->with('success', "Client « {$client->user->name} » mis à jour.");
    }

    public function destroy(Client $client)
    {
        $name = $client->name;
        $client->delete();

        return redirect()
            ->route('clients.index')
            ->with('success', "Client « {$name} » supprimé.");
    }
}
