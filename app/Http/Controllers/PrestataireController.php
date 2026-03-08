<?php

namespace App\Http\Controllers;

use App\Models\Prestataire;
use Illuminate\Http\Request;

class PrestataireController extends Controller
{
    public function index(Request $request)
    {
        $query = Prestataire::with(['user'])->withCount('services');

        if ($search = $request->get('search')) {
            $query->where(function (\Illuminate\Database\Eloquent\Builder $q) use ($search) {
                $q->whereHas('user', function(\Illuminate\Database\Eloquent\Builder $qu) use ($search) {
                    $qu->where('name', 'like', "%{$search}%")
                       ->orWhere('email', 'like', "%{$search}%");
                })->orWhere('specialty', 'like', "%{$search}%");
            });
        }

        if ($availability = $request->get('availability')) {
            $query->where('availability', $availability);
        }

        $sort = $request->get('sort');
        if ($sort === 'rate_asc')  $query->orderBy('hourly_rate','asc');
        elseif ($sort === 'rate_desc') $query->orderBy('hourly_rate','desc');
        elseif ($sort === 'missions')  $query->orderByDesc('services_count');
        else $query->latest();

        $prestataires = $query->paginate(12)->withQueryString();

        return view('prestataires.index', compact('prestataires'));
    }

    public function create()
    {
        return view('prestataires.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email',
            'phone'        => 'nullable|string|max:50',
            'specialty'    => 'required|string|max:255',
            'hourly_rate'  => 'required|numeric|min:0|max:9999.99',
            'availability' => 'required|in:available,busy,unavailable',
            'password'     => 'required|string|min:8',
        ]);

        $user = \App\Models\User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
            'role' => 'prestataire',
        ]);

        $prestataire = $user->prestataire()->create([
            'phone' => $validated['phone'],
            'specialty' => $validated['specialty'],
            'hourly_rate' => $validated['hourly_rate'],
            'availability' => $validated['availability'],
        ]);

        return redirect()
            ->route('prestataires.show', $prestataire)
            ->with('success', "Prestataire « {$user->name} » créé avec succès.");
    }

    public function show(Prestataire $prestataire)
    {
        $prestataire->load(['services.client']);
        return view('prestataires.show', compact('prestataire'));
    }

    public function edit(Prestataire $prestataire)
    {
        return view('prestataires.edit', compact('prestataire'));
    }

    public function update(Request $request, Prestataire $prestataire)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => "required|email|unique:users,email,{$prestataire->user_id}",
            'phone'        => 'nullable|string|max:50',
            'specialty'    => 'required|string|max:255',
            'hourly_rate'  => 'required|numeric|min:0|max:9999.99',
            'availability' => 'required|in:available,busy,unavailable',
        ]);

        $prestataire->user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        $prestataire->update([
            'phone' => $validated['phone'],
            'specialty' => $validated['specialty'],
            'hourly_rate' => $validated['hourly_rate'],
            'availability' => $validated['availability'],
        ]);

        return redirect()
            ->route('prestataires.show', $prestataire)
            ->with('success', "Prestataire « {$prestataire->user->name} » mis à jour.");
    }

    public function destroy(Prestataire $prestataire)
    {
        $name = $prestataire->name;
        $prestataire->delete();

        return redirect()
            ->route('prestataires.index')
            ->with('success', "Prestataire « {$name} » supprimé.");
    }
}
