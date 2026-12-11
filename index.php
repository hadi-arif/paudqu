<?php
include 'koneksi.php';
include 'helpers.php';

$query_sekolah = mysqli_query($conn, "SELECT * FROM pengaturan WHERE id=1");
$sekolah = mysqli_fetch_assoc($query_sekolah);

if(empty($sekolah['nama_sekolah'])) { $sekolah['nama_sekolah'] = "PAUDQu Al-Ikhlas"; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($sekolah['nama_sekolah']) ?> - Pendaftaran</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;700;800&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="assets/js/tw-config.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/paudqu.css">
</head>
<body class="font-body">

    <!-- NAVIGASI -->
    <nav class="bg-white border-b-[3px] border-ink sticky top-0 z-50">
        <div class="container mx-auto flex justify-between items-center px-4 py-2">
            <a href="#beranda" class="flex items-center gap-3">
                <?= logo_tag($sekolah, 'w-12 h-12 md:w-14 md:h-14') ?>
                <span class="font-display font-extrabold text-lg md:text-2xl leading-tight max-w-[170px] md:max-w-none"><?= e($sekolah['nama_sekolah']) ?></span>
            </a>

            <div class="hidden md:flex items-center gap-8">
                <div class="flex gap-6 font-bold">
                    <a href="#beranda" class="hover:text-grape transition">Beranda</a>
                    <a href="#profil" class="hover:text-grape transition">Profil</a>
                    <a href="#fasilitas" class="hover:text-grape transition">Fasilitas</a>
                    <a href="#contact" class="hover:text-grape transition">Kontak</a>
                </div>
                <div class="flex items-center gap-3">
                    <a href="login.php" class="btn btn-sm">Masuk</a>
                    <a href="signup.html" class="btn btn-sm btn-sun">Daftar</a>
                </div>
            </div>

            <div class="md:hidden flex items-center gap-2">
                <a href="login.php" class="btn btn-sm">Masuk</a>
                <a href="signup.html" class="btn btn-sm btn-sun">Daftar</a>
                <button type="button" data-menu-btn aria-label="Buka menu" aria-expanded="false" class="btn btn-sm btn-icon"><i class="fas fa-bars"></i></button>
            </div>
        </div>
        <div data-menu class="hidden md:hidden border-t-[3px] border-ink bg-sun-soft px-4 py-3 grid grid-cols-2 gap-2 font-bold text-center">
            <a href="#beranda" class="sticker-flat py-2">Beranda</a>
            <a href="#profil" class="sticker-flat py-2">Profil</a>
            <a href="#fasilitas" class="sticker-flat py-2">Fasilitas</a>
            <a href="#contact" class="sticker-flat py-2">Kontak</a>
        </div>
    </nav>

    <!-- HERO -->
    <header id="beranda" class="relative overflow-hidden bg-cloud">
        <img src="assets/img/sun.svg" alt="" class="absolute -top-8 -left-8 w-32 md:w-44 opacity-90">
        <img src="assets/img/cloud.svg" alt="" class="cloud-drift w-28 md:w-40" style="top:9%;animation-duration:70s">
        <img src="assets/img/cloud.svg" alt="" class="cloud-drift w-20 md:w-28" style="top:58%;animation-duration:95s;animation-delay:-40s">
        <img src="assets/img/cloud.svg" alt="" class="cloud-drift w-24 md:w-32" style="top:32%;animation-duration:120s;animation-delay:-80s">

        <div class="container mx-auto px-6 pt-14 pb-24 md:pb-32 grid lg:grid-cols-2 gap-12 items-center relative">
            <div class="text-center lg:text-left">
                <div class="signboard mb-6 mt-3"><?= e($sekolah['nama_sekolah']) ?></div>
                <h2 class="font-display font-extrabold text-4xl md:text-6xl leading-[1.05] mb-5">
                    Selamat Datang di Rumah Belajar Si Kecil
                </h2>
                <p class="text-base md:text-xl font-semibold italic mb-8 max-w-xl mx-auto lg:mx-0" style="color:var(--ink-soft)">
                    "Membentuk Generasi Qur'ani yang Cerdas, Ceria, dan Berakhlak Mulia"
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="signup.html" class="btn btn-sun btn-lg">Daftar Sekarang</a>
                    <a href="#fasilitas" class="btn btn-lg">Pelajari Lebih Lanjut</a>
                </div>
                <div class="flex gap-3 mt-10 justify-center lg:justify-start" aria-hidden="true">
                    <div class="abc" style="--i:0;--r:-6deg;background:var(--sun)">P</div>
                    <div class="abc" style="--i:1;--r:4deg;background:var(--coral)">A</div>
                    <div class="abc" style="--i:2;--r:-3deg;background:var(--mint)">U</div>
                    <div class="abc" style="--i:3;--r:6deg;background:var(--grape)">D</div>
                </div>
            </div>

            <div class="relative mx-auto w-full max-w-sm">
                <div class="arch relative aspect-[4/5]">
                    <div class="slide active-slide" style="background-image:url('images/slide1.jpeg')"></div>
                    <div class="slide" style="background-image:url('images/slide2.jpeg')"></div>
                    <div class="slide" style="background-image:url('images/slide3.jpeg')"></div>
                </div>
                <div class="flex justify-center gap-2 mt-5" id="dots" aria-label="Pilih foto"></div>
                <span class="chip chip-coral absolute top-10 -left-3 md:-left-8 -rotate-6 text-sm shadow-[3px_3px_0_#1B2559]">Belajar sambil bermain</span>
                <div class="absolute -bottom-2 -right-2 md:-right-10 flex items-end">
                    <span class="chip chip-sun mb-14 -mr-1 text-xs">Ayo bergabung!</span>
                    <img src="assets/img/mascot.svg" alt="" class="w-20 md:w-24 bob">
                </div>
            </div>
        </div>

        <svg viewBox="0 0 1440 90" preserveAspectRatio="none" class="absolute bottom-0 left-0 w-full h-12 md:h-20 block" aria-hidden="true">
            <path d="M0 45C200 100 420 0 700 45S1180 90 1440 30V90H0Z" fill="#fff" stroke="#1B2559" stroke-width="3"/>
            <path d="M0 52C200 105 420 8 700 52S1180 98 1440 38V92H0Z" fill="#fff"/>
        </svg>
    </header>

    <!-- MENGAPA MEMILIH KAMI -->
    <section class="bg-white py-16">
        <div class="container mx-auto px-6">
            <h3 class="text-3xl md:text-4xl font-extrabold text-center mb-12">Mengapa Memilih Kami?</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
                <div class="sticker tilt reveal p-8 text-center" style="--r:-1.5deg">
                    <div class="w-20 h-20 mx-auto mb-5 rounded-full border-[3px] border-ink bg-cloud-deep grid place-items-center text-4xl"><i class="fas fa-book-quran"></i></div>
                    <h4 class="font-extrabold text-2xl mb-2">Pendidikan Qur'ani</h4>
                    <p class="font-semibold text-sm" style="color:var(--ink-soft)">Metode pembelajaran tahfidz dan tilawati yang menyenangkan.</p>
                </div>
                <div class="sticker tilt reveal p-8 text-center" style="--r:1deg;--d:120">
                    <div class="w-20 h-20 mx-auto mb-5 rounded-full border-[3px] border-ink bg-mint grid place-items-center text-4xl"><i class="fas fa-chalkboard-teacher"></i></div>
                    <h4 class="font-extrabold text-2xl mb-2">Guru Berpengalaman</h4>
                    <p class="font-semibold text-sm" style="color:var(--ink-soft)">Dididik oleh tenaga pengajar profesional dan penyayang.</p>
                </div>
                <div class="sticker tilt reveal p-8 text-center" style="--r:-1deg;--d:240">
                    <div class="w-20 h-20 mx-auto mb-5 rounded-full border-[3px] border-ink bg-sun grid place-items-center text-4xl"><i class="fas fa-shapes"></i></div>
                    <h4 class="font-extrabold text-2xl mb-2">Metode Aktif &amp; Kreatif</h4>
                    <p class="font-semibold text-sm" style="color:var(--ink-soft)">Belajar sambil bermain untuk merangsang motorik anak.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ALUR PENDAFTARAN -->
    <section class="bg-cloud bg-dots-soft py-16 border-y-[3px] border-ink">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12">
                <h3 class="text-3xl md:text-4xl font-extrabold">Alur Pendaftaran</h3>
                <p class="font-semibold mt-3" style="color:var(--ink-soft)">Empat langkah, semuanya bisa dilakukan dari rumah.</p>
            </div>
            <div class="relative max-w-5xl mx-auto">
                <div class="hidden md:block absolute top-8 left-[12.5%] right-[12.5%] border-t-[5px] border-dashed border-ink"></div>
                <div class="grid md:grid-cols-4 gap-8 relative">
                    <div class="text-center reveal" style="--d:0">
                        <div class="w-16 h-16 mx-auto rounded-full border-[3px] border-ink bg-sun grid place-items-center font-display font-extrabold text-2xl shadow-[4px_4px_0_#1B2559]">1</div>
                        <h4 class="font-extrabold text-xl mt-4 mb-1">Isi Formulir</h4>
                        <p class="text-sm font-semibold" style="color:var(--ink-soft)">Buat akun wali, lalu lengkapi data anak dan unggah dokumen.</p>
                    </div>
                    <div class="text-center reveal" style="--d:150">
                        <div class="w-16 h-16 mx-auto rounded-full border-[3px] border-ink bg-coral grid place-items-center font-display font-extrabold text-2xl shadow-[4px_4px_0_#1B2559]">2</div>
                        <h4 class="font-extrabold text-xl mt-4 mb-1">Verifikasi</h4>
                        <p class="text-sm font-semibold" style="color:var(--ink-soft)">Admin memeriksa data dan dokumen yang Anda kirim.</p>
                    </div>
                    <div class="text-center reveal" style="--d:300">
                        <div class="w-16 h-16 mx-auto rounded-full border-[3px] border-ink bg-mint grid place-items-center font-display font-extrabold text-2xl shadow-[4px_4px_0_#1B2559]">3</div>
                        <h4 class="font-extrabold text-xl mt-4 mb-1">Pembayaran</h4>
                        <p class="text-sm font-semibold" style="color:var(--ink-soft)">Jika diterima, bayar daftar ulang lewat Virtual Account dan unggah bukti.</p>
                    </div>
                    <div class="text-center reveal" style="--d:450">
                        <div class="w-16 h-16 mx-auto rounded-full border-[3px] border-ink bg-grape grid place-items-center font-display font-extrabold text-2xl shadow-[4px_4px_0_#1B2559]">4</div>
                        <h4 class="font-extrabold text-xl mt-4 mb-1">Selesai</h4>
                        <p class="text-sm font-semibold" style="color:var(--ink-soft)">Pembayaran terverifikasi, surat penerimaan siap dicetak.</p>
                    </div>
                </div>
            </div>
            <div class="text-center mt-12"><a href="signup.html" class="btn btn-sun btn-lg">Mulai Mendaftar</a></div>
        </div>
    </section>

    <!-- PROFIL -->
    <section id="profil" class="bg-white py-16">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12">
                <h3 class="text-3xl md:text-4xl font-extrabold">Profil Sekolah</h3>
                <p class="font-semibold mt-3 max-w-2xl mx-auto" style="color:var(--ink-soft)">Mengenal lebih dekat visi dan misi kami.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center max-w-5xl mx-auto">
                <div class="order-2 md:order-1 relative px-3">
                    <div class="polaroid tilt" style="--r:-2deg">
                        <span class="tape"></span>
                        <img src="images/profil.jpeg" alt="Kegiatan belajar" class="w-full h-auto object-cover rounded">
                    </div>
                </div>
                <div class="space-y-6 order-1 md:order-2">
                    <div class="sticker p-6" style="background:var(--cloud)">
                        <h4 class="font-extrabold text-2xl mb-2"><i class="fas fa-eye mr-2"></i>Visi</h4>
                        <p class="font-semibold">"Menciptakan generasi yang mandiri dan berakhlak qur'ani"</p>
                    </div>
                    <div class="sticker p-6" style="background:var(--sun-soft)">
                        <h4 class="font-extrabold text-2xl mb-3"><i class="fas fa-bullseye mr-2"></i>Misi</h4>
                        <ul class="space-y-3 font-semibold text-sm">
                            <li class="flex gap-3"><img src="assets/img/star.svg" alt="" class="w-5 h-5 mt-0.5 shrink-0">Membentuk generasi yang sholeh dan sholehah</li>
                            <li class="flex gap-3"><img src="assets/img/star.svg" alt="" class="w-5 h-5 mt-0.5 shrink-0">Memahami diri sendiri/orang lain dan lingkungan</li>
                            <li class="flex gap-3"><img src="assets/img/star.svg" alt="" class="w-5 h-5 mt-0.5 shrink-0">Membentuk anak-anak yang cerdas, kreatif dan berkembang sesuai dengan usianya</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FASILITAS -->
    <section id="fasilitas" class="py-16 bg-cloud bg-dots-soft border-y-[3px] border-ink">
        <div class="container mx-auto px-6">
            <h3 class="text-3xl md:text-4xl font-extrabold text-center mb-12">Fasilitas Sekolah</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 max-w-6xl mx-auto">
                <div class="polaroid reveal tilt" style="--r:-2deg">
                    <img src="images/fasilitas1.jpg" alt="Ruang Kelas A" class="w-full h-52 object-cover rounded">
                    <div class="pt-4 px-2">
                        <h4 class="font-extrabold text-xl mb-1">Ruang Kelas A</h4>
                        <p class="text-sm font-semibold leading-relaxed" style="color:var(--ink-soft)">Khusus usia 5 tahun. Fokus pada pengenalan lingkungan dan kemandirian dasar dengan pendekatan yang menyenangkan.</p>
                    </div>
                </div>
                <div class="polaroid reveal tilt" style="--r:1.5deg;--d:150">
                    <img src="images/fasilitas2.jpg" alt="Ruang Kelas B" class="w-full h-52 object-cover rounded">
                    <div class="pt-4 px-2">
                        <h4 class="font-extrabold text-xl mb-1">Ruang Kelas B</h4>
                        <p class="text-sm font-semibold leading-relaxed" style="color:var(--ink-soft)">Khusus usia 6 tahun. Pembelajaran diarahkan untuk memperkuat baca tulis dan persiapan menuju SD.</p>
                    </div>
                </div>
                <div class="polaroid reveal tilt" style="--r:-1deg;--d:300">
                    <img src="images/fasilitas3.jpeg" alt="Lapangan" class="w-full h-52 object-cover rounded">
                    <div class="pt-4 px-2">
                        <h4 class="font-extrabold text-xl mb-1">Lapangan</h4>
                        <p class="text-sm font-semibold leading-relaxed" style="color:var(--ink-soft)">Area multifungsi untuk olahraga, bermain, dan kegiatan acara sekolah seperti perlombaan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- KONTAK -->
    <section id="contact" class="bg-white py-16">
        <div class="container mx-auto px-6">
            <h3 class="text-3xl md:text-4xl font-extrabold text-center mb-12">Hubungi Kami</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 max-w-6xl mx-auto">
                <div class="space-y-6">
                    <h4 class="text-2xl font-extrabold">Lokasi &amp; Kontak</h4>
                    <div class="space-y-4 text-sm font-semibold">
                        <div class="flex items-start gap-4">
                            <span class="w-10 h-10 shrink-0 rounded-full border-[3px] border-ink bg-coral-soft grid place-items-center"><i class="fas fa-map-marker-alt"></i></span>
                            <p class="pt-2"><?= !empty($sekolah['alamat_sekolah']) ? e($sekolah['alamat_sekolah']) : 'Alamat belum diisi' ?></p>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="w-10 h-10 shrink-0 rounded-full border-[3px] border-ink bg-mint-soft grid place-items-center"><i class="fas fa-phone"></i></span>
                            <p>+62 857-7771-4630</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="w-10 h-10 shrink-0 rounded-full border-[3px] border-ink bg-cloud-deep grid place-items-center"><i class="fas fa-envelope"></i></span>
                            <p><?= !empty($sekolah['email_sekolah']) ? e($sekolah['email_sekolah']) : 'info@sekolah.sch.id' ?></p>
                        </div>
                    </div>
                    <div class="sticker w-full h-60 overflow-hidden">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d247.78143434164184!2d106.8472515!3d-6.4577781!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69eb63149c3097%3A0x8d0012c7c0a83c58!2sAgen%20Pos%20Kosad%20Siregar!5e0!3m2!1sid!2sid!4v1768752851880!5m2!1sid!2sid" title="Peta lokasi sekolah" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>

                <div class="sticker p-6 md:p-8 self-start" style="background:var(--sun-soft)">
                    <h4 class="text-2xl font-extrabold mb-5"><i class="fas fa-paper-plane mr-2"></i>Kirim Pesan</h4>
                    <form action="proses_pesan.php" method="POST">
                        <div class="mb-4">
                            <label class="label" for="nama">Nama Lengkap</label>
                            <input id="nama" type="text" name="nama" required class="field" placeholder="Nama Anda">
                        </div>
                        <div class="mb-4">
                            <label class="label" for="no_hp">Nomor WhatsApp</label>
                            <input id="no_hp" type="number" name="no_hp" required class="field" placeholder="0812...">
                        </div>
                        <div class="mb-5">
                            <label class="label" for="pesan">Pesan</label>
                            <textarea id="pesan" name="pesan" required class="field" rows="3" placeholder="Tulis pesan..."></textarea>
                        </div>
                        <button type="submit" name="kirim_pesan" class="btn btn-mint w-full">Kirim Pesan</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-ink text-white relative">
        <svg viewBox="0 0 1440 60" preserveAspectRatio="none" class="absolute top-0 left-0 w-full h-8 md:h-12 block" aria-hidden="true"><path d="M0 0H1440V22C1200 62 960 0 720 28S240 60 0 18Z" fill="#fff"/></svg>
        <div class="container mx-auto px-6 pt-20 pb-6 grid grid-cols-1 md:grid-cols-3 gap-8 text-sm text-center md:text-left">
            <div class="flex flex-col items-center md:items-start">
                <div class="flex items-center gap-3 mb-4">
                    <span class="bg-white rounded-xl p-1 border-2 border-white"><?= logo_tag($sekolah, 'w-9 h-9') ?></span>
                    <h5 class="font-display font-extrabold text-xl"><?= e($sekolah['nama_sekolah']) ?></h5>
                </div>
                <p class="text-slate-300 font-semibold">Membangun fondasi aqidah dan akhlak mulia.</p>
            </div>
            <div>
                <h5 class="font-display font-extrabold text-lg mb-4 text-sun">Tautan Cepat</h5>
                <ul class="space-y-2 text-slate-300 font-semibold">
                    <li><a href="#beranda" class="hover:text-white">Beranda</a></li>
                    <li><a href="#profil" class="hover:text-white">Profil</a></li>
                    <li><a href="signup.html" class="hover:text-white">Pendaftaran</a></li>
                </ul>
            </div>
            <div>
                <h5 class="font-display font-extrabold text-lg mb-4 text-sun">Jam Operasional</h5>
                <p class="text-slate-300 font-semibold">Senin - Kamis: 07.30 - 12.30</p>
                <p class="text-slate-300 font-semibold">Jumat: 07.30 - 11.00</p>
            </div>
        </div>
        <div class="pb-6 text-center text-slate-400 text-xs font-semibold">
            <p>© <?= date('Y') ?> <?= e($sekolah['nama_sekolah']) ?>. All rights reserved.</p>
        </div>
    </footer>

    <a href="https://wa.me/6285777714630" target="_blank" rel="noopener" class="fab-wa" aria-label="Chat WhatsApp"><i class="fab fa-whatsapp"></i></a>

    <script src="assets/js/paudqu.js"></script>
    <script>
        // Slideshow foto (ganti otomatis tiap 4 detik, bisa diklik lewat titik)
        const slides = document.getElementsByClassName("slide");
        const dotsBox = document.getElementById("dots");
        let slideIndex = 0, timer;
        for (let i = 0; i < slides.length; i++) {
            const d = document.createElement("button");
            d.type = "button"; d.className = "dot"; d.setAttribute("aria-label", "Foto " + (i + 1));
            d.onclick = () => { slideIndex = i; show(); };
            dotsBox.appendChild(d);
        }
        function show() {
            clearTimeout(timer);
            for (let i = 0; i < slides.length; i++) {
                slides[i].classList.toggle("active-slide", i === slideIndex);
                dotsBox.children[i].classList.toggle("on", i === slideIndex);
            }
            timer = setTimeout(() => { slideIndex = (slideIndex + 1) % slides.length; show(); }, 4000);
        }
        show();
    </script>
</body>
</html>
