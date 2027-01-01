<?php

namespace Database\Seeders;

use App\Models\Application;
use Illuminate\Database\Seeder;

class ApplicationSeeder extends Seeder
{
    public function run(): void
    {
        // [category, name, developer, url, status, last_updated, notes]
        $fans = [
            // ---------- Android App ----------
            ['Android App', 'Ngidol48', 'Rafli Ramadhan', 'https://play.google.com/store/apps/details?id=com.arira.ngidol48', 'archived', '2023-05-23', 'Diarsipkan di GitHub 20 Desember 2023.'],
            ['Android App', 'Wots48 (Android Version)', 'PT Deutsche Freunde Indonesia', 'https://play.google.com/store/apps/details?id=co.median.android.ejrljj', 'active', null, null],

            // ---------- Web App ----------
            ['Web App', 'Wots48 (Web Version)', 'crstlnz', 'https://dc.crstlnz.my.id/', 'active', null, null],
            ['Web App', 'JKT48 Wiki', 'penguinwota', 'https://jkt48wiki.miraheze.org/', 'active', null, null],
            ['Web App', 'JKT48 Information Center', 'penguinwota', 'https://jkt48.vercel.app/', 'archived', null, null],
            ['Web App', 'Sajak JKT48', 'Rifki Ardiansyah', 'https://jkt48hub.github.io/sajak', 'active', null, null],
            ['Web App', 'Kata Oshi', 'Sasae Collective', 'https://sasaecollective.github.io/kata-oshi/', 'active', null, null],
            ['Web App', 'JKT48 Showroom (Fans Version)', 'Ikhbal Dwiyantoro dan Aldy Revigustian', 'https://www.jkt48showroom.com/', 'active', null, null],
            ['Web App', 'JKT48 Member Sorter', 'Aditya Dwi Wicaksono', 'https://jkt48membersorter.vercel.app/', 'active', null, null],
            ['Web App', 'JKT48 Member Rank Battle', 'kudapanrumput', 'https://kudapan-rumput.github.io/', 'archived', '2021-07-05', null],
            ['Web App', 'JKT48 Ship Rank Battle', 'kudapanrumput', 'https://kudapan-rumput.github.io/ship/', 'archived', '2021-03-25', null],
            ['Web App', 'Wotla', 'Widdy JP', 'https://wotla.widdyjp.dev/', 'active', null, null],

            // ---------- Portal ----------
            ['Portal', 'Sasae Collective (Koleksi Majalah)', 'Sasae Collective', 'https://sasaecollective.github.io/', 'active', null, null],

            // ---------- Game ----------
            ['Game', 'Floniverse Adventure', 'HIBIKUN', 'https://habilihsanproject.github.io/floniverse/', 'active', null, null],
            ['Game', 'Chika Kembar', 'Hasubi Eruha', 'https://hasubieruha.github.io/chikakembar/', 'active', null, null],
            ['Game', 'Azizi Keren', 'Hasubi Eruha', 'https://hasubieruha.github.io/azizikeren/', 'active', null, null],
            ['Game', 'Chika Watermelon', 'yssctmr', 'https://yssctmr.github.io/watermelon/', 'active', null, null],
            ['Game', 'Krispi Blast', 'yssctmr', 'https://krispiblast-yssctmr.vercel.app/', 'active', null, null],
            ['Game', 'Guess Blurred JKT48 Member', 'Agmar', 'https://jkt48-blurred-agm4r.vercel.app/', 'active', null, null],
            ['Game', 'JKT48 Pause Game', 'Agmar', 'https://jkt48-blurred.vercel.app/pause-game', 'active', null, null],
            ['Game', 'JKT48 Blind Ranking Oshi', 'Agmar', 'https://jkt48-blurred-agm4r.vercel.app/blind-ranking-oshi', 'active', null, null],

            // ---------- Bot Telegram ----------
            ['Bot Telegram', 'JKT48 Live', null, 'https://t.me/JKT48Live', 'active', null, null],
            ['Bot Telegram', 'JKT48 x SHOWROOM Log', null, 'https://t.me/showroomlog48', 'active', null, null],
            ['Bot Telegram', 'JKT48 Live Command Bot', null, 'https://t.me/JKT48LiveCmdBot', 'active', null, null],
            ['Bot Telegram', 'JKT48 PM Downloader Bot', null, 'https://t.me/pmdownloadbot', 'active', null, null],
        ];

        $positions = [];
        foreach ($fans as $row) {
            [$category, $name, $developer, $url, $status, $lastUpdated, $notes] = $row;
            $positions[$category] = ($positions[$category] ?? 0) + 1;

            Application::updateOrCreate(
                ['url' => $url],
                [
                    'type' => 'fans',
                    'category' => $category,
                    'name' => $name,
                    'developer' => $developer,
                    'status' => $status,
                    'last_updated' => $lastUpdated,
                    'notes' => $notes,
                    'position' => $positions[$category],
                ],
            );
        }

        $this->command->info('Applications seeded: '.count($fans).' fan-made apps.');
    }
}
