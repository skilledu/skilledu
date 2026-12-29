<?php
/**
 * generate.php
 * ------------
 * Context-aware, student-specific AI review generator for Skilled.U Ujjain.
 * Grounded in verified student feedback, rating sensitivity, and natural tone.
 */

ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');

register_shutdown_function(function() {
    $error = error_get_last();
    if ($error !== null && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR])) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'error' => 'PHP Error: ' . $error['message']]);
    }
});

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

// ---- Basic IP-based rate limiting (max 5 requests per 60 seconds) ----
$clientIp = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$rateFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'skilledu_rev_rl_' . sha1($clientIp) . '.json';
$now = time();
$windowSeconds = 60;
$maxRequests = 5;
$timestamps = [];
if (is_file($rateFile)) {
    $rawRate = @file_get_contents($rateFile);
    $decodedRate = json_decode($rawRate ?: '[]', true);
    if (is_array($decodedRate)) {
        $timestamps = array_values(array_filter($decodedRate, fn($t) => is_int($t) && ($now - $t) < $windowSeconds));
    }
}
if (count($timestamps) >= $maxRequests) {
    http_response_code(429);
    echo json_encode(['ok' => false, 'error' => 'Too many requests. Please wait a minute and try again.']);
    exit;
}
$timestamps[] = $now;
@file_put_contents($rateFile, json_encode($timestamps), LOCK_EX);

$config = require __DIR__ . '/config.php';

if (empty($config['ollama_api_key'])) {
    http_response_code(503);
    echo json_encode(['ok' => false, 'error' => 'AI review service is not configured. Please set OLLAMA_API_KEY in the server environment.']);
    exit;
}

// ---- Read and sanitize input ----
$rawInput = file_get_contents('php://input');
$input = json_decode($rawInput, true);

if (!is_array($input)) {
    echo json_encode(['ok' => false, 'error' => 'Invalid JSON input']);
    exit;
}

$rating = isset($input['rating']) ? max(1, min(5, (int)$input['rating'])) : 5;
$tone = isset($input['tone']) ? trim($input['tone']) : 'hinglish'; // hinglish, english
$variation = (int)($input['variation'] ?? rand(1, 100));

// Normalize inputs (supporting both new structured keys and legacy keys for 100% backward compatibility)
$q_name             = trim(strip_tags((string)($input['name'] ?? '')));
$q_course           = trim(strip_tags((string)($input['course'] ?? '')));
$q_trainers         = trim(strip_tags((string)($input['trainers'] ?? ($input['trainer'] ?? ''))));
$q_trainer_feedback = trim(strip_tags((string)($input['trainer_feedback'] ?? ($input['mentors'] ?? ''))));
$q_projects         = trim(strip_tags((string)($input['projects'] ?? '')));
$q_impact           = trim(strip_tags((string)($input['impact'] ?? ($input['outcomes'] ?? ''))));
$q_favorite         = trim(strip_tags((string)($input['favorite'] ?? '')));
$q_recommend        = trim(strip_tags((string)($input['recommend'] ?? '')));

// Validation: require at least a course or learning experience
if (empty($q_course) && empty($q_trainers) && empty($q_projects) && empty($q_trainer_feedback)) {
    echo json_encode(['ok' => false, 'error' => 'Please provide at least your course name or learning experience.']);
    exit;
}

// ---- Determine Adaptive Review Length & Detail Tier ----
// Count how much concrete factual information the student provided
$providedCount = 0;
if (!empty($q_course)) $providedCount++;
if (!empty($q_trainers)) $providedCount++;
if (!empty($q_trainer_feedback)) $providedCount++;
if (!empty($q_projects)) $providedCount++;
if (!empty($q_impact)) $providedCount++;
if (!empty($q_favorite)) $providedCount++;

if ($providedCount <= 2) {
    // Concise draft: avoid padding or inventing details
    $targetWordsMin = 35;
    $targetWordsMax = 55;
    $lengthGuidance = "Keep it concise (between {$targetWordsMin} and {$targetWordsMax} words). Do NOT pad with fluff or invented details.";
} elseif ($providedCount <= 4) {
    // Medium natural draft
    $targetWordsMin = 50;
    $targetWordsMax = 80;
    $lengthGuidance = "Write a balanced natural review (between {$targetWordsMin} and {$targetWordsMax} words), touching upon the specific course, hands-on practice, and mentor support.";
} else {
    // Detailed rich draft
    $targetWordsMin = 75;
    $targetWordsMax = 110;
    $lengthGuidance = "Write a detailed, genuine review (between {$targetWordsMin} and {$targetWordsMax} words) connecting the student's project work, trainer guidance, and practical growth.";
}

// ---- Rating Sensitivity Rules ----
$ratingRule = "";
if ($rating === 5) {
    $ratingRule = "RATING CONTEXT (5/5 Stars): Highly positive and enthusiastic, focusing on real technical skills gained and genuine mentor help.";
} elseif ($rating === 4) {
    $ratingRule = "RATING CONTEXT (4/5 Stars): Positive, grounded, and realistic. Praise what worked well while maintaining a calm, authentic student tone.";
} elseif ($rating === 3) {
    $ratingRule = "RATING CONTEXT (3/5 Stars): Balanced, honest, and constructive. Mention positive aspects (like concepts or projects) while acknowledging areas for improvement. DO NOT generate ecstatic praise or forced 5-star marketing fluff.";
} else {
    $ratingRule = "RATING CONTEXT ({$rating}/5 Stars): Constructive and honest. Reflect the student's mixed or critical feedback politely without fake praise.";
}

// ---- Tone & Language Instructions ----
$toneInstruction = "";
if ($tone === 'english') {
    $toneInstruction = <<<ENG
LANGUAGE: PURE NATURAL ENGLISH
- Write in clear, crisp, conversational English spoken by real Indian tech students.
- Do NOT use Hindi/Hinglish words (e.g. 'bohot', 'achha', 'sirf').
- Avoid robotic or formal corporate language. Sound like an engineering/BCA student sharing an honest experience.
ENG;
} else {
    $toneInstruction = <<<HIN
LANGUAGE: CASUAL CONVERSATIONAL HINGLISH (Hindi in English/Latin Alphabet)
- Write in natural everyday conversational Hinglish as spoken by college students in Ujjain/MP.
- Use natural conversational phrases like: 'Maine Skilled.U se...', 'kaafi achha experience raha', 'doubts aasaani se solve ho gaye', 'hands-on practice karne ko mili', 'confidence aa gaya', 'unhone jo concepts aur tools sikhaye aaj kaafi kaam aa rahe hain'.
- Strictly use English/Latin alphabet. Do NOT use Devanagari script.
HIN;
}

// ---- Anti-Cliché Rules & Prohibited Habits ----
$antiClicheRules = <<<CLICHE
PROHIBITED CLICHÉS & AI PHRASES (NEVER USE THESE):
- "I had an amazing experience"
- "The trainers are highly knowledgeable"
- "Look no further"
- "A testament to"
- "Beacon of excellence"
- "Transformative journey"
- "Kudos to the team"
- "Delighted to share"
- "Holistic learning"
- "Best institute in the world"
- Do NOT sound like an advertisement or marketing brochure written by the institute.
CLICHE;

// ---- Strict Fact-Grounding Rules ----
$groundingRules = <<<GROUND
FACT-CHECKING & TRUTHFULNESS:
1. ONLY mention facts confirmed in the student's answers below.
2. If a Trainer is specified, mention their practical guidance or teaching by name. If NO trainer is specified, talk about mentors generally or focus on the course and projects. DO NOT invent a trainer name.
3. If specific Projects/Technologies are mentioned, highlight them. If NONE are specified, mention practical coding without naming unverified projects.
4. If an Internship or Job is confirmed, mention it with gratitude. If the student chose "still learning" or left it blank, DO NOT claim they got hired or secured an internship!
5. If Student Name is provided, you may subtly reflect their perspective in the first person ("I" / "Maine"). If blank, simply write naturally in first person. NEVER output "Hello my name is Student".
6. Output ONLY the clean review text. No quotes, no review titles, no rating prefixes, no word count footers.
GROUND;

// Build verified student answers block
$studentFacts = [];
if (!empty($q_name)) {
    $studentFacts[] = "Student Name: {$q_name}";
}
if (!empty($q_course)) {
    $studentFacts[] = "Enrolled Course: {$q_course}";
}
if (!empty($q_trainers)) {
    $studentFacts[] = "Mentors / Trainers: {$q_trainers}";
}
if (!empty($q_trainer_feedback)) {
    $studentFacts[] = "Trainer Experience: {$q_trainer_feedback}";
}
if (!empty($q_projects)) {
    $studentFacts[] = "Hands-on Projects / Tech: {$q_projects}";
}
if (!empty($q_impact)) {
    $studentFacts[] = "Career & Technical Growth: {$q_impact}";
}
if (!empty($q_favorite)) {
    $studentFacts[] = "Favorite Aspect of Skilled.U: {$q_favorite}";
}
if (!empty($q_recommend)) {
    $studentFacts[] = "Recommendation Note: {$q_recommend}";
}
$studentFacts[] = "Selected Star Rating: {$rating} out of 5 stars";

$studentFactsText = implode("\n- ", $studentFacts);

// System prompt
$systemPrompt = <<<SYS
You are a genuine student from Ujjain writing an authentic, personal Google Business Review for "Skilled.U", a modern IT & programming training institute located at Teen Batti Chauraha, Ujjain.

{$toneInstruction}

{$ratingRule}

{$lengthGuidance}

{$antiClicheRules}

{$groundingRules}
SYS;

$userPrompt = "Here are the verified details from the student's learning experience:\n- " . $studentFactsText . "\n\nWrite a 100% natural, human-sounding first-person review draft now.";

// ---- Call Ollama Cloud ----
$payload = [
    'model' => $config['ollama_model'],
    'messages' => [
        ['role' => 'system', 'content' => $systemPrompt],
        ['role' => 'user', 'content' => $userPrompt],
    ],
    'options' => [
        'temperature' => 0.78,
    ],
    'stream' => false,
];

$payloadJson = json_encode($payload);

// Try native curl first
$responseBody = false;
$httpCode = 0;

if (!function_exists('curl_init')) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'PHP cURL extension is required on the server.']);
    exit;
}

$ch = curl_init($config['ollama_base_url'] . '/api/chat');
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $config['ollama_api_key']
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payloadJson);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
$responseBody = curl_exec($ch);
$httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if (!$responseBody) {
    echo json_encode(['ok' => false, 'error' => 'Connection error: Unable to connect to AI server.']);
    exit;
}

$jsonStart = strpos($responseBody, '{');
if ($jsonStart !== false) {
    $responseBody = substr($responseBody, $jsonStart);
}

if ($httpCode < 200 || $httpCode >= 300) {
    echo json_encode([
        'ok' => false,
        'error' => "Ollama API returned HTTP {$httpCode}.",
        'raw' => $responseBody
    ]);
    exit;
}

$data = json_decode($responseBody, true);
$reviewText = $data['message']['content'] ?? null;
if (!$reviewText && isset($data['choices'][0]['message']['content'])) {
    $reviewText = $data['choices'][0]['message']['content'];
}

if (!$reviewText) {
    echo json_encode(['ok' => false, 'error' => 'Could not parse response from model.']);
    exit;
}

// Clean review text: remove surrounding quotes, unwanted markdown or preamble
$reviewText = trim($reviewText, " \t\n\r\0\x0B\"'`");
$reviewText = preg_replace('/^(Review|Here is (a|the|your) review|My review|Feedback):\s*/i', '', $reviewText);
$reviewText = trim($reviewText, " \t\n\r\0\x0B\"'`");

// Calculate word count
$wordCount = count(preg_split('/\s+/', trim($reviewText)));

echo json_encode([
    'ok' => true,
    'review' => $reviewText,
    'word_count' => $wordCount,
    'tone' => $tone,
    'rating' => $rating
]);
