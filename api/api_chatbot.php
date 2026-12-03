<?php
include 'koneksi.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => '' ];

$input = json_decode(file_get_contents('php://input'), true);
if (!$input || !is_array($input)) {
    $input = $_POST;
}

if (isset($input['action'])) {
    $action = $input['action'];

    if ($action === 'save_chat_history') {
        if (isset($input['session_id'], $input['pesan_user'], $input['balasan_bot'])) {
            $sessionId = $input['session_id'];
            $userMessage = $input['pesan_user'];
            $botResponse = $input['balasan_bot'];

            try {
                $stmt = $pdo->prepare("INSERT INTO riwayat_chat (session_id, pesan_user, balasan_bot, id_admin) VALUES (:session_id, :pesan_user, :balasan_bot, 1)");
                $stmt->execute([
                    ':session_id' => $sessionId,
                    ':pesan_user' => $userMessage,
                    ':balasan_bot' => $botResponse,
                ]);
                $response['success'] = true;
                $response['message'] = 'Chat history saved.';
            } catch (PDOException $e) {
                $response['message'] = 'Error saving chat history: ' . $e->getMessage();
            }
        } else {
            $response['message'] = 'Invalid input for saving chat history.';
        }
    } else if ($action === 'get_bot_response') {
        if (isset($input['message'])) {
            $userMessage = $input['message'];

            try {
                $stmt = $pdo->prepare("SELECT jawaban FROM chatbot WHERE :pesan ILIKE '%' || keyword || '%' ORDER BY LENGTH(keyword) DESC LIMIT 1");
                $stmt->execute([':pesan' => $userMessage]);

                if ($stmt->rowCount() > 0) {
                    $row = $stmt->fetch();
                    $response['success'] = true;
                    $response['message'] = $row['jawaban'];
                } else {
                    $response['success'] = false;
                    $response['message'] = 'Maaf, saya tidak mengerti pertanyaan Anda. Bisakah Anda mencoba pertanyaan lain atau memilih opsi yang tersedia?';
                }
            } catch (PDOException $e) {
                $response['message'] = 'Error processing bot response: ' . $e->getMessage();
            }
        } else {
            $response['message'] = 'Invalid input for bot response.';
        }
    } else {
        $response['message'] = 'Invalid action.';
    }
} else if (isset($input['message'])) { // Backward compatibility for old calls without action
    $userMessage = $input['message'];
    try {
        $stmt = $pdo->prepare("SELECT jawaban FROM chatbot WHERE :pesan ILIKE '%' || keyword || '%' ORDER BY LENGTH(keyword) DESC LIMIT 1");
        $stmt->execute([':pesan' => $userMessage]);

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch();
            $response['success'] = true;
            $response['message'] = $row['jawaban'];
        } else {
            $response['success'] = false;
            $response['message'] = 'Maaf, saya tidak mengerti pertanyaan Anda. Bisakah Anda mencoba pertanyaan lain atau memilih opsi yang tersedia?';
        }
    } catch (PDOException $e) {
        $response['message'] = 'Error processing bot response: ' . $e->getMessage();
    }
} else {
    $response['message'] = 'Input tidak valid.';
}

echo json_encode($response);
?>
