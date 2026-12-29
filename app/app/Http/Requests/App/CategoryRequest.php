<?php

namespace App\Http\Requests\App;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    /**
     * Determine whether the current user may submit a category.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules for category data.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $categoryId = $this->user()->categories()
            ->whereKey($this->route('category'))
            ->value('id');

        return [
            'name' => [
                'required',
                'string',
                'max:120',
                Rule::unique('categories', 'name')
                    ->where('user_id', $this->user()->id)
                    ->ignore($categoryId),
            ],
        ];
    }

    /**
     * Get the messages for category validation errors.
     *
     * @return array<string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'O nome da categoria é obrigatório.',
            'name.string' => 'O nome da categoria deve ser um texto válido.',
            'name.max' => 'O nome da categoria deve ter no máximo 120 caracteres.',
            'name.unique' => 'Você já possui uma categoria com este nome.',
        ];
    }
}
