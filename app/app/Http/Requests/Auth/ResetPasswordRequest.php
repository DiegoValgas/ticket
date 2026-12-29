<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ResetPasswordRequest extends FormRequest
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
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email', 'exists:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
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
            'token.required' => 'O token é obrigatório.',
            'token.string' => 'Dado inválido para token.',

            'email.required' => 'O email é obrigatório.',
            'email.string' => 'Dado inválido para email.',
            'email.email' => 'O email informado não é um endereço de email válido.',
            'email.exists' => 'O email informado não existe na base de dados.',

            'password.required' => 'A senha é obrigatório.',
            'password.string' => 'Dado inválido para senha.',
            'password.min' => 'Utilize no mínimo 8 caracteres para a senha.',
            'password.confirmed' => 'Combinação de senhas inválida.',
        ];
    }
}
