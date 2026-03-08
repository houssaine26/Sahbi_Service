<?php

namespace App\Http\Controllers;

use App\Models\Prestataire;
use Illuminate\Http\Request;

class PrestataireController extends Controller
{
    public function index(Request $request)
    {
        $query = Prestataire::withCount('services');

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name',      'like', "%{$search}%")
                  ->orWhere('email',     'like', "%{$search}%")
                  ->orWhere('specialty', 'like', "%{$search}%");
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
            'email'        => 'required|email|unique:prestataires,email',
            'phone'        => 'nullable|string|max:50',
            'specialty'    => 'required|string|max:255',
            'hourly_rate'  => 'required|numeric|min:0|max:9999.99',
            'availability' => 'required|in:available,busy,unavailable',
        ]);

        $prestataire = Prestataire::create($validated);

        return redirect()
            ->route('prestataires.show', $prestataire)
            ->with('success', "Prestataire « {$prestataire->name} » créé avec succès.");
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
            'email'        => "required|email|unique:prestataires,email,{$prestataire->id}",
            'phone'        => 'nullable|string|max:50',
            'specialty'    => 'required|string|max:255',
            'hourly_rate'  => 'required|numeric|min:0|max:9999.99',
            'availability' => 'required|in:available,busy,unavailable',
        ]);

        $prestataire->update($validated);

        return redirect()
            ->route('prestataires.show', $prestataire)
            ->with('success', "Prestataire « {$prestataire->name} » mis à jour.");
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
