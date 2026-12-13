<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ForumHomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_mostra_posts_recentes_ordenados_com_contadores_e_rail(): void
    {
        $user = User::factory()->create(['name' => 'Autora Teste']);

        $t0 = Post::factory()->for($user)->create([
            'title' => 'Post T0 antigo',
            'excerpt' => 'Resumo do post antigo',
            'created_at' => now()->subDays(3),
        ]);
        $t1 = Post::factory()->for($user)->create([
            'title' => 'Post T1 meio',
            'excerpt' => 'Resumo do post do meio',
            'created_at' => now()->subDays(2),
        ]);
        $t2 = Post::factory()->for($user)->create([
            'title' => 'Post T2 novo',
            'excerpt' => 'Resumo do post novo',
            'likes' => 7,
            'created_at' => now()->subDay(),
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSeeInOrder(['Post T2 novo', 'Post T1 meio', 'Post T0 antigo']);

        foreach ([$t0, $t1, $t2] as $post) {
            $response->assertSee($post->title);
            $response->assertSee($post->excerpt);
        }
        $response->assertSee('Autora Teste');
        $response->assertSee('aria-label="7 curtidas"', false);
        $response->assertSee('comentários');

        // Tempo (AC1): cada card renderiza um <time> com datetime
        $response->assertSee('<time datetime="', false);
        $this->assertSame(3, substr_count($response->getContent(), '<time'));
        $response->assertSee($t2->created_at->toDateString(), false);

        // Rail direita
        $response->assertSee('Criar post');
        $response->assertSee('Top Users');
        $response->assertSee('Active Topics');
        $response->assertSee('About');
    }

    public function test_home_vazia_mostra_empty_state_com_cta_unico(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Nenhum post ainda. Crie o primeiro.');

        // AC: centro mostra empty state com exatamente 1 CTA; sidebar/rail permanecem
        // (a rail tem seu próprio CTA estático, por isso contamos só dentro do <main>).
        $main = $this->extractMain($response->getContent());
        $this->assertSame(1, substr_count($main, 'Criar post'));

        // Sidebar/rail permanecem
        $response->assertSee('Fóruns');
        $response->assertSee('Top Users');
    }

    public function test_busca_sem_resultado_mostra_mensagem_e_botao_limpar(): void
    {
        User::factory()->create();
        Post::factory()->create(['title' => 'Post sobre Laravel', 'excerpt' => 'Resumo laravel']);

        $response = $this->get('/?q=inexistente');

        $response->assertStatus(200);
        $response->assertSee('Nada com este filtro.');
        $response->assertSee('Limpar');
        $response->assertSee('href="/"', false);
        $response->assertDontSee('Post sobre Laravel');
    }

    public function test_busca_trata_curingas_como_literais(): void
    {
        User::factory()->create();
        Post::factory()->create(['title' => 'Post sobre Laravel', 'excerpt' => 'Resumo laravel']);
        Post::factory()->create(['title' => '100% remoto', 'excerpt' => 'Vaga']);

        // % e _ devem casar literalmente, não como curingas do LIKE
        $response = $this->get('/?q=%');

        $response->assertStatus(200);
        $response->assertSee('100% remoto');
        $response->assertDontSee('Post sobre Laravel');
    }

    private function extractMain(string $html): string
    {
        if (preg_match('/<main\b.*?<\/main>/s', $html, $m)) {
            return $m[0];
        }

        return $html;
    }
}
