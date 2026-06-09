<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login PPDB | MI Nurul Ikhlas Al-Ayubi</title>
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
            <h1 class="text-white font-black text-2xl tracking-wide">MI Nurul Ikhlas Al-Ayubi</h1>
            <p class="text-emerald-300 text-sm font-medium mt-1">Portal Pendaftaran Peserta Didik Baru</p>
        </div>

        <!-- The White Glass Card -->
        <div class="bg-white w-full rounded-[32px] p-8 shadow-[0_20px_60px_-15px_rgba(0,0,0,0.5)]">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-black text-emerald-800 tracking-tight">Selamat Datang</h2>
                <p class="text-sm text-slate-500 font-medium mt-1.5">Silakan masuk dengan akun Anda</p>
            </div>

            <!-- Pesan Notifikasi -->
            <?php if(isset($_GET['success'])): ?>
                <?php if($_GET['success'] == 'registered'): ?>
                <div class="bg-emerald-50 text-emerald-600 p-3.5 rounded-xl text-xs font-bold mb-6 border border-emerald-200 flex items-center shadow-sm">
                    <i class="fas fa-check-circle mr-3 text-base"></i>
                    Pendaftaran berhasil! Silakan login.
                </div>
                <?php elseif($_GET['success'] == 'password_reset'): ?>
                <div class="bg-emerald-50 text-emerald-600 p-3.5 rounded-xl text-xs font-bold mb-6 border border-emerald-200 flex items-center shadow-sm">
                    <i class="fas fa-check-circle mr-3 text-base"></i>
                    Password berhasil diubah! Silakan login.
                </div>
                <?php endif; ?>
            <?php endif; ?>

            <?php if(isset($_GET['error'])): ?>
                <div class="bg-red-50 text-red-600 p-3.5 rounded-xl text-xs font-bold mb-6 border border-red-200 flex items-center shadow-sm">
                    <i class="fas fa-exclamation-circle mr-3 text-base"></i>
                    <?php 
                        if($_GET['error'] == 'wrong') echo "Email atau Password salah!";
                        else if($_GET['error'] == 'inactive') echo "Akun Anda belum aktif!";
                    ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('auth/login_process') ?>" method="POST" class="space-y-4">
                <!-- Input Email -->
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                        <i class="fas fa-envelope text-sm"></i>
                    </div>
                    <input type="email" id="username" name="username" class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all font-medium" placeholder="Alamat Email" required>
                </div>

                <!-- Input Password -->
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                        <i class="fas fa-lock text-sm"></i>
                    </div>
                    <input type="password" id="password" name="password" class="block w-full pl-11 pr-12 py-3.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all font-medium" placeholder="Password" required>
                    <button type="button" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-emerald-600 transition-colors" onclick="togglePassword()">
                        <i class="fas fa-eye" id="eye-icon"></i>
                    </button>
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between pt-1">
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox" class="h-4 w-4 text-emerald-600 focus:ring-emerald-600 border-slate-300 rounded cursor-pointer transition-colors accent-emerald-600">
                        <label for="remember" class="ml-2.5 block text-xs text-slate-600 font-medium cursor-pointer select-none">
                            Ingat Saya
                        </label>
                    </div>
                    <a href="<?= base_url('auth/forgot_password') ?>" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 hover:underline transition-all">Lupa Password?</a>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full py-4 mt-2 rounded-xl text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-[0_8px_20px_rgba(16,185,129,0.3)] hover:shadow-[0_12px_25px_rgba(16,185,129,0.4)] hover:-translate-y-0.5 transition-all uppercase tracking-wider mt-6">
                    Masuk Ke Dashboard
                </button>
            </form>

            <div class="mt-8 text-center">
                <p class="text-xs text-slate-500 font-medium">
                    Belum punya akun? 
                    <a href="<?= base_url('auth/register') ?>" class="font-bold text-emerald-600 hover:text-emerald-700 hover:underline transition-all ml-1">
                        Daftar Sekarang
                    </a>
                </p>
            </div>
        </div>

        <!-- Back Link -->
        <div class="mt-8">
            <a href="<?= base_url('/') ?>" class="inline-flex items-center text-white/70 hover:text-white text-xs font-bold uppercase tracking-wider transition-colors group">
                <i class="fas fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i> Kembali ke Beranda
            </a>
        </div>
    </div>

    <!-- Simple fade up animation & JS -->
    <style>
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeUp { animation: fadeUp 0.6s ease-out forwards; }
    </style>
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
                eyeIcon.classList.add('text-emerald-600');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
                eyeIcon.classList.remove('text-emerald-600');
            }
        }
    </script>
</body>
</html>
