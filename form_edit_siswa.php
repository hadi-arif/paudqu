<?php
session_start();
include 'koneksi.php';
include 'helpers.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header("Location: login.php"); exit; }

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pendaftaran WHERE id='$id'"));
if(!$data) { header("Location: dashboard_admin.php"); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Siswa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;700;800&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="assets/js/tw-config.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/paudqu.css">
</head>
<body class="font-body p-4 md:p-10">
    <div class="max-w-2xl mx-auto sticker p-6 md:p-8">
        <div class="flex justify-between items-center gap-3 mb-6">
            <div class="flex items-center gap-3">
                <?php if(!empty($data['file_foto'])): ?>
                    <img src="uploads/<?= e($data['file_foto']) ?>" alt="" class="w-14 h-14 rounded-full object-cover border-[3px] border-ink">
                <?php else: ?>
                    <img src="assets/img/mascot.svg" alt="" class="w-14 h-14">
                <?php endif; ?>
                <h2 class="text-2xl font-extrabold">Edit Data Siswa</h2>
            </div>
            <a href="dashboard_admin.php" class="btn btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>

        <form action="proses_edit_siswa.php" method="POST">
            <input type="hidden" name="id" value="<?= (int)$data['id'] ?>">
            
            <div class="grid md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="label" for="nama">Nama Lengkap Anak</label>
                    <input type="text" id="nama" name="nama" value="<?= e($data['nama_lengkap_anak']) ?>" class="field">
                </div>
                <div>
                    <label class="label" for="tempat">Tempat Lahir</label>
                    <input type="text" id="tempat" name="tempat" value="<?= e($data['tempat_lahir']) ?>" class="field">
                </div>
                <div>
                    <label class="label" for="tgl">Tanggal Lahir</label>
                    <input type="date" id="tgl" name="tgl" value="<?= e($data['tanggal_lahir']) ?>" class="field">
                </div>
                <div class="md:col-span-2">
                    <label class="label" for="jk">Jenis Kelamin</label>
                    <select id="jk" name="jk" class="field">
                        <option <?= $data['jenis_kelamin']=='Laki-laki'?'selected':'' ?>>Laki-laki</option>
                        <option <?= $data['jenis_kelamin']=='Perempuan'?'selected':'' ?>>Perempuan</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="label" for="alamat">Alamat Lengkap</label>
                    <textarea id="alamat" name="alamat" class="field" rows="3"><?= e($data['alamat_rumah']) ?></textarea>
                </div>
                <div>
                    <label class="label" for="ayah">Nama Ayah</label>
                    <input type="text" id="ayah" name="ayah" value="<?= e($data['nama_ayah']) ?>" class="field">
                </div>
                <div>
                    <label class="label" for="ibu">Nama Ibu</label>
                    <input type="text" id="ibu" name="ibu" value="<?= e($data['nama_ibu']) ?>" class="field">
                </div>
            </div>

            <button type="submit" name="update" class="btn btn-sun btn-lg w-full mt-7">Simpan Perubahan</button>
        </form>
    </div>
    <script src="assets/js/paudqu.js"></script>
</body>
</html>
