<?php

namespace Tests\Feature;

use App\Models\Community;
use App\Models\Post;
use App\Models\User;
use Database\Seeders\CoreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CoreSeeder::class);
    }

    private function general(): User
    {
        return User::where('role', User::ROLE_GENERAL)->firstOrFail();
    }

    private function communityAdmin(string $slug): User
    {
        $user = User::create([
            'name' => 'Admin '.$slug, 'email' => $slug.'@teste.local', 'password' => 'senha-segura-1',
            'role' => User::ROLE_COMMUNITY, 'active' => true,
        ]);
        $user->communities()->sync([Community::where('slug', $slug)->value('id')]);

        return $user;
    }

    private function postFor(string $slug, string $title = 'Aviso'): Post
    {
        $post = Post::create([
            'author_name' => 'Teste', 'title' => $title, 'slug' => str($title)->slug().'-'.$slug,
            'body' => 'Texto', 'category' => 'aviso', 'scope' => 'comunitaria',
            'status' => 'publicado', 'publish_at' => now()->subHour(),
        ]);
        $post->communities()->sync([Community::where('slug', $slug)->value('id')]);

        return $post;
    }

    public function test_visitante_acessa_as_paginas_publicas_sem_conta(): void
    {
        foreach (['/', '/a-paroquia', '/comunidades', '/grupos', '/pastorais-e-movimentos', '/noticias', '/agenda', '/horarios', '/galeria', '/contato', '/sitemap.xml'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get('/comunidades/santa-luzia')->assertOk()->assertSee('Santa Luzia');
    }

    public function test_visitante_acessa_detalhe_de_uma_pastoral(): void
    {
        $this->get('/pastorais-e-movimentos/pastoral-do-batismo')
            ->assertOk()
            ->assertSee('Pastoral do Batismo');
    }

    public function test_seis_comunidades_sao_cadastradas(): void
    {
        $this->assertSame(6, Community::count());
        $this->assertTrue(Community::where('slug', 'matriz')->value('is_matriz'));
    }

    public function test_painel_exige_login(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/posts')->assertRedirect(route('admin.login'));
    }

    public function test_login_do_administrador_geral(): void
    {
        $this->post('/admin/login', ['email' => config('portal.admin.email'), 'password' => config('portal.admin.password')])
            ->assertRedirect(route('admin.dashboard'));

        $this->get('/admin')->assertOk();
    }

    public function test_senha_errada_nao_entra(): void
    {
        $this->post('/admin/login', ['email' => config('portal.admin.email'), 'password' => 'errada'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_administrador_de_comunidade_nao_acessa_area_geral(): void
    {
        $admin = $this->communityAdmin('santa-luzia');

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/users')->assertForbidden();
        $this->actingAs($admin)->get('/admin/communities')->assertForbidden();
        $this->actingAs($admin)->get('/admin/configuracoes')->assertForbidden();
    }

    public function test_administrador_de_comunidade_edita_so_o_que_e_da_sua_comunidade(): void
    {
        $admin = $this->communityAdmin('santa-luzia');
        $own = $this->postFor('santa-luzia', 'Minha noticia');
        $other = $this->postFor('santo-antonio', 'Noticia alheia');

        $this->actingAs($admin)->get(route('admin.posts.edit', $own))->assertOk();
        $this->actingAs($admin)->get(route('admin.posts.edit', $other))->assertForbidden();
        $this->actingAs($admin)->delete(route('admin.posts.destroy', $other))->assertForbidden();
        $this->assertDatabaseHas('posts', ['id' => $other->id]);

        $this->actingAs($admin)->delete(route('admin.posts.destroy', $own))->assertRedirect();
        $this->assertDatabaseMissing('posts', ['id' => $own->id]);
    }

    public function test_administrador_de_comunidade_nao_publica_em_outra_comunidade(): void
    {
        $admin = $this->communityAdmin('santa-luzia');
        $foreign = Community::where('slug', 'santo-antonio')->value('id');

        $this->actingAs($admin)->post(route('admin.posts.store'), [
            'title' => 'Tentativa', 'body' => 'x', 'category' => 'aviso',
            'communities' => [$foreign], 'status' => 'publicado',
        ])->assertSessionHasErrors('communities.0');

        $this->assertDatabaseMissing('posts', ['title' => 'Tentativa']);
    }

    public function test_administrador_de_comunidade_publica_na_propria_comunidade_com_autoria(): void
    {
        $admin = $this->communityAdmin('santa-luzia');
        $mine = Community::where('slug', 'santa-luzia')->value('id');

        $this->actingAs($admin)->post(route('admin.posts.store'), [
            'title' => 'Festa da padroeira', 'body' => 'Venha participar.', 'category' => 'aviso',
            'communities' => [$mine], 'status' => 'publicado',
        ])->assertRedirect(route('admin.posts.index'));

        $post = Post::where('title', 'Festa da padroeira')->firstOrFail();
        $this->assertSame($admin->name, $post->author_name);
        $this->assertSame('comunitaria', $post->scope);

        $this->get('/comunidades/santa-luzia')->assertSee('Festa da padroeira');
        $this->get('/noticias')->assertSee('Festa da padroeira');
    }

    public function test_rascunho_e_agendamento_nao_aparecem_no_site(): void
    {
        $admin = $this->general();
        $this->actingAs($admin)->post(route('admin.posts.store'), [
            'title' => 'Em rascunho', 'body' => 'x', 'category' => 'comunicado', 'scope' => 'paroquial', 'status' => 'rascunho',
        ])->assertRedirect();
        $this->actingAs($admin)->post(route('admin.posts.store'), [
            'title' => 'Para o futuro', 'body' => 'x', 'category' => 'comunicado', 'scope' => 'paroquial',
            'status' => 'agendado', 'publish_at' => now()->addDays(3)->format('Y-m-d\TH:i'),
        ])->assertRedirect();

        auth()->logout();
        $this->get('/noticias')->assertDontSee('Em rascunho')->assertDontSee('Para o futuro');
    }

    public function test_conteudo_paroquial_aparece_em_todas_as_comunidades(): void
    {
        $this->actingAs($this->general())->post(route('admin.posts.store'), [
            'title' => 'Comunicado geral', 'body' => 'Para todos.', 'category' => 'comunicado', 'scope' => 'paroquial', 'status' => 'publicado',
        ])->assertRedirect();

        auth()->logout();
        $this->get('/comunidades/santa-luzia')->assertSee('Comunicado geral');
        $this->get('/comunidades/matriz')->assertSee('Comunicado geral');
    }

    public function test_usuario_desativado_nao_entra(): void
    {
        $admin = $this->communityAdmin('santa-luzia');
        $admin->update(['active' => false]);

        $this->post('/admin/login', ['email' => $admin->email, 'password' => 'senha-segura-1'])->assertSessionHasErrors('email');
    }
}
