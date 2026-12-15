<?php
include 'koneksi.php';

$notif_status = '';
$notif_pesan = '';
$wa_redirect_url = '';

// Ambil daftar paket dari database PostgreSQL
$daftar_paket = [];
try {
    $stmt_paket = $pdo->query("SELECT * FROM paket_internet ORDER BY id_paket ASC");
    $daftar_paket = $stmt_paket->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $daftar_paket = [];
}

// Secret key untuk validasi captcha stateless (aman di Vercel serverless)
$captcha_secret = getenv('ADMIN_SECRET') ?: 'mekarin_akses_captcha_2026';

// Proses Submit Form Pendaftaran & Cek Coverage
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_coverage'])) {
    $nama = trim($_POST['nama'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $hp = trim($_POST['hp'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $jenis_layanan = trim($_POST['jenis_layanan'] ?? '');
    $paket_raw = trim($_POST['paket'] ?? '');
    $harga = trim($_POST['harga'] ?? '');
    $jawaban_user = trim($_POST['jawaban_captcha'] ?? '');
    $token_captcha = trim($_POST['token_captcha'] ?? '');

    $expected_token = hash_hmac('sha256', $jawaban_user, $captcha_secret);

    if ($nama === '' || $alamat === '' || $hp === '' || $jenis_layanan === '' || $paket_raw === '') {
        $notif_status = 'error';
        $notif_pesan = 'Mohon lengkapi semua kolom yang bertanda wajib (*).';
    } elseif ($jawaban_user === '' || !hash_equals($expected_token, $token_captcha)) {
        $notif_status = 'error';
        $notif_pesan = 'Jawaban verifikasi matematika salah. Silakan hitung kembali dengan benar.';
    } else {
        $email_text = $email !== '' ? $email : '-';
        $harga_text = $harga !== '' ? $harga : 'Menyesuaikan';
        $pesan_terstruktur = "[PENGAJUAN PEMASANGAN] Nama: {$nama} | WA: {$hp} | Email: {$email_text} | Layanan: {$jenis_layanan} | Paket: {$paket_raw} ({$harga_text}) | Alamat: {$alamat}";
        $balasan_awal = "Menunggu verifikasi titik ODP & tindak lanjut admin via WhatsApp.";

        try {
            $stmt_insert = $pdo->prepare("INSERT INTO riwayat_chat (session_id, pesan_user, balasan_bot, waktu) VALUES (:sid, :puser, :pbot, NOW())");
            $stmt_insert->execute([
                ':sid' => 'FORM_PENDAFTARAN',
                ':puser' => $pesan_terstruktur,
                ':pbot' => $balasan_awal
            ]);

            $notif_status = 'success';
            $notif_pesan = "Terima kasih {$nama}! Pengajuan cek jangkauan & pendaftaran Anda berhasil dikirim. Tim teknis kami akan segera memeriksa titik ODP dan menghubungi WhatsApp Anda.";

            $wa_msg = "Halo Admin Mekarin Akses, saya telah mengisi formulir cek jangkauan & pendaftaran:\n\n"
                    . "Nama: {$nama}\n"
                    . "No. HP/WA: {$hp}\n"
                    . "Layanan: {$jenis_layanan}\n"
                    . "Paket: {$paket_raw} ({$harga_text})\n"
                    . "Alamat: {$alamat}";
            $wa_redirect_url = "https://wa.me/6281912616716?text=" . rawurlencode($wa_msg);

            // Reset isian form setelah sukses
            $_POST = [];
        } catch (Exception $e) {
            $notif_status = 'error';
            $notif_pesan = 'Terjadi kesalahan saat menyimpan data: ' . htmlspecialchars($e->getMessage());
        }
    }
}

// Generate soal matematika baru
$angka1 = random_int(1, 9);
$angka2 = random_int(1, 9);
$captcha_token = hash_hmac('sha256', (string)($angka1 + $angka2), $captcha_secret);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Mekarin Akses</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        purple: { 900: '#4c1d95', 950: '#1e0a3d' },
                        gold: { 400: '#fbbf24', 500: '#f59e0b', 600: '#d97706' }
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .glass { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(15px); border: 1px solid rgba(255, 255, 255, 0.1); }
        .hero-gradient { background: linear-gradient(135deg, rgba(30,10,61,0.85) 0%, rgba(76,29,149,0.75) 100%); }
        select option { background-color: #1e0a3d; color: #ffffff; }
    </style>
</head>
<body class="bg-purple-950 text-white font-sans overflow-x-hidden">
    <!-- Navbar -->
    <nav class="fixed w-full z-[100] glass border-none">
        <div class="max-w-7xl mx-auto px-6 flex justify-between h-20 items-center">
            <a href="index.php" class="flex items-center group">
                <img src="assets/img/logo.png" alt="Logo" class="h-10 mr-3">
                <span class="text-xl font-black uppercase tracking-tighter italic">Mekarin <span class="text-gold-500">Akses</span></span>
            </a>
            <div class="hidden md:flex space-x-8 text-sm font-black uppercase tracking-[0.16em]">
                <a href="index.php" class="hover:text-gold-400 transition">Beranda</a>
                <a href="tentang.php" class="hover:text-gold-400 transition">Tentang Kami</a>
                <a href="layanan.php" class="hover:text-gold-400 transition">Layanan & Paket</a>
                <a href="kontak.php" class="text-gold-500 hover:text-gold-400 transition">Kontak Kami</a>
            </div>
            <button id="mobile-menu-toggle" class="md:hidden text-white text-2xl focus:outline-none" aria-label="Open mobile menu">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="fixed top-0 left-0 w-full h-full bg-purple-950 z-[90] flex flex-col items-center justify-center space-y-8 text-xl font-black uppercase tracking-wider transition-transform duration-300 transform -translate-x-full md:hidden">
        <button id="close-mobile-menu" class="absolute top-6 right-6 text-white text-3xl focus:outline-none" aria-label="Close mobile menu">
            <i class="fas fa-times"></i>
        </button>
        <a href="index.php" class="hover:text-gold-400 transition">Beranda</a>
        <a href="tentang.php" class="hover:text-gold-400 transition">Tentang Kami</a>
        <a href="layanan.php" class="hover:text-gold-400 transition">Layanan & Paket</a>
        <a href="kontak.php" class="text-gold-500 hover:text-gold-400 transition">Kontak Kami</a>
    </div>

    <!-- Hero Section -->
    <header class="relative py-32 md:py-44 flex items-center px-6 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="assets/img/pagart-male-7090164.jpg" class="w-full h-full object-cover opacity-30" alt="Support">
            <div class="absolute inset-0 hero-gradient"></div>
        </div>
        <div class="relative z-10 max-w-7xl mx-auto w-full animate__animated animate__fadeIn">
            <div class="grid lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 text-left">
                    <span class="inline-block rounded-full bg-gold-500/20 border border-gold-500/40 px-4 py-1.5 text-xs font-black uppercase tracking-widest text-gold-400 mb-4">Kontak Kami</span>
                    <h1 class="text-5xl md:text-7xl font-black tracking-tighter uppercase leading-none italic mb-6">Selalu Siap <span class="text-gold-500">Melayani Anda</span></h1>
                    <p class="text-white/90 text-lg md:text-xl font-medium leading-relaxed tracking-normal">Hubungi pusat kendali dan layanan pelanggan kami kapan saja untuk konsultasi paket internet, pengecekan ketersediaan area, maupun bantuan teknis operasional.</p>
                </div>
                <div class="lg:col-span-5">
                    <div class="glass p-8 rounded-[2.5rem] border-gold-500/30 bg-purple-900/40 shadow-2xl space-y-4">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-gold-500/20 text-gold-400 rounded-2xl flex items-center justify-center text-xl shrink-0"><i class="fab fa-whatsapp"></i></div>
                            <div>
                                <h3 class="text-base font-bold text-white uppercase tracking-tight">WhatsApp VIP Support</h3>
                                <p class="text-xs text-white/80">+62 819-1261-6716 (Respon Cepat)</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-gold-500/20 text-gold-400 rounded-2xl flex items-center justify-center text-xl shrink-0"><i class="fas fa-clock"></i></div>
                            <div>
                                <h3 class="text-base font-bold text-white uppercase tracking-tight">Jam Operasional Kantor</h3>
                                <p class="text-xs text-white/80">Senin &ndash; Sabtu, 08.00 &ndash; 17.00 WITA</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-gold-500/20 text-gold-400 rounded-2xl flex items-center justify-center text-xl shrink-0"><i class="fas fa-headset"></i></div>
                            <div>
                                <h3 class="text-base font-bold text-white uppercase tracking-tight">NOC Gangguan 24/7</h3>
                                <p class="text-xs text-white/80">Pemantauan dan penanganan gangguan setiap saat</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Section Utama: Judul Tengah di Bawah Hero + Control Center (Kiri) & Formulir Terpadu (Kanan) -->
    <section id="formulir-section" class="py-24 px-6 max-w-7xl mx-auto">
        <!-- Judul Utama Section di Tengah -->
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-block rounded-full bg-gold-500/20 border border-gold-500/40 px-4 py-1 text-xs font-black uppercase tracking-widest text-gold-400 mb-3">Layanan Pemasangan Baru</span>
            <h2 class="text-3xl md:text-5xl font-black tracking-tighter uppercase italic text-white">
                Formulir Cek Jangkauan <span class="text-gold-500">&amp; Pendaftaran</span>
            </h2>
            <p class="text-white/75 text-sm md:text-base mt-3">Lengkapi data lokasi dan pilihan paket Anda di bawah ini, atau hubungi langsung pusat kendali kami di samping.</p>
        </div>

        <!-- Grid 2 Kolom Sejajar: Kiri Control Center, Kanan 1 Kartu Form Utuh -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(360px, 1fr)); gap: 2.5rem; align-items: start;">
            
            <!-- Kolom Kiri: Control Center -->
            <div>
                <h3 class="text-3xl md:text-4xl font-black mb-8 tracking-tighter uppercase italic">Control <span class="text-gold-500">Center</span></h3>
                <div class="space-y-6">
                    <div class="glass p-7 rounded-[32px] flex items-center hover:border-gold-500 transition group">
                        <div class="w-16 h-16 bg-gold-500 rounded-2xl flex items-center justify-center mr-6 shrink-0 group-hover:rotate-12 transition">
                            <i class="fab fa-whatsapp text-purple-950 text-3xl"></i>
                        </div>
                        <div>
                            <p class="text-gold-500 text-xs font-black uppercase tracking-wider italic mb-1">VIP Priority Support</p>
                            <p class="text-xl md:text-2xl font-bold">+62 819-1261-6716</p>
                        </div>
                    </div>

                    <div class="glass p-7 rounded-[32px] flex items-center hover:border-gold-500 transition group">
                        <div class="w-16 h-16 bg-purple-900 rounded-2xl flex items-center justify-center mr-6 shrink-0 group-hover:rotate-12 transition">
                            <i class="far fa-envelope text-gold-500 text-3xl"></i>
                        </div>
                        <div>
                            <p class="text-gold-500 text-xs font-black uppercase tracking-wider italic mb-1">Official Inquiry</p>
                            <p class="text-lg md:text-xl font-bold">
                                <a href="mailto:info@mekarinakses.id" class="hover:text-gold-400 transition">info@mekarinakses.id</a>
                            </p>
                        </div>
                    </div>

                    <div class="glass p-7 rounded-[32px] flex items-center hover:border-gold-500 transition group">
                        <div class="w-16 h-16 bg-purple-900 rounded-2xl flex items-center justify-center mr-6 shrink-0 group-hover:rotate-12 transition">
                            <i class="fas fa-map-marker-alt text-gold-500 text-3xl"></i>
                        </div>
                        <div>
                            <p class="text-gold-500 text-xs font-black uppercase tracking-wider italic mb-1">HQ Location</p>
                            <p class="text-xl font-bold">Denpasar, Bali - ID</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: 1 Kartu Formulir Gabungan Lengkap -->
            <div class="glass p-8 md:p-10 rounded-[2.5rem] border border-gold-500/30 bg-purple-900/30 shadow-2xl">
                <?php if ($notif_status !== ''): ?>
                    <div class="mb-6 p-4 rounded-2xl border text-sm font-medium <?php echo $notif_status === 'success' ? 'bg-emerald-600/90 border-emerald-400 text-white' : 'bg-red-600/90 border-red-400 text-white'; ?>">
                        <p><?php echo htmlspecialchars($notif_pesan); ?></p>
                        <?php if ($wa_redirect_url !== ''): ?>
                            <a href="<?php echo htmlspecialchars($wa_redirect_url); ?>" target="_blank" class="inline-flex items-center gap-2 mt-3 px-4 py-2 bg-white text-emerald-950 font-black rounded-xl text-xs uppercase tracking-wider hover:bg-emerald-100 transition">
                                <i class="fab fa-whatsapp text-base"></i> Konfirmasi Cepat via WhatsApp
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="#formulir-section" class="space-y-8">
                    <!-- Bagian 1: Data Diri -->
                    <div>
                        <div class="flex items-center gap-3 mb-4 pb-2 border-b border-white/10">
                            <span class="w-7 h-7 rounded-full bg-gold-500 text-purple-950 font-black text-xs flex items-center justify-center shrink-0">1</span>
                            <h3 class="text-lg font-black uppercase tracking-wider text-gold-400">Data Diri</h3>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <label for="fm-nama" class="block text-white/90 text-xs font-bold uppercase tracking-wider mb-1.5">Nama Lengkap <span class="text-red-400">*</span></label>
                                <input type="text" id="fm-nama" name="nama" required value="<?php echo htmlspecialchars($_POST['nama'] ?? ''); ?>" class="w-full bg-purple-950/80 border border-white/15 rounded-xl px-4 py-3 outline-none focus:border-gold-500 transition text-sm text-white placeholder-purple-200/50" placeholder="Masukkan nama lengkap Anda">
                            </div>
                            <div>
                                <label for="fm-alamat" class="block text-white/90 text-xs font-bold uppercase tracking-wider mb-1.5">Alamat Lengkap Pemasangan <span class="text-red-400">*</span></label>
                                <textarea id="fm-alamat" name="alamat" required rows="3" class="w-full bg-purple-950/80 border border-white/15 rounded-xl px-4 py-3 outline-none focus:border-gold-500 transition text-sm text-white placeholder-purple-200/50" placeholder="Jl. Raya Sunset Road, Gang/No. Rumah, Kecamatan..."><?php echo htmlspecialchars($_POST['alamat'] ?? ''); ?></textarea>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="fm-hp" class="block text-white/90 text-xs font-bold uppercase tracking-wider mb-1.5">Nomor HP / WhatsApp <span class="text-red-400">*</span></label>
                                    <input type="tel" id="fm-hp" name="hp" required value="<?php echo htmlspecialchars($_POST['hp'] ?? ''); ?>" class="w-full bg-purple-950/80 border border-white/15 rounded-xl px-4 py-3 outline-none focus:border-gold-500 transition text-sm text-white placeholder-purple-200/50" placeholder="08xxxxxxxxxx">
                                </div>
                                <div>
                                    <label for="fm-email" class="block text-white/90 text-xs font-bold uppercase tracking-wider mb-1.5">Email (Opsional)</label>
                                    <input type="email" id="fm-email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" class="w-full bg-purple-950/80 border border-white/15 rounded-xl px-4 py-3 outline-none focus:border-gold-500 transition text-sm text-white placeholder-purple-200/50" placeholder="nama@email.com">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bagian 2: Pilihan Layanan & Paket Internet -->
                    <div>
                        <div class="flex items-center gap-3 mb-4 pb-2 border-b border-white/10">
                            <span class="w-7 h-7 rounded-full bg-gold-500 text-purple-950 font-black text-xs flex items-center justify-center shrink-0">2</span>
                            <h3 class="text-lg font-black uppercase tracking-wider text-gold-400">Pilihan Layanan &amp; Paket</h3>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <label for="fm-layanan" class="block text-white/90 text-xs font-bold uppercase tracking-wider mb-1.5">Jenis Layanan <span class="text-red-400">*</span></label>
                                <select id="fm-layanan" name="jenis_layanan" required style="background-color: #1e0a3d; color: #ffffff;" class="w-full border border-white/15 rounded-xl px-4 py-3 outline-none focus:border-gold-500 transition text-sm">
                                    <option value="Rumahan" <?php echo (($_POST['jenis_layanan'] ?? '') === 'Rumahan') ? 'selected' : ''; ?>>Rumahan (Home Broadband)</option>
                                    <option value="Bisnis" <?php echo (($_POST['jenis_layanan'] ?? '') === 'Bisnis') ? 'selected' : ''; ?>>Bisnis (Business Dedicated &amp; Corporate)</option>
                                </select>
                            </div>

                            <div>
                                <label for="fm-paket" class="block text-white/90 text-xs font-bold uppercase tracking-wider mb-1.5">Paket Internet <span class="text-red-400">*</span></label>
                                <select id="fm-paket" name="paket" required style="background-color: #1e0a3d; color: #ffffff;" class="w-full border border-white/15 rounded-xl px-4 py-3 outline-none focus:border-gold-500 transition text-sm">
                                    <option value="" disabled selected>-- Pilih Paket Internet --</option>
                                    <?php foreach ($daftar_paket as $pkt): 
                                        $nama_pkt = $pkt['nama_paket'] ?? 'Paket Internet';
                                        $kecepatan_pkt = $pkt['kecepatan'] ?? '';
                                        $harga_raw = $pkt['harga'] ?? 0;
                                        $harga_fmt = is_numeric($harga_raw) ? 'Rp ' . number_format((float)$harga_raw, 0, ',', '.') . ' / bulan' : (string)$harga_raw;
                                        $kat_raw = strtolower($pkt['kategori'] ?? $nama_pkt);
                                        $kat_norm = (strpos($kat_raw, 'bisnis') !== false || strpos($kat_raw, 'dedicated') !== false || strpos($kat_raw, 'corp') !== false || strpos($kat_raw, 'pro') !== false) ? 'Bisnis' : 'Rumahan';
                                        $label_opsi = trim($nama_pkt . ($kecepatan_pkt !== '' ? ' - ' . $kecepatan_pkt : ''));
                                    ?>
                                        <option value="<?php echo htmlspecialchars($label_opsi); ?>" data-kategori="<?php echo $kat_norm; ?>" data-harga="<?php echo htmlspecialchars($harga_fmt); ?>">
                                            <?php echo htmlspecialchars($label_opsi . ' (' . $harga_fmt . ')'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                    <option value="Konsultasi / Cek Area Terlebih Dahulu" data-kategori="Semua" data-harga="Menyesuaikan hasil survei">
                                        Konsultasi / Cek Area Terlebih Dahulu
                                    </option>
                                </select>
                            </div>

                            <div>
                                <label for="fm-harga" class="block text-white/90 text-xs font-bold uppercase tracking-wider mb-1.5">Estimasi Harga</label>
                                <input type="text" id="fm-harga" name="harga" readonly class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm font-bold text-gold-400 outline-none" placeholder="Otomatis muncul setelah memilih paket">
                            </div>
                        </div>
                    </div>

                    <!-- Bagian 3: Verifikasi Keamanan & Info ODP -->
                    <div>
                        <div class="flex items-center gap-3 mb-4 pb-2 border-b border-white/10">
                            <span class="w-7 h-7 rounded-full bg-gold-500 text-purple-950 font-black text-xs flex items-center justify-center shrink-0">3</span>
                            <h3 class="text-lg font-black uppercase tracking-wider text-gold-400">Verifikasi Keamanan</h3>
                        </div>

                        <div class="mb-4">
                            <label for="jawaban-captcha" class="block text-white/90 text-xs font-bold uppercase tracking-wider mb-2">
                                Soal Matematika: <span class="text-gold-400 text-base font-black ml-1"><?php echo $angka1 . ' + ' . $angka2; ?> = ?</span> <span class="text-red-400">*</span>
                            </label>
                            <input type="hidden" name="token_captcha" value="<?php echo htmlspecialchars($captcha_token); ?>">
                            <input type="number" id="jawaban-captcha" name="jawaban_captcha" required min="0" max="100" class="w-full bg-purple-950/80 border border-white/15 rounded-xl px-4 py-3 outline-none focus:border-gold-500 transition text-sm text-white placeholder-purple-200/50" placeholder="Masukkan hasil penjumlahan di atas">
                        </div>

                        <!-- Kotak Informasi Pengecekan ODP (Tergabung di Dalam Form) -->
                        <div class="p-4 rounded-2xl bg-gold-500/10 border border-gold-500/30 flex items-start gap-3">
                            <div class="w-8 h-8 bg-gold-500/20 rounded-xl flex items-center justify-center shrink-0 mt-0.5">
                                <i class="fas fa-info-circle text-gold-400 text-base"></i>
                            </div>
                            <div>
                                <p class="font-bold text-gold-400 text-xs leading-relaxed">
                                    Tim teknis kami akan melakukan pengecekan titik ODP berdasarkan alamat yang Anda masukkan dan menghubungi Anda melalui WhatsApp.
                                </p>
                                <p class="text-white/70 text-[11px] mt-1">
                                    Kami akan memverifikasi ketersediaan jaringan dan menjadwalkan survei/pemasangan terdekat.
                                </p>
                            </div>
                        </div>
                    </div>

                    <button type="submit" name="submit_coverage" class="w-full py-4 bg-gold-500 text-purple-950 font-black rounded-2xl shadow-xl shadow-gold-500/20 hover:bg-gold-400 hover:scale-[1.01] transition uppercase tracking-wider text-sm italic">
                        Kirim Pengajuan <i class="fas fa-paper-plane ml-2"></i>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Section Informasi Operasional & Peta Lokasi -->
    <section class="py-24 px-6 max-w-7xl mx-auto grid md:grid-cols-2 gap-16">
        <div class="glass p-8 rounded-[40px] border-white/10">
            <h3 class="text-2xl font-black mb-6 text-gold-500 uppercase tracking-widest italic">Jam Operasional</h3>
            <div class="space-y-4">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 bg-gold-500/20 text-gold-400 rounded-2xl flex items-center justify-center shrink-0"><i class="fas fa-clock"></i></div>
                    <div>
                        <p class="text-white/90 font-semibold text-sm">Layanan Kantor &amp; Administrasi</p>
                        <p class="text-purple-300/80 text-sm">Senin &ndash; Sabtu, 08.00&ndash;17.00 WITA</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 bg-gold-500/20 text-gold-400 rounded-2xl flex items-center justify-center shrink-0"><i class="fas fa-headset"></i></div>
                    <div>
                        <p class="text-white/90 font-semibold text-sm">Dukungan NOC &amp; Penanganan Gangguan</p>
                        <p class="text-purple-300/80 text-sm">24/7 (via WhatsApp +62 819-1261-6716)</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="rounded-3xl overflow-hidden border border-white/10">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3958.674199143414!2d115.2089392143615!3d-8.675533494364464!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd243c3f3a4e2dd%3A0x8f2b5c0e0e0e0e0e!2sPT.%20Mekarin%20Akses%20Benjaya!5e0!3m2!1sid!2sid!4v1733000000000!5m2!1sid!2sid"
                class="w-full h-72 md:h-80"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
            ></iframe>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-purple-950/90 border-t border-white/10 pt-16 pb-24 md:pb-12 text-white/85">
      <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-8 pb-12 border-b border-white/10">
          <div class="lg:col-span-3 space-y-4">
            <a href="index.php" class="inline-flex items-center gap-3">
              <img src="assets/img/logo.png" alt="Logo PT. Mekarin Akses Benjaya" class="h-12 w-auto">
              <span class="text-xl font-black tracking-tight uppercase italic text-white">
                Mekarin <span class="text-gold-400">Akses</span>
              </span>
            </a>
            <p class="text-sm leading-relaxed text-white/80">
              PT. Mekarin Akses Benjaya &mdash; Mitra Reseller Resmi PT Jinom Network Indonesia yang menghadirkan solusi konektivitas fiber optik dan infrastruktur IT andal di Bali.
            </p>
          </div>

          <div class="lg:col-span-3 space-y-3">
            <h3 class="text-sm font-black uppercase tracking-wider text-gold-400">Hubungi Kami</h3>
            <ul class="space-y-3 text-sm text-white/85">
              <li class="flex items-start gap-3">
                <i class="fas fa-map-marker-alt text-gold-400 mt-1 shrink-0"></i>
                <span>Denpasar, Bali, Indonesia</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fab fa-whatsapp text-gold-400 shrink-0"></i>
                <a href="https://wa.me/6281912616716" target="_blank" class="hover:text-gold-400 transition">+62 819-1261-6716</a>
              </li>
              <li class="flex items-center gap-3">
                <i class="fas fa-envelope text-gold-400 shrink-0"></i>
                <a href="mailto:info@mekarinakses.id" class="hover:text-gold-400 transition">info@mekarinakses.id</a>
              </li>
            </ul>
          </div>

          <div class="lg:col-span-2 space-y-3">
            <h3 class="text-sm font-black uppercase tracking-wider text-gold-400">Layanan</h3>
            <ul class="space-y-2.5 text-sm text-white/85">
              <li><a href="layanan.php" class="hover:text-gold-400 transition">Internet Rumah (50 Mbps)</a></li>
              <li><a href="layanan.php" class="hover:text-gold-400 transition">Business Pro (200 Mbps)</a></li>
              <li><a href="layanan.php" class="hover:text-gold-400 transition">Dedicated (300 Mbps)</a></li>
              <li><a href="layanan.php" class="hover:text-gold-400 transition">CCTV &amp; Managed Service</a></li>
            </ul>
          </div>

          <div class="lg:col-span-2 space-y-3">
            <h3 class="text-sm font-black uppercase tracking-wider text-gold-400">Navigasi</h3>
            <ul class="space-y-2.5 text-sm text-white/85">
              <li><a href="index.php" class="hover:text-gold-400 transition">Beranda</a></li>
              <li><a href="layanan.php" class="hover:text-gold-400 transition">Layanan &amp; Paket</a></li>
              <li><a href="tentang.php" class="hover:text-gold-400 transition">Tentang Kami</a></li>
              <li><a href="kontak.php" class="hover:text-gold-400 transition">Kontak Kami</a></li>
            </ul>
          </div>

          <div class="lg:col-span-2 space-y-4">
            <h3 class="text-sm font-black uppercase tracking-wider text-gold-400">Terhubung</h3>
            <div class="flex items-center gap-3">
              <a href="https://wa.me/6281912616716" target="_blank" aria-label="WhatsApp" class="w-9 h-9 rounded-full bg-white/10 hover:bg-gold-500 hover:text-purple-950 flex items-center justify-center transition">
                <i class="fab fa-whatsapp"></i>
              </a>
              <a href="https://instagram.com" target="_blank" aria-label="Instagram" class="w-9 h-9 rounded-full bg-white/10 hover:bg-gold-500 hover:text-purple-950 flex items-center justify-center transition">
                <i class="fab fa-instagram"></i>
              </a>
              <a href="https://facebook.com" target="_blank" aria-label="Facebook" class="w-9 h-9 rounded-full bg-white/10 hover:bg-gold-500 hover:text-purple-950 flex items-center justify-center transition">
                <i class="fab fa-facebook-f"></i>
              </a>
            </div>
            <p class="text-xs leading-relaxed text-white/75">
              Kantor: Senin&ndash;Sabtu, 08.00&ndash;17.00 WITA<br>
              NOC &amp; Gangguan: 24/7
            </p>
          </div>
        </div>

        <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-white/75">
          <p>&copy; 2026 PT. Mekarin Akses Benjaya. All rights reserved.</p>
          <p>Official Reseller Partner of PT Jinom Network Indonesia</p>
        </div>
      </div>
    </footer>

    <!-- Chatbot UI -->
    <div id="chatbot-ui">
        <button id="chatbot-toggle" class="fixed bottom-6 right-6 z-50 w-16 h-16 md:w-20 md:h-20 bg-gold-500 rounded-3xl shadow-lg flex items-center justify-center hover:scale-110 transition group"><i class="fas fa-comment-dots text-purple-950 text-4xl"></i></button>
        <div id="chatbot-window" class="hidden fixed bottom-24 right-6 w-[calc(100vw-2rem)] md:w-[500px] lg:w-[600px] h-[500px] max-h-[80vh] flex flex-col shadow-2xl rounded-2xl z-50 overflow-hidden border border-white/10">
            <div class="bg-purple-900 p-5 flex justify-between items-center border-b border-white/10 font-black tracking-widest text-[15px] font-medium leading-relaxed uppercase text-gold-400"><span>Mekarin Bot Assistant</span><button id="close-chat"><i class="fas fa-times"></i></button></div>
            <div id="chat-messages" class="flex-1 w-full overflow-y-auto p-6 flex flex-col space-y-4 bg-purple-950/80 text-[15px] font-medium leading-relaxed scrollbar-hide break-words"></div>
            <div id="chat-actions" class="p-4 bg-purple-950 grid grid-cols-2 gap-3 border-t border-white/10"></div>
            <div class="p-4 bg-purple-900 flex gap-2 border-t border-white/10">
                <input type="text" id="chat-input" class="flex-1 bg-white/5 border border-white/10 rounded-xl px-4 py-2 text-[15px] font-medium leading-relaxed outline-none focus:border-gold-500 transition text-white" placeholder="Ketik pertanyaan...">
                <button id="send-chat" class="w-10 h-10 bg-gold-500 text-purple-950 rounded-xl flex items-center justify-center hover:scale-105 transition"><i class="fas fa-paper-plane"></i></button>
            </div>
        </div>
    </div>

    <script src="js/chatbot.js"></script>
    <script>
        // Filter paket sesuai Jenis Layanan (Rumahan / Bisnis) & update estimasi harga
        const selectLayanan = document.getElementById('fm-layanan');
        const selectPaket = document.getElementById('fm-paket');
        const inputHarga = document.getElementById('fm-harga');

        function filterPaketByLayanan() {
            const layananDipilih = selectLayanan.value;
            let adaYangCocok = false;

            Array.from(selectPaket.options).forEach(opt => {
                if (!opt.value) return; // lewati placeholder
                const kat = opt.getAttribute('data-kategori');
                if (kat === 'Semua' || kat === layananDipilih) {
                    opt.hidden = false;
                    opt.disabled = false;
                    if (kat === layananDipilih) adaYangCocok = true;
                } else {
                    opt.hidden = true;
                    opt.disabled = true;
                }
            });

            // Jika ternyata di database tidak ada paket khusus kategori tersebut, tampilkan semua agar dropdown tidak kosong
            if (!adaYangCocok) {
                Array.from(selectPaket.options).forEach(opt => {
                    if (!opt.value) return;
                    opt.hidden = false;
                    opt.disabled = false;
                });
            }

            selectPaket.value = '';
            inputHarga.value = '';
        }

        selectLayanan.addEventListener('change', filterPaketByLayanan);
        selectPaket.addEventListener('change', function () {
            const selected = this.options[this.selectedIndex];
            inputHarga.value = selected ? (selected.getAttribute('data-harga') || '') : '';
        });

        // Jalankan filter awal saat halaman dimuat
        filterPaketByLayanan();

        // Toggle Mobile Menu
        const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        const closeMobileMenu = document.getElementById('close-mobile-menu');

        if (mobileMenuToggle && mobileMenu && closeMobileMenu) {
            mobileMenuToggle.addEventListener('click', () => {
                mobileMenu.classList.remove('-translate-x-full');
                mobileMenu.classList.add('translate-x-0');
            });
            closeMobileMenu.addEventListener('click', () => {
                mobileMenu.classList.remove('translate-x-0');
                mobileMenu.classList.add('-translate-x-full');
            });
            mobileMenu.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => {
                    mobileMenu.classList.remove('translate-x-0');
                    mobileMenu.classList.add('-translate-x-full');
                });
            });
        }
    </script>
</body>
</html>