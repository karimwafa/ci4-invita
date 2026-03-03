<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DummySeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();
        
        // 1. Create Dummy User
        $userModel = model('UserModel');
        $userData = [
            'name'     => 'Demo User',
            'email'    => 'demo@example.com',
            'username' => 'demo',
            'password' => 'password123',
        ];
        
        $user = $userModel->where('username', 'demo')->first();
        if (!$user) {
            $userId = $userModel->insert($userData);
            echo "User created with ID: $userId\n";
        } else {
            $userId = $user['id'];
            echo "User exists ID: $userId\n";
        }

        // 2. Create/Reset Dummy Wedding
        $weddingModel = model('WeddingModel');
        $weddingSlug = 'romeo-juliet';
        
        $wedding = $weddingModel->where('slug', $weddingSlug)->first();
        if ($wedding) {
            $weddingId = $wedding['id'];
            echo "Resetting data for wedding ID: $weddingId...\n";
            // Clear related data
            $db->table('wedding_events')->where('wedding_id', $weddingId)->delete();
            $db->table('galleries')->where('wedding_id', $weddingId)->delete();
            $db->table('love_stories')->where('wedding_id', $weddingId)->delete();
            $db->table('gifts')->where('wedding_id', $weddingId)->delete();
            $db->table('wishes')->where('wedding_id', $weddingId)->delete();
            $db->table('guests')->where('wedding_id', $weddingId)->delete();
        } else {
            $weddingId = $weddingModel->insert([
                'user_id'      => $userId,
                'slug'         => $weddingSlug,
                'title'        => 'The Wedding of Romeo & Juliet',
                'template'     => 'clean_simple',
                'active_until' => date('Y-m-d H:i:s', strtotime('+1 year')),
                'is_active'    => 1,
                'status'       => 'published',
            ]);
            echo "Wedding created with ID: $weddingId\n";
        }

        // 3. Create/Update Settings
        $settingModel = model('WeddingSettingModel');
        $settingData = [
            'wedding_id'        => $weddingId,
            'groom_name'        => 'Romeo Montague',
            'groom_nickname'    => 'Romeo',
            'groom_father'      => 'Lord Montague',
            'groom_mother'      => 'Lady Montague',
            'groom_image'       => base_url('assets/images/defaults/groom_placeholder.png'),
            'bride_name'        => 'Juliet Capulet',
            'bride_nickname'    => 'Juliet',
            'bride_father'      => 'Lord Capulet',
            'bride_mother'      => 'Lady Capulet',
            'bride_image'       => base_url('assets/images/defaults/bride_placeholder.png'),
            'main_date'         => date('Y-m-d H:i:s', strtotime('+1 month')),
            'countdown_time'    => date('Y-m-d H:i:s', strtotime('+1 month')),
            'quote'             => 'Parting is such sweet sorrow.',
            'quote_source'      => 'William Shakespeare',
            'theme_color'       => 'emerald',
            'cover_image'       => base_url('assets/images/defaults/cover_default_v4.jpg'),
            'right_cover_image' => base_url('assets/images/defaults/cover_right_default_v4.jpg'),
            'music_url'         => 'https://www.bensound.com/bensound-music/bensound-love.mp3',
        ];
        
        $existingSettings = $settingModel->where('wedding_id', $weddingId)->first();
        if (!$existingSettings) {
            $settingModel->insert($settingData);
        } else {
            $settingModel->update($existingSettings['id'], $settingData);
        }
        echo "Settings updated.\n";

        // 4. Create Rich Events (Just 2 essential ones)
        $eventModel = model('WeddingEventModel');
        $events = [
            [
                'wedding_id' => $weddingId,
                'title'      => 'Akad Nikah',
                'start_time' => date('Y-m-d 08:00:00', strtotime('+1 month')),
                'end_time'   => date('Y-m-d 10:00:00', strtotime('+1 month')),
                'place_name' => 'Masjid Besar Verona',
                'address'    => 'Jl. Raya Verona No. 1, Italy',
                'map_link'   => 'https://maps.google.com',
                'order'      => 1
            ],
            [
                'wedding_id' => $weddingId,
                'title'      => 'Resepsi Pernikahan',
                'start_time' => date('Y-m-d 11:00:00', strtotime('+1 month')),
                'end_time'   => date('Y-m-d 14:00:00', strtotime('+1 month')),
                'place_name' => 'Capulet Grand Ballroom',
                'address'    => 'Jl. Raya Verona No. 1, Italy',
                'map_link'   => 'https://maps.google.com',
                'order'      => 2
            ]
        ];
        $eventModel->insertBatch($events);
        echo "Events created (Cleaned previous data).\n";

        // 5. Create Gallery (6 Images)
        $galleryModel = model('GalleryModel');
        // 5. Create Gallery (6 Images)
        $galleryModel = model('GalleryModel');
        $galleries = [
            ['wedding_id' => $weddingId, 'image_path' => base_url('assets/images/defaults/gallery_1_v4.jpg')],
            ['wedding_id' => $weddingId, 'image_path' => base_url('assets/images/defaults/gallery_2_v4.jpg')],
            ['wedding_id' => $weddingId, 'image_path' => base_url('assets/images/defaults/gallery_3_v4.jpg')],
            ['wedding_id' => $weddingId, 'image_path' => base_url('assets/images/defaults/gallery_4_v4.jpg')],
            ['wedding_id' => $weddingId, 'image_path' => base_url('assets/images/defaults/gallery_5_v4.jpg')],
            ['wedding_id' => $weddingId, 'image_path' => base_url('assets/images/defaults/gallery_6_v4.jpg')],
        ];
        $galleryModel->insertBatch($galleries);
        echo "Gallery populated with 6 images.\n";

        // 6. Create Love Story
        $storyModel = model('LoveStoryModel');
        $stories = [
            ['wedding_id' => $weddingId, 'year' => '2023', 'title' => 'Pertemuan Pertama', 'content' => 'Kita bertemu di pesta topeng Capulet. Pandangan pertama yang mengubah segalanya scara magis.', 'order' => 1],
            ['wedding_id' => $weddingId, 'year' => '2024', 'title' => 'Lamaran', 'content' => 'Di balkon yang indah di bawah sinar rembulan, janji setia terucap untuk selamanya.', 'order' => 2],
            ['wedding_id' => $weddingId, 'year' => '2025', 'title' => 'Menuju Pelaminan', 'content' => 'Persiapan menuju hari bahagia kita bersama restu (semoga) kedua orang tua.', 'order' => 3],
        ];
        $storyModel->insertBatch($stories);
        echo "Love Story populated.\n";

        // 7. Create Gifts
        $giftModel = model('GiftModel');
        $gifts = [
            ['wedding_id' => $weddingId, 'bank_name' => 'BCA', 'account_number' => '1234567890', 'account_holder' => 'Romeo Montague'],
            ['wedding_id' => $weddingId, 'bank_name' => 'Mandiri', 'account_number' => '0987654321', 'account_holder' => 'Juliet Capulet'],
        ];
        $giftModel->insertBatch($gifts);
        echo "Gift data populated.\n";

        // 8. Create Guests
        $guestModel = model('GuestModel');
        $guests = [
            ['wedding_id' => $weddingId, 'name' => 'Mercutio', 'slug' => 'mercutio', 'type' => 'VIP'],
            ['wedding_id' => $weddingId, 'name' => 'Benvolio', 'slug' => 'benvolio', 'type' => 'Regular'],
        ];
        $guestModel->insertBatch($guests);
        
        // 9. Wishes
        $wishModel = model('WishModel');
        $guest = $guestModel->where('slug', 'mercutio')->first();
        if ($guest) {
             $wishModel->insert([
                'wedding_id' => $weddingId,
                'guest_id'   => $guest['id'],
                'name'       => 'Mercutio',
                'message'    => 'Selamat menempuh hidup baru kawan! Semoga bahagia selalu.'
            ]);
        }
    }
}
