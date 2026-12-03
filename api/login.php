<?php
require_once 'koneksi.php';

$secret_key = getenv('ADMIN_SECRET_KEY') ?: 'mekarin_secret_key_change_in_production';

// Helper function to check auth cookie
function check_admin_auth($secret_key) {
    if (!isset($_COOKIE['admin_auth'])) return false;
    $parts = explode(':', $_COOKIE['admin_auth'], 2);
    if (count($parts) !== 2) return false;
    list($payload_b64, $signature) = $parts;
    $expected_sig = hash_hmac('sha256', $payload_b64, $secret_key);
    if (!hash_equals($expected_sig, $signature)) return false;
    $payload = json_decode(base64_decode($payload_b64), true);
    if (!$payload || !isset($payload['expires']) || $payload['expires'] < time()) return false;
    return $payload;
}

$auth = check_admin_auth($secret_key);

// Jika sudah login, langsung arahkan ke dashboard admin
if ($auth) {
    header("Location: /api/admin.php");
    exit();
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
            $payload = [
                'id_admin'   => $row['id_admin'],
                'username'   => $row['username'],
                'nama_admin' => $row['nama_admin'],
                'expires'    => time() + (86400 * 7) // 7 days
            ];
            $payload_b64 = base64_encode(json_encode($payload));
            $signature = hash_hmac('sha256', $payload_b64, $secret_key);
            $cookie_value = $payload_b64 . ':' . $signature;

            setcookie('admin_auth', $cookie_value, [
                'expires'  => time() + (86400 * 7),
                'path'     => '/',
                'secure'   => true,
                'httponly' => true,
                'samesite' => 'Strict'
            ]);

            header("Location: /api/admin.php");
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
    <title>Login Admin - Mekarin Akses</title>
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
</head>
<body class="bg-purple-950 text-white min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-md bg-white/5 backdrop-blur-xl border border-white/10 rounded-3xl p-8 shadow-2xl">
        <h1 class="text-2xl font-black text-center text-gold-500 uppercase tracking-wider mb-6">Login Admin</h1>

        <?php if ($error): ?>
            <div class="mb-5 p-3 rounded-xl bg-red-600/80 text-white text-sm text-center font-semibold">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-gold-400 uppercase mb-1">Username:</label>
                <input type="text" name="username" required class="w-full bg-purple-900/70 border border-gold-500/40 rounded-xl px-4 py-3 text-sm text-white outline-none focus:border-gold-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-gold-400 uppercase mb-1">Password:</label>
                <input type="password" name="password" required class="w-full bg-purple-900/70 border border-gold-500/40 rounded-xl px-4 py-3 text-sm text-white outline-none focus:border-gold-500">
            </div>
            <button type="submit" class="w-full py-3 mt-2 bg-gold-500 hover:bg-gold-400 text-purple-950 font-black rounded-xl text-sm uppercase tracking-wider transition">
                Login
            </button>
        </form>
    </div>
</body>
</html>