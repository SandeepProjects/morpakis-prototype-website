<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
send_security_headers();

$pageTitle = $pageTitle ?? (SITE_NAME . ' | ' . t(SITE_TAGLINE_EN, SITE_TAGLINE_EL));
$pageDescription = $pageDescription ?? t(
    'Charalampos Morphakis Limited produces traditional Cypriot pickles, olives, capers, jams, sauces, canned foods, and table sweets in Kiti, Larnaca since 1957.',
    'Η Χαράλαμπος Μορφάκης Λίμιτεδ παρασκευάζει παραδοσιακά κυπριακά τουρσιά, ελιές, καππάρι, μαρμελάδες, σάλτσες, κονσέρβες και γλυκά του κουταλιού στο Κίτι Λάρνακας από το 1957.'
);
$pageOgImage = $pageOgImage ?? abs_asset_clean('/assets/products/pimento-stuffed-olives.png');

if (!isset($canonicalUrl)) {
    $reqPath = parse_url((string)($_SERVER['REQUEST_URI'] ?? '/index.php'), PHP_URL_PATH) ?: '/index.php';
    if ($reqPath === '/') {
        $reqPath = '/index.php';
    }
    $canonParams = [];
    $slugParam = input_str($_GET, 'slug');
    if (basename($reqPath) === 'product.php' && $slugParam !== '') {
        $canonParams['slug'] = $slugParam;
    }
    if (CURRENT_LANG === 'el') {
        $canonParams['lang'] = 'el';
    }
    $canonicalUrl = abs_url($reqPath) . (!empty($canonParams) ? ('?' . http_build_query($canonParams)) : '');
}

$pageRobots = $pageRobots ?? (IS_STAGING
    ? 'noindex, nofollow'
    : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1');
$activeNav = $activeNav ?? 'home';

$enHref = abs_url(lang_switch_url('en'));
$elHref = abs_url(lang_switch_url('el'));
$primaryFontFile = CURRENT_LANG === 'el'
    ? '/assets/fonts/manrope-400-normal-greek-1.woff2'
    : '/assets/fonts/manrope-400-normal-latin-3.woff2';
$headingFontFile = CURRENT_LANG === 'el'
    ? '/assets/fonts/eb-garamond-600-greek.woff2'
    : '/assets/fonts/fraunces-500-latin.woff2';
?>
<!DOCTYPE html>
<html lang="<?= e(CURRENT_LANG) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="robots" content="<?= e($pageRobots) ?>">
    <?php if ($canonicalUrl !== ''): ?>
    <link rel="canonical" href="<?= e($canonicalUrl) ?>">
    <link rel="alternate" hreflang="en" href="<?= e($enHref) ?>">
    <link rel="alternate" hreflang="el" href="<?= e($elHref) ?>">
    <link rel="alternate" hreflang="x-default" href="<?= e($enHref) ?>">
    <?php endif; ?>

    <!-- Open Graph / Social Media -->
    <meta property="og:type" content="website">
    <?php if ($canonicalUrl !== ''): ?>
    <meta property="og:url" content="<?= e($canonicalUrl) ?>">
    <?php endif; ?>
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:image" content="<?= e($pageOgImage) ?>">
    <meta property="og:locale" content="<?= CURRENT_LANG === 'el' ? 'el_CY' : 'en_GB' ?>">

    <!-- Twitter Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($pageTitle) ?>">
    <meta name="twitter:description" content="<?= e($pageDescription) ?>">
    <meta name="twitter:image" content="<?= e($pageOgImage) ?>">

    <!-- Favicons -->
    <link rel="icon" href="<?= asset('/favicon.ico') ?>" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= asset('/assets/brand/favicon-32x32.png') ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= asset('/assets/brand/favicon-16x16.png') ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= asset('/assets/brand/apple-touch-icon.png') ?>">

    <!-- Stylesheets (prioritized before font preloads so FCP/LCP never waits on fonts) -->
    <link rel="stylesheet" href="<?= asset('/css/style.min.css') ?>">

    <!-- Resource Hints: Self-Hosted Fonts -->
    <link rel="preload" href="<?= asset($primaryFontFile) ?>" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?= asset($headingFontFile) ?>" as="font" type="font/woff2" crossorigin>
</head>
<body>
    <div id="navProgressBar" class="nav-progress-bar" aria-hidden="true"></div>
    <!-- Skip to Content Accessibility Link -->
    <a href="#mainContent" class="skip-link">
        <?= e(t('Skip to main content', 'Μετάβαση στο κύριο περιεχόμενο')) ?>
    </a>

    <!-- Top Notice / Contact Bar -->
    <div class="header-topbar">
        <div class="container topbar-content">
            <div class="topbar-heritage">
                <img src="<?= asset('/assets/icons/location.svg') ?>" class="icon-light" width="14" height="14" alt="" aria-hidden="true">
                <span><?= e(t('Kiti, Larnaca, family business since 1957', 'Κίτι, Λάρνακα, οικογενειακή παράδοση από το 1957')) ?></span>
            </div>
            <div class="topbar-contact">
                <a href="tel:<?= str_replace(' ', '', COMPANY_PHONE) ?>">
                    <img src="<?= asset('/assets/icons/phone.svg') ?>" class="icon-light" width="14" height="14" alt="" aria-hidden="true">
                    <?= COMPANY_PHONE ?>
                </a>
                <a href="mailto:<?= COMPANY_EMAIL ?>">
                    <img src="<?= asset('/assets/icons/mail.svg') ?>" class="icon-light" width="14" height="14" alt="" aria-hidden="true">
                    <?= COMPANY_EMAIL ?>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Navigation Header -->
    <header class="site-header">
        <div class="container header-container">
            <!-- Brand Logo -->
            <a href="<?= url('/index.php') ?>" class="brand-logo" aria-label="<?= e(t('Morphakis — Home', 'Μορφάκης — Αρχική')) ?>">
                <picture>
                    <source srcset="<?= asset('/assets/brand/logo-nav.webp') ?>" type="image/webp">
                    <img src="<?= asset('/assets/brand/logo-nav.png') ?>" alt="Morphakis" width="100" height="44" decoding="sync">
                </picture>
            </a>

            <!-- Desktop Navigation -->
            <nav class="nav-desktop" aria-label="<?= e(t('Main Navigation', 'Κύρια Πλοήγηση')) ?>">
                <a href="<?= url('/index.php') ?>" class="nav-link <?= $activeNav === 'home' ? 'active' : '' ?>">
                    <?= e(t('Home', 'Αρχική')) ?>
                </a>
                <a href="<?= url('/products.php') ?>" class="nav-link <?= $activeNav === 'products' ? 'active' : '' ?>">
                    <?= e(t('Products', 'Προϊόντα')) ?>
                </a>
                <a href="<?= url('/about.php') ?>" class="nav-link <?= $activeNav === 'about' ? 'active' : '' ?>">
                    <?= e(t('Our story', 'Η ιστορία μας')) ?>
                </a>
                <a href="<?= url('/quality.php') ?>" class="nav-link <?= $activeNav === 'quality' ? 'active' : '' ?>">
                    <?= e(t('Quality', 'Ποιότητα')) ?>
                </a>
                <a href="<?= url('/wholesale.php') ?>" class="nav-link <?= $activeNav === 'wholesale' ? 'active' : '' ?>">
                    <?= e(t('Wholesale', 'Χονδρική')) ?>
                </a>
                <a href="<?= url('/where-to-buy.php') ?>" class="nav-link <?= $activeNav === 'where-to-buy' ? 'active' : '' ?>">
                    <?= e(t('Where to buy', 'Σημεία πώλησης')) ?>
                </a>
                <a href="<?= url('/recipes.php') ?>" class="nav-link <?= $activeNav === 'recipes' ? 'active' : '' ?>">
                    <?= e(t('Serving ideas', 'Ιδέες σερβιρίσματος')) ?>
                </a>
                <a href="<?= url('/contact.php') ?>" class="nav-link <?= $activeNav === 'contact' ? 'active' : '' ?>">
                    <?= e(t('Contact', 'Επικοινωνία')) ?>
                </a>
            </nav>

            <!-- Actions: Language Toggle & CTA -->
            <div class="header-actions">
                <div class="lang-switcher" role="group" aria-label="<?= e(t('Language Switcher', 'Επιλογή Γλώσσας')) ?>">
                    <a href="<?= e(lang_switch_url('en')) ?>"
                       class="lang-btn <?= CURRENT_LANG === 'en' ? 'active' : '' ?>"
                       lang="en"
                       hreflang="en"
                       aria-label="EN (English)"
                       <?= CURRENT_LANG === 'en' ? 'aria-current="true"' : '' ?>>
                        EN
                    </a>
                    <a href="<?= e(lang_switch_url('el')) ?>"
                       class="lang-btn <?= CURRENT_LANG === 'el' ? 'active' : '' ?>"
                       lang="el"
                       hreflang="el"
                       aria-label="ΕΛ (Ελληνικά)"
                       <?= CURRENT_LANG === 'el' ? 'aria-current="true"' : '' ?>>
                        ΕΛ
                    </a>
                </div>

                <a href="<?= url('/wholesale.php#rfq') ?>" class="btn btn-primary btn-sm header-trade-cta">
                    <?= e(t('Trade enquiry', 'Αίτημα χονδρικής')) ?>
                </a>

                <button type="button"
                        class="mobile-nav-toggle"
                        id="mobileNavToggle"
                        aria-label="<?= e(t('Open Navigation Menu', 'Άνοιγμα Μενού Πλοήγησης')) ?>"
                        aria-expanded="false"
                        aria-controls="mobileDrawer">
                    <img src="<?= asset('/assets/icons/menu.svg') ?>" width="24" height="24" alt="" aria-hidden="true">
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Drawer Backdrop -->
    <div class="drawer-backdrop" id="drawerBackdrop"></div>

    <!-- Mobile Navigation Drawer -->
    <div class="mobile-drawer"
         id="mobileDrawer"
         hidden
         inert
         aria-hidden="true"
         role="dialog"
         aria-modal="true"
         aria-label="<?= e(t('Mobile Navigation Menu', 'Μενού Κινητού')) ?>">
        <div class="drawer-header">
            <a href="<?= url('/index.php') ?>" class="brand-logo" aria-label="<?= e(t('Morphakis — Home', 'Μορφάκης — Αρχική')) ?>">
                <picture>
                    <source srcset="<?= asset('/assets/brand/logo-nav.webp') ?>" type="image/webp">
                    <img src="<?= asset('/assets/brand/logo-nav.png') ?>" alt="Morphakis" width="100" height="44" decoding="async">
                </picture>
            </a>
            <button type="button"
                    id="drawerCloseBtn"
                    class="drawer-close-btn"
                    aria-label="<?= e(t('Close Menu', 'Κλείσιμο Μενού')) ?>">
                <img src="<?= asset('/assets/icons/close.svg') ?>" width="22" height="22" alt="" aria-hidden="true">
            </button>
        </div>
        <nav class="drawer-nav" aria-label="<?= e(t('Mobile Navigation', 'Πλοήγηση Κινητού')) ?>">
            <a href="<?= url('/index.php') ?>" class="<?= $activeNav === 'home' ? 'active' : '' ?>">
                <?= e(t('Home', 'Αρχική')) ?>
            </a>
            <a href="<?= url('/products.php') ?>" class="<?= $activeNav === 'products' ? 'active' : '' ?>">
                <?= e(t('Browse products', 'Κατάλογος προϊόντων')) ?>
            </a>
            <a href="<?= url('/about.php') ?>" class="<?= $activeNav === 'about' ? 'active' : '' ?>">
                <?= e(t('Our story', 'Η ιστορία μας')) ?>
            </a>
            <a href="<?= url('/quality.php') ?>" class="<?= $activeNav === 'quality' ? 'active' : '' ?>">
                <?= e(t('Quality & production', 'Ποιότητα & παραγωγή')) ?>
            </a>
            <a href="<?= url('/wholesale.php') ?>" class="<?= $activeNav === 'wholesale' ? 'active' : '' ?>">
                <?= e(t('Wholesale & foodservice', 'Χονδρική & εστίαση')) ?>
            </a>
            <a href="<?= url('/where-to-buy.php') ?>" class="<?= $activeNav === 'where-to-buy' ? 'active' : '' ?>">
                <?= e(t('Where to buy', 'Σημεία πώλησης')) ?>
            </a>
            <a href="<?= url('/recipes.php') ?>" class="<?= $activeNav === 'recipes' ? 'active' : '' ?>">
                <?= e(t('Serving ideas', 'Ιδέες σερβιρίσματος')) ?>
            </a>
            <a href="<?= url('/contact.php') ?>" class="<?= $activeNav === 'contact' ? 'active' : '' ?>">
                <?= e(t('Contact', 'Επικοινωνία')) ?>
            </a>
        </nav>

        <div class="drawer-footer">
            <a href="<?= url('/wholesale.php#rfq') ?>" class="btn btn-primary btn-block">
                <?= e(t('Trade enquiry', 'Αίτημα χονδρικής')) ?>
            </a>
            <div class="drawer-contact-meta">
                <span>
                    <img src="<?= asset('/assets/icons/phone.svg') ?>" width="14" height="14" alt="" aria-hidden="true">
                    <?= COMPANY_PHONE ?>
                </span>
                <span>
                    <img src="<?= asset('/assets/icons/mail.svg') ?>" width="14" height="14" alt="" aria-hidden="true">
                    <?= COMPANY_EMAIL ?>
                </span>
            </div>
        </div>
    </div>

    <main id="mainContent">
