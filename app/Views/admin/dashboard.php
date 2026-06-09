<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['title'] ?? 'Dashboard' ?> | PPDB Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #F8FAFC; }
        .card-shadow { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03); }
    </style>
</head>
<body class="text-slate-800 flex h-screen overflow-hidden">
    <!-- Admin Sidebar -->
    <?php require_once '../app/Views/admin/_sidebar.php'; adminSidebar('dashboard'); ?>

    <main class="flex-1 flex flex-col h-full overflow-y-auto">
        <!-- Topbar -->
        <?php adminTopbar('Dashboard', 'Selamat datang, Admin!'); ?>

        <div class="p-8 max-w-[1400px] mx-auto w-full pb-20 space-y-6">
            
            <!-- 5 STATS CARDS -->
            <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
                <!-- Card 1 -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center space-x-4 card-shadow">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl flex-shrink-0">
                        <i class="fas fa-user-friends"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-medium text-slate-500 mb-0.5">Total Pendaftar</p>
                        <h3 class="text-2xl font-black text-slate-800 leading-none"><?= $data['total'] ?></h3>
                        <p class="text-[10px] text-slate-400 mt-1 font-medium">Siswa</p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center space-x-4 card-shadow">
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center text-xl flex-shrink-0">
                        <i class="far fa-clock"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-medium text-slate-500 mb-0.5">Menunggu Verifikasi</p>
                        <h3 class="text-2xl font-black text-slate-800 leading-none"><?= $data['menunggu'] ?></h3>
                        <p class="text-[10px] text-slate-400 mt-1 font-medium">Siswa</p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center space-x-4 card-shadow">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center text-xl flex-shrink-0">
                        <i class="far fa-check-circle"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-medium text-slate-500 mb-0.5">Diterima</p>
                        <h3 class="text-2xl font-black text-slate-800 leading-none"><?= $data['diterima'] ?></h3>
                        <p class="text-[10px] text-slate-400 mt-1 font-medium">Siswa</p>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center space-x-4 card-shadow">
                    <div class="w-12 h-12 rounded-xl bg-red-50 text-red-500 flex items-center justify-center text-xl flex-shrink-0">
                        <i class="far fa-times-circle"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-medium text-slate-500 mb-0.5">Ditolak</p>
                        <h3 class="text-2xl font-black text-slate-800 leading-none"><?= $data['ditolak'] ?></h3>
                        <p class="text-[10px] text-slate-400 mt-1 font-medium">Siswa</p>
                    </div>
                </div>

                <!-- Card 5 -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex items-center space-x-4 card-shadow">
                    <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-500 flex items-center justify-center text-xl flex-shrink-0">
                        <i class="far fa-file-alt"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-medium text-slate-500 mb-0.5">Perlu Diperbaiki</p>
                        <h3 class="text-2xl font-black text-slate-800 leading-none"><?= $data['perlu_revisi'] ?? 0 ?></h3>
                        <p class="text-[10px] text-slate-400 mt-1 font-medium">Siswa</p>
                    </div>
                </div>
            </div>

            <!-- MIDDLE ROW: CHARTS & ANNOUNCEMENTS -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                
                <!-- Line Chart -->
                <div class="bg-white rounded-xl border border-slate-200 p-6 card-shadow lg:col-span-5 flex flex-col">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-bold text-slate-800 text-sm">Grafik Pendaftaran</h3>
                        <div class="flex items-center text-[10px] text-slate-500 font-medium">
                            <span class="w-3 h-0.5 bg-emerald-500 rounded-full mr-2"></span> Pendaftar
                        </div>
                    </div>
                    <div class="flex-1 min-h-[250px] relative w-full">
                        <canvas id="lineChart"></canvas>
                    </div>
                </div>

                <!-- Doughnut Chart -->
                <div class="bg-white rounded-xl border border-slate-200 p-6 card-shadow lg:col-span-3 flex flex-col">
                    <h3 class="font-bold text-slate-800 text-sm mb-6">Pendaftar Berdasarkan Status</h3>
                    <div class="relative w-full aspect-square max-h-[220px] mx-auto flex-1">
                        <canvas id="doughnutChart"></canvas>
                        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                            <span class="text-3xl font-black text-slate-800"><?= $data['total'] ?></span>
                            <span class="text-[10px] text-slate-500 font-medium uppercase tracking-wider">Total</span>
                        </div>
                    </div>
                    <div class="mt-6 space-y-2">
                        <!-- Legend Custom -->
                        <div class="flex justify-between items-center text-xs">
                            <div class="flex items-center text-slate-600 font-medium"><span class="w-2.5 h-2.5 rounded-full bg-blue-500 mr-2"></span>Valid</div>
                            <span class="text-slate-500"><?= $data['berkas_valid'] ?> (<?= $data['total'] > 0 ? round(($data['berkas_valid']/$data['total'])*100, 1) : 0 ?>%)</span>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <div class="flex items-center text-slate-600 font-medium"><span class="w-2.5 h-2.5 rounded-full bg-amber-500 mr-2"></span>Menunggu</div>
                            <span class="text-slate-500"><?= $data['menunggu'] ?> (<?= $data['total']>0?round(($data['menunggu']/$data['total'])*100,1):0 ?>%)</span>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <div class="flex items-center text-slate-600 font-medium"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500 mr-2"></span>Diterima</div>
                            <span class="text-slate-500"><?= $data['diterima'] ?> (<?= $data['total'] > 0 ? round(($data['diterima']/$data['total'])*100, 1) : 0 ?>%)</span>
                        </div>
                    </div>
                </div>

                <!-- Announcements Panel -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 card-shadow lg:col-span-4 flex flex-col">
                    <div class="mb-5">
                        <h3 class="font-bold text-slate-800 text-[15px]">Pengumuman Terbaru</h3>
                    </div>
                    <div class="flex justify-between items-center mb-6">
                        <div class="w-[52px] h-[52px] bg-emerald-50/80 text-emerald-600 rounded-2xl flex items-center justify-center text-2xl">
                            <i class="fas fa-bullhorn"></i>
                        </div>
                        <button onclick="document.getElementById('modalPengumuman').classList.remove('hidden')" class="px-3 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold rounded-lg transition-colors whitespace-nowrap shadow-sm">
                            + Buat Pengumuman
                        </button>
                    </div>
                    <div class="space-y-4 flex-1 overflow-y-auto max-h-[240px] pr-2">
                        <?php if(empty($data['pengumuman'])): ?>
                            <div class="text-center text-slate-400 text-xs py-4">Belum ada pengumuman.</div>
                        <?php else: foreach($data['pengumuman'] as $p): 
                            $color = $p['type'] == 'warning' ? 'amber' : ($p['type'] == 'success' ? 'emerald' : 'blue');
                        ?>
                        <div class="border-b border-slate-100/80 pb-4 last:border-0 last:pb-0 flex justify-between items-start">
                            <div>
                                <div class="flex items-start text-[13px] font-bold text-slate-800 mb-1.5">
                                    <span class="w-2 h-2 rounded-full bg-<?= $color ?>-500 mr-2.5 mt-1.5 flex-shrink-0"></span>
                                    <span class="leading-tight"><?= htmlspecialchars($p['judul']) ?></span>
                                </div>
                                <div class="text-[11px] text-slate-400 ml-4.5 pl-0.5">Diumumkan pada <?= date('d M Y', strtotime($p['created_at'])) ?></div>
                            </div>
                            <form action="<?= base_url('admin/hapusPengumuman/' . $p['id']) ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengumuman ini?');">
                                <button type="submit" class="text-slate-300 hover:text-red-500 transition-colors p-1.5 rounded-lg hover:bg-red-50" title="Hapus Pengumuman">
                                    <i class="fas fa-trash-alt text-xs"></i>
                                </button>
                            </form>
                        </div>
                        <?php endforeach; endif; ?>
                    </div>
                </div>

            </div>

            <!-- BOTTOM ROW: TABLE & QUOTA -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- Table Pendaftar Terbaru -->
                <div class="bg-white rounded-xl border border-slate-200 card-shadow lg:col-span-2 overflow-hidden flex flex-col">
                    <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center">
                        <h3 class="font-bold text-slate-800 text-sm">Pendaftar Terbaru</h3>
                        <a href="<?= base_url('admin/pendaftar') ?>" class="px-3 py-1.5 border border-slate-200 text-slate-600 hover:bg-slate-50 text-[11px] font-bold rounded-lg transition-colors">
                            Lihat Semua
                        </a>
                    </div>
                    <div class="overflow-x-auto flex-1">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50/50 text-[10px] font-bold text-slate-500 uppercase">
                                    <th class="px-6 py-3 font-semibold border-b border-slate-100">No. Daftar</th>
                                    <th class="px-6 py-3 font-semibold border-b border-slate-100">Nama Calon Siswa</th>
                                    <th class="px-6 py-3 font-semibold border-b border-slate-100">Tanggal Daftar</th>
                                    <th class="px-6 py-3 font-semibold border-b border-slate-100">Status</th>
                                    <th class="px-6 py-3 font-semibold border-b border-slate-100 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="text-xs text-slate-600">
                                <?php if(empty($data['latest'])): ?>
                                <tr><td colspan="5" class="text-center py-8 text-slate-400">Belum ada data pendaftar.</td></tr>
                                <?php else: foreach($data['latest'] as $row): 
                                    // Generate No Daftar mockup
                                    $no_daftar = 'PSB' . date('ymd', strtotime($row['created_at'])) . str_pad($row['id'], 3, '0', STR_PAD_LEFT);
                                ?>
                                <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition-colors">
                                    <td class="px-6 py-3.5 text-slate-500"><?= $no_daftar ?></td>
                                    <td class="px-6 py-3.5 font-semibold text-slate-800"><?= htmlspecialchars($row['nama'] ?? 'Belum Isi') ?></td>
                                    <td class="px-6 py-3.5 text-slate-500"><?= date('j F Y, H:i', strtotime($row['created_at'])) ?></td>
                                    <td class="px-6 py-3.5">
                                        <?php 
                                        $s = $row['status'];
                                        $badge = [
                                            'belum_mendaftar'  =>'bg-slate-100 text-slate-600',
                                            'nunggu_verifikasi'=>'bg-amber-100 text-amber-700',
                                            'dokumen_diterima' =>'bg-blue-100 text-blue-700',
                                            'diterima'         =>'bg-emerald-100 text-emerald-700',
                                            'ditolak'          =>'bg-red-100 text-red-700',
                                            'perlu_revisi'     =>'bg-rose-100 text-rose-700',
                                        ];
                                        $label = [
                                            'belum_mendaftar'  =>'Draft',
                                            'nunggu_verifikasi'=>'Menunggu Verifikasi',
                                            'dokumen_diterima' =>'Diverifikasi',
                                            'diterima'         =>'Diterima',
                                            'ditolak'          =>'Ditolak',
                                            'perlu_revisi'     =>'Perlu Revisi',
                                        ];
                                        ?>
                                        <span class="px-2.5 py-1 rounded-md text-[10px] font-medium <?= $badge[$s] ?? 'bg-slate-100 text-slate-600' ?>">
                                            <?= $label[$s] ?? ucfirst($s) ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-3.5 text-center">
                                        <a href="<?= base_url('admin/detail/' . $row['id']) ?>" class="inline-flex w-7 h-7 bg-emerald-50 text-emerald-600 hover:bg-emerald-500 hover:text-white rounded-md items-center justify-center transition-colors">
                                            <i class="fas fa-eye text-xs"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Ringkasan Kuota -->
                <div class="bg-white rounded-xl border border-slate-200 p-6 card-shadow flex flex-col">
                    <h3 class="font-bold text-slate-800 text-sm mb-6">Ringkasan Kuota</h3>
                    
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <p class="text-xs text-slate-500 mb-1">Total Kuota</p>
                            <h3 class="text-4xl font-black text-slate-800"><?= $data['kuota'] ?></h3>
                            <p class="text-[10px] text-slate-400 mt-1">siswa</p>
                        </div>
                        <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center text-2xl">
                            <i class="fas fa-user-friends"></i>
                        </div>
                    </div>

                    <?php 
                        $kuota = $data['kuota'] > 0 ? $data['kuota'] : 100;
                        $terisi = $data['diterima'];
                        $sisa = $kuota - $terisi;
                        $pctTerisi = round(($terisi / $kuota) * 100, 1);
                        $pctSisa = 100 - $pctTerisi;
                    ?>
                    
                    <div class="mt-auto">
                        <!-- Progress Bar -->
                        <div class="h-3 w-full bg-slate-100 rounded-full overflow-hidden flex mb-2">
                            <div class="h-full bg-emerald-600 rounded-full" style="width: <?= $pctTerisi ?>%"></div>
                        </div>
                        <div class="flex justify-between text-[11px]">
                            <div>
                                <span class="text-slate-500 block mb-0.5">Terisi</span>
                                <span class="font-bold text-slate-800"><?= $terisi ?> (<?= $pctTerisi ?>%)</span>
                            </div>
                            <div class="text-right">
                                <span class="text-slate-500 block mb-0.5">Tersisa</span>
                                <span class="font-bold text-slate-800"><?= $sisa ?> (<?= $pctSisa ?>%)</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <!-- Modal Buat Pengumuman -->
    <div id="modalPengumuman" class="fixed inset-0 z-[100] hidden">
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="document.getElementById('modalPengumuman').classList.add('hidden')"></div>
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:max-w-lg w-full border border-slate-100">
                <div class="bg-white px-6 pt-6 pb-4">
                    <div class="flex items-start justify-between border-b border-slate-100 pb-4 mb-4">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mr-3">
                                <i class="fas fa-bullhorn text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-slate-800">Buat Pengumuman Baru</h3>
                                <p class="text-xs text-slate-500">Pesan ini akan tampil di dashboard pendaftar.</p>
                            </div>
                        </div>
                        <button type="button" onclick="document.getElementById('modalPengumuman').classList.add('hidden')" class="text-slate-400 hover:text-slate-500 focus:outline-none">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                    
                    <form action="<?= base_url('admin/buatPengumuman') ?>" method="POST" id="formPengumuman">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Tipe Pesan</label>
                                <select name="type" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                                    <option value="info">Informasi Umum (Biru)</option>
                                    <option value="warning">Peringatan / Penting (Kuning)</option>
                                    <option value="success">Kabar Baik / Sukses (Hijau)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Judul Pengumuman</label>
                                <input type="text" name="judul" required class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500" placeholder="Contoh: Jadwal Ujian Diperpanjang">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Isi Pesan</label>
                                <textarea name="isi" required rows="4" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500" placeholder="Ketik isi pengumuman di sini..."></textarea>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="bg-slate-50 px-6 py-4 flex flex-row-reverse">
                    <button type="button" onclick="document.getElementById('formPengumuman').submit()" class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-6 py-2.5 bg-emerald-600 text-sm font-bold text-white hover:bg-emerald-700 focus:outline-none sm:ml-3 sm:w-auto">
                        Terbitkan Pengumuman
                    </button>
                    <button type="button" onclick="document.getElementById('modalPengumuman').classList.add('hidden')" class="mt-3 w-full inline-flex justify-center rounded-lg border border-slate-300 shadow-sm px-6 py-2.5 bg-white text-sm font-bold text-slate-700 hover:bg-slate-50 focus:outline-none sm:mt-0 sm:w-auto">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>

    <?php 
    // Format data for Line Chart
    $dates = [];
    $counts = [];
    if(isset($data['chart_harian']) && !empty($data['chart_harian'])) {
        foreach($data['chart_harian'] as $row) {
            $dates[] = date('d M', strtotime($row['tanggal']));
            $counts[] = $row['jumlah'];
        }
    } else {
        // Mock data if empty
        $dates = [date('d M', strtotime('-6 days')), date('d M', strtotime('-5 days')), date('d M', strtotime('-4 days')), date('d M', strtotime('-3 days')), date('d M', strtotime('-2 days')), date('d M', strtotime('-1 days')), date('d M')];
        $counts = [0, 0, 0, 0, 0, 0, 0];
    }
    ?>

    <script>
        // Line Chart (Grafik Pendaftaran)
        const ctxLine = document.getElementById('lineChart').getContext('2d');
        
        // Create gradient for line chart
        const gradientLine = ctxLine.createLinearGradient(0, 0, 0, 300);
        gradientLine.addColorStop(0, 'rgba(16, 185, 129, 0.2)');
        gradientLine.addColorStop(1, 'rgba(16, 185, 129, 0)');

        new Chart(ctxLine, {
            type: 'line',
            data: {
                labels: <?= json_encode($dates) ?>,
                datasets: [{
                    label: 'Pendaftar',
                    data: <?= json_encode($counts) ?>,
                    borderColor: '#10B981',
                    backgroundColor: gradientLine,
                    borderWidth: 2,
                    pointBackgroundColor: '#10B981',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1E293B',
                        padding: 10,
                        titleFont: { size: 11, family: 'Inter' },
                        bodyFont: { size: 12, family: 'Inter', weight: 'bold' },
                        displayColors: false,
                        callbacks: {
                            label: function(context) { return context.parsed.y + ' Pendaftar'; }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#F1F5F9', drawBorder: false },
                        ticks: { font: { size: 10, family: 'Inter' }, color: '#94A3B8', stepSize: 1 }
                    },
                    x: {
                        grid: { display: false, drawBorder: false },
                        ticks: { font: { size: 10, family: 'Inter' }, color: '#94A3B8' }
                    }
                }
            }
        });

        // Doughnut Chart (Berdasarkan Status)
        const ctxDoughnut = document.getElementById('doughnutChart').getContext('2d');
        new Chart(ctxDoughnut, {
            type: 'doughnut',
            data: {
                labels: ['Valid', 'Menunggu', 'Diterima', 'Ditolak', 'Perlu Revisi'],
                datasets: [{
                    data: [
                        <?= $data['berkas_valid'] ?>, 
                        <?= $data['menunggu'] ?>, 
                        <?= $data['diterima'] ?>, 
                        <?= $data['ditolak'] ?>,
                        <?= $data['total'] - ($data['berkas_valid']+$data['menunggu']+$data['diterima']+$data['ditolak']) ?>
                    ],
                    backgroundColor: [
                        '#3B82F6', // blue
                        '#F59E0B', // amber
                        '#10B981', // emerald
                        '#EF4444', // red
                        '#F43F5E'  // rose
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1E293B',
                        padding: 10,
                        bodyFont: { size: 12, family: 'Inter' }
                    }
                }
            }
        });
    </script>
</body>
</html>
