<?php
$brandName = get_bloginfo('name') ?: 'LaunchWeb Digital';
$currentYear = date('Y');
$homePageId = get_option('page_on_front') ?: get_queried_object_id();
$heroHeadline = function_exists('get_field') && get_field('hero_headline', $homePageId)
    ? get_field('hero_headline', $homePageId)
    : 'Your website,<br>live in <span class="highlight">7 days.</span>';
$heroSubtitle = function_exists('get_field') && get_field('hero_subtitle', $homePageId)
    ? get_field('hero_subtitle', $homePageId)
    : 'Fast, minimalist websites and online stores built with clean code for clinics, studios, and growing brands. Zero fluff. Fixed pricing.';

$projects = [
    ['label' => 'CLINIC & WELLNESS', 'title' => 'Dental & Wellness Clinic', 'image' => function_exists('get_field') ? get_field('project_1_image', $homePageId) : ''],
    ['label' => 'INTERIOR DESIGN', 'title' => 'Minimalist Interior Studio', 'image' => function_exists('get_field') ? get_field('project_2_image', $homePageId) : ''],
    ['label' => 'ONLINE STORE', 'title' => 'Handpainted Ceramic Store', 'image' => function_exists('get_field') ? get_field('project_3_image', $homePageId) : ''],
];

$formSubmitted = false;
$submittedName = '';
$mailError = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['launchweb_contact_submit'])) {
    $submittedName = sanitize_text_field(wp_unslash($_POST['name'] ?? ''));
    $senderEmail = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    $businessType = sanitize_text_field(wp_unslash($_POST['business_type'] ?? ''));
    $projectDetail = sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''));
    if (!empty($_POST['launchweb_contact_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['launchweb_contact_nonce'])), 'launchweb_contact') && $submittedName && is_email($senderEmail) && $projectDetail) {
        $subject = 'New LaunchWeb enquiry from ' . $submittedName;
        $body = "Name: {$submittedName}\nEmail: {$senderEmail}\nBusiness: {$businessType}\n\nProject details:\n{$projectDetail}";
        $headers = ['Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $submittedName . ' <' . $senderEmail . '>'];
        $formSubmitted = wp_mail('chhayathapa04@gmail.com', $subject, $body, $headers);
        $mailError = !$formSubmitted;
    } else {
        $mailError = true;
    }
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo esc_html($brandName); ?> — Websites that launch fast</title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="navbar">
    <div class="container nav-inner">
        <a class="logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr($brandName); ?> home"><img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/launchweb-logo.png'); ?>" alt="<?php echo esc_attr($brandName); ?>"></a>
        <nav class="nav-links" aria-label="Main navigation">
            <a href="#work">Work</a><a href="#packages">Packages</a>
            <a class="nav-cta" href="#contact">Start a Project</a>
        </nav>
        <a class="mobile-cta" href="#contact">Start a Project</a>
    </div>
</header>

<main>
    <section class="hero" id="home">
        <div class="container hero-grid">
            <div class="hero-copy">
                <span class="eyebrow"><span class="status-dot"></span> DIGITAL STUDIO · INDIA</span>
                <h1><?php echo wp_kses_post($heroHeadline); ?></h1>
                <p class="hero-intro"><?php echo esc_html($heroSubtitle); ?></p>
                <div class="hero-actions"><a class="btn btn-primary" href="#packages">See Packages <span aria-hidden="true">↗</span></a><a class="btn btn-secondary" href="#work">View Live Demos <span aria-hidden="true">→</span></a></div>
            </div>
            <div class="hero-art">
                <?php echo do_shortcode('[lw_greeter]'); ?>
            </div>
        </div>
    </section>

    <div class="ticker" aria-label="Our services"><div class="ticker-track"><span>WORDPRESS <b>•</b> CUSTOM PHP <b>•</b> WOOCOMMERCE <b>•</b> <em>7-DAY LAUNCH</em> <b>•</b> </span><span aria-hidden="true">WORDPRESS <b>•</b> CUSTOM PHP <b>•</b> WOOCOMMERCE <b>•</b> <em>7-DAY LAUNCH</em> <b>•</b> </span></div></div>

    <section class="section packages-section" id="packages"><div class="container"><div class="section-heading"><span class="eyebrow">CLEAR SCOPE. FIXED PRICE.</span><h2>Fixed Packages</h2><p>Everything you need to get online, with a timeline you can plan around.</p></div>
        <div class="packages-grid">
            <article class="package-card"><div class="package-title"><span class="package-number">01</span><h3>Starter Site</h3></div><ul><li>Up to 5 custom pages</li><li>Mobile-ready design</li><li>Contact form &amp; SEO basics</li></ul><p class="package-fit">Best for Clinics &amp; Local Services</p><div class="package-price">₹5,000–₹7,000</div><p class="package-time">Typical delivery · 4–5 days</p><a class="package-link" href="#contact">Choose Starter <span>↗</span></a></article>
            <article class="package-card featured-package"><span class="popular-tag">MOST POPULAR</span><div class="package-title"><span class="package-number">02</span><h3>Niche Studio</h3></div><ul><li>Custom brand-led layout</li><li>Up to 8 pages</li><li>Lead capture &amp; analytics</li></ul><p class="package-fit">Best for Architects &amp; Creators</p><div class="package-price">₹8,000–₹12,000</div><p class="package-time">Typical delivery · 5–6 days</p><a class="package-link" href="#contact">Choose Studio <span>↗</span></a></article>
            <article class="package-card"><div class="package-title"><span class="package-number">03</span><h3>E-Commerce</h3></div><ul><li>WooCommerce store setup</li><li>Product &amp; checkout flow</li><li>Payment gateway integration</li></ul><p class="package-fit">Best for Online Stores</p><div class="package-price">₹12,000–₹18,000</div><p class="package-time">Typical delivery · 7 days</p><a class="package-link" href="#contact">Choose E-Commerce <span>↗</span></a></article>
        </div><div class="addon"><span>✳</span><strong>Add-on:</strong> AI Lead-Capture Chatbot &amp; Automation</div>
    </div></section>

    <section class="section work-section" id="work"><div class="container"><div class="work-heading"><div class="section-heading"><span class="eyebrow">A FEW RECENT BUILDS</span><h2>Selected Work</h2></div><a class="text-link" href="#contact">Have a project in mind? <span>↗</span></a></div>
        <div class="work-grid"><?php foreach ($projects as $index => $project): ?><article class="work-card"><a class="work-preview work-preview-<?php echo esc_attr($index + 1); ?>" href="#contact" aria-label="Discuss a project like <?php echo esc_attr($project['title']); ?>"><?php if (!empty($project['image'])): ?><img src="<?php echo esc_url($project['image']); ?>" alt="<?php echo esc_attr($project['title']); ?>" loading="lazy"><?php else: ?><div class="preview-art"><span class="preview-window"><i></i><i></i><i></i><b><?php echo esc_html($project['title']); ?></b><small><?php echo esc_html($project['label']); ?></small></span></div><?php endif; ?><span class="preview-arrow">↗</span></a><div class="work-caption"><div><span class="work-tag"><?php echo esc_html($project['label']); ?></span><h3><?php echo esc_html($project['title']); ?></h3></div><span class="work-index">0<?php echo esc_html($index + 1); ?></span></div></article><?php endforeach; ?></div>
    </div></section>

    <section class="contact-section" id="contact"><div class="container"><div class="contact-top"><div><span class="eyebrow">LET’S MAKE IT REAL</span><h2>Ready to launch?</h2><p>Tell us a little about your business. We’ll be in touch to map out the next steps.</p></div><div class="contact-star" aria-hidden="true">✦</div></div>
        <div class="contact-content"><?php if ($formSubmitted): ?><div class="success-message"><span class="success-icon">✓</span><h3>Thanks, <?php echo esc_html($submittedName); ?>.</h3><p>Your enquiry is on its way. We’ll get back to you soon.</p></div><?php else: ?><form method="post" action="<?php echo esc_url(home_url('/#contact')); ?>" class="contact-form"><?php wp_nonce_field('launchweb_contact', 'launchweb_contact_nonce'); ?><?php if ($mailError): ?><p class="form-error" role="alert">We couldn’t send your message. Please check your details and try again.</p><?php endif; ?><label class="screen-reader-text" for="contact-name">Name</label><input id="contact-name" name="name" type="text" placeholder="Name" required><label class="screen-reader-text" for="contact-email">Email address</label><input id="contact-email" name="email" type="email" placeholder="Email Address" required><label class="screen-reader-text" for="business-type">Business type</label><input id="business-type" name="business_type" type="text" placeholder="Business Type"><label class="screen-reader-text" for="contact-message">Brief message</label><textarea id="contact-message" name="message" placeholder="Brief Message" rows="3" required></textarea><button class="btn btn-primary" type="submit" name="launchweb_contact_submit">Send Inquiry <span>↗</span></button></form><?php endif; ?></div>
        <footer class="footer">
            <div class="footer-main">
                <div class="footer-brand">
                    <a class="footer-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr($brandName); ?> home"><img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/launchweb-logo-white.png'); ?>" alt="<?php echo esc_attr($brandName); ?>"></a>
                    <p>Thoughtful websites, clean code, and a faster way to launch your next idea.</p>
                </div>
                <nav class="footer-nav" aria-label="Footer navigation">
                    <span>EXPLORE</span><a href="#home">Home</a><a href="#packages">Packages</a><a href="#work">Selected Work</a>
                </nav>
                <div class="footer-contact"><span>HAVE A PROJECT?</span><a href="mailto:hello@launchwebdigital.in">hello@launchwebdigital.in <b>↗</b></a><a class="footer-contact-cta" href="#contact">Let’s talk about it <span>→</span></a></div>
            </div>
            <div class="footer-bottom"><small>© <?php echo esc_html($currentYear); ?> <?php echo esc_html($brandName); ?>. All rights reserved.</small><span>MADE TO MOVE YOUR BUSINESS FORWARD <b>✦</b></span><a href="#home">BACK TO TOP ↑</a></div>
        </footer>
    </div></section>
</main>
<?php wp_footer(); ?>
</body>
</html>
