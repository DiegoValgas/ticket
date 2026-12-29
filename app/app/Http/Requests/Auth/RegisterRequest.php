<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:80', 'unique:users,email'],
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
            'name.required' => 'O nome é obrigatório.',
            'name.string' => 'Dado inválido para o nome.',
            'name.min' => 'Utilize no mínimo 3 caracteres para o nome.',
            'name.max' => 'Utilize no máximo 120 caracteres para o nome.',

            'email.required' => 'O email é obrigatório.',
            'email.string' => 'Dado inválido para email.',
            'email.email' => 'O email informado não é um endereço de email válido.',
            'email.max' => 'Utilize no máximo 80 caracteres para o email.',
            'email.unique' => 'O email informado já está em uso.',

            'password.required' => 'A senha é obrigatório.',
            'password.string' => 'Dado inválido para senha.',
            'password.min' => 'Utilize no mínimo 8 caracteres para a senha.',
            'password.confirmed' => 'Combinação de senhas inválida.',
        ];
    }
}
