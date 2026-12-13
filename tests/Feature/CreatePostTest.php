<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreatePostTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_contem_form_de_criacao_no_modal(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('id="create-post-modal"', false);
        $response->assertSee('action="/publicar"', false);
        $response->assertSee('name="title"', false);
        $response->assertSee('name="body"', false);
        $response->assertSee('data-open-create-post', false);
        $response->assertSee('Cancelar');
        $response->assertSee('Publicar');
    }

    public function test_criar_post_valido_redireciona_com_flash_e_salva_no_banco(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/publicar', [
            'title' => 'Anúncio importante',
            'body' => 'Este corpo tem mais de vinte caracteres.',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHas('post_created', 'Post publicado com sucesso!');

        $this->assertDatabaseHas('posts', [
            'title' => 'Anúncio importante',
            'status' => 'publicado',
            'user_id' => $user->id,
        ]);

        $follow = $this->actingAs($user)->get('/');
        $follow->assertStatus(200);
        $follow->assertSee('Post publicado com sucesso!');
        $follow->assertSee('Anúncio importante');
    }

    public function test_criar_post_invalido_volta_com_erro_ptbr_e_old(): void
    {
        $user = User::factory()->create();
        $body = 'Este corpo é válido e longo o suficiente.';

        $response = $this->actingAs($user)->from('/')->post('/publicar', [
            'title' => 'Abcd',
            'body' => $body,
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHasErrors([
            'title' => 'O título deve ter pelo menos 5 caracteres.',
        ]);

        $this->assertDatabaseMissing('posts', ['title' => 'Abcd']);

        $follow = $this->actingAs($user)->followingRedirects()->from('/')->post('/publicar', [
            'title' => 'Abcd',
            'body' => $body,
        ]);

        $follow->assertStatus(200);
        $follow->assertSee('O título deve ter pelo menos 5 caracteres.');
        // Texto digitado permanece idêntico (old()).
        $follow->assertSee($body);
    }

    public function test_post_invalido_marca_reabertura_do_modal(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->followingRedirects()->from('/')->post('/publicar', [
            'title' => 'Abcd',
            'body' => 'Corpo válido com mais de dez caracteres.',
        ]);

        $response->assertStatus(200);
        $response->assertSee('id="create-post-modal"', false);
        $response->assertSee('data-open="true"', false);
        $response->assertSee('aria-invalid="true"', false);
    }

    public function test_criar_post_sem_usuarios_volta_com_erro_e_sem_criar(): void
    {
        // Sem login e sem usuários, o middleware auth barra antes do controller.
        $response = $this->from('/')->post('/publicar', [
            'title' => 'Anúncio importante',
            'body' => 'Este corpo tem mais de vinte caracteres.',
        ]);

        $response->assertRedirect('/login');
        $this->assertDatabaseCount('posts', 0);
    }
}
