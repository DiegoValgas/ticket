<?php

namespace App\Http\Requests\App;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class AvatarRequest extends FormRequest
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
            'image' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'metadata' => ['required', 'array'],
            'metadata.original_width' => ['required', 'integer', 'min:1'],
            'metadata.original_height' => ['required', 'integer', 'min:1'],
            'metadata.crop_x' => ['required', 'integer', 'min:0'],
            'metadata.crop_y' => ['required', 'integer', 'min:0'],
            'metadata.crop_width' => ['required', 'integer', 'min:1'],
            'metadata.crop_height' => ['required', 'integer', 'min:1'],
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
            'image.required' => 'A imagem é obrigatória.',
            'image.file' => 'O arquivo enviado para a imagem é inválido.',
            'image.image' => 'O arquivo enviado deve ser uma imagem.',
            'image.mimes' => 'A imagem deve estar no formato JPG, JPEG, PNG ou WEBP.',
            'image.max' => 'A imagem deve ter no máximo 10 MB.',

            'metadata.required' => 'Os metadados da imagem são obrigatórios.',
            'metadata.array' => 'Os metadados da imagem devem ser válidos.',

            'metadata.original_width.required' => 'A largura original da imagem é obrigatória.',
            'metadata.original_width.integer' => 'A largura original da imagem deve ser um número inteiro.',
            'metadata.original_width.min' => 'A largura original da imagem deve ser maior que zero.',

            'metadata.original_height.required' => 'A altura original da imagem é obrigatória.',
            'metadata.original_height.integer' => 'A altura original da imagem deve ser um número inteiro.',
            'metadata.original_height.min' => 'A altura original da imagem deve ser maior que zero.',

            'metadata.crop_x.required' => 'A posição horizontal do recorte é obrigatória.',
            'metadata.crop_x.integer' => 'A posição horizontal do recorte deve ser um número inteiro.',
            'metadata.crop_x.min' => 'A posição horizontal do recorte não pode ser negativa.',

            'metadata.crop_y.required' => 'A posição vertical do recorte é obrigatória.',
            'metadata.crop_y.integer' => 'A posição vertical do recorte deve ser um número inteiro.',
            'metadata.crop_y.min' => 'A posição vertical do recorte não pode ser negativa.',

            'metadata.crop_width.required' => 'A largura do recorte é obrigatória.',
            'metadata.crop_width.integer' => 'A largura do recorte deve ser um número inteiro.',
            'metadata.crop_width.min' => 'A largura do recorte deve ser maior que zero.',

            'metadata.crop_height.required' => 'A altura do recorte é obrigatória.',
            'metadata.crop_height.integer' => 'A altura do recorte deve ser um número inteiro.',
            'metadata.crop_height.min' => 'A altura do recorte deve ser maior que zero.',
        ];
    }
}
