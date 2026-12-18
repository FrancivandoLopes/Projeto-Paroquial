<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Estrutura real da paróquia: comunidades, grupos, pastorais e administrador geral.
        $this->call(CoreSeeder::class);

        // Conteúdo de demonstração (notícias, eventos, horários de exemplo) — só em ambiente local.
        if (app()->environment('local')) {
            $this->call(DemoSeeder::class);
        }
    }
}
