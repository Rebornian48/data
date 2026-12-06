<?php

namespace Database\Seeders;

use App\Models\Team;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    public function run(): void
    {
        $teams = [
            ['code' => 'J',       'name' => 'Tim J',       'color' => '#8B0000', 'formed_at' => '2012-12-23', 'disbanded_at' => '2021-03-14'],
            ['code' => 'KIII',    'name' => 'Tim KIII',    'color' => '#FADFAD', 'formed_at' => '2013-06-25', 'disbanded_at' => '2021-03-13'],
            ['code' => 'T',       'name' => 'Tim T',       'color' => '#FB607F', 'formed_at' => '2015-01-26', 'disbanded_at' => '2021-03-12', 'notes' => 'Dibubarkan 31 Des 2019, dibentuk kembali 22 Agu 2020, dibubarkan lagi 12 Mar 2021.'],
            ['code' => 'Love',    'name' => 'Team Love',   'color' => '#FF00FF', 'formed_at' => '2026-04-01', 'disbanded_at' => null, 'notes' => 'Simbol: ♥ (hati). Diumumkan 2025-12-20 (The First Snow - JKT48 14th Anniversary Concert), resmi terbentuk 2026-04-01.'],
            ['code' => 'Dream',   'name' => 'Team Dream',  'color' => '#00FFFF', 'formed_at' => '2026-04-01', 'disbanded_at' => null, 'notes' => 'Simbol: ★ (bintang). Diumumkan 2025-12-20 (The First Snow - JKT48 14th Anniversary Concert), resmi terbentuk 2026-04-01.'],
            ['code' => 'Passion', 'name' => 'Team Passion', 'color' => '#FFBF00', 'formed_at' => '2026-04-01', 'disbanded_at' => null, 'notes' => 'Simbol: 🔥 (api). Diumumkan 2025-12-20 (The First Snow - JKT48 14th Anniversary Concert), resmi terbentuk 2026-04-01.'],
        ];

        foreach ($teams as $data) {
            Team::updateOrCreate(['code' => $data['code']], $data);
        }

        $this->command->info('Seeded '.count($teams).' teams.');
    }
}
