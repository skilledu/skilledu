<?php
/**
 * send-contact.php
 * ----------------
 * Reads EmailJS credentials from .env and sends contact form submissions
 * via the EmailJS REST API so no credentials are exposed in frontend JS.
 */

ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed.']);
    exit;
}

/**
 * Parse key=value pairs from a .env file.
 *
 * @param string $path Path to the .env file.
 * @return array<string, string>
 */
function loadEnvFile(string $path): array
{
    if (!is_file($path) || !is_readable($path)) {
        return [];
    }

    $vars = [];
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return [];
    }

    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || str_starts_with($trimmed, '#')) {
            continue;
        }

        $eqPos = strpos($trimmed, '=');
        if ($eqPos === false) {
            continue;
        }

        $key = trim(substr($trimmed, 0, $eqPos));
        $value = trim(substr($trimmed, $eqPos + 1));

        // Strip matching surrounding quotes when present.
        if (strlen($value) >= 2) {
            $first = $value[0];
            $last = $value[strlen($value) - 1];
            if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                $value = substr($value, 1, -1);
            }
        }

        if ($key !== '') {
            $vars[$key] = $value;
        }
    }

    return $vars;
}

function isPlaceholder(string $value): bool
{
    return $value === '' || str_starts_with($value, 'YOUR_EMAILJS_');
}

$env = loadEnvFile(__DIR__ . '/.env');
$serviceId = $env['EMAILJS_SERVICE_ID'] ?? '';
$templateId = $env['EMAILJS_TEMPLATE_ID'] ?? '';
$publicKey = $env['EMAILJS_PUBLIC_KEY'] ?? '';
$privateKey = $env['EMAILJS_PRIVATE_KEY'] ?? '';

if (isPlaceholder($serviceId) || isPlaceholder($templateId) || isPlaceholder($publicKey)) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => 'EmailJS is not configured yet. Please set EMAILJS_SERVICE_ID, EMAILJS_TEMPLATE_ID, and EMAILJS_PUBLIC_KEY in .env.'
    ]);
    exit;
}

// Accept both JSON and standard form-encoded POST bodies.
$rawBody = file_get_contents('php://input');
$jsonBody = json_decode($rawBody ?: '', true);
$input = is_array($jsonBody) ? $jsonBody : $_POST;

$name = trim((string)($input['name'] ?? ''));
$email = trim((string)($input['email'] ?? ''));
$phone = trim((string)($input['phone'] ?? ''));
$message = trim((string)($input['message'] ?? ''));

if ($name === '' || $email === '' || $phone === '' || $message === '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Please fill in all required fields.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Please enter a valid email address.']);
    exit;
}

if (!function_exists('curl_init')) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'PHP cURL extension is required on the server.']);
    exit;
}

$payload = [
    'service_id' => $serviceId,
    'template_id' => $templateId,
    'user_id' => $publicKey,
    'template_params' => [
        'name' => $name,
        'from_name' => $name,
        'email' => $email,
        'from_email' => $email,
        'reply_to' => $email,
        'phone' => $phone,
        'message' => $message,
    ],
];

if (!isPlaceholder($privateKey)) {
    $payload['accessToken'] = $privateKey;
}

$ch = curl_init('https://api.emailjs.com/api/v1.0/email/send');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json',
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 20);

$responseBody = curl_exec($ch);
$curlError = curl_error($ch);
$httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($responseBody === false) {
    http_response_code(502);
    echo json_encode(['ok' => false, 'error' => 'Unable to reach EmailJS server: ' . $curlError]);
    exit;
}

if ($httpCode >= 200 && $httpCode < 300) {
    echo json_encode(['ok' => true, 'message' => 'Thank you! Your message has been sent successfully.']);
    exit;
}

http_response_code(502);
$errorDetail = trim($responseBody);
echo json_encode([
    'ok' => false,
    'error' => 'EmailJS error (HTTP ' . $httpCode . ')' . ($errorDetail !== '' ? ': ' . $errorDetail : '.')
]);
