<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_paginas_estaticas_retornam_200(): void
    {
        $post = Post::factory()->create();
        $this->get('/login')->assertOk()->assertSee('Entrar', false);
        $this->get('/register')->assertOk()->assertSee('Criar conta', false);
        $this->get('/recovery-password')->assertOk()->assertSee('Recuperar senha');
        $this->get('/profile')->assertOk();
        $this->get('/profile/edit')->assertOk()->assertSee('Editar perfil', false);
        $this->get('/config')->assertOk()->assertSee('Configurações', false);
        $this->get("/posts/{$post->id}")->assertOk()->assertSee('Voltar ao feed', false);
    }

    public function test_forum_layout_pages_receive_the_profile_image_url_from_their_controllers(): void
    {
        Storage::fake('public');
        $imagePath = 'profile-images/avatar.png';
        Storage::disk('public')->put($imagePath, 'image-data');
        $user = User::factory()->create(['path_image' => $imagePath]);
        $post = Post::factory()->create();
        $expectedUrl = Storage::disk('public')->url($imagePath);

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertViewHas('profileImageUrl', $expectedUrl)
            ->assertSee('src="'.$expectedUrl.'"', false);

        $this->get('/config')
            ->assertOk()
            ->assertViewHas('profileImageUrl', $expectedUrl)
            ->assertSee('src="'.$expectedUrl.'"', false);

        $this->get("/posts/{$post->id}")
            ->assertOk()
            ->assertViewHas('profileImageUrl', $expectedUrl)
            ->assertSee('src="'.$expectedUrl.'"', false);
    }

    public function test_registro_redireciona_para_aviso_de_verificacao(): void
    {
        $response = $this->post('/register', [
            'name' => 'Nova Usuária',
            'email' => 'nova@exemplo.com',
            'password' => 'senha-segura-123',
            'password_confirmation' => 'senha-segura-123',
        ]);

        $response->assertRedirect('/email/verify');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'nova@exemplo.com']);

        $this->get('/email/verify')->assertOk();
    }

    public function test_logout_encerra_sessao(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_thread_tem_forms_ligados_aos_controllers(): void
    {
        $post = Post::factory()->create();

        $this->get("/posts/{$post->id}")
            ->assertOk()
            ->assertSee('action="/posts/'.$post->id.'/comments"', false);
    }

    public function test_resposta_pela_thread_cria_comentario(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create();

        $response = $this->actingAs($user)
            ->from("/posts/{$post->id}")
            ->post("/posts/{$post->id}/comments", ['comment' => 'Resposta vinda da thread.']);

        $response->assertRedirect();
        $response->assertSessionHas('comment_created');
        $this->assertDatabaseHas('comments', [
            'post_id' => $post->id,
            'comment' => 'Resposta vinda da thread.',
        ]);
    }

    public function test_curtir_pela_thread_alterna_like(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create(['likes' => 0]);

        $response = $this->actingAs($user)->post("/posts/{$post->id}/like");

        $response->assertRedirect();
        $response->assertSessionHas('post_liked', 'Post curtido!');
        $this->assertDatabaseHas('post_likes', ['post_id' => $post->id, 'user_id' => $user->id]);

        $unlike = $this->actingAs($user)->post("/posts/{$post->id}/like");

        $unlike->assertSessionHas('post_liked', 'Curtida removida.');
        $this->assertDatabaseMissing('post_likes', ['post_id' => $post->id, 'user_id' => $user->id]);
    }
}
