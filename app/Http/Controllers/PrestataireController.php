<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePrestataireRequest;
use App\Http\Requests\UpdatePrestataireRequest;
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
        if ($sort === 'rate_asc')   $query->orderBy('hourly_rate', 'asc');
        elseif ($sort === 'rate_desc')  $query->orderBy('hourly_rate', 'desc');
        elseif ($sort === 'missions')   $query->orderByDesc('services_count');
        else $query->latest();

        $prestataires    = $query->paginate(config('sa7bi.pagination.prestataires'))->withQueryString();
        $availabilities  = config('sa7bi.prestataire_availabilities');

        return view('prestataires.index', compact('prestataires', 'availabilities'));
    }

    public function create()
    {
        $availabilities = config('sa7bi.prestataire_availabilities');
        return view('prestataires.create', compact('availabilities'));
    }

    public function store(StorePrestataireRequest $request)
    {
        $prestataire = Prestataire::create($request->validated());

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
        $availabilities = config('sa7bi.prestataire_availabilities');
        return view('prestataires.edit', compact('prestataire', 'availabilities'));
    }

    public function update(UpdatePrestataireRequest $request, Prestataire $prestataire)
    {
        $prestataire->update($request->validated());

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
