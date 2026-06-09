<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Pendaftar | Admin PPDB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
    body{font-family:'Plus Jakarta Sans',sans-serif;background:#FAFAFA}
    .card-shadow { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03); }
    </style>
</head>
<body class="text-slate-800 flex h-screen overflow-hidden">
    <!-- Admin Sidebar -->
    <?php require_once '../app/Views/admin/_sidebar.php'; adminSidebar('pendaftar'); ?>

    <main class="flex-1 flex flex-col h-full overflow-y-auto">
        <?php adminTopbar('Verifikasi Pendaftar', 'Validasi dokumen dan penentuan status kelulusan siswa'); ?>

        <div class="p-8 max-w-7xl mx-auto w-full pb-20 space-y-6">
            <?php if(isset($_GET['success'])): ?>
                <?php if($_GET['success'] == 'reset_pass'): ?>
                <div class="bg-emerald-50 text-emerald-600 p-4 rounded-xl text-sm font-bold mb-6 border border-emerald-200 flex items-center shadow-sm">
                    <i class="fas fa-check-circle mr-3 text-lg"></i>
                    Password berhasil direset menjadi "123456".
                </div>
                <?php elseif($_GET['success'] == 'deleted'): ?>
                <div class="bg-emerald-50 text-emerald-600 p-4 rounded-xl text-sm font-bold mb-6 border border-emerald-200 flex items-center shadow-sm">
                    <i class="fas fa-check-circle mr-3 text-lg"></i>
                    Akun pendaftar berhasil dihapus permanen.
                </div>
                <?php endif; ?>
            <?php endif; ?>

            <!-- 5 Stat Cards -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                <!-- Total -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center space-x-4 card-shadow">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl flex-shrink-0">
                        <i class="fas fa-user-friends"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-medium text-slate-500 mb-0.5">Total Pendaftar</p>
                        <h3 class="text-2xl font-black text-slate-800 leading-none"><?= $data['total'] ?? 0 ?></h3>
                        <p class="text-[10px] text-slate-400 mt-1 font-medium">Siswa</p>
                    </div>
                </div>
                <!-- Menunggu -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center space-x-4 card-shadow">
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center text-xl flex-shrink-0">
                        <i class="far fa-clock"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-medium text-slate-500 mb-0.5">Menunggu Verifikasi</p>
                        <h3 class="text-2xl font-black text-slate-800 leading-none"><?= $data['menunggu'] ?? 0 ?></h3>
                        <p class="text-[10px] text-slate-400 mt-1 font-medium">Siswa</p>
                    </div>
                </div>
                <!-- Diterima -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center space-x-4 card-shadow">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl flex-shrink-0">
                        <i class="far fa-check-circle"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-medium text-slate-500 mb-0.5">Diterima</p>
                        <h3 class="text-2xl font-black text-slate-800 leading-none"><?= $data['diterima'] ?? 0 ?></h3>
                        <p class="text-[10px] text-slate-400 mt-1 font-medium">Siswa</p>
                    </div>
                </div>
                <!-- Ditolak -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center space-x-4 card-shadow">
                    <div class="w-12 h-12 rounded-xl bg-red-50 text-red-500 flex items-center justify-center text-xl flex-shrink-0">
                        <i class="far fa-times-circle"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-medium text-slate-500 mb-0.5">Ditolak</p>
                        <h3 class="text-2xl font-black text-slate-800 leading-none"><?= $data['ditolak'] ?? 0 ?></h3>
                        <p class="text-[10px] text-slate-400 mt-1 font-medium">Siswa</p>
                    </div>
                </div>
                <!-- Perlu Diperbaiki -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center space-x-4 card-shadow">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center text-xl flex-shrink-0">
                        <i class="far fa-file-alt"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-medium text-slate-500 mb-0.5">Perlu Diperbaiki</p>
                        <h3 class="text-2xl font-black text-slate-800 leading-none"><?= $data['perlu_revisi'] ?? 0 ?></h3>
                        <p class="text-[10px] text-slate-400 mt-1 font-medium">Siswa</p>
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
                            <input type="text" id="search-input" onkeyup="filterTable()" placeholder="Cari nama siswa / email / no. HP..." class="block w-full pl-9 pr-4 py-2 border border-slate-200 rounded-lg text-sm bg-white focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 transition-colors">
                        </div>
                        
                        <!-- Status Dropdown -->
                        <div class="relative w-full sm:w-48">
                            <select id="filter-status" onchange="filterTable()" class="block w-full px-4 py-2 border border-slate-200 rounded-lg text-sm bg-white focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 transition-colors cursor-pointer text-slate-600 appearance-none">
                                <option value="all">Semua Status</option>
                                <option value="nunggu_verifikasi">Menunggu</option>
                                <option value="dokumen_diterima">Berkas Valid</option>
                                <option value="diterima">Diterima</option>
                                <option value="perlu_revisi">Perlu Diperbaiki</option>
                                <option value="ditolak">Ditolak</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none text-slate-400">
                                <i class="fas fa-chevron-down text-xs"></i>
                            </div>
                        </div>
                    </div>
                    

                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50/80 text-xs font-bold text-slate-800 border-b border-slate-100">
                            <tr>
                                <th class="px-6 py-4 w-12 text-center">No.</th>
                                <th class="px-6 py-4">No. Pendaftaran</th>
                                <th class="px-6 py-4">Nama Siswa</th>
                                <th class="px-6 py-4">Email</th>
                                <th class="px-6 py-4">No. HP</th>
                                <th class="px-6 py-4">Tanggal Daftar</th>
                                <th class="px-6 py-4 text-center">Status</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php if(empty($data['pendaftar'])): ?>
                            <tr>
                                <td colspan="8" class="text-center py-16 text-slate-400 font-bold"><i class="fas fa-inbox text-3xl mb-3 block text-slate-300"></i>Belum ada data pendaftar.</td>
                            </tr>
                            <?php else: foreach($data['pendaftar'] as $i => $row):
                                $s = $row['status'];
                                $badge = ['belum_mendaftar'=>'bg-slate-100 text-slate-600','nunggu_verifikasi'=>'bg-amber-50 text-amber-600','dokumen_diterima'=>'bg-teal-50 text-teal-600','diterima'=>'bg-emerald-50 text-emerald-600','ditolak'=>'bg-red-50 text-red-600','perlu_revisi'=>'bg-blue-50 text-blue-600'];
                                $label = ['belum_mendaftar'=>'Draft','nunggu_verifikasi'=>'Menunggu','dokumen_diterima'=>'Berkas Valid','diterima'=>'Diterima','ditolak'=>'Ditolak','perlu_revisi'=>'Perlu Diperbaiki'];
                                
                                $nama = htmlspecialchars($row['nama'] ?? 'Belum Isi');
                                $avatarInitials = strtoupper(substr($nama, 0, 1));
                                $noPendaftaran = 'PSB' . date('ym', strtotime($row['created_at'])) . sprintf("%03d", $row['id']);
                            ?>
                            <tr class="pendaftar-row hover:bg-slate-50/50 transition-colors" data-status="<?= $s ?>" data-search="<?= strtolower($nama . ' ' . htmlspecialchars($row['email'] ?? '') . ' ' . htmlspecialchars($row['no_hp'] ?? '') . ' ' . $noPendaftaran) ?>">
                                <td class="px-6 py-4 text-center font-medium text-slate-800"><?= $i + 1 ?></td>
                                <td class="px-6 py-4 font-bold text-slate-700"><?= $noPendaftaran ?></td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-slate-600 font-bold text-xs flex-shrink-0">
                                            <?= $avatarInitials ?>
                                        </div>
                                        <div>
                                            <span class="font-bold text-slate-800 block"><?= $nama ?></span>
                                            <?php
                                                $jk = $row['jenis_kelamin'] ?? null;
                                                $genderText = $jk === 'L' ? 'Laki-laki' : ($jk === 'P' ? 'Perempuan' : 'Belum Diisi');
                                            ?>
                                            <span class="text-[10px] text-slate-400"><?= $genderText ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4"><?= htmlspecialchars($row['email']) ?></td>
                                <td class="px-6 py-4"><?= htmlspecialchars($row['no_hp'] ?? '-') ?></td>
                                <td class="px-6 py-4 text-xs">
                                    <?= date('d M Y', strtotime($row['created_at'])) ?>
                                    <span class="block text-[10px] text-slate-400 mt-0.5"><?= date('H:i', strtotime($row['created_at'])) ?></span>
                                </td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    <span class="inline-block px-3 py-1 rounded-md text-[11px] font-bold <?= $badge[$s] ?? '' ?>">
                                        <?= $label[$s] ?? $s ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center justify-center space-x-2">
                                        <a href="<?= base_url('admin/detail/' . $row['id']) ?>" title="Verifikasi Data" class="px-3 py-1.5 bg-white text-emerald-600 font-bold rounded border border-emerald-200 text-xs hover:bg-emerald-50 transition-colors flex items-center">
                                            <i class="fas fa-search mr-1.5"></i> Periksa Data
                                        </a>
                                        <?php if($_SESSION['user_role'] === 'super_admin'): ?>
                                        <a href="<?= base_url('admin/delete_pendaftar/' . $row['id']) ?>" onclick="return confirm('Hapus permanen data <?= $nama ?>?')" class="w-7 h-7 rounded border border-slate-200 bg-white text-slate-400 flex items-center justify-center hover:bg-red-50 hover:text-red-500 hover:border-red-200 transition-colors">
                                            <i class="fas fa-ellipsis-v text-xs"></i>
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
                <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-between text-sm text-slate-500 bg-slate-50/50">
                    <div>
                        Menampilkan <span id="visible-count"><?= count($data['pendaftar'] ?? []) ?></span> dari <?= count($data['pendaftar'] ?? []) ?> data
                    </div>
                    <div class="flex space-x-1">
                        <button class="w-8 h-8 flex items-center justify-center rounded border border-slate-200 bg-white text-slate-400 hover:bg-slate-50"><i class="fas fa-chevron-left text-xs"></i></button>
                        <button class="w-8 h-8 flex items-center justify-center rounded border border-emerald-500 bg-emerald-50 text-emerald-600 font-bold">1</button>
                        <button class="w-8 h-8 flex items-center justify-center rounded border border-slate-200 bg-white text-slate-400 hover:bg-slate-50"><i class="fas fa-chevron-right text-xs"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
    // Inisialisasi Filter berdasarkan URL (Bila ada param ?status=)
    document.addEventListener('DOMContentLoaded', () => {
        const urlParams = new URLSearchParams(window.location.search);
        const statusParam = urlParams.get('status');
        
        if (statusParam) {
            const statusSelect = document.getElementById('filter-status');
            // Cek apakah option dengan value tersebut ada
            if (Array.from(statusSelect.options).some(opt => opt.value === statusParam)) {
                statusSelect.value = statusParam;
            }
        }
        filterTable(); // Jalankan filter pada saat load
    });

    function resetFilters() {
        document.getElementById('search-input').value = '';
        document.getElementById('filter-status').value = 'all';
        // Hilangkan URL param tanpa mereload halaman
        window.history.replaceState({}, document.title, window.location.pathname);
        filterTable();
    }

    // Live Search & Filter Status
    function filterTable() {
        const searchInput = document.getElementById('search-input');
        const filterStatus = document.getElementById('filter-status');
        const rows = document.querySelectorAll('.pendaftar-row');
        
        const searchVal = searchInput.value.toLowerCase().trim();
        const statusVal = filterStatus.value;
        
        let visibleCount = 0;

        rows.forEach(row => {
            const rowStatus = row.getAttribute('data-status');
            const rowSearch = row.getAttribute('data-search');
            
            const matchesStatus = (statusVal === 'all' || rowStatus === statusVal || (statusVal === 'diterima' && rowStatus === 'dokumen_diterima')); 
            // Note: Pada desain hanya ada "Diterima" dan "Berkas Valid" (dokumen_diterima). Di kode ini saya pisahkan 'dokumen_diterima' dan 'diterima' untuk amannya. 
            // Jika memilih dokumen_diterima akan menampilkan Berkas Valid.
            
            const matchesSearch = (rowSearch.includes(searchVal));
            
            if ((statusVal === 'all' || rowStatus === statusVal) && matchesSearch) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });
        
        // Update Counter
        document.getElementById('visible-count').textContent = visibleCount;
    }
    </script>
</body></html>
