<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_com_credenciais_validas_autentica_e_redireciona_para_home(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('senha-segura-123'),
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'senha-segura-123',
            'remember' => false,
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_com_senha_incorreta_retorna_erro(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('senha-segura-123'),
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'senha-errada',
            'remember' => false,
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_com_email_inexistente_retorna_erro(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email' => 'nao@existe.com',
            'password' => 'qualquer-senha',
            'remember' => false,
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
