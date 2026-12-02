<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\DuaPage::query()->updateOrCreate(
            ['need_name' => 'Need 1'],
            [
                'need_name' => 'Need 1',
                'prayed_on' => '2026-12-02',
                'after_salah' => true,
                'hands_raised' => true,
                'salah_name' => 'fajr',
                'private' => true,
                'words' => 'Notes for words on record 1.'
            ]
        );
        \App\Models\DuaPage::query()->updateOrCreate(
            ['need_name' => 'Need 2'],
            [
                'need_name' => 'Need 2',
                'prayed_on' => '2026-12-03',
                'after_salah' => false,
                'hands_raised' => false,
                'salah_name' => 'dhuhr',
                'private' => false,
                'words' => 'Notes for words on record 2.'
            ]
        );
        \App\Models\DuaPage::query()->updateOrCreate(
            ['need_name' => 'Need 3'],
            [
                'need_name' => 'Need 3',
                'prayed_on' => '2026-12-04',
                'after_salah' => true,
                'hands_raised' => true,
                'salah_name' => 'asr',
                'private' => true,
                'words' => 'Notes for words on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'household',
                'place_name' => 'Munajatbook Masjid',
                'reach' => 'desk1@islamic-prayer-journal.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'imam',
                'place_name' => 'Munajatbook Masjid',
                'reach' => 'desk2@islamic-prayer-journal.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'teacher',
                'place_name' => 'Munajatbook Masjid',
                'reach' => 'desk3@islamic-prayer-journal.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
    }
}
