<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invitaa - Undangan Pernikahan Digital Elegan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Playfair Display', serif; }
        .hero-pattern {
            background-color: #f8fafc;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23e2e8f0' fill-opacity='0.4'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="antialiased text-slate-800 bg-white">

    <!-- Navbar -->
    <nav class="fixed w-full z-50 bg-white/90 backdrop-blur-md border-b border-slate-100 transition-all duration-300" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex-shrink-0 flex items-center gap-2">
                    <div class="w-10 h-10 bg-emerald-600 rounded-lg flex items-center justify-center text-white text-xl font-bold">I</div>
                    <span class="text-2xl font-bold text-slate-900 tracking-tight">Invitaa</span>
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="#features" class="text-slate-600 hover:text-emerald-600 font-medium transition">Fitur</a>
                    <a href="#templates" class="text-slate-600 hover:text-emerald-600 font-medium transition">Tema</a>
                    <a href="#pricing" class="text-slate-600 hover:text-emerald-600 font-medium transition">Harga</a>
                </div>
                <div class="flex items-center gap-4">
                    <a href="https://wa.me/6281234567890?text=Halo%20Admin%2C%20saya%20butuh%20bantuan" target="_blank" class="text-slate-600 hover:text-emerald-600 font-medium transition">Chat Support</a>
                    <a href="https://wa.me/6281234567890?text=Halo%20Invitaa%2C%20saya%20tertarik%20untuk%20memesan%20undangan%20digital" target="_blank" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-full font-medium transition shadow-lg shadow-emerald-600/20">
                        <i class="fab fa-whatsapp mr-2"></i>Pesan Sekarang
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden hero-pattern">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-sm font-semibold mb-6 border border-emerald-100">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Platform Undangan Digital No. 1
                </div>
                <h1 class="text-5xl md:text-7xl font-bold text-slate-900 leading-tight mb-8">
                    Bagikan Momen Spesial dengan <span class="text-emerald-600 italic">Elegan</span>
                </h1>
                <p class="text-lg md:text-xl text-slate-600 mb-10 leading-relaxed max-w-2xl mx-auto">
                    Buat undangan pernikahan digital yang memukau dalam hitungan menit. 
                    Pilih dari 50+ tema eksklusif yang siap memanjakan tamu undanganmu.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <a href="https://wa.me/6281234567890?text=Halo%20Invitaa%2C%20saya%20tertarik%20untuk%20memesan%20undangan%20digital" target="_blank" class="w-full sm:w-auto px-8 py-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-full font-semibold text-lg transition shadow-xl shadow-emerald-600/30 flex items-center justify-center gap-2 group">
                        <i class="fab fa-whatsapp text-xl"></i>
                        Pesan Sekarang
                    </a>
                    <a href="#templates" class="w-full sm:w-auto px-8 py-4 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 rounded-full font-semibold text-lg transition flex items-center justify-center gap-2">
                        <i class="fas fa-play text-emerald-600"></i>
                        Lihat Demo
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Decorative blobs -->
        <div class="absolute top-0 left-0 -ml-20 -mt-20 w-96 h-96 bg-purple-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-emerald-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>
    </section>

    <!-- Templates Section -->
    <section id="templates" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-slate-900 mb-4">Pilihan Tema Eksklusif</h2>
                <p class="text-lg text-slate-600 max-w-2xl mx-auto">Temukan desain yang sesuai dengan kepribadianmu. Dari minimalis modern hingga tradisional yang mewah.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php $count = 0; ?>
                <?php foreach($templates as $key => $template): ?>
                    <?php if($count < 9 || isset($_GET['all'])): ?>
                    <div class="group relative bg-white border border-slate-100 rounded-2xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
                        <div class="aspect-[3/4] bg-slate-100 relative overflow-hidden">
                            <?php if(isset($template['thumbnail'])): ?>
                                <img src="<?= esc($template['thumbnail']) ?>" alt="<?= esc($template['name']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center bg-slate-50 text-slate-300">
                                    <i class="fas fa-image text-4xl"></i>
                                </div>
                            <?php endif; ?>
                            
                            <?php if(isset($template['view']) && strpos($template['view'], 'parallax') !== false): ?>
                                <div class="absolute top-3 right-3 bg-blue-600 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Parallax</div>
                            <?php elseif(isset($template['view']) && strpos($template['view'], 'slider') !== false): ?>
                                <div class="absolute top-3 right-3 bg-pink-500 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Slider</div>
                            <?php endif; ?>
                            
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center gap-3">
                                <a href="/demo/romeo-juliet?template=<?= $key ?>" target="_blank" class="bg-white text-slate-900 px-5 py-2 rounded-full font-medium text-sm hover:bg-emerald-500 hover:text-white transition transform translate-y-4 group-hover:translate-y-0 duration-300">
                                    Preview
                                </a>
                            </div>
                        </div>

                        <div class="p-6">
                            <h3 class="text-xl font-bold text-slate-900 mb-1"><?= esc($template['name']) ?></h3>
                            <p class="text-sm text-slate-500 mb-4 capitalize">
                                <?= isset($template['archetype']) && $template['archetype'] !== 'custom' ? esc($template['archetype']) : 'Exclusive' ?> Series
                            </p>
                            <a href="/demo/romeo-juliet?template=<?= $key ?>" 
                                       class="block w-full mb-3 bg-white text-gray-800 border border-gray-300 py-2 rounded-lg font-semibold hover:bg-gray-50 transition text-center text-sm">
                                        Preview
                                    </a>
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-slate-400 font-medium">+ Color Variations</span>
                            </div>
                        </div>
                    </div>
                    <?php $count++; ?>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
            
            <div class="text-center mt-12">
                <?php if(!isset($_GET['all'])): ?>
                <a href="?all=1#templates" class="inline-flex items-center gap-2 text-emerald-600 font-semibold hover:text-emerald-700 transition">
                    Lihat Semua <?= count($templates) ?> Template
                    <i class="fas fa-arrow-right"></i>
                </a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-slate-900 mb-4">Fitur Premium</h2>
                <p class="text-lg text-slate-600 max-w-2xl mx-auto">Semua yang kamu butuhkan untuk undangan digital yang sempurna.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 text-center hover:-translate-y-2 transition duration-300">
                    <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center text-2xl mb-6 mx-auto">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Responsive Design</h3>
                    <p class="text-slate-600">Tampilan sempurna di semua perangkat, mulai dari smartphone hingga desktop.</p>
                </div>
                
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 text-center hover:-translate-y-2 transition duration-300">
                    <div class="w-16 h-16 bg-pink-100 text-pink-600 rounded-2xl flex items-center justify-center text-2xl mb-6 mx-auto">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">RSVP & Ucapan</h3>
                    <p class="text-slate-600">Terima konfirmasi kehadiran dan doa restu tamu secara realtime.</p>
                </div>
                
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 text-center hover:-translate-y-2 transition duration-300">
                    <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center text-2xl mb-6 mx-auto">
                        <i class="fas fa-music"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Backsound Musik</h3>
                    <p class="text-slate-600">Tambahkan lagu favoritmu untuk membangun suasana romantis.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center gap-2 mb-6">
                        <div class="w-8 h-8 bg-emerald-500 rounded flex items-center justify-center text-white font-bold">I</div>
                        <span class="text-2xl font-bold">Invitaa</span>
                    </div>
                    <p class="text-slate-400 max-w-sm mb-6">
                        Platform pembuatan undangan pernikahan digital terbaik dengan desain elegan dan fitur terlengkap.
                    </p>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center text-slate-400 hover:bg-emerald-600 hover:text-white transition"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center text-slate-400 hover:bg-emerald-600 hover:text-white transition"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-lg font-bold mb-6">Menu</h4>
                    <ul class="space-y-4 text-slate-400">
                        <li><a href="#" class="hover:text-emerald-500 transition">Fitur</a></li>
                        <li><a href="#" class="hover:text-emerald-500 transition">Harga</a></li>
                        <li><a href="#" class="hover:text-emerald-500 transition">Testimoni</a></li>
                        <li><a href="#" class="hover:text-emerald-500 transition">Blog</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-bold mb-6">Hubungi Kami</h4>
                    <ul class="space-y-4 text-slate-400">
                        <li><i class="fas fa-envelope w-6"></i> hello@invitaa.com</li>
                        <li><i class="fab fa-whatsapp w-6"></i> +62 812 3456 7890</li>
                        <li><i class="fas fa-map-marker-alt w-6"></i> Jakarta, Indonesia</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-slate-800 pt-8 text-center text-slate-500 text-sm">
                &copy; <?= date('Y') ?> Invitaa Undangan Digital. All rights reserved.
            </div>
        </div>
    </footer>

</body>
</html>
