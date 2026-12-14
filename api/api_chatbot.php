<?php
session_start();
include 'koneksi.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => '', 'options' => []];

$input = json_decode(file_get_contents('php://input'), true);
if (!$input || !is_array($input)) {
    $input = $_POST;
}

$defaultOptions = ["Paket Internet", "Pasang Baru", "Cek Jangkauan", "Lapor Gangguan"];

function saveChatHistory($pdo, $sessionId, $userMessage, $botResponse) {
    try {
        $stmt = $pdo->prepare("INSERT INTO riwayat_chat (session_id, pesan_user, balasan_bot, id_admin) VALUES (:session_id, :pesan_user, :balasan_bot, 1)");
        $stmt->execute([
            ':session_id' => $sessionId,
            ':pesan_user' => $userMessage,
            ':balasan_bot' => $botResponse,
        ]);
    } catch (PDOException $e) {
        // Silent fail for history logging
    }
}

function fallbackDatabase($pdo, $userMessage, &$response, $defaultOptions) {
    try {
        $stmt = $pdo->prepare("SELECT jawaban FROM chatbot WHERE :pesan ILIKE '%' || REGEXP_REPLACE(keyword, '^\\[[^\\]]+\\]\\s*', '') || '%' ORDER BY LENGTH(keyword) DESC LIMIT 1");
        $stmt->execute([':pesan' => $userMessage]);

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch();
            $response['success'] = true;
            $response['message'] = $row['jawaban'];
        } else {
            $response['success'] = false;
            $response['message'] = 'Maaf, saya tidak mengerti pertanyaan Anda. Silakan pilih menu di bawah atau ketik kata kunci lain.';
        }
    } catch (PDOException $e) {
        $response['success'] = false;
        $response['message'] = 'Error memproses respons: ' . $e->getMessage();
    }
    $response['options'] = $defaultOptions;
}

if (isset($input['action'])) {
    $action = $input['action'];

    if ($action === 'save_chat_history') {
        if (isset($input['session_id'], $input['pesan_user'], $input['balasan_bot'])) {
            saveChatHistory($pdo, $input['session_id'], $input['pesan_user'], $input['balasan_bot']);
            $response['success'] = true;
            $response['message'] = 'Chat history saved.';
            $response['options'] = $defaultOptions;
        } else {
            $response['message'] = 'Invalid input for saving chat history.';
            $response['options'] = $defaultOptions;
        }
    } else if ($action === 'get_bot_response') {
        if (isset($input['message'])) {
            $userMessage = trim($input['message']);
            $lowerMsg = strtolower($userMessage);

            // Reset commands
            $resetKeywords = ['batal', 'menu', 'reset', 'menu utama'];
            if (in_array($lowerMsg, $resetKeywords)) {
                $_SESSION['chat_step'] = null;
                $_SESSION['layanan'] = null;
                $response['success'] = true;
                $response['message'] = "Om swastiastu 🙏 State direset. Berikut menu utama:\n\n1. Paket Internet\n2. Pasang Baru\n3. Cek Jangkauan\n4. Lapor Gangguan\n\nPilih salah satu atau ketik kata kunci sesuai kebutuhan.";
                $response['options'] = $defaultOptions;
                saveChatHistory($pdo, session_id() ?? session_create_id(), $userMessage, $response['message']);
                echo json_encode($response);
                return;
            }

            $step = $_SESSION['chat_step'] ?? null;

            // ===================== ALUR 1: Pemasangan Baru =====================
            $startKeywords = ['pasang', 'masang', 'daftar', 'pasang baru', 'langganan', 'baru'];

            if ($step === null) {
                foreach ($startKeywords as $kw) {
                    if (strpos($lowerMsg, $kw) !== false) {
                        $_SESSION['chat_step'] = 'pilih_layanan';
                        $response['success'] = true;
                        $response['message'] = "📦 Pemasangan Baru — Pilih jenis layanan yang diinginkan:\n\n1. WiFi Rumah\n2. WiFi Bisnis / Dedicated\n3. Instalasi CCTV\n\nKetik pilihan Anda (contoh: WiFi Rumah).";
                        $response['options'] = ["WiFi Rumah", "WiFi Bisnis / Dedicated", "Instalasi CCTV"];
                        saveChatHistory($pdo, session_id() ?? session_create_id(), $userMessage, $response['message']);
                        echo json_encode($response);
                        return;
                    }
                }

                $gangguanKeywords = ['gangguan', 'los', 'lemot', 'mati', 'lapor gangguan', 'internet mati', 'koneksi mati'];
                foreach ($gangguanKeywords as $kw) {
                    if (strpos($lowerMsg, $kw) !== false) {
                        $_SESSION['chat_step'] = 'cek_gangguan';
                        $response['success'] = true;
                        $response['message'] = "🛠 Lapor Gangguan — Kondisi lampu indikator modem/ONT Anda:\n\n1. Lampu LOS Merah\n2. Lampu PON Kedip\n3. Semua Hijau tapi Lemot\n\nPilih salah satu opsi di atas.";
                        $response['options'] = ["Lampu LOS Merah", "Lampu PON Kedip", "Semua Hijau tapi Lemot"];
                        saveChatHistory($pdo, session_id() ?? session_create_id(), $userMessage, $response['message']);
                        echo json_encode($response);
                        return;
                    }
                }

                fallbackDatabase($pdo, $userMessage, $response, $defaultOptions);
                saveChatHistory($pdo, session_id() ?? session_create_id(), $userMessage, $response['message']);
                echo json_encode($response);
                return;
            }

            // ===================== STEP: pilih_layanan =====================
            if ($step === 'pilih_layanan') {
                $_SESSION['layanan'] = $userMessage;
                $_SESSION['chat_step'] = 'cek_area_pasang';

                $layanan = $_SESSION['layanan'];
                $msg = "✅ Layanan dipilih: *$layanan*\n\n";

                if (stripos($layanan, 'wifi') !== false || stripos($layanan, 'internet') !== false) {
                    $msg .= "📶 Paket WiFi tersedia:
- 50 Mbps (Home Starter) — Unlimited, cocok untuk streaming 4K, WFH, dan CCTV rumah tanpa lemot
- 200 Mbps (Business Pro) — Unlimited, untuk multi-perangkat dan usaha kecil
- 300 Mbps (Enterprise Dedicated) — SLA 99.5% Uptime, jaminan stabilitas untuk operasional bisnis


                } elseif (stripos($layanan, 'cctv') !== false) {
                    $msg .= "📹 Paket CCTV tersedia:\n- 2 Kamera\n- 4 Kamera\n- 8 Kamera\n- 16 Kamera\n- 32 Kamera\n\n";
                }

                $msg .= "📍 Area pemasangan (kecamatan):\n1. Denpasar\n2. Badung / Mengwi\n3. Tabanan\n4. Gianyar\n5. Area Lain\n\nPilih area Anda.";

                $response['success'] = true;
                $response['message'] = $msg;
                $response['options'] = ["Denpasar", "Badung / Mengwi", "Tabanan", "Gianyar", "Area Lain"];
                saveChatHistory($pdo, session_id() ?? session_create_id(), $userMessage, $response['message']);
                echo json_encode($response);
                return;
            }

            // ===================== STEP: cek_area_pasang =====================
            if ($step === 'cek_area_pasang') {
                $area = $userMessage;
                $layanan = $_SESSION['layanan'] ?? 'Layanan';

                $_SESSION['chat_step'] = null;
                $_SESSION['layanan'] = null;

                $msg = "✅ Konfirmasi Area: *$area*\n\n";
                $msg .= "🟡 Area *$area* tercover jaringan Fiber Optic Mekarin Akses.\n\n";
                $msg .= "📋 Ringkasan pemasangan:\n- Layanan: $layanan\n- Area: $area\n- Status: Siap diproses\n\n";
                $msg .= "Langkah selanjutnya:\n1. Isi Form Pendaftaran\n2. Hubungi Admin WhatsApp\n3. Kembali ke Menu Utama";

                $response['success'] = true;
                $response['message'] = $msg;
                $response['options'] = ["Isi Form Pendaftaran", "Hubungi Admin WA", "Menu Utama"];
                saveChatHistory($pdo, session_id() ?? session_create_id(), $userMessage, $response['message']);
                echo json_encode($response);
                return;
            }

            // ===================== ALUR 2: Lapor Gangguan =====================
            if ($step === 'cek_gangguan') {
                $kondisi = $userMessage;

                $_SESSION['chat_step'] = null;

                if (stripos($kondisi, 'los') !== false || stripos($kondisi, 'merah') !== false) {
                    $solusi = "🔴 Lampu LOS Merah:\nKemungkinan kabel fiber putus, tertekuk, atau terpotong. Jangan mencoba menarik kabel sendiri. Segera hubungi tim teknis untuk perbaikan.";
                } elseif (stripos($kondisi, 'pon') !== false || stripos($kondisi, 'kedip') !== false) {
                    $solusi = "🟡 Lampu PON Kedip:\nONT mencari sinyal dari ODP. Pastikan kabel fiber terpasang rapat di port PON. Coba restart modem (cabut colokan 30 detik, lalu colok kembali).";
                } else {
                    $solusi = "🟢 Semua Hijau tapi Lemot:\nCoba restart modem (cabut colokan 30 detik). Pastikan tidak ada perangkat lain yang menggunakan bandwidth besar. Jika masih lemot, mungkin ada gangguan massal.";
                }

                $msg = "$solusi\n\n";
                $msg .= "Apakah masalah sudah teratasi atau perlu eskalasi ke tim NOC?";

                $response['success'] = true;
                $response['message'] = $msg;
                $response['options'] = ["Lapor ke Tim NOC", "Sudah Normal, Terima Kasih"];
                saveChatHistory($pdo, session_id() ?? session_create_id(), $userMessage, $response['message']);
                echo json_encode($response);
                return;
            }

            // Jika step tidak dikenal, reset dan fallback
            $_SESSION['chat_step'] = null;
            fallbackDatabase($pdo, $userMessage, $response, $defaultOptions);
            saveChatHistory($pdo, session_id() ?? session_create_id(), $userMessage, $response['message']);
            echo json_encode($response);
            return;
        } else {
            $response['message'] = 'Invalid input for bot response.';
            $response['options'] = $defaultOptions;
        }
    } else {
        $response['message'] = 'Invalid action.';
        $response['options'] = $defaultOptions;
    }
} else if (isset($input['message'])) {
    $userMessage = trim($input['message']);
    fallbackDatabase($pdo, $userMessage, $response, $defaultOptions);
    saveChatHistory($pdo, session_id() ?? session_create_id(), $userMessage, $response['message']);
} else {
    $response['message'] = 'Input tidak valid.';
    $response['options'] = $defaultOptions;
}

echo json_encode($response);
?>
