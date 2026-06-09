<?php
function studentSidebar($active = 'dashboard') {
    $status = $_SESSION['status_daftar'] ?? 'belum_mendaftar';
    $links = [
        'dashboard' => ['url'=>'student','icon'=>'fa-home','label'=>'Dashboard'],
        'form'      => ['url'=>'student/form','icon'=>'fa-edit','label'=>'Isi Formulir & Berkas'],
        'pengumuman'=> ['url'=>'student/pengumuman','icon'=>'fa-envelope-open-text','label'=>'Cetak & Pengumuman'],
    ];
?>
<aside class="w-72 bg-white flex flex-col hidden md:flex h-full shadow-[4px_0_24px_rgba(0,0,0,0.02)] relative overflow-hidden border-r border-slate-100/50 z-50">
    
    <!-- Logo -->
    <div class="px-6 pt-8 pb-4 relative z-10 flex items-center mt-2 border-b border-slate-50/50 space-x-4">
        <div class="w-16 h-16 flex items-center justify-center bg-white border border-emerald-100 rounded-full shadow-md p-1 flex-shrink-0">
            <img src="<?= base_url('img/logo.jpeg') ?>" alt="Logo" class="w-full h-full object-cover rounded-full">
        </div>
        <div class="flex-1">
            <h1 class="font-black text-emerald-800 text-[15px] tracking-wide leading-snug">MI NURUL IKHLAS AL-AYUBI</h1>
            <p class="text-[10px] text-emerald-700 font-bold tracking-wider mt-1">Cerdas, Berakhlak, Beriman</p>
        </div>
    </div>

    <!-- Nav Links -->
    <div class="px-5 flex-1 space-y-1.5 relative z-10 mt-6">
        <?php 
        $revisi_json_sb = $_SESSION['revisi_json'] ?? '';
        $revisi_data_sb = !empty($revisi_json_sb) ? (json_decode($revisi_json_sb, true) ?: []) : [];
        $reg_status_sb = $_SESSION['reg_status'] ?? '';
        $has_form_revisi = false;
        $has_upload_revisi = false;
        if ($reg_status_sb === 'perlu_revisi' && !empty($revisi_data_sb)) {
            foreach ($revisi_data_sb as $rk => $rv) {
                if (in_array($rk, ['pribadi','ortu'])) $has_form_revisi = true;
                if (in_array($rk, ['ijazah','kk','akta','foto_3x4'])) $has_upload_revisi = true;
            }
        }
        
        $is_sb_editable = in_array($reg_status_sb, ['belum_mendaftar', 'perlu_revisi']);
        
        foreach ($links as $key => $l):
            $isActive = $active == $key;
            $isLocked = !$is_sb_editable && $key === 'form';
            
            if ($isLocked) {
                $cls = 'text-slate-300 cursor-not-allowed';
            } else {
                $cls = $isActive
                    ? 'bg-[#378B54] text-white shadow-md shadow-emerald-600/20'
                    : 'text-slate-500 hover:bg-emerald-50 hover:text-emerald-700';
            }
            
            $showBadge = false;
            if ($key === 'dashboard' && $reg_status_sb === 'perlu_revisi') $showBadge = true;
            if ($key === 'form' && ($has_form_revisi || $has_upload_revisi)) $showBadge = true;
        ?>
        <a href="<?= $isLocked ? '#' : base_url($l['url']) ?>" class="flex items-center space-x-4 px-4 py-3.5 <?= $cls ?> rounded-xl font-bold text-sm transition-all duration-300 <?= $isLocked ? 'pointer-events-none' : '' ?>">
            <i class="fas <?= $l['icon'] ?> w-5 text-center text-lg <?= $isActive ? 'text-white' : ($isLocked ? 'text-slate-300' : 'text-emerald-600/80') ?>"></i>
            <span><?= $l['label'] ?></span>
            <?php if($showBadge): ?>
            <span class="ml-auto w-5 h-5 bg-red-500 text-white text-[9px] font-black rounded-full flex items-center justify-center animate-pulse shadow-sm"><i class="fas fa-exclamation" style="font-size:8px"></i></span>
            <?php elseif($isLocked): ?>
            <i class="fas fa-lock ml-auto text-[10px] text-slate-300"></i>
            <?php endif; ?>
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

function studentTopbar($title, $subtitle, $extraHtml = '') {
    $reg_status  = $_SESSION['reg_status']  ?? 'belum_mendaftar';
    $reg_catatan = $_SESSION['reg_catatan'] ?? '';
    $notifs = [];
    if ($reg_status === 'diterima') {
        $notifs[] = ['type'=>'success','icon'=>'fa-check-circle','color'=>'text-emerald-500','msg'=>'Selamat! Anda DITERIMA.','link'=>'student/pengumuman'];
    } elseif ($reg_status === 'ditolak') {
        $notifs[] = ['type'=>'error','icon'=>'fa-times-circle','color'=>'text-red-500','msg'=>'Maaf, pendaftaran Anda tidak diterima.','link'=>'student/pengumuman'];
    } elseif ($reg_status === 'dokumen_diterima') {
        $notifs[] = ['type'=>'success','icon'=>'fa-clipboard-check','color'=>'text-blue-500','msg'=>'PANGGILAN TES BACA TULIS: Berkas diverifikasi. Cek jadwal dan unduh Formulir Peserta.','link'=>'student/pengumuman'];
    } elseif ($reg_status === 'nunggu_pengumuman') {
        $notifs[] = ['type'=>'info','icon'=>'fa-check-double','color'=>'text-blue-500','msg'=>'Formulir & dokumen divalidasi. Menunggu pengumuman kelulusan resmi.','link'=>'student/pengumuman'];
    } elseif ($reg_status === 'diproses') {
        $notifs[] = ['type'=>'success','icon'=>'fa-paper-plane','color'=>'text-emerald-500','msg'=>'Formulir dan dokumen pendaftaran berhasil dikirim. Menunggu verifikasi admin.','link'=>'#'];
    } elseif ($reg_status === 'perlu_revisi') {
        $notifs[] = ['type'=>'error','icon'=>'fa-exclamation-triangle','color'=>'text-red-500','msg'=>'Data/berkas Anda perlu direvisi! Segera perbaiki.','link'=>'student'];
    }
    if (!empty($reg_catatan) && $reg_status === 'nunggu_verifikasi') {
        $notifs[] = ['type'=>'warning','icon'=>'fa-exclamation-circle','color'=>'text-amber-500','msg'=>'Admin memberi catatan: Periksa dokumen Anda!','link'=>'student/form'];
    }
    $notif_count = count($notifs);
?>
<header class="print:hidden bg-white/80 backdrop-blur-md px-8 py-5 border-b border-slate-200/60 sticky top-0 z-30 flex flex-col md:flex-row md:justify-between md:items-center gap-4 shadow-sm">
  <div class="flex items-center space-x-4">
    <div>
      <h2 class="text-2xl font-black text-emerald-800 tracking-tight flex items-center"><?= $title ?></h2>
      <p class="text-[13px] text-slate-500 font-medium mt-1"><?= $subtitle ?></p>
    </div>
  </div>
  <div class="flex items-center text-sm shrink-0">
    <?= $extraHtml ?>
    <div class="relative group">
      <button class="relative text-slate-400 hover:text-emerald-600 transition-colors cursor-pointer focus:outline-none py-2">
          <i class="far fa-bell text-[22px] <?= $notif_count > 0 ? 'text-emerald-600' : '' ?>"></i>
          <?php if($notif_count > 0): ?>
          <span class="absolute top-0 -right-1.5 w-4 h-4 bg-emerald-500 text-white text-[9px] font-bold rounded-full flex items-center justify-center border-2 border-white">
              <?= $notif_count ?>
          </span>
          <?php endif; ?>
      </button>
      
      <!-- Notification Dropdown Panel -->
      <div class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-xl border border-slate-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform origin-top-right z-50">
          <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/80 rounded-t-xl">
              <h4 class="font-bold text-slate-800 text-sm">Notifikasi</h4>
              <?php if($notif_count > 0): ?>
              <span class="text-[10px] text-red-600 font-bold bg-red-100 px-2.5 py-1 rounded-md"><?= $notif_count ?> Baru</span>
              <?php endif; ?>
          </div>
          <div class="max-h-80 overflow-y-auto">
          <?php if(empty($notifs)): ?>
              <div class="p-8 text-center text-slate-400 text-xs">
                  <i class="far fa-bell-slash text-3xl mb-3 text-slate-200"></i><br>
                  Tidak ada notifikasi baru
              </div>
          <?php else: foreach($notifs as $n): ?>
              <a href="<?= base_url($n['link']) ?>" class="block p-4 border-b border-slate-50 hover:bg-slate-50 transition-colors text-left">
                  <div class="flex items-start">
                      <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5
                          <?= $n['type']==='success' ? 'bg-emerald-50 text-emerald-500' : ($n['type']==='error' ? 'bg-red-50 text-red-500' : 'bg-amber-50 text-amber-500') ?>">
                          <i class="fas <?= $n['icon'] ?> text-xs"></i>
                      </div>
                      <div class="ml-3">
                          <p class="text-xs font-bold text-slate-800 mb-0.5 leading-snug"><?= $n['msg'] ?></p>
                          <p class="text-[10px] text-emerald-600 font-bold tracking-wide mt-1"><i class="fas fa-arrow-right mr-1 text-[9px]"></i> Lihat Detail</p>
                      </div>
                  </div>
              </a>
          <?php endforeach; endif; ?>
          </div>
          <?php if($reg_status !== 'belum_mendaftar'): ?>
          <a href="<?= base_url('student/pengumuman') ?>" class="block p-3 text-center text-xs font-bold text-emerald-600 hover:text-emerald-700 hover:bg-emerald-50 rounded-b-xl border-t border-slate-100 transition-colors">
              Lihat Halaman Pengumuman <i class="fas fa-arrow-right ml-1"></i>
          </a>
          <?php endif; ?>
      </div>
    </div>
  </div>
</header>
<?php
}
?>
