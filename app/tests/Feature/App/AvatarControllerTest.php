<?php

namespace Tests\Feature\App;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AvatarControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_validation_empty_data(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson('/app/avatar', [])
            ->assertUnprocessable()
            ->assertJsonFragment([
                'image' => ['A imagem é obrigatória.'],
                'metadata' => ['Os metadados da imagem são obrigatórios.'],
                'metadata.original_width' => ['A largura original da imagem é obrigatória.'],
                'metadata.original_height' => ['A altura original da imagem é obrigatória.'],
                'metadata.crop_x' => ['A posição horizontal do recorte é obrigatória.'],
                'metadata.crop_y' => ['A posição vertical do recorte é obrigatória.'],
                'metadata.crop_width' => ['A largura do recorte é obrigatória.'],
                'metadata.crop_height' => ['A altura do recorte é obrigatória.'],
            ]);
    }

    public function test_validation_image_and_metadata_invalid_type(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson('/app/avatar', [
                'image' => 'avatar.jpg',
                'metadata' => 'wrong-format',
            ])
            ->assertUnprocessable()
            ->assertJsonFragment([
                'image' => [
                    'O arquivo enviado para a imagem é inválido.',
                    'O arquivo enviado deve ser uma imagem.',
                    'A imagem deve estar no formato JPG, JPEG, PNG ou WEBP.'
                ],
                'metadata' => ['Os metadados da imagem devem ser válidos.'],
            ]);
    }

    public function test_validation_metadata_properties_invalid_type(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson('/app/avatar', [
                'metadata' => [
                    'original_width' => 'invalid',
                    'original_height' => 'invalid',
                    'crop_x' => 'invalid',
                    'crop_y' => 'invalid',
                    'crop_width' => 'invalid',
                    'crop_height' => 'invalid',
                ],
            ])
            ->assertUnprocessable()
            ->assertJsonFragment([
                'image' => ['A imagem é obrigatória.'],
                'metadata.original_width' => ['A largura original da imagem deve ser um número inteiro.'],
                'metadata.original_height' => ['A altura original da imagem deve ser um número inteiro.'],
                'metadata.crop_x' => ['A posição horizontal do recorte deve ser um número inteiro.'],
                'metadata.crop_y' => ['A posição vertical do recorte deve ser um número inteiro.'],
                'metadata.crop_width' => ['A largura do recorte deve ser um número inteiro.'],
                'metadata.crop_height' => ['A altura do recorte deve ser um número inteiro.'],
            ]);
    }

    public function test_validation_metadata_properties_min_value(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson('/app/avatar', [
                'metadata' => [
                    'original_width' => 0,
                    'original_height' => 0,
                    'crop_x' => -1,
                    'crop_y' => -1,
                    'crop_width' => 0,
                    'crop_height' => 0,
                ],
            ])
            ->assertUnprocessable()
            ->assertJsonFragment([
                'image' => ['A imagem é obrigatória.'],
                'metadata.original_width' => ['A largura original da imagem deve ser maior que zero.'],
                'metadata.original_height' => ['A altura original da imagem deve ser maior que zero.'],
                'metadata.crop_x' => ['A posição horizontal do recorte não pode ser negativa.'],
                'metadata.crop_y' => ['A posição vertical do recorte não pode ser negativa.'],
                'metadata.crop_width' => ['A largura do recorte deve ser maior que zero.'],
                'metadata.crop_height' => ['A altura do recorte deve ser maior que zero.'],
            ]);
    }
}
