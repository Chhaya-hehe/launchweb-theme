<?php
date_default_timezone_set("Asia/Kolkata");

$brandName = get_bloginfo('name') ?: "LaunchWeb";
$currentYear = date("Y");
$serverTime = date("h:i A");

// Home page ki exact ID (Settings > Reading se, ya fallback 11)
$homePageId = get_option('page_on_front') ?: 11;

// ACF fields fetch karna (agar field khali ho toh default text dikhega)
$heroHeadline = function_exists('get_field') && get_field('hero_headline', $homePageId)
    ? get_field('hero_headline', $homePageId)
    : 'We build <span class="highlight">fast, modern</span> websites that convert.';

$heroSubtitle = function_exists('get_field') && get_field('hero_subtitle', $homePageId)
    ? get_field('hero_subtitle', $homePageId)
    : 'Clean frontend aesthetics paired with reliable PHP backend engineering—tailored for startups, creators, and growing businesses.';

$statOne = function_exists('get_field') && get_field('stat_one_number', $homePageId)
    ? get_field('stat_one_number', $homePageId)
    : '99.9%';

$services = [
    [
        "num" => "01",
        "title" => "Custom Web Design",
        "desc" => "Minimalist, high-converting interfaces crafted for speed, clarity, and modern brands."
    ],
    [
        "num" => "02",
        "title" => "Full-Stack PHP & MySQL",
        "desc" => "Dynamic backend systems, custom dashboards, and secure form handling built from scratch."
    ],
    [
        "num" => "03",
        "title" => "Speed & SEO Optimization",
        "desc" => "Lightweight code architecture engineered to load fast and rank higher on search."
    ]
];

$projects = [
    [
        "label" => "E-COMMERCE",
        "title" => "Amaya Handpainted Ceramics",
        "desc" => "Custom WooCommerce storefront with Razorpay checkout and minimalist product layouts.",
        "image" => function_exists('get_field') ? get_field('project_1_image', $homePageId) : ''
    ],
    [
        "label" => "BRAND WEBSITE",
        "title" => "LaunchWeb Digital Studio",
        "desc" => "High-contrast agency website engineered in WordPress with custom PHP templates.",
        "image" => function_exists('get_field') ? get_field('project_2_image', $homePageId) : ''
    ],
    [
        "label" => "WEB APP",
        "title" => "AI Utility Micro-Tools",
        "desc" => "Fast frontend tools built for creators and small businesses with clean UI.",
        "image" => function_exists('get_field') ? get_field('project_3_image', $homePageId) : ''
    ]
];

// Contact form handling (Sends email via WP Mail SMTP)
$formSubmitted = false;
$submittedName = "";
$mailError = false;

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["launchweb_contact_submit"])) {
    $submittedName = sanitize_text_field($_POST["name"] ?? "");
    $senderEmail = sanitize_email($_POST["email"] ?? "");
    $projectDetail = sanitize_textarea_field($_POST["message"] ?? "");

    if (!empty($submittedName) && is_email($senderEmail) && !empty($projectDetail)) {
        $to = "chhayathapa04@gmail.com";
        $subject = "New LaunchWeb Enquiry from " . $submittedName;
        $body = "Name: " . $submittedName . "\n";
        $body .= "Email: " . $senderEmail . "\n\n";
        $body .= "Project Details:\n" . $projectDetail . "\n";

        $headers = [
            "Content-Type: text/plain; charset=UTF-8",
            "Reply-To: " . $submittedName . " <" . $senderEmail . ">"
        ];

        $sent = wp_mail($to, $subject, $body, $headers);
        if ($sent) {
            $formSubmitted = true;
        } else {
            $mailError = true;
        }
    } else {
        $mailError = true;
    }
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php bloginfo('name'); ?> —
        <?php bloginfo('description'); ?>
    </title>
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <!-- Sticky Glass Navbar -->
    <header class="navbar">
        <div class="container nav-inner">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
                <span class="logo-dot"></span>
                <?php echo esc_html($brandName); ?>
            </a>
            <nav class="nav-links">
                <a href="#home">Home</a>
                <a href="#services">Services</a>
                <a href="#work">Work</a>
                <a href="#about">About</a>
                <a href="#contact" class="nav-cta">Start a Project</a>
            </nav>
        </div>
    </header>

    <!-- Fixed 3D Scroll Canvas (ezgif-frame-001.png se 048.png) -->
    <div class="canvas-wrap">
        <canvas id="hero-canvas" data-theme-uri="<?php echo esc_url(get_template_directory_uri()); ?>"></canvas>
    </div>

    <!-- Scrollable 3D Story Layer (Powered by ACF) -->
    <main class="scroll-content">

        <!-- SCENE 1: Hero + Giant Marquee + ACF Headline -->
        <section id="home" class="scene scene-hero">
            <div class="marquee-bg" aria-hidden="true">
                <div class="marquee-track">
                    <span>BUILD <em>*</em> LAUNCH <em>*</em> AUTOMATE <em>*</em> GROW <em>*</em>&nbsp;</span>
                    <span>BUILD <em>*</em> LAUNCH <em>*</em> AUTOMATE <em>*</em> GROW <em>*</em>&nbsp;</span>
                </div>
            </div>

            <div class="container hero-bottom-row">
                <div class="hero-left">
                    <div class="badge" style="margin-bottom: 1rem;">
                        <span class="pulse"></span>
                        Live Server •
                        <?php echo esc_html($serverTime); ?> IST
                    </div>
                    <!-- ACF: hero_headline -->
                    <h1>
                        <?php echo wp_kses_post($heroHeadline); ?>
                    </h1>
                </div>
                <div class="hero-right">
                    <!-- ACF: hero_subtitle -->
                    <p>
                        <?php echo esc_html($heroSubtitle); ?>
                    </p>
                    <div class="hero-actions" style="justify-content: flex-end;">
                        <a href="#contact" class="btn btn-primary">Get in Touch &rarr;</a>
                        <a href="#services" class="btn btn-secondary">Explore Services</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- SCENE 2: Asymmetric Split (Design) -->
        <section class="scene scene-split">
            <div class="container split-grid">
                <div class="split-left reveal">
                    <span class="eyebrow">01 / DESIGN</span>
                    <h2>Visuals that<br><span class="highlight">stop the scroll.</span></h2>
                </div>
                <div class="split-right reveal">
                    <p>Minimalist editorial UI systems, bold typography, and zero clutter—crafted to turn first-time
                        visitors into leads.</p>
                </div>
            </div>
        </section>

        <!-- SCENE 3: Asymmetric Split (Engineering + ACF Stat) -->
        <section class="scene scene-split">
            <div class="container split-grid">
                <div class="split-left reveal">
                    <span class="eyebrow">02 / ENGINEERING</span>
                    <h2>Custom PHP &amp;<br>WordPress speed.</h2>
                </div>
                <div class="split-right reveal">
                    <p>Clean ACF dashboards, automated SMTP workflows, and lightweight code built to load fast on every
                        device.</p>
                    <div class="mini-stat-row">
                        <div class="stat">
                            <strong>
                                <?php echo esc_html($statOne); ?>
                            </strong>
                            <span>Uptime Ready</span>
                        </div>
                        <div class="divider"></div>
                        <div class="stat">
                            <strong>&lt; 1s</strong>
                            <span>Load Speed</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- Services Section -->
    <section id="services" class="section">
        <div class="container">
            <div class="section-head">
                <span class="eyebrow">What We Do</span>
                <h2>Engineered for performance &amp; visual impact</h2>
            </div>

            <div class="grid-3">
                <?php foreach ($services as $service): ?>
                    <div class="feature-card">
                        <span class="card-num">
                            <?php echo esc_html($service["num"]); ?>
                        </span>
                        <h3>
                            <?php echo esc_html($service["title"]); ?>
                        </h3>
                        <p>
                            <?php echo esc_html($service["desc"]); ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Interactive Story Animation Section -->
    <section id="showcase" class="section">
        <div class="container">
            <div class="section-head">
                <span class="eyebrow">How We Build</span>
                <h2>Hover over the character to <span class="highlight">trigger the workflow.</span></h2>
                <p class="section-sub">
                    Watch how a single idea turns into a live, automated website—from design to launch.
                </p>
            </div>

            <div class="story-stage" id="storyStage">
                <div class="story-character" id="storyChar" title="Hover to cast workflow!">
                    <div class="char-hint">Hover me ✨</div>
                    <svg class="char-svg" viewBox="0 0 180 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <ellipse cx="90" cy="184" rx="48" ry="8" fill="#e6e2d8" />
                        <rect x="52" y="102" width="76" height="70" rx="28" fill="#111827" />
                        <rect x="78" y="122" width="24" height="24" rx="6" fill="#F5C518" />
                        <circle cx="90" cy="68" r="34" fill="#FDE68A" stroke="#111827" stroke-width="4" />
                        <circle cx="78" cy="64" r="4.5" fill="#111827" />
                        <circle cx="102" cy="64" r="4.5" fill="#111827" />
                        <path d="M80 78 Q90 86 100 78" stroke="#111827" stroke-width="3.5" stroke-linecap="round"
                            fill="none" />
                        <g class="char-arm">
                            <path d="M122 126 L154 106" stroke="#111827" stroke-width="14" stroke-linecap="round" />
                            <line x1="150" y1="108" x2="174" y2="88" stroke="#111827" stroke-width="5"
                                stroke-linecap="round" />
                            <circle cx="174" cy="88" r="6" fill="#F5C518" stroke="#111827" stroke-width="2.5" />
                        </g>
                    </svg>
                </div>

                <div class="story-beam">
                    <span class="spark">⚡</span>
                    <span class="beam-line"></span>
                </div>

                <div class="story-targets">
                    <a href="#services" class="story-node node-1">
                        <span class="node-num">01</span>
                        <div>
                            <strong>Design</strong>
                            <small>UI &amp; Brand Systems</small>
                        </div>
                    </a>
                    <a href="#work" class="story-node node-2">
                        <span class="node-num">02</span>
                        <div>
                            <strong>Development</strong>
                            <small>Custom PHP &amp; WP</small>
                        </div>
                    </a>
                    <a href="#about" class="story-node node-3">
                        <span class="node-num">03</span>
                        <div>
                            <strong>Automation</strong>
                            <small>Forms &amp; SMTP Flow</small>
                        </div>
                    </a>
                    <a href="#contact" class="story-node node-4">
                        <span class="node-num">04</span>
                        <div>
                            <strong>Launch</strong>
                            <small>Fast Live Deploy</small>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Selected Work Section -->
    <section id="work" class="section">
        <div class="container">
            <div class="section-head">
                <span class="eyebrow">Selected Work</span>
                <h2>Projects crafted for growth</h2>
            </div>

            <div class="grid-3">
                <?php foreach ($projects as $project): ?>
                    <article class="work-card">
                        <div class="work-preview">
                            <?php if (!empty($project["image"])): ?>
                                <img src="<?php echo esc_url($project["image"]); ?>" alt="
                        <?php echo esc_attr($project["title"]); ?>">
                            <?php else: ?>
                                <?php echo esc_html($project["label"]); ?>
                            <?php endif; ?>
                        </div>

                        <div class="work-body">
                            <span class="work-tag">
                                <?php echo esc_html($project["label"]); ?>
                            </span>
                            <h3>
                                <?php echo esc_html($project["title"]); ?>
                            </h3>
                            <p>
                                <?php echo esc_html($project["desc"]); ?>
                            </p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- About Split Section -->
    <section id="about" class="section">
        <div class="container">
            <div class="about-box">
                <div class="about-text">
                    <span class="eyebrow">Dynamic PHP Power</span>
                    <h2>Built clean from the ground up</h2>
                    <p>
                        Unlike static pages, this theme runs natively on WordPress &amp; PHP—allowing server-side
                        rendering, reusable components, dynamic data loops, and secure form handling.
                    </p>
                </div>
                <div class="about-meta">
                    <div class="meta-item">
                        <span class="meta-label">Current Server Time</span>
                        <span class="meta-value">
                            <?php echo esc_html($serverTime); ?>
                        </span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">PHP Version</span>
                        <span class="meta-value">
                            <?php echo esc_html(phpversion()); ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Interactive FAQ Section -->
    <section id="faq" class="section">
        <div class="container">
            <div class="section-head">
                <span class="eyebrow">FAQs</span>
                <h2>Common questions</h2>
            </div>

            <div class="faq-list">
                <div class="faq-item">
                    <button class="faq-question" type="button">
                        <span>How long does a custom website take?</span>
                        <span class="faq-icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>Typically 1 to 3 weeks depending on the number of pages, custom features, and content
                            readiness.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question" type="button">
                        <span>Can I edit the text and images myself later?</span>
                        <span class="faq-icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>Yes! With ACF integrated, you can easily update headlines, stats, and projects straight from
                            the WordPress dashboard without touching code.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question" type="button">
                        <span>Will my website work on mobile phones?</span>
                        <span class="faq-icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p>Every layout is designed mobile-first so it looks crisp and loads fast on phones, tablets,
                            and desktops.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section">
        <div class="container">
            <div class="contact-wrapper">
                <div class="contact-info">
                    <span class="eyebrow">Contact Us</span>
                    <h2>Let’s build something great together.</h2>
                    <p>Fill out the form and we will confirm your enquiry right away.</p>
                    <ul class="perks">
                        <li>&#10003; Fast 24-hour response</li>
                        <li>&#10003; Clean, scalable code</li>
                        <li>&#10003; Mobile-first responsive design</li>
                    </ul>
                </div>

                <?php if ($formSubmitted): ?>
                    <div class="feature-card" style="padding: 2rem;">
                        <span class="badge" style="margin-bottom: 1rem;">
                            <span class="pulse"></span> Message Received
                        </span>
                        <h3 style="margin-bottom: 0.5rem;">Thank you,
                            <?php echo esc_html($submittedName); ?>!
                        </h3>
                        <p style="margin-bottom: 1.25rem;">Your message has been sent successfully. We'll get back to you
                            soon.</p>
                        <a href="<?php echo esc_url(home_url('/?reset=1#contact')); ?>" class="btn btn-secondary">Send
                            Another</a>
                    </div>
                <?php else: ?>
                    <form action="<?php echo esc_url(home_url('/#contact')); ?>" method="POST" class="contact-form">
                        <?php if ($mailError): ?>
                            <div
                                style="background: #fee2e2; border: 1px solid #ef4444; color: #991b1b; padding: 0.85rem 1rem; border-radius: 10px; font-size: 0.9rem; font-weight: 600;">
                                Could not send message right now. Please check your details or SMTP settings and try again.
                            </div>
                        <?php endif; ?>

                        <div class="form-group">
                            <label for="name">Your Name</label>
                            <input type="text" id="name" name="name" placeholder="e.g. Aarav Sharma" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" placeholder="you@example.com" required>
                        </div>

                        <div class="form-group">
                            <label for="message">Project Details</label>
                            <textarea id="message" name="message" rows="4" placeholder="Tell us about your website idea..."
                                required></textarea>
                        </div>

                        <button type="submit" name="launchweb_contact_submit" class="btn btn-primary full-width">
                            Send Message &rarr;
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container footer-inner">
            <p>&copy;
                <?php echo esc_html($currentYear . " " . $brandName); ?>. Powered by WordPress.
            </p>
            <a href="#home">Back to top &uarr;</a>
        </div>
    </footer>

    <script>
        document.querySelectorAll('.faq-question').forEach(btn => {
            btn.addEventListener('click', () => {
                btn.parentElement.classList.toggle('active');
            });
        });

        const storyStage = document.getElementById('storyStage');
        const storyChar = document.getElementById('storyChar');
        if (storyStage && storyChar) {
            storyChar.addEventListener('mouseenter', () => {
                storyStage.classList.remove('playing');
                void storyStage.offsetWidth;
                storyStage.classList.add('playing');
            });
        }
    </script>

    <?php wp_footer(); ?>
</body>

</html>