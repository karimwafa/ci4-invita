<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Manager - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Flatpickr Date Picker -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/airbnb.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
</head>
<body class="bg-gray-100">
<div class="min-h-screen py-10">
    <div class="max-w-[95%] mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900">Dashboard Manager</h1>
                <p class="text-sm text-gray-500 mt-1">Pantau seluruh progres pengerjaan undangan.</p>
            </div>
            <form action="/logout" method="POST">
                <?= csrf_field() ?>
                <button type="submit" class="text-sm text-red-600 hover:text-red-800 font-medium bg-white border border-red-200 hover:bg-red-50 px-4 py-2 rounded-md transition shadow-sm">
                    Keluar (Logout)
                </button>
            </form>
        </div>

        <?php if(session()->getFlashdata('success')): ?>
            <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <!-- High-Level Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <!-- Total -->
            <div class="bg-white overflow-hidden shadow-sm rounded-xl p-6 border border-gray-100">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Total Pelanggan</p>
                        <p class="text-2xl font-bold text-gray-900"><?= $stats['total'] ?></p>
                    </div>
                </div>
            </div>

            <!-- Finished -->
            <div class="bg-white overflow-hidden shadow-sm rounded-xl p-6 border border-gray-100">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Selesai</p>
                        <p class="text-2xl font-bold text-gray-900"><?= $stats['finished'] ?></p>
                    </div>
                </div>
            </div>

            <!-- On Progress -->
            <div class="bg-white overflow-hidden shadow-sm rounded-xl p-6 border border-gray-100">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Sedang Dikerjakan</p>
                        <p class="text-2xl font-bold text-gray-900"><?= $stats['on_progress'] ?></p>
                    </div>
                </div>
            </div>

            <!-- Draft -->
            <div class="bg-white overflow-hidden shadow-sm rounded-xl p-6 border border-gray-100">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-gray-100 text-gray-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Draft</p>
                        <p class="text-2xl font-bold text-gray-900"><?= $stats['draft'] ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Client List -->
        <div class="bg-white shadow-sm rounded-xl border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-gray-50">
                <h3 class="text-lg font-semibold text-gray-800">Daftar Pelanggan</h3>
                <button onclick="openCreateModal()" class="bg-indigo-600 text-white px-4 py-2 rounded text-sm hover:bg-indigo-700 shadow-sm transition">
                    + Tambah Pelanggan
                </button>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Judul</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">URL</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Template</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Progress</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Link</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Deadline</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Masa Aktif</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Berakhir</th>
                            <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php 
                        helper('date');
                        foreach($weddings as $wedding): 
                            $remaining = null;
                            if(!empty($wedding['active_until'])) {
                                $remaining = (strtotime($wedding['active_until']) - time()) / 86400;
                            }
                            $templateName = ucfirst(str_replace('_', ' ', $wedding['template'] ?? 'theme_1'));
                        ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500 font-mono">#<?= $wedding['id'] ?></td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-bold text-gray-900"><?= esc($wedding['title']) ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="/<?= esc($wedding['slug']) ?>" target="_blank" class="text-sm text-indigo-600 hover:text-indigo-900 hover:underline">
                                    /<?= esc($wedding['slug']) ?>
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800 border">
                                    <?= esc($templateName) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <form action="/admin/wedding/<?= $wedding['id'] ?>/status" method="POST">
                                    <?= csrf_field() ?>
                                    <select name="status" onchange="this.form.submit()" class="text-xs rounded-full border-gray-300 py-1 pl-2 pr-6 <?= ($wedding['status'] ?? '') == 'completed' ? 'bg-green-50 text-green-800' : (($wedding['status'] ?? '') == 'active' ? 'bg-yellow-50 text-yellow-800' : 'bg-gray-50 text-gray-800') ?>">
                                        <option value="draft" <?= ($wedding['status'] ?? '') == 'draft' ? 'selected' : '' ?>>Draft</option>
                                        <option value="active" <?= ($wedding['status'] ?? '') == 'active' ? 'selected' : '' ?>>On Progress</option>
                                        <option value="completed" <?= ($wedding['status'] ?? '') == 'completed' ? 'selected' : '' ?>>Selesai</option>
                                    </select>
                                </form>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <form action="/admin/wedding/<?= $wedding['id'] ?>/toggle" method="POST">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="relative inline-flex flex-shrink-0 h-5 w-9 border-2 border-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:outline-none <?= !empty($wedding['is_active']) ? 'bg-green-500' : 'bg-gray-200' ?>">
                                            <span class="inline-block h-4 w-4 rounded-full bg-white shadow transform ring-0 transition ease-in-out duration-200 <?= !empty($wedding['is_active']) ? 'translate-x-4' : 'translate-x-0' ?>"></span>
                                        </button>
                                    </form>
                                    <span class="text-xs font-medium <?= !empty($wedding['is_active']) ? 'text-green-600' : 'text-gray-400' ?>">
                                        <?= !empty($wedding['is_active']) ? 'Online' : 'Offline' ?>
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-700 font-medium">
                                    <?= !empty($wedding['deadline']) ? date('d M Y', strtotime($wedding['deadline'])) : '-' ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if(!empty($wedding['active_until'])): ?>
                                    <div class="flex items-center gap-2">
                                        <?php if($remaining > 0): ?>
                                            <span class="px-2 py-0.5 text-[10px] font-bold rounded bg-blue-50 text-blue-700 border border-blue-100 whitespace-nowrap">
                                                Sisa <?= ceil($remaining) ?> Hari
                                            </span>
                                        <?php else: ?>
                                            <span class="px-2 py-0.5 text-[10px] font-bold rounded bg-red-50 text-red-700 border border-red-100 whitespace-nowrap">
                                                Expired
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <span class="px-2 py-0.5 text-[10px] font-bold rounded bg-gray-100 text-gray-600 border border-gray-200">Selamanya</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if(!empty($wedding['active_until'])): ?>
                                    <div class="flex items-center gap-1 text-xs text-gray-500">
                                        <span class="<?= $remaining <= 0 ? 'line-through text-gray-400' : '' ?>"><?= date('d M Y', strtotime($wedding['active_until'])) ?></span>
                                        <button onclick="openDurationModal(<?= $wedding['id'] ?>, '<?= esc($wedding['title']) ?>', '<?= date('Y-m-d', strtotime($wedding['active_until'])) ?>')" class="text-gray-400 hover:text-indigo-600 transition ml-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                        </button>
                                    </div>
                                <?php else: ?>
                                    <div class="flex items-center gap-1 text-xs text-gray-400">
                                        <span>-</span>
                                        <button onclick="openDurationModal(<?= $wedding['id'] ?>, '<?= esc($wedding['title']) ?>', '')" class="text-gray-400 hover:text-indigo-600 transition ml-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                        </button>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="/admin?wedding_id=<?= $wedding['id'] ?>" class="text-indigo-600 hover:text-indigo-900 hover:bg-indigo-50 rounded-full w-8 h-8 flex items-center justify-center transition" title="Edit Undangan">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                        </svg>
                                    </a>
                                    <form action="/admin/wedding/<?= $wedding['id'] ?>/delete" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus undangan ini?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="text-red-500 hover:text-red-700 hover:bg-red-50 rounded-full w-8 h-8 flex items-center justify-center transition" title="Hapus Undangan">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Duration Modal -->
<div id="durationModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="closeDurationModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form id="durationForm" method="POST" action="">
                <?= csrf_field() ?>
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                            <h3 class="text-lg leading-6 font-medium text-gray-900">Atur Masa Aktif Undangan</h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500 mb-4">Undangan untuk <span id="modalWeddingTitle" class="font-bold text-gray-700"></span>.</p>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Berlaku Sampai Tanggal</label>
                                <input type="text" name="active_until_date" id="activeUntilInput" class="shadow-sm block w-full sm:text-sm border-gray-300 rounded-md p-2 border cursor-pointer bg-white" placeholder="Pilih tanggal">
                                
                                <div class="mt-3 flex gap-2">
                                    <button type="button" onclick="setQuickDate(7)" class="px-2 py-1 text-xs font-medium text-blue-700 bg-blue-100 rounded hover:bg-blue-200">+1 Minggu</button>
                                    <button type="button" onclick="setQuickDate(30)" class="px-2 py-1 text-xs font-medium text-blue-700 bg-blue-100 rounded hover:bg-blue-200">+1 Bulan</button>
                                    <button type="button" onclick="setQuickDate(365)" class="px-2 py-1 text-xs font-medium text-blue-700 bg-blue-100 rounded hover:bg-blue-200">+1 Tahun</button>
                                    <button type="button" onclick="setQuickDate(null)" class="px-2 py-1 text-xs font-medium text-gray-700 bg-gray-100 rounded hover:bg-gray-200">Selamanya</button>
                                </div>
                                <p class="text-xs text-gray-400 mt-2">*Kosongkan untuk masa aktif selamanya.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 sm:ml-3 sm:w-auto sm:text-sm">Simpan</button>
                    <button type="button" onclick="closeDurationModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Create Wedding Modal -->
<div id="createModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="closeCreateModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form method="POST" action="/admin/wedding">
                <?= csrf_field() ?>
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Tambah Undangan Baru</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Judul / Pasangan</label>
                            <input type="text" name="title" placeholder="Contoh: Romeo & Juliet" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm sm:text-sm border p-2" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Target Selesai (Deadline)</label>
                            <input type="text" name="deadline" id="deadline-picker" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm sm:text-sm border p-2 cursor-pointer bg-white" placeholder="Pilih tanggal">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Slug (Link URL) - Opsional</label>
                            <div class="mt-1 flex rounded-md shadow-sm">
                                <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-50 text-gray-500 text-sm">invitaa.com/</span>
                                <input type="text" name="slug" placeholder="romeo-juliet" class="flex-1 block w-full rounded-none rounded-r-md border-gray-300 sm:text-sm border p-2">
                            </div>
                            <p class="mt-1 text-xs text-gray-400">Jika kosong, akan dibuat otomatis dari judul.</p>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 sm:ml-3 sm:w-auto sm:text-sm">Buat Undangan</button>
                    <button type="button" onclick="closeCreateModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function setQuickDate(days) {
        const input = document.getElementById('activeUntilInput');
        if (days === null) {
            input.value = '';
            return;
        }
        const date = new Date();
        date.setDate(date.getDate() + days);
        const yyyy = date.getFullYear();
        let mm = date.getMonth() + 1;
        let dd = date.getDate();
        if (dd < 10) dd = '0' + dd;
        if (mm < 10) mm = '0' + mm;
        input.value = yyyy + '-' + mm + '-' + dd;
    }

    function openDurationModal(id, title, currentDate) {
        document.getElementById('durationModal').classList.remove('hidden');
        document.getElementById('modalWeddingTitle').innerText = title;
        document.getElementById('activeUntilInput').value = currentDate || '';
        document.getElementById('durationForm').action = '/admin/wedding/' + id + '/duration';
    }

    function closeDurationModal() {
        document.getElementById('durationModal').classList.add('hidden');
    }

    function openCreateModal() {
        document.getElementById('createModal').classList.remove('hidden');
    }
    
    function closeCreateModal() {
        document.getElementById('createModal').classList.add('hidden');
    }

    // Initialize Flatpickr when modal opens
    let activeUntilPicker = null;
    let deadlinePicker = null;

    document.addEventListener('DOMContentLoaded', function() {
        // Active until picker in modal
        activeUntilPicker = flatpickr('#activeUntilInput', {
            dateFormat: 'Y-m-d',
            locale: 'id',
            allowInput: true
        });

        // Deadline picker in create modal
        deadlinePicker = flatpickr('#deadline-picker', {
            dateFormat: 'Y-m-d',
            locale: 'id',
            allowInput: true
        });
    });
</script>
</body>
</html>
