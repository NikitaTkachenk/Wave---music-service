<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artist;
use App\Models\Album;
use App\Models\Track;
use App\Models\Genre;

class MusicSeeder extends Seeder
{
    public function run(): void
    {
        $music = [
            [
                'name' => 'The Weeknd',
                'biography' => 'Канадський співак, автор пісень у жанрах R&B та Pop.',
                'albums' => [
                    [
                        'title' => 'After Hours',
                        'year' => 2020,
                        'tracks' => [
                            ['Blinding Lights', 200, ['Pop', 'Synth-pop']],
                            ['Save Your Tears', 215, ['Pop']],
                            ['In Your Eyes', 237, ['Synth-pop']],
                            ['After Hours', 361, ['R&B']],
                        ],
                    ],
                    [
                        'title' => 'Starboy',
                        'year' => 2016,
                        'tracks' => [
                            ['Starboy', 230, ['Pop', 'R&B']],
                            ['Party Monster', 249, ['R&B']],
                            ['I Feel It Coming', 269, ['Pop']],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Daft Punk',
                'biography' => 'Французький електронний музичний дует.',
                'albums' => [
                    [
                        'title' => 'Random Access Memories',
                        'year' => 2013,
                        'tracks' => [
                            ['Get Lucky', 369, ['Disco', 'Funk']],
                            ['Instant Crush', 337, ['Electronic']],
                            ['Lose Yourself to Dance', 353, ['Funk']],
                        ],
                    ],
                    [
                        'title' => 'Discovery',
                        'year' => 2001,
                        'tracks' => [
                            ['One More Time', 320, ['House']],
                            ['Digital Love', 301, ['Electronic']],
                            ['Harder, Better, Faster, Stronger', 224, ['House']],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Arctic Monkeys',
                'biography' => 'Британський рок-гурт із Шеффілда.',
                'albums' => [
                    [
                        'title' => 'AM',
                        'year' => 2013,
                        'tracks' => [
                            ['Do I Wanna Know?', 272, ['Indie Rock']],
                            ['R U Mine?', 201, ['Alternative Rock']],
                            ['Why’d You Only Call Me When You’re High?', 161, ['Indie Rock']],
                        ],
                    ],
                    [
                        'title' => 'Favourite Worst Nightmare',
                        'year' => 2007,
                        'tracks' => [
                            ['505', 253, ['Indie Rock']],
                            ['Fluorescent Adolescent', 178, ['Alternative Rock']],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Linkin Park',
                'biography' => 'Американський рок-гурт, відомий поєднанням альтернативного року та ню-металу.',
                'albums' => [
                    [
                        'title' => 'Meteora',
                        'year' => 2003,
                        'tracks' => [
                            ['Numb', 187, ['Alternative Rock', 'Nu Metal']],
                            ['Faint', 162, ['Nu Metal']],
                            ['Breaking the Habit', 196, ['Alternative Rock']],
                        ],
                    ],
                    [
                        'title' => 'Hybrid Theory',
                        'year' => 2000,
                        'tracks' => [
                            ['In the End', 216, ['Nu Metal']],
                            ['Crawling', 209, ['Alternative Rock']],
                            ['One Step Closer', 157, ['Nu Metal']],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Imagine Dragons',
                'biography' => 'Американський попрок-гурт із Лас-Вегаса.',
                'albums' => [
                    [
                        'title' => 'Evolve',
                        'year' => 2017,
                        'tracks' => [
                            ['Believer', 204, ['Pop Rock']],
                            ['Thunder', 187, ['Pop']],
                            ['Whatever It Takes', 201, ['Pop Rock']],
                        ],
                    ],
                    [
                        'title' => 'Night Visions',
                        'year' => 2012,
                        'tracks' => [
                            ['Radioactive', 187, ['Alternative Rock']],
                            ['Demons', 177, ['Pop Rock']],
                        ],
                    ],
                ],
            ],
        ];

        foreach ($music as $artistData) {
            $artist = Artist::updateOrCreate(
                ['name' => $artistData['name']],
                ['biography' => $artistData['biography']]
            );

            foreach ($artistData['albums'] as $albumData) {
                $album = Album::updateOrCreate(
                    [
                        'artist_id' => $artist->id,
                        'title' => $albumData['title'],
                    ],
                    ['release_year' => $albumData['year']]
                );

                foreach ($albumData['tracks'] as $trackData) {
                    $track = Track::updateOrCreate(
                        [
                            'artist_id' => $artist->id,
                            'album_id' => $album->id,
                            'title' => $trackData[0],
                        ],
                        [
                            'duration' => $trackData[1],
                            'file_path' => null,
                        ]
                    );

                    foreach ($trackData[2] as $genreName) {
                        $genre = Genre::firstOrCreate([
                            'name' => $genreName,
                        ]);

                        $track->genres()->syncWithoutDetaching([
                            $genre->id,
                        ]);
                    }
                }
            }
        }

        $this->command->info('Музичну бібліотеку WAVE успішно заповнено!');
    }
}
