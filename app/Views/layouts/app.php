<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>The Wedding of <?= isset($settings) ? esc(($settings['groom_nickname'] ?? explode(' ', $settings['groom_name'])[0]) . ' & ' . ($settings['bride_nickname'] ?? explode(' ', $settings['bride_name'])[0])) : 'Wedding' ?></title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Playfair+Display:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['"Playfair Display"', 'serif'],
                        sans: ['"Inter"', 'sans-serif'],
                    },
                    animation: {
                        'fade-in-up': 'fadeInUp 1s ease-out',
                    },
                    keyframes: {
                        fadeInUp: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                    }
                }
            }
        }
    </script>
    <style>
        .animate-on-scroll { opacity: 0; transform: translateY(30px); transition: all 1s ease-out; }
        .is-visible { opacity: 1; transform: translateY(0); }
    </style>
</head>
<body class="antialiased font-sans text-gray-800 bg-gray-50 overflow-hidden">
    <div id="global-loader" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: white; z-index: 999999; display: flex; align-items: center; justify-content: center; transition: opacity 0.5s ease-out;">
        <div style="text-align: center;">
            <div style="width: 50px; height: 50px; border: 5px solid #e0e7ff; border-top: 5px solid #4f46e5; border-radius: 50%; animation: spin 1s linear infinite; margin: 0 auto;"></div>
            <h3 style="margin-top: 15px; font-family: sans-serif; font-weight: bold; color: #1f2937;">Memuat Halaman...</h3>
        </div>
    </div>
    <style>
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    </style>

    <div id="app-content" style="opacity: 0; transition: opacity 0.5s ease-in;">
        <?= $this->renderSection('content') ?>
    </div>

    <script>
        window.addEventListener('load', function() {
            const loader = document.getElementById('global-loader');
            const content = document.getElementById('app-content');
            const body = document.body;
            loader.style.opacity = '0';
            content.style.opacity = '1';
            setTimeout(() => {
                loader.style.display = 'none';
                body.classList.remove('overflow-hidden');
            }, 500);
        });
    </script>
</body>
</html>
