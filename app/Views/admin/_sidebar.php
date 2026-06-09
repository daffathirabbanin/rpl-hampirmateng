<?php
function adminSidebar($active = 'dashboard') {
    $links = [
        'dashboard'    => ['url'=>'admin','icon'=>'fa-home','label'=>'Dashboard'],
        'pendaftar'    => ['url'=>'admin/pendaftar','icon'=>'fa-clipboard-check','label'=>'Verifikasi Pendaftar'],
        'akun_siswa'   => ['url'=>'admin/akunSiswa','icon'=>'fa-user-graduate','label'=>'Akun Pendaftar'],
        'jadwal_tes'   => ['url'=>'admin/jadwalTes','icon'=>'fa-calendar-check','label'=>'Jadwal Tes Baca & Tulis'],
        'laporan'      => ['url'=>'admin/laporan','icon'=>'fa-file-excel','label'=>'Laporan'],
        'kelola_admin' => ['url'=>'admin/admins','icon'=>'fa-user-shield','label'=>'Kelola Admin'],
        'pengaturan'   => ['url'=>'admin/pengaturan','icon'=>'fa-cog','label'=>'Pengaturan Kuota'],
    ];
?>
<aside class="w-72 bg-white flex flex-col hidden md:flex h-full shadow-[4px_0_24px_rgba(0,0,0,0.02)] relative overflow-hidden border-r border-slate-100/50 z-50">
    
    <!-- Logo -->
    <div class="px-6 pt-8 pb-4 relative z-10 flex items-center mt-2 border-b border-slate-50/50 space-x-4">
        <div class="w-16 h-16 flex items-center justify-center bg-white border border-emerald-100 rounded-full shadow-md p-1 flex-shrink-0">
            <img src="<?= base_url('img/logo.jpeg') ?>" alt="Logo" class="w-full h-full object-cover rounded-full">
        </div>
        <div class="flex-1">
            <h1 class="font-black text-emerald-800 text-[15px] tracking-wide leading-snug">ADMIN PPDB</h1>
            <p class="text-[10px] text-emerald-600 font-bold tracking-wider mt-1">Administrator</p>
        </div>
    </div>

    <!-- Nav Links -->
    <div class="px-5 flex-1 space-y-1.5 relative z-10 mt-6 overflow-y-auto pb-4">
        <?php 
        foreach ($links as $key => $l):
            $isActive = $active == $key;
            
            $cls = $isActive
                ? 'bg-[#378B54] text-white shadow-md shadow-emerald-600/20'
                : 'text-slate-500 hover:bg-emerald-50 hover:text-emerald-700';
        ?>
        <a href="<?= base_url($l['url']) ?>" class="flex items-center space-x-4 px-4 py-3.5 <?= $cls ?> rounded-xl font-bold text-sm transition-all duration-300">
            <i class="fas <?= $l['icon'] ?> w-5 text-center text-lg <?= $isActive ? 'text-white' : 'text-emerald-600/80' ?>"></i>
            <span><?= $l['label'] ?></span>
        </a>
        <?php endforeach; ?>
    </div>

    <!-- Logout -->
    <div class="p-6 relative z-10 bg-white mt-auto">
        <a href="<?= base_url('auth/logout') ?>" class="flex items-center justify-center space-x-2 w-full py-3 border-2 border-slate-100 text-slate-500 hover:bg-slate-50 hover:text-red-500 hover:border-red-100 rounded-xl font-bold text-sm transition-all">
            <i class="fas fa-sign-out-alt"></i>
            <span>Keluar</span>
        </a>
    </div>
</aside>
<?php }

function adminTopbar($title, $subtitle, $showBackButton = false) {
    $db = new Database();
    $db->query("SELECT COUNT(id) as total FROM pendaftaran WHERE status = 'nunggu_verifikasi'");
    $row = $db->single();
    $menunggu = $row ? $row['total'] : 0;
    
    $db->query("SELECT p.id, dp.nama_lengkap as nama, p.created_at FROM pendaftaran p LEFT JOIN data_pribadi dp ON p.user_id = dp.user_id WHERE p.status = 'nunggu_verifikasi' ORDER BY p.created_at DESC LIMIT 5");
    $notif_baru = $db->resultSet() ?: [];
    ?>
    <header class="bg-white/80 backdrop-blur-md px-8 py-5 border-b border-slate-200/60 sticky top-0 z-30 flex flex-col md:flex-row md:justify-between md:items-center gap-4 shadow-sm">
        <div class="flex items-center space-x-4">
            <?php if ($showBackButton): ?>
            <a href="<?= base_url('admin/pendaftar') ?>" class="w-10 h-10 rounded-xl border border-slate-200 bg-white flex items-center justify-center hover:bg-slate-50 transition-colors shadow-sm shrink-0"><i class="fas fa-arrow-left text-sm text-slate-500"></i></a>
            <?php endif; ?>
            <div>
                <h2 class="text-2xl font-black text-emerald-800 tracking-tight flex items-center">
                    <?= $title ?>
                </h2>
                <p class="text-[13px] text-slate-500 font-bold mt-1 tracking-wide"><?= $subtitle ?></p>
            </div>
        </div>
        <div class="flex items-center text-sm shrink-0">
            <div class="px-4 py-2 bg-slate-50 border border-slate-100 rounded-xl text-[13px] text-slate-600 font-bold flex items-center mr-4">
                <i class="far fa-calendar-alt text-slate-400 mr-2.5"></i>
                <?php 
                $hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
                $bulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                echo $hari[date('w')] . ', ' . date('j') . ' ' . $bulan[date('n')] . ' ' . date('Y');
                ?>
            </div>
            <div class="relative group">
                <button class="relative text-slate-400 hover:text-emerald-600 transition-colors cursor-pointer focus:outline-none py-2">
                    <i class="far fa-bell text-[22px]"></i>
                    <?php if($menunggu > 0): ?>
                    <span class="absolute top-0 -right-1.5 w-4 h-4 bg-emerald-500 text-white text-[9px] font-bold rounded-full flex items-center justify-center border-2 border-white"><?= $menunggu ?></span>
                    <?php endif; ?>
                </button>
                
                <!-- Dropdown Notifikasi -->
                <div class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-xl border border-slate-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform origin-top-right z-50">
                    <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/80 rounded-t-xl">
                        <h4 class="font-bold text-slate-800 text-sm">Notifikasi</h4>
                        <?php if($menunggu > 0): ?>
                        <span class="text-[10px] text-amber-600 font-bold bg-amber-100 px-2.5 py-1 rounded-md"><?= $menunggu ?> Baru</span>
                        <?php endif; ?>
                    </div>
                    <div class="max-h-80 overflow-y-auto">
                        <?php if(empty($notif_baru)): ?>
                            <div class="p-8 text-center text-slate-400 text-xs">
                                <i class="far fa-bell-slash text-3xl mb-3 text-slate-200"></i><br>
                                Tidak ada pendaftar baru
                            </div>
                        <?php else: ?>
                            <?php foreach($notif_baru as $notif): ?>
                            <a href="<?= base_url('admin/detail/' . $notif['id']) ?>" class="block p-4 border-b border-slate-50 hover:bg-slate-50 transition-colors text-left">
                                <div class="flex items-start">
                                    <div class="w-8 h-8 rounded-full bg-amber-50 text-amber-500 flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <i class="fas fa-user-clock text-xs"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-xs font-bold text-slate-800 mb-0.5"><?= htmlspecialchars($notif['nama'] ?? 'Pendaftar Baru') ?></p>
                                        <p class="text-[10px] text-slate-500 mb-1.5 leading-tight">Menunggu proses verifikasi dokumen.</p>
                                        <p class="text-[9px] font-medium text-slate-400"><i class="far fa-clock mr-1"></i><?= date('d M Y, H:i', strtotime($notif['created_at'])) ?></p>
                                    </div>
                                </div>
                            </a>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <?php if(!empty($notif_baru)): ?>
                    <a href="<?= base_url('admin/pendaftar') ?>" class="block p-3 text-center text-xs font-bold text-emerald-600 hover:text-emerald-700 hover:bg-emerald-50 rounded-b-xl border-t border-slate-100 transition-colors">
                        Lihat Semua Pendaftar <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>
    <?php
}
?>
