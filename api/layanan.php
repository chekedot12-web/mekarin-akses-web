<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Solutions - Mekarin Akses</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <script>

        tailwind.config = { theme: { extend: { colors: { 

            purple: { 900: '#4c1d95', 950: '#1e0a3d' },

            gold: { 400: '#fbbf24', 500: '#f59e0b', 600: '#d97706' }

        } } } }

    </script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>.glass { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(15px); border: 1px solid rgba(255, 255, 255, 0.1); }
    .hero-gradient { background: linear-gradient(135deg, rgba(30,10,61,0.8) 0%, rgba(76,29,149,0.7) 100%); }
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }</style>

</head>

<body class="bg-purple-950 text-white font-sans overflow-x-hidden">

    <nav class="fixed w-full z-[100] glass border-none transition-all duration-500">

        <div class="max-w-7xl mx-auto px-6 flex justify-between h-20 items-center">

            <?php include 'koneksi.php'; ?>

            <a href="index.php" class="flex items-center group">

                <img src="assets/img/logo.png" alt="Logo" class="h-10 mr-3">

                <span class="text-xl font-black uppercase tracking-tighter italic">Mekarin <span class="text-gold-500">Akses</span></span>

            </a>

            <div class="hidden md:flex space-x-8 text-sm font-black uppercase tracking-[0.16em]">

                <a href="index.php" class="hover:text-gold-400 transition">Beranda</a>

                <a href="tentang.php" class="hover:text-gold-400 transition">Tentang Kami</a>

                <a href="layanan.php" class="text-gold-500 hover:text-gold-400 transition">Layanan & Paket</a>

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

        <a href="index.php" class="hover:text-gold-400 transition">Beranda</a>

        <a href="tentang.php" class="hover:text-gold-400 transition">Tentang Kami</a>

        <a href="layanan.php" class="text-gold-500 hover:text-gold-400 transition">Layanan & Paket</a>

        <a href="kontak.php" class="hover:text-gold-400 transition">Kontak Kami</a>

    </div>

    <header class="relative py-32 md:py-48 flex items-center px-6 overflow-hidden">

        <div class="absolute inset-0 z-0">

            <img src="/assets/img/frabre-network-2415988.jpg" class="w-full h-full object-cover opacity-30" alt="Jaringan Fiber Optik & Infra Teknologi - PT. Mekarin Akses Benjaya">

            <div class="absolute inset-0 hero-gradient"></div>

        </div>

        <div class="relative z-10 max-w-7xl mx-auto w-full animate__animated animate__fadeIn">

            <div class="grid lg:grid-cols-12 gap-10 items-center">

                <div class="lg:col-span-7 text-left">

                    <span class="inline-block rounded-full bg-gold-500/20 border border-gold-500/40 px-4 py-1.5 text-xs font-black uppercase tracking-widest text-gold-400 mb-4">Layanan & Paket</span>

                    <h1 class="text-5xl md:text-7xl font-black tracking-tighter uppercase leading-none italic mb-6">Solusi Konektivitas <span class="text-gold-500">Tanpa Batas</span></h1>

                    <p class="text-white/90 text-lg md:text-xl font-medium leading-relaxed tracking-normal">Nikmati pilihan paket internet fiber optik ultra cepat dan solusi IT terpadu yang dirancang khusus untuk mendukung produktivitas rumah tangga hingga operasional bisnis Anda.</p>

                </div>

                <div class="lg:col-span-5">

                    <div class="glass p-8 rounded-[2.5rem] border-gold-500/30 bg-purple-900/40 shadow-2xl space-y-4">

                        <div class="flex items-center gap-4">

                            <div class="w-12 h-12 bg-gold-500/20 text-gold-400 rounded-2xl flex items-center justify-center text-xl shrink-0"><i class="fas fa-shield-alt"></i></div>

                            <div>

                                <h3 class="text-base font-bold text-white uppercase tracking-tight">SLA Uptime 99.5%</h3>

                                <p class="text-xs text-white/80">Jaminan kestabilan jaringan fiber optik 24/7</p>

                            </div>

                        </div>

                        <div class="flex items-center gap-4">

                            <div class="w-12 h-12 bg-gold-500/20 text-gold-400 rounded-2xl flex items-center justify-center text-xl shrink-0"><i class="fas fa-headset"></i></div>

                            <div>

                                <h3 class="text-base font-bold text-white uppercase tracking-tight">Support Teknis 24/7</h3>

                                <p class="text-xs text-white/80">Respon cepat tim NOC & teknisi lokal di lapangan</p>

                            </div>

                        </div>

                        <div class="flex items-center gap-4">

                            <div class="w-12 h-12 bg-gold-500/20 text-gold-400 rounded-2xl flex items-center justify-center text-xl shrink-0"><i class="fas fa-infinity"></i></div>

                            <div>

                                <h3 class="text-base font-bold text-white uppercase tracking-tight">Unlimited Tanpa FUP</h3>

                                <p class="text-xs text-white/80">Kecepatan simetris murni tanpa kuota tersembunyi</p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </header>



    <section class="py-32 px-6 max-w-7xl mx-auto">

        <div class="text-center mb-20 animate__animated animate__fadeInUp"><h2 class="text-4xl font-black tracking-tighter uppercase italic text-gold-500">Premium Connection Plans</h2></div>

        <div class="relative mb-32">
            <button type="button" class="scroll-left hidden lg:flex absolute -left-5 top-1/2 -translate-y-1/2 z-20 w-12 h-12 rounded-full glass bg-purple-900/90 text-gold-400 items-center justify-center text-xl shadow-xl hover:bg-gold-500 hover:text-purple-950 transition"><i class="fas fa-chevron-left"></i></button>
            <button type="button" class="scroll-right hidden lg:flex absolute -right-5 top-1/2 -translate-y-1/2 z-20 w-12 h-12 rounded-full glass bg-purple-900/90 text-gold-400 items-center justify-center text-xl shadow-xl hover:bg-gold-500 hover:text-purple-950 transition"><i class="fas fa-chevron-right"></i></button>

            <div class="package-slider-container flex justify-start lg:justify-center items-stretch gap-6 overflow-x-auto snap-x snap-mandatory scroll-smooth pb-6 pt-8 px-4 no-scrollbar">

            <?php

            $q_paket = $conn->query("SELECT * FROM paket_internet ORDER BY id_paket ASC");

            $paket_count = $q_paket->rowCount();

            $default_paket = [

                ['nama_paket' => 'Home Starter', 'kecepatan' => '50 Mbps', 'harga' => 222000, 'keterangan' => 'Cocok untuk penggunaan rumah tangga, streaming HD, dan WFH.'],

                ['nama_paket' => 'Business Pro', 'kecepatan' => '200 Mbps', 'harga' => 275000, 'keterangan' => 'Pilihan terbaik untuk keluarga aktif, multi-perangkat, gaming, dan usaha kecil/kafe.'],

                ['nama_paket' => 'Enterprise Dedicated', 'kecepatan' => '300 Mbps', 'harga' => 385000, 'keterangan' => 'Kecepatan ultra-tinggi untuk kebutuhan berat, kantor, dan operasional bisnis intensif.'],

            ];

            $i = 0;

            if ($paket_count > 0):

                while ($row = $q_paket->fetch(PDO::FETCH_ASSOC)):

                    $i++;

                    $is_popular = ($i == 2);

                    $kecepatan_clean = preg_replace('/\s*Mbps/i', '', $row['kecepatan']);


                    $harga_formatted = number_format($row['harga'], 0, ',', '.');

                    $wa_text = urlencode("Halo Admin Mekarin Akses, saya ingin memilih Paket {$row['nama_paket']} ({$kecepatan_clean}, Rp {$harga_formatted}/bulan).");

            ?>

            <div class="glass p-8 md:p-10 rounded-[40px] <?= $is_popular ? 'border-gold-500 bg-purple-900/30 md:scale-105 shadow-2xl relative' : 'border-white/10 hover:border-gold-500 transition group' ?> text-center flex flex-col justify-between">

                <?php if ($is_popular): ?>

                    <div class="absolute -top-4 left-1/2 -translate-x-1/2 bg-gold-500 text-purple-950 px-6 py-2 text-xs font-black tracking-wider uppercase rounded-full shadow-lg">Paling Populer</div>

                <?php endif; ?>

                <div>

                    <span class="inline-block rounded-full <?= $is_popular ? 'bg-gold-500/20' : 'bg-white/10' ?> px-4 py-1 text-xs font-black uppercase tracking-wider text-gold-400 mb-4 <?= $is_popular ? 'mt-2' : '' ?>"><?= htmlspecialchars($row['nama_paket']) ?></span>

                    <?php
                    $is_bisnis = stripos($row['nama_paket'], 'Business') !== false || stripos($row['nama_paket'], 'Enterprise') !== false || stripos($row['nama_paket'], 'Dedicated') !== false;
                    if ($is_bisnis): ?>
                        <span class="inline-block px-3 py-1 bg-gold-500/20 border border-gold-500/40 text-gold-400 text-xs font-black rounded-full mb-3 uppercase tracking-wider">SLA 99.5% • Paket Bisnis</span>
                    <?php else: ?>
                        <span class="inline-block px-3 py-1 bg-purple-500/20 border border-purple-500/40 text-purple-400 text-xs font-black rounded-full mb-3 uppercase tracking-wider">Unlimited • Paket Rumah</span>
                    <?php endif; ?>

                    <div class="text-5xl font-black text-gold-500 mb-2 italic"><?= htmlspecialchars($kecepatan_clean) ?> <span class="text-base text-white uppercase">Mbps</span></div>

                    <p class="text-2xl font-black text-gold-400 mb-3">Rp <?= $harga_formatted ?> <span class="text-sm font-medium text-white/80">/ bulan</span></p>

                    <p class="text-sm text-white/85 mb-6 leading-relaxed"><?= htmlspecialchars($row['keterangan']) ?></p>

                    <ul class="space-y-3 mb-8 text-sm font-medium leading-relaxed text-white/90 text-left">

                        <li class="flex items-start gap-3"><i class="fas fa-check-circle text-gold-400 mt-1 shrink-0"></i><span>100% Fiber Optic (FTTH)</span></li>

                        <li class="flex items-start gap-3"><i class="fas fa-check-circle text-gold-400 mt-1 shrink-0"></i><span>Unlimited Tanpa FUP</span></li>

                        <li class="flex items-start gap-3"><i class="fas fa-check-circle text-gold-400 mt-1 shrink-0"></i><span>Support Teknis 24/7</span></li>

                    </ul>

                </div>

                <div class="flex flex-col gap-3">

                    <a href="https://wa.me/6281912616716?text=<?= $wa_text ?>" target="_blank" class="block w-full py-4 bg-gold-500 text-purple-950 rounded-2xl text-sm font-black tracking-wider <?= $is_popular ? 'shadow-lg' : '' ?> hover:bg-gold-400 transition uppercase">Pilih Paket via WA</a>

                    <button type="button" onclick="document.getElementById('chatbot-toggle').click()" class="block w-full py-3.5 glass rounded-2xl text-sm font-bold text-white hover:bg-white/10 transition uppercase tracking-wider">Tanya Asisten Virtual</button>

                </div>

            </div>

                <?php endwhile; ?>

            <?php else: ?>

                <?php foreach ($default_paket as $dp):

                    $i++;

                    $is_popular = ($i == 2);

                    $kecepatan_clean = preg_replace('/\s*Mbps/i', '', $dp['kecepatan']);

                    $harga_formatted = number_format($dp['harga'], 0, ',', '.');

                    $wa_text = urlencode("Halo Admin Mekarin Akses, saya ingin memilih Paket {$dp['nama_paket']} ({$kecepatan_clean} Mbps, Rp {$harga_formatted}/bulan).");

                ?>

                <div class="w-[285px] sm:w-[300px] shrink-0 snap-center glass p-8 md:p-10 rounded-[40px] <?= $is_popular ? 'border-gold-500 bg-purple-900/30 shadow-2xl relative' : 'border-white/10 hover:border-gold-500 transition group' ?> text-center flex flex-col justify-between">

                    <?php if ($is_popular): ?>

                        <div class="absolute -top-4 left-1/2 -translate-x-1/2 bg-gold-500 text-purple-950 px-6 py-2 text-xs font-black tracking-wider uppercase rounded-full shadow-lg">Paling Populer</div>

                    <?php endif; ?>

                    <div>

                        <span class="inline-block rounded-full <?= $is_popular ? 'bg-gold-500/20' : 'bg-white/10' ?> px-4 py-1 text-xs font-black uppercase tracking-wider text-gold-400 mb-4 <?= $is_popular ? 'mt-2' : '' ?>"><?= htmlspecialchars($dp['nama_paket']) ?></span>

                    <?php
                    $is_bisnis_dp = stripos($dp['nama_paket'], 'Business') !== false || stripos($dp['nama_paket'], 'Enterprise') !== false || stripos($dp['nama_paket'], 'Dedicated') !== false;
                    if ($is_bisnis_dp): ?>
                        <span class="inline-block px-3 py-1 bg-gold-500/20 border border-gold-500/40 text-gold-400 text-xs font-black rounded-full mb-3 uppercase tracking-wider">SLA 99.5% • Paket Bisnis</span>
                    <?php else: ?>
                        <span class="inline-block px-3 py-1 bg-purple-500/20 border border-purple-500/40 text-purple-400 text-xs font-black rounded-full mb-3 uppercase tracking-wider">Unlimited • Paket Rumah</span>
                    <?php endif; ?>

                        <div class="text-5xl font-black text-gold-500 mb-2 italic"><?= htmlspecialchars($kecepatan_clean) ?> <span class="text-base text-white uppercase">Mbps</span></div>

                        <p class="text-2xl font-black text-gold-400 mb-3">Rp <?= $harga_formatted ?> <span class="text-sm font-medium text-white/80">/ bulan</span></p>

                        <p class="text-sm text-white/85 mb-6 leading-relaxed"><?= htmlspecialchars($dp['keterangan']) ?></p>

                        <ul class="space-y-3 mb-8 text-sm font-medium leading-relaxed text-white/90 text-left">

                            <li class="flex items-start gap-3"><i class="fas fa-check-circle text-gold-400 mt-1 shrink-0"></i><span>100% Fiber Optic (FTTH)</span></li>

                            <li class="flex items-start gap-3"><i class="fas fa-check-circle text-gold-400 mt-1 shrink-0"></i><span>Unlimited Tanpa FUP</span></li>

                            <li class="flex items-start gap-3"><i class="fas fa-check-circle text-gold-400 mt-1 shrink-0"></i><span>Support Teknis 24/7</span></li>

                        </ul>

                    </div>

                    <div class="flex flex-col gap-3">

                        <a href="https://wa.me/6281912616716?text=<?= $wa_text ?>" target="_blank" class="block w-full py-4 bg-gold-500 text-purple-950 rounded-2xl text-sm font-black tracking-wider <?= $is_popular ? 'shadow-lg' : '' ?> hover:bg-gold-400 transition uppercase">Pilih Paket via WA</a>

                        <button type="button" onclick="document.getElementById('chatbot-toggle').click()" class="block w-full py-3.5 glass rounded-2xl text-sm font-bold text-white hover:bg-white/10 transition uppercase tracking-wider">Tanya Asisten Virtual</button>

                    </div>

                </div>

                <?php endforeach; ?>

            <?php endif; ?>

            </div>
        </div>

        <!-- Section Promo Bundling Hemat -->

        <div class="mb-32 glass p-8 md:p-12 rounded-[3rem] border-gold-500/30 bg-gradient-to-br from-purple-900/50 to-purple-950/90">

            <div class="text-center mb-12">

                <span class="inline-block rounded-full bg-gold-500/20 border border-gold-500/40 px-4 py-1.5 text-xs font-black uppercase tracking-widest text-gold-400 mb-4">Penawaran Spesial</span>

                <h2 class="text-3xl md:text-4xl font-black tracking-tighter uppercase italic text-white">Promo Bundling Hemat &mdash; <span class="text-gold-400">Lebih Lama Berlangganan, Lebih Banyak Gratisnya!</span></h2>

            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">

                <div class="glass p-6 rounded-3xl border-white/10 hover:border-gold-500/70 transition flex flex-col justify-between text-center">

                    <div>

                        <p class="text-sm font-black uppercase tracking-wider text-white/80 mb-2">Bayar 3 Bulan</p>

                        <div class="text-3xl font-black text-gold-400 mb-1 italic">FREE 1 Bulan</div>

                        <p class="text-xs font-bold text-white/75 mb-6">(Total 4 Bulan)</p>

                    </div>

                    <a href="https://wa.me/6281912616716?text=Halo%20Admin%20Mekarin%20Akses%2C%20saya%20ingin%20klaim%20Promo%20Bundling%20Bayar%203%20Bulan%20FREE%201%20Bulan." target="_blank" class="block w-full py-3 bg-gold-500 text-purple-950 rounded-xl text-xs font-black uppercase tracking-wider hover:bg-gold-400 transition">Klaim Promo via WhatsApp</a>

                </div>

                <div class="glass p-6 rounded-3xl border-white/10 hover:border-gold-500/70 transition flex flex-col justify-between text-center">

                    <div>

                        <p class="text-sm font-black uppercase tracking-wider text-white/80 mb-2">Bayar 5 Bulan</p>

                        <div class="text-3xl font-black text-gold-400 mb-1 italic">FREE 2 Bulan</div>

                        <p class="text-xs font-bold text-white/75 mb-6">(Total 7 Bulan)</p>

                    </div>

                    <a href="https://wa.me/6281912616716?text=Halo%20Admin%20Mekarin%20Akses%2C%20saya%20ingin%20klaim%20Promo%20Bundling%20Bayar%205%20Bulan%20FREE%202%20Bulan." target="_blank" class="block w-full py-3 bg-gold-500 text-purple-950 rounded-xl text-xs font-black uppercase tracking-wider hover:bg-gold-400 transition">Klaim Promo via WhatsApp</a>

                </div>

                <div class="glass p-6 rounded-3xl border-white/10 hover:border-gold-500/70 transition flex flex-col justify-between text-center">

                    <div>

                        <p class="text-sm font-black uppercase tracking-wider text-white/80 mb-2">Bayar 9 Bulan</p>

                        <div class="text-3xl font-black text-gold-400 mb-1 italic">FREE 3 Bulan</div>

                        <p class="text-xs font-bold text-white/75 mb-6">(Total 12 Bulan)</p>

                    </div>

                    <a href="https://wa.me/6281912616716?text=Halo%20Admin%20Mekarin%20Akses%2C%20saya%20ingin%20klaim%20Promo%20Bundling%20Bayar%209%20Bulan%20FREE%203%20Bulan." target="_blank" class="block w-full py-3 bg-gold-500 text-purple-950 rounded-xl text-xs font-black uppercase tracking-wider hover:bg-gold-400 transition">Klaim Promo via WhatsApp</a>

                </div>

                <div class="glass p-6 rounded-3xl border-gold-500 bg-purple-900/40 relative flex flex-col justify-between text-center shadow-xl">

                    <span class="inline-block mx-auto rounded-full bg-gold-500 text-purple-950 px-3 py-1 text-[10px] font-black uppercase tracking-wider mb-3">Paling Hemat!</span>

                    <div>

                        <p class="text-sm font-black uppercase tracking-wider text-white/90 mb-2">Bayar 17 Bulan</p>

                        <div class="text-3xl font-black text-gold-400 mb-1 italic">FREE 7 Bulan</div>

                        <p class="text-xs font-bold text-white/85 mb-6">(Total 24 Bulan)</p>

                    </div>

                    <a href="https://wa.me/6281912616716?text=Halo%20Admin%20Mekarin%20Akses%2C%20saya%20ingin%20klaim%20Promo%20Bundling%20Bayar%2017%20Bulan%20FREE%207%20Bulan." target="_blank" class="block w-full py-3 bg-gold-500 text-purple-950 rounded-xl text-xs font-black uppercase tracking-wider hover:bg-gold-400 transition">Klaim Promo via WhatsApp</a>

                </div>

            </div>

        </div>

        <div class="text-center mb-16"><h2 class="text-4xl font-black tracking-tighter uppercase italic text-gold-500">Solusi Layanan Korporat &amp; IT</h2></div>

        <div class="grid md:grid-cols-2 gap-10 mb-32">

            <div class="glass p-8 rounded-[40px] border-white/10 hover:border-gold-500/60 transition overflow-hidden group">

                <div class="relative overflow-hidden rounded-3xl mb-6">

                    <img src="/assets/img/survey-cctv.jpg" alt="Survei dan Pemeliharaan Solusi CCTV - PT. Mekarin Akses Benjaya" class="h-56 w-full object-cover group-hover:scale-105 transition duration-500">

                    <div class="absolute inset-0 bg-gradient-to-t from-purple-950/80 to-transparent"></div>

                </div>

                <div class="flex items-center gap-4 mb-4">

                    <div class="w-14 h-14 bg-gold-500 rounded-2xl flex items-center justify-center text-purple-950 text-2xl shrink-0"><i class="fas fa-video"></i></div>

                    <h3 class="text-2xl font-black uppercase italic">Solusi CCTV &amp; Keamanan</h3>

                </div>

                <p class="text-sm md:text-base text-white/85 leading-relaxed">Pemasangan kamera CCTV IP/Analog untuk rumah, ruko, kantor, dan villa lengkap dengan akses monitoring real-time dari smartphone.</p>

            </div>

            <div class="glass p-8 rounded-[40px] border-gold-500/20 bg-gold-500/5 hover:border-gold-500/60 transition overflow-hidden group">

                <div class="relative overflow-hidden rounded-3xl mb-6">

                    <img src="/assets/img/instalasi-fo.jpg" alt="Instalasi Fiber Optik IT Managed Service - PT. Mekarin Akses Benjaya" class="h-56 w-full object-cover group-hover:scale-105 transition duration-500">

                    <div class="absolute inset-0 bg-gradient-to-t from-purple-950/80 to-transparent"></div>

                </div>

                <div class="flex items-center gap-4 mb-4">

                    <div class="w-14 h-14 bg-gold-500 rounded-2xl flex items-center justify-center text-purple-950 text-2xl shrink-0"><i class="fas fa-network-wired"></i></div>

                    <h3 class="text-2xl font-black uppercase italic text-gold-400">IT Managed Service</h3>

                </div>

                <p class="text-sm md:text-base text-white/90 leading-relaxed">Jasa instalasi jaringan LAN/WiFi gedung, konfigurasi router/hotspot, perawatan infrastruktur server, dan dukungan teknis berkala.</p>

            </div>

        </div>

        <!-- Section FAQ Layanan -->

        <div class="max-w-4xl mx-auto">

            <div class="text-center mb-12">

                <span class="text-gold-400 text-sm font-black uppercase tracking-widest">Informasi Tambahan</span>

                <h2 class="text-3xl md:text-4xl font-black tracking-tighter uppercase italic mt-2">Pertanyaan Umum <span class="text-gold-500">(FAQ)</span></h2>

            </div>

            <div class="space-y-4" id="faq-accordion">

                <div class="glass rounded-2xl border border-white/10 overflow-hidden">

                    <button type="button" class="faq-toggle w-full px-6 py-5 text-left flex justify-between items-center font-bold text-base md:text-lg text-white hover:text-gold-400 transition" aria-expanded="false">

                        <span>Apakah paket internet Mekarin Akses memiliki batasan kuota (FUP)?</span>

                        <i class="fas fa-chevron-down text-gold-400 transition-transform duration-300"></i>

                    </button>

                    <div class="faq-content hidden px-6 pb-5 text-sm md:text-base text-white/85 leading-relaxed">

                        Tidak. Seluruh paket internet Mekarin Akses menggunakan 100% Fiber Optic murni tanpa batasan kuota (Unlimited) dan tanpa FUP, sehingga kecepatan Anda tetap stabil setiap saat.

                    </div>

                </div>

                <div class="glass rounded-2xl border border-white/10 overflow-hidden">

                    <button type="button" class="faq-toggle w-full px-6 py-5 text-left flex justify-between items-center font-bold text-base md:text-lg text-white hover:text-gold-400 transition" aria-expanded="false">

                        <span>Berapa lama estimasi proses instalasi setelah pendaftaran?</span>

                        <i class="fas fa-chevron-down text-gold-400 transition-transform duration-300"></i>

                    </button>

                    <div class="faq-content hidden px-6 pb-5 text-sm md:text-base text-white/85 leading-relaxed">

                        Setelah survei lokasi dan titik ODP terkonfirmasi, tim teknisi kami umumnya menyelesaikan instalasi dalam 1-3 hari kerja.

                    </div>

                </div>

                <div class="glass rounded-2xl border border-white/10 overflow-hidden">

                    <button type="button" class="faq-toggle w-full px-6 py-5 text-left flex justify-between items-center font-bold text-base md:text-lg text-white hover:text-gold-400 transition" aria-expanded="false">

                        <span>Apakah perangkat modem/ONT sudah termasuk dalam paket?</span>

                        <i class="fas fa-chevron-down text-gold-400 transition-transform duration-300"></i>

                    </button>

                    <div class="faq-content hidden px-6 pb-5 text-sm md:text-base text-white/85 leading-relaxed">

                        Ya, perangkat modem/ONT dipinjamkan selama masa berlangganan aktif tanpa biaya pembelian perangkat tambahan.

                    </div>

                </div>

                <div class="glass rounded-2xl border border-white/10 overflow-hidden">

                    <button type="button" class="faq-toggle w-full px-6 py-5 text-left flex justify-between items-center font-bold text-base md:text-lg text-white hover:text-gold-400 transition" aria-expanded="false">

                        <span>Bagaimana cara dan syarat klaim promo bundling hemat?</span>

                        <i class="fas fa-chevron-down text-gold-400 transition-transform duration-300"></i>

                    </button>

                    <div class="faq-content hidden px-6 pb-5 text-sm md:text-base text-white/85 leading-relaxed">

                        Promo bundling berlaku untuk pembayaran di muka (3, 5, 9, atau 17 bulan) bagi pelanggan baru maupun pelanggan aktif. Anda cukup klik tombol Klaim Promo via WhatsApp di atas untuk aktivasi.

                    </div>

                </div>

            </div>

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

    </script>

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

        document.querySelectorAll('.faq-toggle').forEach(button => {

            button.addEventListener('click', () => {

                const content = button.nextElementSibling;

                const icon = button.querySelector('i');

                const isExpanded = button.getAttribute('aria-expanded') === 'true';



                button.setAttribute('aria-expanded', !isExpanded);

                content.classList.toggle('hidden');

                icon.classList.toggle('rotate-180');

            });

        });

    </script>

</body>

</html>




