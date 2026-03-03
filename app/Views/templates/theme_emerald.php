<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<!-- Background Music -->
<audio id="bg-music" loop>
    <source src="<?= esc($settings['music_url'] ?? 'https://cdn.pixabay.com/download/audio/2022/10/14/audio_9939f792cb.mp3?filename=wedding-love-story-124018.mp3') ?>" type="audio/mpeg">
</audio>

<style>
    #left-side { display: none; }
    #right-side { width: 100%; height: 100vh; position: relative; }
    #cover { display: flex !important; }
    #main-content { opacity: 0; }

    @media (min-width: 1024px) {
        .split-container { display: flex !important; flex-direction: row !important; }
        #left-side { display: block !important; width: 65% !important; height: 100vh !important; position: relative !important; }
        #right-side { width: 35% !important; height: 100vh !important; overflow-y: auto !important; position: relative !important; }
        #cover { display: flex !important; position: absolute !important; inset: 0 !important; }
        #main-content { opacity: 0; }
    }
</style>

<div class="split-container flex flex-col lg:flex-row h-screen overflow-hidden">
    
    <!-- Left Side -->
    <div id="left-side" class="hidden lg:block lg:w-[65%] h-full bg-cover bg-center relative" style="background-image: url('<?= esc($settings['cover_image'] ?? 'https://images.unsplash.com/photo-1519225469958-19e5db42c3bd?q=80&w=2000') ?>');">
        <div class="absolute inset-0 bg-black/30"></div>
        <div class="absolute top-1/2 left-10 transform -translate-y-1/2 text-white text-left z-10 pl-10 border-l-4 border-white/50">
            <h3 class="text-2xl tracking-[0.2em] uppercase mb-4 opacity-90">The Wedding Of</h3>
            <h1 class="text-7xl xl:text-8xl font-serif mb-6 leading-tight">
                <?= esc($settings['groom_nickname'] ?? explode(' ', $settings['groom_name'] ?? 'Groom')[0]) ?><br>
                & <?= esc($settings['bride_nickname'] ?? explode(' ', $settings['bride_name'] ?? 'Bride')[0]) ?>
            </h1>
            <div class="mt-8">
                <p class="text-lg tracking-widest uppercase mb-1 opacity-80">Save The Date</p>
                <p class="text-3xl font-serif font-bold"><?= esc($settings['main_date'] ?? '') ?></p>
            </div>
        </div>
    </div>

    <!-- Right Side -->
    <div id="right-side" class="w-full lg:w-[35%] h-full relative bg-white">
        
        <!-- Cover -->
        <div id="cover" class="absolute inset-0 z-50 bg-emerald-900 text-white flex flex-col items-center justify-center text-center px-4 bg-cover bg-center transition-transform duration-1000 ease-in-out" style="background-image: url('<?= esc($settings['right_cover_image'] ?? $settings['cover_image'] ?? 'https://images.unsplash.com/photo-1519225469958-19e5db42c3bd') ?>');">
            <div class="absolute inset-0 bg-black/60"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-black/30 lg:hidden"></div>
            
            <div class="relative z-10 animate-fade-in-up">
                <div class="mb-10">
                    <h3 class="text-xl tracking-widest uppercase mb-4">The Wedding Of</h3>
                    <h1 class="text-5xl font-serif mb-2"><?= esc(($settings['groom_nickname'] ?? explode(' ', $settings['groom_name'] ?? 'Groom')[0]) . ' & ' . ($settings['bride_nickname'] ?? explode(' ', $settings['bride_name'] ?? 'Bride')[0])) ?></h1>
                    <p class="text-sm italic opacity-80"><?= esc($settings['main_date'] ?? '') ?></p>
                </div>

                <?php if($guest): ?>
                    <div class="mb-8">
                        <p class="text-sm uppercase tracking-wide mb-2 opacity-80">Kepada Yth.</p>
                        <h2 class="text-2xl font-bold font-serif"><?= esc($guest['name'] ?? 'Tamu Undangan') ?></h2>
                    </div>
                <?php else: ?>
                    <div class="mb-8">
                        <p class="text-sm uppercase tracking-wide mb-2 opacity-80">Kepada Yth.</p>
                        <h2 class="text-2xl font-bold font-serif">Tamu Undangan</h2>
                    </div>
                <?php endif; ?>

                <button onclick="openInvitation()" class="bg-white/10 backdrop-blur border border-white/30 text-white px-8 py-3 rounded-full font-medium tracking-wider hover:bg-white hover:text-emerald-900 transition-all duration-300 transform hover:scale-105 shadow-lg flex items-center gap-2 mx-auto ring-1 ring-white/50">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 19v-8.93a2 2 0 01.89-1.664l7-4.666a2 2 0 012.22 0l7 4.666A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5M3 10l6.75 4.5M21 10l-6.75 4.5m0 0l-1.14.76a2 2 0 01-2.22 0l-1.14-.76"></path></svg>
                    Buka Undangan
                </button>
            </div>
        </div>

        <!-- Main Content -->
        <div id="main-content" class="h-full overflow-y-auto opacity-0 transition-opacity duration-1000 scroll-smooth">
            
            <header class="lg:hidden w-full h-[60vh] bg-cover bg-center flex flex-col items-center justify-end text-center px-4 relative pb-20" style="background-image: url('<?= esc($settings['right_cover_image'] ?? $settings['cover_image'] ?? 'https://images.unsplash.com/photo-1519225469958-19e5db42c3bd') ?>');">
                <div class="absolute inset-0 bg-gradient-to-t from-white via-transparent to-black/30"></div>
                <div class="relative z-10 text-emerald-800">
                    <h3 class="text-sm tracking-widest uppercase mb-2">The Wedding Of</h3>
                    <h1 class="text-5xl font-serif mb-4"><?= esc(($settings['groom_nickname'] ?? explode(' ', $settings['groom_name'] ?? 'Groom')[0]) . ' & ' . ($settings['bride_nickname'] ?? explode(' ', $settings['bride_name'] ?? 'Bride')[0])) ?></h1>
                    <p class="text-lg italic font-serif"><?= esc($settings['main_date'] ?? '') ?></p>
                </div>
            </header>

            <div class="py-16 px-6 max-w-md mx-auto space-y-20">

                <!-- Quote -->
                <section class="text-center pt-10 lg:pt-0">
                    <p class="text-emerald-600 leading-relaxed italic font-serif text-lg">
                        <?= esc($settings['quote'] ?? 'Dan di antara tanda-tanda kebesaran-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri...') ?>
                    </p>
                    <p class="text-emerald-500 mt-4 text-sm font-semibold"><?= esc($settings['quote_source'] ?? 'QS Ar-Rum: 21') ?></p>
                </section>

                <!-- Couple -->
                <section class="text-center space-y-10">
                    <div>
                        <div class="w-28 h-28 bg-emerald-200 rounded-full mx-auto mb-4 overflow-hidden border-2 border-emerald-100 ring-2 ring-emerald-50">
                            <img src="<?= esc($settings['groom_image'] ?? 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=500') ?>" alt="Groom" class="w-full h-full object-cover">
                        </div>
                        <h2 class="text-2xl font-serif font-bold text-emerald-900"><?= esc($settings['groom_name'] ?? 'Groom Name') ?></h2>
                        <p class="text-emerald-500 text-sm mt-1"><?= esc($settings['groom_child_order'] ?? 'Putra') ?></p>
                    </div>
                    <div class="text-3xl text-emerald-300 font-serif opacity-50">&</div>
                    <div>
                        <div class="w-28 h-28 bg-emerald-200 rounded-full mx-auto mb-4 overflow-hidden border-2 border-emerald-100 ring-2 ring-emerald-50">
                            <img src="<?= esc($settings['bride_image'] ?? 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=500') ?>" alt="Bride" class="w-full h-full object-cover">
                        </div>
                        <h2 class="text-2xl font-serif font-bold text-emerald-900"><?= esc($settings['bride_name'] ?? 'Bride Name') ?></h2>
                        <p class="text-emerald-500 text-sm mt-1"><?= esc($settings['bride_child_order'] ?? 'Putri') ?></p>
                    </div>
                </section>

                <!-- Countdown -->
                <section class="text-center bg-emerald-900 text-white p-6 rounded-xl shadow-xl">
                    <h3 class="text-xl font-serif mb-6 text-emerald-200">Menuju Bahagia</h3>
                    <div class="grid grid-cols-4 gap-2 text-center" id="countdown">
                        <div class="bg-white/10 p-2 rounded backdrop-blur">
                            <span class="text-xl font-bold block" id="days">00</span>
                            <span class="text-[10px] uppercase opacity-70">Hari</span>
                        </div>
                        <div class="bg-white/10 p-2 rounded backdrop-blur">
                            <span class="text-xl font-bold block" id="hours">00</span>
                            <span class="text-[10px] uppercase opacity-70">Jam</span>
                        </div>
                        <div class="bg-white/10 p-2 rounded backdrop-blur">
                            <span class="text-xl font-bold block" id="minutes">00</span>
                            <span class="text-[10px] uppercase opacity-70">Menit</span>
                        </div>
                        <div class="bg-white/10 p-2 rounded backdrop-blur">
                            <span class="text-xl font-bold block" id="seconds">00</span>
                            <span class="text-[10px] uppercase opacity-70">Detik</span>
                        </div>
                    </div>
                </section>

                <!-- Events -->
                <section class="space-y-6">
                    <h2 class="text-2xl font-serif text-center text-emerald-900 mb-6">Rangkaian Acara</h2>
                    <?php if(!empty($events)): ?>
                        <?php foreach($events as $event): ?>
                            <div class="bg-white p-6 rounded-xl border border-emerald-100 shadow-sm text-center">
                                <h3 class="text-lg font-bold font-serif text-emerald-900 mb-2"><?= esc($event['name'] ?? '') ?></h3>
                                <p class="font-semibold text-emerald-700 text-sm mb-1"><?= esc($event['date'] ?? '') ?></p>
                                <p class="text-emerald-500 text-sm mb-4"><?= esc($event['time'] ?? '') ?></p>
                                <p class="font-semibold text-sm text-emerald-800"><?= esc($event['location'] ?? '') ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-center text-emerald-400">Belum ada acara.</p>
                    <?php endif; ?>
                </section>

                <!-- Gallery -->
                <section>
                    <h2 class="text-2xl font-serif text-center text-emerald-900 mb-8">Galeri Foto</h2>
                    <div class="grid grid-cols-2 gap-2">
                        <?php if(!empty($galleries)): ?>
                            <?php foreach($galleries as $i => $gallery): ?>
                                <div class="aspect-[3/4] overflow-hidden rounded-lg <?= $i % 2 !== 0 ? 'mt-8' : '' ?> cursor-pointer group">
                                    <img src="<?= esc($gallery['image_path']) ?>" class="w-full h-full object-cover transform group-hover:scale-105 transition duration-700">
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="aspect-[3/4] overflow-hidden rounded-lg bg-emerald-100 flex items-center justify-center">
                                <span class="text-emerald-400">No Image</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>

                <!-- Gift -->
                <section class="text-center">
                    <h2 class="text-2xl font-serif text-emerald-900 mb-6">Wedding Gift</h2>
                    <div class="space-y-3">
                        <?php if(!empty($gifts)): ?>
                            <?php foreach($gifts as $gift): ?>
                                <div class="bg-white border border-emerald-200 rounded-lg p-4 shadow-sm">
                                    <div class="font-bold text-lg text-blue-800 italic mb-2"><?= esc($gift['bank_name']) ?></div>
                                    <p class="font-mono text-emerald-800 text-lg"><?= esc($gift['account_number']) ?></p>
                                    <p class="text-xs text-emerald-500 mb-3">a.n <?= esc($gift['account_name']) ?></p>
                                    <button onclick="copyToClipboard('<?= esc($gift['account_number']) ?>')" class="text-[10px] text-emerald-600 border border-emerald-300 px-3 py-1 rounded hover:bg-emerald-50">Salin</button>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </section>

                <!-- RSVP Form -->
                <section class="bg-emerald-100/50 p-6 rounded-xl border border-emerald-200">
                    <div class="text-center mb-6">
                        <h2 class="text-xl font-serif text-emerald-800 mb-1">RSVP</h2>
                        <p class="text-emerald-400 text-[10px] uppercase tracking-wide">Konfirmasi Kehadiran</p>
                    </div>

                    <?php if(session()->getFlashdata('success')): ?>
                        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded text-xs text-center">
                            <?= session()->getFlashdata('success') ?>
                        </div>
                    <?php endif; ?>

                    <form action="/<?= esc($wedding['slug']) ?>/rsvp" method="POST" class="space-y-4">
                        <?= csrf_field() ?>
                        <?php if($guest && isset($guest['id'])): ?>
                            <input type="hidden" name="guest_id" value="<?= esc($guest['id']) ?>">
                        <?php endif; ?>
                        
                        <input type="text" name="name" value="<?= esc($guest['name'] ?? '') ?>" class="w-full border-gray-200 rounded focus:border-emerald-500 focus:ring-emerald-500 text-sm py-2 px-3" placeholder="Nama Lengkap" <?= ($guest && isset($guest['id'])) ? 'readonly' : '' ?> required>

                        <select name="status" class="w-full border-gray-200 rounded focus:border-emerald-500 focus:ring-emerald-500 text-sm py-2 px-3" required>
                            <option value="">Pilih Status</option>
                            <option value="attending">Hadir</option>
                            <option value="not_attending">Maaf, Tidak Bisa Hadir</option>
                        </select>

                        <select name="pax" class="w-full border-gray-200 rounded focus:border-emerald-500 focus:ring-emerald-500 text-sm py-2 px-3" required>
                            <option value="1">1 Orang</option>
                            <option value="2">2 Orang</option>
                        </select>

                        <button type="submit" class="w-full bg-emerald-800 text-white py-2 rounded hover:bg-black transition font-medium tracking-wide text-xs uppercase shadow-lg">
                            Kirim
                        </button>
                    </form>
                </section>

                <!-- Wishes -->
                <section class="pb-10">
                    <h2 class="text-2xl font-serif text-center text-emerald-900 mb-6">Ucapan</h2>
                    
                    <div class="bg-white rounded-xl shadow border border-emerald-100 overflow-hidden">
                        <div class="p-4 bg-emerald-50 border-b border-emerald-100">
                            <form action="/<?= esc($wedding['slug']) ?>/wish" method="POST" class="flex flex-col gap-2">
                                <?= csrf_field() ?>
                                <?php if($guest && isset($guest['id'])): ?>
                                    <input type="hidden" name="guest_id" value="<?= esc($guest['id']) ?>">
                                    <input type="hidden" name="name" value="<?= esc($guest['name']) ?>">
                                <?php else: ?>
                                    <input type="text" name="name" class="w-full border-gray-200 rounded text-xs px-3 py-2" placeholder="Nama Anda" required>
                                <?php endif; ?>
                                
                                <textarea name="message" rows="2" class="w-full border-gray-200 rounded text-xs focus:border-emerald-500 focus:ring-emerald-500 px-3 py-2" required placeholder="Tulis ucapan..."></textarea>
                                <button type="submit" class="self-end bg-emerald-800 text-white px-4 py-1 rounded text-[10px] uppercase hover:bg-emerald-700 transition">Kirim</button>
                            </form>
                        </div>

                        <div class="max-h-[300px] overflow-y-auto">
                            <?php if(!empty($wishes)): ?>
                                <?php foreach($wishes as $wish): ?>
                                    <div class="p-4 border-b border-emerald-50 last:border-0 hover:bg-emerald-50 transition">
                                        <div class="flex justify-between items-start mb-1">
                                            <h4 class="font-bold text-xs text-emerald-800"><?= esc($wish['guest_name'] ?? 'Anonim') ?></h4>
                                            <span class="text-[10px] text-emerald-400"><?= date('d M Y', strtotime($wish['created_at'])) ?></span>
                                        </div>
                                        <p class="text-emerald-600 text-xs leading-relaxed italic">"<?= esc($wish['message']) ?>"</p>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-center text-emerald-400 text-xs py-6">Belum ada ucapan.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </section>

                <!-- Footer -->
                <footer class="text-center text-emerald-300 text-[10px]">
                    <p>&copy; <?= date('Y') ?> <?= esc(($settings['groom_nickname'] ?? explode(' ', $settings['groom_name'] ?? '')[0]) . ' & ' . ($settings['bride_nickname'] ?? explode(' ', $settings['bride_name'] ?? '')[0])) ?></p>
                </footer>

            </div>
        </div>
    </div>
</div>

<script>
    function openInvitation() {
        const cover = document.getElementById('cover');
        const mainContent = document.getElementById('main-content');
        const audio = document.getElementById('bg-music');
        
        cover.style.transform = 'translateY(-100%)';
        mainContent.style.opacity = '1';
        mainContent.classList.remove('opacity-0');
        
        audio.play().catch(function(error) {
            console.log("Audio play failed: ", error);
        });
        
        startCountdown();
    }

    function startCountdown() {
        var countDownDate = new Date("<?= esc($settings['countdown_time'] ?? date('Y-m-d H:i:s', strtotime('+30 days'))) ?>").getTime();

        var x = setInterval(function() {
            var now = new Date().getTime();
            var distance = countDownDate - now;

            var days = Math.floor(distance / (1000 * 60 * 60 * 24));
            var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            var seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById("days").innerHTML = days < 10 ? '0'+days : days;
            document.getElementById("hours").innerHTML = hours < 10 ? '0'+hours : hours;
            document.getElementById("minutes").innerHTML = minutes < 10 ? '0'+minutes : minutes;
            document.getElementById("seconds").innerHTML = seconds < 10 ? '0'+seconds : seconds;

            if (distance < 0) {
                clearInterval(x);
                document.getElementById("countdown").innerHTML = "<div class='col-span-4 text-center'>ACARA TELAH DIMULAI</div>";
            }
        }, 1000);
    }
    
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(function() {
            alert('Nomor rekening berhasil disalin!');
        });
    }
</script>
<?= $this->endSection() ?>
