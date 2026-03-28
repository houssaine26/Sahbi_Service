<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $client = $this->route('client');

        return [
            'name'    => 'required|string|max:255',
            'email'   => "required|email|unique:clients,email,{$client->id}",
            'phone'   => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'company' => 'nullable|string|max:255',
        ];
    }

    public function attributes(): array
    {
        return [
            'name'    => 'nom',
            'email'   => 'adresse e-mail',
            'phone'   => 'téléphone',
            'address' => 'adresse',
            'company' => 'entreprise',
        ];
    }
}
