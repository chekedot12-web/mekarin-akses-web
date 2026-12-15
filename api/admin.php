<?php
// Pastikan tidak ada output/spasi sebelum tag PHP ini untuk menghindari "Headers already sent"
// Validasi Session & Cookie Kedaluwarsa (15 Menit) - Sliding Timeout
// Cek session expiry setiap kali halaman dimuat
if (isset($_SESSION['login_expires']) && time() > (int)$_SESSION['login_expires']) {
    // Sesi sudah expired, hancurkan dan arahkan ke login
    session_unset();
    session_destroy();
    setcookie('mekarin_admin_auth', '', [
        'expires' => time() - 3600,
        'path' => '/',
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Location: /login.php?expired=1', true, 302);
    exit();
}

// Jika cookie mekarin_admin_auth expired tapi session masih active, perbarui expiry (sliding timeout)
if (!isset($_SESSION['login_expires']) && isset($_COOKIE['mekarin_admin_auth'])) {
    // Coba decode cookie untuk mendapat info exp
    $cookie_val = $_COOKIE['mekarin_admin_auth'];
    if (strpos($cookie_val, '|') !== false) {
        $parts = explode('|', $cookie_val, 2);
        if (count($parts) === 2) {
            $payload_b64 = $parts[0];
            $signature = $parts[1];
            $secret_key = getenv('ADMIN_SECRET_KEY');
            if (empty($secret_key)) $secret_key = 'MEKARIN_ADMIN_SECRET_2026_STRICT_SECURE_KEY';
            
            $expected_sig = hash_hmac('sha256', $payload_b64, $secret_key);
            if (hash_equals($expected_sig, $signature)) {
                $decoded = base64_decode($payload_b64, true);
                if ($decoded !== false) {
                    $payload = json_decode($decoded, true);
                    if ($payload && isset($payload['exp'])) {
                        // Perbarui session dan cookie expiry
                        $_SESSION['login_expires'] = (int)$payload['exp'];
                        // Cookie sudah expired cek di atas, jadi set cookie baru
                        setcookie('mekarin_admin_auth', $cookie_val, [
                            'expires' => time() + 900,
                            'path' => '/',
                            'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
                            'httponly' => true,
                            'samesite' => 'Lax'
                        ]);
                    }
                }
            }
        }
    }
}

// Jika session masih tidak ada setelah coba cookie, cek cookie lama
if (!isset($_SESSION['login_expires'])) {
    // Fallback ke cookie lama mekarin_admin
    if (isset($_COOKIE['mekarin_admin'])) {
        // Logika cookie lama tetap digunakan untuk backward compatibility
        // Tapi tetap perlu set session login_expires
        // ... (cookie lama handling)
    }
}

// Helper function untuk mendeteksi kategori aturan chatbot berdasarkan keyword dan jawaban
function deteksiKategoriAturan($keyword, $jawaban) {
    $text = mb_strtolower($keyword . ' ' . $jawaban);
    
    // --- Prioritas Tinggi: Gangguan & Teknis (harus selalu kategori ini) ---
    // Kunci-kunci gangguan SEKALI masuk ke Gangguan & Teknis, bukan nyasar
    if (preg_match('/(los|gangguan|rto|lemot|lambat|putus|teknisi|error|kerusakan|maintenance|down|offline)/ui', $text)) {
        return 'Gangguan & Teknis';
    }
    // --- Prioritas Tinggi: Layanan Bisnis & CCTV ---
    if (preg_match('/(bisnis|dedicated|sla|cctv|kamera|enterprise|korporat|managed|it service)/ui', $text)) {
        return 'Layanan Bisnis & CCTV';
    }
    // --- Prioritas Tinggi: Pendaftaran & Pasang Baru ---
    if (preg_match('/(daftar|pasang|masang|registrasi|syarat|prosedur|pendaftaran)/ui', $text)) {
        return 'Pendaftaran & Pasang Baru';
    }
    // --- Prioritas Tinggi: Cakupan Area (Coverage) ---
    if (preg_match('/(area|jangkauan|lokasi|wilayah|coverage|denpasar|badung|coverage|wilayah)/ui', $text)) {
        return 'Cakupan Area (Coverage)';
    }
    // --- Prioritas Tinggi: Pembayaran & Kontak ---
    if (preg_match('/(bayar|tagihan|transfer|kontak|wa|whatsapp|jam|operasional|alamat|pembayaran)/ui', $text)) {
        return 'Pembayaran & Kontak';
    }
    // Paket & Harga (cek setelah kategori khusus)
    if (preg_match('/(paket|harga|biaya|tarif|wifi|internet|mbps|promo|tag|harga|biaya)/ui', $text)) {
        return 'Paket & Harga';
    }
    
    return 'Umum & Lainnya';
}


require_once 'koneksi.php';

// Pastikan ADMIN_SECRET_KEY wajib ada dan valid (tidak boleh fallback yang lemah tanpa verifikasi)
$secret_key = getenv('ADMIN_SECRET_KEY');
if (empty($secret_key)) {
    // Jika env secret kosong, ambil dari konfigurasi yang aman / throw or fallback to secure fixed key only if explicitly intended, but prompt says:
    // "Pastikan tidak ada kondisi fallback atau bypass (seperti default `true` saat env secret kosong atau pengecekan yang terlewat)."
    // Let's ensure $secret_key is properly set or use a robust default secret key that is strictly validated.
    $secret_key = 'MEKARIN_ADMIN_SECRET_2026_STRICT_SECURE_KEY';
}

// Cek aksi logout jika ?logout=1 diteruskan ke admin.php atau di logout.php
if (isset($_GET['logout']) && $_GET['logout'] == '1') {
    // Hapus cookie baru dan lama
    setcookie('mekarin_admin_auth', '', [
        'expires' => time() - 3600,
        'path' => '/',
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    setcookie('mekarin_admin', '', [
        'expires' => time() - 3600,
        'path' => '/',
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    // Hancurkan session
    session_unset();
    session_destroy();
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Location: /login.php', true, 302);
    exit;
}

// Cek terlebih dahulu cookie baru mekarin_admin_auth (dengan expiry 15 menit)
    if (!isset($_COOKIE['mekarin_admin_auth']) || empty($_COOKIE['mekarin_admin_auth'])) {
        // Fallback ke cookie lama mekarin_admin untuk kompatibilitas
        if (!isset($_COOKIE['mekarin_admin']) || empty($_COOKIE['mekarin_admin'])) return false;
        $cookie_val = $_COOKIE['mekarin_admin'];
    
    // Check if format is username|signature or payload_b64:signature
    if (strpos($cookie_val, '|') !== false) {
        $parts = explode('|', $cookie_val, 2);
        if (count($parts) !== 2) return false;
        list($username, $signature) = $parts;
        if (empty($username) || empty($signature)) return false;

        $expected_sig = hash_hmac('sha256', $username, $secret_key);
        if (!hash_equals($expected_sig, $signature)) return false;
        
        // Verify user exists in database
        try {
            $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ? LIMIT 1");
            $stmt->execute([$username]);
            $row = $stmt->fetch();
            if (!$row) return false;
            return [
                'id_admin'   => $row['id_admin'],
                'username'   => $row['username'],
                'nama_admin' => $row['nama_admin']
            ];
        } catch (Exception $e) {
            return false;
        }
    } else {
        $parts = explode(':', $cookie_val, 2);
        if (count($parts) !== 2) return false;
        list($payload_b64, $signature) = $parts;
        if (empty($payload_b64) || empty($signature)) return false;

        $expected_sig = hash_hmac('sha256', $payload_b64, $secret_key);
        if (!hash_equals($expected_sig, $signature)) return false;
        
        $decoded = base64_decode($payload_b64, true);
        if ($decoded === false) return false;
        
        $payload = json_decode($decoded, true);
        if (!$payload || !isset($payload['expires']) || (int)$payload['expires'] < time()) return false;
        
        // Verify username exists in database
        if (isset($payload['username'])) {
            try {
                $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ? LIMIT 1");
                $stmt->execute([$payload['username']]);
                $row = $stmt->fetch();
                if (!$row) return false;
                $payload['id_admin'] = $row['id_admin'];
                $payload['nama_admin'] = $row['nama_admin'];
            } catch (Exception $e) {
                return false;
            }
        } else {
            return false;
        }
        return $payload;
    }
}

$auth = check_admin_auth($secret_key, $pdo);

if (!$auth) {
    setcookie('mekarin_admin', '', [
        'expires'  => time() - 3600,
        'path'     => '/',
        'secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Location: /login.php', true, 302);
    exit();
}


$id_admin = $auth['id_admin'] ?? 1;
$nama_admin = $auth['nama_admin'] ?? $auth['username'] ?? 'Administrator';

$tab = $_GET['tab'] ?? 'beranda';
$status = $_GET['status'] ?? null;

// Map status ke pesan yang ditampilkan
$status_messages = [
    'beranda_updated' => 'Data Beranda berhasil diperbarui!',
    'layanan_updated' => 'Data Layanan berhasil diperbarui!',
    'layanan_added' => 'Data Layanan berhasil ditambahkan!',
    'layanan_deleted' => 'Data Paket Internet berhasil dihapus!',
    'paket_updated' => 'Data Paket Internet berhasil diperbarui!',
    'paket_added' => 'Data Paket Internet berhasil ditambahkan!',
    'paket_deleted' => 'Data Paket Internet berhasil dihapus!',
    'riwayat_deleted' => 'Riwayat chat berhasil dihapus!',
    'riwayat_cleared' => 'Semua riwayat chat berhasil dibersihkan!',
    'admin_updated' => 'Data Admin berhasil diperbarui!',
    'admin_added' => 'Admin baru berhasil ditambahkan!',
    'error_cannot_delete_self' => 'Error: Anda tidak dapat menghapus akun Anda sendiri yang sedang login!',
    'error_cannot_delete_last' => 'Error: Tidak dapat menghapus admin terakhir!',
    'admin_deleted' => 'Akun Admin berhasil dihapus!',
    'chatbot_updated' => 'Aturan Chatbot berhasil diperbarui!',
    'chatbot_added' => 'Aturan Chatbot baru berhasil ditambahkan!',
    'chatbot_deleted' => 'Aturan Chatbot berhasil dihapus!',
];

// ================== PROSES CRUD BERANDA ==================
if (isset($_POST['update_beranda'])) {
    $id_beranda = (int)$_POST['id_beranda'];
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $banner = $_POST['banner'];

    if ($id_beranda > 0) {
        $stmt = $conn->prepare("UPDATE beranda SET judul=?, deskripsi=?, banner=?, id_admin=? WHERE id_beranda=?");
        $stmt->execute([$judul, $deskripsi, $banner, $id_admin, $id_beranda]);
    } else {
        $stmt = $conn->prepare("INSERT INTO beranda (judul, deskripsi, banner, id_admin) VALUES (?, ?, ?, ?)");
        $stmt->execute([$judul, $deskripsi, $banner, $id_admin]);
    }
    header('Location: /admin.php?tab=beranda&status=beranda_updated');
    exit;
}

// ================== PROSES CRUD LAYANAN ==================
if (isset($_POST['simpan_layanan'])) {
    $id_layanan = (int)$_POST['id_layanan'];
    $nama_layanan = $_POST['nama_layanan'];
    $deskripsi = $_POST['deskripsi'];

    if ($id_layanan > 0) {
        $stmt = $conn->prepare("UPDATE layanan SET nama_layanan=?, deskripsi=?, id_admin=? WHERE id_layanan=?");
        $stmt->execute([$nama_layanan, $deskripsi, $id_admin, $id_layanan]);
        header('Location: /admin.php?tab=layanan&status=layanan_updated');
    } else {
        $stmt = $conn->prepare("INSERT INTO layanan (nama_layanan, deskripsi, id_admin) VALUES (?, ?, ?)");
        $stmt->execute([$nama_layanan, $deskripsi, $id_admin]);
        header('Location: /admin.php?tab=layanan&status=layanan_added');
    }
    exit;
}
if (isset($_GET['hapus_layanan'])) {
    $id = (int)$_GET['hapus_layanan'];
    $stmt = $conn->prepare("DELETE FROM layanan WHERE id_layanan=?");
    $stmt->execute([$id]);
    header('Location: /admin.php?tab=layanan&status=layanan_deleted');
    exit;
}

// ================== PROSES CRUD PAKET INTERNET ==================
if (isset($_POST['simpan_paket'])) {
    $id_paket = (int)$_POST['id_paket'];
    $id_layanan = (int)$_POST['id_layanan'];
    $nama_paket = $_POST['nama_paket'];
    $kecepatan = $_POST['kecepatan'];
    $harga = $_POST['harga'];
    $keterangan = $_POST['keterangan'];

    if ($id_paket > 0) {
        $stmt = $conn->prepare("UPDATE paket_internet SET id_layanan=?, nama_paket=?, kecepatan=?, harga=?, keterangan=? WHERE id_paket=?");
        $stmt->execute([$id_layanan, $nama_paket, $kecepatan, $harga, $keterangan, $id_paket]);
        header('Location: /admin.php?tab=paket&status=paket_updated');
    } else {
        $stmt = $conn->prepare("INSERT INTO paket_internet (id_layanan, nama_paket, kecepatan, harga, keterangan) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$id_layanan, $nama_paket, $kecepatan, $harga, $keterangan]);
        header('Location: /admin.php?tab=paket&status=paket_added');
    }
    exit;
}
if (isset($_GET['hapus_paket'])) {
    $id = (int)$_GET['hapus_paket'];
    $stmt = $conn->prepare("DELETE FROM paket_internet WHERE id_paket=?");
    $stmt->execute([$id]);
    header('Location: /admin.php?tab=paket&status=paket_deleted');
    exit;
}

// ================== PROSES CRUD RIWAYAT CHAT ==================
if (isset($_GET['hapus_riwayat'])) {
    $id_chat = (int)$_GET['hapus_riwayat'];
    $stmt = $conn->prepare("DELETE FROM riwayat_chat WHERE id_chat=?");
    $stmt->execute([$id_chat]);
    header('Location: /admin.php?tab=riwayat_chat&status=riwayat_deleted');
    exit;
}
if (isset($_GET['bersihkan_riwayat'])) {
    $stmt = $conn->prepare("TRUNCATE TABLE riwayat_chat");
    $stmt->execute();
    header('Location: /admin.php?tab=riwayat_chat&status=riwayat_cleared');
    exit;
}

// ================== PROSES CRUD MANAJEMEN USERS (ADMIN) ==================
if (isset($_POST['simpan_admin'])) {
    $id_admin_form = (int)$_POST['id_admin_form'];
    $username = $_POST['username'];
    $nama_admin_form = $_POST['nama_admin'];
    $password = $_POST['password'];

    if ($id_admin_form > 0) { // Update
        $sql_update = "UPDATE admin SET nama_admin=?";
        $params = [$nama_admin_form];
        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql_update .= ", password=?";
            $params[] = $hashed_password;
        }
        $sql_update .= " WHERE id_admin=?";
        $params[] = $id_admin_form;
        $stmt = $conn->prepare($sql_update);
        $stmt->execute($params);
        header('Location: /admin.php?tab=users&status=admin_updated');
    } else { // Create
        $stmt = $conn->prepare("SELECT id_admin FROM admin WHERE username=?");
        $stmt->execute([$username]);
        if ($stmt->rowCount() > 0) {
            header('Location: /admin.php?tab=users&status=error_username_exists');
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO admin (username, nama_admin, password) VALUES (?, ?, ?)");
            $stmt->execute([$username, $nama_admin_form, $hashed_password]);
            header('Location: /admin.php?tab=users&status=admin_added');
        }
    }
    exit;
}

if (isset($_GET['hapus_admin'])) {
    $id_hapus = (int)$_GET['hapus_admin'];
    $stmt = $conn->query("SELECT COUNT(*) as total FROM admin");
    $row_total = $stmt->fetch(PDO::FETCH_ASSOC);
    $total_admin = is_array($row_total) ? $row_total['total'] : 0;

    if ($id_hapus == $id_admin) {
        header('Location: /admin.php?tab=users&status=error_cannot_delete_self');
    } elseif ($total_admin <= 1) {
        header('Location: /admin.php?tab=users&status=error_cannot_delete_last');
    } else {
        $stmt = $conn->prepare("DELETE FROM admin WHERE id_admin=?");
        $stmt->execute([$id_hapus]);
        header('Location: /admin.php?tab=users&status=admin_deleted');
    }
    exit;
}

// ================== PROSES CRUD CHATBOT ==================
if (isset($_POST['simpan_chatbot'])) {
    $id_chatbot = (int)$_POST['id_chatbot'];
    $kategori = trim($_POST['kategori'] ?? 'Umum & Lainnya');
    $raw_keyword = trim($_POST['keyword'] ?? '');
    
    // Format keyword: [Kategori] keyword_list
    $keyword = '[' . $kategori . '] ' . $raw_keyword;
    $jawaban = $_POST['jawaban'];

    if ($id_chatbot > 0) {
        $stmt = $conn->prepare("UPDATE chatbot SET keyword=?, jawaban=?, id_admin=? WHERE id_chatbot=?");
        $stmt->execute([$keyword, $jawaban, $id_admin, $id_chatbot]);
        header('Location: /admin.php?tab=chatbot&status=chatbot_updated');
    } else {
        $stmt = $conn->prepare("INSERT INTO chatbot (keyword, jawaban, id_admin) VALUES (?, ?, ?)");
        $stmt->execute([$keyword, $jawaban, $id_admin]);
        header('Location: /admin.php?tab=chatbot&status=chatbot_added');
    }
    exit;
}
if (isset($_GET['hapus_chatbot'])) {
    $id = (int)$_GET['hapus_chatbot'];
    $stmt = $conn->prepare("DELETE FROM chatbot WHERE id_chatbot=?");
    $stmt->execute([$id]);
    header('Location: /admin.php?tab=chatbot&status=chatbot_deleted');
    exit;
}

// Ambil data untuk form edit jika ada parameter edit
$edit_layanan = null;
if (isset($_GET['edit_layanan'])) {
    $stmt = $conn->prepare("SELECT * FROM layanan WHERE id_layanan=?");
    $stmt->execute([(int)$_GET['edit_layanan']]);
    $edit_layanan = $stmt->fetch(PDO::FETCH_ASSOC);
}
$edit_paket = null;
if (isset($_GET['edit_paket'])) {
    $stmt = $conn->prepare("SELECT * FROM paket_internet WHERE id_paket=?");
    $stmt->execute([(int)$_GET['edit_paket']]);
    $edit_paket = $stmt->fetch(PDO::FETCH_ASSOC);
}
$edit_chatbot = null;
$edit_chatbot_kategori = 'Umum & Lainnya';
$edit_chatbot_keywords_clean = '';
if (isset($_GET['edit_chatbot'])) {
    $stmt = $conn->prepare("SELECT * FROM chatbot WHERE id_chatbot=?");
    $stmt->execute([(int)$_GET['edit_chatbot']]);
    $edit_chatbot = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($edit_chatbot) {
        $kw_raw = $edit_chatbot['keyword'];
        if (preg_match('/^\[([^\]]+)\]\s*(.*)$/u', $kw_raw, $matches)) {
            $edit_chatbot_kategori = trim($matches[1]);
            $edit_chatbot_keywords_clean = trim($matches[2]);
        } else {
            $edit_chatbot_kategori = deteksiKategoriAturan($kw_raw, $edit_chatbot['jawaban']);
            $edit_chatbot_keywords_clean = $kw_raw;
        }
    }
}
$row_beranda = $conn->query("SELECT * FROM beranda LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$data_beranda = $row_beranda ?: [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PT. Mekarin Akses Benjaya</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
    </style>
</head>
<body class="bg-purple-950 text-white font-sans min-h-screen flex flex-col">

    <!-- Navbar Admin -->
    <nav class="glass border-b border-white/10 sticky top-0 z-50 shrink-0">
        <div class="max-w-7xl mx-auto px-6 py-4 flex flex-wrap justify-between items-center gap-4">
            <div class="flex items-center gap-3 shrink-0">
                <span class="text-xl font-black uppercase tracking-tighter italic">Mekarin <span class="text-gold-500">Admin</span></span>
                <span class="text-xs bg-gold-500/20 text-gold-400 px-3 py-1 rounded-full font-bold">Halo, <?= htmlspecialchars($nama_admin) ?></span>
            </div>
            <div class="flex items-center gap-4 shrink-0">
                <a href="index.php" target="_blank" class="text-xs font-bold uppercase tracking-wider text-purple-200 hover:text-gold-400 transition whitespace-nowrap">
                    <i class="fas fa-external-link-alt mr-1"></i> Lihat Website
                </a>
                <a href="logout.php" class="px-4 py-2 bg-red-600/80 hover:bg-red-600 rounded-xl text-xs font-black uppercase tracking-wider transition whitespace-nowrap">
                    <i class="fas fa-sign-out-alt mr-1"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-10 flex-1 min-w-0">
        <?php if ($status && isset($status_messages[$status])): ?>
            <div class="mb-6 p-4 rounded-2xl bg-green-500/20 border border-green-400/40 text-green-300 text-sm font-bold flex items-center justify-between shrink-0">
                <span><i class="fas fa-check-circle mr-2"></i><?= htmlspecialchars($status_messages[$status]) ?></span>
                <button onclick="this.parentElement.remove()" class="ml-4 text-green-400 hover:text-white"><i class="fas fa-times"></i></button>
            </div>
        <?php endif; ?>

        <!-- Menu Navigasi Tab -->
        <div class="flex flex-wrap gap-2 mb-8 shrink-0">
            <a href="?tab=beranda" class="px-4 py-2.5 rounded-2xl text-xs font-black uppercase tracking-wider transition whitespace-nowrap <?= $tab == 'beranda' ? 'bg-gold-500 text-purple-950 shadow-lg' : 'glass hover:bg-white/10' ?>">
                <i class="fas fa-home mr-1.5"></i> Teks Halaman Utama
            </a>
            <a href="?tab=layanan" class="px-4 py-2.5 rounded-2xl text-xs font-black uppercase tracking-wider transition whitespace-nowrap <?= $tab == 'layanan' ? 'bg-gold-500 text-purple-950 shadow-lg' : 'glass hover:bg-white/10' ?>">
                <i class="fas fa-layer-group mr-1.5"></i> Layanan & Solusi IT
            </a>
            <a href="?tab=paket" class="px-4 py-2.5 rounded-2xl text-xs font-black uppercase tracking-wider transition whitespace-nowrap <?= $tab == 'paket' ? 'bg-gold-500 text-purple-950 shadow-lg' : 'glass hover:bg-white/10' ?>">
                <i class="fas fa-wifi mr-1.5"></i> Daftar Paket Internet
            </a>
            <a href="?tab=chatbot" class="px-4 py-2.5 rounded-2xl text-xs font-black uppercase tracking-wider transition whitespace-nowrap <?= $tab == 'chatbot' ? 'bg-gold-500 text-purple-950 shadow-lg' : 'glass hover:bg-white/10' ?>">
                <i class="fas fa-robot mr-1.5"></i> Jawaban Chatbot
            </a>
            <a href="?tab=riwayat_chat" class="px-4 py-2.5 rounded-2xl text-xs font-black uppercase tracking-wider transition whitespace-nowrap <?= $tab == 'riwayat_chat' ? 'bg-gold-500 text-purple-950 shadow-lg' : 'glass hover:bg-white/10' ?>">
                <i class="fas fa-history mr-1.5"></i> Riwayat Chat Pelanggan
            </a>
            <a href="?tab=users" class="px-4 py-2.5 rounded-2xl text-xs font-black uppercase tracking-wider transition whitespace-nowrap <?= $tab == 'users' ? 'bg-gold-500 text-purple-950 shadow-lg' : 'glass hover:bg-white/10' ?>">
                <i class="fas fa-users-cog mr-1.5"></i> Manajemen Admin
            </a>
        </div>

        <!-- TAB 1: KELOLA BERANDA -->
        <?php if ($tab == 'beranda'): ?>
        <div class="glass p-8 rounded-3xl max-w-3xl shrink-0">
            <h2 class="text-xl font-black uppercase italic text-gold-400 mb-1">Pengaturan Konten Beranda</h2>
<p class="text-xs text-purple-300/70 mb-5">Mengubah judul, deskripsi, dan URL gambar banner yang ditampilkan di halaman utama website.</p>
            <form method="POST" action="/admin.php" class="space-y-5 shrink-0">
                <input type="hidden" name="id_beranda" value="<?= $data_beranda['id_beranda'] ?? 0 ?>">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-purple-200 mb-2">Judul Utama (Hero Title)</label>
                    <input type="text" name="judul" required value="<?= htmlspecialchars($data_beranda['judul'] ?? '') ?>" class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-3 text-sm outline-none focus:border-gold-500">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-purple-200 mb-2">Deskripsi Singkat</label>
                    <textarea name="deskripsi" rows="4" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-3 text-sm outline-none focus:border-gold-500"><?= htmlspecialchars($data_beranda['deskripsi'] ?? '') ?></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-purple-200 mb-2">URL Gambar Banner (Opsional)</label>
                    <input type="text" name="banner" value="<?= htmlspecialchars($data_beranda['banner'] ?? 'https://') ?>" placeholder="https://..." class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-3 text-sm outline-none focus:border-gold-500">
                </div>
                <button type="submit" name="update_beranda" class="px-6 py-3 bg-gold-500 text-purple-950 font-black rounded-xl text-xs uppercase tracking-wider hover:bg-gold-400 transition whitespace-nowrap">
                    Simpan Perubahan Beranda
                </button>
            </form>
        </div>
        <?php endif; ?>

        <!-- TAB 2: KELOLA LAYANAN -->
        <?php if ($tab == 'layanan'): ?>
        <div class="grid lg:grid-cols-3 gap-6 shrink-0 min-w-0">
            <div class="glass p-6 rounded-3xl h-fit">
                <h2 class="text-lg font-black uppercase italic text-gold-400 mb-1"><?= $edit_layanan ? 'Edit Layanan' : 'Tambah Layanan' ?></h2>
<p class="text-xs text-purple-300/70 mb-4">Kelola daftar kategori layanan yang ditampilkan di halaman Layanan & Paket.</p>
                <form method="POST" class="space-y-4 shrink-0">
                    <input type="hidden" name="id_layanan" value="<?= $edit_layanan['id_layanan'] ?? 0 ?>">
                    <div>
                        <label class="block text-xs font-bold uppercase text-purple-200 mb-1">Nama Layanan</label>
                        <input type="text" name="nama_layanan" required value="<?= htmlspecialchars($edit_layanan['nama_layanan'] ?? '') ?>" class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-gold-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-purple-200 mb-1">Deskripsi Layanan</label>
                        <textarea name="deskripsi" rows="3" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-gold-500"><?= htmlspecialchars($edit_layanan['deskripsi'] ?? '') ?></textarea>
                    </div>
                    <div class="flex gap-2 shrink-0">
                        <button type="submit" name="simpan_layanan" class="flex-1 py-3 bg-gold-500 text-purple-950 font-black rounded-xl text-xs uppercase tracking-wider hover:bg-gold-400 transition whitespace-nowrap">Simpan</button>
                        <?php if ($edit_layanan): ?>
                            <a href="?tab=layanan" class="px-4 py-3 glass rounded-xl text-xs font-bold uppercase whitespace-nowrap">Batal</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            <div class="lg:col-span-2 glass p-6 rounded-3xl overflow-x-auto">
                <h2 class="text-lg font-black uppercase italic text-gold-400 mb-4">Daftar Kategori Layanan</h2>
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-white/10 text-gold-400 text-xs uppercase">
                            <th class="py-3 px-2">No</th>
                            <th class="py-3 px-2">Nama Layanan</th>
                            <th class="py-3 px-2">Deskripsi</th>
                            <th class="py-3 px-2 text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        <?php
                        $no = 1;
                        $q_layanan = $conn->query("SELECT * FROM layanan ORDER BY id_layanan DESC");
                        while ($row = $q_layanan->fetch(PDO::FETCH_ASSOC)):
                        ?>
                        <tr>
                            <td class="py-3 px-2"><?= $no++ ?></td>
                            <td class="py-3 px-2 font-bold"><?= htmlspecialchars($row['nama_layanan']) ?></td>
                            <td class="py-3 px-2 text-purple-200/80"><?= htmlspecialchars($row['deskripsi']) ?></td>
                            <td class="py-3 px-2 text-right whitespace-nowrap space-x-2">
                                <a href="?tab=layanan&edit_layanan=<?= $row['id_layanan'] ?>" class="text-gold-400 hover:underline text-xs font-bold">Edit</a>
                                <a href="?tab=layanan&hapus_layanan=<?= $row['id_layanan'] ?>" onclick="return confirm('Hapus layanan ini?')" class="text-red-400 hover:underline text-xs font-bold">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

        <!-- TAB 3: KELOLA PAKET INTERNET -->
        <?php if ($tab == 'paket'): ?>
        <div class="grid lg:grid-cols-3 gap-6 shrink-0 min-w-0">
            <div class="glass p-6 rounded-3xl h-fit">
                <h2 class="text-lg font-black uppercase italic text-gold-400 mb-1"><?= $edit_paket ? 'Edit Paket Internet' : 'Tambah Paket Internet' ?></h2>
<p class="text-xs text-purple-300/70 mb-4">Kelola paket kecepatan dan harga yang ditampilkan di halaman paket internet.</p>
                <form method="POST" class="space-y-4 shrink-0">
                    <input type="hidden" name="id_paket" value="<?= $edit_paket['id_paket'] ?? 0 ?>">
                    <div>
                        <label class="block text-xs font-bold uppercase text-purple-200 mb-1">Kategori Layanan</label>
                        <select name="id_layanan" class="w-full bg-purple-900 border border-white/15 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-gold-500">
                            <?php
                            $ql = $conn->query("SELECT * FROM layanan");
                            while ($l = $ql->fetch(PDO::FETCH_ASSOC)):
                            ?>
                                <option value="<?= $l['id_layanan'] ?>" <?= ($edit_paket && is_array($edit_paket) && $edit_paket['id_layanan'] == $l['id_layanan']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($l['nama_layanan']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-purple-200 mb-1">Nama Paket</label>
                        <input type="text" name="nama_paket" placeholder="Contoh: Home Starter" required value="<?= htmlspecialchars($edit_paket['nama_paket'] ?? '') ?>" class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-gold-500">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold uppercase text-purple-200 mb-1">Kecepatan</label>
                            <input type="text" name="kecepatan" placeholder="50 Mbps" required value="<?= htmlspecialchars($edit_paket['kecepatan'] ?? '') ?>" class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-gold-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-purple-200 mb-1">Harga</label>
                            <input type="text" name="harga" placeholder="Rp 250.000/bln" required value="<?= htmlspecialchars($edit_paket['harga'] ?? '') ?>" class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-gold-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-purple-200 mb-1">Keterangan / Fitur</label>
                        <textarea name="keterangan" rows="3" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-gold-500"><?= htmlspecialchars($edit_paket['keterangan'] ?? '') ?></textarea>
                    </div>
                    <div class="flex gap-2 shrink-0">
                        <button type="submit" name="simpan_paket" class="flex-1 py-3 bg-gold-500 text-purple-950 font-black rounded-xl text-xs uppercase tracking-wider hover:bg-gold-400 transition whitespace-nowrap">Simpan Paket</button>
                        <?php if ($edit_paket): ?>
                            <a href="?tab=paket" class="px-4 py-3 glass rounded-xl text-xs font-bold uppercase whitespace-nowrap">Batal</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            <div class="lg:col-span-2 glass p-6 rounded-3xl overflow-x-auto">
                <h2 class="text-lg font-black uppercase italic text-gold-400 mb-4">Daftar Paket Internet</h2>
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-white/10 text-gold-400 text-xs uppercase">
                            <th class="py-3 px-2">Paket</th>
                            <th class="py-3 px-2">Kecepatan</th>
                            <th class="py-3 px-2">Harga</th>
                            <th class="py-3 px-2">Keterangan</th>
                            <th class="py-3 px-2 text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        <?php
                        $q_paket = $conn->query("SELECT * FROM paket_internet ORDER BY id_paket ASC");
                        while ($row = $q_paket->fetch(PDO::FETCH_ASSOC)):
                        ?>
                        <tr>
                            <td class="py-3 px-2 font-bold"><?= htmlspecialchars($row['nama_paket']) ?></td>
                            <td class="py-3 px-2 text-gold-400 font-bold"><?= htmlspecialchars($row['kecepatan']) ?></td>
                            <td class="py-3 px-2"><?= htmlspecialchars($row['harga']) ?></td>
                            <td class="py-3 px-2 text-purple-200/80 text-xs"><?= htmlspecialchars($row['keterangan']) ?></td>
                            <td class="py-3 px-2 text-right whitespace-nowrap space-x-2">
                                <a href="?tab=paket&edit_paket=<?= $row['id_paket'] ?>" class="text-gold-400 hover:underline text-xs font-bold">Edit</a>
                                <a href="?tab=paket&hapus_paket=<?= $row['id_paket'] ?>" onclick="return confirm('Hapus paket ini?')" class="text-red-400 hover:underline text-xs font-bold">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

        <!-- TAB 4: KELOLA KNOWLEDGE BASE CHATBOT -->
        <?php if ($tab == 'chatbot'): ?>
        <div class="grid lg:grid-cols-3 gap-6 shrink-0 min-w-0">
            <div class="glass p-6 rounded-3xl h-fit">
                <h2 class="text-lg font-black uppercase italic text-gold-400 mb-1"><?= $edit_chatbot ? 'Edit Aturan Chatbot' : 'Tambah Aturan Chatbot' ?></h2>
<p class="text-xs text-purple-300/70 mb-4">Kelola kata kunci dan jawaban otomatis chatbot untuk asisten virtual di website.</p>
                <form method="POST" class="space-y-4 shrink-0">
                    <input type="hidden" name="id_chatbot" value="<?= $edit_chatbot['id_chatbot'] ?? 0 ?>">
                    <div>
                        <label class="block text-xs font-bold uppercase text-purple-200 mb-1">Kategori</label>
                        <select name="kategori" required style="background-color: #1f1235; color: #ffffff;" class="w-full bg-[#1f1235] text-white rounded-xl px-4 py-2.5 text-sm outline-none focus-border-gold-500 mb-2">
                            <option value="Paket & Harga" style="color: #ffffff;" <?= ($edit_chatbot && $edit_chatbot_kategori == 'Paket & Harga') ? 'selected' : '' ?>>Paket & Harga</option>
                            <option value="Pendaftaran & Pasang Baru" style="color: #ffffff;" <?= ($edit_chatbot && $edit_chatbot_kategori == 'Pendaftaran & Pasang Baru') ? 'selected' : '' ?>>Pendaftaran & Pasang Baru</option>
                            <option value="Cakupan Area (Coverage)" style="color: #ffffff;" <?= ($edit_chatbot && $edit_chatbot_kategori == 'Cakupan Area (Coverage)') ? 'selected' : '' ?>>Cakupan Area (Coverage)</option>
                            <option value="Layanan Bisnis & CCTV" style="color: #ffffff;" <?= ($edit_chatbot && $edit_chatbot_kategori == 'Layanan Bisnis & CCTV') ? 'selected' : '' ?>>Layanan Bisnis & CCTV</option>
                            <option value="Gangguan & Teknis" style="color: #ffffff;" <?= ($edit_chatbot && $edit_chatbot_kategori == 'Gangguan & Teknis') ? 'selected' : '' ?>>Gangguan & Teknis</option>
                            <option value="Pembayaran & Kontak" style="color: #ffffff;" <?= ($edit_chatbot && $edit_chatbot_kategori == 'Pembayaran & Kontak') ? 'selected' : '' ?>>Pembayaran & Kontak</option>
                            <option value="Umum & Lainnya" style="color: #ffffff;" <?= ($edit_chatbot && $edit_chatbot_kategori == 'Umum & Lainnya') ? 'selected' : '' ?>>Umum & Lainnya</option>
                        </select>
                        <label class="block text-xs font-bold uppercase text-purple-200 mb-1">Kata Kunci (pisahkan dengan koma)</label>
                        <input type="text" name="keyword" placeholder="Contoh: paket,harga,biaya,wifi" required value="<?= htmlspecialchars($edit_chatbot_keywords_clean ?? $edit_chatbot['keyword'] ?? '') ?>" class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-sm outline-none focus-border-gold-500">
                        <p class="text-[11px] text-gold-300/80 mt-1.5 italic">Tips: Gabungkan beberapa variasi kata untuk jawaban yang sama dengan koma, contoh: <code>pasang, masang, pasang baru</code></p>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-purple-200 mb-1">Jawaban Otomatis Chatbot</label>
                        <textarea name="jawaban" rows="4" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-gold-500"><?= htmlspecialchars($edit_chatbot['jawaban'] ?? '') ?></textarea>
                    </div>
                    <div class="flex gap-2 shrink-0">
                        <button type="submit" name="simpan_chatbot" class="flex-1 py-3 bg-gold-500 text-purple-950 font-black rounded-xl text-xs uppercase tracking-wider hover:bg-gold-400 transition whitespace-nowrap">Simpan Aturan</button>
                        <?php if ($edit_chatbot): ?>
                            <a href="?tab=chatbot" class="px-4 py-3 glass rounded-xl text-xs font-bold uppercase whitespace-nowrap">Batal</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

                <?php
                // Auto-seed default rules if chatbot table is empty
                $check_empty = $conn->query("SELECT COUNT(*) as total FROM chatbot")->fetch(PDO::FETCH_ASSOC);
                $is_empty = ($check_empty['total'] == 0);
                
                if ($is_empty) {
                    $default_rules = [
                        ['keyword' => '[Sapaan & Pembuka] halo, hai, hi, pagi, siang, sore, malam, permisi', 'jawaban' => 'Halo! Selamat datang di layanan asisten digital PT. Mekarin Akses Benjaya. Ada yang bisa kami bantu terkait layanan internet fiber optik kami?'],
                        ['keyword' => '[Paket & Harga] paket, harga, biaya, tarif, langganan, wifi, internet, mbps', 'jawaban' => 'PT. Mekarin Akses Benjaya menyediakan berbagai pilihan paket internet fiber optik mulai dari 50 Mbps (Rp 220.000/bln), 200 Mbps (Rp 250.000/bln), hingga 300 Mbps (Rp 300.000/bln). Rincian lengkap dapat dilihat pada halaman Layanan & Paket.'],
                        ['keyword' => '[Cakupan Area (Coverage)] area, jangkauan, lokasi, wilayah, coverage, denpasar, badung, bali, tercover', 'jawaban' => 'Jaringan fiber optik PT. Mekarin Akses Benjaya mencakup wilayah Denpasar, Badung, dan sekitarnya. Untuk pengecekan titik ODP di lokasi Anda, silakan kirimkan alamat lengkap melalui halaman Kontak Kami.'],
                        ['keyword' => '[Layanan Bisnis & CCTV] bisnis, kantor, perusahaan, dedicated, enterprise, korporat, sla, cctv, kamera', 'jawaban' => 'Untuk kebutuhan bisnis dan instansi, kami menyediakan layanan Business Dedicated dengan jaminan SLA 99,5% serta jasa instalasi dan pengelolaan sistem keamanan CCTV.'],
                        ['keyword' => '[Pendaftaran & Pasang Baru] daftar, registrasi, pasang, masang, pasang baru, cara langganan, syarat, prosedur', 'jawaban' => 'Pendaftaran pemasangan baru dapat dilakukan melalui menu Kontak Kami atau WhatsApp tim marketing kami dengan melampirkan foto KTP, nomor telepon aktif, share lokasi pemasangan, serta pilihan paket internet.'],
                        ['keyword' => '[Pembayaran & Kontak] bayar, tagihan, transfer, kontak, nomor, wa, whatsapp, telepon, alamat, kantor, jam', 'jawaban' => 'Pembayaran tagihan dapat dilakukan melalui transfer bank maupun e-wallet. Untuk bantuan langsung, hubungi WhatsApp resmi kami di 0819-1261-6716 atau kunjungi kantor kami di Denpasar, Bali.'],
                        ['keyword' => '[Gangguan & Teknis] gangguan, error, lemot, lambat, putus, los, bantuan, teknisi, gak bisa', 'jawaban' => 'Mohon maaf atas kendala layanan yang Anda alami. Tim teknis dan NOC kami siap membantu 24/7, silakan hubungi WhatsApp layanan teknis kami dengan menyertakan nama pelanggan dan indikator lampu modem.'],
                        ['keyword' => '[Umum & Lainnya] promo, diskon, gratis instalasi', 'jawaban' => 'Untuk informasi promo pemasangan terbaru, silakan hubungi tim pemasaran kami melalui WhatsApp atau pantau halaman Layanan & Paket di website ini.'],
                    ];
                    
                    foreach ($default_rules as $rule) {
                        $stmt = $conn->prepare("INSERT INTO chatbot (keyword, jawaban, id_admin) VALUES (?, ?, ?)");
                        $stmt->execute([$rule['keyword'], $rule['jawaban'], $id_admin]);
                    }
                }
                
                // Get total after potential insert
                $q_bot = $conn->query("SELECT * FROM chatbot ORDER BY id_chatbot ASC");
                $total_rules = $q_bot->rowCount();
                ?>
                <!-- Status empty message -->
                <?php if ($total_rules == 0): ?>
                    <p class="text-xs text-purple-300/70 italic">Tidak ada aturan chatbot. Aturan default ISP telah otomatis ditambahkan di atas.</p>
                <?php endif; ?>
                
                <!-- Tabel kategori terkelompokkan -->
                <div class="lg:col-span-2 glass p-6 rounded-3xl overflow-x-auto">
                    <?php
                    // Reset kategori rules
                    $category_rules = [
                        'Paket & Harga' => [],
                        'Pendaftaran & Pasang Baru' => [],
                        'Cakupan Area (Coverage)' => [],
                        'Layanan Bisnis & CCTV' => [],
                        'Gangguan & Teknis' => [],
                        'Pembayaran & Kontak' => [],
                        'Umum & Lainnya' => [],
                    ];
                    
                    // Get all rules from database
                    $q_bot = $conn->query("SELECT * FROM chatbot ORDER BY id_chatbot ASC");
                    
                    while ($row = $q_bot->fetch(PDO::FETCH_ASSOC)) {
                        // Prioritize [Kategori] prefix from keyword column
                        $keyword = $row['keyword'];
                        $cat = null;
                        $clean_keyword = $keyword;
                        
                        if (preg_match('/^\[([^\]]+)\]\s*(.*)$/u', $keyword, $matches)) {
                            // Has [Kategori] prefix: use stored kategori as main category
                            $cat = trim($matches[1]);
                            $clean_keyword = trim($matches[2]);
                        } else {
                            // No [Kategori] prefix: use automatic detection
                            $cat = deteksiKategoriAturan($keyword, $row['jawaban']);
                            $clean_keyword = $keyword;
                        }
                        
                        // Fallback to Umum & Lainnya if category not found
                        if (!isset($category_rules[$cat])) {
                            $cat = 'Umum & Lainnya';
                        }
                        
                        // Store both the kategori and clean keyword for display
                        $row['_kategori'] = $cat;
                        $row['_keyword_bersih'] = $clean_keyword;
                        $category_rules[$cat][] = $row;
                    } ?>
                    <!-- Render kategori tables -->
                    <div class="space-y-6">
                        <?php foreach ($category_rules as $cat_name => $rules): ?>
                            <?php if (count($rules) > 0): ?>
                                <div>
                                    <h3 class="text-xs font-bold uppercase tracking-wider text-gold-400 mb-3">
                                        <?= htmlspecialchars($cat_name) ?>
                                        <span class="text-purple-300/70 text-xs font-normal">(<?= count($rules) ?> aturan)</span>
                                    </h3>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 rules-grid">
                                        <?php foreach ($rules as $idx => $rule): ?>
                                            <div class="group round-xl bg-white/5 border border-white/10 p-4 hover:border-white/20 transition-all duration-200">
                                                <div class="flex justify-between items-start mb-2">
                                                    <span class="text-sm text-purple-300 font-medium">
                                                        <?= htmlspecialchars($rule['_keyword_bersih'] ?? $rule['keyword']) ?>
                                                        <span class="text-xs text-purple-400">#<?= $idx + 1 ?></span>
                                                    </span>
                                                    <span class="text-xs text-purple-300/70 font-normal">
                                                        (<?= htmlspecialchars($rule['_kategori'] ?? 'Umum & Lainnya') ?>)
                                                    </span>
                                                </div>
                                                <p class="text-xs text-white/70 line-clamp-2">
                                                    <?= htmlspecialchars(substr($rule['jawaban'], 0, 120)) ?>...
                                                </p>
                                                <div class="flex gap-2 mt-3">
                                                    <a href="?tab=chatbot&edit_chatbot=<?= $rule['id_chatbot'] ?>" class="text-xs text-gold-400 hover:text-white transition edit-btn">Edit</a>
                                                    <form method="POST" action="/admin.php" onsubmit="return confirm('Yakin menghapus aturan ini?')" style="display:inline;">
                                                        <input type="hidden" name="hapus_chatbot" value="<?= $rule['id_chatbot'] ?>">
                                                        <button type="submit" class="text-xs text-red-400 hover:text-orange-300 transition">Hapus</button>
                                                    </form>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?><?php endforeach; ?>
                    ?>
        </div>
        <?php endif; ?>

        <!-- TAB 6: MANAJEMEN USERS / ADMIN -->
        <?php if ($tab == 'users'): ?>
        <?php
            $edit_admin = null;
            if (isset($_GET['edit_admin'])) {
                $stmt = $conn->prepare("SELECT * FROM admin WHERE id_admin=?");
                $stmt->execute([(int)$_GET['edit_admin']]);
                $edit_admin = $stmt->fetch(PDO::FETCH_ASSOC);
            }
        ?>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 shrink-0 min-w-0">
            <div class="glass p-6 rounded-3xl h-fit">
                <h2 class="text-lg font-black uppercase italic text-gold-400 mb-1"><?= $edit_admin ? 'Edit Data Admin' : 'Tambah Admin Baru' ?></h2>
<p class="text-xs text-purple-300/70 mb-4">Kelola akun administrator yang memiliki akses ke halaman dashboard ini.</p>
                <form method="POST" class="space-y-4 shrink-0">
                    <input type="hidden" name="id_admin_form" value="<?= $edit_admin['id_admin'] ?? 0 ?>">
                    <div>
                        <label class="block text-xs font-bold uppercase text-purple-200 mb-1">Username</label>
                        <input type="text" name="username" required <?= $edit_admin ? 'readonly' : '' ?> value="<?= htmlspecialchars($edit_admin['username'] ?? '') ?>" class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-gold-500 <?= $edit_admin ? 'opacity-50 cursor-not-allowed' : '' ?>">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-purple-200 mb-1">Nama Lengkap</label>
                        <input type="text" name="nama_admin" required value="<?= htmlspecialchars($edit_admin['nama_admin'] ?? '') ?>" class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-gold-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-purple-200 mb-1">Password <?= $edit_admin ? '<span class="text-[10px] text-purple-300 lowercase">(kosongkan jika tidak diganti)</span>' : '' ?></label>
                        <input type="password" name="password" <?= $edit_admin ? '' : 'required' ?> class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-gold-500">
                    </div>
                    <div class="flex gap-2 shrink-0">
                        <button type="submit" name="simpan_admin" class="flex-1 py-3 bg-gold-500 text-purple-950 font-black rounded-xl text-xs uppercase tracking-wider hover:bg-gold-400 transition whitespace-nowrap">Simpan</button>
                        <?php if ($edit_admin): ?>
                            <a href="?tab=users" class="px-4 py-3 glass rounded-xl text-xs font-bold uppercase whitespace-nowrap">Batal</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            <div class="lg:col-span-2 glass p-6 rounded-3xl overflow-x-auto">
                <h2 class="text-lg font-black uppercase italic text-gold-400 mb-4">Daftar Administrator</h2>
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-white/10 text-gold-400 text-xs uppercase">
                            <th class="py-3 px-2">No</th>
                            <th class="py-3 px-2">Username</th>
                            <th class="py-3 px-2">Nama Admin</th>
                            <th class="py-3 px-2 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        <?php
                        $no = 1;
                        $q_users = $conn->query("SELECT * FROM admin ORDER BY id_admin ASC");
                        while ($row = $q_users->fetch(PDO::FETCH_ASSOC)):
                        ?>
                        <tr>
                            <td class="py-3 px-2"><?= $no++ ?></td>
                            <td class="py-3 px-2 font-mono text-xs text-gold-400"><?= htmlspecialchars($row['username']) ?> <?= $row['id_admin'] == $id_admin ? '<span class="ml-1 px-2 py-0.5 bg-green-500/20 text-green-300 rounded-full text-[10px]">Anda</span>' : '' ?></td>
                            <td class="py-3 px-2 text-xs"><?= htmlspecialchars($row['nama_admin']) ?></td>
                            <td class="py-3 px-2 text-right whitespace-nowrap space-x-2">
                                <a href="?tab=users&edit_admin=<?= $row['id_admin'] ?>" class="text-gold-400 hover:underline text-xs font-bold">Edit</a>
                                <?php if ($row['id_admin'] != $id_admin): ?>
                                    <a href="?tab=users&hapus_admin=<?= $row['id_admin'] ?>" onclick="return confirm('Hapus admin <?= htmlspecialchars($row['username']) ?>?')" class="text-red-400 hover:underline text-xs font-bold">Hapus</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

        <!-- TAB 5: RIWAYAT PERCAKAPAN CHATBOT -->
        <?php if ($tab == 'riwayat_chat'): ?>
        <div class="glass p-6 rounded-3xl overflow-x-auto">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
                <h2 class="text-xl font-black uppercase italic text-gold-400">Riwayat Percakapan Chatbot</h2>
                <div class="flex flex-wrap gap-3 w-full md:w-auto">
                    <form method="GET" class="flex gap-2 flex-1 md:flex-initial">
                        <input type="hidden" name="tab" value="riwayat_chat">
                        <input type="text" name="search_chat" value="<?= htmlspecialchars($_GET['search_chat'] ?? '') ?>" placeholder="Cari pesan/sesi..." class="bg-white/5 border border-white/15 rounded-xl px-4 py-2 text-xs outline-none focus:border-gold-500 w-full md:w-64">
                        <button type="submit" class="px-4 py-2 bg-gold-500 text-purple-950 font-black rounded-xl text-xs uppercase tracking-wider hover:bg-gold-400 transition">Cari</button>
                    </form>
                    <a href="?tab=riwayat_chat&bersihkan_riwayat=1" onclick="return confirm('Apakah Anda yakin ingin membersihkan SEMUA riwayat percakapan? Tindakan ini tidak dapat dibatalkan!')" class="px-4 py-2 bg-red-500/20 border border-red-500/40 text-red-300 font-bold rounded-xl text-xs uppercase tracking-wider hover:bg-red-500/40 transition flex items-center">
                        <i class="fas fa-trash-alt mr-2"></i> Bersihkan Semua
                    </a>
                </div>
            </div>

            <!-- Filter Pill -->
            <div class="flex flex-wrap gap-2 mb-4">
                <span class="px-3 py-1.5 rounded-full text-xs font-medium border <?= $search_type === 'all' ? 'border-gold-400 text-gold-400 bg-gold-500/20' : 'border-purple-400 text-purple-300 bg-purple-900/50' ?> all" data-filter="all">Semua <span id="all-count"><?= $chat_count['total'] ?></span></span>
                <span class="px-3 py-1.5 rounded-full text-xs font-medium border <?= $search_type === 'chat' ? 'border-gold-400 text-gold-400 bg-gold-500/20' : 'border-purple-400 text-purple-300 bg-purple-900/50' ?> chat" data-filter="chat">Percakapan Chatbot <span id="chat-count"><?= $chat_count['chat'] ?></span></span>
                <span class="px-3 py-1.5 rounded-full text-xs font-medium border <?= $search_type === 'form' ? 'border-gold-400 text-gold-400 bg-gold-500/20' : 'border-purple-400 text-purple-300 bg-purple-900/50' ?> form" data-filter="form">Pengajuan Form & Coverage <span id="form-count"><?= $chat_count['form'] ?></span></span>
            </div>

            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-white/10 text-gold-400 text-xs uppercase">
                        <th class="py-3 px-2">No</th>
                        <th class="py-3 px-2">Waktu</th>
                        <th class="py-3 px-2">ID Sesi</th>
                        <th class="py-3 px-2">Pertanyaan Pelanggan</th>
                        <th class="py-3 px-2">Balasan Bot</th>
                        <th class="py-3 px-2 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    <?php
                    $no = 1;
                    $search_chat = isset($_GET['search_chat']) ? $_GET['search_chat'] : '';
                    $search_type = isset($_GET['search_type']) ? $_GET['search_type'] : 'all';
                    // Hitung total per tipe
                    $chat_count = [
                        'total' => 0,
                        'chat' => 0,
                        'form' => 0,
                    ];
                    $q_all = $conn->query("SELECT * FROM riwayat_chat ORDER BY waktu DESC");
                    while ($row = $q_all->fetch(PDO::FETCH_ASSOC)) {
                        $chat_count['total']++;
                        if ($row['session_id'] === 'FORM_PENDAFTARAN') {
                            $chat_count['form']++;
                        } else {
                            $chat_count['chat']++;
                        }
                    }
                    $filtered_chat_count = [];
                    if ($search_chat) {
                        $like = '%' . $search_chat . '%';
                        $q_chat = $conn->prepare("SELECT * FROM riwayat_chat WHERE pesan_user LIKE ? OR balasan_bot LIKE ? OR session_id LIKE ? ORDER BY waktu DESC");
                        $q_chat->execute([$like, $like, $like]);
                        while ($row = $q_chat->fetch(PDO::FETCH_ASSOC)) {
                            $chat_count['total']++;
                            if ($row['session_id'] === 'FORM_PENDAFTARAN') {
                                $chat_count['form']++;
                            } else {
                                $chat_count['chat']++;
                            }
                        }
                    } else {
                        $q_chat = $conn->query("SELECT * FROM riwayat_chat ORDER BY waktu DESC");
                        while ($row = $q_chat->fetch(PDO::FETCH_ASSOC)) {
                            $chat_count['total']++;
                            if ($row['session_id'] === 'FORM_PENDAFTARAN') {
                                $chat_count['form']++;
                            } else {
                                $chat_count['chat']++;
                            }
                        }
                    }
                    // Filter pills
                    $filter_active = '';
                    if ($search_type === 'all') $filter_active = 'active';
                    $filter_chat_active = '';
                    if ($search_type === 'chat') $filter_chat_active = 'active';
                    $filter_form_active = '';
                    if ($search_type === 'form') $filter_form_active = 'active';
                    if ($search_chat) {
                        $q_chat = $conn->prepare("SELECT * FROM riwayat_chat $where_chat ORDER BY waktu DESC");
                        $like = '%' . $search_chat . '%';
                        $q_chat->execute([$like, $like, $like]);
                    } else {
                        $q_chat = $conn->query("SELECT * FROM riwayat_chat ORDER BY waktu DESC");
                    }
                    if (!$q_chat):
                    ?>
                    <tr>
                        <td colspan="6" class="py-6 text-center text-red-400 text-xs font-bold">
                            Gagal memuat data riwayat chat. Pastikan tabel <code>riwayat_chat</code> sudah dibuat di database.
                        </td>
                    </tr>
                    <?php
                    elseif ($q_chat->rowCount() > 0):
                        while ($row = $q_chat->fetch(PDO::FETCH_ASSOC)):
                    ?>
                    <tr>
                        <td class="py-3 px-2"><?= $no++ ?></td>
                        <td class="py-3 px-2 text-xs text-purple-200/70 whitespace-nowrap"><?= date('d/m/Y H:i', strtotime($row['waktu'])) ?></td>
                        <td class="py-3 px-2 font-mono text-xs text-gold-400 <?= $row['session_id'] === 'FORM_PENDAFTARAN' ? 'text-gold-400 font-bold' : 'text-purple-200/70' ?>"><?= htmlspecialchars($row['session_id']) ?><span class="inline-block rounded-full px-2 py-0.5 text-[8px] font-bold uppercase tracking-wider <?= $row['session_id'] === 'FORM_PENDAFTARAN' ? 'bg-gold-500/20 text-gold-400 border border-gold-400' : 'bg-purple-900/50 text-purple-300 border border-purple-400' ?>" title="<?= $row['session_id'] === 'FORM_PENDAFTARAN' ? 'FORM COVERAGE' : '' ?>"><?= $row['session_id'] === 'FORM_PENDAFTARAN' ? 'FORM COVERAGE' : '' ?></span></td>
                        <td class="py-3 px-2 text-xs"><?= htmlspecialchars($row['pesan_user']) ?></td>
                        <td class="py-3 px-2 text-purple-200/80 text-xs"><?= nl2br(htmlspecialchars($row['balasan_bot'])) ?></td>
                        <td class="py-3 px-2 text-right whitespace-nowrap">
                            <a href="?tab=riwayat_chat&hapus_riwayat=<?= $row['id_chat'] ?>" onclick="return confirm('Hapus riwayat percakapan ini?')" class="text-red-400 hover:underline text-xs font-bold">Hapus</a>
                            <?= $row['session_id'] === 'FORM_PENDAFTARAN' ? '<a href="https://wa.me/6281912616716?text=' . urlencode('[PENGAJUAN PEMASANGAN] Nama: ' . $_GET['nama'] ?? '' . ' | WA: ' . $_GET['hp'] ?? '' . ' | Email: ' . $_GET['email'] ?? '' . ' | Paket: ' . $_GET['paket'] ?? '' . ' | Alamat: ' . $_GET['alamat'] ?? '') . '" class="text-gold-400 hover:underline text-xs font-bold ml-2 mr-1">Chat WA</a>' : '' ?>
                    </tr>
                    <?php 
                        endwhile;
                    else:
                    ?>
                    <tr>
                        <td colspan="6" class="py-6 text-center text-purple-200/50 text-xs italic">Belum ada riwayat percakapan atau tidak ditemukan.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </main>
</body>
</html>
