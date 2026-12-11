<?php
session_start();
include 'koneksi.php';
include 'helpers.php';

// Cek Login
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['user_id'];

// Identitas sekolah (untuk logo & nama)
$sekolah = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pengaturan WHERE id=1"));
if(empty($sekolah['nama_sekolah'])) { $sekolah['nama_sekolah'] = "PAUDQu Al-Ikhlas"; }

// Ambil Data Pendaftaran & Pembayaran
$query = mysqli_query($conn, "SELECT p.*, b.status_verifikasi as status_bayar 
                              FROM pendaftaran p 
                              LEFT JOIN pembayaran b ON p.id = b.pendaftaran_id 
                              WHERE p.user_id = '$id_user'");
$data = mysqli_fetch_assoc($query);
$sudah_daftar = (mysqli_num_rows($query) > 0);

// LOGIKA PROGRES BAR (0 - 4)
$step = 0;
if (!$sudah_daftar) {
    $step = 1; // Belum daftar
} elseif ($data['status_pendaftaran'] == 'Pending') {
    $step = 2; // Menunggu Verifikasi Admin
} elseif ($data['status_pendaftaran'] == 'Ditolak') {
    $step = 99; // Ditolak
} elseif ($data['status_pendaftaran'] == 'Diterima') {
    if ($data['status_bayar'] == 'Lunas') {
        $step = 4; // Selesai
    } else {
        $step = 3; // Menunggu Pembayaran / Verifikasi Bayar
    }
}

// Posisi maskot di jalur (0 = langkah 1, 1 = langkah 4)
$posisi = [1 => 0, 2 => 1/3, 3 => 2/3, 4 => 1];
$p = isset($posisi[$step]) ? round($posisi[$step], 4) : 0;

// Status tiap titik pada jalur: done / active / todo
function node_state($n, $step) {
    if ($n == 1) return ($step == 1) ? 'active' : 'done';
    if ($n == 4) return ($step == 4) ? 'done' : 'todo';
    return ($step > $n) ? 'done' : (($step == $n) ? 'active' : 'todo');
}
$label_langkah = [1 => 'Isi Form', 2 => 'Verifikasi', 3 => 'Pembayaran', 4 => 'Selesai'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Wali Murid - PAUDQu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;700;800&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="assets/js/tw-config.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/paudqu.css">
    <style>body.modal-open { overflow: hidden; }</style>
</head>
<body class="font-body flex h-screen overflow-hidden">

    <!-- SIDEBAR -->
    <aside class="sidebar w-64 hidden md:flex flex-col shrink-0">
        <div class="p-5 flex items-center gap-3 border-b border-white/15">
            <span class="bg-white rounded-xl p-1 border-2 border-white shrink-0"><?= logo_tag($sekolah, 'w-10 h-10') ?></span>
            <div class="min-w-0">
                <p class="font-display font-extrabold leading-tight truncate"><?= e($sekolah['nama_sekolah']) ?></p>
                <p class="text-xs text-slate-300 font-semibold">Panel Wali</p>
            </div>
        </div>
        <nav class="flex-1 p-4 space-y-2">
            <a href="#" class="side-link active"><i class="fas fa-home"></i> <span>Dashboard</span></a>
            <a href="javascript:void(0)" onclick="openModal()" class="side-link"><i class="fas fa-user-circle"></i> <span>Profil Akun</span></a>
        </nav>
        <div class="p-4 border-t border-white/15">
            <a href="logout.php" class="side-link" style="color:#FFB4AB"><i class="fas fa-sign-out-alt"></i> <span>Keluar</span></a>
        </div>
    </aside>

    <main class="flex-1 flex flex-col overflow-y-auto">

        <!-- Header mobile -->
        <header class="bg-white border-b-[3px] border-ink p-3 md:hidden flex justify-between items-center sticky top-0 z-10">
            <span class="flex items-center gap-2 font-display font-extrabold"><?= logo_tag($sekolah, 'w-9 h-9') ?> <?= e($sekolah['nama_sekolah']) ?></span>
            <div class="flex items-center gap-2">
                <button onclick="openModal()" class="btn btn-sm btn-icon" aria-label="Profil akun"><i class="fas fa-user-circle"></i></button>
                <a href="logout.php" class="btn btn-sm btn-icon btn-coral" aria-label="Keluar"><i class="fas fa-sign-out-alt"></i></a>
            </div>
        </header>

        <div class="p-5 md:p-10 max-w-5xl mx-auto w-full">

            <!-- Sapaan -->
            <div class="sticker bg-sun p-5 md:p-6 mb-8 flex items-center gap-4 overflow-hidden relative" style="background:var(--sun)">
                <img src="assets/img/mascot.svg" alt="" class="w-16 md:w-20 shrink-0 bob">
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold">Assalamualaikum, <?= e($_SESSION['nama_wali']); ?></h1>
                    <p class="font-bold text-sm md:text-base">Pantau status pendaftaran putra-putri Anda di sini.</p>
                </div>
            </div>

            <!-- Jalur progres -->
            <?php if($step != 99): ?>
            <div class="sticker px-3 md:px-8 pb-6 mb-8">
                <div class="trail" style="--p:<?= $p ?>">
                    <div class="trail-line"></div>
                    <div class="trail-fill"></div>
                    <div class="trail-mascot" style="top:.1rem"><img src="assets/img/mascot.svg" alt="Posisi Anda saat ini"></div>
                    <?php for($n = 1; $n <= 4; $n++): $st = node_state($n, $step); ?>
                    <div class="node node-<?= $st ?>">
                        <div class="node-dot"><?= ($st == 'done') ? '<i class="fas fa-check"></i>' : $n ?></div>
                        <span class="t"><?= $label_langkah[$n] ?></span>
                    </div>
                    <?php endfor; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if (!$sudah_daftar): ?>
                <div class="sticker p-8 md:p-10 text-center">
                    <img src="assets/img/mascot.svg" alt="" class="w-28 mx-auto mb-4 bob">
                    <h2 class="text-2xl font-extrabold mb-2">Mari Mulai Pendaftaran</h2>
                    <p class="font-semibold mb-7 max-w-md mx-auto" style="color:var(--ink-soft)">Silakan lengkapi data diri anak dan orang tua untuk memulai proses seleksi masuk <?= e($sekolah['nama_sekolah']) ?>.</p>
                    <a href="form_pendaftaran.php" class="btn btn-sun btn-lg">Isi Formulir Pendaftaran <i class="fas fa-arrow-right"></i></a>
                </div>

            <?php else: ?>

                <div class="sticker overflow-hidden mb-6">
                    <div class="p-5 md:p-6 flex flex-col md:flex-row items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <?php if($data['file_foto']): ?>
                                <img src="uploads/<?= e($data['file_foto']) ?>" alt="Foto anak" class="w-20 h-20 rounded-full object-cover border-[3px] border-ink shadow-[3px_3px_0_#1B2559]">
                            <?php else: ?>
                                <div class="w-20 h-20 bg-cloud-deep rounded-full border-[3px] border-ink flex items-center justify-center"><i class="fas fa-user text-3xl"></i></div>
                            <?php endif; ?>
                            <div>
                                <h2 class="text-2xl font-extrabold"><?= e($data['nama_lengkap_anak']) ?></h2>
                                <p class="text-sm font-bold" style="color:var(--ink-soft)">No. Pendaftaran: #<?= str_pad($data['id'], 4, '0', STR_PAD_LEFT); ?></p>
                            </div>
                        </div>

                        <div class="text-center md:text-right">
                            <p class="text-sm font-bold mb-1" style="color:var(--ink-soft)">Status Saat Ini:</p>
                            <?php if($step == 2): ?>
                                <span class="chip chip-sun !text-sm !px-4 !py-1.5"><i class="fas fa-clock"></i> Menunggu Verifikasi</span>
                            <?php elseif($step == 3): ?>
                                <?php if($data['status_bayar'] == 'Pending'): ?>
                                    <span class="chip chip-cloud !text-sm !px-4 !py-1.5"><i class="fas fa-spinner fa-spin"></i> Verifikasi Pembayaran</span>
                                <?php else: ?>
                                    <span class="chip chip-mint !text-sm !px-4 !py-1.5"><i class="fas fa-check-circle"></i> Diterima</span>
                                <?php endif; ?>
                            <?php elseif($step == 4): ?>
                                <span class="chip chip-mint !text-sm !px-4 !py-1.5"><i class="fas fa-award"></i> Resmi Terdaftar</span>
                            <?php elseif($step == 99): ?>
                                <span class="chip chip-coral !text-sm !px-4 !py-1.5"><i class="fas fa-times-circle"></i> Maaf, Tidak Lolos</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="p-5 md:p-6 border-t-[3px] border-ink" style="background:var(--cloud)">
                        <?php if($step == 2): ?>
                            <div class="flex items-start gap-3">
                                <i class="fas fa-info-circle mt-1"></i>
                                <div><p class="font-extrabold">Formulir sedang ditinjau.</p><p class="text-sm font-semibold">Admin sedang mengecek data.</p></div>
                            </div>
                        <?php elseif($step == 3): ?>
                             <?php if($data['status_bayar'] == 'Pending'): ?>
                                <div class="flex items-start gap-3"><i class="fas fa-wallet mt-1"></i><div><p class="font-extrabold">Bukti Pembayaran Dicek.</p></div></div>
                             <?php else: ?>
                                <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                                    <div><p class="font-extrabold text-xl">Selamat! Diterima.</p><p class="text-sm font-semibold">Silakan bayar daftar ulang.</p></div>
                                    <a href="form_pembayaran.php?id=<?= (int)$data['id'] ?>" class="btn btn-mint btn-lg pulse-ring"><i class="fas fa-credit-card"></i> Bayar Sekarang</a>
                                </div>
                             <?php endif; ?>
                        <?php elseif($step == 4): ?>
                            <div class="text-center md:text-left flex flex-col md:flex-row justify-between items-center gap-4">
                                <div><p class="font-extrabold text-xl mb-1">Alhamdulillah, Selesai!</p><p class="text-sm font-semibold">Resmi terdaftar.</p></div>
                                <a href="cetak_bukti.php?id=<?= (int)$data['id'] ?>" target="_blank" class="btn btn-sun"><i class="fas fa-print"></i> Cetak Surat Penerimaan</a>
                            </div>
                        <?php elseif($step == 99): ?>
                            <div class="flex items-start gap-3">
                                <i class="fas fa-heart mt-1"></i>
                                <div><p class="font-extrabold">Mohon maaf, pendaftaran belum dapat kami terima.</p><p class="text-sm font-semibold">Silakan hubungi pihak sekolah untuk informasi lebih lanjut.</p></div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="sticker p-5 md:p-6">
                    <h3 class="font-extrabold text-xl mb-4 pb-2 border-b-[3px] border-dashed border-ink/30"><i class="fas fa-clipboard-list mr-2"></i>Ringkasan Data Pendaftaran</h3>
                    <div class="grid md:grid-cols-2 gap-5 text-sm">
                        <div><p class="font-bold" style="color:var(--ink-soft)">Nama Lengkap</p><p class="font-extrabold"><?= e($data['nama_lengkap_anak']) ?></p></div>
                        <div>
                            <p class="font-bold" style="color:var(--ink-soft)">Tempat, Tanggal Lahir</p>
                            <p class="font-extrabold"><?= e($data['tempat_lahir']) . ', ' . tgl_indo($data['tanggal_lahir']) ?></p>
                        </div>
                        <div><p class="font-bold" style="color:var(--ink-soft)">Jenis Kelamin</p><p class="font-extrabold"><?= e($data['jenis_kelamin']) ?></p></div>
                        <div><p class="font-bold" style="color:var(--ink-soft)">Pilihan Kelas</p><p class="font-extrabold"><?= !empty($data['pilihan_kelas']) ? e($data['pilihan_kelas']) : '-' ?></p></div>
                        <div><p class="font-bold" style="color:var(--ink-soft)">Nama Ayah</p><p class="font-extrabold"><?= e($data['nama_ayah']) ?></p></div>
                        <div><p class="font-bold" style="color:var(--ink-soft)">Nama Ibu</p><p class="font-extrabold"><?= e($data['nama_ibu']) ?></p></div>
                        <div class="md:col-span-2"><p class="font-bold" style="color:var(--ink-soft)">Kontak</p><p class="font-extrabold"><?= e($data['nomor_kontak']) ?></p></div>
                        <div class="md:col-span-2"><p class="font-bold" style="color:var(--ink-soft)">Alamat Lengkap</p><p class="font-bold p-3 rounded-2xl border-2 border-ink mt-1" style="background:var(--sun-soft)"><?= !empty($data['alamat_rumah']) ? e($data['alamat_rumah']) : '-' ?></p></div>
                    </div>
                </div>

            <?php endif; ?>

        </div>
    </main>

    <!-- MODAL PROFIL -->
    <div id="modalProfil" data-modal class="fixed inset-0 bg-ink/70 hidden items-center justify-center z-50 p-4">
        <div class="sticker w-full max-w-md md:max-w-lg relative overflow-hidden pop-in max-h-[92vh] overflow-y-auto">

            <div class="bg-sun border-b-[3px] border-ink p-4 flex justify-between items-center">
                <h3 class="font-extrabold text-xl">Profil Calon Siswa &amp; Wali</h3>
                <button onclick="closeModal()" class="btn btn-sm btn-icon btn-coral" aria-label="Tutup">&times;</button>
            </div>

            <div class="p-6">
                <div class="flex flex-col items-center justify-center mb-6">
                    <?php if($sudah_daftar && !empty($data['file_foto'])): ?>
                        <img src="uploads/<?= e($data['file_foto']) ?>" alt="Foto anak" class="w-28 h-28 rounded-full object-cover border-[3px] border-ink shadow-[4px_4px_0_#1B2559]">
                    <?php else: ?>
                        <div class="w-24 h-24 bg-cloud-deep rounded-full flex items-center justify-center border-[3px] border-ink">
                            <i class="fas fa-camera text-3xl"></i>
                        </div>
                        <p class="text-xs font-bold mt-2" style="color:var(--ink-soft)">Belum ada foto</p>
                    <?php endif; ?>
                </div>

                <div class="mb-6">
                    <p class="text-xs font-extrabold mb-2" style="color:var(--ink-soft)">Data Anak</p>
                    <div class="p-4 rounded-2xl border-2 border-ink space-y-2 text-sm" style="background:var(--cloud)">
                        <?php if($sudah_daftar): ?>
                            <div class="flex justify-between gap-4">
                                <span class="font-semibold">Nama:</span>
                                <span class="font-extrabold text-right"><?= e($data['nama_lengkap_anak']) ?></span>
                            </div>
                            <div class="flex justify-between gap-4">
                                <span class="font-semibold">Tempat, Tanggal Lahir:</span>
                                <span class="font-extrabold text-right"><?= e($data['tempat_lahir']) . ', ' . tgl_indo($data['tanggal_lahir']) ?></span>
                            </div>
                            <div class="flex justify-between gap-4">
                                <span class="font-semibold">Kelamin:</span>
                                <span class="font-extrabold"><?= e($data['jenis_kelamin']) ?></span>
                            </div>
                        <?php else: ?>
                            <p class="text-center italic font-semibold">Belum melakukan pendaftaran</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div>
                    <p class="text-xs font-extrabold mb-2" style="color:var(--ink-soft)">Akun Wali Murid</p>
                    <div class="space-y-3 text-sm">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-mint rounded-full border-2 border-ink flex items-center justify-center"><i class="fas fa-user"></i></div>
                            <div>
                                <p class="text-xs font-semibold" style="color:var(--ink-soft)">Nama Wali</p>
                                <p class="font-extrabold"><?= e($_SESSION['nama_wali']) ?></p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-grape-soft rounded-full border-2 border-ink flex items-center justify-center"><i class="fas fa-envelope"></i></div>
                            <div>
                                <p class="text-xs font-semibold" style="color:var(--ink-soft)">Email / Username</p>
                                <?php 
                                    $q_user = mysqli_query($conn, "SELECT email_telepon FROM users WHERE id='$id_user'");
                                    $user_data = mysqli_fetch_assoc($q_user);
                                ?>
                                <p class="font-extrabold"><?= e($user_data['email_telepon']) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/paudqu.js"></script>
    <script>
        function openModal() {
            document.getElementById('modalProfil').classList.remove('hidden');
            document.getElementById('modalProfil').classList.add('flex');
            document.body.classList.add('modal-open'); 
        }

        function closeModal() {
            document.getElementById('modalProfil').classList.add('hidden');
            document.getElementById('modalProfil').classList.remove('flex');
            document.body.classList.remove('modal-open');
        }
        
        window.onclick = function(event) {
            var modal = document.getElementById('modalProfil');
            if (event.target == modal) {
                closeModal();
            }
        }
        <?php if($step == 4): ?>
        PAUDQU.confettiOnce('paudqu-selesai');
        <?php endif; ?>
    </script>

</body>
</html>
