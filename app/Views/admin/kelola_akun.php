<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Akun Pendaftar | Admin PPDB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #FAFAFA; }
        .card-shadow { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03); }
    </style>
</head>
<body class="text-slate-800 flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <?php require_once '../app/Views/admin/_sidebar.php'; adminSidebar('akun_siswa'); ?>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-full overflow-y-auto relative">
        <?php adminTopbar('Akun Pendaftar', 'Kelola seluruh akun calon siswa terdaftar'); ?>

        <div class="p-8 max-w-7xl mx-auto w-full pb-20 space-y-6">
            <?php if(isset($_GET['success'])): ?>
                <?php if($_GET['success'] == 'reset_pass'): ?>
                <div class="bg-emerald-50 text-emerald-600 p-4 rounded-xl text-sm font-bold border border-emerald-200 flex items-center shadow-sm">
                    <i class="fas fa-check-circle mr-3 text-lg"></i> Password berhasil direset.
                </div>
                <?php elseif($_GET['success'] == 'deleted'): ?>
                <div class="bg-emerald-50 text-emerald-600 p-4 rounded-xl text-sm font-bold border border-emerald-200 flex items-center shadow-sm">
                    <i class="fas fa-check-circle mr-3 text-lg"></i> Akun berhasil dihapus permanen.
                </div>
                <?php endif; ?>
            <?php endif; ?>

            <!-- Stat Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Total Akun -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 flex flex-col justify-between card-shadow relative overflow-hidden">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl flex-shrink-0">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="text-right">
                            <p class="text-[11px] font-semibold text-slate-500 mb-1">Total Akun</p>
                            <h3 class="text-3xl font-black text-slate-800 leading-none"><?= $data['total'] ?? 0 ?></h3>
                            <p class="text-[10px] text-slate-400 mt-1.5 font-medium">Akun Terdaftar</p>
                        </div>
                    </div>
                    <div class="text-[11px] font-bold text-emerald-600 mt-2 flex items-center">
                        <i class="fas fa-arrow-trend-up mr-1.5"></i> 100% dari sistem
                    </div>
                </div>

                <!-- Akun Aktif -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 flex flex-col justify-between card-shadow">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center text-2xl flex-shrink-0">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <div class="text-right">
                            <p class="text-[11px] font-semibold text-slate-500 mb-1">Akun Aktif</p>
                            <h3 class="text-3xl font-black text-slate-800 leading-none"><?= $data['aktif'] ?? 0 ?></h3>
                            <p class="text-[10px] text-slate-400 mt-1.5 font-medium">Akun</p>
                        </div>
                    </div>
                    <?php $pctAktif = ($data['total'] > 0) ? round(($data['aktif'] / $data['total']) * 100, 1) : 0; ?>
                    <div class="text-[11px] font-bold text-blue-500 mt-2 flex items-center">
                        <?= $pctAktif ?>% dari total akun
                    </div>
                </div>

                <!-- Akun Draft -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 flex flex-col justify-between card-shadow">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center text-2xl flex-shrink-0">
                            <i class="far fa-clock"></i>
                        </div>
                        <div class="text-right">
                            <p class="text-[11px] font-semibold text-slate-500 mb-1">Akun Draft</p>
                            <h3 class="text-3xl font-black text-slate-800 leading-none"><?= $data['draft'] ?? 0 ?></h3>
                            <p class="text-[10px] text-slate-400 mt-1.5 font-medium">Akun</p>
                        </div>
                    </div>
                    <?php $pctDraft = ($data['total'] > 0) ? round(($data['draft'] / $data['total']) * 100, 1) : 0; ?>
                    <div class="text-[11px] font-bold text-amber-500 mt-2 flex items-center">
                        <?= $pctDraft ?>% dari total akun
                    </div>
                </div>
            </div>

            <!-- Main Table Section -->
            <div class="bg-white rounded-[24px] border border-slate-100 card-shadow overflow-hidden">
                <!-- Filters Bar -->
                <div class="px-6 py-5 bg-white border-b border-slate-100 flex flex-col md:flex-row gap-4 items-center justify-between">
                    <div class="flex-1 flex flex-col sm:flex-row gap-3 w-full">
                        <!-- Search -->
                        <div class="relative w-full md:w-80">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                <i class="fas fa-search text-xs"></i>
                            </span>
                            <input type="text" id="search-input" onkeyup="filterTable()" placeholder="Cari email atau nama pendaftar..." class="block w-full pl-9 pr-4 py-2.5 border border-slate-200 rounded-lg text-sm bg-white focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 transition-colors">
                        </div>
                        
                        <!-- Status Dropdown -->
                        <div class="relative w-full sm:w-48">
                            <select id="filter-status" onchange="filterTable()" class="block w-full px-4 py-2.5 border border-slate-200 rounded-lg text-sm bg-white focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 transition-colors cursor-pointer text-slate-600 appearance-none font-medium">
                                <option value="all">Semua Status</option>
                                <option value="aktif">Aktif</option>
                                <option value="draft">Draft</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-400">
                                <i class="fas fa-chevron-down text-xs"></i>
                            </div>
                        </div>
                        
                        <!-- Sort Dropdown -->
                        <div class="relative w-full sm:w-48">
                            <select id="filter-sort" class="block w-full px-4 py-2.5 border border-slate-200 rounded-lg text-sm bg-white focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 transition-colors cursor-pointer text-slate-600 appearance-none font-medium">
                                <option value="newest">Urutkan Terbaru</option>
                                <option value="oldest">Urutkan Terlama</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-400">
                                <i class="fas fa-chevron-down text-xs"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center w-full md:w-auto">
                        <button onclick="resetFilters()" class="px-5 py-2.5 bg-white border border-emerald-200 text-emerald-600 font-bold rounded-lg text-sm hover:bg-emerald-50 transition-colors flex items-center shadow-sm w-full md:w-auto justify-center">
                            <i class="fas fa-filter mr-2 text-xs"></i> Filter
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50/80 text-xs font-bold text-slate-800 border-b border-slate-100">
                            <tr>
                                <th class="px-6 py-4 w-12 text-center">No.</th>
                                <th class="px-6 py-4">Info Akun</th>
                                <th class="px-6 py-4">Tanggal Daftar</th>
                                <th class="px-6 py-4">Status Berkas</th>
                                <th class="px-6 py-4">Terakhir Diperbarui</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php if(empty($data['akun'])): ?>
                            <tr>
                                <td colspan="6" class="text-center py-16 text-slate-400 font-bold"><i class="fas fa-inbox text-3xl mb-3 block text-slate-300"></i>Belum ada data pendaftar.</td>
                            </tr>
                            <?php else: foreach($data['akun'] as $i => $row):
                                $s = $row['status'] ?? 'belum_mendaftar';
                                $isDraft = ($s === 'belum_mendaftar' || empty($row['status']));
                                
                                $badge = ['belum_mendaftar'=>'bg-slate-100 text-blue-600','nunggu_verifikasi'=>'bg-slate-100 text-blue-600','dokumen_diterima'=>'bg-emerald-50 text-emerald-600','diterima'=>'bg-emerald-50 text-emerald-600','ditolak'=>'bg-red-50 text-red-600','perlu_revisi'=>'bg-slate-100 text-blue-600'];
                                $label = ['belum_mendaftar'=>'DRAFT','nunggu_verifikasi'=>'DRAFT','dokumen_diterima'=>'DITERIMA','diterima'=>'DITERIMA','ditolak'=>'DITOLAK','perlu_revisi'=>'DRAFT'];
                                // Di mockup: DRAFT bewarna biru dan bullet biru
                                // DITERIMA warna hijau
                                // DITOLAK warna merah
                                // Disini draft kita samakan DRAFT jika status belum di verify penuh atau masih nunggu.
                                if($s === 'diterima' || $s === 'dokumen_diterima') {
                                    $b_class = 'bg-emerald-50 text-emerald-600';
                                    $b_dot = 'bg-emerald-500';
                                    $b_text = 'DITERIMA';
                                    $status_filter = 'aktif';
                                } else if ($s === 'ditolak') {
                                    $b_class = 'bg-red-50 text-red-600';
                                    $b_dot = 'bg-red-500';
                                    $b_text = 'DITOLAK';
                                    $status_filter = 'aktif'; // krn sdh daftar
                                } else {
                                    $b_class = 'bg-blue-50 text-blue-600';
                                    $b_dot = 'bg-blue-500';
                                    $b_text = 'DRAFT';
                                    $status_filter = 'draft';
                                }
                                
                                $nama = htmlspecialchars($row['name'] ?? 'Belum Isi');
                                $avatarInitials = strtoupper(substr($nama, 0, 1));
                            ?>
                            <tr class="pendaftar-row hover:bg-slate-50/50 transition-colors" data-status="<?= $status_filter ?>" data-search="<?= strtolower($nama . ' ' . htmlspecialchars($row['email'] ?? '')) ?>">
                                <td class="px-6 py-4 text-center font-medium text-slate-800"><?= $i + 1 ?></td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 rounded-full bg-[#E5F0FF] flex items-center justify-center text-blue-600 font-bold text-sm flex-shrink-0">
                                            <?= $avatarInitials ?>
                                        </div>
                                        <div>
                                            <span class="font-bold text-slate-800 block text-[13px]"><?= $nama ?></span>
                                            <span class="text-xs text-slate-500 flex items-center mt-0.5"><i class="fas fa-envelope text-[10px] text-slate-400 mr-1.5"></i> <?= htmlspecialchars($row['email']) ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-start space-x-2">
                                        <i class="far fa-calendar-alt text-slate-400 mt-0.5"></i>
                                        <div>
                                            <span class="block text-[13px] font-semibold text-slate-700"><?= date('d M Y', strtotime($row['created_at'])) ?></span>
                                            <span class="block text-[11px] text-slate-400 font-medium"><?= date('H:i', strtotime($row['created_at'])) ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black tracking-widest <?= $b_class ?>">
                                        <span class="w-1.5 h-1.5 rounded-full <?= $b_dot ?> mr-1.5"></span>
                                        <?= $b_text ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-start space-x-2">
                                        <i class="far fa-clock text-slate-400 mt-0.5"></i>
                                        <div>
                                            <?php 
                                            $upd = $row['updated_at'] ?? $row['created_at']; 
                                            ?>
                                            <span class="block text-[13px] font-semibold text-slate-700"><?= date('d M Y', strtotime($upd)) ?></span>
                                            <span class="block text-[11px] text-slate-400 font-medium"><?= date('H:i', strtotime($upd)) ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center justify-center space-x-2">
                                        <a href="<?= base_url('admin/detail/' . $row['user_id']) ?>" title="Lihat Detail" class="px-3 py-1.5 bg-white text-emerald-600 font-bold rounded border border-emerald-200 text-[11px] hover:bg-emerald-50 transition-colors flex items-center">
                                            <i class="far fa-eye mr-1.5"></i> Lihat Detail
                                        </a>
                                        <button type="button" onclick="openResetModal('<?= $row['user_id'] ?>', '<?= htmlspecialchars($row['name']) ?>')" title="Edit Akun" class="w-7 h-7 rounded border border-amber-200 bg-white text-amber-500 flex items-center justify-center hover:bg-amber-50 transition-colors">
                                            <i class="fas fa-pen text-[10px]"></i>
                                        </button>
                                        <?php if($_SESSION['user_role'] === 'super_admin'): ?>
                                        <a href="<?= base_url('admin/delete_akun/' . $row['user_id']) ?>" onclick="return confirm('Hapus permanen akun <?= $nama ?>?')" class="w-7 h-7 rounded border border-red-200 bg-white text-red-500 flex items-center justify-center hover:bg-red-50 transition-colors">
                                            <i class="fas fa-trash text-[10px]"></i>
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination Footer -->
                <div class="px-6 py-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between text-sm text-slate-500 bg-slate-50/50 gap-4">
                    <div>
                        Menampilkan <span id="visible-count"><?= count($data['akun'] ?? []) ?></span> dari <?= count($data['akun'] ?? []) ?> akun
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="flex items-center space-x-2">
                            <select class="border border-slate-200 rounded text-xs px-2 py-1 bg-white focus:outline-none">
                                <option>10 / halaman</option>
                            </select>
                        </div>
                        <div class="flex space-x-1">
                            <button class="w-8 h-8 flex items-center justify-center rounded border border-slate-200 bg-white text-slate-400 hover:bg-slate-50"><i class="fas fa-chevron-left text-xs"></i></button>
                            <button class="w-8 h-8 flex items-center justify-center rounded border border-emerald-500 bg-emerald-50 text-emerald-600 font-bold">1</button>
                            <button class="w-8 h-8 flex items-center justify-center rounded border border-slate-200 bg-white text-slate-400 hover:bg-slate-50"><i class="fas fa-chevron-right text-xs"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal Reset Password -->
    <div id="reset-modal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm hidden items-center justify-center z-50 transition-all opacity-0">
        <div class="bg-white rounded-[24px] shadow-2xl w-full max-w-sm mx-4 transform scale-95 transition-all overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                <h3 class="font-black text-slate-800 text-sm uppercase tracking-tight"><i class="fas fa-pen text-emerald-500 mr-2"></i>Edit Password</h3>
                <button onclick="closeResetModal()" class="text-slate-400 hover:text-red-500 transition-colors"><i class="fas fa-times text-lg"></i></button>
            </div>
            <form action="<?= base_url('admin/reset_password_akun') ?>" method="POST" class="p-6">
                <input type="hidden" name="user_id" id="reset-user-id">
                
                <p class="text-xs text-slate-500 font-medium mb-4">Reset password untuk akun: <span id="reset-user-name" class="font-bold text-slate-800"></span></p>
                
                <div class="mb-6">
                    <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-2">Tulis Password Baru *</label>
                    <input type="text" name="password" required placeholder="Masukkan password baru..." class="block w-full px-4 py-3 border border-slate-200 rounded-xl text-xs bg-slate-50 focus:bg-white focus:border-emerald-500 focus:outline-none transition-colors">
                </div>
                
                <div class="flex space-x-3">
                    <button type="button" onclick="closeResetModal()" class="flex-1 py-3.5 bg-slate-100 text-slate-600 font-bold rounded-xl text-xs uppercase tracking-wider hover:bg-slate-200 transition-colors">Batal</button>
                    <button type="submit" class="flex-1 py-3.5 bg-emerald-600 text-white font-bold rounded-xl text-xs uppercase tracking-wider hover:bg-emerald-700 transition-all shadow-md shadow-emerald-200/50">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function resetFilters() {
            document.getElementById('search-input').value = '';
            document.getElementById('filter-status').value = 'all';
            filterTable();
        }

        function filterTable() {
            let input = document.getElementById('search-input').value.toLowerCase().trim();
            let statusFilter = document.getElementById('filter-status').value;
            let rows = document.querySelectorAll('.pendaftar-row');
            
            let visibleCount = 0;

            rows.forEach(row => {
                let searchData = row.getAttribute('data-search');
                let statusData = row.getAttribute('data-status');
                
                let matchSearch = searchData.includes(input);
                let matchStatus = (statusFilter === 'all' || statusData === statusFilter);

                if (matchSearch && matchStatus) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });
            
            document.getElementById('visible-count').textContent = visibleCount;
        }

        function openResetModal(userId, userName) {
            document.getElementById('reset-user-id').value = userId;
            document.getElementById('reset-user-name').textContent = userName;
            const modal = document.getElementById('reset-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                modal.children[0].classList.remove('scale-95');
                modal.children[0].classList.add('scale-100');
            }, 10);
        }

        function closeResetModal() {
            const modal = document.getElementById('reset-modal');
            modal.classList.add('opacity-0');
            modal.children[0].classList.remove('scale-100');
            modal.children[0].classList.add('scale-95');
            setTimeout(() => {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }, 300);
        }
    </script>
</body>
</html>
