<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\JatakaTale::query()->updateOrCreate(
            ['story_title' => 'Story 1'],
            [
                'story_title' => 'Story 1',
                'moral_line' => 'Moral 1',
                'age_band' => '4to6',
                'told_on' => '2026-12-02',
                'told' => true,
                'narrator' => 'Narrator 1',
                'script' => 'Notes for script on record 1.'
            ]
        );
        \App\Models\JatakaTale::query()->updateOrCreate(
            ['story_title' => 'Story 2'],
            [
                'story_title' => 'Story 2',
                'moral_line' => 'Moral 2',
                'age_band' => '7to9',
                'told_on' => '2026-12-03',
                'told' => false,
                'narrator' => 'Narrator 2',
                'script' => 'Notes for script on record 2.'
            ]
        );
        \App\Models\JatakaTale::query()->updateOrCreate(
            ['story_title' => 'Story 3'],
            [
                'story_title' => 'Story 3',
                'moral_line' => 'Moral 3',
                'age_band' => '10to12',
                'told_on' => '2026-12-04',
                'told' => true,
                'narrator' => 'Narrator 3',
                'script' => 'Notes for script on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'sitter',
                'place_name' => 'Jatakastory Center',
                'reach' => 'desk1@buddhist-kids-stories.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'teacher',
                'place_name' => 'Jatakastory Center',
                'reach' => 'desk2@buddhist-kids-stories.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'novice',
                'place_name' => 'Jatakastory Center',
                'reach' => 'desk3@buddhist-kids-stories.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
    }
}
