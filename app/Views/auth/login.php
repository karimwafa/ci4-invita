<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - The Wedding</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body class="bg-stone-100 flex items-center justify-center min-h-screen font-['Montserrat']">
    <div class="bg-white p-8 rounded-lg shadow-xl w-full max-w-md border border-stone-200">
        <div class="text-center mb-8">
            <h1 class="font-['Cormorant_Garamond'] text-3xl font-semibold text-stone-800">Admin Login</h1>
            <p class="text-sm text-stone-500 mt-2">Silakan masuk untuk mengelola undangan.</p>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="bg-red-50 text-red-600 p-3 rounded mb-4 text-sm border border-red-100">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form action="/login" method="POST" class="space-y-6">
            <?= csrf_field() ?>
            <div>
                <label for="username" class="block text-sm font-medium text-stone-700">Username</label>
                <input type="text" name="username" id="username" value="<?= old('username') ?>" required autofocus
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-stone-500 focus:ring-stone-500 sm:text-sm border p-2">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-stone-700">Password</label>
                <input type="password" name="password" id="password" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-stone-500 focus:ring-stone-500 sm:text-sm border p-2">
            </div>

            <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-stone-800 hover:bg-stone-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-stone-500 transition">
                Masuk
            </button>
        </form>
        
        <div class="mt-6 text-center">
            <a href="/" class="text-xs text-stone-500 hover:text-stone-800 underline">Kembali ke Undangan</a>
        </div>
    </div>
</body>
</html>
