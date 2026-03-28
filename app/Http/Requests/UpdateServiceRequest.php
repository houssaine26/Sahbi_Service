<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Service;

class UpdateServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $user = $this->user();
        if ($user && $user->role === 'client') {
            $client = $user->client;
            if (!$client) {
                // Auto-create client stub to prevent blocking the user
                $client = \App\Models\Client::create([
                    'name' => $user->name,
                    'email' => $user->email,
                ]);
            }
            $this->merge([
                'client_id' => $client->id,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string',
            'client_id'      => 'required|exists:clients,id',
            'prestataire_id' => 'nullable|exists:prestataires,id',
            'start_date'     => 'required|date',
            'end_date'       => 'nullable|date|after_or_equal:start_date',
            'status'         => ['required', 'in:' . implode(',', Service::STATUSES)],
            'amount'         => 'required|numeric|min:0',
            'image'          => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }

    public function attributes(): array
    {
        return [
            'client_id'      => 'client',
            'prestataire_id' => 'prestataire',
            'start_date'     => 'date de début',
            'end_date'       => 'date de fin',
            'amount'         => 'montant',
        ];
    }
}
