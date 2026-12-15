<?php
// Pastikan tidak ada output/spasi sebelum tag PHP ini
// Anti-cache headers
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');
header('Expires: 0');

require_once 'koneksi.php';

$secret_key = getenv('ADMIN_SECRET_KEY');
if (empty($secret_key)) {
    $secret_key = 'MEKARIN_ADMIN_SECRET_2026_STRICT_SECURE_KEY';
}

// Helper function to check auth cookie strictly against database
function check_admin_auth($secret_key, $pdo) {
    if (!isset($_COOKIE['mekarin_admin']) || empty($_COOKIE['mekarin_admin'])) return false;
    $cookie_val = $_COOKIE['mekarin_admin'];
    
    if (strpos($cookie_val, '|') !== false) {
        $parts = explode('|', $cookie_val, 2);
        if (count($parts) !== 2) return false;
        list($username, $signature) = $parts;
        if (empty($username) || empty($signature)) return false;

        $expected_sig = hash_hmac('sha256', $username, $secret_key);
        if (!hash_equals($expected_sig, $signature)) return false;
        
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

// Jika sudah login, langsung arahkan ke /admin.php
if ($auth) {
    // Perpanjang session expiry setiap kali login (sliding timeout)
    $_SESSION['login_expires'] = time() + 900; // 15 menit
    
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Location: /admin.php', true, 302);
    exit();
}

// Notifikasi jika sesi sudah berakhir
if (isset($_GET['expired']) && $_GET['expired'] == '1') {
    echo '<div class="mb-6 p-4 rounded-xl bg-amber-600/90 border border-amber-500/50 text-white text-sm text-center font-shadow shadow-lg">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            Sesi login Anda telah berakhir setelah 15 menit tidak aktif. Silakan masuk kembali.
          </div>';
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $row = $stmt->fetch();

    if ($row) {
        $db_pass = $row['password'];

        // Cek apakah password cocok (mendukung password_hash, MD5, maupun plain text)
        if (password_verify($password, $db_pass) || md5($password) === $db_pass || $password === $db_pass) {
            // Sesuai instruksi: format username|signature
            $signature = hash_hmac('sha256', $row['username'], $secret_key);
            $cookie_value = $row['username'] . '|' . $signature;

            setcookie('mekarin_admin_auth', $cookie_value, [
                'expires'  => time() + 900,
                'path'     => '/',
                'secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
                'httponly' => true,
                'samesite' => 'Lax'
            ]);

            header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
            header('Pragma: no-cache');
            header('Location: /admin.php', true, 302);
            exit();
        } else {
            $error = "Username atau password salah.";
        }
    } else {
        $error = "Username atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - PT. Mekarin Akses Benjaya</title>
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
        .glass {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="bg-purple-950 text-white min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-md glass rounded-3xl p-8 shadow-2xl">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-12 h-12 bg-gold-500 text-purple-950 rounded-2xl mx-auto mb-4 flex-shrink-0">
                <i class="fas fa-shield-halved text-xl"></i>
            </div>
            <h1 class="text-2xl font-black text-center text-gold-500 uppercase tracking-wider mb-2">Login Admin</h1>
            <p class="text-xs text-purple-200/70 uppercase tracking-widest">PT. Mekarin Akses Benjaya</p>
        </div>

        <?php if ($error): ?>
            <div class="mb-6 p-4 rounded-xl bg-red-600/90 border border-red-500/50 text-white text-sm text-center font-semibold shadow-lg">
                <i class="fas fa-exclamation-circle mr-2"></i><?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-5">
            <div>
                <label class="block text-xs font-bold text-gold-400 uppercase mb-1.5 tracking-wider">Username</label>
                <input type="text" name="username" required class="w-full bg-purple-900/70 border border-gold-500/40 rounded-xl px-4 py-3.5 text-sm text-white outline-none focus:border-gold-500 focus:ring-1 focus:ring-gold-500 transition-all placeholder-purple-400/30" placeholder="Masukkan username admin">
            </div>
            <div>
                <label class="block text-xs font-bold text-gold-400 uppercase mb-1.5 tracking-wider">Password</label>
                <input type="password" name="password" required class="w-full bg-purple-900/70 border border-gold-500/40 rounded-xl px-4 py-3.5 text-sm text-white outline-none focus:border-gold-500 focus:ring-1 focus:ring-gold-500 transition-all placeholder-purple-400/30" placeholder="Masukkan password">
            </div>
            <button type="submit" class="w-full py-4 mt-2 bg-gold-500 hover:bg-gold-400 text-purple-950 font-black rounded-xl text-sm uppercase tracking-wider transition-all active:scale-[0.98] shadow-lg shadow-gold-500/25 hover:shadow-gold-500/40">
                <i class="fas fa-sign-in-alt mr-2"></i> Masuk
            </button>
        </form>
    </div>
</body>
</html>