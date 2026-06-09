<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan | Admin PPDB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #FAFAFA; }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeUp { animation: fadeUp 0.5s ease-out forwards; }
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
    </style>
</head>
<body class="text-slate-800 flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <?php require_once '../app/Views/admin/_sidebar.php'; adminSidebar('laporan'); ?>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-full overflow-y-auto">
        <?php adminTopbar('Laporan', 'Export data kelulusan dan absensi siswa'); ?>

        <div class="p-8 max-w-[1400px] mx-auto w-full pb-20 space-y-6">
            
            <?php 
                $total = $data['total_pendaftar'] ?? 0;
                $pct_diterima = $total > 0 ? round(($data['diterima'] / $total) * 100, 1) : 0;
                $pct_ditolak = $total > 0 ? round(($data['ditolak'] / $total) * 100, 1) : 0;
                $pct_perbaikan = $total > 0 ? round(($data['perlu_diperbaiki'] / $total) * 100, 1) : 0;
            ?>

            <!-- Top Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 animate-fadeUp">
                <!-- Total Pendaftar -->
                <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-[0_2px_10px_rgba(0,0,0,0.02)] flex items-start space-x-4">
                    <div class="w-14 h-14 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600 text-2xl flex-shrink-0">
                        <i class="fas fa-users"></i>
                    </div>
                    <div>
                        <p class="text-[13px] text-slate-500 font-bold mb-1">Total Pendaftar</p>
                        <h3 class="text-3xl font-black text-slate-800 tracking-tight"><?= $total ?> <span class="text-sm font-bold text-slate-400 tracking-normal">Siswa</span></h3>
                        <p class="text-xs font-bold text-emerald-500 mt-2"><i class="fas fa-arrow-up right"></i> Seluruh pendaftar</p>
                    </div>
                </div>

                <!-- Diterima -->
                <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-[0_2px_10px_rgba(0,0,0,0.02)] flex items-start space-x-4">
                    <div class="w-14 h-14 bg-amber-50 rounded-xl flex items-center justify-center text-amber-500 text-2xl flex-shrink-0">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div>
                        <p class="text-[13px] text-slate-500 font-bold mb-1">Diterima</p>
                        <h3 class="text-3xl font-black text-slate-800 tracking-tight"><?= $data['diterima'] ?> <span class="text-sm font-bold text-slate-400 tracking-normal">Siswa</span></h3>
                        <p class="text-xs font-bold text-emerald-600 mt-2"><?= $pct_diterima ?>% dari total pendaftar</p>
                    </div>
                </div>

                <!-- Ditolak -->
                <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-[0_2px_10px_rgba(0,0,0,0.02)] flex items-start space-x-4">
                    <div class="w-14 h-14 bg-red-50 rounded-xl flex items-center justify-center text-red-500 text-2xl flex-shrink-0">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <div>
                        <p class="text-[13px] text-slate-500 font-bold mb-1">Ditolak</p>
                        <h3 class="text-3xl font-black text-slate-800 tracking-tight"><?= $data['ditolak'] ?> <span class="text-sm font-bold text-slate-400 tracking-normal">Siswa</span></h3>
                        <p class="text-xs font-bold text-red-500 mt-2"><?= $pct_ditolak ?>% dari total pendaftar</p>
                    </div>
                </div>

                <!-- Perlu Diperbaiki -->
                <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-[0_2px_10px_rgba(0,0,0,0.02)] flex items-start space-x-4">
                    <div class="w-14 h-14 bg-blue-50 rounded-xl flex items-center justify-center text-blue-500 text-2xl flex-shrink-0">
                        <i class="fas fa-file-signature"></i>
                    </div>
                    <div>
                        <p class="text-[13px] text-slate-500 font-bold mb-1">Perlu Diperbaiki</p>
                        <h3 class="text-3xl font-black text-slate-800 tracking-tight"><?= $data['perlu_diperbaiki'] ?> <span class="text-sm font-bold text-slate-400 tracking-normal">Siswa</span></h3>
                        <p class="text-xs font-bold text-blue-500 mt-2"><?= $pct_perbaikan ?>% dari total pendaftar</p>
                    </div>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-[0_2px_10px_rgba(0,0,0,0.02)] animate-fadeUp delay-1">
                <h4 class="font-bold text-slate-800 mb-4 flex items-center"><i class="fas fa-filter text-emerald-600 mr-2"></i> Filter Laporan</h4>
                <div class="flex flex-col md:flex-row gap-4 items-end">
                    <div class="flex-1 w-full">
                        <label class="block text-xs font-bold text-slate-500 mb-2">Jenis Laporan</label>
                        <select disabled class="w-full bg-slate-50 border border-slate-200 text-slate-400 rounded-xl px-4 py-2.5 outline-none font-medium text-sm cursor-not-allowed">
                            <option>Semua Laporan</option>
                        </select>
                    </div>
                    <div class="flex-1 w-full">
                        <label class="block text-xs font-bold text-slate-500 mb-2">Gelombang</label>
                        <select id="filter_gelombang" class="w-full bg-slate-50 border border-slate-200 text-slate-700 rounded-xl px-4 py-2.5 outline-none font-medium text-sm focus:border-emerald-500">
                            <option value="Semua Gelombang">Semua Gelombang</option>
                            <option value="1">Gelombang 1</option>
                            <option value="2">Gelombang 2</option>
                            <option value="3">Gelombang 3</option>
                        </select>
                    </div>
                    <div class="flex-1 w-full">
                        <label class="block text-xs font-bold text-slate-500 mb-2">Tanggal Mulai</label>
                        <input type="date" id="filter_start" class="w-full bg-slate-50 border border-slate-200 text-slate-700 rounded-xl px-4 py-2.5 outline-none font-medium text-sm focus:border-emerald-500" value="">
                    </div>
                    <div class="flex-1 w-full">
                        <label class="block text-xs font-bold text-slate-500 mb-2">Tanggal Akhir</label>
                        <input type="date" id="filter_end" class="w-full bg-slate-50 border border-slate-200 text-slate-700 rounded-xl px-4 py-2.5 outline-none font-medium text-sm focus:border-emerald-500" value="">
                    </div>
                    <div class="flex space-x-3 w-full md:w-auto">
                        <button onclick="applyFilter()" class="flex-1 md:flex-none bg-emerald-600 text-white rounded-xl px-6 py-2.5 font-bold text-sm hover:bg-emerald-700 transition-colors shadow-sm"><i class="fas fa-filter mr-1"></i> Terapkan</button>
                        <button onclick="resetFilter()" class="flex-1 md:flex-none bg-white border border-slate-200 text-slate-600 rounded-xl px-6 py-2.5 font-bold text-sm hover:bg-slate-50 transition-colors"><i class="fas fa-sync-alt mr-1"></i> Reset</button>
                    </div>
                </div>
            </div>

            <!-- Main Content Area: Left (Table) + Right (Sidebar Export) -->
            <div class="flex flex-col lg:flex-row gap-6 animate-fadeUp delay-2">
                
                <!-- Daftar Laporan Table -->
                <div class="flex-1 bg-white rounded-2xl border border-slate-100 shadow-[0_2px_10px_rgba(0,0,0,0.02)] overflow-hidden flex flex-col">
                    <div class="p-6 border-b border-slate-100">
                        <h4 class="font-bold text-slate-800 text-lg">Daftar Laporan</h4>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-100">
                                    <th class="py-3 px-6 text-xs font-black text-slate-500 uppercase tracking-wider">No.</th>
                                    <th class="py-3 px-6 text-xs font-black text-slate-500 uppercase tracking-wider">Nama Laporan</th>
                                    <th class="py-3 px-6 text-xs font-black text-slate-500 uppercase tracking-wider">Deskripsi</th>
                                    <th class="py-3 px-6 text-xs font-black text-slate-500 uppercase tracking-wider">Format</th>
                                    <th class="py-3 px-6 text-xs font-black text-slate-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50 text-sm">
                                <?php 
                                $laporanList = [
                                    ['nama'=>'Data Pendaftar','desc'=>'Laporan seluruh data pendaftar','type'=>'semua'],
                                    ['nama'=>'Pendaftar Diterima','desc'=>'Laporan pendaftar yang diterima (Lulus)','type'=>'diterima'],
                                    ['nama'=>'Pendaftar Ditolak','desc'=>'Laporan pendaftar yang ditolak (Tidak Lulus)','type'=>'ditolak'],
                                    ['nama'=>'Pendaftar Tidak Hadir','desc'=>'Laporan pendaftar yang tidak hadir tes','type'=>'tidak_hadir']
                                ];
                                foreach($laporanList as $idx => $l): 
                                ?>
                                <tr class="hover:bg-slate-50/50 transition-colors group">
                                    <td class="py-4 px-6 text-slate-500 font-bold"><?= $idx+1 ?></td>
                                    <td class="py-4 px-6 font-bold text-slate-800"><?= $l['nama'] ?></td>
                                    <td class="py-4 px-6 text-slate-500"><?= $l['desc'] ?></td>
                                    <td class="py-4 px-6">
                                        <div class="flex space-x-1">
                                            <span class="px-2.5 py-1 bg-emerald-50 text-emerald-600 rounded-md text-[10px] font-bold border border-emerald-100">Excel</span>
                                            <span class="px-2.5 py-1 bg-sky-50 text-sky-600 rounded-md text-[10px] font-bold border border-sky-100">CSV</span>
                                            <span class="px-2.5 py-1 bg-red-50 text-red-600 rounded-md text-[10px] font-bold border border-red-100">PDF</span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6">
                                        <!-- Dropdown container for download options -->
                                        <div class="relative group/btn">
                                            <button class="px-4 py-2 border border-slate-200 text-emerald-600 font-bold text-xs rounded-xl hover:bg-emerald-50 hover:border-emerald-200 transition-colors flex items-center bg-white shadow-sm">
                                                <i class="fas fa-download mr-1.5"></i> Unduh
                                            </button>
                                            <div class="absolute right-0 mt-1 w-32 bg-white rounded-xl shadow-lg border border-slate-100 opacity-0 invisible group-hover/btn:opacity-100 group-hover/btn:visible transition-all duration-200 z-10 overflow-hidden">
                                                <a href="<?= base_url('admin/exportLaporan/'.$l['type'].'?format=excel') ?>" class="export-link block px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-50 hover:text-emerald-600 border-b border-slate-50" data-base="<?= base_url('admin/exportLaporan/'.$l['type'].'?format=excel') ?>"><i class="fas fa-file-excel w-4"></i> Excel</a>
                                                <a href="<?= base_url('admin/exportLaporan/'.$l['type'].'?format=csv') ?>" class="export-link block px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-50 hover:text-sky-600 border-b border-slate-50" data-base="<?= base_url('admin/exportLaporan/'.$l['type'].'?format=csv') ?>"><i class="fas fa-file-csv w-4"></i> CSV</a>
                                                <a href="<?= base_url('admin/printLaporan/'.$l['type']) ?>" target="_blank" class="export-link block px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-50 hover:text-red-600" data-base="<?= base_url('admin/printLaporan/'.$l['type'].'?format=pdf') ?>"><i class="fas fa-file-pdf w-4"></i> PDF</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Right Sidebar (Export Cepat) -->
                <div class="w-full lg:w-80 flex flex-col space-y-6 shrink-0">
                    <!-- Export Cepat -->
                    <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-[0_2px_10px_rgba(0,0,0,0.02)]">
                        <h4 class="font-bold text-slate-800 text-sm mb-4">Export Cepat (Semua Data)</h4>
                        <div class="space-y-3">
                            <a href="<?= base_url('admin/exportLaporan/semua?format=excel') ?>" class="export-link flex items-center justify-between p-3 border border-slate-100 rounded-xl hover:bg-slate-50 transition-colors group" data-base="<?= base_url('admin/exportLaporan/semua?format=excel') ?>">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center"><i class="fas fa-file-excel"></i></div>
                                    <div>
                                        <p class="text-xs font-bold text-slate-800 group-hover:text-emerald-600 transition-colors">Export Excel</p>
                                        <p class="text-[10px] text-slate-500">.xlsx format</p>
                                    </div>
                                </div>
                                <i class="fas fa-chevron-right text-slate-300 text-xs"></i>
                            </a>
                            <a href="<?= base_url('admin/printLaporan/semua') ?>" target="_blank" class="export-link flex items-center justify-between p-3 border border-slate-100 rounded-xl hover:bg-slate-50 transition-colors group" data-base="<?= base_url('admin/printLaporan/semua?format=pdf') ?>">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 rounded-lg bg-red-50 text-red-500 flex items-center justify-center"><i class="fas fa-file-pdf"></i></div>
                                    <div>
                                        <p class="text-xs font-bold text-slate-800 group-hover:text-red-600 transition-colors">Export PDF</p>
                                        <p class="text-[10px] text-slate-500">.pdf format (Print)</p>
                                    </div>
                                </div>
                                <i class="fas fa-chevron-right text-slate-300 text-xs"></i>
                            </a>
                            <a href="<?= base_url('admin/exportLaporan/semua?format=csv') ?>" class="export-link flex items-center justify-between p-3 border border-slate-100 rounded-xl hover:bg-slate-50 transition-colors group" data-base="<?= base_url('admin/exportLaporan/semua?format=csv') ?>">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 rounded-lg bg-sky-50 text-sky-500 flex items-center justify-center"><i class="fas fa-file-csv"></i></div>
                                    <div>
                                        <p class="text-xs font-bold text-slate-800 group-hover:text-sky-600 transition-colors">Export CSV</p>
                                        <p class="text-[10px] text-slate-500">.csv format</p>
                                    </div>
                                </div>
                                <i class="fas fa-chevron-right text-slate-300 text-xs"></i>
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </main>

    <script>
        function applyFilter() {
            const gelombang = document.getElementById('filter_gelombang').value;
            const start = document.getElementById('filter_start').value;
            const end = document.getElementById('filter_end').value;

            let queryParams = [];
            if(gelombang !== 'Semua Gelombang') queryParams.push('gelombang=' + encodeURIComponent(gelombang));
            if(start) queryParams.push('start_date=' + encodeURIComponent(start));
            if(end) queryParams.push('end_date=' + encodeURIComponent(end));

            const queryString = queryParams.length > 0 ? '&' + queryParams.join('&') : '';

            document.querySelectorAll('.export-link').forEach(link => {
                const base = link.getAttribute('data-base');
                link.href = base + queryString;
            });
            
            // Show alert feedback
            alert('Filter berhasil diterapkan! Anda dapat mengunduh laporan dengan filter tersebut sekarang.');
        }

        function resetFilter() {
            document.getElementById('filter_gelombang').value = 'Semua Gelombang';
            document.getElementById('filter_start').value = '';
            document.getElementById('filter_end').value = '';
            
            document.querySelectorAll('.export-link').forEach(link => {
                link.href = link.getAttribute('data-base');
            });
        }
    </script>
</body>
</html>
