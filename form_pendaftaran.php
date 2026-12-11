<?php
session_start();
include 'koneksi.php';
include 'helpers.php';

// Cek login
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit;
}

// Satu akun satu pendaftaran: jika sudah mendaftar, kembali ke dashboard
$cek_daftar = mysqli_query($conn, "SELECT id FROM pendaftaran WHERE user_id = '" . (int)$_SESSION['user_id'] . "'");
if (mysqli_num_rows($cek_daftar) > 0) {
    header("Location: dashboard_siswa.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran - PAUDQu Al-Ikhlas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;700;800&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="assets/js/tw-config.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/paudqu.css">
</head>
<body class="font-body py-8">

    <div class="container mx-auto px-4 max-w-4xl">
        <div class="mb-6 flex flex-col sm:flex-row justify-between sm:items-center gap-3">
            <div class="flex items-center gap-3">
                <img src="assets/img/mascot.svg" alt="" class="w-14 bob">
                <h2 class="text-2xl md:text-3xl font-extrabold">Formulir Pendaftaran Murid Baru</h2>
            </div>
            <a href="dashboard_siswa.php" class="btn btn-sm self-start sm:self-auto"><i class="fas fa-arrow-left"></i> Kembali ke Dashboard</a>
        </div>

        <form action="proses_daftar.php" method="POST" enctype="multipart/form-data"
              onsubmit="var b=this.querySelector('[name=kirim]');b.style.pointerEvents='none';b.querySelector('span').textContent='Mengirim...';">

            <!-- DATA ANAK -->
            <div class="sticker p-6 md:p-8 mb-7">
                <div class="flex items-center gap-3 mb-6">
                    <span class="w-11 h-11 rounded-2xl border-[3px] border-ink bg-cloud-deep grid place-items-center"><i class="fas fa-child"></i></span>
                    <h3 class="text-xl md:text-2xl font-extrabold">Data Anak &amp; Pilihan Kelas</h3>
                </div>

                <div class="mb-7">
                    <p class="label mb-3">Pilih Jenjang Kelas <span style="color:var(--coral)">*</span></p>
                    <div class="grid md:grid-cols-2 gap-4">
                        <label class="choice">
                            <input type="radio" name="pilihan_kelas" value="Kelas A" required>
                            <div class="choice-body">
                                <span class="w-12 h-12 shrink-0 rounded-2xl border-[3px] border-ink bg-cloud-deep grid place-items-center font-display font-extrabold text-2xl">A</span>
                                <div><h4 class="font-extrabold text-lg">Kelas A</h4><p class="text-xs font-bold" style="color:var(--ink-soft)">Untuk Usia 4 - 5 Tahun</p></div>
                                <span class="tick"><i class="fas fa-check"></i></span>
                            </div>
                        </label>
                        <label class="choice">
                            <input type="radio" name="pilihan_kelas" value="Kelas B" required>
                            <div class="choice-body">
                                <span class="w-12 h-12 shrink-0 rounded-2xl border-[3px] border-ink bg-mint grid place-items-center font-display font-extrabold text-2xl">B</span>
                                <div><h4 class="font-extrabold text-lg">Kelas B</h4><p class="text-xs font-bold" style="color:var(--ink-soft)">Untuk Usia 5 - 6 Tahun</p></div>
                                <span class="tick"><i class="fas fa-check"></i></span>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-5">
                    <div class="md:col-span-2">
                        <label class="label" for="nama_anak">Nama Lengkap Anak</label>
                        <input type="text" id="nama_anak" name="nama_anak" required class="field" placeholder="Sesuai Akta Kelahiran">
                    </div>
                    <div>
                        <label class="label" for="tempat_lahir">Tempat Lahir</label>
                        <input type="text" id="tempat_lahir" name="tempat_lahir" required class="field" placeholder="Contoh: Bandung">
                    </div>
                    <div>
                        <label class="label" for="tgl_lahir">Tanggal Lahir</label>
                        <input type="date" id="tgl_lahir" name="tgl_lahir" required class="field">
                    </div>
                    <div>
                        <p class="label">Jenis Kelamin</p>
                        <div class="flex gap-3">
                            <label class="choice choice-pill"><input type="radio" name="jenis_kelamin" value="Laki-laki" required><div class="choice-body"><i class="fas fa-mars"></i> Laki-laki</div></label>
                            <label class="choice choice-pill"><input type="radio" name="jenis_kelamin" value="Perempuan" required><div class="choice-body"><i class="fas fa-venus"></i> Perempuan</div></label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- DATA ORANG TUA -->
            <div class="sticker p-6 md:p-8 mb-7">
                <div class="flex items-center gap-3 mb-6">
                    <span class="w-11 h-11 rounded-2xl border-[3px] border-ink bg-mint grid place-items-center"><i class="fas fa-user-friends"></i></span>
                    <h3 class="text-xl md:text-2xl font-extrabold">Data Orang Tua</h3>
                </div>

                <div class="grid md:grid-cols-2 gap-5">
                    <div>
                        <label class="label" for="nama_ayah">Nama Ayah</label>
                        <input type="text" id="nama_ayah" name="nama_ayah" required class="field">
                    </div>
                    <div>
                        <label class="label" for="pkj_ayah">Pekerjaan Ayah</label>
                        <input type="text" id="pkj_ayah" name="pkj_ayah" required class="field">
                    </div>
                    <div>
                        <label class="label" for="nama_ibu">Nama Ibu</label>
                        <input type="text" id="nama_ibu" name="nama_ibu" required class="field">
                    </div>
                    <div>
                        <label class="label" for="pkj_ibu">Pekerjaan Ibu</label>
                        <input type="text" id="pkj_ibu" name="pkj_ibu" required class="field">
                    </div>
                    <div class="md:col-span-2">
                        <label class="label" for="kontak">Nomor WhatsApp Aktif</label>
                        <input type="text" id="kontak" name="kontak" required class="field" placeholder="0812xxxx">
                    </div>
                    <div class="md:col-span-2">
                        <label class="label" for="alamat">Alamat Lengkap Rumah</label>
                        <textarea id="alamat" name="alamat" required class="field" rows="3" placeholder="Nama Jalan, RT/RW, Kelurahan, Kecamatan"></textarea>
                    </div>
                </div>
            </div>

            <!-- DOKUMEN -->
            <div class="sticker p-6 md:p-8 mb-7">
                <div class="flex items-center gap-3 mb-6">
                    <span class="w-11 h-11 rounded-2xl border-[3px] border-ink bg-sun grid place-items-center"><i class="fas fa-file-upload"></i></span>
                    <h3 class="text-xl md:text-2xl font-extrabold">Upload Dokumen</h3>
                </div>

                <div class="space-y-4">
                    <div class="dropzone">
                        <label class="label" for="file_kk"><i class="fas fa-id-card mr-1"></i> Kartu Keluarga (KK)</label>
                        <input type="file" id="file_kk" name="file_kk" required data-file accept="image/*,.pdf" class="field">
                        <p class="text-xs font-bold mt-2" style="color:var(--ink-soft)" data-file-label data-default="Belum ada file dipilih">Belum ada file dipilih</p>
                    </div>
                    <div class="dropzone">
                        <label class="label" for="file_akta"><i class="fas fa-file-alt mr-1"></i> Akta Kelahiran</label>
                        <input type="file" id="file_akta" name="file_akta" required data-file accept="image/*,.pdf" class="field">
                        <p class="text-xs font-bold mt-2" style="color:var(--ink-soft)" data-file-label data-default="Belum ada file dipilih">Belum ada file dipilih</p>
                    </div>
                    <div class="dropzone">
                        <label class="label" for="file_foto"><i class="fas fa-camera mr-1"></i> Pas Foto Anak (3x4)</label>
                        <input type="file" id="file_foto" name="file_foto" required data-file accept="image/*" class="field">
                        <div class="flex items-center gap-3 mt-2">
                            <img data-preview alt="Pratinjau foto" class="hidden w-16 h-20 object-cover rounded-xl border-2 border-ink">
                            <p class="text-xs font-bold" style="color:var(--ink-soft)" data-file-label data-default="Belum ada file dipilih">Belum ada file dipilih</p>
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" name="kirim" class="btn btn-sun btn-lg w-full">
                <i class="fas fa-paper-plane"></i> <span>Kirim Pendaftaran</span>
            </button>

        </form>
    </div>
    <script src="assets/js/paudqu.js"></script>
</body>
</html>
