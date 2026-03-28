<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Prestataire;
use App\Models\Service;

class DashboardController extends Controller
{
    public function index()
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        $query = Service::query();

        if ($user->role === 'client') {
            $query->where('client_id', $user->client->id ?? -1);
        } elseif ($user->role === 'prestataire') {
            // Dashboard sees their OWN missions AND OPEN missions (job board feed)
            $query->where(function($q) use ($user) {
                $q->where('prestataire_id', $user->prestataire->id ?? -1)
                  ->orWhereNull('prestataire_id');
            });
        }

        $stats = [
            'clients'       => Client::count(),
            'prestataires'  => Prestataire::count(),
            'services'      => (clone $query)->count(),
            'ongoing'       => (clone $query)->where('status', 'ongoing')->count(),
            'completed'     => (clone $query)->where('status', 'completed')->count(),
            'total_revenue' => (clone $query)->where('status', 'completed')->sum('amount'),
        ];

        $recentServices = (clone $query)->with(['client', 'prestataire'])
            ->latest()
            ->take(8)
            ->get();

        $servicesByStatus = collect(config('sa7bi.service_statuses'))
            ->mapWithKeys(fn($label, $key) => [$key => (clone $query)->where('status', $key)->count()]);

        return view('dashboard', compact('stats', 'recentServices', 'servicesByStatus'));
    }
}
