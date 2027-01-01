<?php

namespace Database\Seeders;

use App\Models\Application;
use Illuminate\Database\Seeder;

class ApplicationSeeder extends Seeder
{
    public function run(): void
    {
        $fans = [
            // ---------- Android App ----------
            ['Android App', 'Ngidol48', 'Rafli Ramadhan', 'https://play.google.com/store/apps/details?id=com.arira.ngidol48', 'Last updated 23 Mei 2023. Diarsipkan di GitHub 20 Desember 2023.'],
            ['Android App', 'Wots48 (Android Version)', 'PT Deutsche Freunde Indonesia', 'https://play.google.com/store/apps/details?id=co.median.android.ejrljj', null],

            // ---------- Web App ----------
            ['Web App', 'Wots48 (Web Version)', 'crstlnz', 'https://dc.crstlnz.my.id/', null],
            ['Web App', 'JKT48 Wiki', 'penguinwota', 'https://jkt48wiki.miraheze.org/', null],
            ['Web App', 'JKT48 Information Center', 'penguinwota', 'https://jkt48.vercel.app/', 'Archived.'],
            ['Web App', 'Sajak JKT48', 'Rifki Ardiansyah', 'https://jkt48hub.github.io/sajak', null],
            ['Web App', 'Kata Oshi', 'Sasae Collective', 'https://sasaecollective.github.io/kata-oshi/', null],
            ['Web App', 'JKT48 Showroom (Fans Version)', 'Ikhbal Dwiyantoro dan Aldy Revigustian', 'https://www.jkt48showroom.com/', null],
            ['Web App', 'JKT48 Member Sorter', 'Aditya Dwi Wicaksono', 'https://jkt48membersorter.vercel.app/', null],
            ['Web App', 'JKT48 Member Rank Battle', 'kudapanrumput', 'https://kudapan-rumput.github.io/', 'Last updated 5 Juli 2021.'],
            ['Web App', 'JKT48 Ship Rank Battle', 'kudapanrumput', 'https://kudapan-rumput.github.io/ship/', 'Last updated 25 Maret 2021.'],
            ['Web App', 'Wotla', 'Widdy JP', 'https://wotla.widdyjp.dev/', null],
            ['Web App', 'Guess Blurred JKT48 Member', 'Agmar', 'https://jkt48-blurred-agm4r.vercel.app/', null],
            ['Web App', 'JKT48 Pause Game', 'Agmar', 'https://jkt48-blurred.vercel.app/pause-game', null],
            ['Web App', 'JKT48 Blind Ranking Oshi', 'Agmar', 'https://jkt48-blurred-agm4r.vercel.app/blind-ranking-oshi', null],

            // ---------- Portal ----------
            ['Portal', 'Sasae Collective (Koleksi Majalah)', 'Sasae Collective', 'https://sasaecollective.github.io/', null],

            // ---------- Game ----------
            ['Game', 'Floniverse Adventure', 'HIBIKUN', 'https://habilihsanproject.github.io/floniverse/', null],
            ['Game', 'Chika Kembar', 'Hasubi Eruha', 'https://hasubieruha.github.io/chikakembar/', null],
            ['Game', 'Azizi Keren', 'Hasubi Eruha', 'https://hasubieruha.github.io/azizikeren/', null],
            ['Game', 'Chika Watermelon', 'yssctmr', 'https://yssctmr.github.io/watermelon/', null],
            ['Game', 'Krispi Blast', 'yssctmr', 'https://krispiblast-yssctmr.vercel.app/', null],

            // ---------- Bot Telegram ----------
            ['Bot Telegram', 'JKT48 Live', null, 'https://t.me/JKT48Live', null],
            ['Bot Telegram', 'JKT48 x SHOWROOM Log', null, 'https://t.me/showroomlog48', null],
            ['Bot Telegram', 'JKT48 Live Command Bot', null, 'https://t.me/JKT48LiveCmdBot', null],
            ['Bot Telegram', 'JKT48 PM Downloader Bot', null, 'https://t.me/pmdownloadbot', null],
        ];

        $positions = [];
        foreach ($fans as $row) {
            [$category, $name, $developer, $url, $notes] = $row;
            $positions[$category] = ($positions[$category] ?? 0) + 1;

            Application::updateOrCreate(
                ['url' => $url],
                [
                    'type' => 'fans',
                    'category' => $category,
                    'name' => $name,
                    'developer' => $developer,
                    'notes' => $notes,
                    'position' => $positions[$category],
                ],
            );
        }

        $this->command->info('Applications seeded: '.count($fans).' fan-made apps.');
    }
}
