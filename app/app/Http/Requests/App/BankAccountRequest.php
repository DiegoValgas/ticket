<?php

namespace App\Http\Requests\App;

use App\Enums\BankAccountType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BankAccountRequest extends FormRequest
{
    /**
     * Determine whether the current user may submit a bank account.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules for bank account data.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'bank_name' => ['required', 'string', 'max:120'],
            'bank_number' => ['nullable', 'string', 'max:20'],
            'account_number' => ['nullable', 'string', 'max:30'],
            'account_digit' => ['nullable', 'string', 'max:10'],
            'account_type' => ['nullable', Rule::enum(BankAccountType::class)],
        ];
    }

    /**
     * Get the messages for bank account validation errors.
     *
     * @return array<string>
     */
    public function messages(): array
    {
        return [
            'bank_name.required' => 'O nome do banco é obrigatório.',
            'bank_name.string' => 'O nome do banco deve ser um texto válido.',
            'bank_name.max' => 'O nome do banco deve ter no máximo 120 caracteres.',
            'bank_number.string' => 'O número do banco deve ser um texto válido.',
            'bank_number.max' => 'O número do banco deve ter no máximo 20 caracteres.',
            'account_number.string' => 'O número da conta deve ser um texto válido.',
            'account_number.max' => 'O número da conta deve ter no máximo 30 caracteres.',
            'account_digit.string' => 'O dígito da conta deve ser um texto válido.',
            'account_digit.max' => 'O dígito da conta deve ter no máximo 10 caracteres.',
            'account_type.enum' => 'Selecione um tipo de conta válido.',
        ];
    }
}
