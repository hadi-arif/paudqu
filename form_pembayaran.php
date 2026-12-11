<?php
session_start();
include 'koneksi.php';
include 'helpers.php';

// Cek Login & ID Pendaftaran
if (!isset($_SESSION['login']) || !isset($_GET['id'])) { header("Location: login.php"); exit; }
$id_daftar = $_GET['id'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - PAUDQu Al-Ikhlas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;700;800&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="assets/js/tw-config.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/paudqu.css">
</head>
<body class="font-body py-8">
    <div class="container mx-auto px-4 max-w-2xl">
        <a href="dashboard_siswa.php" class="btn btn-sm mb-5"><i class="fas fa-arrow-left"></i> Kembali ke Dashboard</a>
        
        <div class="sticker p-6 md:p-8">
            <div class="flex items-center gap-3 mb-6">
                <img src="assets/img/mascot.svg" alt="" class="w-14 bob">
                <h2 class="text-2xl md:text-3xl font-extrabold">Pembayaran Daftar Ulang</h2>
            </div>
            
            <form action="proses_bayar.php" method="POST" enctype="multipart/form-data"
                  onsubmit="var b=this.querySelector('[name=kirim_bayar]');b.style.pointerEvents='none';b.querySelector('span').textContent='Mengirim...';">
                <input type="hidden" name="pendaftaran_id" value="<?= e($id_daftar) ?>">
                
                <p class="label mb-2">Metode Pembayaran:</p>
                <div class="mb-6">
                    <label class="choice">
                        <input type="radio" name="metode" value="Virtual Account BSI" checked>
                        <div class="choice-body">
                            <span class="w-12 h-12 shrink-0 rounded-2xl border-[3px] border-ink bg-cloud-deep grid place-items-center text-2xl"><i class="fas fa-university"></i></span>
                            <div><h4 class="font-extrabold text-lg">Virtual Account (VA)</h4><p class="text-xs font-bold" style="color:var(--ink-soft)">Bank Syariah Indonesia</p></div>
                            <span class="tick"><i class="fas fa-check"></i></span>
                        </div>
                    </label>
                </div>

                <!-- Kartu Virtual Account -->
                <div class="rounded-3xl border-[3px] border-ink p-5 md:p-6 mb-6 relative overflow-hidden" style="background:var(--mint);box-shadow:var(--pop)">
                    <img src="assets/img/star.svg" alt="" class="absolute -right-4 -top-4 w-20 opacity-40">
                    <div id="info-transfer" class="relative">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-12 h-12 bg-white rounded-full border-[3px] border-ink flex items-center justify-center text-xl">
                                <i class="fas fa-money-check-alt"></i>
                            </div>
                            <div>
                                <h4 class="font-extrabold text-lg leading-tight">BSI - Virtual Account</h4>
                                <p class="text-sm font-bold">a.n <span class="font-extrabold">Rumiyati</span></p>
                            </div>
                        </div>
                        
                        <div class="bg-white p-4 rounded-2xl border-[3px] border-ink flex flex-col sm:flex-row justify-between items-center gap-4">
                            <div class="text-center sm:text-left">
                                <p class="text-xs font-extrabold mb-1" style="color:var(--ink-soft)">Nomor Virtual Account</p>
                                <p id="text-rekening" class="font-display text-3xl font-extrabold tracking-wider">5904156810</p>
                            </div>
                            <button type="button" onclick="copyRekening()" id="btn-copy" class="btn btn-sun btn-sm">
                                <i class="fas fa-copy"></i> <span id="label-copy">Salin</span>
                            </button>
                        </div>
                        
                        <div class="mt-4 p-3 rounded-2xl border-2 border-ink text-xs font-bold flex items-start gap-2" style="background:var(--sun-soft)">
                            <i class="fas fa-info-circle mt-0.5"></i>
                            <p>Silakan transfer sesuai nominal tagihan ke nomor VA di atas. Pembayaran akan dicek manual oleh admin.</p>
                        </div>
                    </div>

                    <div class="relative mt-4 pt-4 border-t-[3px] border-dashed border-ink/40 flex justify-between items-center">
                        <span class="font-extrabold">Total Tagihan:</span>
                        <span class="font-display text-2xl font-extrabold">Rp 1.650.000</span>
                    </div>
                </div>

                <div class="mb-6">
                    <label class="label" for="file_bukti">Upload Bukti Transfer / Struk VA</label>
                    <div class="dropzone text-center">
                        <input type="file" name="bukti_bayar" id="file_bukti" required accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" onchange="updateFileName()">
                        <div id="upload_ui">
                            <img id="preview_bukti" alt="Pratinjau bukti" class="hidden mx-auto max-h-40 rounded-xl border-2 border-ink mb-3">
                            <i class="fas fa-cloud-upload-alt text-4xl mb-2" id="ikon_upload"></i>
                            <p id="file_name" class="text-sm font-extrabold">Klik atau seret file foto ke sini</p>
                            <p class="text-xs font-semibold" style="color:var(--ink-soft)">Format: JPG, PNG (Max 2MB)</p>
                        </div>
                    </div>
                </div>

                <button type="submit" name="kirim_bayar" class="btn btn-mint btn-lg w-full">
                    <i class="fas fa-paper-plane"></i> <span>Konfirmasi Pembayaran</span>
                </button>
            </form>
        </div>
    </div>

    <script src="assets/js/paudqu.js"></script>
    <script>
        function copyRekening() {
            // Ambil teks nomor VA
            const textRaw = document.getElementById('text-rekening').innerText;
            
            // Hapus spasi/strip jika ada
            const textClean = textRaw.replace(/[^0-9]/g, ''); 

            // Copy ke Clipboard
            navigator.clipboard.writeText(textClean).then(() => {
                // Feedback Visual
                const btn = document.getElementById('btn-copy');
                const label = document.getElementById('label-copy');
                
                label.innerText = "Tersalin!";
                btn.classList.remove('btn-sun');
                btn.classList.add('btn-cloud');

                setTimeout(() => {
                    label.innerText = "Salin";
                    btn.classList.remove('btn-cloud');
                    btn.classList.add('btn-sun');
                }, 2000);
            }).catch(err => {
                console.error('Gagal menyalin: ', err);
                alert('Gagal menyalin otomatis. Silakan salin manual.');
            });
        }

        function updateFileName() {
            const input = document.getElementById('file_bukti');
            const fileNameDisplay = document.getElementById('file_name');
            const preview = document.getElementById('preview_bukti');
            const zone = input.closest('.dropzone');
            
            if (input.files && input.files.length > 0) {
                fileNameDisplay.innerText = "File terpilih: " + input.files[0].name;
                zone.classList.add('has-file');
                if (input.files[0].type.indexOf('image/') === 0) {
                    preview.src = URL.createObjectURL(input.files[0]);
                    preview.classList.remove('hidden');
                    document.getElementById('ikon_upload').classList.add('hidden');
                }
            } else {
                fileNameDisplay.innerText = "Klik atau seret file foto ke sini";
                zone.classList.remove('has-file');
                preview.classList.add('hidden');
                document.getElementById('ikon_upload').classList.remove('hidden');
            }
        }
    </script>
</body>
</html>
