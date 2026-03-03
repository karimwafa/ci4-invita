<?php

namespace App\Controllers;

use App\Models\WeddingModel;
use App\Models\GuestModel;
use App\Models\WishModel;
use App\Models\RsvpModel;
use App\Libraries\TemplateService;
use App\Libraries\TemplateConceptService;
use App\Libraries\ThemeColorService;

class Invitation extends BaseController
{
    public function index($slug, $guest_slug = null)
    {
        $weddingModel = new WeddingModel();
        $wedding = $weddingModel->where('slug', $slug)->first();

        if (!$wedding) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Undangan tidak ditemukan.');
        }

        // CHECK 1: Status & Expiration
        if (!$wedding['is_active']) {
            return view('errors/inactive', ['message' => 'Status undangan ini sedang dinonaktifkan.']);
        }

        if ($weddingModel->isExpired($wedding)) {
            return view('errors/inactive', ['message' => 'Masa aktif undangan ini telah berakhir.']);
        }

        // CHECK 2: Guest Logic
        $guest = null;
        $guestModel = new GuestModel();
        
        if ($this->request->getGet('to')) {
            $guestName = $this->request->getGet('to');
            $guest = $guestModel->where('wedding_id', $wedding['id'])
                                ->groupStart()
                                    ->where('slug', url_title($guestName, '-', true))
                                    ->orWhere('name', $guestName)
                                ->groupEnd()
                                ->first();
            if (!$guest) {
                $guest = ['name' => $guestName, 'id' => null];
            }
        }

        if ($guest_slug) {
            $guest = $guestModel->where('wedding_id', $wedding['id'])
                                ->where('slug', $guest_slug)
                                ->first();
        }

        // Load all related data
        $settings = $weddingModel->getSettings($wedding['id']);
        $stories = $weddingModel->getLoveStories($wedding['id']);
        $events = $weddingModel->getEvents($wedding['id']);
        $gifts = $weddingModel->getGifts($wedding['id']);
        $galleries = $weddingModel->getGalleries($wedding['id']);
        
        // Get wishes with guest names
        $wishModel = new WishModel();
        $wishes = $wishModel->select('wishes.*, guests.name as guest_name')
                            ->join('guests', 'guests.id = wishes.guest_id', 'left')
                            ->where('wishes.wedding_id', $wedding['id'])
                            ->orderBy('wishes.created_at', 'DESC')
                            ->findAll();

        // NEW Template Concept System
        // Allow template override via GET parameter for preview purposes
        $templateKey = $this->request->getGet('template') ?? ($wedding['template'] ?? 'clean_simple');
        $conceptData = TemplateConceptService::get($templateKey);
        
        // Fallback to clean_simple if concept not found
        if (!$conceptData) {
            $conceptData = TemplateConceptService::get('clean_simple');
            $templateKey = 'clean_simple';
        }
        
        $view = $conceptData['view'] ?? 'concepts/modern/clean_simple';
        
        // Verify view file exists
        if (!is_file(APPPATH . 'Views/' . $view . '.php')) {
            $view = 'concepts/modern/clean_simple';
        }
        
        // LOGIC WARNA TEMA (Updated for Original Option)
        $themeKey = $settings['theme_color'] ?? 'stone';
        
        // Mapping warna original untuk setiap template
        $originalColors = [
            'islamic' => '#0d6e6e', 'royal' => '#b8860b', 'art_deco' => '#d4af37',
            'cherry_blossom' => '#ffb7c5', 'medieval' => '#c9a227', 'vintage' => '#8b7355',
            'letterpress' => '#b8860b', 'victorian' => '#722f37', 'sunflower' => '#d4a935',
            'botanical_wreath' => '#4a5d23', 'eucalyptus' => '#5d7c4d', 'lavender_fields' => '#9b8bb8',
            'summer_sunset' => '#c45d35', 'thai' => '#d4a927', 'balinese' => '#722f37',
            'gatsby' => '#c9a227', 'neon_gradient' => '#667eea', 'clean_simple' => '#78716c',
            'ocean_waves' => '#0ea5e9', 'starry_night' => '#6366f1', 'rose_garden' => '#e11d48',
            'javanese' => '#8b4513', 'polaroid' => '#333333', 'terminal' => '#22c55e'
        ];

        if ($themeKey === 'original') {
             // Jika pilih original, ambil warna default dari mapping atau fallback ke stone
             $primary = $originalColors[$templateKey] ?? '#78716c'; 
             $theme = [
                'name' => 'Original',
                'primary' => $primary,
                'secondary' => $primary, 
                'accent' => $primary,
                'bg' => '#ffffff',
                'text' => '#1c1917',
                'muted' => $primary
             ];
        } else {
             $theme = ThemeColorService::get($themeKey);
        }

        return view($view, [
            'wedding' => $wedding,
            'guest' => $guest,
            'settings' => $settings,
            'stories' => $stories,
            'events' => $events,
            'gifts' => $gifts,
            'galleries' => $galleries,
            'wishes' => $wishes,
            'theme_config' => $conceptData,
            'theme' => $theme // Inject theme to override view logic
        ]);
    }

    public function rsvp($slug)
    {
        $weddingModel = new WeddingModel();
        $wedding = $weddingModel->where('slug', $slug)->first();

        if (!$wedding) {
            return redirect()->back()->with('error', 'Undangan tidak ditemukan.');
        }

        $rules = [
            'name' => 'required|max_length[255]',
            'status' => 'required|in_list[attending,not_attending]',
            'pax' => 'required|integer|greater_than[0]|less_than[6]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Data tidak valid.');
        }

        $guestModel = new GuestModel();
        $rsvpModel = new RsvpModel();

        $guestId = $this->request->getPost('guest_id');
        $guest = null;

        if ($guestId) {
            $guest = $guestModel->where('id', $guestId)
                                ->where('wedding_id', $wedding['id'])
                                ->first();
        }

        if (!$guest) {
            // Create new guest
            $guestSlug = url_title($this->request->getPost('name'), '-', true) . '-' . time();
            $guestId = $guestModel->insert([
                'wedding_id' => $wedding['id'],
                'name' => $this->request->getPost('name'),
                'slug' => $guestSlug
            ]);
        } else {
            $guestId = $guest['id'];
        }

        // Update or create RSVP
        $existingRsvp = $rsvpModel->where('guest_id', $guestId)
                                  ->where('wedding_id', $wedding['id'])
                                  ->first();

        $rsvpData = [
            'wedding_id' => $wedding['id'],
            'guest_id' => $guestId,
            'status' => $this->request->getPost('status'),
            'pax' => $this->request->getPost('pax')
        ];

        if ($existingRsvp) {
            $rsvpModel->update($existingRsvp['id'], $rsvpData);
        } else {
            $rsvpModel->insert($rsvpData);
        }

        return redirect()->back()->with('success', 'Terima kasih atas konfirmasinya!');
    }

    public function wish($slug)
    {
        $weddingModel = new WeddingModel();
        $wedding = $weddingModel->where('slug', $slug)->first();

        if (!$wedding) {
            return redirect()->back()->with('error', 'Undangan tidak ditemukan.');
        }

        $rules = [
            'name' => 'required|max_length[255]',
            'message' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Data tidak valid.');
        }

        $guestModel = new GuestModel();
        $wishModel = new WishModel();

        $guestId = $this->request->getPost('guest_id');
        $guest = null;

        if ($guestId) {
            $guest = $guestModel->where('id', $guestId)
                                ->where('wedding_id', $wedding['id'])
                                ->first();
        }

        if (!$guest) {
            $guestSlug = url_title($this->request->getPost('name'), '-', true) . '-' . time();
            $guestId = $guestModel->insert([
                'wedding_id' => $wedding['id'],
                'name' => $this->request->getPost('name'),
                'slug' => $guestSlug
            ]);
        } else {
            $guestId = $guest['id'];
        }

        $wishModel->insert([
            'wedding_id' => $wedding['id'],
            'guest_id' => $guestId,
            'message' => $this->request->getPost('message')
        ]);

        return redirect()->back()->with('success', 'Ucapan Anda telah terkirim!');
    }

    public function demo($slug)
    {
        // Re-use Index Logic but capture output
        // Note: For cleaner code, we should refactor index logic into a private method, 
        // but to avoid breaking changes now, we will wrap the call.
        
        // However, since index returns a View object (stringable), we can just call it?
        // No, calling a method via $this->index(...) works if it returns string.
        // Let's try calling index directly.
        
        $viewOutput = $this->index($slug);

        // If it's a redirect or non-string response (e.g. error view), return it as is.
        if (!is_string($viewOutput)) {
            // CodeIgniter view() returns a string, but if index returns redirect()...
            // We need to check if index() returned a RedirectResponse.
            if ($viewOutput instanceof \CodeIgniter\HTTP\RedirectResponse) {
                return $viewOutput;
            }
        }
        
        // Inject Back Button Overlay
        $backButtonHtml = '
        <a href="/" style="position: fixed; bottom: 20px; right: 20px; z-index: 9999; background: #be185d; color: white; padding: 12px 24px; border-radius: 50px; font-family: sans-serif; font-weight: bold; text-decoration: none; box-shadow: 0 4px 12px rgba(0,0,0,0.2); display: flex; items-center; gap: 8px; transition: transform 0.2s;">
            <span>&larr;</span> Kembali ke Template
        </a>
        ';

        // Insert before body end
        $viewOutput = str_replace('</body>', $backButtonHtml . '</body>', $viewOutput);

        return $viewOutput;
    }
}
