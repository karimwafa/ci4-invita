<?php if(!empty($settings['music_url'])): ?>
    <div id="audio-control" class="fixed bottom-6 right-6 z-50">
        <button id="music-btn" onclick="toggleMusic()" class="w-12 h-12 bg-white/90 backdrop-blur rounded-full shadow-lg flex items-center justify-center text-gray-800 border-2 border-gray-100 hover:scale-105 transition-transform">
            <svg id="icon-play" class="w-6 h-6 ml-1" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
            <svg id="icon-pause" class="w-6 h-6 hidden" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
        </button>
        <audio id="bg-music" loop preload="auto">
            <source src="<?= esc($settings['music_url']) ?>" type="audio/mpeg">
        </audio>
    </div>

    <script>
        const music = document.getElementById('bg-music');
        const btn = document.getElementById('music-btn');
        const iconPlay = document.getElementById('icon-play');
        const iconPause = document.getElementById('icon-pause');
        let isPlaying = false;

        function toggleMusic() {
            if (isPlaying) {
                music.pause();
                iconPlay.classList.remove('hidden');
                iconPause.classList.add('hidden');
                btn.classList.remove('animate-spin-slow');
            } else {
                music.play().then(() => {
                    iconPlay.classList.add('hidden');
                    iconPause.classList.remove('hidden');
                    btn.classList.add('animate-spin-slow');
                }).catch(e => console.log('Autoplay blocked:', e));
            }
            isPlaying = !isPlaying;
        }

        // Animasi putar pelan saat musik nyala
        const style = document.createElement('style');
        style.innerText = `
            .animate-spin-slow { animation: spin 8s linear infinite; }
            @keyframes spin { 100% { transform: rotate(360deg); } }
        `;
        document.head.appendChild(style);

        // Auto play attempt
        document.addEventListener('click', function() {
            if(!isPlaying) toggleMusic();
        }, { once: true });
    </script>
<?php endif; ?>
