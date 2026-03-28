<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        // Also sync name/email to client/prestataire relation if it exists!
        if ($request->user()->role === 'client' && $request->user()->client) {
            $request->user()->client->update(['name' => $request->user()->name, 'email' => $request->user()->email]);
        } elseif ($request->user()->role === 'prestataire' && $request->user()->prestataire) {
            $request->user()->prestataire->update(['name' => $request->user()->name, 'email' => $request->user()->email]);
        }

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Update professional (Client / Prestataire) specific details
     */
    public function updateProfessional(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->role === 'client') {
            $validated = $request->validate([
                'phone'   => 'nullable|string|max:20',
                'address' => 'nullable|string|max:500',
                'company' => 'nullable|string|max:255',
            ]);
            
            // If they don't have a linked client record yet, create one!
            if (!$user->client) {
                \App\Models\Client::create(array_merge($validated, [
                    'name' => $user->name,
                    'email' => $user->email,
                ]));
            } else {
                $user->client->update($validated);
            }

        } elseif ($user->role === 'prestataire') {
            $validated = $request->validate([
                'specialty'    => 'required|string|max:255',
                'phone'        => 'nullable|string|max:20',
                'hourly_rate'  => 'required|numeric|min:0',
                'availability' => 'required|in:available,busy,unavailable',
                'description'  => 'nullable|string|max:2000',
            ]);

            if (!$user->prestataire) {
                \App\Models\Prestataire::create(array_merge($validated, [
                    'name' => $user->name,
                    'email' => $user->email,
                ]));
            } else {
                $user->prestataire->update($validated);
            }
        }

        return Redirect::route('profile.edit')->with('status', 'professional-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
