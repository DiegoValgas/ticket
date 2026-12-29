<?php

namespace App\Http\Requests\App;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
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
        /** @var User|null $user */
        $user = $this->route('user');

        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => [
                'required', 'string', 'email', 'max:80',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],
            'active' => ['required', 'boolean'],
        ];
    }

    /**
     * Get the validation messages that apply to the validation errors.
     *
     * @return array<string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'O nome é obrigatório.',
            'name.string' => 'O nome deve ser um texto válido.',
            'name.min' => 'O nome deve ter no mínimo 2 caracteres.',
            'name.max' => 'O nome deve ter no máximo 120 caracteres.',

            'email.required' => 'O email é obrigatório.',
            'email.string' => 'O email deve ser um texto válido.',
            'email.email' => 'Informe um endereço de email válido.',
            'email.max' => 'O email deve ter no máximo 80 caracteres.',
            'email.unique' => 'O email informado já está em uso.',

            'active.required' => 'O status é obrigatório.',
            'active.boolean' => 'O status não é um dado válido.',
        ];
    }
}