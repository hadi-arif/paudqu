<?php
session_start();
include 'koneksi.php';
include 'helpers.php';

// Cek Admin
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') { header("Location: login.php"); exit; }

$data_sekolah = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pengaturan WHERE id=1"));
if(empty($data_sekolah['nama_sekolah'])) { $data_sekolah['nama_sekolah'] = "PAUDQu Al-Ikhlas"; }
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Jumlah bukti pembayaran yang menunggu verifikasi (untuk lencana di menu)
$q_cek = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS n FROM pembayaran WHERE status_verifikasi='Pending'"));
$jml_bayar_cek = (int)$q_cek['n'];

// Notifikasi singkat setelah aksi (dikirim lewat ?pesan=... oleh file proses)
$notif_map = [
    'sukses'            => 'Status pendaftaran berhasil diperbarui.',
    'sukses_edit'       => 'Data siswa berhasil diperbarui.',
    'sukses_hapus_total'=> 'Data siswa beserta akunnya berhasil dihapus.'
];
$notif = (isset($_GET['pesan']) && isset($notif_map[$_GET['pesan']])) ? $notif_map[$_GET['pesan']] : '';

$menu = [
    'dashboard' => ['Data Pendaftar', 'fa-users', 'Data'],
    'pesan'     => ['Pesan Masuk',    'fa-envelope', 'Pesan'],
    'laporan'   => ['Laporan PPDB',   'fa-file-alt', 'Laporan'],
    'pengaturan'=> ['Pengaturan',     'fa-cogs', 'Atur'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - <?= e($data_sekolah['nama_sekolah']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;700;800&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="assets/js/tw-config.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/paudqu.css">
    <style>
        body.modal-active { overflow-x: hidden; overflow-y: hidden !important; }
        @media print {
            .no-print, aside, nav, .filter-box, button, .sidebar-area, .toast { display: none !important; }
            body { background-color: white !important; }
            main { margin: 0 !important; padding: 0 !important; width: 100% !important; }
            * { -webkit-print-color-adjust: exact !important; color: black !important; }
        }
    </style>
</head>
<body class="font-body flex h-screen overflow-hidden">

    <?php if($notif): ?>
        <div class="toast sticker bg-mint px-5 py-3 font-extrabold flex items-center gap-2" data-toast style="background:var(--mint)"><i class="fas fa-check-circle"></i> <?= e($notif) ?></div>
    <?php endif; ?>

    <!-- SIDEBAR -->
    <aside class="sidebar hidden md:flex w-64 flex-col shadow-2xl z-20 print:hidden sidebar-area h-full shrink-0">
        <div class="p-5 flex items-center gap-3 border-b border-white/15">
            <span class="bg-white rounded-xl p-1 border-2 border-white shrink-0"><?= logo_tag($data_sekolah, 'w-11 h-11') ?></span>
            <div class="overflow-hidden">
                <h1 class="font-display font-extrabold text-sm leading-tight truncate"><?= e($data_sekolah['nama_sekolah']) ?></h1>
                <p class="text-xs text-slate-300 font-semibold">Panel Admin</p>
            </div>
        </div>

        <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
            <?php foreach($menu as $key => $m): ?>
            <a href="dashboard_admin.php?page=<?= $key ?>" class="side-link <?= $page==$key ? 'active' : '' ?>">
                <i class="fas <?= $m[1] ?>"></i> <span><?= $m[0] ?></span>
                <?php if($key=='dashboard' && $jml_bayar_cek > 0): ?>
                    <span class="chip chip-coral !text-[10px] !px-2 !py-0 ml-auto" title="Bukti pembayaran menunggu verifikasi"><?= $jml_bayar_cek ?></span>
                <?php endif; ?>
            </a>
            <?php endforeach; ?>
        </nav>
        <div class="p-4 border-t border-white/15">
            <a href="logout.php" class="side-link" style="color:#FFB4AB"><i class="fas fa-sign-out-alt"></i> <span>Keluar</span></a>
        </div>
    </aside>

    <main class="flex-1 overflow-x-hidden overflow-y-auto p-4 md:p-8 print:bg-white print:p-0 print:w-full">

        <!-- Header & menu mobile -->
        <div class="md:hidden flex justify-between items-center mb-4 sticky top-0 z-10 py-2 border-b-[3px] border-ink bg-cloud print:hidden">
            <h1 class="font-display font-extrabold text-lg flex items-center gap-2"><img src="assets/img/mascot.svg" alt="" class="w-8 h-8"> Admin Panel</h1>
            <a href="logout.php" class="btn btn-sm btn-coral">Logout</a>
        </div>
        <div class="md:hidden grid grid-cols-4 gap-2 mb-6 print:hidden">
            <?php foreach($menu as $key => $m): ?>
            <a href="?page=<?= $key ?>" class="sticker-flat flex flex-col items-center justify-center p-2 text-center <?= $page==$key ? '!bg-sun shadow-[3px_3px_0_#1B2559]' : '' ?>">
                <i class="fas <?= $m[1] ?> text-lg mb-1"></i>
                <span class="text-[10px] font-extrabold"><?= $m[2] ?></span>
            </a>
            <?php endforeach; ?>
        </div>

        <?php if($page == 'dashboard'): 
            $query = mysqli_query($conn, "SELECT p.*, b.status_verifikasi, b.bukti_pembayaran, b.id as id_bayar FROM pendaftaran p LEFT JOIN pembayaran b ON p.id = b.pendaftaran_id ORDER BY p.id DESC");
            $data_pendaftar = [];
            while($d = mysqli_fetch_assoc($query)) { $data_pendaftar[] = $d; }

            // Ringkasan angka
            $stat = ['total' => count($data_pendaftar), 'pending' => 0, 'diterima' => 0, 'ditolak' => 0];
            foreach($data_pendaftar as $r) {
                if($r['status_pendaftaran'] == 'Diterima') $stat['diterima']++;
                elseif($r['status_pendaftaran'] == 'Ditolak') $stat['ditolak']++;
                else $stat['pending']++;
            }
        ?>
            <h2 class="text-2xl md:text-3xl font-extrabold mb-5 print:hidden">Manajemen Data Pendaftar</h2>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6 print:hidden">
                <div class="stat" style="background:var(--cloud-deep)"><b><?= $stat['total'] ?></b><span class="font-extrabold text-sm"><i class="fas fa-users mr-1"></i> Total Pendaftar</span></div>
                <div class="stat" style="background:var(--sun)"><b><?= $stat['pending'] ?></b><span class="font-extrabold text-sm"><i class="fas fa-clock mr-1"></i> Menunggu</span></div>
                <div class="stat" style="background:var(--mint)"><b><?= $stat['diterima'] ?></b><span class="font-extrabold text-sm"><i class="fas fa-check-circle mr-1"></i> Diterima</span></div>
                <div class="stat" style="background:var(--coral)"><b><?= $stat['ditolak'] ?></b><span class="font-extrabold text-sm"><i class="fas fa-times-circle mr-1"></i> Ditolak</span></div>
            </div>

            <?php if($jml_bayar_cek > 0): ?>
            <div class="sticker-flat flex items-center gap-3 p-3 mb-6 print:hidden" style="background:var(--sun-soft)">
                <img src="assets/img/mascot.svg" alt="" class="w-9 h-9">
                <p class="font-bold text-sm"><?= $jml_bayar_cek ?> bukti pembayaran menunggu verifikasi. Klik tombol <b>Verif</b> pada baris siswa terkait.</p>
            </div>
            <?php endif; ?>

            <?php if($stat['total'] == 0): ?>
                <div class="sticker text-center p-10 print:hidden">
                    <img src="assets/img/mascot.svg" alt="" class="w-24 mx-auto mb-3 bob">
                    <h3 class="font-extrabold text-xl">Belum ada pendaftar</h3>
                    <p class="font-semibold text-sm" style="color:var(--ink-soft)">Data siswa baru akan muncul di sini setelah wali murid mengirim formulir.</p>
                </div>
            <?php else: ?>

            <!-- Pencarian & filter -->
            <div class="sticker-flat p-3 mb-5 flex flex-col md:flex-row gap-3 print:hidden filter-box">
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4"><i class="fas fa-search"></i></span>
                    <input type="search" id="cari" oninput="filterRows()" class="field !pl-11" placeholder="Cari nama siswa atau alamat...">
                </div>
                <select id="filterStatus" onchange="filterRows()" class="field md:!w-56" aria-label="Filter status">
                    <option value="">Semua status</option>
                    <option value="Pending">Menunggu</option>
                    <option value="Diterima">Diterima</option>
                    <option value="Ditolak">Ditolak</option>
                </select>
            </div>
            <div id="kosong" class="hidden sticker-flat text-center p-8 font-extrabold print:hidden">Tidak ada data yang cocok dengan pencarian.</div>
            
            <!-- Tampilan kartu (mobile) -->
            <div class="md:hidden space-y-4 print:hidden">
                <?php foreach($data_pendaftar as $row): ?>
                <div data-row data-status="<?= e($row['status_pendaftaran']) ?>" data-search="<?= e($row['nama_lengkap_anak'].' '.$row['alamat_rumah']) ?>" class="sticker p-5 relative overflow-hidden">
                    <div class="flex justify-between items-start gap-3 mb-3 border-b-[3px] border-dashed border-ink/25 pb-3">
                        <div class="flex items-center gap-3">
                            <?php if(!empty($row['file_foto'])): ?>
                                <img src="uploads/<?= e($row['file_foto']) ?>" alt="" class="w-12 h-12 rounded-full object-cover border-2 border-ink">
                            <?php else: ?>
                                <div class="w-12 h-12 rounded-full border-2 border-ink bg-cloud-deep grid place-items-center"><i class="fas fa-user"></i></div>
                            <?php endif; ?>
                            <div>
                                <h3 class="font-extrabold text-lg"><?= e($row['nama_lengkap_anak']) ?></h3>
                                <?php if($row['pilihan_kelas'] == 'Kelas A'): ?>
                                    <span class="chip chip-cloud !text-[10px] !py-0">Kelas A</span>
                                <?php else: ?>
                                    <span class="chip chip-mint !text-[10px] !py-0">Kelas B</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php if($row['status_pendaftaran']=='Diterima'): ?>
                            <span class="chip chip-mint">Diterima</span>
                        <?php elseif($row['status_pendaftaran']=='Ditolak'): ?>
                            <span class="chip chip-coral">Ditolak</span>
                        <?php else: ?>
                            <span class="chip chip-sun">Pending</span>
                        <?php endif; ?>
                    </div>

                    <div class="space-y-2 text-sm font-semibold mb-4">
                        <p><i class="fas fa-map-marker-alt w-5 text-center" style="color:var(--coral)"></i> <?= e($row['alamat_rumah']) ?></p>
                        <div class="flex gap-2 pl-6">
                            <a href="uploads/<?= e($row['file_kk']) ?>" target="_blank" class="chip chip-cloud">Lihat KK</a>
                            <a href="uploads/<?= e($row['file_akta']) ?>" target="_blank" class="chip chip-mint">Lihat Akta</a>
                        </div>
                        
                        <div class="flex items-center gap-2 mt-3 p-2.5 rounded-2xl border-2 border-ink" style="background:var(--cloud)">
                            <i class="fas fa-wallet"></i>
                            <?php if($row['status_pendaftaran']=='Diterima'): ?>
                                <?php if($row['bukti_pembayaran']): ?>
                                    <button onclick="lihatBukti('uploads/<?= e($row['bukti_pembayaran']) ?>')" class="font-extrabold text-xs underline">Cek Bukti</button>
                                    <?php if($row['status_verifikasi']=='Pending'): ?>
                                        <a href="verifikasi_bayar.php?id=<?= (int)$row['id_bayar'] ?>" class="btn btn-sm btn-sun !py-0.5 !text-xs ml-auto">Verif</a>
                                    <?php else: ?>
                                        <span class="chip chip-mint ml-auto">LUNAS</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-xs italic ml-auto">Belum Bayar</span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="text-xs ml-auto">-</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 mt-4">
                        <?php if($row['status_pendaftaran']=='Pending'): ?>
                            <a href="update_status.php?id=<?= (int)$row['id'] ?>&s=Diterima" onclick="return confirm('Terima siswa ini?')" class="btn btn-sm btn-mint">Terima</a>
                            <a href="update_status.php?id=<?= (int)$row['id'] ?>&s=Ditolak" onclick="return confirm('Tolak siswa ini?')" class="btn btn-sm btn-coral">Tolak</a>
                        <?php else: ?>
                            <a href="form_edit_siswa.php?id=<?= (int)$row['id'] ?>" class="btn btn-sm btn-sun"><i class="fas fa-edit"></i> Edit</a>
                            <a href="hapus_siswa.php?id=<?= (int)$row['id'] ?>" onclick="return confirm('Hapus data ini permanen?')" class="btn btn-sm btn-coral"><i class="fas fa-trash"></i> Hapus</a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Tampilan tabel (desktop) -->
            <div class="hidden md:block sticker overflow-hidden print:hidden">
                <table class="tbl w-full border-collapse">
                    <thead>
                        <tr>
                            <th>Identitas Siswa</th>
                            <th>Kelas</th>
                            <th>Status</th>
                            <th>Pembayaran</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($data_pendaftar as $row): ?>
                        <tr data-row data-status="<?= e($row['status_pendaftaran']) ?>" data-search="<?= e($row['nama_lengkap_anak'].' '.$row['alamat_rumah']) ?>">
                            <td>
                                <div class="flex gap-3">
                                    <?php if(!empty($row['file_foto'])): ?>
                                        <img src="uploads/<?= e($row['file_foto']) ?>" alt="" class="w-12 h-12 rounded-full object-cover border-2 border-ink shrink-0">
                                    <?php else: ?>
                                        <div class="w-12 h-12 rounded-full border-2 border-ink bg-cloud-deep grid place-items-center shrink-0"><i class="fas fa-user"></i></div>
                                    <?php endif; ?>
                                    <div>
                                        <p class="font-extrabold"><?= e($row['nama_lengkap_anak']) ?></p>
                                        <p class="text-xs font-semibold mb-1" style="color:var(--ink-soft)"><i class="fas fa-map-marker-alt"></i> <?= e($row['alamat_rumah']) ?></p>
                                        <div class="flex gap-2 mt-2">
                                            <a href="uploads/<?= e($row['file_kk']) ?>" target="_blank" class="chip chip-cloud !text-xs">KK</a>
                                            <a href="uploads/<?= e($row['file_akta']) ?>" target="_blank" class="chip chip-mint !text-xs">Akta</a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <?php if($row['pilihan_kelas'] == 'Kelas A'): ?>
                                    <span class="chip chip-cloud">Kelas A</span>
                                <?php else: ?>
                                    <span class="chip chip-mint">Kelas B</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($row['status_pendaftaran']=='Pending'): ?>
                                    <span class="chip chip-sun">Menunggu</span>
                                    <div class="mt-2 flex gap-2">
                                        <a href="update_status.php?id=<?= (int)$row['id'] ?>&s=Diterima" onclick="return confirm('Terima?')" class="btn btn-sm btn-mint !py-0.5 !text-xs">Terima</a>
                                        <a href="update_status.php?id=<?= (int)$row['id'] ?>&s=Ditolak" onclick="return confirm('Tolak?')" class="btn btn-sm btn-coral !py-0.5 !text-xs">Tolak</a>
                                    </div>
                                <?php elseif($row['status_pendaftaran']=='Diterima'): ?>
                                    <span class="chip chip-mint">Diterima</span>
                                <?php else: ?>
                                    <span class="chip chip-coral">Ditolak</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($row['status_pendaftaran']=='Diterima'): ?>
                                    <?php if($row['bukti_pembayaran']): ?>
                                        <div class="flex items-center gap-2">
                                            <button onclick="lihatBukti('uploads/<?= e($row['bukti_pembayaran']) ?>')" class="btn btn-icon btn-cloud" aria-label="Lihat bukti"><i class="fas fa-eye"></i></button>
                                            <?php if($row['status_verifikasi']=='Pending'): ?>
                                                <a href="verifikasi_bayar.php?id=<?= (int)$row['id_bayar'] ?>" class="btn btn-sm btn-sun !py-0.5 !text-xs">Verif</a>
                                            <?php else: ?>
                                                <span class="chip chip-mint">Lunas</span>
                                            <?php endif; ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-xs italic font-semibold">Belum bayar</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span>-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="flex justify-center gap-2">
                                    <a href="form_edit_siswa.php?id=<?= (int)$row['id'] ?>" class="btn btn-icon btn-sun" aria-label="Edit"><i class="fas fa-pencil-alt"></i></a>
                                    <a href="hapus_siswa.php?id=<?= (int)$row['id'] ?>" onclick="return confirm('Hapus data?')" class="btn btn-icon btn-coral" aria-label="Hapus"><i class="fas fa-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>

        <?php elseif($page == 'pesan'): 
            $query_pesan = mysqli_query($conn, "SELECT * FROM pesan ORDER BY id DESC");
        ?>
            <h2 class="text-2xl md:text-3xl font-extrabold mb-6 print:hidden">Pesan Masuk</h2>
            <div class="grid gap-5 print:hidden">
                <?php $i = 0; while($msg = mysqli_fetch_assoc($query_pesan)): $i++; ?>
                <div class="sticker p-5 md:p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <h4 class="font-extrabold text-xl"><?= e($msg['nama_pengirim']) ?></h4>
                            <span class="chip chip-cloud !text-[11px]"><?= e($msg['tanggal']) ?></span>
                        </div>
                        <p class="text-sm font-bold mb-3"><i class="fas fa-phone-alt mr-1" style="color:#12A66A"></i> <?= e($msg['no_hp']) ?></p>
                        <p class="font-semibold text-sm p-3 rounded-2xl border-2 border-ink" style="background:var(--sun-soft)">"<?= e($msg['isi_pesan']) ?>"</p>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <a href="https://wa.me/62<?= e(substr($msg['no_hp'], 1)) ?>?text=<?= rawurlencode('Halo ' . $msg['nama_pengirim'] . ', terima kasih telah menghubungi kami.') ?>" target="_blank" rel="noopener" class="btn btn-mint btn-sm">
                            <i class="fab fa-whatsapp text-lg"></i> Balas
                        </a>
                        <a href="hapus_pesan.php?id=<?= (int)$msg['id'] ?>" onclick="return confirm('Hapus pesan ini?')" class="btn btn-icon btn-coral" title="Hapus Pesan" aria-label="Hapus pesan"><i class="fas fa-trash-alt"></i></a>
                    </div>
                </div>
                <?php endwhile; ?>
                <?php if(mysqli_num_rows($query_pesan) == 0): ?>
                    <div class="sticker text-center p-10">
                        <img src="assets/img/mascot.svg" alt="" class="w-20 mx-auto mb-3 bob">
                        <p class="font-extrabold text-lg">Belum ada pesan masuk.</p>
                        <p class="text-sm font-semibold" style="color:var(--ink-soft)">Pesan dari formulir "Hubungi Kami" akan tampil di sini.</p>
                    </div>
                <?php endif; ?>
            </div>

        <?php elseif($page == 'laporan'): 
            $tahun_start = 2026; 
            $daftar_tahun = [];
            for ($i = $tahun_start; $i <= $tahun_start + 4; $i++) {
                $periode = $i . "/" . ($i + 1);
                $daftar_tahun[] = $periode;
            }
            $tahun_pilih = isset($_GET['tahun']) ? mysqli_real_escape_string($conn, $_GET['tahun']) : '';
            if($tahun_pilih != ''){
                $laporan = mysqli_query($conn, "SELECT * FROM pendaftaran WHERE status_pendaftaran='Diterima' AND tahun_ajaran='$tahun_pilih' ORDER BY nama_lengkap_anak ASC");
            }
        ?>
            <h2 class="text-2xl md:text-3xl font-extrabold mb-6 print:hidden">Laporan &amp; Arsip</h2>
            <div class="sticker p-5 md:p-6 mb-6 print:hidden filter-box">
                <form method="GET" action="dashboard_admin.php" class="flex flex-col md:flex-row gap-4 items-end">
                    <input type="hidden" name="page" value="laporan">
                    <div class="w-full md:w-1/3">
                        <label class="label" for="tahun">Pilih Tahun Ajaran</label>
                        <select id="tahun" name="tahun" class="field" required>
                            <option value="">-- Pilih Periode --</option>
                            <?php foreach($daftar_tahun as $thn): ?>
                                <option value="<?= e($thn) ?>" <?= ($tahun_pilih == $thn) ? 'selected' : '' ?>>Tahun Ajaran <?= e($thn) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-sun w-full md:w-auto">Tampilkan</button>
                    <?php if($tahun_pilih != ''): ?>
                        <button type="button" onclick="window.print()" class="btn btn-mint w-full md:w-auto"><i class="fas fa-print"></i> Cetak PDF</button>
                    <?php endif; ?>
                </form>
            </div>

            <?php if($tahun_pilih != ''): ?>
                <div class="sticker p-4 md:p-8 print:shadow-none print:w-full print:border-none">
                    <div class="text-center mb-8 hidden print:block">
                        <div class="flex items-center justify-center border-b-4 border-black pb-4 mb-4 gap-4">
                            <?php if(!empty($data_sekolah['logo_sekolah'])): ?>
                                <img src="uploads/<?= e($data_sekolah['logo_sekolah']) ?>" class="w-20 h-20 object-contain">
                            <?php endif; ?>
                            <div class="text-center">
                                <h1 class="text-2xl font-bold uppercase"><?= e($data_sekolah['nama_sekolah']) ?></h1>
                                <p><?= e($data_sekolah['alamat_sekolah']) ?></p>
                            </div>
                        </div>
                        <h3 class="font-bold text-lg underline uppercase">Laporan Peserta Didik Baru T.A. <?= e($tahun_pilih) ?></h3>
                    </div>

                    <?php if(mysqli_num_rows($laporan) > 0): ?>
                        <h3 class="font-extrabold text-xl mb-4 print:hidden">Peserta Didik Baru T.A. <?= e($tahun_pilih) ?></h3>
                        <div class="overflow-x-auto">
                            <table class="w-full border border-collapse text-sm min-w-[800px]">
                                <thead>
                                    <tr class="print:bg-white print:text-black" style="background:var(--sun-soft)">
                                        <th class="border border-black p-3 text-center w-10">No</th>
                                        <th class="border border-black p-3 text-left">Nama Lengkap</th>
                                        <th class="border border-black p-3 text-center">Kelas</th>
                                        <th class="border border-black p-3 text-center">L/P</th>
                                        <th class="border border-black p-3 text-left">Tempat, Tanggal Lahir</th>
                                        <th class="border border-black p-3 text-left">Nama Orang Tua</th>
                                        <th class="border border-black p-3 text-left">Alamat Lengkap</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no=1; while($lap = mysqli_fetch_assoc($laporan)): ?>
                                    <tr>
                                        <td class="border border-black p-3 text-center"><?= $no++ ?></td>
                                        <td class="border border-black p-3 font-semibold"><?= e($lap['nama_lengkap_anak']) ?></td>
                                        <td class="border border-black p-3 text-center"><?= e($lap['pilihan_kelas']) ?></td>
                                        <td class="border border-black p-3 text-center"><?= ($lap['jenis_kelamin'] == 'Laki-laki') ? 'L' : 'P' ?></td>
                                        <td class="border border-black p-3"><?= e($lap['tempat_lahir']).', '.date('d-m-Y', strtotime($lap['tanggal_lahir'])) ?></td>
                                        <td class="border border-black p-3">Ayah: <?= e($lap['nama_ayah']) ?><br>Ibu: <?= e($lap['nama_ibu']) ?></td>
                                        <td class="border border-black p-3"><?= e($lap['alamat_rumah']) ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="hidden print:flex justify-end mt-12">
                            <div class="text-center">
                                <p>Jakarta, <?= date('d F Y') ?></p>
                                <p class="mb-20">Kepala Sekolah,</p>
                                <p class="font-bold underline uppercase"><?= !empty($data_sekolah['nama_kepsek']) ? e($data_sekolah['nama_kepsek']) : '.........................' ?></p>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="text-center p-10 rounded-2xl border-[3px] border-dashed border-ink font-extrabold print:hidden" style="background:var(--cloud)">Tidak ada data siswa diterima pada Tahun Ajaran <?= e($tahun_pilih) ?></div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="text-center p-10 md:p-16 sticker-flat !border-dashed print:hidden">
                    <i class="fas fa-calendar-alt text-5xl md:text-6xl mb-4" style="color:var(--cloud-deep)"></i>
                    <h3 class="text-xl font-extrabold">Silakan Pilih Tahun Ajaran</h3>
                    <p class="font-semibold text-sm" style="color:var(--ink-soft)">Pilih periode tahun ajaran di atas untuk menampilkan data laporan.</p>
                </div>
            <?php endif; ?>

        <?php elseif($page == 'pengaturan'): ?>
            <h2 class="text-2xl md:text-3xl font-extrabold mb-6 print:hidden">Pengaturan Sekolah</h2>
            <div class="grid md:grid-cols-2 gap-8 print:hidden items-start">
                <div class="sticker p-6">
                    <h3 class="font-extrabold text-xl mb-4 pb-2 border-b-[3px] border-dashed border-ink/25"><i class="fas fa-school mr-2"></i>Identitas &amp; Kop Surat</h3>
                    <form action="proses_pengaturan.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="tipe" value="identitas">
                        <label class="label" for="nama_sekolah">Nama Sekolah</label>
                        <input type="text" id="nama_sekolah" name="nama_sekolah" value="<?= e($data_sekolah['nama_sekolah']) ?>" class="field mb-4">
                        <label class="label" for="nama_kepsek">Nama Kepala Sekolah</label>
                        <input type="text" id="nama_kepsek" name="nama_kepsek" value="<?= isset($data_sekolah['nama_kepsek']) ? e($data_sekolah['nama_kepsek']) : '' ?>" class="field mb-4">
                        <label class="label" for="email_sekolah">Email Sekolah</label>
                        <input type="email" id="email_sekolah" name="email_sekolah" value="<?= isset($data_sekolah['email_sekolah']) ? e($data_sekolah['email_sekolah']) : '' ?>" class="field mb-4">
                        <label class="label" for="alamat_sekolah">Alamat Sekolah</label>
                        <textarea id="alamat_sekolah" name="alamat_sekolah" class="field mb-4"><?= e($data_sekolah['alamat_sekolah'] ?? '') ?></textarea>
                        <label class="label" for="isi_kop">Isi Kop Surat</label>
                        <textarea id="isi_kop" name="isi_kop" rows="3" class="field mb-4"><?= e($data_sekolah['isi_kop_surat'] ?? '') ?></textarea>
                        <label class="label" for="logo">Logo Sekolah</label>
                        <div class="flex items-center gap-3 mb-5">
                            <span class="w-14 h-14 shrink-0 rounded-2xl border-2 border-ink bg-white p-1"><?= logo_tag($data_sekolah, 'w-full h-full') ?></span>
                            <input type="file" id="logo" name="logo" class="field">
                        </div>
                        <button class="btn btn-sun w-full">Simpan Identitas</button>
                    </form>
                </div>
                <div class="sticker p-6">
                    <h3 class="font-extrabold text-xl mb-4 pb-2 border-b-[3px] border-dashed border-ink/25"><i class="fas fa-shield-alt mr-2"></i>Keamanan Akun Admin</h3>
                    <form action="proses_pengaturan.php" method="POST">
                        <input type="hidden" name="tipe" value="password">
                        <label class="label" for="pass_baru">Password Baru</label>
                        <input type="password" id="pass_baru" name="pass_baru" required class="field mb-5" placeholder="Minimal 6 karakter">
                        <button class="btn btn-coral w-full">Reset Password</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

    </main>

    <!-- MODAL BUKTI PEMBAYARAN -->
    <div id="modalBukti" data-modal class="fixed inset-0 bg-ink/75 hidden items-center justify-center z-50 p-4 print:hidden" onclick="if(event.target===this) tutupBukti()">
        <div class="sticker p-2 relative max-w-3xl max-h-screen pop-in">
            <button onclick="tutupBukti()" class="absolute -top-4 -right-4 btn btn-icon btn-coral" aria-label="Tutup">&times;</button>
            <img id="gambarBukti" src="" alt="Bukti pembayaran" class="max-w-full max-h-[80vh] rounded-2xl">
        </div>
    </div>

    <script src="assets/js/paudqu.js"></script>
    <script>
        function lihatBukti(url) { document.getElementById('gambarBukti').src = url; document.getElementById('modalBukti').classList.remove('hidden'); document.getElementById('modalBukti').classList.add('flex'); }
        function tutupBukti() { document.getElementById('modalBukti').classList.add('hidden'); document.getElementById('modalBukti').classList.remove('flex'); }

        // Pencarian & filter status (berlaku di tabel dan kartu mobile)
        function filterRows() {
            const q = document.getElementById('cari').value.trim().toLowerCase();
            const s = document.getElementById('filterStatus').value;
            let tampil = 0;
            document.querySelectorAll('[data-row]').forEach(function (el) {
                const cocok = (!q || el.dataset.search.toLowerCase().includes(q)) && (!s || el.dataset.status === s);
                el.classList.toggle('hidden', !cocok);
                if (cocok && el.tagName === 'TR') tampil++;
            });
            document.getElementById('kosong').classList.toggle('hidden', tampil > 0);
        }

        // Bersihkan ?pesan=... dari alamat agar notifikasi tidak muncul lagi saat refresh
        if (location.search.indexOf('pesan=') > -1 && window.history.replaceState) {
            const u = new URL(location.href); u.searchParams.delete('pesan'); window.history.replaceState(null, '', u);
        }
    </script>
</body>
</html>
