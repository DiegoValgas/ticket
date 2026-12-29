<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'exists:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'remember' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * Get the validation messages.
     *
     * @return array<string>
     */
    public function messages(): array
    {
        return [
            'email.required' => 'O email é obrigatório.',
            'email.email' => 'O email informado não é um endereço de email válido.',
            'email.exists' => 'Nenhuma conta foi encontrada para este email.',

            'password.required' => 'A senha é obrigatório.',
            'password.string' => 'Dado inválido para senha.',
            'password.min' => 'A senha deve conter 8 ou mais caracteres.',
        ];
    }
}
