<?php

namespace Tests\Feature;

use App\Core\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_exitoso_retorna_token(): void
    {
        $user = User::factory()->create([
            'email' => 'test@erp.local',
            'password' => Hash::make('secreto123'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'test@erp.local',
            'password' => 'secreto123',
        ]);

        $response->assertOk()->assertJsonStructure(['token', 'user', 'permissions']);
    }

    public function test_login_fallido_con_credenciales_invalidas(): void
    {
        User::factory()->create(['email' => 'test@erp.local', 'password' => Hash::make('secreto123')]);

        $response = $this->postJson('/api/login', [
            'email' => 'test@erp.local',
            'password' => 'incorrecta',
        ]);

        $response->assertStatus(422);
    }

    public function test_ruta_protegida_rechaza_sin_permiso(): void
    {
        $user = User::factory()->create(); // sin roles asignados

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/inventario/productos');

        $response->assertStatus(403);
    }
}
