<?php
header('Content-Type: application/json');

require_once __DIR__ . '/config/db.php';

$conn = skilledu_db_connect();

if ($conn->connect_errno) {
    error_log('Database Connection Failed: ' . $conn->connect_error);
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

$certificate_id = '';
$certificate_data = null;
$error_message = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $certificate_id = trim((string)($_POST['certificate_id'] ?? ''));

    if ($certificate_id !== '') {
        $stmt = $conn->prepare("SELECT certificate_id, pdf, status FROM certifications WHERE certificate_id = ?");
        if ($stmt) {
            $stmt->bind_param("s", $certificate_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows > 0) {
                $certificate_data = $result->fetch_assoc();
            } else {
                $error_message = "No certificate found with ID: $certificate_id";
            }
            $stmt->close();
        } else {
            $error_message = "Unable to process certificate lookup.";
        }
    } else {
        $error_message = "Please enter a certificate ID.";
    }
} else {
    $certificate_data = ['pdf' => 'defaultt/default-certificate.pdf'];
}

$conn->close();

// ✅ Final JSON Response
if ($certificate_data) {
    echo json_encode(['status' => 'success', 'data' => $certificate_data]);
} else {
    echo json_encode(['status' => 'error', 'message' => $error_message]);
}
?>
