<?php

return [

    'artists' => [
        ['id' => 1, 'name' => 'The Weeknd', 'genre' => 'Pop', 'image' => 'https://images.unsplash.com/photo-1508700115892-45ecd05ae2ad?w=500'],
        ['id' => 2, 'name' => 'Arctic Monkeys', 'genre' => 'Rock', 'image' => 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=500'],
        ['id' => 3, 'name' => 'Billie Eilish', 'genre' => 'Pop', 'image' => 'https://images.unsplash.com/photo-1516280440614-37939bbacd81?w=500'],
        ['id' => 4, 'name' => 'Post Malone', 'genre' => 'Hip-Hop', 'image' => 'https://images.unsplash.com/photo-1516280440614-37939bbacd81?w=500'],
        ['id' => 5, 'name' => 'Dua Lipa', 'genre' => 'Pop', 'image' => 'https://images.unsplash.com/photo-1516575150278-77136aed6920?w=500'],
        ['id' => 6, 'name' => 'Imagine Dragons', 'genre' => 'Rock', 'image' => 'https://images.unsplash.com/photo-1501386761578-eac5c94b800a?w=500'],
        ['id' => 7, 'name' => 'Tame Impala', 'genre' => 'Indie', 'image' => 'https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?w=500'],
        ['id' => 8, 'name' => 'Joji', 'genre' => 'Indie', 'image' => 'https://images.unsplash.com/photo-1516280440614-37939bbacd81?w=500'],
    ],

    'albums' => [
        ['id' => 1, 'title' => 'After Hours', 'artist' => 'The Weeknd', 'year' => 2020, 'cover' => 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?w=500'],
        ['id' => 2, 'title' => 'AM', 'artist' => 'Arctic Monkeys', 'year' => 2013, 'cover' => 'https://images.unsplash.com/photo-1459749411175-04bf5292ceea?w=500'],
        ['id' => 3, 'title' => 'Happier Than Ever', 'artist' => 'Billie Eilish', 'year' => 2021, 'cover' => 'https://images.unsplash.com/photo-1483412033650-1015ddeb83d1?w=500'],
        ['id' => 4, 'title' => 'Hollywood’s Bleeding', 'artist' => 'Post Malone', 'year' => 2019, 'cover' => 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=500'],
        ['id' => 5, 'title' => 'Future Nostalgia', 'artist' => 'Dua Lipa', 'year' => 2020, 'cover' => 'https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?w=500'],
        ['id' => 6, 'title' => 'Evolve', 'artist' => 'Imagine Dragons', 'year' => 2017, 'cover' => 'https://images.unsplash.com/photo-1501386761578-eac5c94b800a?w=500'],
        ['id' => 7, 'title' => 'The Slow Rush', 'artist' => 'Tame Impala', 'year' => 2020, 'cover' => 'https://images.unsplash.com/photo-1459749411175-04bf5292ceea?w=500'],
        ['id' => 8, 'title' => 'Nectar', 'artist' => 'Joji', 'year' => 2020, 'cover' => 'https://images.unsplash.com/photo-1483412033650-1015ddeb83d1?w=500'],
    ],

    'tracks' => [
        ['id' => 1, 'title' => 'Blinding Lights', 'artist' => 'The Weeknd', 'album' => 'After Hours', 'genre' => 'Pop', 'duration' => '3:20'],
        ['id' => 2, 'title' => 'Save Your Tears', 'artist' => 'The Weeknd', 'album' => 'After Hours', 'genre' => 'Pop', 'duration' => '3:35'],
        ['id' => 3, 'title' => 'Starboy', 'artist' => 'The Weeknd', 'album' => 'Starboy', 'genre' => 'Pop', 'duration' => '3:50'],
        ['id' => 4, 'title' => 'Do I Wanna Know?', 'artist' => 'Arctic Monkeys', 'album' => 'AM', 'genre' => 'Rock', 'duration' => '4:32'],
        ['id' => 5, 'title' => 'R U Mine?', 'artist' => 'Arctic Monkeys', 'album' => 'AM', 'genre' => 'Rock', 'duration' => '3:21'],
        ['id' => 6, 'title' => '505', 'artist' => 'Arctic Monkeys', 'album' => 'Favourite Worst Nightmare', 'genre' => 'Indie', 'duration' => '4:13'],
        ['id' => 7, 'title' => 'Lovely', 'artist' => 'Billie Eilish', 'album' => 'Single', 'genre' => 'Pop', 'duration' => '3:20'],
        ['id' => 8, 'title' => 'Bad Guy', 'artist' => 'Billie Eilish', 'album' => 'When We All Fall Asleep', 'genre' => 'Pop', 'duration' => '3:14'],
        ['id' => 9, 'title' => 'Circles', 'artist' => 'Post Malone', 'album' => 'Hollywood’s Bleeding', 'genre' => 'Hip-Hop', 'duration' => '3:35'],
        ['id' => 10, 'title' => 'Sunflower', 'artist' => 'Post Malone', 'album' => 'Spider-Man: Into the Spider-Verse', 'genre' => 'Hip-Hop', 'duration' => '2:38'],
        ['id' => 11, 'title' => 'Levitating', 'artist' => 'Dua Lipa', 'album' => 'Future Nostalgia', 'genre' => 'Pop', 'duration' => '3:23'],
        ['id' => 12, 'title' => 'Don’t Start Now', 'artist' => 'Dua Lipa', 'album' => 'Future Nostalgia', 'genre' => 'Pop', 'duration' => '3:03'],
        ['id' => 13, 'title' => 'Believer', 'artist' => 'Imagine Dragons', 'album' => 'Evolve', 'genre' => 'Rock', 'duration' => '3:24'],
        ['id' => 14, 'title' => 'Thunder', 'artist' => 'Imagine Dragons', 'album' => 'Evolve', 'genre' => 'Rock', 'duration' => '3:07'],
        ['id' => 15, 'title' => 'The Less I Know The Better', 'artist' => 'Tame Impala', 'album' => 'Currents', 'genre' => 'Indie', 'duration' => '3:36'],
        ['id' => 16, 'title' => 'Borderline', 'artist' => 'Tame Impala', 'album' => 'The Slow Rush', 'genre' => 'Indie', 'duration' => '3:57'],
        ['id' => 17, 'title' => 'Slow Dancing in the Dark', 'artist' => 'Joji', 'album' => 'Ballads 1', 'genre' => 'Indie', 'duration' => '3:29'],
        ['id' => 18, 'title' => 'Glimpse of Us', 'artist' => 'Joji', 'album' => 'Smithereens', 'genre' => 'Indie', 'duration' => '3:53'],
        ['id' => 19, 'title' => 'Another Love', 'artist' => 'Tom Odell', 'album' => 'Long Way Down', 'genre' => 'Indie', 'duration' => '4:04'],
        ['id' => 20, 'title' => 'Somebody Else', 'artist' => 'The 1975', 'album' => 'I Like It When You Sleep', 'genre' => 'Indie', 'duration' => '5:47'],
    ],

    'genres' => [
        'Pop',
        'Rock',
        'Hip-Hop',
        'Indie',
        'Electronic',
        'Jazz',
    ],

    'playlists' => [
        ['id' => 1, 'name' => 'Night Drive', 'description' => 'Музика для нічних поїздок', 'tracks' => [1, 4, 15]],
        ['id' => 2, 'name' => 'Energy', 'description' => 'Треки для гарного настрою', 'tracks' => [3, 5, 13]],
        ['id' => 3, 'name' => 'Chill Mood', 'description' => 'Спокійна музика для відпочинку', 'tracks' => [7, 17, 18]],
        ['id' => 4, 'name' => 'Favorites', 'description' => 'Мої улюблені композиції', 'tracks' => [1, 6, 9, 11]],
    ],

    'favorites' => [1, 4, 6, 9, 15, 17],

    'recommendations' => [2, 5, 8, 11, 13, 15, 18, 20],

];
