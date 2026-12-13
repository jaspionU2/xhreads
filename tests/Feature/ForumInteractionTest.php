<?php

namespace Tests\Feature;

use App\Models\Comments;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ForumInteractionTest extends TestCase
{
    use RefreshDatabase;

    private function makePostWithUser(int $likes = 2): array
    {
        $user = User::factory()->create();
        $post = Post::factory()->for($user)->create(['likes' => $likes]);

        return [$user, $post];
    }

    private function makeComment(Post $post, User $user, array $overrides = []): Comments
    {
        return Comments::query()->create(array_merge([
            'comment' => 'Comentário de exemplo para testes.',
            'likes' => 0,
            'post_id' => $post->id,
            'user_id' => $user->id,
            'parent_id' => null,
        ], $overrides));
    }

    public function test_curte_post_nao_curtido_incrementa_com_toast(): void
    {
        [$user, $post] = $this->makePostWithUser(2);
        $this->actingAs($user);
        $others = User::factory()->count(2)->create();
        $post->likedByUsers()->attach($others->pluck('id'));

        $response = $this->followingRedirects()->from('/')->post("/posts/{$post->id}/like");

        $response->assertStatus(200);
        $response->assertSee('Post curtido!');
        $response->assertSee('aria-label="3 curtidas"', false);

        $this->assertDatabaseHas('post_likes', [
            'post_id' => $post->id,
            'user_id' => $user->id,
        ]);
        $this->assertSame(3, $post->fresh()->likes);
    }

    public function test_descurte_post_ja_curtido_decrementa_com_toast(): void
    {
        [$user, $post] = $this->makePostWithUser(3);
        $this->actingAs($user);
        $others = User::factory()->count(2)->create();
        $post->likedByUsers()->attach(array_merge([$user->id], $others->pluck('id')->all()));

        $response = $this->followingRedirects()->from('/')->post("/posts/{$post->id}/like");

        $response->assertStatus(200);
        $response->assertSee('Curtida removida.');
        $response->assertSee('aria-label="2 curtidas"', false);

        $this->assertDatabaseMissing('post_likes', [
            'post_id' => $post->id,
            'user_id' => $user->id,
        ]);
        $this->assertSame(2, $post->fresh()->likes);
    }

    public function test_curte_comentario_incrementa_com_toast(): void
    {
        [$user, $post] = $this->makePostWithUser(0);
        $this->actingAs($user);
        $likers = User::factory()->count(4)->create();
        $comment = $this->makeComment($post, $user, [
            'comment' => 'Comentário que será curtido.',
            'likes' => 4,
        ]);
        $comment->likedByUsers()->attach($likers->pluck('id'));

        $response = $this->followingRedirects()->from('/')->post("/comments/{$comment->id}/like");

        $response->assertStatus(200);
        $response->assertSee('Comentário curtido!');
        $response->assertSee('aria-label="5 curtidas"', false);

        $this->assertDatabaseHas('comment_likes', [
            'comment_id' => $comment->id,
            'user_id' => $user->id,
        ]);
        $this->assertSame(5, $comment->fresh()->likes);
    }

    public function test_cria_comentario_top_level_valido(): void
    {
        [$user, $post] = $this->makePostWithUser(0);
        $this->actingAs($user);

        $response = $this->from('/')->post("/posts/{$post->id}/comments", [
            'comment' => 'Comentário válido de teste.',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHas('comment_created', 'Comentário publicado com sucesso!');

        $this->assertDatabaseHas('comments', [
            'post_id' => $post->id,
            'comment' => 'Comentário válido de teste.',
            'user_id' => $user->id,
        ]);

        $follow = $this->get('/');
        $follow->assertStatus(200);
        $follow->assertSee('Comentário publicado com sucesso!');
        $follow->assertSee('Comentário válido de teste.');
    }

    public function test_reply_com_parent_de_outro_post_e_rejeitado(): void
    {
        [$userA, $postA] = $this->makePostWithUser(0);
        $this->actingAs($userA);
        $postB = Post::factory()->for($userA)->create(['likes' => 0]);
        $parentOnB = $this->makeComment($postB, $userA, ['comment' => 'Pai do outro post.']);

        $countBefore = $postA->comments()->count();

        $response = $this->from('/')->post("/posts/{$postA->id}/comments", [
            'comment' => 'Resposta válida aqui.',
            'parent_id' => $parentOnB->id,
        ]);

        $response->assertStatus(302);
        $response->assertRedirect('/');
        $response->assertSessionHasErrors('parent_id');

        $this->assertSame($countBefore, $postA->fresh()->comments()->count());
        $this->assertDatabaseMissing('comments', ['comment' => 'Resposta válida aqui.']);

        $follow = $this->followingRedirects()->from('/')->post("/posts/{$postA->id}/comments", [
            'comment' => 'Resposta válida aqui.',
            'parent_id' => $parentOnB->id,
        ]);
        $follow->assertStatus(200);
        $follow->assertSee('A resposta deve pertencer ao mesmo post.');
        $follow->assertSee('Resposta válida aqui.');
    }

    public function test_reply_a_reply_e_permitido_recursivo(): void
    {
        [$user, $post] = $this->makePostWithUser(0);
        $this->actingAs($user);
        $top = $this->makeComment($post, $user, ['comment' => 'Comentário pai recursivo.']);
        $reply = $this->makeComment($post, $user, ['comment' => 'Resposta filha.', 'parent_id' => $top->id]);

        $response = $this->from('/')->post("/posts/{$post->id}/comments", [
            'comment' => 'Neta permitida recursiva.',
            'parent_id' => $reply->id,
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHas('comment_created', 'Comentário publicado com sucesso!');

        $this->assertDatabaseHas('comments', [
            'comment' => 'Neta permitida recursiva.',
            'parent_id' => $reply->id,
            'post_id' => $post->id,
        ]);

        $follow = $this->followingRedirects()->from('/')->post("/posts/{$post->id}/comments", [
            'comment' => 'Outra neta visível.',
            'parent_id' => $reply->id,
        ]);
        $follow->assertStatus(200);
        $follow->assertSee('Comentário pai recursivo.');
        $follow->assertSee('Resposta filha.');
        $follow->assertSee('Outra neta visível.');
        $this->assertDatabaseHas('comments', [
            'comment' => 'Outra neta visível.',
            'parent_id' => $reply->id,
            'post_id' => $post->id,
        ]);
    }

    public function test_thread_recursiva_tres_niveis_renderiza_no_feed(): void
    {
        [$user, $post] = $this->makePostWithUser(0);
        $this->actingAs($user);
        $top = $this->makeComment($post, $user, ['comment' => 'Topo da thread recursiva.']);
        $child = $this->makeComment($post, $user, ['comment' => 'Filho da thread.', 'parent_id' => $top->id]);
        $neto = $this->makeComment($post, $user, ['comment' => 'Neto da thread profunda.', 'parent_id' => $child->id]);
        $neto->likedByUsers()->attach($user->id);
        $neto->update(['likes' => 1]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Topo da thread recursiva.');
        $response->assertSee('Filho da thread.');
        $response->assertSee('Neto da thread profunda.');
        $response->assertSee('id="comment-'.$neto->id.'"', false);
        $response->assertSee('aria-pressed="true"', false);
        $response->assertSee('aria-label="1 curtida"', false);
    }

    public function test_comentarios_top_level_paginados_15_por_vez(): void
    {
        [$user, $post] = $this->makePostWithUser(0);
        $this->actingAs($user);
        for ($i = 1; $i <= 17; $i++) {
            $this->makeComment($post, $user, ['comment' => "Comentário paginado {$i}."]);
        }

        $this->assertDatabaseCount('comments', 17);

        $feed = $this->get('/');
        $feed->assertStatus(200);
        $feed->assertSee('Comentário paginado 1.');
        $feed->assertSee('Comentário paginado 15.');
        $feed->assertDontSee('Comentário paginado 16.');
        $feed->assertSee('Carregar mais comentários (2 restantes)', false);
        $feed->assertSee('data-load-comments', false);

        $page2 = $this->getJson("/posts/{$post->id}/comments?page=2");
        $page2->assertStatus(200);
        $page2->assertJsonPath('has_more', false);
        $page2->assertJsonPath('total', 17);
        $page2->assertJsonFragment(['next_page' => null]);

        $html = $page2->json('html');
        $this->assertStringContainsString('Comentário paginado 16.', $html);
        $this->assertStringContainsString('Comentário paginado 17.', $html);
    }

    public function test_botao_esconder_mostrar_comentarios_visivel(): void
    {
        [$user, $post] = $this->makePostWithUser(0);
        $this->actingAs($user);
        $this->makeComment($post, $user, ['comment' => 'Comentário com toggle visível.']);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Mostrar comentários (1)');
        $response->assertSee('data-hide-comments', false);
        $response->assertSee('data-show-comments', false);
        $response->assertSee('aria-controls="comments-'.$post->id.'"', false);
        $this->assertMatchesRegularExpression(
            '/<button[^>]*id="show-comments-'.$post->id.'"[^>]*aria-expanded="true"/',
            $response->getContent()
        );
        $this->assertMatchesRegularExpression(
            '/<button[^>]*id="hide-comments-'.$post->id.'"[^>]*hidden/',
            $response->getContent()
        );
    }

    public function test_indice_comentarios_html_redireciona_para_ancora(): void
    {
        [$user, $post] = $this->makePostWithUser(0);
        $this->actingAs($user);
        $this->makeComment($post, $user, ['comment' => 'Comentário da âncora.']);

        $response = $this->get("/posts/{$post->id}/comments");

        $response->assertRedirect('/#post-'.$post->id);
    }

    public function test_erro_em_reply_aninhada_reabre_form_certo(): void
    {
        [$user, $post] = $this->makePostWithUser(0);
        $this->actingAs($user);
        $top = $this->makeComment($post, $user, ['comment' => 'Topo para reply com erro.']);
        $reply = $this->makeComment($post, $user, ['comment' => 'Reply alvo do erro.', 'parent_id' => $top->id]);

        $response = $this->from('/')->post("/posts/{$post->id}/comments", [
            'comment' => 'abc',
            'parent_id' => $reply->id,
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHasErrors([
            'comment' => 'O comentário deve ter pelo menos 5 caracteres.',
        ]);
        $response->assertSessionHas('comment_open_post', $post->id);
        $response->assertSessionHas('comment_open_parent', (string) $reply->id);

        $follow = $this->followingRedirects()->from('/')->post("/posts/{$post->id}/comments", [
            'comment' => 'abc',
            'parent_id' => $reply->id,
        ]);
        $follow->assertStatus(200);
        $follow->assertSee('O comentário deve ter pelo menos 5 caracteres.');
        $follow->assertSee('id="reply-'.$reply->id.'"', false);
        $follow->assertSee('data-auto-open="true"', false);
    }

    public function test_reply_alem_do_limite_de_profundidade_e_rejeitado(): void
    {
        [$user, $post] = $this->makePostWithUser(0);
        $this->actingAs($user);
        $parent = $this->makeComment($post, $user, ['comment' => 'Nível 1 do limite.']);
        for ($i = 2; $i <= 6; $i++) {
            $parent = $this->makeComment($post, $user, [
                'comment' => "Nível {$i} do limite.",
                'parent_id' => $parent->id,
            ]);
        }

        $countBefore = $post->comments()->count();

        $response = $this->from('/')->post("/posts/{$post->id}/comments", [
            'comment' => 'Profundo demais aqui.',
            'parent_id' => $parent->id,
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHasErrors([
            'parent_id' => 'Limite de respostas aninhadas atingido.',
        ]);
        $this->assertSame($countBefore, $post->fresh()->comments()->count());
        $this->assertDatabaseMissing('comments', ['comment' => 'Profundo demais aqui.']);
    }

    public function test_comentario_curto_volta_com_erro_ptbr_old_e_reabre_form(): void
    {
        [$user, $post] = $this->makePostWithUser(0);
        $this->actingAs($user);

        $response = $this->from('/')->post("/posts/{$post->id}/comments", [
            'comment' => 'abc',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHasErrors([
            'comment' => 'O comentário deve ter pelo menos 5 caracteres.',
        ]);
        $response->assertSessionHas('comment_open_post', $post->id);
        $response->assertSessionHas('comment_open_parent', 'top');

        $this->assertDatabaseMissing('comments', ['comment' => 'abc']);

        $follow = $this->followingRedirects()->from('/')->post("/posts/{$post->id}/comments", [
            'comment' => 'abc',
        ]);
        $follow->assertStatus(200);
        $follow->assertSee('O comentário deve ter pelo menos 5 caracteres.');
        $follow->assertSee('abc');
        $follow->assertSee('data-auto-open="true"', false);
        $follow->assertSee('aria-invalid="true"', false);
    }

    public function test_like_sem_usuarios_volta_com_erro_sem_500(): void
    {
        // Sem login e sem usuários, o middleware auth barra antes do controller.
        $response = $this->from('/')->post('/posts/1/like');

        $response->assertRedirect('/login');
        $this->assertDatabaseCount('post_likes', 0);
    }
}
