<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Mekarin Akses</title>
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
    .hero-gradient { background: linear-gradient(135deg, rgba(30,10,61,0.8) 0%, rgba(76,29,149,0.7) 100%); }</style>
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
                <a href="tentang.php" class="hover:text-gold-400 transition">Tentang Kami</a>
                <a href="layanan.php" class="hover:text-gold-400 transition">Layanan & Paket</a>
                <a href="kontak.php" class="text-gold-500 hover:text-gold-400 transition">Kontak Kami</a>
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
        <a href="layanan.php" class="hover:text-gold-400 transition">Layanan & Paket</a>
        <a href="kontak.php" class="text-gold-500 hover:text-gold-400 transition">Kontak Kami</a>
    </div>
    <header class="relative py-32 md:py-48 flex items-center px-6 overflow-hidden">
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
    <section class="py-32 px-6 max-w-7xl mx-auto grid md:grid-cols-2 gap-20 items-stretch">
        <div>
            <h2 class="text-4xl font-black mb-10 tracking-tighter uppercase italic">Control <span class="text-gold-500">Center</span></h2>
            <div class="space-y-8">
                <div class="glass p-8 rounded-[40px] flex items-center hover:border-gold-500 transition group">
                    <div class="w-16 h-16 bg-gold-500 rounded-3xl flex items-center justify-center mr-6 shrink-0 group-hover:rotate-12 transition"><i class="fab fa-whatsapp text-purple-950 text-3xl"></i></div>
                    <div><p class="text-gold-500 text-xs font-black uppercase tracking-wider italic mb-1">VIP Priority Support</p><p class="text-2xl font-bold">+62 819-1261-6716</p></div>
                </div>
                <div class="glass p-8 rounded-[40px] flex items-center hover:border-gold-500 transition group">
                    <div class="w-16 h-16 bg-purple-900 rounded-3xl flex items-center justify-center mr-6 shrink-0 group-hover:rotate-12 transition"><i class="far fa-envelope text-gold-500 text-3xl"></i></div>
                    <div><p class="text-gold-500 text-xs font-black uppercase tracking-wider italic mb-1">Official Inquiry</p><p class="text-lg md:text-xl font-bold"><a href="mailto:info@mekarinakses.id" class="hover:text-gold-400 transition">info@mekarinakses.id</a></p></div>
                </div>
                <div class="glass p-8 rounded-[40px] flex items-center">
                    <div class="w-16 h-16 bg-purple-900 rounded-3xl flex items-center justify-center mr-6 shrink-0"><i class="fas fa-map-marker-alt text-gold-500 text-3xl"></i></div>
                    <div><p class="text-gold-500 text-xs font-black uppercase tracking-wider italic mb-1">HQ Location</p><p class="text-xl font-bold">Denpasar, Bali - ID</p></div>
                </div>
            </div>
        </div>
        <div class="glass p-12 rounded-[50px] border-gold-500/20 relative overflow-hidden shadow-2xl animate__animated animate__fadeInRight h-full flex flex-col justify-between">
            <h2 class="text-2xl font-black mb-8 text-center text-gold-500 uppercase tracking-widest italic">Check Coverage</h2>
            <form class="space-y-6 flex-1 flex flex-col justify-center">
                <div class="space-y-2"><label class="text-white/90 not-italic text-sm font-semibold ml-2">Full Name</label><input type="text" id="cov-name" class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 outline-none focus:ring-2 focus:ring-gold-400 transition text-sm text-white placeholder-purple-200/70" placeholder="Ex: Jonathan Doe"></div>
                <div class="space-y-2"><label class="text-white/90 not-italic text-sm font-semibold ml-2">Address</label><textarea id="cov-address" class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 outline-none focus:ring-2 focus:ring-gold-400 transition text-sm text-white placeholder-purple-200/70" rows="3" placeholder="Jl. Raya Sunset Road..."></textarea><p class="text-xs text-purple-300/70 ml-2 mt-1">Masukkan nama jalan, kelurahan, atau kecamatan di area Denpasar & Bali</p></div>
                <button type="button" id="btn-submit-coverage" class="w-full py-5 bg-gold-500 text-purple-950 font-black rounded-2xl shadow-xl shadow-gold-500/20 hover:scale-[1.02] transition uppercase tracking-wider text-sm italic">Submit Application</button>
                <div id="cov-notification" class="hidden rounded-2xl px-4 py-3 text-sm font-medium"></div>
            </form>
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
                        <p class="text-white/90 font-semibold text-sm">Layanan Kantor & Administrasi</p>
                        <p class="text-purple-300/80 text-sm">Senin – Sabtu, 08.00–17.00 WITA</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 bg-gold-500/20 text-gold-400 rounded-2xl flex items-center justify-center shrink-0"><i class="fas fa-headset"></i></div>
                    <div>
                        <p class="text-white/90 font-semibold text-sm">Dukungan NOC & Penanganan Gangguan</p>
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
        document.getElementById('btn-submit-coverage').addEventListener('click', function () {
            const nameInput = document.getElementById('cov-name');
            const addressInput = document.getElementById('cov-address');
            const notification = document.getElementById('cov-notification');

            const name = nameInput.value.trim();
            const address = addressInput.value.trim();

            if (!name || !address) {
                notification.className = 'rounded-2xl px-4 py-3 text-sm font-medium bg-red-600/90 border border-red-400 text-white';
                notification.innerHTML = 'Mohon lengkapi Full Name dan Address terlebih dahulu sebelum melakukan pengecekan coverage.<br><br><a href="https://wa.me/6281912616716" class="underline hover:text-purple-100 mt-2 inline-block">Hubungi Admin via WhatsApp</a>';
                notification.classList.remove('hidden');
                return;
            }

            notification.className = 'rounded-2xl px-4 py-3 text-sm font-medium bg-emerald-600/90 border border-emerald-400 text-white';
            notification.textContent = `Terima kasih ${name}, data alamat Anda sedang diteruskan ke tim teknis untuk pengecekan titik ODP terdekat...`;
            notification.classList.remove('hidden');

            const message = `Halo Admin Mekarin Akses, saya ingin melakukan pengecekan coverage layanan.\n\nNama: ${name}\nAlamat: ${address}`;
            const whatsappUrl = `https://wa.me/6281912616716?text=${encodeURIComponent(message)}`;
            window.open(whatsappUrl, '_blank');
        });
    </script>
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
</body>
</html>

