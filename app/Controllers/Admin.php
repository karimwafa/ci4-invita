<?php

namespace App\Controllers;

use App\Models\WeddingModel;
use App\Models\WeddingSettingModel;
use App\Models\GuestModel;
use App\Models\GalleryModel;
use App\Models\GiftModel;
use App\Models\LoveStoryModel;
use App\Models\WeddingEventModel;
use App\Models\RsvpModel;
use App\Models\WishModel;
use App\Libraries\TemplateService;

class Admin extends BaseController
{
    protected $weddingModel;

    public function __construct()
    {
        $this->weddingModel = new WeddingModel();
    }

    public function manager()
    {
        $userId = session()->get('user_id');
        $weddings = $this->weddingModel->where('user_id', $userId)->orderBy('created_at', 'DESC')->findAll();

        // Load settings for each wedding
        $settingModel = new WeddingSettingModel();
        foreach ($weddings as &$wedding) {
            $wedding['settings'] = $settingModel->where('wedding_id', $wedding['id'])->first();
        }

        $stats = [
            'total' => count($weddings),
            'finished' => count(array_filter($weddings, fn($w) => $w['status'] === 'completed')),
            'on_progress' => count(array_filter($weddings, fn($w) => $w['status'] === 'active')),
            'draft' => count(array_filter($weddings, fn($w) => $w['status'] === 'draft')),
        ];

        return view('admin/manager_dashboard', compact('weddings', 'stats'));
    }

    public function store()
    {
        $rules = [
            'title' => 'required|max_length[255]',
            'slug' => 'permit_empty|max_length[255]|is_unique[weddings.slug]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', validation_list_errors());
        }

        $title = $this->request->getPost('title');
        $slug = $this->request->getPost('slug');
        $deadline = $this->request->getPost('deadline');

        if (!$slug) {
            $cleanTitle = str_replace('&', 'dan', $title);
            $slug = url_title($cleanTitle, '-', true);

            if ($this->weddingModel->where('slug', $slug)->countAllResults() > 0) {
                $slug = $slug . '-' . rand(100, 999);
            }
        }

        $weddingId = $this->weddingModel->insert([
            'user_id' => session()->get('user_id'),
            'title' => $title,
            'slug' => $slug,
            'template' => 'theme_1',
            'status' => 'draft',
            'is_active' => 1,
            'deadline' => $deadline ?: null
        ]);

        // Create default settings
        $settingModel = new WeddingSettingModel();
        $settingModel->insert([
            'wedding_id' => $weddingId,
            'groom_name' => 'Groom',
            'bride_name' => 'Bride',
            'main_date' => 'Sabtu, 01 Januari 2026',
            'countdown_time' => date('Y-m-d H:i:s'),
            'groom_child_order' => 'Putra Pertama',
            'groom_father' => 'Nama Ayah Pria',
            'groom_mother' => 'Nama Ibu Pria',
            'bride_child_order' => 'Putri Pertama',
            'bride_father' => 'Nama Ayah Wanita',
            'bride_mother' => 'Nama Ibu Wanita',
            'quote' => 'Dan di antara tanda-tanda kebesaran-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri...',
            'quote_source' => 'QS Ar-Rum: 21'
        ]);

        return redirect()->to('/admin/manager')->with('success', 'Undangan baru berhasil dibuat!');
    }

    public function index()
    {
        $userId = session()->get('user_id');
        $weddings = $this->weddingModel->where('user_id', $userId)->findAll();

        if (empty($weddings)) {
            return redirect()->to('/admin/manager')->with('info', 'Silakan buat undangan pertama Anda.');
        }

        $weddingId = $this->request->getGet('wedding_id') ?? session()->get('active_wedding_id');

        if (!$weddingId) {
            return redirect()->to('/admin/manager');
        }

        $wedding = null;
        foreach ($weddings as $w) {
            if ($w['id'] == $weddingId) {
                $wedding = $w;
                break;
            }
        }

        if (!$wedding) {
            return redirect()->to('/admin/manager')->with('error', 'Undangan tidak ditemukan.');
        }

        session()->set('active_wedding_id', $wedding['id']);

        // Load all data
        $settings = $this->weddingModel->getSettings($wedding['id']);
        $stories = $this->weddingModel->getLoveStories($wedding['id']);
        $events = $this->weddingModel->getEvents($wedding['id']);
        $gifts = $this->weddingModel->getGifts($wedding['id']);
        $galleries = $this->weddingModel->getGalleries($wedding['id']);
        $rsvps = $this->weddingModel->getRsvps($wedding['id']);
        $wishes = $this->weddingModel->getWishes($wedding['id']);
        $guests = $this->weddingModel->getGuests($wedding['id']);

        $templates = TemplateService::getAll();

        // Stats
        $rsvpModel = new RsvpModel();
        $total_guests = count($guests);
        $attending = $rsvpModel->where('wedding_id', $wedding['id'])->where('status', 'attending')->countAllResults();
        $total_pax = $rsvpModel->selectSum('pax')->where('wedding_id', $wedding['id'])->where('status', 'attending')->first()['pax'] ?? 0;

        // Music
        $musicModel = new \App\Models\PresetSongModel();
        $presetSongs = $musicModel->orderBy('category', 'ASC')->orderBy('title', 'ASC')->findAll();

        return view('admin/dashboard', compact(
            'wedding', 'weddings', 'settings', 'stories', 'events', 'gifts', 
            'galleries', 'rsvps', 'wishes', 'templates', 'total_guests', 'attending', 'total_pax', 'guests', 'presetSongs'
        ));
    }

    public function updateSettings()
    {
        $weddingId = $this->request->getPost('wedding_id') ?? session()->get('active_wedding_id');
        $wedding = $this->weddingModel->where('id', $weddingId)
                                      ->where('user_id', session()->get('user_id'))
                                      ->first();

        if (!$wedding) {
            return redirect()->back()->with('error', 'Undangan tidak ditemukan.');
        }

        // Update wedding attributes
        $this->weddingModel->update($weddingId, [
            'slug' => $this->request->getPost('slug') ?? $wedding['slug'],
            'title' => $this->request->getPost('title') ?? $wedding['title'],
            'template' => $this->request->getPost('template') ?? $wedding['template']
        ]);

        $settingModel = new WeddingSettingModel();
        $settings = $settingModel->where('wedding_id', $weddingId)->first();

        $data = $this->request->getPost();
        unset($data['_token'], $data['groom_image'], $data['bride_image'], $data['cover_image'], $data['right_cover_image'], $data['slug'], $data['title'], $data['template'], $data['wedding_id']);
        // Note: theme_color is intentionally kept in $data to be saved to settings

        // Handle file uploads
        $fileFields = ['groom_image', 'bride_image', 'cover_image', 'right_cover_image'];
        foreach ($fileFields as $field) {
            $file = $this->request->getFile($field);
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $path = $this->resizeAndSave($file, str_replace('_image', '', $field));
                $data[$field] = '/secure-image/' . basename($path);
            }
        }

        if ($settings) {
            $settingModel->update($settings['id'], $data);
        } else {
            $data['wedding_id'] = $weddingId;
            $settingModel->insert($data);
        }

        // Set active session just in case
        session()->set('active_wedding_id', $weddingId);

        // Explicit redirect to admin dashboard to prevent referring to invitation page
        return redirect()->to('/admin')->with('success', 'Informasi Pengantin & Acara berhasil diperbarui!');
    }

    private function resizeAndSave($file, $prefix)
    {
        $uploadPath = WRITEPATH . 'uploads/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $filename = $prefix . '_' . time() . '_' . uniqid() . '.jpg';
        $destinationPath = $uploadPath . $filename;

        // Get original dimensions
        list($width, $height) = getimagesize($file->getTempName());
        $ratio = $width / $height;
        $maxWidth = 1920;

        if ($width > $maxWidth) {
            $newWidth = $maxWidth;
            $newHeight = $maxWidth / $ratio;
        } else {
            $newWidth = $width;
            $newHeight = $height;
        }

        // Create new image
        $src = imagecreatefromstring(file_get_contents($file->getTempName()));
        $dst = imagecreatetruecolor($newWidth, $newHeight);
        $white = imagecolorallocate($dst, 255, 255, 255);
        imagefill($dst, 0, 0, $white);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        imagejpeg($dst, $destinationPath, 90);
        imagedestroy($src);
        imagedestroy($dst);

        return $destinationPath;
    }

    public function secureImage($filename)
    {
        $path = WRITEPATH . 'uploads/' . $filename;

        if (!file_exists($path)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return $this->response
            ->setHeader('Content-Type', 'image/jpeg')
            ->setHeader('Cache-Control', 'public, max-age=86400')
            ->setBody(file_get_contents($path));
    }

    // Gallery Methods
    public function storeGallery()
    {
        $weddingId = session()->get('active_wedding_id');
        $wedding = $this->weddingModel->where('id', $weddingId)
                                      ->where('user_id', session()->get('user_id'))
                                      ->first();

        if (!$wedding) {
            return redirect()->back()->with('error', 'Undangan tidak ditemukan.');
        }

        $files = $this->request->getFiles();
        $galleryModel = new GalleryModel();
        $count = 0;

        if (isset($files['images'])) {
            foreach ($files['images'] as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $path = $this->resizeAndSave($file, 'gallery');
                    $galleryModel->insert([
                        'wedding_id' => $weddingId,
                        'image_path' => '/secure-image/' . basename($path)
                    ]);
                    $count++;
                }
            }
        }

        return redirect()->to('/admin?wedding_id=' . $weddingId . '&tab=tab-galeri')->with('success', $count . ' Foto berhasil diupload!');
    }

    public function deleteGallery($id)
    {
        $galleryModel = new GalleryModel();
        $gallery = $galleryModel->find($id);

        if ($gallery) {
            $filename = basename($gallery['image_path']);
            $path = WRITEPATH . 'uploads/' . $filename;
            if (file_exists($path)) {
                unlink($path);
            }
            $galleryModel->delete($id);
        }

        return redirect()->back()->with('success', 'Foto dihapus.');
    }

    // Story Methods
    public function storeStory()
    {
        $weddingId = session()->get('active_wedding_id');
        $storyModel = new LoveStoryModel();

        $data = $this->request->getPost();
        $data['wedding_id'] = $weddingId;

        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $path = $this->resizeAndSave($file, 'story');
            $data['image_path'] = '/secure-image/' . basename($path);
        }

        $storyModel->insert($data);
        return redirect()->back()->with('success', 'Cerita cinta berhasil ditambahkan!');
    }

    public function updateStory($id)
    {
        $storyModel = new LoveStoryModel();
        $story = $storyModel->find($id);

        if (!$story) {
            return redirect()->back()->with('error', 'Cerita tidak ditemukan.');
        }

        $data = $this->request->getPost();

        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Delete old image
            if ($story['image_path']) {
                $oldPath = WRITEPATH . 'uploads/' . basename($story['image_path']);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            $path = $this->resizeAndSave($file, 'story');
            $data['image_path'] = '/secure-image/' . basename($path);
        }

        $storyModel->update($id, $data);
        return redirect()->back()->with('success', 'Cerita cinta diperbarui!');
    }

    public function deleteStory($id)
    {
        $storyModel = new LoveStoryModel();
        $story = $storyModel->find($id);

        if ($story && $story['image_path']) {
            $path = WRITEPATH . 'uploads/' . basename($story['image_path']);
            if (file_exists($path)) {
                unlink($path);
            }
        }

        $storyModel->delete($id);
        return redirect()->back()->with('success', 'Cerita cinta dihapus.');
    }

    // Event Methods
    public function storeEvent()
    {
        $weddingId = session()->get('active_wedding_id');
        $eventModel = new WeddingEventModel();

        $data = $this->request->getPost();
        $data['wedding_id'] = $weddingId;

        $eventModel->insert($data);
        return redirect()->to('/admin?wedding_id=' . $weddingId . '&tab=tab-acara')->with('success', 'Acara berhasil ditambahkan!');
    }

    public function deleteEvent($id)
    {
        $eventModel = new WeddingEventModel();
        $eventModel->delete($id);
        return redirect()->back()->with('success', 'Acara dihapus.');
    }

    // Gift Methods
    public function storeGift()
    {
        $weddingId = session()->get('active_wedding_id');
        $giftModel = new GiftModel();

        $data = $this->request->getPost();
        $data['wedding_id'] = $weddingId;

        $giftModel->insert($data);
        return redirect()->to('/admin?wedding_id=' . $weddingId . '&tab=tab-galeri')->with('success', 'Data Bank berhasil ditambahkan!');
    }

    public function deleteGift($id)
    {
        $giftModel = new GiftModel();
        $giftModel->delete($id);
        return redirect()->back()->with('success', 'Data Bank dihapus.');
    }

    // Guest Methods
    public function storeGuest()
    {
        $weddingId = session()->get('active_wedding_id');
        $guestModel = new GuestModel();

        $name = $this->request->getPost('name');
        $slug = url_title($name, '-', true);

        if ($guestModel->where('wedding_id', $weddingId)->where('slug', $slug)->first()) {
            $slug = $slug . '-' . rand(100, 999);
        }

        $guestModel->insert([
            'wedding_id' => $weddingId,
            'name' => $name,
            'slug' => $slug,
            'phone_number' => $this->request->getPost('phone_number')
        ]);

        return redirect()->to('/admin?wedding_id=' . $weddingId . '&tab=tab-tamu')->with('success', 'Tamu berhasil ditambahkan!');
    }

    public function deleteGuest($id)
    {
        $guestModel = new GuestModel();
        $guestModel->delete($id);
        return redirect()->back()->with('success', 'Tamu dihapus.');
    }

    // Wedding Management Methods
    public function toggleStatus($id)
    {
        $wedding = $this->weddingModel->where('id', $id)
                                      ->where('user_id', session()->get('user_id'))
                                      ->first();

        if ($wedding) {
            $this->weddingModel->update($id, ['is_active' => !$wedding['is_active']]);
        }

        return redirect()->back()->with('success', 'Status undangan berhasil diperbarui.');
    }

    public function updateDuration($id)
    {
        $activeUntilDate = $this->request->getPost('active_until_date');
        $activeUntil = $activeUntilDate ? date('Y-m-d 23:59:59', strtotime($activeUntilDate)) : null;

        $this->weddingModel->update($id, ['active_until' => $activeUntil]);
        return redirect()->back()->with('success', 'Masa aktif undangan berhasil diperbarui.');
    }

    public function updateStatus($id)
    {
        $status = $this->request->getPost('status');
        if (in_array($status, ['draft', 'active', 'completed'])) {
            $this->weddingModel->update($id, ['status' => $status]);
        }
        return redirect()->back()->with('success', 'Progress pengerjaan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $this->weddingModel->delete($id);
        return redirect()->back()->with('success', 'Undangan berhasil dihapus.');
    }
}
