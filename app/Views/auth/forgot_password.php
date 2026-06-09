<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password | MI Nurul Ikhlas Al-Ayubi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="relative min-h-screen flex items-center justify-center bg-slate-900 overflow-y-auto">

    <!-- Fullscreen Background Image -->
    <div class="fixed inset-0 z-0">
        <img src="<?= base_url('img/sekolah.jpg') ?>" alt="Background" class="w-full h-full object-cover" onerror="this.outerHTML='<div class=\'w-full h-full bg-slate-800\'></div>'">
        <!-- Dark Overlay -->
        <div class="absolute inset-0 bg-slate-900/70 backdrop-blur-[2px]"></div>
    </div>

    <!-- Centered Content Wrapper -->
    <div class="relative z-10 w-full max-w-[440px] px-6 py-10 flex flex-col items-center animate-fadeUp">
        
        <!-- Top Logo & Title -->
        <div class="mb-6 text-center">
            <div class="w-16 h-16 mx-auto bg-white rounded-full p-1 shadow-2xl mb-3 border border-white/20">
                <img src="<?= base_url('img/logo.jpeg') ?>" alt="Logo MI" class="w-full h-full object-cover rounded-full">
            </div>
            <h1 class="text-white font-black text-2xl tracking-wide">Lupa Password</h1>
            <p class="text-emerald-300 text-sm font-medium mt-1">MI Nurul Ikhlas Al-Ayubi</p>
        </div>

        <!-- The White Glass Card -->
        <div class="bg-white w-full rounded-[32px] p-8 shadow-[0_20px_60px_-15px_rgba(0,0,0,0.5)]">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-black text-emerald-800 tracking-tight">Atur Ulang</h2>
                <p class="text-sm text-slate-500 font-medium mt-1.5">Masukkan email yang terdaftar</p>
            </div>

            <!-- Pesan Notifikasi -->
            <?php if(isset($_GET['error'])): ?>
                <div class="bg-red-50 text-red-600 p-3.5 rounded-xl text-xs font-bold mb-6 border border-red-200 flex items-center shadow-sm">
                    <i class="fas fa-exclamation-circle mr-3 text-base"></i>
                    <?php 
                        if($_GET['error'] == 'email_not_found') echo "Email tidak ditemukan!";
                        else if($_GET['error'] == 'password_mismatch') echo "Password dan konfirmasi tidak cocok!";
                        else if($_GET['error'] == 'email_failed') echo "Gagal mengirim email OTP! Pastikan konfigurasi SMTP benar.";
                    ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('auth/forgot_password_process') ?>" method="POST" class="space-y-4">
                <!-- Input Email -->
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                        <i class="fas fa-envelope text-sm"></i>
                    </div>
                    <input type="email" id="email" name="email" class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all font-medium" placeholder="Alamat Email Terdaftar" required>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full py-4 mt-2 rounded-xl text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-[0_8px_20px_rgba(16,185,129,0.3)] hover:shadow-[0_12px_25px_rgba(16,185,129,0.4)] hover:-translate-y-0.5 transition-all uppercase tracking-wider mt-6">
                    Kirim Kode Verifikasi
                </button>
            </form>
        </div>

        <!-- Back Link -->
        <div class="mt-8">
            <a href="<?= base_url('auth') ?>" class="inline-flex items-center text-white/70 hover:text-white text-xs font-bold uppercase tracking-wider transition-colors group">
                <i class="fas fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i> Kembali ke Login
            </a>
        </div>
    </div>

    <!-- Simple fade up animation -->
    <style>
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeUp { animation: fadeUp 0.6s ease-out forwards; }
    </style>
</body>
</html>
