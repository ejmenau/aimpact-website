<?php
require_once 'config.php';
require_once 'functions.php';
$current_page = get_current_page();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo get_page_title($current_page); ?></title>
    <meta name="description" content="<?php echo SITE_DESCRIPTION; ?>">
    <meta name="keywords" content="<?php echo SITE_KEYWORDS; ?>">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?php echo get_page_title($current_page); ?>">
    <meta property="og:description" content="<?php echo SITE_DESCRIPTION; ?>">
    <meta property="og:url" content="<?php echo SITE_URL; ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?php echo SITE_NAME; ?>">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo get_page_title($current_page); ?>">
    <meta name="twitter:description" content="<?php echo SITE_DESCRIPTION; ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="assets/images/favicon.svg">
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    
    <!-- Stylesheets -->
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/components.css">
    <?php if (strpos($_SERVER['REQUEST_URI'], 'assessment') !== false): ?>
    <link rel="stylesheet" href="assets/css/assessment.css">
    <?php endif; ?>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Source+Serif+4:opsz,wght@8..60,400;8..60,600;8..60,700&display=swap" rel="stylesheet">
    
    <!-- Schema Markup -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "ProfessionalService",
        "name": "<?php echo SITE_NAME; ?>",
        "description": "<?php echo SITE_DESCRIPTION; ?>",
        "url": "<?php echo SITE_URL; ?>",
        "telephone": "<?php echo SITE_PHONE; ?>",
        "email": "<?php echo SITE_EMAIL; ?>",
        "address": {
            "@type": "PostalAddress",
            "addressCountry": "US"
        },
        "serviceType": "AI Strategy Consulting",
        "areaServed": "Worldwide"
    }
    </script>
</head>
<body class="<?php echo $current_page; ?>-page">
    <header class="site-header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="index.php" aria-label="<?php echo SITE_NAME; ?> Home">
                        <img src="assets/images/Modern AI Logo Design v2.svg" alt="<?php echo SITE_NAME; ?>" class="logo-img">
                    </a>
                </div>
                
                <nav class="main-nav" role="navigation" aria-label="Main Navigation">
                    <ul class="nav-menu">
                        <li><a href="index.php" class="<?php echo is_active_page('home'); ?>">Home</a></li>
                        <li><a href="assessment.php" class="<?php echo is_active_page('assessment'); ?>">Assessment</a></li>
                        <li><a href="blog/index.php" class="<?php echo is_active_page('blog'); ?>">Resources</a></li>
                        <li><a href="podcast.php" class="<?php echo is_active_page('podcast'); ?>">Podcast</a></li>
                        <li><a href="about.php" class="<?php echo is_active_page('about'); ?>">About</a></li>
                        <li><a href="contact.php" class="<?php echo is_active_page('contact'); ?>">Contact</a></li>
                    </ul>
                    
                    <div class="nav-cta">
                        <a href="ai-mistakes-guide.php" class="btn btn-primary">Free AI Guide</a>
                    </div>
                </nav>
                
                <button class="mobile-menu-toggle" aria-label="Toggle mobile menu" aria-expanded="false">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </header>
    
    <main class="main-content">