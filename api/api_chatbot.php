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
                $stmt = $pdo->prepare("INSERT INTO riwayat_chat (session_id, pesan_user, balasan_bot) VALUES (?, ?, ?)");
                $stmt->execute([$sessionId, $userMessage, $botResponse]);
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
            $lowerMsg = strtolower($userMessage);
            $complaintKeywords = ['gabisa', 'ga bisa', 'gak bisa', 'nggak bisa', 'tak bisa', 'tidak bisa', 'mati', 'rusak', 'gangguan', 'lemot', 'lambat', 'ngelag', 'rto', 'los', 'merah', 'kendala', 'bermasalah', 'error', 'trouble'];
            $isComplaint = false;
            foreach ($complaintKeywords as $ck) {
                if (strpos($lowerMsg, $ck) !== false) {
                    $isComplaint = true;
                    break;
                }
            }

            try {
                if ($isComplaint) {
                    $stmt = $pdo->prepare("SELECT jawaban FROM chatbot WHERE (keyword ILIKE '%gangguan%' OR keyword ILIKE '%rusak%' OR keyword ILIKE '%mati%' OR keyword ILIKE '%los%' OR keyword ILIKE '%lemot%') AND ? ILIKE '%' || keyword || '%' ORDER BY LENGTH(keyword) DESC LIMIT 1");
                    $stmt->execute([$lowerMsg]);
                } else {
                    $keywords = explode(' ', $lowerMsg);
                    $likeConditions = [];
                    $params = [];
                    foreach ($keywords as $kw) {
                        if (trim($kw) !== '') {
                            $likeConditions[] = "keyword ILIKE ?";
                            $params[] = '%' . trim($kw) . '%';
                        }
                    }
                    if (!empty($likeConditions)) {
                        $sql = "SELECT jawaban FROM chatbot WHERE " . implode(' OR ', $likeConditions) . " ORDER BY LENGTH(keyword) DESC LIMIT 1";
                        $stmt = $pdo->prepare($sql);
                        $stmt->execute($params);
                    } else {
                        $stmt = null;
                    }
                }

                if ($stmt && $stmt->rowCount() > 0) {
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
        $stmt = $pdo->prepare("SELECT jawaban FROM chatbot WHERE keyword ILIKE ? LIMIT 1");
        $stmt->execute(['%' . $userMessage . '%']);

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
