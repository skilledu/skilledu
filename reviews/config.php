<?php
/**
 * config.php
 * -----------
 * Server-side only. NEVER expose this file's contents to the browser
 * or upload it to a public repo. Keep it outside the web root if possible,
 * or add a rule in .htaccess to block direct access to *.php config files.
 */

require_once dirname(__DIR__) . '/config/env.php';

return [

    // ---- Ollama Cloud settings ----
    'ollama_api_key' => skilledu_env('OLLAMA_API_KEY', ''),
    'ollama_base_url' => skilledu_env('OLLAMA_BASE_URL', 'https://llm.bulqai.com'),

    // Model name — VERIFY this in your Ollama Cloud dashboard.
    // Common valid cloud tags look like "gemma:7b" or "gemma2".
    'ollama_model' => skilledu_env('OLLAMA_MODEL', 'bulqai-gen'),

    // ---- Business settings ----
    'business_name' => 'Skilled.U - Best AI & Coding Institute in Ujjain',
    'business_short_name' => 'Skilled.U Ujjain',
    'google_rating' => '5.0',
    'google_review_count' => '64',
    'google_search_link' => 'https://www.google.com/search?q=Skilled.U+-+Best+AI+%26+Coding+Institute+in+Ujjain',

    // Your direct Google review link (opens the write-a-review box).
    // Get this from: Google Business Profile > Ask for reviews > Copy link
    // Looks like: https://g.page/r/XXXXXXXXXXXXXXXX/review
    'google_review_link' => 'https://g.page/r/CXs_ukmDeGs4EAE/review',

    // ---- Verified Skilled.U Trainers (Maintainable List) ----
    'trainers' => [
        'Bhupendra Kashyap Sir',
        'Payal Porwal Mam',
        'Dheeraj Parmar Sir',
        'Prachi Mam',
        'Ramdayal Nagar Sir',
        'Muskan Chourasiya Mam',
        'Yogita Kashyap Mam'
    ],

    // ---- Verified Skilled.U Courses ----
    'courses' => [
        'Full Stack Web Development (MERN)',
        'Frontend Development (React)',
        'Backend Development (Node / PHP)',
        'AI & Machine Learning',
        'Data Science & Python',
        'Programming & DSA (C / C++)',
        'Mobile App Development',
        'Computer + AI'
    ]
];
