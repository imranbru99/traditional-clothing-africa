<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Jollof is an argument'],
            [
                'title' => 'Jollof is an argument',
                'happened_on' => 'A pot of rice',
                'place' => 'Ghana, Nigeria, Senegal',
                'summary' => 'Tomato rice. Ghanaian, Nigerian, and Senegalese thieboudienne are three pots.',
                'practice' => 'Name the country on the card or do not print the card.',
                'source' => 'Food custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Injera and the fast'],
            [
                'title' => 'Injera and the fast',
                'happened_on' => 'A shared tray',
                'place' => 'Ethiopia and Eritrea',
                'summary' => 'A sour flatbread. During the Orthodox fast the tray is vegan in many houses.',
                'practice' => 'Eat from the side in front of you.',
                'source' => 'Food custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Anansi'],
            [
                'title' => 'Anansi',
                'happened_on' => 'A spider',
                'place' => 'Akan telling, then the Caribbean',
                'summary' => 'A trickster. The Akan story and the Jamaican Anansi are cousins, not the same text.',
                'practice' => 'Say where you heard it.',
                'source' => 'Public folktale',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Kora and mbira'],
            [
                'title' => 'Kora and mbira',
                'happened_on' => 'Two instruments',
                'place' => 'Mande worlds and Shona worlds',
                'summary' => 'A kora is a harp-lute of Mande griots. An mbira is a Shona lamellophone. They do not belong on one \'tribal\' track.',
                'practice' => 'Name the people and the player.',
                'source' => 'Instrument families',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A greeting with care'],
            [
                'title' => 'A greeting with care',
                'happened_on' => 'Shikamoo',
                'place' => 'Swahili',
                'summary' => 'Shikamoo is said to an elder. The reply is marahaba. Habari is the ordinary how-are-you.',
                'practice' => 'Age changes the word.',
                'source' => 'Everyday Swahili',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Lalibela'],
            [
                'title' => 'Lalibela',
                'happened_on' => 'Rock churches',
                'place' => 'Ethiopia',
                'summary' => 'Twelve rock-hewn churches. A World Heritage site and a living church.',
                'practice' => 'Dress as the church asks. A photograph of the liturgy may be refused.',
                'source' => 'UNESCO listing and church rule',
            ]
        );
    }
}
