<?php
session_start();
include 'koneksi.php';
include 'helpers.php';

// Cek Login
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }

$id_daftar = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// 1. Ambil Data Siswa
$query_siswa = mysqli_query($conn, "SELECT * FROM pendaftaran WHERE id='$id_daftar'");
$siswa = mysqli_fetch_assoc($query_siswa);

if (!$siswa) { die("Data pendaftaran tidak ditemukan."); }

// Wali murid hanya boleh mencetak surat miliknya sendiri
if ($_SESSION['role'] != 'admin' && $siswa['user_id'] != $_SESSION['user_id']) {
    die("Anda tidak memiliki akses ke dokumen ini.");
}

// 2. Ambil Data Sekolah
$query_sekolah = mysqli_query($conn, "SELECT * FROM pengaturan WHERE id=1");
$sekolah = mysqli_fetch_assoc($query_sekolah);

// Default Value
if(empty($sekolah['nama_sekolah'])) { $sekolah['nama_sekolah'] = "PAUDQu Al-Ikhlas"; }

// Validasi Status
if ($siswa['status_pendaftaran'] != 'Diterima') {
    die("Maaf, dokumen ini hanya tersedia bagi siswa yang telah Diterima.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Bukti Penerimaan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;700;800&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="assets/js/tw-config.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/paudqu.css">
    <style>
        #print-area, #print-area h1, #print-area h2 { font-family: 'Times New Roman', Times, serif; color: #000; }
        .pita { height: 12px; background: linear-gradient(90deg, #FFC93C 0 25%, #FF7A6B 25% 50%, #5FD9A3 50% 75%, #9B7BFF 75% 100%); }
        
        /* CSS KHUSUS PRINT AGAR PAS 1 HALAMAN */
        @media print {
            @page {
                size: A4;
                margin: 0; /* Hilangkan margin default browser/printer */
            }
            body {
                margin: 0;
                padding: 0;
                background: white !important;
                -webkit-print-color-adjust: exact; print-color-adjust: exact;
            }
            .no-print {
                display: none !important; /* Hilangkan tombol saat print */
            }
            /* Reset container agar memenuhi kertas tanpa shadow/margin luar */
            #print-area {
                width: 100%;
                margin: 0;
                padding: 0;
                box-shadow: none !important;
                border: none !important;
                border-radius: 0;
                min-height: auto; /* Jangan paksa tinggi */
            }
            #print-area .isi { padding: 2cm; }
        }
    </style>
</head>
<body class="flex justify-center py-10 print:py-0">

    <div id="print-area" class="bg-white border-[3px] border-ink shadow-[8px_8px_0_#1B2559] w-[21cm] min-h-[29.7cm] relative max-w-full overflow-hidden">
        <div class="pita"></div>

        <div class="isi p-12">
        <div class="flex items-center justify-between border-b-4 border-black pb-4 mb-6">
            
            <div class="w-28 flex-shrink-0 flex justify-center">
                <?php if(!empty($sekolah['logo_sekolah']) && file_exists('uploads/'.$sekolah['logo_sekolah'])): ?>
                    <img src="uploads/<?= e($sekolah['logo_sekolah']) ?>" class="w-24 h-24 object-contain">
                <?php else: ?>
                    <img src="assets/img/mascot.svg" alt="" class="w-24 h-24 object-contain">
                <?php endif; ?>
            </div>
            
            <div class="text-center flex-grow px-2">
                <h1 class="text-3xl font-bold uppercase tracking-wide leading-tight mb-1"><?= e($sekolah['nama_sekolah']) ?></h1>
                <p class="text-lg leading-tight"><?= e($sekolah['alamat_sekolah'] ?? '') ?></p>
                <p class="text-sm italic text-blue-800 mt-1"><?= e($sekolah['email_sekolah'] ?? '') ?></p>
            </div>

            <div class="w-28 flex-shrink-0"></div>

        </div>

        <div class="mb-6 text-center">
            <h2 class="font-bold text-xl underline mb-2" style="font-family:inherit">SURAT KEPUTUSAN PENERIMAAN</h2>
            <p>Nomor: <?= date('Y') ?>/PPDB/<?= str_pad($siswa['id'], 3, '0', STR_PAD_LEFT) ?></p>
        </div>

        <p class="mb-4 text-justify leading-relaxed">
            Berdasarkan hasil seleksi administrasi dan verifikasi data Calon Peserta Didik Baru <b><?= e($sekolah['nama_sekolah']) ?></b> Tahun Ajaran <?= date('Y') ?>/<?= date('Y')+1 ?>, dengan ini menetapkan bahwa:
        </p>

        <table class="w-full mb-6 ml-4 text-lg">
            <tr>
                <td class="w-48 py-1 font-bold">Nama Lengkap</td>
                <td class="uppercase">: <?= e($siswa['nama_lengkap_anak']) ?></td>
            </tr>
            <tr>
                <td class="py-1 font-bold">Tempat, Tgl Lahir</td>
                <td class="capitalize">: <?= e($siswa['tempat_lahir']) ?>, <?= date('d-m-Y', strtotime($siswa['tanggal_lahir'])) ?></td>
            </tr>
            <tr>
                <td class="py-1 font-bold">Jenis Kelamin</td>
                <td>: <?= e($siswa['jenis_kelamin']) ?></td>
            </tr>
            <tr>
                <td class="py-1 font-bold">Pilihan Kelas</td>
                <td>: <?= isset($siswa['pilihan_kelas']) ? e($siswa['pilihan_kelas']) : '-' ?></td>
            </tr>
            <tr>
                <td class="py-1 font-bold">Nama Orang Tua</td>
                <td class="capitalize">: <?= e($siswa['nama_ayah']) ?> / <?= e($siswa['nama_ibu']) ?></td>
            </tr>
            <tr>
                <td class="py-1 font-bold align-top">Alamat Rumah</td>
                <td class="capitalize align-top">: <?= e($siswa['alamat_rumah']) ?></td>
            </tr>
        </table>

        <div class="border-4 border-double border-black p-4 mb-8 text-center bg-gray-50 print:bg-transparent mx-10">
            <p class="font-bold text-2xl uppercase tracking-widest">DINYATAKAN DITERIMA</p>
            <p class="text-sm italic mt-1"><?= e($sekolah['isi_kop_surat'] ?? '') ?></p>
        </div>

        <p class="mb-12 text-justify leading-relaxed">
            Demikian surat keputusan ini dibuat untuk dapat dipergunakan sebagaimana mestinya. Selamat bergabung menjadi bagian dari keluarga besar <?= e($sekolah['nama_sekolah']) ?>.
        </p>

        <div class="flex justify-end pr-10">
            <div class="text-center w-64">
                <p>Jakarta, <?= tgl_indo(date('Y-m-d')) ?></p>
                <p class="mb-24">Kepala Sekolah,</p>
                
                <p class="font-bold underline uppercase text-lg">
                    <?= !empty($sekolah['nama_kepsek']) ? e($sekolah['nama_kepsek']) : '.........................' ?>
                </p>
            </div>
        </div>
        </div>

        <div class="pita absolute bottom-0 left-0 w-full"></div>
    </div>

    <div class="no-print fixed bottom-6 left-0 w-full text-center">
        <div class="sticker inline-flex flex-col items-center gap-2 p-4">
            <button onclick="window.print()" class="btn btn-sun"><i class="fas fa-print"></i> Cetak Surat</button>
            <a href="<?= ($_SESSION['role'] == 'admin') ? 'dashboard_admin.php' : 'dashboard_siswa.php' ?>" class="text-sm font-bold hover:underline">Kembali ke Dashboard</a>
        </div>
    </div>

</body>
</html>
