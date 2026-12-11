<?php
// 1. Hubungkan ke Database untuk ambil Logo
include 'koneksi.php';
include 'helpers.php';

// 2. Ambil Data Sekolah
$query_sekolah = mysqli_query($conn, "SELECT * FROM pengaturan WHERE id=1");
$sekolah = mysqli_fetch_assoc($query_sekolah);

// Default nama jika kosong
if(empty($sekolah['nama_sekolah'])) { $sekolah['nama_sekolah'] = "PAUDQu Al-Ikhlas"; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - <?= e($sekolah['nama_sekolah']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;700;800&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="assets/js/tw-config.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/paudqu.css">
</head>
<body class="font-body">
<main class="min-h-screen grid lg:grid-cols-2">

    <aside class="relative overflow-hidden bg-sun border-b-[3px] lg:border-b-0 lg:border-r-[3px] border-ink px-8 py-8 lg:py-12 flex flex-col items-center justify-center text-center">
        <img src="assets/img/cloud.svg" alt="" class="cloud-drift w-24" style="top:8%;animation-duration:60s">
        <img src="assets/img/cloud.svg" alt="" class="cloud-drift w-32 hidden lg:block" style="top:72%;animation-duration:90s;animation-delay:-35s">
        <div class="relative">
            <div class="w-20 h-20 lg:w-24 lg:h-24 mx-auto mb-4 rounded-full bg-white border-[3px] border-ink shadow-[4px_4px_0_#1B2559] grid place-items-center p-2">
                <?= logo_tag($sekolah, 'w-full h-full') ?>
            </div>
            <h1 class="font-display font-extrabold text-3xl lg:text-5xl mb-2">Selamat Datang</h1>
            <p class="font-bold text-sm lg:text-lg"><?= e($sekolah['nama_sekolah']) ?></p>
            <img src="assets/img/mascot.svg" alt="" class="hidden lg:block w-44 mx-auto mt-10 bob">
            <div class="hidden lg:flex gap-3 justify-center mt-8" aria-hidden="true">
                <div class="abc abc-sm" style="--i:0;--r:-6deg;background:#fff">P</div>
                <div class="abc abc-sm" style="--i:1;--r:4deg;background:var(--coral)">A</div>
                <div class="abc abc-sm" style="--i:2;--r:-3deg;background:var(--mint)">U</div>
                <div class="abc abc-sm" style="--i:3;--r:6deg;background:var(--grape)">D</div>
            </div>
        </div>
    </aside>

    <section class="flex items-center justify-center p-6 py-10">
        <div class="sticker p-7 md:p-9 w-full max-w-md pop-in">
            <h2 class="font-extrabold text-3xl mb-1">Masuk</h2>
            <p class="font-semibold text-sm mb-6" style="color:var(--ink-soft)">Masuk untuk melanjutkan pendaftaran.</p>

            <form action="proses_login.php" method="POST">
                <div class="mb-4">
                    <label class="label" for="email_telepon">Email / Nomor Telepon</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4" style="color:var(--ink-soft)"><i class="fas fa-user"></i></span>
                        <input type="text" id="email_telepon" name="email_telepon" required class="field !pl-11" placeholder="Masukkan Email atau No HP">
                    </div>
                </div>

                <div class="mb-6">
                    <label class="label" for="password">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4" style="color:var(--ink-soft)"><i class="fas fa-lock"></i></span>
                        <input type="password" id="password" name="password" required class="field !pl-11 !pr-12" placeholder="********">
                        <button type="button" class="absolute inset-y-0 right-0 px-4" onclick="togglePassword()" aria-label="Tampilkan password">
                            <i class="fas fa-eye" id="eye-icon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" name="login" class="btn btn-sun btn-lg w-full">Masuk Sekarang</button>
            </form>

            <div class="mt-6 text-center text-sm font-semibold">
                <p>Belum punya akun?</p>
                <a href="signup.html" class="font-extrabold underline decoration-[3px] decoration-coral underline-offset-4">Daftar Siswa Baru</a>
            </div>

            <div class="mt-5 text-center">
                <a href="index.php" class="text-xs font-bold hover:underline" style="color:var(--ink-soft)"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a>
            </div>
        </div>
    </section>
</main>

<script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eye-icon');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        }
    }
</script>
</body>
</html>
