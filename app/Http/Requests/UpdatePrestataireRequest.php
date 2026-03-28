<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Prestataire;

class UpdatePrestataireRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $prestataire = $this->route('prestataire');

        return [
            'name'         => 'required|string|max:255',
            'email'        => "required|email|unique:prestataires,email,{$prestataire->id}",
            'phone'        => 'nullable|string|max:50',
            'specialty'    => 'required|string|max:255',
            'hourly_rate'  => 'required|numeric|min:0|max:9999.99',
            'availability' => ['required', 'in:' . implode(',', Prestataire::AVAILABILITIES)],
        ];
    }

    public function attributes(): array
    {
        return [
            'hourly_rate'  => 'taux horaire',
            'availability' => 'disponibilité',
        ];
    }
}
