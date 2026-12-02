<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\JinjaCard::query()->updateOrCreate(
            ['shrine_name' => 'Shrine 1'],
            [
                'shrine_name' => 'Shrine 1',
                'kami_name' => 'Kami 1',
                'city_name' => 'City 1',
                'hours_text' => 'Hours 1',
                'checked_on' => '2026-12-02',
                'visited' => true,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\JinjaCard::query()->updateOrCreate(
            ['shrine_name' => 'Shrine 2'],
            [
                'shrine_name' => 'Shrine 2',
                'kami_name' => 'Kami 2',
                'city_name' => 'City 2',
                'hours_text' => 'Hours 2',
                'checked_on' => '2026-12-03',
                'visited' => false,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\JinjaCard::query()->updateOrCreate(
            ['shrine_name' => 'Shrine 3'],
            [
                'shrine_name' => 'Shrine 3',
                'kami_name' => 'Kami 3',
                'city_name' => 'City 3',
                'hours_text' => 'Hours 3',
                'checked_on' => '2026-12-04',
                'visited' => true,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Jinjashrine Shrine',
                'reach' => 'desk1@shinto-shrine-finder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Shinto desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'priest',
                'place_name' => 'Jinjashrine Shrine',
                'reach' => 'desk2@shinto-shrine-finder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Shinto desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'host',
                'place_name' => 'Jinjashrine Shrine',
                'reach' => 'desk3@shinto-shrine-finder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Shinto desk.',
            ]
        );
    }
}
