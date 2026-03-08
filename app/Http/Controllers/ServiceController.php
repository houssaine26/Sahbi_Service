<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Prestataire;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'clients'       => Client::count(),
            'prestataires'  => Prestataire::count(),
            'services'      => Service::count(),
            'ongoing'       => Service::where('status', 'ongoing')->count(),
            'completed'     => Service::where('status', 'completed')->count(),
            'total_revenue' => Service::where('status', 'completed')->sum('amount'),
        ];

        $recentServices = Service::with(['client', 'prestataire'])
            ->latest()->take(8)->get();

        $servicesByStatus = [
            'pending'   => Service::where('status', 'pending')->count(),
            'ongoing'   => Service::where('status', 'ongoing')->count(),
            'completed' => Service::where('status', 'completed')->count(),
            'cancelled' => Service::where('status', 'cancelled')->count(),
        ];

        return view('dashboard', compact('stats', 'recentServices', 'servicesByStatus'));
    }

    public function index(Request $request)
    {
        $query = Service::with(['client', 'prestataire']);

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

        $services     = $query->latest()->paginate(10)->withQueryString();
        $clients      = Client::orderBy('name')->get();
        $prestataires = Prestataire::orderBy('name')->get();

        return view('services.index', compact('services', 'clients', 'prestataires'));
    }

    public function create()
    {
        $clients      = Client::orderBy('name')->get();
        $prestataires = Prestataire::orderBy('name')->get();
        return view('services.create', compact('clients', 'prestataires'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string',
            'client_id'      => 'required|exists:clients,id',
            'prestataire_id' => 'required|exists:prestataires,id',
            'start_date'     => 'required|date',
            'end_date'       => 'nullable|date|after_or_equal:start_date',
            'status'         => 'required|in:pending,ongoing,completed,cancelled',
            'amount'         => 'required|numeric|min:0',
        ]);

        $service = Service::create($validated);

        return redirect()->route('services.show', $service)
            ->with('success', "Service « {$service->title} » créé avec succès.");
    }

    public function show(Service $service)
    {
        $service->load(['client', 'prestataire']);
        return view('services.show', compact('service'));
    }

    public function edit(Service $service)
    {
        $clients      = Client::orderBy('name')->get();
        $prestataires = Prestataire::orderBy('name')->get();
        return view('services.edit', compact('service', 'clients', 'prestataires'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string',
            'client_id'      => 'required|exists:clients,id',
            'prestataire_id' => 'required|exists:prestataires,id',
            'start_date'     => 'required|date',
            'end_date'       => 'nullable|date|after_or_equal:start_date',
            'status'         => 'required|in:pending,ongoing,completed,cancelled',
            'amount'         => 'required|numeric|min:0',
        ]);

        $service->update($validated);

        return redirect()->route('services.show', $service)
            ->with('success', "Service « {$service->title} » mis à jour.");
    }

    public function destroy(Service $service)
    {
        $title = $service->title;
        $service->delete();

        return redirect()->route('services.index')
            ->with('success', "Service « {$title} » supprimé.");
    }
}
