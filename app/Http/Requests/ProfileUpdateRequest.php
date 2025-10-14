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
        
        // Si el usuario ya cambió su nombre y está intentando cambiarlo de nuevo
        if ($user->name_changed && $this->input('name') !== $user->name) {
            $empresa = $user->empresa;
            
            // Verificar si la empresa permite el cambio (por ejemplo, si la empresa cambió su nombre recientemente)
            if (!$empresa || !$empresa->allows_user_name_change) {
                $nameRules[] = function ($attribute, $value, $fail) use ($user) {
                    $fail('Solo puedes cambiar tu nombre una vez (cambiado el ' . $user->name_changed_at->format('d/m/Y') . '). Para cambiarlo nuevamente, la empresa debe cambiar su nombre primero.');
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
