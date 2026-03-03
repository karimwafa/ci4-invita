<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editor Undangan - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Flatpickr Date/Time Picker -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/airbnb.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
</head>
<body class="bg-gray-50">
<div class="h-screen flex flex-col overflow-hidden">
    <!-- Top Header -->
    <div class="bg-white border-b border-gray-200 px-6 py-3 flex justify-between items-center shrink-0 shadow-sm z-20">
        <div class="flex items-center gap-4">
            <a href="/admin/manager" class="text-xs font-bold text-gray-500 hover:text-indigo-600 flex items-center gap-1 uppercase tracking-wider">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Manager
            </a>
            <div class="h-6 w-px bg-gray-300 mx-2"></div>
            <div>
                <h1 class="text-xl font-bold text-gray-900 leading-none">Editor Undangan</h1>
                <p class="text-xs text-gray-500 mt-1">Mengedit: <span class="font-bold text-indigo-600"><?= esc($wedding['title']) ?></span></p>
            </div>
        </div>
        
        <div class="flex items-center gap-3">
            <form action="/admin" method="GET">
                <select name="wedding_id" class="text-xs border-gray-300 rounded-md shadow-sm" onchange="this.form.submit()">
                    <?php foreach($weddings as $w): ?>
                        <option value="<?= $w['id'] ?>" <?= $wedding['id'] == $w['id'] ? 'selected' : '' ?>><?= esc($w['title']) ?></option>
                    <?php endforeach; ?>
                </select>
            </form>
            
            <a href="/<?= esc($wedding['slug']) ?>" target="_blank" class="bg-indigo-600 text-white px-3 py-2 rounded text-xs font-bold hover:bg-indigo-700 shadow flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                Lihat Website
            </a>
            <form action="/logout" method="POST">
                <?= csrf_field() ?>
                <button type="submit" class="text-xs text-red-600 hover:text-red-800 font-bold bg-red-50 hover:bg-red-100 px-3 py-2 rounded transition">Logout</button>
            </form>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="flex-1 flex overflow-hidden">
        
        <!-- Sidebar Tabs -->
        <div class="w-64 bg-white border-r border-gray-200 flex flex-col shrink-0">
            <nav class="flex-1 p-4 space-y-1">
                <button onclick="switchTab('tab-utama')" class="tab-btn w-full text-left px-4 py-3 rounded-lg text-sm font-medium flex items-center gap-3 transition-colors bg-indigo-50 text-indigo-700" id="btn-tab-utama">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    Konfigurasi Utama
                </button>
                <button onclick="switchTab('tab-acara')" class="tab-btn w-full text-left px-4 py-3 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-50 flex items-center gap-3 transition-colors" id="btn-tab-acara">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    Acara & Cerita
                </button>
                <button onclick="switchTab('tab-galeri')" class="tab-btn w-full text-left px-4 py-3 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-50 flex items-center gap-3 transition-colors" id="btn-tab-galeri">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    Galeri & Kado
                </button>
                <button onclick="switchTab('tab-tamu')" class="tab-btn w-full text-left px-4 py-3 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-50 flex items-center gap-3 transition-colors" id="btn-tab-tamu">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                    Buku Tamu <span class="ml-auto bg-red-100 text-red-600 text-xs px-2 py-0.5 rounded-full"><?= $attending ?></span>
                </button>
            </nav>
            <div class="p-4 border-t border-gray-200">
                <div class="text-xs text-gray-400">&copy; 2025 Invitaa<br>CodeIgniter 4</div>
            </div>
        </div>

        <!-- Content Area -->
        <div class="flex-1 bg-gray-50 overflow-y-auto relative p-6">
            
            <?php if(session()->getFlashdata('success')): ?>
                <div id="flash-message" class="fixed top-4 right-4 z-[100] bg-green-100 border-l-4 border-green-500 text-green-700 p-4 shadow-xl rounded flex items-center gap-3" role="alert">
                    <div>
                        <p class="font-bold">Sukses</p>
                        <p class="text-sm"><?= session()->getFlashdata('success') ?></p>
                    </div>
                    <button onclick="document.getElementById('flash-message').remove()" class="text-green-700 hover:text-green-900 font-bold text-xl">&times;</button>
                </div>
                <script>setTimeout(function(){ var el = document.getElementById('flash-message'); if(el){ el.style.opacity='0'; setTimeout(()=>el.remove(),500); }}, 4000);</script>
            <?php endif; ?>

            <form action="/admin/settings" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="wedding_id" value="<?= $wedding['id'] ?>">
                
                <!-- TAB 1: KONFIGURASI UTAMA -->
                <div id="tab-utama" class="tab-content space-y-6">
                    <div class="grid grid-cols-12 gap-6">
                        <!-- Left Col -->
                        <div class="col-span-12 lg:col-span-8 space-y-6">
                            <!-- Link & Template -->
                            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                                    <span class="bg-indigo-100 p-1.5 rounded text-indigo-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg></span>
                                    Link & Tampilan
                                </h3>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-600 mb-1">Link Undangan (Slug)</label>
                                        <div class="flex">
                                            <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-50 text-gray-500 text-xs">invitaa.com/</span>
                                            <input type="text" name="slug" value="<?= esc($wedding['slug']) ?>" class="flex-1 block w-full rounded-r-md border-gray-300 sm:text-sm border p-2 bg-gray-50 text-gray-900 font-bold" required>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-600 mb-1">Konsep Template</label>
                                        <select name="template" class="block w-full rounded-md border-gray-300 sm:text-sm border p-2 bg-white">
                                            <?php 
                                            $conceptsByCategory = \App\Libraries\TemplateConceptService::getByCategory();
                                            foreach($conceptsByCategory as $category => $concepts): 
                                            ?>
                                                <optgroup label="<?= esc($category) ?>">
                                                <?php foreach($concepts as $key => $concept): ?>
                                                    <option value="<?= $key ?>" <?= $wedding['template'] == $key ? 'selected' : '' ?>><?= esc($concept['name']) ?></option>
                                                <?php endforeach; ?>
                                                </optgroup>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-600 mb-1">Warna Tema</label>
                                        <select name="theme_color" class="block w-full rounded-md border-gray-300 sm:text-sm border p-2 bg-white">
                                            <?php 
                                            $themes = \App\Libraries\ThemeColorService::getAll();
                                            $currentTheme = $settings['theme_color'] ?? 'stone';
                                            foreach($themes as $key => $theme): 
                                            ?>
                                                <option value="<?= $key ?>" <?= $currentTheme == $key ? 'selected' : '' ?>><?= esc($theme['name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Mempelai -->
                            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                                    <span class="bg-pink-100 p-1.5 rounded text-pink-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg></span>
                                    Profil Mempelai
                                </h3>
                                <div class="grid grid-cols-2 gap-8">
                                    <!-- Pria -->
                                    <div class="space-y-3 bg-gray-50 p-4 rounded-lg border border-gray-100">
                                        <div class="flex items-center gap-2 mb-2">
                                            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xs">P</div>
                                            <h4 class="font-bold text-gray-700 text-sm">Mempelai Pria</h4>
                                        </div>
                                        <div>
                                            <label class="block text-xs text-gray-500">Nama Lengkap</label>
                                            <input type="text" name="groom_name" value="<?= esc($settings['groom_name'] ?? '') ?>" class="w-full rounded border-gray-300 p-2 text-sm border">
                                        </div>
                                        <div>
                                            <label class="block text-xs text-gray-500">Nama Panggilan</label>
                                            <input type="text" name="groom_nickname" value="<?= esc($settings['groom_nickname'] ?? '') ?>" class="w-full rounded border-gray-300 p-2 text-sm border">
                                        </div>
                                        <div>
                                            <label class="block text-xs text-gray-500">Detail Orang Tua</label>
                                            <div class="grid grid-cols-2 gap-2">
                                                <input type="text" name="groom_father" value="<?= esc($settings['groom_father'] ?? '') ?>" placeholder="Ayah" class="w-full rounded border-gray-300 p-2 text-xs border">
                                                <input type="text" name="groom_mother" value="<?= esc($settings['groom_mother'] ?? '') ?>" placeholder="Ibu" class="w-full rounded border-gray-300 p-2 text-xs border">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Wanita -->
                                    <div class="space-y-3 bg-gray-50 p-4 rounded-lg border border-gray-100">
                                        <div class="flex items-center gap-2 mb-2">
                                            <div class="w-8 h-8 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center font-bold text-xs">W</div>
                                            <h4 class="font-bold text-gray-700 text-sm">Mempelai Wanita</h4>
                                        </div>
                                        <div>
                                            <label class="block text-xs text-gray-500">Nama Lengkap</label>
                                            <input type="text" name="bride_name" value="<?= esc($settings['bride_name'] ?? '') ?>" class="w-full rounded border-gray-300 p-2 text-sm border">
                                        </div>
                                        <div>
                                            <label class="block text-xs text-gray-500">Nama Panggilan</label>
                                            <input type="text" name="bride_nickname" value="<?= esc($settings['bride_nickname'] ?? '') ?>" class="w-full rounded border-gray-300 p-2 text-sm border">
                                        </div>
                                        <div>
                                            <label class="block text-xs text-gray-500">Detail Orang Tua</label>
                                            <div class="grid grid-cols-2 gap-2">
                                                <input type="text" name="bride_father" value="<?= esc($settings['bride_father'] ?? '') ?>" placeholder="Ayah" class="w-full rounded border-gray-300 p-2 text-xs border">
                                                <input type="text" name="bride_mother" value="<?= esc($settings['bride_mother'] ?? '') ?>" placeholder="Ibu" class="w-full rounded border-gray-300 p-2 text-xs border">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Col -->
                        <div class="col-span-12 lg:col-span-4 space-y-6">
                            <!-- Save Action -->
                            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between sticky top-0 z-10">
                                <div>
                                    <h3 class="text-sm font-bold text-gray-800">Simpan Data</h3>
                                    <p class="text-xs text-gray-500">Update perubahan terakhir.</p>
                                </div>
                                <button type="submit" class="bg-indigo-600 text-white font-bold py-2 px-6 rounded-lg hover:bg-indigo-700 transition shadow-sm text-sm">Simpan</button>
                            </div>

                            <!-- Images -->
                            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                                <h3 class="text-sm font-bold text-gray-800 mb-4 uppercase tracking-wider">Aset Gambar</h3>
                                <div class="space-y-4">
                                    <div>
                                        <div class="flex justify-between items-end mb-1">
                                            <label class="block text-xs font-semibold text-gray-500">Foto Pria</label>
                                            <span class="text-[10px] text-indigo-500 italic">Disarankan: Persegi (1:1)</span>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <?php if(!empty($settings['groom_image'])): ?>
                                                <div class="w-12 h-12 rounded overflow-hidden flex-shrink-0 border bg-gray-100"><img src="<?= esc($settings['groom_image']) ?>" class="w-full h-full object-cover object-top"></div>
                                            <?php endif; ?>
                                            <input type="file" name="groom_image" class="block w-full text-xs text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-xs file:bg-gray-100 file:text-gray-700">
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex justify-between items-end mb-1">
                                            <label class="block text-xs font-semibold text-gray-500">Foto Wanita</label>
                                            <span class="text-[10px] text-indigo-500 italic">Disarankan: Persegi (1:1)</span>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <?php if(!empty($settings['bride_image'])): ?>
                                                <div class="w-12 h-12 rounded overflow-hidden flex-shrink-0 border bg-gray-100"><img src="<?= esc($settings['bride_image']) ?>" class="w-full h-full object-cover object-top"></div>
                                            <?php endif; ?>
                                            <input type="file" name="bride_image" class="block w-full text-xs text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-xs file:bg-gray-100 file:text-gray-700">
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex justify-between items-end mb-1">
                                            <label class="block text-xs font-semibold text-gray-500">Background Utama</label>
                                            <span class="text-[10px] text-indigo-500 italic">Disarankan: Landscape (16:9)</span>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <?php if(!empty($settings['cover_image'])): ?>
                                                <div class="w-12 h-12 rounded overflow-hidden flex-shrink-0 border bg-gray-100"><img src="<?= esc($settings['cover_image']) ?>" class="w-full h-full object-cover"></div>
                                            <?php endif; ?>
                                            <input type="file" name="cover_image" class="block w-full text-xs text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-xs file:bg-gray-100 file:text-gray-700">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Waktu Acara -->
                            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                                <h3 class="text-sm font-bold text-gray-800 mb-4 uppercase tracking-wider">Waktu Acara</h3>
                                <div class="space-y-3">
                                    <div>
                                        <label class="block text-xs text-gray-500">Tanggal (Teks Utama)</label>
                                        <input type="text" name="main_date" id="main-date-picker" value="<?= esc($settings['main_date'] ?? '') ?>" placeholder="Pilih tanggal" class="w-full rounded border-gray-300 p-2 text-sm border cursor-pointer bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500">Waktu Hitung Mundur</label>
                                        <input type="text" name="countdown_time" id="countdown-picker" value="<?= esc($settings['countdown_time'] ?? '') ?>" placeholder="Pilih tanggal dan jam" class="w-full rounded border-gray-300 p-2 text-sm border cursor-pointer bg-white">
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500">Link Global Google Maps</label>
                                        <input type="text" name="location_map_link" value="<?= esc($settings['location_map_link'] ?? '') ?>" placeholder="https://maps.google.com/..." class="w-full rounded border-gray-300 p-2 text-sm border text-blue-600">
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500">Link Musik Latar (mp3)</label>
                                        <div class="flex gap-2">
                                            <input type="text" name="music_url" id="music_url_input" value="<?= esc($settings['music_url'] ?? '') ?>" placeholder="https://.../lagu.mp3" class="w-full rounded border-gray-300 p-2 text-sm border text-pink-600">
                                            <button type="button" onclick="document.getElementById('music-modal').classList.remove('hidden')" class="bg-pink-100 text-pink-600 px-3 py-2 rounded text-xs font-bold hover:bg-pink-200 transition whitespace-nowrap">🎵 Pilih Lagu</button>
                                        </div>
                                        <p class="text-[10px] text-gray-400 mt-1">Kosongkan untuk musik default.</p>
                                    </div>

                                    <!-- Music Modal -->
                                    <div id="music-modal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-[200] flex items-center justify-center p-4">
                                        <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl max-h-[80vh] flex flex-col">
                                            <div class="p-4 border-b flex justify-between items-center">
                                                <h3 class="font-bold text-gray-800">Pustaka Musik</h3>
                                                <button type="button" onclick="document.getElementById('music-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
                                            </div>
                                            <div class="p-4 flex-1 overflow-y-auto space-y-6">
                                                <!-- Free Songs -->
                                                <div>
                                                    <h4 class="font-bold text-sm text-green-600 bg-green-50 p-2 rounded mb-2">Lagu Gratis (Royalty Free)</h4>
                                                    <div class="mb-4 bg-gray-50 p-3 rounded border flex items-center justify-between sticky top-0 z-10">
                                                        <div class="text-xs font-bold text-gray-700" id="current-song-title">Pilih lagu untuk diputar...</div>
                                                        <audio id="audio-player" controls class="h-8 w-48 hidden"></audio>
                                                    </div>
                                                    <div class="grid grid-cols-1 gap-2">
                                                        <?php foreach($presetSongs as $song): ?>
                                                            <?php if($song['category'] == 'free'): ?>
                                                            <div class="flex items-center justify-between border p-2 rounded hover:bg-gray-50">
                                                                <div>
                                                                    <div class="font-bold text-xs text-gray-700"><?= esc($song['title']) ?></div>
                                                                    <div class="text-[10px] text-gray-500"><?= esc($song['artist']) ?></div>
                                                                </div>
                                                                <div class="flex items-center gap-2">
                                                                    <button type="button" onclick="previewMusic('<?= esc($song['url']) ?>', '<?= esc($song['title']) ?>')" class="bg-gray-200 text-gray-700 px-3 py-1 rounded-full text-xs font-bold hover:bg-gray-300">▶ Preview</button>
                                                                    <button type="button" onclick="selectMusic('<?= esc($song['url']) ?>')" class="bg-indigo-600 text-white px-3 py-1 rounded text-xs font-bold hover:bg-indigo-700">Pilih</button>
                                                                </div>
                                                            </div>
                                                            <?php endif; ?>
                                                        <?php endforeach; ?>
                                                    </div>
                                                </div>

                                                <!-- Paid Songs -->
                                                <div>
                                                    <h4 class="font-bold text-sm text-amber-600 bg-amber-50 p-2 rounded mb-2">Lagu Populer (Berbayar / Copyright)</h4>
                                                    <p class="text-[10px] text-gray-500 mb-2 italic">Lagu ini dilindungi hak cipta. Kami hanya menyediakan referensi judul. Anda harus mencari link file MP3-nya sendiri (misal dari hosting pribadi) jika ingin menggunakannya.</p>
                                                    <div class="grid grid-cols-2 gap-2">
                                                        <?php foreach($presetSongs as $song): ?>
                                                            <?php if($song['category'] == 'paid'): ?>
                                                            <div class="border p-2 rounded hover:bg-gray-50 flex justify-between items-center">
                                                                <div>
                                                                    <div class="font-bold text-xs text-gray-700"><?= esc($song['title']) ?></div>
                                                                    <div class="text-[10px] text-gray-500"><?= esc($song['artist']) ?></div>
                                                                </div>
                                                                <!-- For paid songs, we copy title/artist as search placeholder or nothing since we have no URL -->
                                                                <button type="button" onclick="alert('Ini adalah lagu berbayar. Silakan cari link MP3 legal untuk lagu ini dan paste di kolom input.')" class="text-amber-600 hover:text-amber-800 text-xs font-bold border border-amber-200 px-2 py-1 rounded">Info</button>
                                                            </div>
                                                            <?php endif; ?>
                                                        <?php endforeach; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <script>
                                        function selectMusic(url) {
                                            document.getElementById('music_url_input').value = url;
                                            document.getElementById('music-modal').classList.add('hidden');
                                            stopPreview();
                                        }

                                        function previewMusic(url, title) {
                                            const player = document.getElementById('audio-player');
                                            const label = document.getElementById('current-song-title');
                                            
                                            player.src = url;
                                            player.classList.remove('hidden');
                                            label.innerText = 'Memutar: ' + title;
                                            player.play();
                                        }

                                        function stopPreview() {
                                            const player = document.getElementById('audio-player');
                                            if(player) {
                                                player.pause();
                                                player.currentTime = 0;
                                            }
                                        }
                                    </script>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <!-- TAB 2: ACARA & CERITA -->
            <div id="tab-acara" class="tab-content hidden space-y-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Events -->
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 h-fit">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-bold text-gray-800">Rangkaian Acara</h3>
                            <button onclick="document.getElementById('add-event-form').classList.toggle('hidden')" class="text-xs bg-blue-50 text-blue-600 px-3 py-1 rounded font-bold hover:bg-blue-100">+ Tambah</button>
                        </div>
                        
                        <div id="add-event-form" class="hidden bg-gray-50 p-4 rounded-lg mb-4 border border-blue-100">
                            <form action="/admin/event" method="POST" class="grid grid-cols-2 gap-3">
                                <?= csrf_field() ?>
                                <input type="hidden" name="wedding_id" value="<?= $wedding['id'] ?>">
                                <input type="text" name="title" placeholder="Nama Acara" class="text-xs border p-2 rounded col-span-2" required>
                                <input type="text" name="date" placeholder="Pilih Tanggal" class="text-xs border p-2 rounded event-date-picker cursor-pointer bg-white" required>
                                <input type="text" name="time" placeholder="Pilih Jam" class="text-xs border p-2 rounded event-time-picker cursor-pointer bg-white" required>
                                <input type="text" name="location" placeholder="Lokasi" class="text-xs border p-2 rounded col-span-2" required>
                                <input type="text" name="map_link" placeholder="Link Google Maps (Opsional)" class="text-xs border p-2 rounded col-span-2">
                                <button type="submit" class="col-span-2 bg-blue-600 text-white py-1 rounded text-xs font-bold">Simpan</button>
                            </form>
                        </div>

                        <div class="space-y-3 overflow-y-auto max-h-[500px] pr-2">
                            <?php foreach($events as $event): ?>
                                <div class="border rounded-lg p-4 flex justify-between items-start hover:shadow-sm transition">
                                    <div>
                                        <h4 class="font-bold text-gray-800 text-sm"><?= esc($event['title'] ?? $event['name'] ?? '') ?></h4>
                                        <p class="text-xs text-gray-600 mt-1"><?= esc($event['date'] ?? '') ?> • <?= esc($event['time'] ?? '') ?></p>
                                        <p class="text-xs text-gray-500 italic mt-1"><?= esc($event['location'] ?? '') ?></p>
                                    </div>
                                    <form action="/admin/event/<?= $event['id'] ?>/delete" method="POST" onsubmit="return confirm('Hapus?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="text-gray-400 hover:text-red-600">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Love Stories -->
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 h-fit">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-bold text-gray-800">Kisah Cinta</h3>
                            <button onclick="document.getElementById('add-story-form').classList.toggle('hidden')" class="text-xs bg-pink-50 text-pink-600 px-3 py-1 rounded font-bold hover:bg-pink-100">+ Tambah</button>
                        </div>
                        
                        <div id="add-story-form" class="hidden bg-gray-50 p-4 rounded-lg mb-4 border border-pink-100">
                            <form action="/admin/story" method="POST" enctype="multipart/form-data" class="grid grid-cols-4 gap-3">
                                <?= csrf_field() ?>
                                <input type="hidden" name="wedding_id" value="<?= $wedding['id'] ?>">
                                <input type="text" name="year" placeholder="Tahun" class="text-xs border p-2 rounded col-span-1" required>
                                <input type="text" name="title" placeholder="Judul Momen" class="text-xs border p-2 rounded col-span-3" required>
                                <textarea name="content" placeholder="Ceritakan sedikit..." class="text-xs border p-2 rounded col-span-4" rows="2" required></textarea>
                                <input type="file" name="image" class="col-span-4 text-xs">
                                <button type="submit" class="col-span-4 bg-pink-600 text-white py-1 rounded text-xs font-bold">Simpan</button>
                            </form>
                        </div>

                        <div class="space-y-4 overflow-y-auto max-h-[500px] pr-2">
                            <?php foreach($stories as $story): ?>
                                <div class="border rounded-lg p-4 flex gap-4 hover:shadow-sm transition">
                                    <div class="w-16 h-16 bg-gray-200 rounded shrink-0 overflow-hidden">
                                        <?php if(!empty($story['image_path'])): ?>
                                            <img src="<?= esc($story['image_path']) ?>" class="w-full h-full object-cover">
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex justify-between">
                                            <span class="text-xs font-bold bg-pink-100 text-pink-800 px-2 py-0.5 rounded"><?= esc($story['year'] ?? '') ?></span>
                                            <form action="/admin/story/<?= $story['id'] ?>/delete" method="POST" onsubmit="return confirm('Hapus?')">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="text-gray-400 hover:text-red-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                                            </form>
                                        </div>
                                        <h4 class="text-sm font-bold text-gray-800 mt-1"><?= esc($story['title'] ?? '') ?></h4>
                                        <p class="text-xs text-gray-600 mt-1 line-clamp-2"><?= esc($story['content'] ?? '') ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 3: GALERI & KADO -->
            <div id="tab-galeri" class="tab-content hidden space-y-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Gallery -->
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">Galeri Foto</h3>
                        
                        <form action="/admin/gallery" method="POST" enctype="multipart/form-data" class="mb-6">
                            <?= csrf_field() ?>
                            <input type="hidden" name="wedding_id" value="<?= $wedding['id'] ?>">
                            <div class="relative group w-full h-48 rounded-xl border-2 border-dashed border-indigo-300 bg-indigo-50 hover:bg-indigo-100 transition flex flex-col items-center justify-center cursor-pointer overflow-hidden">
                                <input type="file" name="images[]" multiple class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                <div class="text-center p-6 pointer-events-none">
                                    <div class="w-12 h-12 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center mx-auto mb-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" /></svg>
                                    </div>
                                    <h4 class="text-gray-700 font-bold text-sm">Klik atau Seret Foto ke Sini</h4>
                                    <p class="text-xs text-gray-500 mt-1">Bisa upload banyak foto sekaligus</p>
                                </div>
                            </div>
                            <button type="submit" class="w-full mt-3 bg-indigo-600 text-white py-2.5 rounded-xl text-sm font-bold shadow-md hover:bg-indigo-700 transition">Upload Foto</button>
                        </form>

                        <div class="grid grid-cols-4 gap-2 max-h-[500px] overflow-y-auto">
                            <?php foreach($galleries as $gallery): ?>
                                <div class="relative group aspect-square bg-gray-100 rounded overflow-hidden">
                                    <img src="<?= esc($gallery['image_path']) ?>" class="w-full h-full object-cover">
                                    <form action="/admin/gallery/<?= $gallery['id'] ?>/delete" method="POST" onsubmit="return confirm('Hapus Foto?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="absolute top-1 right-1 bg-red-600 text-white rounded-full p-1 opacity-0 group-hover:opacity-100 transition shadow-sm">
                                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                        </button>
                                    </form>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Gifts -->
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 h-fit">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">Rekening Kado</h3>
                        
                        <form action="/admin/gift" method="POST" class="bg-gray-50 p-4 rounded-lg mb-4 grid grid-cols-1 gap-3 border border-gray-200">
                            <?= csrf_field() ?>
                            <input type="hidden" name="wedding_id" value="<?= $wedding['id'] ?>">
                            <input type="text" name="bank_name" placeholder="Nama Bank / E-Wallet" class="text-xs border p-2 rounded" required>
                            <input type="text" name="account_number" placeholder="Nomor Rekening" class="text-xs border p-2 rounded" required>
                            <input type="text" name="account_holder" placeholder="Atas Nama" class="text-xs border p-2 rounded" required>
                            <button type="submit" class="w-full bg-gray-800 text-white py-1.5 rounded text-xs font-bold">Simpan Data Bank</button>
                        </form>

                        <ul class="space-y-3">
                            <?php foreach($gifts as $gift): ?>
                                <li class="flex justify-between items-center bg-white border p-3 rounded-lg shadow-sm">
                                    <div>
                                        <div class="font-bold text-sm text-gray-800"><?= esc($gift['bank_name']) ?></div>
                                        <div class="text-xs text-gray-500 font-mono"><?= esc($gift['account_number']) ?> a.n <?= esc($gift['account_holder'] ?? $gift['account_name'] ?? '') ?></div>
                                    </div>
                                    <form action="/admin/gift/<?= $gift['id'] ?>/delete" method="POST" onsubmit="return confirm('Hapus?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="text-red-400 hover:text-red-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></button>
                                    </form>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- TAB 4: BUKU TAMU -->
            <div id="tab-tamu" class="tab-content hidden space-y-6">
                <!-- Stats -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                    <div class="bg-white p-4 rounded-lg border shadow-sm">
                        <div class="text-xs text-gray-500">Tamu</div>
                        <div class="text-2xl font-bold"><?= $total_guests ?></div>
                    </div>
                    <div class="bg-white p-4 rounded-lg border shadow-sm">
                        <div class="text-xs text-gray-500">Hadir</div>
                        <div class="text-2xl font-bold text-green-600"><?= $attending ?></div>
                    </div>
                    <div class="bg-white p-4 rounded-lg border shadow-sm">
                        <div class="text-xs text-gray-500">Total Pax</div>
                        <div class="text-2xl font-bold text-blue-600"><?= $total_pax ?></div>
                    </div>
                    <div class="bg-white p-4 rounded-lg border shadow-sm">
                        <div class="text-xs text-gray-500">Ucapan</div>
                        <div class="text-2xl font-bold"><?= count($wishes) ?></div>
                    </div>
                </div>

                <!-- Guest Management -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Kelola Tamu Undangan</h3>
                    
                    <form action="/admin/guest" method="POST" class="bg-gray-50 p-4 rounded-lg mb-6 grid grid-cols-1 lg:grid-cols-5 gap-3 border border-gray-200 items-end">
                        <?= csrf_field() ?>
                        <input type="hidden" name="wedding_id" value="<?= $wedding['id'] ?>">
                        <div class="lg:col-span-2">
                            <label class="block text-xs font-semibold text-gray-500 mb-1">Nama Tamu</label>
                            <input type="text" name="name" placeholder="Contoh: Budi Santoso" class="w-full text-sm border p-2 rounded" required>
                        </div>
                        <div class="lg:col-span-2">
                            <label class="block text-xs font-semibold text-gray-500 mb-1">Nomor WA (Opsional)</label>
                            <input type="text" name="phone_number" placeholder="0812..." class="w-full text-sm border p-2 rounded">
                        </div>
                        <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded text-sm font-bold shadow-sm hover:bg-indigo-700 transition">+ Tambah Tamu</button>
                    </form>

                    <!-- Guest List -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Nama</th>
                                    <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Link Undangan</th>
                                    <th class="px-4 py-2 text-right text-xs font-bold text-gray-500 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach($guests as $guest): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900"><?= esc($guest['name']) ?></td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                            <div class="flex items-center gap-2">
                                                <input type="text" readonly value="<?= base_url($wedding['slug'] . '/' . ($guest['slug'] ?? urlencode($guest['name']))) ?>" class="text-xs bg-gray-100 border-none rounded p-1 w-64">
                                                <button onclick="navigator.clipboard.writeText('<?= base_url($wedding['slug'] . '/' . ($guest['slug'] ?? urlencode($guest['name']))) ?>'); alert('Link disalin!');" class="text-indigo-600 hover:text-indigo-800 text-xs font-bold">Copy</button>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-right text-sm">
                                            <form action="/admin/guest/<?= $guest['id'] ?>/delete" method="POST" onsubmit="return confirm('Hapus Tamu?')">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-bold">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if(empty($guests)): ?>
                                    <tr><td colspan="3" class="px-4 py-4 text-center text-sm text-gray-500">Belum ada tamu yang ditambahkan.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- RSVP List -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Daftar Reservasi (RSVP)</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Nama</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Pax</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Waktu</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach($rsvps as $rsvp): ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?= esc($rsvp['guest_name'] ?? 'Guest') ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <?php if(($rsvp['status'] ?? '') == 'attending'): ?>
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Hadir</span>
                                            <?php else: ?>
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Maaf Tidak</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= esc($rsvp['pax'] ?? 1) ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= date('d M Y', strtotime($rsvp['created_at'] ?? 'now')) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if(empty($rsvps)): ?>
                                    <tr><td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    const tabs = document.querySelectorAll('.tab-btn');
    const contents = document.querySelectorAll('.tab-content');

    function switchTab(targetId) {
        tabs.forEach(t => {
            t.classList.remove('bg-indigo-50', 'text-indigo-700');
            t.classList.add('text-gray-600', 'hover:bg-gray-50');
        });
        contents.forEach(c => c.classList.add('hidden'));

        const btnId = 'btn-' + targetId;
        const activeBtn = document.getElementById(btnId);
        if(activeBtn) {
            activeBtn.classList.remove('text-gray-600', 'hover:bg-gray-50');
            activeBtn.classList.add('bg-indigo-50', 'text-indigo-700');
        }
        
        const activeContent = document.getElementById(targetId);
        if(activeContent) {
            activeContent.classList.remove('hidden');
        }
    }
    
    // Default tab
    switchTab('tab-utama');

    // Initialize Flatpickr Date/Time Pickers
    document.addEventListener('DOMContentLoaded', function() {
        // Main date picker (Tanggal Utama)
        flatpickr('#main-date-picker', {
            dateFormat: 'l, d F Y',
            locale: 'id',
            allowInput: true
        });

        // Countdown picker - datetime
        flatpickr('#countdown-picker', {
            enableTime: true,
            dateFormat: 'Y-m-d H:i:S',
            time_24hr: true,
            locale: 'id',
            allowInput: true
        });

        // Event date pickers
        flatpickr('.event-date-picker', {
            dateFormat: 'd F Y',
            locale: 'id',
            allowInput: true
        });

        // Event time pickers
        flatpickr('.event-time-picker', {
            enableTime: true,
            noCalendar: true,
            dateFormat: 'H:i',
            time_24hr: true,
            locale: 'id',
            allowInput: true
        });
    });
</script>
</body>
</html>
