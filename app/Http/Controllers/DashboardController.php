<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use App\Models\ServicePost;
use App\Models\Service;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Initializing data with global counts
        $data = [
            'usersCount' => User::count(),
            'offersCount' => ServicePost::where('type', 'offer')->where('status', 'active')->count(),
            'requestsCount' => ServicePost::where('type', 'request')->where('status', 'active')->count(),
            'contractsCount' => Service::count(),
        ];
        $data['postsCount'] = $data['offersCount'] + $data['requestsCount'];

        if ($user->role === 'admin') {
            $data['recentMissions'] = Service::with(['client.user', 'prestataire.user'])->latest()->take(5)->get();
        } elseif ($user->role === 'client') {
            $client = $user->client;
            $data['myRequests'] = $user->servicePosts()->where('type', 'request')->get();
            $data['myContracts'] = $client ? $client->services()->with('prestataire.user')->latest()->get() : collect();
            $data['recentMissions'] = $data['myContracts']->take(5);
        } elseif ($user->role === 'prestataire') {
            $prestataire = $user->prestataire;
            $data['myOffers'] = $user->servicePosts()->where('type', 'offer')->get();
            $data['myContracts'] = $prestataire ? $prestataire->services()->with('client.user')->latest()->get() : collect();
            $data['recentMissions'] = $data['myContracts']->take(5);
        }

        return view('dashboard', $data);
    }
}
