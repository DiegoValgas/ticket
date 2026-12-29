<?php

namespace App\Http\Requests\App;

use App\Enums\CashEntryType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CashEntryRequest extends FormRequest
{
    /**
     * Determine whether the current user may submit a cash entry.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules for cash entry data.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $userId = $this->user()->id;

        return [
            'type' => ['required', Rule::enum(CashEntryType::class)],
            'bank_account_id' => [
                'required',
                'integer',
                Rule::exists('bank_accounts', 'id')->where('user_id', $userId),
            ],
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where('user_id', $userId),
            ],
            'description' => ['required', 'string', 'max:160'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:999999999999.99'],
            'entry_date' => ['required', 'date'],
            'additional_description' => ['nullable', 'string', 'max:5000'],
        ];
    }

    /**
     * Get the messages for cash entry validation errors.
     *
     * @return array<string>
     */
    public function messages(): array
    {
        return [
            'type.required' => 'O tipo do lançamento é obrigatório.',
            'type.enum' => 'Selecione despesa ou receita.',
            'bank_account_id.required' => 'A conta bancária é obrigatória.',
            'bank_account_id.integer' => 'Selecione uma conta bancária válida.',
            'bank_account_id.exists' => 'A conta bancária selecionada não está disponível.',
            'category_id.required' => 'A categoria é obrigatória.',
            'category_id.integer' => 'Selecione uma categoria válida.',
            'category_id.exists' => 'A categoria selecionada não está disponível.',
            'description.required' => 'A descrição breve é obrigatória.',
            'description.string' => 'A descrição breve deve ser um texto válido.',
            'description.max' => 'A descrição breve deve ter no máximo 160 caracteres.',
            'amount.required' => 'O valor é obrigatório.',
            'amount.numeric' => 'O valor deve ser numérico.',
            'amount.gt' => 'O valor deve ser maior que zero.',
            'amount.max' => 'O valor excede o limite permitido.',
            'entry_date.required' => 'A data do lançamento é obrigatória.',
            'entry_date.date' => 'Informe uma data válida.',
            'additional_description.string' => 'A descrição adicional deve ser um texto válido.',
            'additional_description.max' =>
                'A descrição adicional deve ter no máximo 5000 caracteres.',
        ];
    }
}
