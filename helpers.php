<?php
// Fungsi bantu untuk tampilan (tidak mengubah logika aplikasi)

// Mengamankan teks sebelum ditampilkan di HTML (mencegah XSS)
function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

// Tanggal berbahasa Indonesia, contoh: 4 Juni 2026
function tgl_indo($tgl) {
    $bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
              'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $t = strtotime($tgl);
    if (!$t) return '-';
    return date('j', $t) . ' ' . $bulan[(int)date('n', $t)] . ' ' . date('Y', $t);
}

// Logo sekolah dari pengaturan; jika belum ada, tampilkan maskot bintang
function logo_tag($sekolah, $class = 'w-12 h-12') {
    if (!empty($sekolah['logo_sekolah']) && file_exists('uploads/' . $sekolah['logo_sekolah'])) {
        return '<img src="uploads/' . e($sekolah['logo_sekolah']) . '" alt="Logo sekolah" class="' . $class . ' object-contain">';
    }
    return '<img src="assets/img/mascot.svg" alt="" class="' . $class . ' object-contain">';
}
