<?php

namespace App\Http\Controllers;

use App\Models\Prestataire;
use Illuminate\Http\Request;

class CatalogueController extends Controller
{
    /**
     * Public prestataire catalogue (all authenticated users).
     */
    public function index(Request $request)
    {
        $query = Prestataire::withCount('services')
            ->withCount(['services as completed_count' => fn($q) => $q->where('status', 'completed')]);

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('specialty', 'like', "%{$search}%");
            });
        }

        if ($availability = $request->get('availability')) {
            $query->where('availability', $availability);
        }

        if ($specialty = $request->get('specialty')) {
            $query->where('specialty', 'like', "%{$specialty}%");
        }

        $sort = $request->get('sort');
        if ($sort === 'rate_asc')       $query->orderBy('hourly_rate', 'asc');
        elseif ($sort === 'rate_desc')  $query->orderBy('hourly_rate', 'desc');
        elseif ($sort === 'missions')   $query->orderByDesc('services_count');
        else                            $query->latest();

        $prestataires   = $query->paginate(12)->withQueryString();
        $availabilities = config('sa7bi.prestataire_availabilities');

        // Get distinct specialties for filter
        $specialties = Prestataire::distinct()->pluck('specialty')->sort()->values();

        return view('catalogue.index', compact('prestataires', 'availabilities', 'specialties'));
    }

    /**
     * Public prestataire profile page.
     */
    public function show(Prestataire $prestataire)
    {
        $prestataire->load(['services.client']);
        $prestataire->loadCount([
            'services',
            'services as completed_count'   => fn($q) => $q->where('status', 'completed'),
            'services as ongoing_count'     => fn($q) => $q->where('status', 'ongoing'),
        ]);

        return view('catalogue.show', compact('prestataire'));
    }
}
