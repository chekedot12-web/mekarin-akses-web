<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Mekarin Akses</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <script>
        tailwind.config = { theme: { extend: { colors: { 
            purple: { 900: '#4c1d95', 950: '#1e0a3d' },
            gold: { 400: '#fbbf24', 500: '#f59e0b', 600: '#d97706' }
        } } } }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .glass { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(15px); border: 1px solid rgba(255, 255, 255, 0.1); }
        .hero-gradient { background: linear-gradient(135deg, rgba(30,10,61,0.8) 0%, rgba(76,29,149,0.7) 100%); }
    </style>
</head>
<body class="bg-purple-950 text-white font-sans overflow-x-hidden">
    <nav class="fixed w-full z-[100] glass border-none">
        <div class="max-w-7xl mx-auto px-6 flex justify-between h-20 items-center">
            <?php include 'koneksi.php'; ?>
            <a href="index.php" class="flex items-center group">
                <img src="assets/img/logo.png" alt="Logo" class="h-10 mr-3">
                <span class="text-xl font-black uppercase tracking-tighter italic">Mekarin <span class="text-gold-500">Akses</span></span>
            </a>
            <div class="hidden md:flex space-x-8 text-sm font-black uppercase tracking-[0.16em]">
                <a href="index.php" class="hover:text-gold-400 transition">Beranda</a>
                <a href="tentang.php" class="text-gold-500 hover:text-gold-400 transition">Tentang Kami</a>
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
        <a href="index.php" class="hover:text-gold-400 transition">Beranda</a>
        <a href="tentang.php" class="text-gold-500 hover:text-gold-400 transition">Tentang Kami</a>
        <a href="layanan.php" class="hover:text-gold-400 transition">Layanan & Paket</a>
        <a href="kontak.php" class="hover:text-gold-400 transition">Kontak Kami</a>
    </div>
    <header class="relative py-32 md:py-48 flex items-center px-6 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="/assets/img/noc.jpg" class="w-full h-full object-cover opacity-30" alt="Network Operations Center & Aktivitas Operasional - PT. Mekarin Akses Benjaya">
            <div class="absolute inset-0 hero-gradient"></div>
        </div>
        <div class="relative z-10 max-w-7xl mx-auto w-full animate__animated animate__fadeIn">
            <div class="grid lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 text-left">
                    <span class="inline-block rounded-full bg-gold-500/20 border border-gold-500/40 px-4 py-1.5 text-xs font-black uppercase tracking-widest text-gold-400 mb-4">Visi Perusahaan</span>
                    <h1 class="text-5xl md:text-7xl font-black tracking-tighter uppercase leading-none italic mb-6">Membangun <span class="text-gold-500">Masa Depan</span> Konektivitas</h1>
                    <p class="text-white/95 text-lg md:text-2xl font-medium leading-relaxed tracking-normal">Menjadi penyedia solusi konektivitas internet dan infrastruktur teknologi informasi terpercaya di Bali yang menghadirkan layanan berstandar nasional dengan sentuhan pelayanan lokal yang cepat, stabil, dan berorientasi pada kepuasan pelanggan.</p>
                </div>
                <div class="lg:col-span-5">
                    <div class="glass p-8 md:p-10 rounded-[2.5rem] border-gold-500/40 bg-purple-900/40 shadow-2xl relative">
                        <div class="absolute -top-4 right-8 bg-gold-500 text-purple-950 px-4 py-1 rounded-full text-xs font-black uppercase tracking-wider">Reseller Partner</div>
                        <div class="w-14 h-14 bg-gold-500/20 text-gold-400 rounded-2xl flex items-center justify-center text-2xl mb-6"><i class="fas fa-handshake"></i></div>
                        <h3 class="text-xl font-bold uppercase tracking-tight mb-3 text-gold-400">Infrastruktur Resmi PT Jinom</h3>
                        <p class="text-white/90 text-sm md:text-base leading-relaxed mb-6">Didukung penuh oleh infrastruktur resmi PT Jinom Network Indonesia, menjamin keandalan jaringan serat optik FTTH berkecepatan tinggi di seluruh wilayah Bali.</p>
                        <div class="flex items-center gap-3 text-sm font-bold text-white/90">
                            <i class="fas fa-check-circle text-gold-400"></i>
                            <span>100% Fiber Optic Berstandar Nasional</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <section class="py-32 px-6 max-w-7xl mx-auto">
        <div class="text-center mb-16">
            <span class="text-gold-400 text-sm font-black uppercase tracking-widest">Komitmen Kami</span>
            <h2 class="text-4xl md:text-5xl font-black tracking-tighter uppercase italic mt-3 mb-4">Misi <span class="text-gold-500">Perusahaan</span></h2>
            <p class="max-w-2xl mx-auto text-white/85 text-base md:text-lg">Langkah nyata dan terukur kami dalam menghadirkan ekosistem digital terbaik.</p>
        </div>
        <div class="grid md:grid-cols-2 gap-8 items-stretch">
            <div class="glass p-8 md:p-10 rounded-[2.5rem] border-white/10 hover:border-gold-500/60 transition flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <span class="w-12 h-12 rounded-2xl bg-gold-500 text-purple-950 font-black text-xl flex items-center justify-center shadow-lg">01</span>
                        <i class="fas fa-bolt text-gold-400 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3 uppercase tracking-tight">Koneksi Fiber Optik Andal</h3>
                    <p class="text-white/85 text-sm md:text-base leading-relaxed">Menyediakan layanan akses internet broadband dan dedicated berkecepatan tinggi yang didukung infrastruktur resmi PT Jinom Network Indonesia untuk menunjang produktivitas rumah tangga maupun operasional bisnis.</p>
                </div>
            </div>
            <div class="glass p-8 md:p-10 rounded-[2.5rem] border-white/10 hover:border-gold-500/60 transition flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <span class="w-12 h-12 rounded-2xl bg-gold-500 text-purple-950 font-black text-xl flex items-center justify-center shadow-lg">02</span>
                        <i class="fas fa-headset text-gold-400 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3 uppercase tracking-tight">Respons Teknis Lokal Cepat</h3>
                    <p class="text-white/85 text-sm md:text-base leading-relaxed">Memberikan dukungan penanganan gangguan dan pemeliharaan jaringan langsung di lapangan oleh tim teknisi berpengalaman dengan pemantauan NOC 24/7 guna meminimalkan downtime.</p>
                </div>
            </div>
            <div class="glass p-8 md:p-10 rounded-[2.5rem] border-white/10 hover:border-gold-500/60 transition flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <span class="w-12 h-12 rounded-2xl bg-gold-500 text-purple-950 font-black text-xl flex items-center justify-center shadow-lg">03</span>
                        <i class="fas fa-shield-alt text-gold-400 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3 uppercase tracking-tight">Layanan Fleksibel & Transparan</h3>
                    <p class="text-white/85 text-sm md:text-base leading-relaxed">Menawarkan pilihan paket kapasitas bandwidth yang sesuai kebutuhan pelanggan, didukung sistem administrasi, legalitas telekomunikasi, dan penagihan (billing) yang jelas serta transparan.</p>
                </div>
            </div>
            <div class="glass p-8 md:p-10 rounded-[2.5rem] border-white/10 hover:border-gold-500/60 transition flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <span class="w-12 h-12 rounded-2xl bg-gold-500 text-purple-950 font-black text-xl flex items-center justify-center shadow-lg">04</span>
                        <i class="fas fa-network-wired text-gold-400 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3 uppercase tracking-tight">Solusi IT & Keamanan Terpadu</h3>
                    <p class="text-white/85 text-sm md:text-base leading-relaxed">Melengkapi kebutuhan digital klien melalui layanan IT Managed Service dan sistem pengawasan CCTV modern untuk membangun kemitraan jangka panjang yang saling menguntungkan.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Section Dokumentasi & Aktivitas Lapangan -->
    <section class="py-24 px-6 max-w-7xl mx-auto">
        <div class="text-center mb-16">
            <span class="text-gold-400 text-sm font-black uppercase tracking-widest">Galeri Operasional</span>
            <h2 class="text-4xl md:text-5xl font-black tracking-tighter uppercase italic mt-3 mb-4">Dokumentasi &amp; <span class="text-gold-500">Aktivitas Lapangan</span></h2>
            <p class="max-w-2xl mx-auto text-white/85 text-base md:text-lg">Dedikasi tim teknis kami di lapangan dalam menjaga kualitas jaringan Anda.</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="glass p-4 rounded-3xl border-white/10 overflow-hidden group">
                <div class="overflow-hidden rounded-2xl mb-4">
                    <img src="/assets/img/instalasi-fo.jpg" alt="Instalasi Fiber Optik Pelanggan - PT. Mekarin Akses Benjaya" class="h-60 w-full object-cover rounded-2xl group-hover:scale-105 transition duration-500">
                </div>
                <h3 class="text-lg font-bold text-white px-2 pb-2">Instalasi Fiber Optik Pelanggan</h3>
            </div>
            <div class="glass p-4 rounded-3xl border-white/10 overflow-hidden group">
                <div class="overflow-hidden rounded-2xl mb-4">
                    <img src="/assets/img/noc.jpg" alt="Konfigurasi Perangkat & NOC - PT. Mekarin Akses Benjaya" class="h-60 w-full object-cover rounded-2xl group-hover:scale-105 transition duration-500">
                </div>
                <h3 class="text-lg font-bold text-white px-2 pb-2">Konfigurasi Perangkat &amp; NOC</h3>
            </div>
            <div class="glass p-4 rounded-3xl border-white/10 overflow-hidden group">
                <div class="overflow-hidden rounded-2xl mb-4">
                    <img src="/assets/img/survey-cctv.jpg" alt="Survei & Pemeliharaan Infrastruktur IT Indoor - PT. Mekarin Akses Benjaya" class="h-60 w-full object-cover rounded-2xl group-hover:scale-105 transition duration-500">
                </div>
                <h3 class="text-lg font-bold text-white px-2 pb-2">Survei &amp; Pemeliharaan Infrastruktur</h3>
            </div>
            <div class="glass p-4 rounded-3xl border-white/10 overflow-hidden group">
                <div class="overflow-hidden rounded-2xl mb-4">
                    <img src="/assets/img/noc.jpg" alt="Support & Pelanggan NOC 24/7 - PT. Mekarin Akses Benjaya" class="h-60 w-full object-cover rounded-2xl group-hover:scale-105 transition duration-500">
                </div>
                <h3 class="text-lg font-bold text-white px-2 pb-2">Support &amp; Pelanggan</h3>
            </div>
        </div>
    </section>
    <!-- Section Statistik & Kredibilitas Perusahaan -->
    <section class="py-20 bg-gradient-to-b from-purple-950 via-purple-900/20 to-purple-950 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 text-center">
                <div class="glass p-8 rounded-3xl border-white/10 hover:border-gold-500/60 transition">
                    <div class="text-4xl font-black text-gold-400 mb-2 italic">99.5%</div>
                    <h3 class="text-base font-black uppercase tracking-wider text-white mb-2">SLA Uptime</h3>
                    <p class="text-sm text-white/85 leading-relaxed">Stabilitas jaringan fiber optik terpantau.</p>
                </div>
                <div class="glass p-8 rounded-3xl border-white/10 hover:border-gold-500/60 transition">
                    <div class="text-4xl font-black text-gold-400 mb-2 italic">24/7</div>
                    <h3 class="text-base font-black uppercase tracking-wider text-white mb-2">NOC Support</h3>
                    <p class="text-sm text-white/85 leading-relaxed">Pemantauan dan respons cepat tim teknis.</p>
                </div>
                <div class="glass p-8 rounded-3xl border-white/10 hover:border-gold-500/60 transition">
                    <div class="text-4xl font-black text-gold-400 mb-2 italic">Bali</div>
                    <h3 class="text-base font-black uppercase tracking-wider text-white mb-2">Coverage</h3>
                    <p class="text-sm text-white/85 leading-relaxed">Menjangkau area residensial &amp; komersial di Denpasar dan sekitarnya.</p>
                </div>
                <div class="glass p-8 rounded-3xl border-white/10 hover:border-gold-500/60 transition">
                    <div class="text-4xl font-black text-gold-400 mb-2 italic">100%</div>
                    <h3 class="text-base font-black uppercase tracking-wider text-white mb-2">Fiber Optic</h3>
                    <p class="text-sm text-white/85 leading-relaxed">Infrastruktur FTTH modern berkecepatan tinggi.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Nilai Utama Perusahaan (Core Values) -->
    <section class="py-24 px-6 max-w-7xl mx-auto">
        <div class="text-center mb-16">
            <span class="text-gold-400 text-sm font-black uppercase tracking-widest">Prinsip Kami</span>
            <h2 class="text-4xl md:text-5xl font-black tracking-tighter uppercase italic mt-3 mb-4">Nilai Utama <span class="text-gold-500">Perusahaan</span></h2>
            <p class="max-w-2xl mx-auto text-white/85 text-base md:text-lg">Fondasi layanan kami dalam memberikan konektivitas terbaik bagi setiap pelanggan.</p>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="glass p-8 rounded-[2rem] border-white/10 hover:border-gold-500/60 transition">
                <div class="w-14 h-14 rounded-2xl bg-gold-500/20 text-gold-400 flex items-center justify-center text-2xl mb-6"><i class="fas fa-tachometer-alt"></i></div>
                <h3 class="text-xl font-black uppercase tracking-tight mb-3">Kecepatan &amp; Ketepatan</h3>
                <p class="text-white/85 text-sm md:text-base leading-relaxed">Penanganan instalasi dan pemeliharaan jaringan secara terukur oleh teknisi lapangan berpengalaman.</p>
            </div>
            <div class="glass p-8 rounded-[2rem] border-gold-500/30 bg-purple-900/20 hover:border-gold-500/60 transition">
                <div class="w-14 h-14 rounded-2xl bg-gold-500/20 text-gold-400 flex items-center justify-center text-2xl mb-6"><i class="fas fa-shield-alt"></i></div>
                <h3 class="text-xl font-black uppercase tracking-tight text-gold-400 mb-3">Transparansi Layanan</h3>
                <p class="text-white/90 text-sm md:text-base leading-relaxed">Koneksi simetris dan tanpa pembatasan kuota tersembunyi (FUP-Free) sesuai kebutuhan pelanggan.</p>
            </div>
            <div class="glass p-8 rounded-[2rem] border-white/10 hover:border-gold-500/60 transition">
                <div class="w-14 h-14 rounded-2xl bg-gold-500/20 text-gold-400 flex items-center justify-center text-2xl mb-6"><i class="fas fa-robot"></i></div>
                <h3 class="text-xl font-black uppercase tracking-tight mb-3">Inovasi Dukungan Digital</h3>
                <p class="text-white/85 text-sm md:text-base leading-relaxed">Integrasi layanan pelanggan real-time melalui asisten virtual dan pemantauan jaringan proaktif.</p>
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
</body>
</html>

