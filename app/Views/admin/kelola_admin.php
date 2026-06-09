<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Admin | PPDB Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
    body{font-family:'Plus Jakarta Sans',sans-serif;background:#FAFAFA}
    @keyframes fadeUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
    .animate-fadeUp{animation:fadeUp .5s ease-out forwards}
    .card-shadow { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03); }
    </style>
</head>
<body class="text-slate-800 flex h-screen overflow-hidden">
    <?php require_once '../app/Views/admin/_sidebar.php'; adminSidebar('kelola_admin'); ?>

    <main class="flex-1 flex flex-col h-full overflow-y-auto">
        <?php adminTopbar('Kelola Admin', 'Selamat datang, Admin!'); ?>

        <div class="p-8 max-w-7xl mx-auto w-full pb-20 space-y-6">

            <?php 
            $totalAdmin = count($data['admins']);
            $adminAktif = 0;
            $adminNonaktif = 0;
            $superAdminCount = 0;
            foreach($data['admins'] as $adm) {
                if(isset($adm['is_active']) && $adm['is_active'] == 0) $adminNonaktif++;
                else $adminAktif++;
                if($adm['role'] === 'super_admin') $superAdminCount++;
            }
            $pctAktif = $totalAdmin > 0 ? round(($adminAktif / $totalAdmin) * 100) : 0;
            $pctNonaktif = $totalAdmin > 0 ? round(($adminNonaktif / $totalAdmin) * 100) : 0;
            ?>

            <?php if(isset($_GET['success'])): ?>
            <div id="alertSuccess" class="bg-emerald-50 text-emerald-700 px-4 py-3 rounded-xl border border-emerald-200 font-bold text-sm flex items-center shadow-sm animate-fadeUp justify-between relative">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-3 text-lg"></i>
                    <?php
                        $msg = 'Status berhasil diperbarui!';
                        if($_GET['success'] == 'added') $msg = 'Admin baru berhasil ditambahkan!';
                        elseif($_GET['success'] == 'deleted') $msg = 'Admin berhasil dihapus.';
                        elseif($_GET['success'] == 'password_reset') $msg = 'Password admin berhasil direset!';
                        elseif($_GET['success'] == 'role_updated') $msg = 'Pangkat admin berhasil diubah!';
                        echo $msg;
                    ?>
                </div>
                <button onclick="this.parentElement.remove(); window.history.replaceState({}, document.title, window.location.pathname);" class="text-emerald-500 hover:text-emerald-700 transition-colors">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <script>setTimeout(() => { let el = document.getElementById('alertSuccess'); if(el) { el.remove(); window.history.replaceState({}, document.title, window.location.pathname); } }, 4000);</script>
            <?php endif; ?>
            
            <?php if(isset($_GET['error'])): ?>
            <div id="alertError" class="bg-red-50 text-red-700 px-4 py-3 rounded-xl border border-red-200 font-bold text-sm flex items-center shadow-sm animate-fadeUp justify-between relative">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle mr-3 text-lg"></i>
                    <?= $_GET['error'] == 'exists' ? 'Email tersebut sudah terdaftar.' : ($_GET['error'] == 'self' ? 'Anda tidak dapat mengubah status akun Anda sendiri.' : 'Terjadi kesalahan.') ?>
                </div>
                <button onclick="this.parentElement.remove(); window.history.replaceState({}, document.title, window.location.pathname);" class="text-red-500 hover:text-red-700 transition-colors">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <script>setTimeout(() => { let el = document.getElementById('alertError'); if(el) { el.remove(); window.history.replaceState({}, document.title, window.location.pathname); } }, 4000);</script>
            <?php endif; ?>

            <!-- Informasi Section -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 card-shadow">
                <div class="flex justify-between items-start md:items-center flex-col md:flex-row mb-6">
                    <div>
                        <div class="flex items-center space-x-2 text-emerald-700 mb-1">
                            <i class="fas fa-info-circle text-lg"></i>
                            <h2 class="text-lg font-bold text-slate-800">Informasi</h2>
                        </div>
                        <p class="text-sm text-slate-500 font-medium">Kelola akun admin yang dapat mengakses sistem PPDB.</p>
                    </div>
                    <?php if($_SESSION['user_role'] === 'super_admin'): ?>
                    <button onclick="document.getElementById('modalAddAdmin').classList.remove('hidden')" class="mt-4 md:mt-0 px-4 py-2 bg-[#1B8344] hover:bg-emerald-800 text-white text-sm font-semibold rounded-lg transition-colors flex items-center space-x-2 shadow-sm">
                        <i class="fas fa-plus"></i>
                        <span>Tambah Admin</span>
                    </button>
                    <?php endif; ?>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Total Admin -->
                    <div class="border border-slate-100 rounded-xl p-4 flex items-center space-x-4 bg-white shadow-sm">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl flex-shrink-0">
                            <i class="fas fa-users"></i>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-500 mb-0.5">Total Admin</p>
                            <div class="flex items-baseline space-x-2">
                                <h3 class="text-2xl font-black text-slate-800 leading-none"><?= $totalAdmin ?></h3>
                                <span class="text-[10px] font-medium text-slate-400">Akun terdaftar</span>
                            </div>
                            <p class="text-[10px] font-bold text-emerald-600 mt-1">Aktif semua</p>
                        </div>
                    </div>
                    <!-- Admin Aktif -->
                    <div class="border border-slate-100 rounded-xl p-4 flex items-center space-x-4 bg-white shadow-sm">
                        <div class="relative w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl flex-shrink-0">
                            <i class="far fa-user-circle"></i>
                            <div class="absolute w-3 h-3 bg-blue-500 rounded-full border-2 border-white translate-x-3 translate-y-3 flex items-center justify-center text-[6px] text-white"><i class="fas fa-check"></i></div>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-500 mb-0.5">Admin Aktif</p>
                            <div class="flex items-baseline space-x-2">
                                <h3 class="text-2xl font-black text-slate-800 leading-none"><?= $adminAktif ?></h3>
                                <span class="text-[10px] font-medium text-slate-400">Akun aktif</span>
                            </div>
                            <p class="text-[10px] font-bold text-blue-600 mt-1"><?= $pctAktif ?>% aktif</p>
                        </div>
                    </div>
                    <!-- Admin Nonaktif -->
                    <div class="border border-slate-100 rounded-xl p-4 flex items-center space-x-4 bg-white shadow-sm">
                        <div class="relative w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center text-xl flex-shrink-0">
                            <i class="far fa-user"></i>
                            <div class="absolute w-3 h-3 bg-amber-400 rounded-full border-2 border-white translate-x-3 translate-y-3 flex items-center justify-center text-[6px] text-white"><i class="fas fa-times"></i></div>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-500 mb-0.5">Admin Nonaktif</p>
                            <div class="flex items-baseline space-x-2">
                                <h3 class="text-2xl font-black text-slate-800 leading-none"><?= $adminNonaktif ?></h3>
                                <span class="text-[10px] font-medium text-slate-400">Akun nonaktif</span>
                            </div>
                            <p class="text-[10px] font-bold text-amber-500 mt-1"><?= $pctNonaktif ?>% nonaktif</p>
                        </div>
                    </div>
                    <!-- Super Admin -->
                    <div class="border border-slate-100 rounded-xl p-4 flex items-center space-x-4 bg-white shadow-sm">
                        <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl flex-shrink-0">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-500 mb-0.5">Super Admin</p>
                            <div class="flex items-baseline space-x-2">
                                <h3 class="text-2xl font-black text-slate-800 leading-none"><?= $superAdminCount ?></h3>
                                <span class="text-[10px] font-medium text-slate-400">Akses penuh</span>
                            </div>
                            <p class="text-[10px] font-bold text-purple-600 mt-1">Admin utama</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Card -->
            <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden card-shadow">
                <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <h3 class="font-bold text-slate-800 text-[15px]">Daftar Akun Admin</h3>
                    <div class="flex items-center space-x-3 w-full sm:w-auto">
                        <div class="relative w-full sm:w-64">
                            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                            <input type="text" placeholder="Cari nama atau email..." class="w-full pl-9 pr-4 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 bg-slate-50">
                        </div>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50/80 text-xs text-slate-800 font-bold border-b border-slate-100">
                            <tr>
                                <th class="px-6 py-4 w-16">No</th>
                                <th class="px-6 py-4">Nama Admin</th>
                                <th class="px-6 py-4">Email</th>
                                <th class="px-6 py-4">Peran</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Didaftarkan Pada</th>
                                <?php if($_SESSION['user_role'] === 'super_admin'): ?>
                                <th class="px-6 py-4 text-center">Aksi</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php if(empty($data['admins'])): ?>
                            <tr>
                                <td colspan="8" class="px-6 py-10 text-center text-slate-400">Belum ada data admin.</td>
                            </tr>
                            <?php else: foreach($data['admins'] as $index => $admin): 
                                $isSuperAdmin = ($index == 0); // Asumsikan admin pertama adalah Super Admin
                                $avatarInitials = strtoupper(substr($admin['name'], 0, 1));
                            ?>
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4 font-medium text-slate-800"><?= $index + 1 ?></td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-slate-600 font-bold text-xs flex-shrink-0">
                                            <?= $avatarInitials ?>
                                        </div>
                                        <span class="font-bold text-slate-800"><?= htmlspecialchars($admin['name']) ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4"><?= htmlspecialchars($admin['email']) ?></td>
                                <td class="px-6 py-4">
                                    <?php if($admin['role'] == 'super_admin'): ?>
                                    <span class="inline-flex items-center space-x-1.5 px-2.5 py-1 rounded-md text-[11px] font-bold bg-purple-50 text-purple-700 border border-purple-100">
                                        <i class="fas fa-crown text-[10px]"></i>
                                        <span>Super Admin</span>
                                    </span>
                                    <?php else: ?>
                                    <span class="inline-flex items-center space-x-1.5 px-2.5 py-1 rounded-md text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-100">
                                        <i class="fas fa-user-tie text-[10px]"></i>
                                        <span>Admin PPDB</span>
                                    </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4">
                                    <?php if(!isset($admin['is_active']) || $admin['is_active'] == 1): ?>
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-100">
                                        Aktif
                                    </span>
                                    <?php else: ?>
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold bg-amber-50 text-amber-600 border border-amber-100">
                                        Nonaktif
                                    </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <?= date('d M Y, H:i', strtotime($admin['created_at'] ?? 'now')) ?>
                                </td>
                                <?php if($_SESSION['user_role'] === 'super_admin'): ?>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center space-x-2">
                                        <?php if($admin['id'] != $_SESSION['user_id']): ?>
                                        <a href="<?= base_url('admin/toggle_role/' . $admin['id']) ?>" class="w-7 h-7 rounded border border-purple-200 bg-purple-50 text-purple-600 flex items-center justify-center hover:bg-purple-100 transition-colors" title="<?= $admin['role'] == 'super_admin' ? 'Turunkan ke Admin PPDB' : 'Naikkan ke Super Admin' ?>">
                                            <i class="<?= $admin['role'] == 'super_admin' ? 'fas fa-arrow-down' : 'fas fa-arrow-up' ?> text-[11px]"></i>
                                        </a>
                                        <a href="<?= base_url('admin/toggle_admin/' . $admin['id']) ?>" class="w-7 h-7 rounded border border-emerald-200 bg-emerald-50 text-emerald-600 flex items-center justify-center hover:bg-emerald-100 transition-colors" title="Ubah Status Aktif/Nonaktif">
                                            <i class="fas fa-power-off text-[11px]"></i>
                                        </a>
                                        <button onclick="openResetModal(<?= $admin['id'] ?>, '<?= htmlspecialchars($admin['name']) ?>')" class="w-7 h-7 rounded border border-blue-200 bg-blue-50 text-blue-600 flex items-center justify-center hover:bg-blue-100 transition-colors" title="Reset Password">
                                            <i class="fas fa-key text-[11px]"></i>
                                        </button>
                                        <a href="<?= base_url('admin/delete_admin/' . $admin['id']) ?>" onclick="return confirm('Hapus akun <?= htmlspecialchars($admin['name']) ?>?')" class="w-7 h-7 rounded border border-red-200 bg-red-50 text-red-500 flex items-center justify-center hover:bg-red-100 transition-colors" title="Hapus">
                                            <i class="far fa-trash-alt text-[11px]"></i>
                                        </a>
                                        <?php else: ?>
                                        <div class="w-7 h-7 rounded border border-slate-200 bg-slate-50 text-slate-300 flex items-center justify-center cursor-not-allowed">
                                            <i class="fas fa-arrow-up text-[11px]"></i>
                                        </div>
                                        <div class="w-7 h-7 rounded border border-slate-200 bg-slate-50 text-slate-300 flex items-center justify-center cursor-not-allowed">
                                            <i class="fas fa-power-off text-[11px]"></i>
                                        </div>
                                        <div class="w-7 h-7 rounded border border-slate-200 bg-slate-50 text-slate-300 flex items-center justify-center cursor-not-allowed">
                                            <i class="fas fa-key text-[11px]"></i>
                                        </div>
                                        <div class="w-7 h-7 rounded border border-slate-200 bg-slate-50 text-slate-300 flex items-center justify-center cursor-not-allowed">
                                            <i class="far fa-trash-alt text-[11px]"></i>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <?php endif; ?>
                            </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="p-4 border-t border-slate-100 flex items-center justify-between text-sm text-slate-500">
                    <div>
                        Menampilkan 1 - <?= count($data['admins']) ?> dari <?= count($data['admins']) ?> data
                    </div>
                    <div class="flex space-x-1">
                        <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-400 hover:bg-slate-50"><i class="fas fa-chevron-left text-xs"></i></button>
                        <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-emerald-500 bg-emerald-50 text-emerald-600 font-bold">1</button>
                        <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-400 hover:bg-slate-50"><i class="fas fa-chevron-right text-xs"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal Tambah Admin -->
    <div id="modalAddAdmin" class="fixed inset-0 z-[100] hidden">
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="document.getElementById('modalAddAdmin').classList.add('hidden')"></div>
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:max-w-md w-full border border-slate-100 animate-fadeUp">
                <div class="bg-white px-6 pt-6 pb-4">
                    <div class="flex items-start justify-between border-b border-slate-100 pb-4 mb-4">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mr-3">
                                <i class="fas fa-user-plus text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-slate-800">Tambah Admin Baru</h3>
                                <p class="text-xs text-slate-500">Buat akun akses admin PPDB.</p>
                            </div>
                        </div>
                        <button type="button" onclick="document.getElementById('modalAddAdmin').classList.add('hidden')" class="text-slate-400 hover:text-slate-500 focus:outline-none">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                    
                    <form action="<?= base_url('admin/add_admin') ?>" method="POST" id="formAddAdmin">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400"><i class="fas fa-user text-sm"></i></div>
                                    <input type="text" name="name" required class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500" placeholder="Nama Admin">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Email</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400"><i class="fas fa-envelope text-sm"></i></div>
                                    <input type="email" name="email" required class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500" placeholder="admin@domain.com">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Password Sementara</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400"><i class="fas fa-lock text-sm"></i></div>
                                    <input type="password" name="password" required minlength="6" class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500" placeholder="Minimal 6 karakter">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="bg-slate-50 px-6 py-4 flex flex-row-reverse">
                    <button type="button" onclick="document.getElementById('formAddAdmin').submit()" class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-6 py-2 bg-emerald-600 text-sm font-bold text-white hover:bg-emerald-700 focus:outline-none sm:ml-3 sm:w-auto transition-colors">
                        Simpan Admin
                    </button>
                    <button type="button" onclick="document.getElementById('modalAddAdmin').classList.add('hidden')" class="mt-3 w-full inline-flex justify-center rounded-lg border border-slate-300 shadow-sm px-6 py-2 bg-white text-sm font-bold text-slate-700 hover:bg-slate-50 focus:outline-none sm:mt-0 sm:w-auto transition-colors">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Reset Password -->
    <div id="modalResetPassword" class="fixed inset-0 z-[100] hidden">
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="document.getElementById('modalResetPassword').classList.add('hidden')"></div>
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:max-w-md w-full border border-slate-100 animate-fadeUp">
                <div class="bg-white px-6 pt-6 pb-4">
                    <div class="flex items-start justify-between border-b border-slate-100 pb-4 mb-4">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mr-3">
                                <i class="fas fa-key text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-slate-800">Reset Password</h3>
                                <p class="text-xs text-slate-500" id="resetModalSubtitle">Atur ulang password admin.</p>
                            </div>
                        </div>
                        <button type="button" onclick="document.getElementById('modalResetPassword').classList.add('hidden')" class="text-slate-400 hover:text-slate-500 focus:outline-none">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                    
                    <form action="<?= base_url('admin/reset_admin') ?>" method="POST" id="formResetPassword">
                        <input type="hidden" name="admin_id" id="resetAdminId">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Password Baru</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400"><i class="fas fa-lock text-sm"></i></div>
                                    <input type="password" name="new_password" required minlength="6" class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500" placeholder="Minimal 6 karakter">
                                </div>
                                <p class="text-[10px] text-slate-500 mt-1">*Admin akan dapat masuk menggunakan password baru ini.</p>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="bg-slate-50 px-6 py-4 flex flex-row-reverse">
                    <button type="button" onclick="document.getElementById('formResetPassword').submit()" class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-6 py-2 bg-blue-600 text-sm font-bold text-white hover:bg-blue-700 focus:outline-none sm:ml-3 sm:w-auto transition-colors">
                        Reset Password
                    </button>
                    <button type="button" onclick="document.getElementById('modalResetPassword').classList.add('hidden')" class="mt-3 w-full inline-flex justify-center rounded-lg border border-slate-300 shadow-sm px-6 py-2 bg-white text-sm font-bold text-slate-700 hover:bg-slate-50 focus:outline-none sm:mt-0 sm:w-auto transition-colors">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    function openResetModal(id, name) {
        document.getElementById('resetAdminId').value = id;
        document.getElementById('resetModalSubtitle').innerText = 'Atur ulang password untuk ' + name;
        document.getElementById('modalResetPassword').classList.remove('hidden');
    }
    </script>
</body>
</html>
