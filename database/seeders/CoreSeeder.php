<?php

namespace Database\Seeders;

use App\Models\Community;
use App\Models\Ministry;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Dados estruturais (seguros para produção). Pode rodar mais de uma vez sem duplicar nada.
 */
class CoreSeeder extends Seeder
{
    public function run(): void
    {
        $this->settings();
        $this->communities();
        $this->ministries();
        $this->generalAdmin();
    }

    private function settings(): void
    {
        foreach (config('portal.settings') as $key => $field) {
            // Só cria o que ainda não existe, para não sobrescrever textos já editados no painel.
            Setting::query()->firstOrCreate(['key' => $key], ['value' => $field['default'] ?? null]);
        }
    }

    private function communities(): void
    {
        $communities = [
            ['slug' => 'nossa-senhora-de-fatima', 'name' => 'Nossa Senhora de Fátima'],
            ['slug' => 'nossa-senhora-do-desterro', 'name' => 'Nossa Senhora do Desterro'],
            ['slug' => 'sagrado-coracao-de-jesus', 'name' => 'Sagrado Coração de Jesus'],
            ['slug' => 'santa-luzia', 'name' => 'Santa Luzia'],
            ['slug' => 'santo-antonio', 'name' => 'Santo Antônio'],
            ['slug' => 'matriz', 'name' => 'Comunidade da Matriz', 'is_matriz' => true,
                'short_description' => 'Paróquia Nossa Senhora da Conceição Aparecida'],
        ];

        foreach ($communities as $i => $data) {
            Community::query()->firstOrCreate(
                ['slug' => $data['slug']],
                [
                    'name' => $data['name'],
                    'short_description' => $data['short_description'] ?? 'Comunidade da Paróquia Nossa Senhora da Conceição Aparecida',
                    'is_matriz' => $data['is_matriz'] ?? false,
                    'sort_order' => $i + 1,
                    'active' => true,
                ]
            );
        }
    }

    private function ministries(): void
    {
        $items = [
            // Grupos
            ['grupo', 'liturgia', 'Liturgia'],
            ['grupo', 'ecc', 'ECC — Encontro de Casais com Cristo'],
            ['grupo', 'ejc', 'EJC — Encontro de Jovens com Cristo'],
            ['grupo', 'canto', 'Canto'],
            ['grupo', 'dizimo', 'Dízimo'],
            // Pastorais e movimentos
            ['pastoral', 'por-jesus', 'Por Jesus'],
            ['pastoral', 'pastoral-familiar', 'Pastoral Familiar'],
            ['pastoral', 'catequese', 'Catequese'],
            ['pastoral', 'crisma', 'Crisma'],
            ['pastoral', 'pastoral-do-batismo', 'Pastoral do Batismo'],
        ];

        foreach ($items as $i => [$type, $slug, $name]) {
            Ministry::query()->firstOrCreate(
                ['slug' => $slug],
                ['type' => $type, 'name' => $name, 'sort_order' => $i + 1, 'active' => true]
            );
        }
    }

    private function generalAdmin(): void
    {
        $admin = config('portal.admin');

        User::query()->firstOrCreate(
            ['email' => $admin['email']],
            [
                'name' => $admin['name'],
                'password' => $admin['password'],
                'role' => User::ROLE_GENERAL,
                'active' => true,
            ]
        );
    }
}
