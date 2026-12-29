<?php

namespace App\Http\Requests\App;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class TicketRequest extends FormRequest
{
    /**
     * Determine whether the current user may submit ticket data.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules for ticket data.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:2', 'max:120'],
            'description' => ['required', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
        ];
    }

    /**
     * Get validation messages for ticket data.
     *
     * @return array<string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'O título é obrigatório.',
            'title.string' => 'O título deve ser um texto válido.',
            'title.min' => 'O título deve ter no mínimo 2 caracteres.',
            'title.max' => 'O título deve ter no máximo 120 caracteres.',
            'description.required' => 'A descrição é obrigatória.',
            'description.string' => 'A descrição deve ser um texto válido.',
            'description.max' => 'A descrição deve ter no máximo 5000 caracteres.',
            'price.required' => 'O valor é obrigatório.',
            'price.numeric' => 'O valor deve ser numérico.',
            'price.min' => 'O valor deve ser maior que zero.',
            'price.max' => 'O valor excede o limite permitido.',
        ];
    }
}
