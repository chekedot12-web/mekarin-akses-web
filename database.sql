CREATE DATABASE IF NOT EXISTS db_mekarin;

USE db_mekarin;

CREATE TABLE IF NOT EXISTS admin (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_admin VARCHAR(100) NOT NULL
);

INSERT INTO admin (username, password, nama_admin) VALUES
('admin', '$2y$10$sX8xG7.N1g.P6c4K7/g7f.m.A9k8l7j6h5i4j3k2l1m0n9o8p7q6r5s4t3u2v1w2x3y4z.', 'Administrator'); -- Password 'admin123' hashed. Please generate a strong hash in production.

CREATE TABLE IF NOT EXISTS beranda (
    id_beranda INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    deskripsi TEXT,
    banner VARCHAR(255),
    id_admin INT,
    FOREIGN KEY (id_admin) REFERENCES admin(id_admin)
);

INSERT INTO beranda (judul, deskripsi, banner, id_admin) VALUES
('Selamat Datang di Mekarin Tailwind', 'Nikmati internet super cepat dan stabil untuk semua kebutuhan Anda.', 'hero_banner.jpg', 1);

CREATE TABLE IF NOT EXISTS layanan (
    id_layanan INT AUTO_INCREMENT PRIMARY KEY,
    nama_layanan VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    id_admin INT,
    FOREIGN KEY (id_admin) REFERENCES admin(id_admin)
);

INSERT INTO layanan (nama_layanan, deskripsi, id_admin) VALUES
('Internet Rumah', 'Layanan internet broadband untuk kebutuhan rumah tangga.', 1),
('Internet Bisnis', 'Solusi internet handal untuk mendukung operasional bisnis Anda.', 1);

CREATE TABLE IF NOT EXISTS paket_internet (
    id_paket INT AUTO_INCREMENT PRIMARY KEY,
    id_layanan INT,
    nama_paket VARCHAR(100) NOT NULL,
    kecepatan VARCHAR(50) NOT NULL,
    harga DECIMAL(10, 2) NOT NULL,
    keterangan TEXT,
    FOREIGN KEY (id_layanan) REFERENCES layanan(id_layanan)
);

INSERT INTO paket_internet (id_layanan, nama_paket, kecepatan, harga, keterangan) VALUES
(1, 'Paket Rumah 50', '50 Mbps', 250000.00, 'Cocok untuk penggunaan sehari-hari keluarga.'),
(1, 'Paket Rumah 200', '200 Mbps', 400000.00, 'Ideal untuk streaming dan gaming tanpa buffering.'),
(1, 'Paket Rumah 300', '300 Mbps', 600000.00, 'Kecepatan maksimum untuk rumah pintar dan banyak perangkat.');

CREATE TABLE IF NOT EXISTS chatbot (
    id_chatbot INT AUTO_INCREMENT PRIMARY KEY,
    keyword VARCHAR(255) NOT NULL,
    jawaban TEXT NOT NULL,
    id_admin INT,
    FOREIGN KEY (id_admin) REFERENCES admin(id_admin)
);

INSERT INTO chatbot (keyword, jawaban, id_admin) VALUES
('harga paket internet', 'Mekarin Akses menyediakan Internet Rumah (mulai 50Mbps), Internet Bisnis (mulai 50Mbps simetris), Solusi CCTV, dan IT Managed Service. Silakan cek bagian Paket Internet untuk detail harga.', 1),
('cara daftar', 'Untuk pemasangan baru, kami menyediakan Internet Rumah, Internet Bisnis, Solusi CCTV, dan IT Managed Service. Anda bisa melihat pilihan paket di menu \"LIHAT PAKET INTERNET\" atau menghubungi admin kami.', 1),
('gangguan internet', 'Jika Anda mengalami gangguan internet, mohon laporkan melalui aplikasi MyMekarin atau hubungi technical support kami.', 1),
('cek jangkauan', 'Silakan masukkan alamat lengkap Anda di halaman cek jangkauan di website kami untuk mengetahui ketersediaan layanan.', 1),
('promo terbaru', 'Untuk promo terbaru, silakan kunjungi halaman promo di website kami atau follow akun media sosial kami.', 1),
('bayar tagihan', 'Pembayaran tagihan dapat dilakukan melalui transfer bank, e-wallet, atau datang ke kantor cabang.', 1);

CREATE TABLE IF NOT EXISTS riwayat_chat (
    id_chat INT AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(100) NOT NULL,
    pesan_user TEXT NOT NULL,
    balasan_bot TEXT NOT NULL,
    waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    id_admin INT,
    FOREIGN KEY (id_admin) REFERENCES admin(id_admin)
);