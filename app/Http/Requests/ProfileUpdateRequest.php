<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $user = $this->user();
        $nameRules = ['required', 'string', 'max:255'];
        
        // Verificar si está intentando cambiar el nombre y si puede hacerlo (cada 30 días)
        if ($this->input('name') !== $user->name) {
            if (!$user->canChangeName()) {
                $daysRemaining = $user->daysUntilNameChange();
                $nameRules[] = function ($attribute, $value, $fail) use ($daysRemaining, $user) {
                    $lastChange = $user->last_name_change ? $user->last_name_change->format('d/m/Y') : 'nunca';
                    $fail("Solo puedes cambiar tu nombre cada 30 días. Último cambio: {$lastChange}. Faltan {$daysRemaining} días para poder cambiarlo nuevamente.");
                };
            }
        }
        
        return [
            'name' => $nameRules,
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
        ];
    }
}
