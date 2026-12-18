<?php

namespace Database\Seeders;

use App\Models\Community;
use App\Models\Event;
use App\Models\Ministry;
use App\Models\Post;
use App\Models\Schedule;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * CONTEÚDO DE EXEMPLO para testar o portal em ambiente local.
 * Todos os textos e horários abaixo são fictícios — não use em produção.
 * Pode rodar mais de uma vez sem duplicar registros.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', User::ROLE_GENERAL)->firstOrFail();
        $fatima = Community::where('slug', 'nossa-senhora-de-fatima')->firstOrFail();
        $matriz = Community::where('slug', 'matriz')->firstOrFail();

        // Administrador de comunidade de exemplo (acesso restrito a Nossa Senhora de Fátima)
        $communityAdmin = User::firstOrCreate(
            ['email' => 'fatima@paroquia.test'],
            ['name' => 'Admin Fátima (exemplo)', 'password' => 'senha-demo-123', 'role' => User::ROLE_COMMUNITY, 'active' => true]
        );
        $communityAdmin->communities()->syncWithoutDetaching([$fatima->id]);

        // Grupos e pastorais atuando em todas as comunidades (exemplo)
        $allCommunities = Community::pluck('id')->all();
        Ministry::all()->each(fn (Ministry $m) => $m->communities()->syncWithoutDetaching($allCommunities));

        // Horários de exemplo
        $schedules = [
            ['missa', 'Santa Missa (exemplo)', $matriz->id, 0, '08:00', 'Igreja Matriz'],
            ['missa', 'Santa Missa (exemplo)', $matriz->id, 0, '19:00', 'Igreja Matriz'],
            ['missa', 'Santa Missa (exemplo)', $fatima->id, 6, '19:30', 'Capela'],
            ['reuniao_grupo', 'Reunião do grupo de Canto (exemplo)', $fatima->id, 3, '19:30', 'Salão paroquial'],
            ['catequese', 'Encontro de Catequese (exemplo)', $matriz->id, 6, '15:00', 'Salas de catequese'],
        ];

        foreach ($schedules as [$type, $title, $communityId, $weekday, $time, $location]) {
            Schedule::firstOrCreate(
                ['type' => $type, 'title' => $title, 'community_id' => $communityId, 'weekday' => $weekday, 'start_time' => $time],
                ['location' => $location, 'active' => true]
            );
        }

        // Notícias de exemplo
        $this->post($admin, 'Bem-vindo ao novo portal paroquial (exemplo)', 'comunicado', 'paroquial', [], true,
            "Este é um **conteúdo de demonstração** criado automaticamente em ambiente local.\n\nApague ou edite pelo painel administrativo.");
        $this->post($admin, 'Campanha de arrecadação de alimentos (exemplo)', 'campanha', 'paroquial', [], false,
            'Participe da campanha solidária da paróquia. Informações de exemplo.');
        $this->post($communityAdmin, 'Novena da comunidade (exemplo)', 'celebracao', 'comunitaria', [$fatima->id], false,
            'Notícia de exemplo publicada por um administrador de comunidade.');

        // Eventos de exemplo
        $this->event($admin, 'Festa da padroeira (exemplo)', 'festa', 'paroquial', [], now()->addDays(10)->setTime(19, 0), 'Igreja Matriz');
        $this->event($communityAdmin, 'Encontro de formação (exemplo)', 'formacao', 'comunitaria', [$fatima->id], now()->addDays(4)->setTime(20, 0), 'Salão da comunidade');
    }

    private function post(User $author, string $title, string $category, string $scope, array $communityIds, bool $featured, string $body): void
    {
        $post = Post::firstOrCreate(
            ['slug' => Str::slug($title)],
            [
                'user_id' => $author->id, 'author_name' => $author->name, 'title' => $title, 'body' => $body,
                'category' => $category, 'scope' => $scope, 'status' => 'publicado',
                'is_featured' => $featured, 'publish_at' => now()->subHour(),
            ]
        );
        $post->communities()->sync($communityIds);
    }

    private function event(User $author, string $title, string $category, string $scope, array $communityIds, CarbonInterface $startsAt, string $location): void
    {
        $event = Event::firstOrCreate(
            ['slug' => Str::slug($title)],
            [
                'user_id' => $author->id, 'author_name' => $author->name, 'title' => $title,
                'description' => 'Evento de demonstração.', 'starts_at' => $startsAt, 'location' => $location,
                'category' => $category, 'scope' => $scope, 'status' => 'publicado', 'publish_at' => now()->subHour(),
            ]
        );
        $event->communities()->sync($communityIds);
    }
}
