<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal & Presensi Tes | Admin PPDB</title>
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
    <?php require_once '../app/Views/admin/_sidebar.php'; adminSidebar('jadwal_tes'); ?>

    <main class="flex-1 flex flex-col h-full overflow-y-auto relative">
        <?php adminTopbar('Jadwal & Presensi Tes Baca dan Tulis', 'Kelola jadwal ujian dan data kehadiran calon siswa'); ?>

        <div class="p-8 max-w-[1400px] mx-auto w-full pb-20 space-y-6">
            
            <!-- 4 Stat Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Total Jadwal -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 flex flex-col justify-between card-shadow relative overflow-hidden">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl flex-shrink-0">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="text-right">
                            <p class="text-[11px] font-semibold text-slate-500 mb-1">Total Jadwal</p>
                            <h3 class="text-3xl font-black text-slate-800 leading-none"><?= $data['total_jadwal'] ?? 0 ?></h3>
                            <p class="text-[10px] text-slate-400 mt-1.5 font-medium">Jadwal</p>
                        </div>
                    </div>
                    <div class="text-[11px] font-bold text-emerald-600 mt-2">
                        <?= $data['total_jadwal'] ?> akan berlangsung
                    </div>
                </div>

                <!-- Total Peserta -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 flex flex-col justify-between card-shadow">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center text-xl flex-shrink-0">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="text-right">
                            <p class="text-[11px] font-semibold text-slate-500 mb-1">Total Peserta</p>
                            <h3 class="text-3xl font-black text-slate-800 leading-none"><?= $data['total_peserta'] ?? 0 ?></h3>
                            <p class="text-[10px] text-slate-400 mt-1.5 font-medium">Peserta</p>
                        </div>
                    </div>
                    <div class="text-[11px] font-bold text-blue-500 mt-2">
                        100% dari pendaftar
                    </div>
                </div>

                <!-- Sudah Tes -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 flex flex-col justify-between card-shadow">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center text-xl flex-shrink-0">
                            <i class="far fa-check-circle"></i>
                        </div>
                        <div class="text-right">
                            <p class="text-[11px] font-semibold text-slate-500 mb-1">Sudah Tes</p>
                            <h3 class="text-3xl font-black text-slate-800 leading-none"><?= $data['sudah_tes'] ?? 0 ?></h3>
                            <p class="text-[10px] text-slate-400 mt-1.5 font-medium">Peserta</p>
                        </div>
                    </div>
                    <?php $pctSudah = $data['total_peserta'] > 0 ? round(($data['sudah_tes'] / $data['total_peserta']) * 100, 1) : 0; ?>
                    <div class="text-[11px] font-bold text-amber-500 mt-2">
                        <?= $pctSudah ?>% dari total peserta
                    </div>
                </div>

                <!-- Belum Tes -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 flex flex-col justify-between card-shadow">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-500 flex items-center justify-center text-xl flex-shrink-0">
                            <i class="fas fa-user-times"></i>
                        </div>
                        <div class="text-right">
                            <p class="text-[11px] font-semibold text-slate-500 mb-1">Belum Tes</p>
                            <h3 class="text-3xl font-black text-slate-800 leading-none"><?= $data['belum_tes'] ?? 0 ?></h3>
                            <p class="text-[10px] text-slate-400 mt-1.5 font-medium">Peserta</p>
                        </div>
                    </div>
                    <?php $pctBelum = $data['total_peserta'] > 0 ? round(($data['belum_tes'] / $data['total_peserta']) * 100, 1) : 0; ?>
                    <div class="text-[11px] font-bold text-purple-500 mt-2">
                        <?= $pctBelum ?>% dari total peserta
                    </div>
                </div>
            </div>

            <!-- Table Section -->
            <div class="bg-white rounded-[24px] border border-slate-100 card-shadow overflow-hidden">
                
                <!-- Filter Bar -->
                <form method="GET" action="<?= base_url('admin/jadwalTes') ?>" class="px-6 py-5 bg-white border-b border-slate-100 flex flex-col md:flex-row gap-4 items-center justify-between">
                    <div class="flex-1 flex flex-col sm:flex-row gap-3 w-full">
                        <!-- Search -->
                        <div class="relative w-full md:w-80">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                <i class="fas fa-search text-xs"></i>
                            </span>
                            <input type="text" id="search-input" onkeyup="filterTable()" placeholder="Cari nama siswa / ID pendaftaran..." class="block w-full pl-9 pr-4 py-2.5 border border-slate-200 rounded-lg text-sm bg-white focus:border-emerald-500 focus:outline-none transition-colors">
                        </div>
                        
                        <!-- Status Dropdown (JS filter) -->
                        <div class="relative w-full sm:w-48">
                            <select id="filter-status" onchange="filterTable()" class="block w-full px-4 py-2.5 border border-slate-200 rounded-lg text-sm bg-white focus:border-emerald-500 focus:outline-none transition-colors cursor-pointer text-slate-600 appearance-none font-medium">
                                <option value="all">Semua Status</option>
                                <option value="menunggu">Menunggu</option>
                                <option value="hadir">Hadir</option>
                                <option value="tidak_hadir">Tidak Hadir</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-400">
                                <i class="fas fa-chevron-down text-xs"></i>
                            </div>
                        </div>

                        <!-- Date Picker (PHP filter) -->
                        <div class="relative w-full sm:w-48">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-slate-400">
                                <i class="far fa-calendar-alt text-sm"></i>
                            </div>
                            <input type="date" name="tanggal" value="<?= htmlspecialchars($filter_tanggal ?? '') ?>" class="block w-full px-4 py-2.5 border border-slate-200 rounded-lg text-sm bg-white focus:border-emerald-500 focus:outline-none transition-colors text-slate-600 font-medium">
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-2 w-full md:w-auto">
                        <button type="submit" class="px-5 py-2.5 bg-[#1B8344] hover:bg-emerald-800 text-white font-bold rounded-lg text-sm transition-colors flex items-center shadow-sm w-full md:w-auto justify-center">
                            <i class="fas fa-filter mr-2 text-xs"></i> Filter
                        </button>
                        <?php if($filter_tanggal): ?>
                            <a href="<?= base_url('admin/jadwalTes') ?>" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold rounded-lg text-sm transition-colors flex items-center shadow-sm justify-center">
                                Reset
                            </a>
                        <?php endif; ?>
                    </div>
                </form>

                <div class="px-6 py-4 border-b border-slate-100">
                    <h3 class="font-black text-slate-800 text-base">Daftar Jadwal Tes</h3>
                </div>

                <!-- Table Content -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50 border-b border-slate-100">
                            <tr>
                                <th class="py-3 px-6 text-xs font-black text-slate-500 uppercase tracking-wider w-12 text-center">No.</th>
                                <th class="py-3 px-6 text-xs font-black text-slate-500 uppercase tracking-wider">Peserta</th>
                                <th class="py-3 px-6 text-xs font-black text-slate-500 uppercase tracking-wider">ID Pendaftaran</th>
                                <th class="py-3 px-6 text-xs font-black text-slate-500 uppercase tracking-wider">Jadwal Tes</th>
                                <th class="py-3 px-6 text-xs font-black text-slate-500 uppercase tracking-wider">Kontak (WA)</th>
                                <th class="py-3 px-6 text-xs font-black text-slate-500 uppercase tracking-wider text-center">Kehadiran</th>
                                <th class="py-3 px-6 text-xs font-black text-slate-500 uppercase tracking-wider text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100" id="table-body">
                            <?php if(empty($data['jadwal'])): ?>
                            <tr>
                                <td colspan="7" class="text-center py-16 text-slate-400 font-bold"><i class="fas fa-inbox text-3xl mb-3 block text-slate-300"></i>Belum ada jadwal tes.</td>
                            </tr>
                            <?php else: foreach($data['jadwal'] as $i => $j): 
                                $nama = htmlspecialchars($j['nama']);
                                $idReg = '#' . str_pad($j['id'], 4, '0', STR_PAD_LEFT);
                                $jk = $j['jenis_kelamin'] ?? null;
                                $gender = $jk === 'L' ? 'Laki-laki' : ($jk === 'P' ? 'Perempuan' : 'Belum Diisi');
                                $avatarInitials = strtoupper(substr($nama, 0, 1));
                                
                                $absensi = $j['absensi_tes'] ?? 'menunggu';
                                if($absensi == 'hadir') {
                                    $badge = 'bg-emerald-50 text-emerald-600 border border-emerald-100';
                                    $label = 'Hadir';
                                } else if($absensi == 'tidak_hadir') {
                                    $badge = 'bg-red-50 text-red-600 border border-red-100';
                                    $label = 'Tidak Hadir';
                                } else {
                                    $badge = 'bg-amber-50 text-amber-600 border border-amber-100';
                                    $label = 'Belum Tes';
                                }
                            ?>
                            <tr class="peserta-row hover:bg-slate-50/50 transition-colors" data-status="<?= $absensi ?>" data-search="<?= strtolower($nama . ' ' . $idReg) ?>">
                                <td class="px-6 py-4 text-center font-medium text-slate-800"><?= $i + 1 ?></td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 rounded-full bg-[#E5F0FF] flex items-center justify-center text-blue-600 font-bold text-sm flex-shrink-0">
                                            <?= $avatarInitials ?>
                                        </div>
                                        <div>
                                            <span class="font-bold text-slate-800 block text-[13px]"><?= $nama ?></span>
                                            <span class="text-[11px] text-slate-500"><?= $gender ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-semibold text-slate-600 text-xs">
                                    <?= $idReg ?>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center max-w-[180px]">
                                        <!-- Keep it as datetime-local so they can set date and time -->
                                        <input type="datetime-local" value="<?= $j['jadwal_tes'] ? date('Y-m-d\TH:i', strtotime($j['jadwal_tes'])) : '' ?>" onchange="updateJadwalDate(this, <?= $j['id'] ?>)" class="bg-transparent border border-slate-200 text-xs rounded-lg focus:ring-emerald-500 focus:border-emerald-500 block w-full p-1.5 outline-none font-bold text-slate-700 <?= empty($j['jadwal_tes']) ? 'border-amber-300 ring-1 ring-amber-100' : '' ?>" <?= empty($j['jadwal_tes']) ? 'title="Jadwal belum diatur"' : '' ?>>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <?php if(!empty($j['no_hp'])): ?>
                                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $j['no_hp']) ?>" target="_blank" class="inline-flex items-center text-emerald-600 hover:text-emerald-700 font-semibold transition-colors text-xs">
                                            <i class="fab fa-whatsapp text-sm mr-1.5"></i> <?= htmlspecialchars($j['no_hp']) ?>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-slate-400 italic text-xs">Tidak ada</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    <span id="badge-<?= $j['id'] ?>" class="inline-flex items-center justify-center px-3 py-1 rounded text-[11px] font-bold <?= $badge ?>">
                                        <?= $label ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <!-- Aksi Dropdown -->
                                    <select onchange="updateAbsensi(this, <?= $j['id'] ?>)" class="bg-white border border-slate-200 text-[11px] rounded-lg focus:ring-emerald-500 focus:border-emerald-500 block w-[110px] p-1.5 outline-none font-bold text-slate-600 shadow-sm cursor-pointer mx-auto">
                                        <option value="menunggu" <?= $absensi == 'menunggu' ? 'selected' : '' ?>>Menunggu</option>
                                        <option value="hadir" <?= $absensi == 'hadir' ? 'selected' : '' ?>>Hadir</option>
                                        <option value="tidak_hadir" <?= $absensi == 'tidak_hadir' ? 'selected' : '' ?>>Tidak Hadir</option>
                                    </select>
                                </td>
                            </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Footer -->
                <div class="px-6 py-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between text-sm text-slate-500 bg-slate-50/50 gap-4">
                    <div>
                        Menampilkan <span id="visible-count"><?= count($data['jadwal'] ?? []) ?></span> dari <?= count($data['jadwal'] ?? []) ?> data
                    </div>
                </div>

            </div>
        </div>
    </main>

    <!-- Toast Notification -->
    <div id="toast" class="fixed bottom-5 right-5 transform translate-y-20 opacity-0 transition-all duration-300 z-50 flex items-center w-full max-w-xs p-4 text-slate-500 bg-white rounded-2xl shadow-xl border border-slate-100" role="alert">
        <div id="toast-icon" class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 rounded-lg bg-emerald-100 text-emerald-600">
            <i class="fas fa-check"></i>
        </div>
        <div id="toast-message" class="ml-3 text-sm font-bold text-slate-800 tracking-tight">Status diperbarui.</div>
    </div>

    <script>
    function filterTable() {
        let input = document.getElementById('search-input').value.toLowerCase().trim();
        let statusFilter = document.getElementById('filter-status').value;
        let rows = document.querySelectorAll('.peserta-row');
        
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

    function showToast(message, type = 'success') {
        const toast = document.getElementById('toast');
        const toastMessage = document.getElementById('toast-message');
        const toastIcon = document.getElementById('toast-icon');
        
        toastMessage.textContent = message;
        
        if (type === 'success') {
            toastIcon.className = 'inline-flex items-center justify-center flex-shrink-0 w-8 h-8 rounded-lg bg-emerald-100 text-emerald-600';
            toastIcon.innerHTML = '<i class="fas fa-check"></i>';
        } else {
            toastIcon.className = 'inline-flex items-center justify-center flex-shrink-0 w-8 h-8 rounded-lg bg-red-100 text-red-500';
            toastIcon.innerHTML = '<i class="fas fa-times"></i>';
        }
        
        toast.classList.remove('translate-y-20', 'opacity-0');
        setTimeout(() => toast.classList.add('translate-y-20', 'opacity-0'), 3000);
    }

    function updateJadwalDate(inputElement, id) {
        const tanggal = inputElement.value;
        if(tanggal) {
            inputElement.classList.remove('border-amber-300', 'ring-1', 'ring-amber-100');
        } else {
            inputElement.classList.add('border-amber-300', 'ring-1', 'ring-amber-100');
        }
        
        fetch('<?= base_url("admin/update_jadwal_date") ?>', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `id=${id}&tanggal=${tanggal}`
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) showToast('Jadwal tes berhasil diperbarui.', 'success');
            else showToast(data.message || 'Gagal mengubah jadwal', 'error');
        });
    }

    function updateAbsensi(selectElement, id) {
        const status = selectElement.value;
        
        // Update DOM badge directly
        const badge = document.getElementById('badge-' + id);
        const row = badge.closest('.peserta-row');
        row.setAttribute('data-status', status); // update filter attribute

        if(status === 'hadir') {
            badge.className = 'inline-flex items-center justify-center px-3 py-1 rounded text-[11px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-100';
            badge.textContent = 'Hadir';
        } else if(status === 'tidak_hadir') {
            badge.className = 'inline-flex items-center justify-center px-3 py-1 rounded text-[11px] font-bold bg-red-50 text-red-600 border border-red-100';
            badge.textContent = 'Tidak Hadir';
        } else {
            badge.className = 'inline-flex items-center justify-center px-3 py-1 rounded text-[11px] font-bold bg-amber-50 text-amber-600 border border-amber-100';
            badge.textContent = 'Belum Tes';
        }

        const formData = new FormData();
        formData.append('id', id);
        formData.append('status', status);

        fetch('<?= base_url("admin/update_absensi") ?>', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showToast('Kehadiran tes berhasil diperbarui!', 'success');
                // Re-run filter if needed
                if(document.getElementById('filter-status').value !== 'all') {
                    filterTable();
                }
            } else {
                showToast('Gagal memperbarui kehadiran.', 'error');
            }
        });
    }
    </script>
</body>
</html>
