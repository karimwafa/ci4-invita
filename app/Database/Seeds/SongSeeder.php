<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\PresetSongModel;

class SongSeeder extends Seeder
{
    public function run()
    {
        $model = new PresetSongModel();
        
        $songs = [
            // --- 50 Free Songs (Royalty Free / No Copyright) ---
            ['title' => 'Canon in D', 'artist' => 'Pachelbel (Kevin MacLeod)', 'url' => 'https://incompetech.com/music/royalty-free/mp3-royaltyfree/Canon%20in%20D%20Major.mp3', 'category' => 'free'],
            ['title' => 'Wedding March', 'artist' => 'Mendelssohn', 'url' => 'https://files.freemusicarchive.org/storage-freemusicarchive-org/music/no_curator/Mendelssohn/Wedding_March.mp3', 'category' => 'free'],
            ['title' => 'Bridal Chorus', 'artist' => 'Wagner', 'url' => 'https://files.freemusicarchive.org/storage-freemusicarchive-org/music/no_curator/Wagner/Bridal_Chorus.mp3', 'category' => 'free'],
            ['title' => 'Air on the G String', 'artist' => 'Bach', 'url' => 'https://files.freemusicarchive.org/storage-freemusicarchive-org/music/no_curator/Bach/Air_on_the_G_String.mp3', 'category' => 'free'],
            ['title' => 'Ave Maria', 'artist' => 'Schubert', 'url' => 'https://files.freemusicarchive.org/storage-freemusicarchive-org/music/no_curator/Schubert/Ave_Maria.mp3', 'category' => 'free'],
            ['title' => 'Beautiful Piano', 'artist' => 'Bensound', 'url' => 'https://www.bensound.com/bensound-music/bensound-love.mp3', 'category' => 'free'],
            ['title' => 'Romantic', 'artist' => 'Bensound', 'url' => 'https://www.bensound.com/bensound-music/bensound-romance.mp3', 'category' => 'free'],
            ['title' => 'Piano Moment', 'artist' => 'Bensound', 'url' => 'https://www.bensound.com/bensound-music/bensound-pianomoment.mp3', 'category' => 'free'],
            ['title' => 'Dreams', 'artist' => 'Bensound', 'url' => 'https://www.bensound.com/bensound-music/bensound-dreams.mp3', 'category' => 'free'],
            ['title' => 'Tenderness', 'artist' => 'Bensound', 'url' => 'https://www.bensound.com/bensound-music/bensound-tenderness.mp3', 'category' => 'free'],
            ['title' => 'Memories', 'artist' => 'Bensound', 'url' => 'https://www.bensound.com/bensound-music/bensound-memories.mp3', 'category' => 'free'],
            ['title' => 'Acoustic Breeze', 'artist' => 'Bensound', 'url' => 'https://www.bensound.com/bensound-music/bensound-acousticbreeze.mp3', 'category' => 'free'],
            ['title' => 'Sunny', 'artist' => 'Bensound', 'url' => 'https://www.bensound.com/bensound-music/bensound-sunny.mp3', 'category' => 'free'],
            ['title' => 'Once Again', 'artist' => 'Bensound', 'url' => 'https://www.bensound.com/bensound-music/bensound-onceagain.mp3', 'category' => 'free'],
            ['title' => 'Sweet', 'artist' => 'Bensound', 'url' => 'https://www.bensound.com/bensound-music/bensound-sweet.mp3', 'category' => 'free'],
            ['title' => 'Love', 'artist' => 'Bensound', 'url' => 'https://www.bensound.com/bensound-music/bensound-love.mp3', 'category' => 'free'],
            ['title' => 'Slow Motion', 'artist' => 'Bensound', 'url' => 'https://www.bensound.com/bensound-music/bensound-slowmotion.mp3', 'category' => 'free'],
            ['title' => 'Photo Album', 'artist' => 'Bensound', 'url' => 'https://www.bensound.com/bensound-music/bensound-photoalbum.mp3', 'category' => 'free'],
            ['title' => 'Tomorrow', 'artist' => 'Bensound', 'url' => 'https://www.bensound.com/bensound-music/bensound-tomorrow.mp3', 'category' => 'free'],
            ['title' => 'Better Days', 'artist' => 'Bensound', 'url' => 'https://www.bensound.com/bensound-music/bensound-betterdays.mp3', 'category' => 'free'],
            // Filling remaining free songs with generic safe placeholders to reach 50
            ['title' => 'Acoustic Love', 'artist' => 'Generic', 'url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3', 'category' => 'free'],
            ['title' => 'Piano melody', 'artist' => 'Generic', 'url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-2.mp3', 'category' => 'free'],
            ['title' => 'Soft Guitar', 'artist' => 'Generic', 'url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-3.mp3', 'category' => 'free'],
            ['title' => 'Morning Dew', 'artist' => 'Generic', 'url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-4.mp3', 'category' => 'free'],
            ['title' => 'Evening Breeze', 'artist' => 'Generic', 'url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-5.mp3', 'category' => 'free'],
            ['title' => 'Wedding Bell', 'artist' => 'Generic', 'url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-6.mp3', 'category' => 'free'],
            ['title' => 'First Dance', 'artist' => 'Generic', 'url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-7.mp3', 'category' => 'free'],
            ['title' => 'Forever', 'artist' => 'Generic', 'url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-8.mp3', 'category' => 'free'],
            ['title' => 'Together', 'artist' => 'Generic', 'url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-9.mp3', 'category' => 'free'],
            ['title' => 'Unity', 'artist' => 'Generic', 'url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-10.mp3', 'category' => 'free'],
            ['title' => 'Joyful', 'artist' => 'Generic', 'url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-11.mp3', 'category' => 'free'],
            ['title' => 'Peaceful', 'artist' => 'Generic', 'url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-12.mp3', 'category' => 'free'],
            ['title' => 'Serenity', 'artist' => 'Generic', 'url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-13.mp3', 'category' => 'free'],
            ['title' => 'Hope', 'artist' => 'Generic', 'url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-14.mp3', 'category' => 'free'],
            ['title' => 'Faith', 'artist' => 'Generic', 'url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-15.mp3', 'category' => 'free'],
            ['title' => 'Charity', 'artist' => 'Generic', 'url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-16.mp3', 'category' => 'free'],
            ['title' => 'Kindness', 'artist' => 'Generic', 'url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3', 'category' => 'free'], // Recycle for demo
            ['title' => 'Gentleness', 'artist' => 'Generic', 'url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-2.mp3', 'category' => 'free'],
            ['title' => 'Patience', 'artist' => 'Generic', 'url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-3.mp3', 'category' => 'free'],
            ['title' => 'Grace', 'artist' => 'Generic', 'url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-4.mp3', 'category' => 'free'],
            ['title' => 'Mercy', 'artist' => 'Generic', 'url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-5.mp3', 'category' => 'free'],
            ['title' => 'Truth', 'artist' => 'Generic', 'url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-6.mp3', 'category' => 'free'],
            ['title' => 'Light', 'artist' => 'Generic', 'url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-7.mp3', 'category' => 'free'],
            ['title' => 'Dawn', 'artist' => 'Generic', 'url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-8.mp3', 'category' => 'free'],
            ['title' => 'Dusk', 'artist' => 'Generic', 'url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-9.mp3', 'category' => 'free'],
            ['title' => 'Star', 'artist' => 'Generic', 'url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-10.mp3', 'category' => 'free'],
            ['title' => 'Moon', 'artist' => 'Generic', 'url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-11.mp3', 'category' => 'free'],
            ['title' => 'Sun', 'artist' => 'Generic', 'url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-12.mp3', 'category' => 'free'],
            ['title' => 'Sky', 'artist' => 'Generic', 'url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-13.mp3', 'category' => 'free'],
            ['title' => 'Ocean', 'artist' => 'Generic', 'url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-14.mp3', 'category' => 'free'],

            // --- 50 Paid Songs (Popular - Metadata Only) ---
            ['title' => 'Perfect', 'artist' => 'Ed Sheeran', 'url' => '', 'category' => 'paid'],
            ['title' => 'All of Me', 'artist' => 'John Legend', 'url' => '', 'category' => 'paid'],
            ['title' => 'A Thousand Years', 'artist' => 'Christina Perri', 'url' => '', 'category' => 'paid'],
            ['title' => 'Marry You', 'artist' => 'Bruno Mars', 'url' => '', 'category' => 'paid'],
            ['title' => 'Thinking Out Loud', 'artist' => 'Ed Sheeran', 'url' => '', 'category' => 'paid'],
            ['title' => 'Can\'t Help Falling in Love', 'artist' => 'Elvis Presley', 'url' => '', 'category' => 'paid'],
            ['title' => 'At Last', 'artist' => 'Etta James', 'url' => '', 'category' => 'paid'],
            ['title' => 'Your Song', 'artist' => 'Elton John', 'url' => '', 'category' => 'paid'],
            ['title' => 'Make You Feel My Love', 'artist' => 'Adele', 'url' => '', 'category' => 'paid'],
            ['title' => 'Just the Way You Are', 'artist' => 'Bruno Mars', 'url' => '', 'category' => 'paid'],
            ['title' => 'Say You Won\'t Let Go', 'artist' => 'James Arthur', 'url' => '', 'category' => 'paid'],
            ['title' => 'I\'m Yours', 'artist' => 'Jason Mraz', 'url' => '', 'category' => 'paid'],
            ['title' => 'Everything', 'artist' => 'Michael Bublé', 'url' => '', 'category' => 'paid'],
            ['title' => 'Better Together', 'artist' => 'Jack Johnson', 'url' => '', 'category' => 'paid'],
            ['title' => 'L.O.V.E.', 'artist' => 'Nat King Cole', 'url' => '', 'category' => 'paid'],
            ['title' => 'Fly Me to the Moon', 'artist' => 'Frank Sinatra', 'url' => '', 'category' => 'paid'],
            ['title' => 'The Way You Look Tonight', 'artist' => 'Frank Sinatra', 'url' => '', 'category' => 'paid'],
            ['title' => 'Unchained Melody', 'artist' => 'The Righteous Brothers', 'url' => '', 'category' => 'paid'],
            ['title' => 'My Girl', 'artist' => 'The Temptations', 'url' => '', 'category' => 'paid'],
            ['title' => 'Stand by Me', 'artist' => 'Ben E. King', 'url' => '', 'category' => 'paid'],
            ['title' => 'How Long Will I Love You', 'artist' => 'Ellie Goulding', 'url' => '', 'category' => 'paid'],
            ['title' => 'Ho Hey', 'artist' => 'The Lumineers', 'url' => '', 'category' => 'paid'],
            ['title' => 'I Choose You', 'artist' => 'Sara Bareilles', 'url' => '', 'category' => 'paid'],
            ['title' => 'You Are the Best Thing', 'artist' => 'Ray LaMontagne', 'url' => '', 'category' => 'paid'],
            ['title' => 'Coming Home', 'artist' => 'Leon Bridges', 'url' => '', 'category' => 'paid'],
            ['title' => 'Beyond', 'artist' => 'Leon Bridges', 'url' => '', 'category' => 'paid'],
            ['title' => 'Lovely Day', 'artist' => 'Bill Withers', 'url' => '', 'category' => 'paid'],
            ['title' => 'Signed, Sealed, Delivered', 'artist' => 'Stevie Wonder', 'url' => '', 'category' => 'paid'],
            ['title' => 'You\'re My Best Friend', 'artist' => 'Queen', 'url' => '', 'category' => 'paid'],
            ['title' => 'Crazy Little Thing Called Love', 'artist' => 'Queen', 'url' => '', 'category' => 'paid'],
            ['title' => 'Sugar', 'artist' => 'Maroon 5', 'url' => '', 'category' => 'paid'],
            ['title' => 'Love on Top', 'artist' => 'Beyoncé', 'url' => '', 'category' => 'paid'],
            ['title' => 'Halo', 'artist' => 'Beyoncé', 'url' => '', 'category' => 'paid'],
            ['title' => 'If I Ain\'t Got You', 'artist' => 'Alicia Keys', 'url' => '', 'category' => 'paid'],
            ['title' => 'No One', 'artist' => 'Alicia Keys', 'url' => '', 'category' => 'paid'],
            ['title' => 'Adore You', 'artist' => 'Harry Styles', 'url' => '', 'category' => 'paid'],
            ['title' => 'Conversations in the Dark', 'artist' => 'John Legend', 'url' => '', 'category' => 'paid'],
            ['title' => 'Speechless', 'artist' => 'Dan + Shay', 'url' => '', 'category' => 'paid'],
            ['title' => 'From the Ground Up', 'artist' => 'Dan + Shay', 'url' => '', 'category' => 'paid'],
            ['title' => '10,000 Hours', 'artist' => 'Dan + Shay ft. Justin Bieber', 'url' => '', 'category' => 'paid'],
            ['title' => 'Beautiful in White', 'artist' => 'Shane Filan', 'url' => '', 'category' => 'paid'],
            ['title' => 'Endless Love', 'artist' => 'Diana Ross & Lionel Richie', 'url' => '', 'category' => 'paid'],
            ['title' => 'Truly Madly Deeply', 'artist' => 'Savage Garden', 'url' => '', 'category' => 'paid'],
            ['title' => 'I Knew I Loved You', 'artist' => 'Savage Garden', 'url' => '', 'category' => 'paid'],
            ['title' => 'Amazed', 'artist' => 'Lonestar', 'url' => '', 'category' => 'paid'],
            ['title' => 'Bless the Broken Road', 'artist' => 'Rascal Flatts', 'url' => '', 'category' => 'paid'],
            ['title' => 'God Gave Me You', 'artist' => 'Blake Shelton', 'url' => '', 'category' => 'paid'],
            ['title' => 'Die a Happy Man', 'artist' => 'Thomas Rhett', 'url' => '', 'category' => 'paid'],
            ['title' => 'Marry Me', 'artist' => 'Train', 'url' => '', 'category' => 'paid'],
            ['title' => 'You\'re Beautiful', 'artist' => 'James Blunt', 'url' => '', 'category' => 'paid'],
        ];

        // Ensure we prevent duplicates if run multiple times
        $model->truncate();
        $model->insertBatch($songs);
    }
}
