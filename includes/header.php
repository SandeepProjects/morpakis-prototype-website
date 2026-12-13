<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$pageTitle = $pageTitle ?? (SITE_NAME . ' | ' . t(SITE_TAGLINE_EN, SITE_TAGLINE_EL));
$pageDescription = $pageDescription ?? t(
    'Charalampos Morphakis Limited produces traditional Cypriot pickles, olives, capers, jams, sauces, canned foods, and table sweets in Meneou, Larnaca since 1957.',
    'Η Χαράλαμπος Μορφάκης Λίμιτεδ παρασκευάζει παραδοσιακά κυπριακά τουρσιά, ελιές, καππάρι, μαρμελάδες, σάλτσες, κονσέρβες και γλυκά του κουταλιού στο Μενεού Λάρνακας από το 1957.'
);
$pageOgImage = $pageOgImage ?? abs_asset_clean('/assets/lifestyle/hero-olives-meze.webp');

if (!isset($canonicalUrl)) {
    $reqPath = parse_url((string)($_SERVER['REQUEST_URI'] ?? '/index.php'), PHP_URL_PATH) ?: '/index.php';
    if ($reqPath === '/') {
        $reqPath = '/index.php';
    }
    if (basename($reqPath) === 'product.php' && !empty($_GET['slug'])) {
        $canonicalUrl = abs_url('/product.php?slug=' . urlencode((string)$_GET['slug']));
    } else {
        $canonicalUrl = abs_url($reqPath);
    }
}

$pageRobots = $pageRobots ?? (IS_STAGING
    ? 'noindex, nofollow'
    : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1');
$activeNav = $activeNav ?? 'home';

$enHref = abs_url(lang_switch_url('en'));
$elHref = abs_url(lang_switch_url('el'));
?>
<!DOCTYPE html>
<html lang="<?= e(CURRENT_LANG) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="robots" content="<?= e($pageRobots) ?>">
    <link rel="canonical" href="<?= e($canonicalUrl) ?>">
    <link rel="alternate" hreflang="en" href="<?= e($enHref) ?>">
    <link rel="alternate" hreflang="el" href="<?= e($elHref) ?>">
    <link rel="alternate" hreflang="x-default" href="<?= e($enHref) ?>">

    <!-- Open Graph / Social Media -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= e($canonicalUrl) ?>">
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

    <!-- Typography (Full Latin + Greek Support) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,400;1,600&family=Manrope:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400;1,600&display=swap">

    <!-- Stylesheets -->
    <link rel="stylesheet" href="<?= asset('/css/style.css') ?>">
</head>
<body>
    <!-- Skip to Content Accessibility Link -->
    <a href="#mainContent" class="skip-link">
        <?= e(t('Skip to main content', 'Μετάβαση στο κύριο περιεχόμενο')) ?>
    </a>

    <!-- Top Notice / Contact Bar -->
    <div class="header-topbar">
        <div class="container topbar-content">
            <div class="topbar-heritage">
                <img src="<?= asset('/assets/icons/location.svg') ?>" class="icon-light" width="14" height="14" alt="" aria-hidden="true">
                <span><?= e(t('Meneou, Larnaca · Family Business Since 1957', 'Μενεού, Λάρνακα · Οικογενειακή Παράδοση από το 1957')) ?></span>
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
                <img src="<?= asset('/assets/brand/logo-nav.png') ?>" alt="Morphakis" width="180" height="60">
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
                    <?= e(t('Our Story', 'Η Ιστορία μας')) ?>
                </a>
                <a href="<?= url('/quality.php') ?>" class="nav-link <?= $activeNav === 'quality' ? 'active' : '' ?>">
                    <?= e(t('Quality', 'Ποιότητα')) ?>
                </a>
                <a href="<?= url('/wholesale.php') ?>" class="nav-link <?= $activeNav === 'wholesale' ? 'active' : '' ?>">
                    <?= e(t('Wholesale', 'Χονδρική')) ?>
                </a>
                <a href="<?= url('/recipes.php') ?>" class="nav-link <?= $activeNav === 'recipes' ? 'active' : '' ?>">
                    <?= e(t('Serving Ideas', 'Ιδέες Σερβιρίσματος')) ?>
                </a>
                <a href="<?= url('/contact.php') ?>" class="nav-link <?= $activeNav === 'contact' ? 'active' : '' ?>">
                    <?= e(t('Contact', 'Επικοινωνία')) ?>
                </a>
            </nav>

            <!-- Actions: Language Toggle & CTA -->
            <div class="header-actions">
                <!-- Language Switcher (crawlable & works without JS) -->
                <div class="lang-switcher" role="group" aria-label="<?= e(t('Language Switcher', 'Επιλογή Γλώσσας')) ?>">
                    <a href="<?= e(lang_switch_url('en')) ?>"
                       class="lang-btn <?= CURRENT_LANG === 'en' ? 'active' : '' ?>"
                       lang="en"
                       hreflang="en"
                       aria-label="English"
                       <?= CURRENT_LANG === 'en' ? 'aria-current="true"' : '' ?>>
                        EN
                    </a>
                    <a href="<?= e(lang_switch_url('el')) ?>"
                       class="lang-btn <?= CURRENT_LANG === 'el' ? 'active' : '' ?>"
                       lang="el"
                       hreflang="el"
                       aria-label="Ελληνικά"
                       <?= CURRENT_LANG === 'el' ? 'aria-current="true"' : '' ?>>
                        ΕΛ
                    </a>
                </div>

                <a href="<?= url('/wholesale.php#rfq') ?>" class="btn btn-primary btn-sm header-trade-cta">
                    <?= e(t('Trade Enquiry', 'Εμπορικό Αίτημα')) ?>
                </a>

                <!-- Mobile Hamburger Toggle -->
                <button type="button"
                        class="mobile-nav-toggle"
                        id="mobileNavToggle"
                        aria-label="<?= e(t('Open Navigation Menu', 'Άνοιγμα Μενού Πλοήγησης')) ?>"
                        aria-expanded="false"
                        aria-controls="mobileDrawer">
                    <img src="<?= asset('/assets/icons/menu.svg') ?>" width="26" height="26" alt="" aria-hidden="true">
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Drawer Backdrop -->
    <div class="drawer-backdrop" id="drawerBackdrop"></div>

    <!-- Mobile Navigation Drawer -->
    <div class="mobile-drawer"
         id="mobileDrawer"
         aria-hidden="true"
         role="dialog"
         aria-modal="true"
         aria-label="<?= e(t('Mobile Navigation Menu', 'Μενού Κινητού')) ?>">
        <div class="drawer-header">
            <a href="<?= url('/index.php') ?>" class="brand-logo" aria-label="<?= e(t('Morphakis — Home', 'Μορφάκης — Αρχική')) ?>">
                <img src="<?= asset('/assets/brand/logo-nav.png') ?>" alt="Morphakis" width="140" height="46">
            </a>
            <button type="button"
                    id="drawerCloseBtn"
                    aria-label="<?= e(t('Close Menu', 'Κλείσιμο Μενού')) ?>"
                    style="background:none; border:none; cursor:pointer; padding:0.5rem; min-width:44px; min-height:44px; display:inline-flex; align-items:center; justify-content:center;">
                <img src="<?= asset('/assets/icons/close.svg') ?>" width="24" height="24" alt="" aria-hidden="true">
            </button>
        </div>
        <nav class="drawer-nav" aria-label="<?= e(t('Mobile Navigation', 'Πλοήγηση Κινητού')) ?>">
            <a href="<?= url('/index.php') ?>" class="<?= $activeNav === 'home' ? 'active' : '' ?>">
                <?= e(t('Home', 'Αρχική')) ?>
            </a>
            <a href="<?= url('/products.php') ?>" class="<?= $activeNav === 'products' ? 'active' : '' ?>">
                <?= e(t('Products Range', 'Σειρά Προϊόντων')) ?>
            </a>
            <a href="<?= url('/about.php') ?>" class="<?= $activeNav === 'about' ? 'active' : '' ?>">
                <?= e(t('Our Story Since 1957', 'Η Ιστορία μας (1957)')) ?>
            </a>
            <a href="<?= url('/quality.php') ?>" class="<?= $activeNav === 'quality' ? 'active' : '' ?>">
                <?= e(t('Quality & Production', 'Ποιότητα & Παραγωγή')) ?>
            </a>
            <a href="<?= url('/wholesale.php') ?>" class="<?= $activeNav === 'wholesale' ? 'active' : '' ?>">
                <?= e(t('Wholesale & Foodservice', 'Χονδρική & Εστίαση')) ?>
            </a>
            <a href="<?= url('/recipes.php') ?>" class="<?= $activeNav === 'recipes' ? 'active' : '' ?>">
                <?= e(t('Serving Ideas', 'Ιδέες Σερβιρίσματος')) ?>
            </a>
            <a href="<?= url('/contact.php') ?>" class="<?= $activeNav === 'contact' ? 'active' : '' ?>">
                <?= e(t('Contact Us', 'Επικοινωνία')) ?>
            </a>
        </nav>

        <div style="margin-top:auto; padding-top:2rem; border-top:1px solid var(--border-subtle); display:flex; flex-direction:column; gap:0.75rem;">
            <a href="<?= url('/wholesale.php#rfq') ?>" class="btn btn-primary" style="width:100%;">
                <?= e(t('Wholesale Enquiry', 'Αίτημα Χονδρικής')) ?>
            </a>
            <div style="font-size:0.875rem; color:var(--text-muted); text-align:center; display:flex; flex-direction:column; gap:0.35rem; align-items:center;">
                <span style="display:inline-flex; align-items:center; gap:0.35rem;">
                    <img src="<?= asset('/assets/icons/phone.svg') ?>" width="14" height="14" alt="" aria-hidden="true">
                    <?= COMPANY_PHONE ?>
                </span>
                <span style="display:inline-flex; align-items:center; gap:0.35rem;">
                    <img src="<?= asset('/assets/icons/mail.svg') ?>" width="14" height="14" alt="" aria-hidden="true">
                    <?= COMPANY_EMAIL ?>
                </span>
            </div>
        </div>
    </div>

    <main id="mainContent">
