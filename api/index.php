<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mekarin Akses - High-End Internet & IT Solutions</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <script>
        tailwind.config = {
            theme: { extend: { colors: { 
                purple: { 900: '#4c1d95', 950: '#1e0a3d' },
                gold: { 400: '#fbbf24', 500: '#f59e0b', 600: '#d97706' }
            } } }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .glass { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(15px); border: 1px solid rgba(255, 255, 255, 0.1); }
        .hero-gradient { background: linear-gradient(135deg, rgba(30,10,61,0.8) 0%, rgba(76,29,149,0.7) 100%); }
        .text-gold-gradient { background: linear-gradient(to right, #fbbf24, #d97706); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-purple-950 text-white font-sans overflow-x-hidden">





    <nav class="fixed w-full z-[100] glass border-none transition-all duration-500">
        <div class="max-w-7xl mx-auto px-6 lg:px-12 flex justify-between h-20 items-center">
            <?php include 'koneksi.php'; ?>
            <a href="index.php" class="flex items-center group">
                <img src="assets/img/logo.png" alt="Logo" class="h-10 mr-3">
                <span class="text-xl font-black uppercase tracking-tighter italic">Mekarin <span class="text-gold-500">Akses</span></span>
            </a>
            <div class="hidden md:flex space-x-10 text-sm font-black uppercase tracking-[0.18em]">
                <a href="index.php" class="text-gold-500 hover:text-gold-400 transition">Beranda</a>
                <a href="tentang.php" class="hover:text-gold-400 transition">Tentang Kami</a>
                <a href="layanan.php" class="hover:text-gold-400 transition">Layanan & Paket</a>
                <a href="kontak.php" class="hover:text-gold-400 transition">Kontak Kami</a>
            </div>
            <button id="mobile-menu-toggle" class="md:hidden text-white text-2xl focus:outline-none" aria-label="Open mobile menu">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>
    <div id="mobile-menu" class="fixed top-0 left-0 w-full h-full bg-purple-950 z-[90] flex flex-col items-center justify-center space-y-8 text-xl font-black uppercase tracking-wider transition-transform duration-300 transform -translate-x-full md:hidden">
        <button id="close-mobile-menu" class="absolute top-6 right-6 text-white text-3xl focus:outline-none" aria-label="Close mobile menu">
            <i class="fas fa-times"></i>
        </button>
        <a href="index.php" class="text-gold-500 hover:text-gold-400 transition">Beranda</a>
        <a href="tentang.php" class="hover:text-gold-400 transition">Tentang Kami</a>
        <a href="layanan.php" class="hover:text-gold-400 transition">Layanan & Paket</a>
        <a href="kontak.php" class="hover:text-gold-400 transition">Kontak Kami</a>
    </div>
    <header class="relative min-h-screen flex items-center px-6 pt-24 pb-16 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="<?php echo htmlspecialchars($hero_banner); ?>" class="w-full h-full object-cover opacity-25" alt="Customer Service Mekarin">
            <div class="absolute inset-0 hero-gradient"></div>
            <div class="absolute -top-32 -right-24 h-96 w-96 rounded-full bg-gold-500/20 blur-[110px]"></div>
            <div class="absolute -bottom-40 -left-20 h-[28rem] w-[28rem] rounded-full bg-purple-500/30 blur-[120px]"></div>
        </div>
        <div class="relative z-10 max-w-7xl mx-auto w-full grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            <div class="animate__animated animate__fadeInLeft text-center lg:text-left">
                <span class="inline-flex items-center gap-3 rounded-full border border-gold-500/30 bg-purple-950/50 px-5 py-3 text-gold-400 font-black tracking-widest uppercase text-sm md:text-base mb-7"><span class="h-2 w-2 rounded-full bg-gold-400 animate-pulse"></span> Future of Connectivity</span>
                <?php
                $sql = "SELECT judul, deskripsi, banner FROM beranda ORDER BY id_beranda ASC LIMIT 1";
                $result = $conn->query($sql);
                if ($result && $result->rowCount() > 0) {
                    $row = $result->fetch(PDO::FETCH_ASSOC);
                    $judul_hero = $row["judul"];
                    $deskripsi_hero = $row["deskripsi"];
                    $banner_db = trim($row["banner"] ?? '');
                } else {
                    $judul_hero = "Selamat Datang di PT. Mekarin Akses Benjaya";
                    $deskripsi_hero = "Nikmati layanan internet fiber optik super cepat, stabil, dan dukungan teknis 24/7 untuk rumah maupun bisnis Anda.";
                    $banner_db = "";
                }

                // Banner resolution logic
                $default_banner = "assets/img/CS.jpg";
                if (!empty($banner_db)) {
                    if (preg_match('/^https?:\/\//i', $banner_db)) {
                        $hero_banner = $banner_db;
                    } else {
                        $local_path_1 = __DIR__ . '/../public/assets/' . $banner_db;
                        $local_path_2 = __DIR__ . '/assets/' . $banner_db;
                        $local_path_3 = __DIR__ . '/' . $banner_db;
                        if (file_exists($local_path_1)) {
                            $hero_banner = '/public/assets/' . $banner_db;
                        } elseif (file_exists($local_path_2)) {
                            $hero_banner = 'assets/' . $banner_db;
                        } elseif (file_exists($local_path_3)) {
                            $hero_banner = $banner_db;
                        } else {
                            $hero_banner = $default_banner;
                        }
                    }
                } else {
                    $hero_banner = $default_banner;
                }
                ?>
                <h1 class="text-5xl sm:text-6xl xl:text-7xl font-black mb-7 tracking-tighter leading-[0.95]"><?php echo $judul_hero; ?></h1>
                <p class="max-w-xl mx-auto lg:mx-0 text-white/90 text-lg md:text-xl mb-9 leading-relaxed"><?php echo $deskripsi_hero; ?></p>
                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                    <a href="layanan.php" class="px-9 py-4 bg-gold-500 text-purple-950 font-black rounded-full shadow-lg shadow-gold-500/20 hover:scale-105 hover:bg-gold-400 transition">JELAJAHI SOLUSI <i class="fas fa-arrow-right ml-2"></i></a>
                    <a href="kontak.php" class="px-8 py-4 rounded-full border border-white/20 bg-white/5 font-bold hover:bg-white/10 transition">Hubungi Kami</a>
                </div>
                <div class="mt-10 flex flex-wrap justify-center lg:justify-start gap-x-7 gap-y-3 text-sm font-bold text-white/90">
                    <span><i class="fas fa-check-circle text-gold-400 mr-2"></i>Fiber Optic Murni</span>
                    <span><i class="fas fa-check-circle text-gold-400 mr-2"></i>Support 24/7</span>
                </div>
            </div>
            <div class="relative animate__animated animate__fadeInRight max-w-2xl mx-auto w-full">
                <div class="absolute -inset-5 rounded-[3rem] bg-gradient-to-br from-gold-500/25 to-purple-500/20 blur-2xl"></div>
                <div class="relative rounded-[2.5rem] border border-white/15 bg-white/5 p-3 shadow-2xl backdrop-blur-sm rotate-1 hover:rotate-0 transition duration-500">
                    <img src="<?php echo htmlspecialchars($hero_banner); ?>" alt="Customer Service Mekarin" class="h-[300px] sm:h-[420px] w-full rounded-[2rem] object-cover">
                    <div class="absolute inset-3 rounded-[2rem] bg-gradient-to-t from-purple-950/80 via-transparent to-transparent"></div>
                    <div class="absolute bottom-7 left-7 right-7 flex items-end justify-between gap-4">
                        <div><span class="text-gold-400 text-sm font-black uppercase tracking-[0.2em]">BUILT FOR WHAT'S NEXT</span><p class="mt-1 text-xl sm:text-2xl font-black">Koneksi tanpa batas.</p></div>
                        <div class="hidden sm:flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gold-500 text-purple-950 text-xl shadow-lg"><i class="fas fa-wifi"></i></div>
                    </div>
                </div>
                <div class="absolute -left-4 sm:-left-10 top-10 glass rounded-2xl px-4 py-3 shadow-xl animate-pulse"><i class="fas fa-bolt text-gold-400 mr-2"></i><span class="text-sm font-bold">Fiber 100%</span></div>
                <div class="absolute -right-2 sm:-right-8 bottom-24 glass rounded-2xl px-4 py-3 shadow-xl"><i class="fas fa-infinity text-purple-400 mr-2"></i><span class="text-sm font-bold">Unlimited Tanpa FUP</span></div>
            </div>
        </div>
    </header>

    <section class="py-20 md:py-24 bg-purple-950 px-6">
        <div class="max-w-7xl mx-auto grid lg:grid-cols-2 gap-20 items-center text-left">
            <div class="relative animate__animated animate__fadeInLeft">
                <img src="/assets/img/instalasi-fo.jpg" alt="Instalasi Jaringan Fiber Optik & ODP Lapangan - PT. Mekarin Akses Benjaya" class="rounded-[50px] shadow-2xl z-10 relative object-cover h-[500px] w-full">
                <div class="absolute -top-10 -left-10 w-40 h-40 bg-gold-500 rounded-full blur-[80px] opacity-20 animate-pulse"></div>
            </div>
            <div class="animate__animated animate__fadeInRight">
                <h2 class="text-5xl font-black mb-8 tracking-tighter uppercase leading-none italic">Speed of <span class="text-gold-500">Light,</span> <br>Total Stability.</h2>
                <p class="text-white/90 text-lg mb-10 leading-relaxed">"Mendefinisikan ulang konektivitas digital dengan infrastruktur fiber optik murni FTTH."</p>
                <div class="grid grid-cols-2 gap-4 text-center">
                    <div class="glass p-6 rounded-3xl"><div class="text-gold-500 text-3xl font-black mb-1 italic">100%</div><div class="text-xs uppercase font-black tracking-wide text-gold-300">Pure Fiber</div></div>
                    <div class="glass p-6 rounded-3xl"><div class="text-gold-500 text-3xl font-black mb-1 italic">99.5%</div><div class="text-xs uppercase font-black tracking-wide text-gold-300">Uptime SLA Bisnis</div></div>
                </div>
            </div>
        </div>
    </section>

    <section class="relative py-16 md:py-24 bg-gradient-to-b from-purple-950 via-purple-900/30 to-purple-950 px-6 text-center overflow-hidden">
        <div class="absolute -top-28 left-1/2 -translate-x-1/2 h-72 w-72 rounded-full bg-gold-500/10 blur-[100px]"></div>
        <div class="relative z-10 max-w-7xl mx-auto">
            <span class="text-gold-400 text-sm font-black uppercase tracking-[0.25em]">One partner. More possibilities.</span>
            <h2 class="text-4xl md:text-5xl font-black tracking-tighter uppercase italic mt-4 mb-5">Premium <span class="text-gold-gradient">Core Solutions</span></h2>
            <p class="max-w-2xl mx-auto text-white/80 mb-14">Teknologi konektivitas dan keamanan yang dirancang untuk mendukung kebutuhan rumah hingga perusahaan.</p>
            <div class="grid md:grid-cols-3 gap-7 text-left">
                <div class="glass p-5 rounded-[2rem] border-white/10 hover:border-gold-500/70 hover:-translate-y-2 transition duration-300 group shadow-xl shadow-purple-950/30">
                    <div class="relative overflow-hidden rounded-2xl mb-6"><img src="/assets/img/instalasi-fo.jpg" alt="Instalasi Fiber Optik Enterprise Hub - PT. Mekarin Akses Benjaya" class="h-52 w-full object-cover transition duration-700 group-hover:scale-110"><div class="absolute inset-0 bg-gradient-to-t from-purple-950/80 to-transparent"></div><span class="absolute bottom-4 left-4 rounded-full bg-gold-500 px-3 py-1 text-[10px] font-black uppercase tracking-widest text-purple-950">Business</span></div>
                    <div class="flex items-center gap-3 mb-3"><span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gold-500/15 text-gold-400"><i class="fas fa-building"></i></span><h3 class="text-xl font-bold uppercase tracking-tight italic">Enterprise Hub</h3></div>
                    <p class="text-white/85 text-sm leading-relaxed">Solusi dedicated internet kelas enterprise untuk stabilitas bisnis tanpa henti.</p>
                </div>
                <div class="glass p-5 rounded-[2rem] border-gold-500/50 bg-purple-900/40 hover:-translate-y-2 transition duration-300 group shadow-xl shadow-gold-500/10">
                    <div class="relative overflow-hidden rounded-2xl mb-6"><img src="/assets/img/noc.jpg" alt="Network Operations Center & Konfigurasi Perangkat - PT. Mekarin Akses Benjaya" class="h-52 w-full object-cover transition duration-700 group-hover:scale-110"><div class="absolute inset-0 bg-gradient-to-t from-purple-950/80 to-transparent"></div><span class="absolute bottom-4 left-4 rounded-full bg-gold-500 px-3 py-1 text-[10px] font-black uppercase tracking-widest text-purple-950">Priority Care</span></div>
                    <div class="flex items-center gap-3 mb-3"><span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gold-500/20 text-gold-400"><i class="fas fa-headset"></i></span><h3 class="text-xl font-bold uppercase tracking-tight text-gold-400 italic">VIP Experience</h3></div>
                    <p class="text-white/85 text-sm leading-relaxed">Layanan prioritas eksklusif dengan dukungan teknisi standby 24 jam.</p>
                </div>
                <div class="glass p-5 rounded-[2rem] border-white/10 hover:border-gold-500/70 hover:-translate-y-2 transition duration-300 group shadow-xl shadow-purple-950/30">
                    <div class="relative overflow-hidden rounded-2xl mb-6"><img src="/assets/img/survey-cctv.jpg" alt="Survei & Instalasi Sistem CCTV / Infrastruktur IT Indoor - PT. Mekarin Akses Benjaya" class="h-52 w-full object-cover transition duration-700 group-hover:scale-110"><div class="absolute inset-0 bg-gradient-to-t from-purple-950/80 to-transparent"></div><span class="absolute bottom-4 left-4 rounded-full bg-gold-500 px-3 py-1 text-[10px] font-black uppercase tracking-widest text-purple-950">Managed CCTV</span></div>
                    <div class="flex items-center gap-3 mb-3"><span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gold-500/15 text-gold-400"><i class="fas fa-video"></i></span><h3 class="text-xl font-bold uppercase tracking-tight italic">Instalasi & Manajemen CCTV</h3></div>
                    <p class="text-white/85 text-sm leading-relaxed">Pemasangan kamera CCTV dan pengelolaan sistem keamanan untuk membantu memantau aset Anda dengan lebih aman.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Section 1: Preview Paket Internet Unggulan -->
    <section class="py-24 md:py-32 bg-purple-950 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <span class="text-gold-400 text-sm font-black uppercase tracking-widest">Pilihan Terbaik</span>
                <h2 class="text-4xl md:text-5xl font-black tracking-tighter uppercase italic mt-3 mb-4">Paket Internet <span class="text-gold-gradient">Unggulan</span></h2>
                <p class="max-w-2xl mx-auto text-white/85 text-base md:text-lg">Kecepatan tinggi tanpa batas kuota (Unlimited) untuk rumah hingga kebutuhan bisnis.</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8 items-stretch">
                <?php
                $q_paket_index = $conn->query("SELECT * FROM paket_internet ORDER BY id_paket ASC LIMIT 3");
                $default_paket_index = [
                    ['nama_paket' => 'Home Starter', 'kecepatan' => '50 Mbps', 'harga' => 222000, 'keterangan' => '100% Fiber Optic murni tanpa FUP,Stabil untuk streaming HD & WFH,Ideal untuk 1-4 perangkat aktif', 'label' => 'Paket Rumah'],
                    ['nama_paket' => 'Business Pro', 'kecepatan' => '200 Mbps', 'harga' => 275000, 'keterangan' => 'Koneksi super cepat untuk banyak perangkat,Prioritas routing untuk meeting & cloud,Dukungan teknis responsif 24/7', 'label' => 'Paket Bisnis'],
                    ['nama_paket' => 'Enterprise Dedicated', 'kecepatan' => '300 Mbps', 'harga' => 385000, 'keterangan' => 'SLA 99.5% Uptime untuk operasional bisnis,Tersedia opsi Static IP & Bandwidth 1:1,Monitoring jaringan proaktif', 'label' => 'Paket Dedicated'],
                ];
                $paket_index_list = [];
                if ($q_paket_index && $q_paket_index->rowCount() > 0) {
                    while ($row = $q_paket_index->fetch(PDO::FETCH_ASSOC)) {
                        $paket_index_list[] = $row;
                    }
                } else {
                    $paket_index_list = $default_paket_index;
                }

                foreach ($paket_index_list as $idx => $paket):
                    $is_popular = ($idx === 1);
                    $kecepatan_clean = preg_replace('/\s*Mbps/i', '', trim($paket['kecepatan']));
                    $harga_formatted = number_format($paket['harga'], 0, ',', '.');
                    $chip_class = $is_popular ? 'bg-gold-500/20' : 'bg-white/10';
                    $card_class = $is_popular ? 'border-gold-500 bg-purple-900/30 shadow-2xl relative md:-translate-y-2' : 'border-white/10 hover:border-gold-500/70';
                    $label_class = $is_popular ? 'text-gold-400' : '';
                    $sub_judul = $paket['label'] ?? $paket['nama_paket'];
                    $fitur_raw = !empty($paket['keterangan']) ? $paket['keterangan'] : ($default_paket_index[$idx]['keterangan'] ?? '');
                    $fitur_list = array_filter(array_map('trim', explode(',', $fitur_raw)));
                ?>
                <div class="glass p-8 rounded-[2.5rem] <?= $card_class ?> transition flex flex-col justify-between text-center">
                    <?php if ($is_popular): ?>
                    <div class="absolute -top-4 left-1/2 -translate-x-1/2 bg-gold-500 text-purple-950 px-5 py-1.5 text-xs font-black tracking-wider uppercase rounded-full shadow-lg">Paling Populer</div>
                    <?php endif; ?>
                    <div>
                        <span class="inline-block rounded-full <?= $chip_class ?> px-4 py-1 text-xs font-black uppercase tracking-wider text-gold-400 mb-4 <?= $is_popular ? 'mt-2' : '' ?>"><?= htmlspecialchars($paket['nama_paket']) ?></span>
                        <div class="text-5xl font-black text-gold-500 mb-2 italic"><?= htmlspecialchars($kecepatan_clean) ?> <span class="text-lg text-white">Mbps</span></div>
                        <p class="text-lg font-black text-gold-400 mb-4">Rp <?= $harga_formatted ?> <span class="text-xs font-medium text-white/80">/ bulan</span></p>
                        <h3 class="text-xl font-bold mb-6 uppercase tracking-wider <?= $label_class ?>"><?= htmlspecialchars($sub_judul) ?></h3>
                        <ul class="space-y-3 mb-8 text-sm font-medium text-white/90 text-left">
                            <?php foreach ($fitur_list as $fitur): ?>
                            <li class="flex items-start gap-3"><i class="fas fa-check-circle text-gold-400 mt-1 shrink-0"></i><span><?= htmlspecialchars($fitur) ?></span></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="flex flex-col gap-3">
                        <a href="layanan.php" class="w-full py-3.5 bg-gold-500 text-purple-950 font-black rounded-2xl text-sm uppercase tracking-wider hover:bg-gold-400 transition<?= $is_popular ? ' shadow-lg' : '' ?>">Pilih Paket</a>
                        <button type="button" onclick="document.getElementById('chatbot-toggle').click()" class="w-full py-3.5 glass rounded-2xl text-sm font-bold text-white hover:bg-white/10 transition uppercase tracking-wider">Tanya Chatbot</button>
                    </div>
                </div>
                <?php endforeach; ?>

            </div>
        </div>
    </section>
    <!-- Section 2: Mengapa Memilih Kami -->
    <section class="py-24 md:py-32 bg-gradient-to-b from-purple-950 via-purple-900/20 to-purple-950 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <span class="text-gold-400 text-sm font-black uppercase tracking-widest">Keunggulan Layanan</span>
                <h2 class="text-4xl md:text-5xl font-black tracking-tighter uppercase italic mt-3 mb-4">Mengapa <span class="text-gold-gradient">Memilih Kami?</span></h2>
                <p class="max-w-2xl mx-auto text-white/85 text-base md:text-lg">Komitmen penuh kami dalam menghadirkan konektivitas andal dan layanan purna jual terbaik.</p>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="glass p-7 rounded-3xl border-white/10 hover:border-gold-500/60 transition">
                    <div class="w-14 h-14 rounded-2xl bg-gold-500/20 text-gold-400 flex items-center justify-center text-2xl mb-5"><i class="fas fa-headset"></i></div>
                    <h3 class="text-lg font-black uppercase tracking-tight mb-2">Support Teknis Responsif</h3>
                    <p class="text-white/85 text-sm leading-relaxed">Tim bantuan teknis siap melayani kendala Anda dengan cepat dan ramah kapan saja.</p>
                </div>
                <div class="glass p-7 rounded-3xl border-white/10 hover:border-gold-500/60 transition">
                    <div class="w-14 h-14 rounded-2xl bg-gold-500/20 text-gold-400 flex items-center justify-center text-2xl mb-5"><i class="fas fa-user-shield"></i></div>
                    <h3 class="text-lg font-black uppercase tracking-tight mb-2">Teknisi Lapangan Berpengalaman</h3>
                    <p class="text-white/85 text-sm leading-relaxed">Ditangani langsung oleh teknisi bersertifikat untuk instalasi rapi dan penanganan akurat.</p>
                </div>
                <div class="glass p-7 rounded-3xl border-white/10 hover:border-gold-500/60 transition">
                    <div class="w-14 h-14 rounded-2xl bg-gold-500/20 text-gold-400 flex items-center justify-center text-2xl mb-5"><i class="fas fa-network-wired"></i></div>
                    <h3 class="text-lg font-black uppercase tracking-tight mb-2">Infrastruktur Fiber Optik Stabil</h3>
                    <p class="text-white/85 text-sm leading-relaxed">Jaringan 100% fiber optik FTTH yang tahan terhadap cuaca dan minim latensi.</p>
                </div>
                <div class="glass p-7 rounded-3xl border-white/10 hover:border-gold-500/60 transition">
                    <div class="w-14 h-14 rounded-2xl bg-gold-500/20 text-gold-400 flex items-center justify-center text-2xl mb-5"><i class="fas fa-chart-line"></i></div>
                    <h3 class="text-lg font-black uppercase tracking-tight mb-2">Monitoring Jaringan Berkala</h3>
                    <p class="text-white/85 text-sm leading-relaxed">Pemantauan performa jaringan secara proaktif untuk menjaga kestabilan koneksi Anda.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 3: 3 Langkah Mudah Berlangganan -->
    <section class="py-24 md:py-32 bg-purple-950 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <span class="text-gold-400 text-sm font-black uppercase tracking-widest">Proses Cepat & Praktis</span>
                <h2 class="text-4xl md:text-5xl font-black tracking-tighter uppercase italic mt-3 mb-4">3 Langkah Mudah <span class="text-gold-gradient">Berlangganan</span></h2>
                <p class="max-w-2xl mx-auto text-white/85 text-base md:text-lg">Mulai nikmati internet cepat Mekarin Akses hanya dalam tiga tahap sederhana.</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="glass p-8 rounded-[2rem] border-white/10 text-center relative">
                    <div class="w-14 h-14 mx-auto mb-6 rounded-2xl bg-gold-500 text-purple-950 font-black text-2xl flex items-center justify-center shadow-lg">1</div>
                    <h3 class="text-xl font-black uppercase tracking-tight mb-3">Cek Coverage Area</h3>
                    <p class="text-white/85 text-sm leading-relaxed">Pastikan lokasi rumah atau kantor Anda terjangkau jaringan fiber optik kami melalui form kontak atau chatbot.</p>
                </div>
                <div class="glass p-8 rounded-[2rem] border-white/10 text-center relative">
                    <div class="w-14 h-14 mx-auto mb-6 rounded-2xl bg-gold-500 text-purple-950 font-black text-2xl flex items-center justify-center shadow-lg">2</div>
                    <h3 class="text-xl font-black uppercase tracking-tight mb-3">Pilih Paket & Survei Lokasi</h3>
                    <p class="text-white/85 text-sm leading-relaxed">Tentukan paket kecepatan yang sesuai kebutuhan, lalu tim kami akan menjadwalkan survei titik ODP terdekat.</p>
                </div>
                <div class="glass p-8 rounded-[2rem] border-white/10 text-center relative">
                    <div class="w-14 h-14 mx-auto mb-6 rounded-2xl bg-gold-500 text-purple-950 font-black text-2xl flex items-center justify-center shadow-lg">3</div>
                    <h3 class="text-xl font-black uppercase tracking-tight mb-3">Instalasi & Aktif</h3>
                    <p class="text-white/85 text-sm leading-relaxed">Teknisi profesional kami melakukan pemasangan perangkat hingga koneksi internet Anda aktif dan siap digunakan.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Section 4: CTA Penutup -->
    <section class="py-20 px-6">
        <div class="max-w-5xl mx-auto glass p-10 md:p-16 rounded-[3rem] border-gold-500/30 bg-gradient-to-br from-purple-900/60 to-purple-950/90 text-center shadow-2xl">
            <span class="text-gold-400 text-sm font-black uppercase tracking-widest">Siap Terhubung?</span>
            <h2 class="text-3xl md:text-5xl font-black tracking-tighter uppercase italic mt-3 mb-5">Tingkatkan Pengalaman <span class="text-gold-gradient">Internet Anda</span></h2>
            <p class="max-w-2xl mx-auto text-white/90 text-base md:text-lg mb-10 leading-relaxed">Konsultasikan kebutuhan internet rumah atau bisnis Anda bersama tim kami sekarang juga.</p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <button type="button" onclick="document.getElementById('chatbot-toggle').click()" class="w-full sm:w-auto px-8 py-4 glass border border-white/20 text-white font-black rounded-full hover:bg-white/10 transition uppercase tracking-wider text-sm">
                    <i class="fas fa-robot text-gold-400 mr-2"></i> Chat Asisten Virtual
                </button>
                <a href="https://wa.me/6281912616716" target="_blank" class="w-full sm:w-auto px-8 py-4 bg-gold-500 text-purple-950 font-black rounded-full shadow-lg shadow-gold-500/20 hover:bg-gold-400 hover:scale-105 transition uppercase tracking-wider text-sm">
                    <i class="fab fa-whatsapp mr-2 text-lg"></i> Hubungi via WhatsApp
                </a>
            </div>
        </div>
    </section>
    <!-- Footer -->
    <footer class="bg-purple-950/90 border-t border-white/10 pt-16 pb-24 md:pb-12 text-white/85">
      <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-8 pb-12 border-b border-white/10">
          <!-- Kolom 1: Brand & Identitas -->
          <div class="lg:col-span-3 space-y-4">
            <a href="index.php" class="inline-flex items-center gap-3">
              <img src="assets/img/logo.png" alt="Logo PT. Mekarin Akses Benjaya" class="h-12 w-auto">
              <span class="text-xl font-black tracking-tight uppercase italic text-white">
                Mekarin <span class="text-gold-400">Akses</span>
              </span>
            </a>
            <p class="text-sm leading-relaxed text-white/80">
              PT. Mekarin Akses Benjaya — Mitra Reseller Resmi PT Jinom Network Indonesia yang menghadirkan solusi konektivitas fiber optik dan infrastruktur IT andal di Bali.
            </p>
          </div>

          <!-- Kolom 2: Get in Touch -->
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

          <!-- Kolom 3: Layanan -->
          <div class="lg:col-span-2 space-y-3">
            <h3 class="text-sm font-black uppercase tracking-wider text-gold-400">Layanan</h3>
            <ul class="space-y-2.5 text-sm text-white/85">
              <li><a href="layanan.php" class="hover:text-gold-400 transition">Internet Rumah (50 Mbps)</a></li>
              <li><a href="layanan.php" class="hover:text-gold-400 transition">Business Pro (200 Mbps)</a></li>
              <li><a href="layanan.php" class="hover:text-gold-400 transition">Dedicated (300 Mbps)</a></li>
              <li><a href="layanan.php" class="hover:text-gold-400 transition">CCTV &amp; Managed Service</a></li>
            </ul>
          </div>

          <!-- Kolom 4: Navigasi -->
          <div class="lg:col-span-2 space-y-3">
            <h3 class="text-sm font-black uppercase tracking-wider text-gold-400">Navigasi</h3>
            <ul class="space-y-2.5 text-sm text-white/85">
              <li><a href="index.php" class="hover:text-gold-400 transition">Beranda</a></li>
              <li><a href="layanan.php" class="hover:text-gold-400 transition">Layanan &amp; Paket</a></li>
              <li><a href="tentang.php" class="hover:text-gold-400 transition">Tentang Kami</a></li>
              <li><a href="kontak.php" class="hover:text-gold-400 transition">Kontak Kami</a></li>
            </ul>
          </div>

          <!-- Kolom 5: Sosial Media & Jam Operasional -->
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
              Kantor: Senin–Sabtu, 08.00–17.00 WITA<br>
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
    <!-- Chatbot Logic -->
    <script src="js/chatbot.js"></script>
    <script>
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

            // Close mobile menu when a link is clicked
            mobileMenu.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => {
                    mobileMenu.classList.remove('translate-x-0');
                    mobileMenu.classList.add('-translate-x-full');
                });
            });
        }

        // Horizontal slider navigation logic
        document.addEventListener('DOMContentLoaded', () => {
            const containers = document.querySelectorAll('.package-slider-container');
            containers.forEach(container => {
                const wrapper = container.closest('.relative');
                if (!wrapper) return;
                const btnLeft = wrapper.querySelector('.scroll-left');
                const btnRight = wrapper.querySelector('.scroll-right');
                if (!btnLeft || !btnRight) return;

                const updateButtons = () => {
                    if (container.scrollWidth > container.clientWidth) {
                        btnLeft.style.display = container.scrollLeft > 10 ? 'flex' : 'none';
                        btnRight.style.display = container.scrollLeft < (container.scrollWidth - container.clientWidth - 10) ? 'flex' : 'none';
                    } else {
                        btnLeft.style.display = 'none';
                        btnRight.style.display = 'none';
                    }
                };

                container.addEventListener('scroll', updateButtons);
                window.addEventListener('resize', updateButtons);
                updateButtons();

                btnLeft.addEventListener('click', () => {
                    container.scrollBy({ left: -320, behavior: 'smooth' });
                });
                btnRight.addEventListener('click', () => {
                    container.scrollBy({ left: 320, behavior: 'smooth' });
                });
            });
        });
    </script>
</body>
</html>


