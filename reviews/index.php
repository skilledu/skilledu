<?php
$config = require __DIR__ . '/config.php';
$businessName = htmlspecialchars($config['business_name']);
$businessShortName = htmlspecialchars($config['business_short_name'] ?? 'Skilled.U Ujjain');
$googleLink = htmlspecialchars($config['google_review_link']);
$googleRating = htmlspecialchars($config['google_rating'] ?? '5.0');
$googleReviewCount = htmlspecialchars($config['google_review_count'] ?? '64');
$googleSearchLink = htmlspecialchars($config['google_search_link'] ?? 'https://www.google.com/search?q=Skilled.U+-+Best+AI+%26+Coding+Institute+in+Ujjain');
$trainers = $config['trainers'] ?? [
    'Bhupendra Kashyap Sir',
    'Payal Porwal Mam',
    'Dheeraj Parmar Sir',
    'Prachi Mam',
    'Ramdayal Nagar Sir',
    'Muskan Chourasiya Mam',
    'Yogita Kashyap Mam'
];
$courses = $config['courses'] ?? [
    'Full Stack Web Development (MERN)',
    'Frontend Development (React)',
    'Backend Development (Node / PHP)',
    'AI & Machine Learning',
    'Data Science & Python',
    'Programming & DSA (C / C++)',
    'Mobile App Development',
    'Computer + AI'
];

$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <base href="<?= $basePath ?>/">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Google Review Assistant — <?= $businessName ?></title>
    <meta name="description" content="Share your genuine learning experience at Skilled.U Ujjain and craft a personalized review for Google Maps.">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="../assets/css/default-icons.css">
    <style>
        .scroll__top {
            width: 45px;
            height: 45px;
            line-height: 45px;
            text-align: center;
            position: fixed;
            bottom: -10%;
            right: 50px;
            font-size: 16px;
            border-radius: 4px;
            z-index: 99;
            color: #ffffff;
            cursor: pointer;
            background: #0b66c3;
            transition: 1s ease;
            border: none;
        }
        @media (max-width: 1199.98px) {
            .scroll__top { right: 25px; bottom: 25px; }
        }
        @media (max-width: 991.98px) {
            .scroll__top { right: 30px; }
        }
        @media (max-width: 767.98px) {
            .scroll__top { right: 15px; width: 45px; height: 45px; line-height: 45px; text-align: center; }
        }
        .scroll__top.open { bottom: 30px; }
        @media (max-width: 767.98px) {
            .scroll__top.open { bottom: 15px; }
        }
        .scroll__top::after {
            position: absolute;
            z-index: -1;
            content: "";
            top: 100%;
            left: 5%;
            height: 10px;
            width: 90%;
            opacity: 1;
            background: radial-gradient(ellipse at center, rgba(0, 0, 0, 0.25) 0%, rgba(0, 0, 0, 0) 80%);
        }
        .scroll__top:hover {
            background: #FFC224;
            color: #ffffff;
        }
    </style>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Local high-performance GSAP 3 with dual CDN fallback -->
    <script src="gsap.min.js" onerror="this.src='https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js'"></script>
</head>
<body>

<!-- Scroll-top -->
<button class="scroll__top scroll-to-target" data-target="html" aria-label="Scroll to top of page">
    <i class="tg-flaticon-arrowhead-up"></i>
</button>
<!-- Scroll-top-end-->

<a href="#mainContent" class="skip-to-content">Skip to content</a>

<!-- Atmospheric Ambient Floating Glow Mesh -->
<div class="ambient-glow-mesh" aria-hidden="true">
    <div class="ambient-orb orb-1"></div>
    <div class="ambient-orb orb-2"></div>
    <div class="ambient-orb orb-3"></div>
</div>

<!-- Canvas for Celebration Confetti -->
<canvas id="confettiCanvas" class="confetti-canvas"></canvas>

<div class="app-container">
    <!-- Brand Top Bar with Google Review Badge -->
    <header class="brand-top-bar" role="banner">
        <a href="https://skilledu.in" target="_blank" rel="noopener" class="brand-identity" title="Skilled.U Ujjain — Official Website">
            <img src="logo.png" alt="Skilled.U Logo" class="brand-logo-img" onerror="this.style.display='none'; document.getElementById('logoFallback').style.display='block';">
            <div id="logoFallback" class="brand-fallback" style="display: none;">
                Skilled<span>.U</span>
            </div>
        </a>
        <a href="<?= $googleSearchLink ?>" target="_blank" rel="noopener" class="google-header-pill" title="Verified 5.0 Rating • 64 Google reviews">
            <svg class="google-g-icon-sm" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true">
                <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.66-5.17 3.66-9.17z"/>
                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.26 21.36 7.33 24 12 24z"/>
                <path fill="#FBBC05" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.25C.45 8.18 0 9.99 0 12s.45 3.82 1.25 5.42l4.03-3.15z"/>
                <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.33 0 3.26 2.64 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98z"/>
            </svg>
            <span class="google-pill-title">Google Reviews</span>
            <span class="google-pill-stars">★ <?= $googleRating ?> (<?= $googleReviewCount ?>)</span>
        </a>
    </header>

    <!-- Main Card -->
    <main class="card" id="mainContent">
        <!-- Google Business Verified Card Header -->
        <div class="google-biz-banner">
            <div class="google-biz-left">
                <div class="google-g-avatar">
                    <svg viewBox="0 0 24 24" width="22" height="22">
                        <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.66-5.17 3.66-9.17z"/>
                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.26 21.36 7.33 24 12 24z"/>
                        <path fill="#FBBC05" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.25C.45 8.18 0 9.99 0 12s.45 3.82 1.25 5.42l4.03-3.15z"/>
                        <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.33 0 3.26 2.64 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98z"/>
                    </svg>
                </div>
                <div class="google-biz-meta">
                    <div class="google-biz-heading">
                        <span class="biz-name"><?= $businessName ?></span>
                        <svg class="google-verified-check" viewBox="0 0 24 24" width="16" height="16" fill="#1a73e8" title="Verified Google Business Profile">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                        </svg>
                    </div>
                    <a href="<?= $googleSearchLink ?>" target="_blank" rel="noopener" class="google-biz-rating-row" title="Read all <?= $googleReviewCount ?> reviews on Google">
                        <span class="rating-number"><?= $googleRating ?></span>
                        <div class="stars-gold-bar" aria-label="5 out of 5 stars">★★★★★</div>
                        <span class="reviews-count">(<?= $googleReviewCount ?> Google reviews)</span>
                        <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" class="reviews-ext-icon"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                    </a>
                </div>
            </div>
            <div class="google-map-pin-pill">
                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <span>Teen Batti, Ujjain</span>
            </div>
        </div>

        <!-- Card Header -->
        <div class="card-header">
            <div class="header-meta-row">
                <div class="header-category-pill">
                    <span class="pulse-dot"></span>
                    <span>Write a Google Review</span>
                </div>

                <!-- Language Selector -->
                <div class="tone-segmented-bar" role="radiogroup" aria-label="Review Language">
                    <button type="button" class="tone-segment-btn active" data-tone="hinglish" role="radio" aria-checked="true">Hinglish</button>
                    <button type="button" class="tone-segment-btn" data-tone="english" role="radio" aria-checked="false">English</button>
                </div>
            </div>

            <h1 class="card-title" id="pageTitle">Share Your Skilled.U Experience</h1>
            <p class="card-subtitle" id="pageSubtitle">A quick 3-step assistant to help you craft an authentic 5-star review for Google Maps.</p>
        </div>

        <!-- Progress HUD & Living Review Readiness Bar -->
        <div class="progress-hud" id="progressHud">
            <nav class="step-nav-bar" aria-label="Review steps">
                <button type="button" class="step-indicator active" data-page="1" id="stepIndicator1">
                    <span class="step-badge">1</span>
                    <div class="step-meta">
                        <span class="step-caption">Step 1</span>
                        <span class="step-name">Course</span>
                    </div>
                </button>
                <button type="button" class="step-indicator" data-page="2" id="stepIndicator2">
                    <span class="step-badge">2</span>
                    <div class="step-meta">
                        <span class="step-caption">Step 2</span>
                        <span class="step-name">Projects</span>
                    </div>
                </button>
                <button type="button" class="step-indicator" data-page="3" id="stepIndicator3">
                    <span class="step-badge">3</span>
                    <div class="step-meta">
                        <span class="step-caption">Step 3</span>
                        <span class="step-name">Rating</span>
                    </div>
                </button>
            </nav>

            <div class="progress-line-track" role="progressbar" aria-valuenow="33" aria-valuemin="0" aria-valuemax="100">
                <div class="progress-line-fill" id="progressFill" style="width: 33%;"></div>
            </div>

            <!-- Living Review Strength Indicator -->
            <div class="review-strength-pill" aria-live="polite">
                <span class="strength-label">Review Detail</span>
                <span class="strength-value" id="strengthValueText">
                    <span class="strength-bullet" id="strengthBullet"></span>
                    <span id="strengthTitle">Course selection pending</span>
                </span>
            </div>
        </div>

        <!-- Error Notification -->
        <div class="card-body">
            <div class="error-alert-banner" id="errorBanner" role="alert"></div>

            <!-- STEP 1: Course & Student Info -->
            <div class="wizard-page active" data-page="1" id="page1">
                <div class="question-group">
                    <!-- Name Question -->
                    <div class="question-card" id="block_name">
                        <div class="q-label-row">
                            <label for="q_name" class="q-title">What is your name?</label>
                            <span class="q-badge optional">Optional</span>
                        </div>
                        <div class="input-wrapper">
                            <input type="text" class="custom-input" id="q_name" placeholder="e.g. Aman Sharma" autocomplete="name">
                            <div class="input-focus-line"></div>
                        </div>
                    </div>

                    <!-- Course Selection Question -->
                    <div class="question-card" id="block_course">
                        <div class="q-label-row">
                            <label class="q-title">Which course did you complete at Skilled.U?</label>
                            <span class="q-badge required" id="courseRequiredBadge">Required</span>
                        </div>
                        
                        <div class="chips-grid multi-select" id="courseChips">
                            <?php foreach ($courses as $c): ?>
                                <button type="button" class="chip-btn" data-val="<?= htmlspecialchars($c) ?>">
                                    <svg class="chip-check" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                    <span><?= htmlspecialchars($c) ?></span>
                                    <?php if ($c === 'Computer + AI'): ?>
                                        <span class="chip-badge-camp">Summer Camp</span>
                                    <?php endif; ?>
                                </button>
                            <?php endforeach; ?>
                        </div>

                        <!-- Expandable Custom Course Input -->
                        <div>
                            <button type="button" class="toggle-custom-input-link" id="toggleCustomCourse">
                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                                <span>Other course not listed</span>
                            </button>
                            <div class="custom-input-collapse" id="customCourseCollapse">
                                <div class="input-wrapper">
                                    <input type="text" class="custom-input" id="q_course" placeholder="Type course name or customized batch...">
                                    <div class="input-focus-line"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- STEP 2: Trainers & Hands-on Projects -->
            <div class="wizard-page" data-page="2" id="page2">
                <div class="question-group">
                    <!-- Trainer Selection -->
                    <div class="question-card" id="block_trainers">
                        <div class="q-label-row">
                            <label class="q-title">Who taught or guided you at Skilled.U?</label>
                            <span class="q-badge optional">Optional</span>
                        </div>
                        
                        <div class="chips-grid multi-select" id="trainerChips">
                            <?php foreach ($trainers as $t): 
                                $words = explode(' ', trim($t));
                                $initials = strtoupper(substr($words[0] ?? '', 0, 1) . substr($words[1] ?? '', 0, 1));
                            ?>
                                <button type="button" class="chip-btn" data-val="<?= htmlspecialchars($t) ?>">
                                    <span class="trainer-initials"><?= $initials ?></span>
                                    <span><?= htmlspecialchars($t) ?></span>
                                </button>
                            <?php endforeach; ?>
                        </div>

                        <div>
                            <button type="button" class="toggle-custom-input-link" id="toggleCustomTrainer">
                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                                <span>Add another mentor name</span>
                            </button>
                            <div class="custom-input-collapse" id="customTrainerCollapse">
                                <div class="input-wrapper">
                                    <input type="text" class="custom-input" id="q_trainers" placeholder="Mentor name(s)...">
                                    <div class="input-focus-line"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Practical Projects (Aligned with Skilled.U Courses & Practical Focus) -->
                    <div class="question-card" id="block_projects">
                        <div class="q-label-row">
                            <label class="q-title">What practical projects or tools did you work on?</label>
                            <span class="q-badge optional">Optional</span>
                        </div>

                        <div class="chips-grid multi-select" id="projectChips">
                            <button type="button" class="chip-btn" data-val="Full-Stack MERN Web Application">
                                <svg class="chip-check" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                <span>Full-Stack Web App (MERN)</span>
                            </button>
                            <button type="button" class="chip-btn" data-val="Frontend React & Modern UI Projects">
                                <svg class="chip-check" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                <span>React &amp; Modern UI Projects</span>
                            </button>
                            <button type="button" class="chip-btn" data-val="Generative AI & LLM Tools Integration">
                                <svg class="chip-check" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                <span>GenAI &amp; AI Tools Projects</span>
                            </button>
                            <button type="button" class="chip-btn" data-val="Python Scripts & Machine Learning">
                                <svg class="chip-check" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                <span>Python &amp; ML Projects</span>
                            </button>
                            <button type="button" class="chip-btn" data-val="C / C++ Logic & Data Structures Programs">
                                <svg class="chip-check" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                <span>C / C++ &amp; DSA Programs</span>
                            </button>
                            <button type="button" class="chip-btn" data-val="Computer Basics & AI Summer Camp Projects">
                                <svg class="chip-check" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                <span>Computer + AI Camp Projects</span>
                            </button>
                            <button type="button" class="chip-btn" data-val="Live Business Website & Real-world Clones">
                                <svg class="chip-check" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                <span>Live Website / Clone Project</span>
                            </button>
                            <button type="button" class="chip-btn" data-val="Mobile Application Development">
                                <svg class="chip-check" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                <span>Mobile App Development</span>
                            </button>
                        </div>

                        <div>
                            <button type="button" class="toggle-custom-input-link" id="toggleCustomProjects">
                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                                <span>Specify specific project details</span>
                            </button>
                            <div class="custom-input-collapse" id="customProjectsCollapse">
                                <div class="input-wrapper">
                                    <input type="text" class="custom-input" id="q_projects" placeholder="e.g. E-commerce store, hospital system, portfolio...">
                                    <div class="input-focus-line"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Mentor Feedback: Practical & Project-Based Learning as #1 chip -->
                    <div class="question-card" id="block_trainer_feedback">
                        <div class="q-label-row">
                            <label class="q-title">How was the teaching and mentor support?</label>
                            <span class="q-badge optional">Optional</span>
                        </div>

                        <div class="chips-grid multi-select" id="trainerFeedbackChips">
                            <button type="button" class="chip-btn chip-highlight" data-val="Hands-on practical and project-based learning">
                                <svg class="chip-check" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                <span>Practical &amp; Project-Based Learning</span>
                            </button>
                            <button type="button" class="chip-btn" data-val="Taught concepts clearly from scratch">
                                <svg class="chip-check" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                <span>Taught clearly from scratch</span>
                            </button>
                            <button type="button" class="chip-btn" data-val="Patient 1-on-1 personal doubt solving">
                                <svg class="chip-check" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                <span>1-on-1 personal doubt solving</span>
                            </button>
                            <button type="button" class="chip-btn" data-val="Real-time live coding & debugging guidance">
                                <svg class="chip-check" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                <span>Live coding guidance</span>
                            </button>
                            <button type="button" class="chip-btn" data-val="Helpful code reviews & debugging">
                                <svg class="chip-check" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                <span>Debugging &amp; code reviews</span>
                            </button>
                            <button type="button" class="chip-btn" data-val="Supportive, approachable and motivating atmosphere">
                                <svg class="chip-check" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                <span>Supportive atmosphere</span>
                            </button>
                        </div>

                        <input type="hidden" id="q_trainer_feedback" value="">
                    </div>
                </div>
            </div>

            <!-- STEP 3: Outcomes & Living Star Rating -->
            <div class="wizard-page" data-page="3" id="page3">
                <div class="question-group">
                    <!-- Personalized Technical & Career Outcomes -->
                    <div class="question-card" id="block_impact">
                        <div class="q-label-row">
                            <label class="q-title">How did Skilled.U help your growth?</label>
                            <span class="q-badge optional">Optional</span>
                        </div>

                        <div class="chips-grid multi-select" id="impactChips">
                            <button type="button" class="chip-btn" data-val="Gained strong coding confidence & practical problem-solving">
                                <svg class="chip-check" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                <span>Gained practical coding confidence</span>
                            </button>
                            <button type="button" class="chip-btn" data-val="Built a solid live project portfolio to showcase skills">
                                <svg class="chip-check" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                <span>Built live project portfolio</span>
                            </button>
                            <button type="button" class="chip-btn" data-val="Prepared for technical IT job interviews and placement">
                                <svg class="chip-check" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                <span>IT job &amp; interview ready</span>
                            </button>
                            <button type="button" class="chip-btn" data-val="Learned modern industry tools and latest AI workflows">
                                <svg class="chip-check" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                <span>Modern industry &amp; AI tools</span>
                            </button>
                            <button type="button" class="chip-btn" data-val="Went from complete beginner to building software independently">
                                <svg class="chip-check" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                <span>Beginner to independent coder</span>
                            </button>
                            <button type="button" class="chip-btn" data-val="College lab practicals, coding exams & projects became easy">
                                <svg class="chip-check" viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                <span>College practicals &amp; exams made easy</span>
                            </button>
                        </div>

                        <input type="hidden" id="q_impact" value="">
                        <input type="hidden" id="q_favorite" value="">
                    </div>

                    <!-- Living Google Star Rating Component -->
                    <div class="question-card" id="block_recommend">
                        <div class="q-label-row">
                            <label class="q-title">Your Overall Rating for Skilled.U</label>
                            <span class="q-badge required">Required</span>
                        </div>

                        <div class="star-rating-box">
                            <div class="star-interactive-row" id="starContainer" role="radiogroup" aria-label="Overall Star Rating">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <button type="button" class="star-touch-btn active" data-val="<?= $i ?>" role="radio" aria-checked="<?= $i === 5 ? 'true' : 'false' ?>" aria-label="<?= $i ?> stars">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                                        </svg>
                                    </button>
                                <?php endfor; ?>
                            </div>
                            <div class="star-sentiment-caption" id="starSentimentCaption" aria-live="polite">
                                5 Stars — Outstanding learning experience &amp; mentor guidance
                            </div>
                        </div>

                        <div style="margin-top: 8px;">
                            <div class="input-wrapper">
                                <input type="text" class="custom-input" id="q_recommend" placeholder="Any final thoughts or honest words for the institute (optional)...">
                                <div class="input-focus-line"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Wizard Navigation Row -->
            <div class="wizard-nav-row" id="wizardNavRow">
                <button type="button" class="btn btn-secondary" id="btnBack" style="display: none;">
                    &larr; Back
                </button>
                <div style="margin-left: auto; display: flex; align-items: center; gap: 12px;">
                    <button type="button" class="btn btn-primary" id="btnNext">
                        Next: Projects &amp; Mentors &rarr;
                    </button>
                </div>
            </div>

            <button type="button" class="btn-quick-skip" id="btnQuickSkip" style="display: none;">
                Skip ahead and generate Google review now
            </button>

            <!-- Reassuring Generation State -->
            <div class="generation-state-box" id="generationStateBox">
                <div class="living-pulse-ring">
                    <div class="spinner-arc"></div>
                </div>
                <div>
                    <h2 class="gen-title" id="genTitle">Writing your Google review...</h2>
                    <p class="gen-subtitle" id="genSubtitle">Synthesizing your project notes and mentor feedback into a natural review draft.</p>
                </div>
            </div>

            <!-- STEP 4: Google Review Preview & Copy Flow -->
            <div class="review-preview-screen" id="previewScreen">
                <!-- Google Dialog Header -->
                <div class="google-dialog-header">
                    <div class="google-dialog-user">
                        <div class="google-user-avatar" id="googleUserAvatar">
                            <svg viewBox="0 0 24 24" width="22" height="22" fill="#5f6368"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                        </div>
                        <div class="google-user-meta">
                            <div class="google-user-name" id="previewUserName">Aman Sharma</div>
                            <div class="google-post-privacy">
                                <svg viewBox="0 0 24 24" width="12" height="12" fill="#5f6368"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>
                                <span>Posting publicly across Google Reviews</span>
                            </div>
                        </div>
                    </div>

                    <div class="preview-actions-right">
                        <span class="word-count-badge" id="wordCountBadge">0 words</span>
                        <!-- Secondary Language Switcher in Preview -->
                        <div class="tone-segmented-bar" role="radiogroup" aria-label="Switch Language in Preview">
                            <button type="button" class="tone-segment-btn preview-tone-btn active" data-tone="hinglish">Hinglish</button>
                            <button type="button" class="tone-segment-btn preview-tone-btn" data-tone="english">English</button>
                        </div>
                    </div>
                </div>

                <!-- Google Stars Bar -->
                <div class="google-stars-preview" id="previewStarsRow">
                    <span class="star-gold">★</span><span class="star-gold">★</span><span class="star-gold">★</span><span class="star-gold">★</span><span class="star-gold">★</span>
                </div>

                <!-- Review Text Box -->
                <div class="review-editor-box">
                    <textarea class="review-text-input" id="reviewOutputText" rows="5" aria-label="Generated Review Content"></textarea>
                    
                    <div class="inline-loading-overlay" id="inlineLoadingOverlay">
                        <div class="mini-spinner"></div>
                        <span id="inlineLoadingText">Switching language...</span>
                    </div>

                    <div class="editor-footer-hint">
                        ✏️ Feel free to edit or personalize any line before posting to Google.
                    </div>
                </div>

                <!-- Copied Success Toast -->
                <div class="copied-notification-banner" id="copiedBanner" role="status">
                    <div class="copied-banner-inner">
                        <div class="copied-icon-check">✓</div>
                        <div class="copied-text-wrap">
                            <strong>Review Copied!</strong>
                            <span>Opening Google Maps review box... Simply press <strong>Ctrl+V</strong> (or tap Paste) and click <strong>Post</strong>.</span>
                        </div>
                    </div>
                </div>

                <!-- Review Actions -->
                <div class="review-actions-wrap">
                    <button type="button" class="btn btn-google-primary" id="btnCopyAndSubmit">
                        <svg class="google-g-icon" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.66-5.17 3.66-9.17z"/>
                            <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.26 21.36 7.33 24 12 24z"/>
                            <path fill="#FBBC05" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.25C.45 8.18 0 9.99 0 12s.45 3.82 1.25 5.42l4.03-3.15z"/>
                            <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.33 0 3.26 2.64 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98z"/>
                        </svg>
                        <span id="copyButtonText">Copy Review &amp; Post on Google Maps</span>
                    </button>

                    <div class="secondary-action-row">
                        <button type="button" class="btn btn-secondary" id="btnRegenerate">
                            <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6M2.5 22v-6h6M2 11.5a10 10 0 0 1 18.8-4.3M22 12.5a10 10 0 0 1-18.8 4.2"/></svg>
                            <span>Regenerate Draft</span>
                        </button>
                        <button type="button" class="btn btn-secondary" id="btnEditAnswers">
                            <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                            <span>Modify Answers</span>
                        </button>
                    </div>

                    <div class="google-instructions-card">
                        <div class="instruction-item">
                            <span class="instruction-badge">1</span>
                            <span>Clicking the blue button copies this review to your clipboard and opens Google Maps.</span>
                        </div>
                        <div class="instruction-item">
                            <span class="instruction-badge">2</span>
                            <span>Paste (Ctrl+V) into the review field, choose 5 stars, and click <strong>Post</strong>!</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card Footer -->
        <footer class="card-footer" role="contentinfo">
            <span>&copy; <?= date('Y') ?> <?= $businessName ?> &bull; Teen Batti Chauraha, Ujjain</span>
            <a href="https://skilledu.in" target="_blank" rel="noopener">skilledu.in</a>
        </footer>
    </main>
</div>

<script>
const GOOGLE_REVIEW_LINK = <?= json_encode($config['google_review_link']) ?>;

// Reduced Motion Detection
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// State
let currentPage = 1;
const totalPages = 3;
let selectedTone = 'hinglish';
let selectedRating = 5;
let variationCounter = 1;
const reviewCache = {};

// Elements
const pageTitle = document.getElementById('pageTitle');
const pageSubtitle = document.getElementById('pageSubtitle');
const progressFill = document.getElementById('progressFill');
const progressHud = document.getElementById('progressHud');
const strengthTitle = document.getElementById('strengthTitle');
const strengthBullet = document.getElementById('strengthBullet');
const errorBanner = document.getElementById('errorBanner');
const btnNext = document.getElementById('btnNext');
const btnBack = document.getElementById('btnBack');
const btnQuickSkip = document.getElementById('btnQuickSkip');
const wizardNavRow = document.getElementById('wizardNavRow');
const generationStateBox = document.getElementById('generationStateBox');
const genTitle = document.getElementById('genTitle');
const genSubtitle = document.getElementById('genSubtitle');
const previewScreen = document.getElementById('previewScreen');
const reviewOutputText = document.getElementById('reviewOutputText');
const wordCountBadge = document.getElementById('wordCountBadge');
const copiedBanner = document.getElementById('copiedBanner');
const inlineLoadingOverlay = document.getElementById('inlineLoadingOverlay');
const inlineLoadingText = document.getElementById('inlineLoadingText');
const starSentimentCaption = document.getElementById('starSentimentCaption');
const previewUserName = document.getElementById('previewUserName');
const googleUserAvatar = document.getElementById('googleUserAvatar');
const previewStarsRow = document.getElementById('previewStarsRow');
const courseRequiredBadge = document.getElementById('courseRequiredBadge');
const btnCopyAndSubmit = document.getElementById('btnCopyAndSubmit');
const copyButtonText = document.getElementById('copyButtonText');

const ratingSentimentMap = {
    5: '5 Stars — Outstanding learning experience & mentor guidance',
    4: '4 Stars — Very good coding foundation & hands-on practice',
    3: '3 Stars — Good experience with room for more practice',
    2: '2 Stars — Mixed experience, needs improvement',
    1: '1 Star — Unsatisfactory experience'
};

// --------------------------------------------------------------------------
// GSAP CINEMATIC INITIAL ENTRANCE
// --------------------------------------------------------------------------
function playCinematicEntrance() {
    if (typeof gsap === 'undefined' || prefersReducedMotion) return;

    const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

    tl.from('.brand-top-bar', {
        y: -18,
        opacity: 0,
        duration: 0.65
    })
    .from('.google-biz-banner', {
        y: 12,
        opacity: 0,
        duration: 0.5
    }, '-=0.35')
    .from('.card-header > *', {
        y: 14,
        opacity: 0,
        stagger: 0.08,
        duration: 0.45
    }, '-=0.3')
    .from('.step-nav-bar .step-indicator', {
        scale: 0.9,
        opacity: 0,
        stagger: 0.08,
        duration: 0.45,
        ease: 'back.out(1.5)'
    }, '-=0.25')
    .from('.progress-line-track, .review-strength-pill', {
        opacity: 0,
        y: 10,
        duration: 0.35
    }, '-=0.2')
    .from('#page1 .question-card', {
        y: 22,
        opacity: 0,
        stagger: 0.12,
        duration: 0.55
    }, '-=0.15')
    .from('#courseChips .chip-btn', {
        scale: 0.88,
        opacity: 0,
        stagger: 0.035,
        duration: 0.35,
        ease: 'back.out(1.4)'
    }, '-=0.35')
    .from('#wizardNavRow', {
        opacity: 0,
        y: 10,
        duration: 0.35
    }, '-=0.2');
}

// --------------------------------------------------------------------------
// SMOOTH COLLAPSIBLE CUSTOM INPUTS
// --------------------------------------------------------------------------
function setupCollapsible(btnId, collapseId, inputId) {
    const btn = document.getElementById(btnId);
    const collapse = document.getElementById(collapseId);
    const input = document.getElementById(inputId);
    if (!btn || !collapse) return;

    btn.addEventListener('click', () => {
        const isOpen = collapse.classList.contains('open');

        if (isOpen) {
            collapse.classList.remove('open');
            btn.classList.remove('open');
            if (typeof gsap !== 'undefined' && !prefersReducedMotion) {
                gsap.to(collapse, { height: 0, opacity: 0, duration: 0.25, ease: 'power2.in' });
            }
        } else {
            collapse.classList.add('open');
            btn.classList.add('open');
            if (typeof gsap !== 'undefined' && !prefersReducedMotion) {
                gsap.fromTo(collapse, { height: 0, opacity: 0 }, { height: 'auto', opacity: 1, duration: 0.35, ease: 'power2.out' });
            }
            if (input) setTimeout(() => input.focus(), 150);
        }
    });
}
setupCollapsible('toggleCustomCourse', 'customCourseCollapse', 'q_course');
setupCollapsible('toggleCustomTrainer', 'customTrainerCollapse', 'q_trainers');
setupCollapsible('toggleCustomProjects', 'customProjectsCollapse', 'q_projects');

// Tone Segmented Control
function setTone(tone) {
    selectedTone = tone;
    document.querySelectorAll('.tone-segment-btn').forEach(btn => {
        const active = btn.dataset.tone === tone;
        btn.classList.toggle('active', active);
        btn.setAttribute('aria-checked', active ? 'true' : 'false');
    });
}

document.querySelectorAll('.tone-segment-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const newTone = btn.dataset.tone;
        if (newTone === selectedTone && previewScreen.style.display === 'block' && reviewOutputText.value.trim()) {
            return;
        }
        setTone(newTone);

        if (previewScreen.style.display === 'block') {
            if (reviewCache[newTone]) {
                reviewOutputText.value = reviewCache[newTone];
                updateWordCount();
                reviewOutputText.style.height = 'auto';
                reviewOutputText.style.height = Math.max(150, reviewOutputText.scrollHeight + 4) + 'px';
            } else {
                generateReview(true);
            }
        }
    });
});

// Living Review Strength Calculation
function updateReviewStrength() {
    let score = 0;
    const course = document.getElementById('q_course').value.trim();
    const trainers = document.getElementById('q_trainers').value.trim();
    const projects = document.getElementById('q_projects').value.trim();
    const mentorFeedback = document.getElementById('q_trainer_feedback').value.trim();
    const impact = document.getElementById('q_impact').value.trim();

    if (course) score += 2;
    if (trainers) score += 2;
    if (projects) score += 2;
    if (mentorFeedback) score += 1;
    if (impact) score += 1;

    // Update Required Badge on Course
    if (courseRequiredBadge) {
        if (course) {
            courseRequiredBadge.textContent = 'Selected ✓';
            courseRequiredBadge.className = 'q-badge valid';
        } else {
            courseRequiredBadge.textContent = 'Required';
            courseRequiredBadge.className = 'q-badge required';
        }
    }

    let titleText = '';
    let bulletColor = '';

    if (score === 0) {
        titleText = 'Course selection pending';
        bulletColor = '#94a3b8';
    } else if (score <= 2) {
        titleText = 'Basic details provided';
        bulletColor = '#d97706';
    } else if (score <= 5) {
        titleText = 'Good context • Mentors & Projects included';
        bulletColor = '#1a73e8';
    } else {
        titleText = 'Comprehensive & Personal • Ready for authentic review';
        bulletColor = '#137333';
    }

    strengthTitle.textContent = titleText;
    strengthBullet.style.backgroundColor = bulletColor;

    if (typeof gsap !== 'undefined' && !prefersReducedMotion) {
        gsap.fromTo(strengthBullet, { scale: 1.4 }, { scale: 1, duration: 0.35, ease: 'back.out(2)' });
    }
}

// --------------------------------------------------------------------------
// CHIPS CLICK HANDLING & TACTILE RIPPLE
// --------------------------------------------------------------------------
document.querySelectorAll('.question-card').forEach(card => {
    const hiddenOrTextInput = card.querySelector('.custom-input') || card.querySelector('input[type="hidden"]');
    const isMulti = card.querySelector('.chips-grid.multi-select') !== null;

    card.querySelectorAll('.chip-btn').forEach(chip => {
        chip.addEventListener('click', (e) => {
            const val = chip.dataset.val;

            // Multi vs Single Select
            if (isMulti) {
                chip.classList.toggle('selected');
                const selected = [];
                card.querySelectorAll('.chip-btn.selected').forEach(c => selected.push(c.dataset.val));
                if (hiddenOrTextInput) {
                    hiddenOrTextInput.value = selected.join(', ');
                }
            } else {
                const wasSelected = chip.classList.contains('selected');
                card.querySelectorAll('.chip-btn').forEach(c => c.classList.remove('selected'));
                if (!wasSelected) {
                    chip.classList.add('selected');
                    if (hiddenOrTextInput) hiddenOrTextInput.value = val;
                } else {
                    if (hiddenOrTextInput) hiddenOrTextInput.value = '';
                }
            }

            // Tactile Spring Bounce via GSAP
            if (typeof gsap !== 'undefined' && !prefersReducedMotion) {
                gsap.fromTo(chip,
                    { scale: 0.94 },
                    { scale: 1, duration: 0.3, ease: 'back.out(2)' }
                );
            }

            updateReviewStrength();
        });
    });

    if (hiddenOrTextInput && hiddenOrTextInput.type === 'text') {
        hiddenOrTextInput.addEventListener('input', updateReviewStrength);
        hiddenOrTextInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                handleNext();
            }
        });
    }
});

// --------------------------------------------------------------------------
// LIVING STAR RATING COMPONENT WITH SPARKLE PHYSICS
// --------------------------------------------------------------------------
function setRating(val) {
    selectedRating = val;
    document.querySelectorAll('.star-touch-btn').forEach(star => {
        const starVal = parseInt(star.dataset.val);
        const isActive = starVal <= selectedRating;
        star.classList.toggle('active', isActive);
        star.setAttribute('aria-checked', starVal === selectedRating ? 'true' : 'false');
    });

    if (starSentimentCaption && ratingSentimentMap[selectedRating]) {
        starSentimentCaption.textContent = ratingSentimentMap[selectedRating];
        if (typeof gsap !== 'undefined' && !prefersReducedMotion) {
            gsap.fromTo(starSentimentCaption, { opacity: 0, y: 5 }, { opacity: 1, y: 0, duration: 0.25 });
        }
    }
}

document.querySelectorAll('.star-touch-btn').forEach(star => {
    star.addEventListener('click', () => {
        const val = parseInt(star.dataset.val);
        setRating(val);

        if (typeof gsap !== 'undefined' && !prefersReducedMotion) {
            // Wave animation across active stars
            const activeStars = Array.from(document.querySelectorAll('.star-touch-btn'))
                .filter(s => parseInt(s.dataset.val) <= val);
            gsap.fromTo(activeStars,
                { scale: 1.35, rotate: -8 },
                { scale: 1, rotate: 0, duration: 0.45, stagger: 0.05, ease: 'back.out(2.5)' }
            );
        }
    });

    star.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            setRating(parseInt(star.dataset.val));
        }
    });

    // Hover wave
    star.addEventListener('mouseenter', () => {
        const hoverVal = parseInt(star.dataset.val);
        document.querySelectorAll('.star-touch-btn').forEach(s => {
            s.classList.toggle('hover-active', parseInt(s.dataset.val) <= hoverVal);
        });
    });

    star.addEventListener('mouseleave', () => {
        document.querySelectorAll('.star-touch-btn').forEach(s => s.classList.remove('hover-active'));
    });
});
setRating(5);

// --------------------------------------------------------------------------
// STEP NAVIGATION WITH DIRECTION-AWARE TRANSITIONS
// --------------------------------------------------------------------------
function updateStepUI(direction = 'next') {
    errorBanner.style.display = 'none';

    const prevPageEl = document.querySelector('.wizard-page.active');
    const nextPageEl = document.querySelector(`.wizard-page[data-page="${currentPage}"]`);

    // Progress Bar Animation
    const progressMap = { 1: 33, 2: 66, 3: 100 };
    const targetWidth = progressMap[currentPage] || 33;
    if (typeof gsap !== 'undefined' && !prefersReducedMotion) {
        gsap.to(progressFill, { width: targetWidth + '%', duration: 0.45, ease: 'power2.out' });
    } else {
        progressFill.style.width = targetWidth + '%';
    }

    // Step Indicators
    document.querySelectorAll('.step-indicator').forEach(ind => {
        const pageNum = parseInt(ind.dataset.page);
        ind.classList.toggle('active', pageNum === currentPage);
        ind.classList.toggle('completed', pageNum < currentPage);
    });

    // Buttons visibility & labels
    btnBack.style.display = currentPage > 1 ? 'inline-flex' : 'none';

    if (currentPage === 1) {
        btnNext.innerHTML = 'Next: Projects &amp; Mentors &rarr;';
        btnQuickSkip.style.display = 'none';
    } else if (currentPage === 2) {
        btnNext.innerHTML = 'Next: Outcomes &amp; Rating &rarr;';
        btnQuickSkip.style.display = 'block';
    } else if (currentPage === 3) {
        btnNext.innerHTML = 'Generate Google Review &rarr;';
        btnQuickSkip.style.display = 'none';
    }

    // Directional transition with GSAP
    if (typeof gsap !== 'undefined' && !prefersReducedMotion && prevPageEl && prevPageEl !== nextPageEl) {
        const xOut = direction === 'next' ? -25 : 25;
        const xIn = direction === 'next' ? 30 : -30;

        gsap.to(prevPageEl, {
            x: xOut,
            opacity: 0,
            duration: 0.2,
            ease: 'power2.in',
            onComplete: () => {
                prevPageEl.classList.remove('active');
                prevPageEl.style.transform = '';
                nextPageEl.classList.add('active');

                // Incoming staggered reveal
                gsap.fromTo(nextPageEl.querySelectorAll('.question-card'),
                    { x: xIn, opacity: 0 },
                    { x: 0, opacity: 1, duration: 0.45, stagger: 0.09, ease: 'power3.out' }
                );

                gsap.fromTo(nextPageEl.querySelectorAll('.chip-btn'),
                    { scale: 0.9, opacity: 0 },
                    { scale: 1, opacity: 1, duration: 0.35, stagger: 0.025, ease: 'back.out(1.4)', delay: 0.1 }
                );
            }
        });
    } else {
        document.querySelectorAll('.wizard-page').forEach(p => p.classList.remove('active'));
        if (nextPageEl) nextPageEl.classList.add('active');
    }

    document.getElementById('mainContent').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function handleNext() {
    errorBanner.style.display = 'none';

    // Page 1 validation: require course
    if (currentPage === 1) {
        const course = document.getElementById('q_course').value.trim();
        if (!course) {
            errorBanner.textContent = 'Please select or type your completed course at Skilled.U to continue.';
            errorBanner.style.display = 'block';

            // Card Shake Validation Effect
            const courseCard = document.getElementById('block_course');
            if (typeof gsap !== 'undefined' && !prefersReducedMotion) {
                gsap.timeline()
                    .to(courseCard, { x: -10, duration: 0.06 })
                    .to(courseCard, { x: 10, duration: 0.06 })
                    .to(courseCard, { x: -6, duration: 0.06 })
                    .to(courseCard, { x: 6, duration: 0.06 })
                    .to(courseCard, { x: 0, duration: 0.06 });
                gsap.fromTo(errorBanner, { y: -10, opacity: 0 }, { y: 0, opacity: 1, duration: 0.3, ease: 'back.out(1.5)' });
            } else {
                courseCard.classList.add('shake-card');
                setTimeout(() => courseCard.classList.remove('shake-card'), 500);
            }
            return;
        }
    }

    if (currentPage < totalPages) {
        currentPage++;
        updateStepUI('next');
    } else {
        generateReview();
    }
}

btnNext.addEventListener('click', handleNext);

btnBack.addEventListener('click', () => {
    if (currentPage > 1) {
        currentPage--;
        updateStepUI('prev');
    }
});

btnQuickSkip.addEventListener('click', () => {
    generateReview();
});

// Step indicators click
document.querySelectorAll('.step-indicator').forEach(ind => {
    ind.addEventListener('click', () => {
        const targetPage = parseInt(ind.dataset.page);
        if (targetPage < currentPage) {
            currentPage = targetPage;
            updateStepUI('prev');
        } else if (targetPage > currentPage) {
            handleNext();
        }
    });
});

// Word Count
function updateWordCount() {
    const text = reviewOutputText.value.trim();
    const count = text ? text.split(/\s+/).length : 0;
    wordCountBadge.textContent = `${count} words`;

    if (count >= 35 && count <= 110) {
        wordCountBadge.style.background = '#e6f4ea';
        wordCountBadge.style.color = '#137333';
        wordCountBadge.style.borderColor = '#ceead6';
    } else {
        wordCountBadge.style.background = '#f1f3f4';
        wordCountBadge.style.color = '#5f6368';
        wordCountBadge.style.borderColor = '#dadce0';
    }
}
reviewOutputText.addEventListener('input', updateWordCount);

// Gather Form Data
function getFormData() {
    return {
        name: document.getElementById('q_name') ? document.getElementById('q_name').value.trim() : '',
        course: document.getElementById('q_course') ? document.getElementById('q_course').value.trim() : '',
        trainers: document.getElementById('q_trainers') ? document.getElementById('q_trainers').value.trim() : '',
        trainer_feedback: document.getElementById('q_trainer_feedback') ? document.getElementById('q_trainer_feedback').value.trim() : '',
        projects: document.getElementById('q_projects') ? document.getElementById('q_projects').value.trim() : '',
        impact: document.getElementById('q_impact') ? document.getElementById('q_impact').value.trim() : '',
        favorite: document.getElementById('q_favorite') ? document.getElementById('q_favorite').value.trim() : '',
        recommend: document.getElementById('q_recommend') ? document.getElementById('q_recommend').value.trim() : '',
        rating: selectedRating,
        tone: selectedTone,
        variation: variationCounter
    };
}

// --------------------------------------------------------------------------
// CELEBRATION CONFETTI ENGINE (Physics-Grounded Celebration Burst)
// --------------------------------------------------------------------------
function triggerConfetti() {
    if (prefersReducedMotion) return;
    const canvas = document.getElementById('confettiCanvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;

    const colors = ['#4285F4', '#EA4335', '#FBBC05', '#34A853', '#0b66c3', '#ff6d00'];
    const confettiCount = 65;
    const confettis = [];

    for (let i = 0; i < confettiCount; i++) {
        confettis.push({
            x: Math.random() * canvas.width,
            y: Math.random() * -canvas.height * 0.35,
            w: Math.random() * 10 + 6,
            h: Math.random() * 8 + 4,
            color: colors[Math.floor(Math.random() * colors.length)],
            speedY: Math.random() * 4.5 + 2.5,
            speedX: (Math.random() - 0.5) * 3,
            rotation: Math.random() * 360,
            rotationSpeed: (Math.random() - 0.5) * 10
        });
    }

    let frame = 0;
    function render() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        let alive = false;
        confettis.forEach(c => {
            c.y += c.speedY;
            c.x += c.speedX;
            c.rotation += c.rotationSpeed;
            if (c.y < canvas.height) alive = true;

            ctx.save();
            ctx.translate(c.x, c.y);
            ctx.rotate((c.rotation * Math.PI) / 180);
            ctx.fillStyle = c.color;
            ctx.fillRect(-c.w / 2, -c.h / 2, c.w, c.h);
            ctx.restore();
        });

        frame++;
        if (alive && frame < 190) {
            requestAnimationFrame(render);
        } else {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
        }
    }
    render();
}

// --------------------------------------------------------------------------
// REVIEW GENERATION WITH ANIMATED STATES
// --------------------------------------------------------------------------
async function generateReview(inline = false) {
    errorBanner.style.display = 'none';

    if (inline) {
        inlineLoadingText.textContent = selectedTone === 'english' ? 'Translating to English...' : 'Translating to Hinglish...';
        inlineLoadingOverlay.style.display = 'flex';
        reviewOutputText.style.opacity = '0.35';
    } else {
        document.querySelectorAll('.wizard-page').forEach(p => p.classList.remove('active'));
        wizardNavRow.style.display = 'none';
        btnQuickSkip.style.display = 'none';
        progressHud.style.display = 'none';
        previewScreen.style.display = 'none';
        generationStateBox.style.display = 'flex';

        if (typeof gsap !== 'undefined' && !prefersReducedMotion) {
            gsap.fromTo(generationStateBox, { opacity: 0, scale: 0.95 }, { opacity: 1, scale: 1, duration: 0.4 });
        }

        genTitle.textContent = 'Writing your Google review...';
        genSubtitle.textContent = 'Synthesizing your project notes and mentor feedback into a natural review draft.';

        setTimeout(() => {
            if (generationStateBox.style.display === 'flex') {
                if (typeof gsap !== 'undefined' && !prefersReducedMotion) {
                    gsap.fromTo([genTitle, genSubtitle], { opacity: 0, y: 6 }, { opacity: 1, y: 0, duration: 0.35 });
                }
                genTitle.textContent = 'Polishing conversational tone...';
                genSubtitle.textContent = selectedTone === 'english' ? 'Crafting crisp, natural English review.' : 'Styling authentic, conversational Hinglish tone.';
            }
        }, 1400);
    }

    const payload = getFormData();

    try {
        const res = await fetch('generate.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });

        const data = await res.json();
        if (!data.ok) {
            throw new Error(data.error || 'Failed to generate review. Please try again.');
        }

        reviewCache[selectedTone] = data.review;
        reviewOutputText.value = data.review;
        updateWordCount();
        reviewOutputText.style.height = 'auto';
        reviewOutputText.style.height = Math.max(150, reviewOutputText.scrollHeight + 4) + 'px';

        // Update preview student profile & stars
        const studentName = payload.name;
        if (previewUserName) {
            previewUserName.textContent = studentName ? studentName : 'Skilled.U Student';
        }
        if (googleUserAvatar) {
            if (studentName) {
                googleUserAvatar.innerHTML = `<span style="font-weight:700;">${studentName.charAt(0).toUpperCase()}</span>`;
            } else {
                googleUserAvatar.innerHTML = '<svg viewBox="0 0 24 24" width="22" height="22" fill="#5f6368"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>';
            }
        }
        if (previewStarsRow) {
            let starsHtml = '';
            for (let s = 1; s <= 5; s++) {
                starsHtml += `<span class="${s <= selectedRating ? 'star-gold' : 'star-gray'}">★</span>`;
            }
            previewStarsRow.innerHTML = starsHtml;
        }

        if (inline) {
            inlineLoadingOverlay.style.display = 'none';
            reviewOutputText.style.opacity = '1';
        } else {
            generationStateBox.style.display = 'none';
            previewScreen.style.display = 'block';
            copiedBanner.style.display = 'none';
            pageTitle.textContent = 'Your Google Review is Ready!';
            pageSubtitle.textContent = 'Personal, student-grounded and ready to post on Google Maps.';

            // Staggered Reveal of Review Preview Elements
            if (typeof gsap !== 'undefined' && !prefersReducedMotion) {
                gsap.fromTo('.google-dialog-header', { y: 15, opacity: 0 }, { y: 0, opacity: 1, duration: 0.45 });
                gsap.fromTo('#previewStarsRow span',
                    { scale: 0, opacity: 0, rotate: -35 },
                    { scale: 1, opacity: 1, rotate: 0, stagger: 0.08, duration: 0.4, ease: 'back.out(2)' }
                );
                gsap.fromTo('.review-editor-box', { y: 20, opacity: 0 }, { y: 0, opacity: 1, duration: 0.5, delay: 0.15, ease: 'power3.out' });
                gsap.fromTo('.review-actions-wrap > *', { y: 15, opacity: 0 }, { y: 0, opacity: 1, stagger: 0.1, duration: 0.45, delay: 0.25, ease: 'power3.out' });
            }

            triggerConfetti();
        }
    } catch (err) {
        if (inline) {
            inlineLoadingOverlay.style.display = 'none';
            reviewOutputText.style.opacity = '1';
        } else {
            generationStateBox.style.display = 'none';
            document.querySelector(`.wizard-page[data-page="${currentPage}"]`).classList.add('active');
            wizardNavRow.style.display = 'flex';
            progressHud.style.display = 'flex';
        }
        errorBanner.textContent = err.message || 'Unable to connect to the review server. Please verify the server is running.';
        errorBanner.style.display = 'block';
    }
}

// Regenerate
document.getElementById('btnRegenerate').addEventListener('click', () => {
    variationCounter++;
    delete reviewCache[selectedTone];
    generateReview(true);
});

// Modify Answers
document.getElementById('btnEditAnswers').addEventListener('click', () => {
    for (const k in reviewCache) delete reviewCache[k];
    previewScreen.style.display = 'none';
    progressHud.style.display = 'flex';
    wizardNavRow.style.display = 'flex';
    pageTitle.textContent = 'Share Your Skilled.U Experience';
    pageSubtitle.textContent = 'A quick 3-step assistant to help you craft an authentic 5-star review for Google Maps.';
    currentPage = 1;
    updateStepUI('prev');
});

// Copy & Submit to Google
btnCopyAndSubmit.addEventListener('click', async () => {
    const text = reviewOutputText.value.trim();

    try {
        await navigator.clipboard.writeText(text);
        copiedBanner.style.display = 'block';
    } catch (e) {
        reviewOutputText.select();
        document.execCommand('copy');
        copiedBanner.style.display = 'block';
    }

    // Button animated success state
    copyButtonText.textContent = 'Review Copied! Opening Google Maps...';
    btnCopyAndSubmit.style.background = '#137333';

    if (typeof gsap !== 'undefined' && !prefersReducedMotion) {
        gsap.fromTo(copiedBanner, { y: -12, opacity: 0 }, { y: 0, opacity: 1, duration: 0.35, ease: 'back.out(1.5)' });
        gsap.fromTo(btnCopyAndSubmit, { scale: 0.97 }, { scale: 1, duration: 0.3, ease: 'back.out(2)' });
    }

    setTimeout(() => {
        const win = window.open(GOOGLE_REVIEW_LINK, '_blank');
        if (!win) {
            window.location.href = GOOGLE_REVIEW_LINK;
        }
    }, 600);
});

// --------------------------------------------------------------------------
// INITIALIZE
// --------------------------------------------------------------------------
document.addEventListener('DOMContentLoaded', () => {
    updateReviewStrength();
    playCinematicEntrance();

    const scrollTopBtn = document.querySelector('.scroll-to-target');
    if (scrollTopBtn) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 250) {
                scrollTopBtn.classList.add('open');
            } else {
                scrollTopBtn.classList.remove('open');
            }
        }, { passive: true });
        scrollTopBtn.addEventListener('click', (e) => {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
});
</script>

</body>
</html>
