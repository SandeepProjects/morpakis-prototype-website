<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$pageTitle = $pageTitle ?? (SITE_NAME . ' | ' . t(SITE_TAGLINE_EN, SITE_TAGLINE_EL));
$pageDescription = $pageDescription ?? t(
    'Morphakis is an established Cypriot food manufacturer in the Larnaca district producing authentic pickles, olives, capers, jams and pantry preserves since 1957. Retail & wholesale trade enquiries welcome.',
    'Η κονσερβοποιία Μορφάκης παράγει επιτυχημένα παραδοσιακά κυπριακά τουρσιά, ελιές, καππάρι, μαρμελάδες και γλυκά του κουταλιού από το 1957. Δεχόμαστε παραγγελίες λιανικής και χονδρικής.'
);
$pageOgImage = $pageOgImage ?? asset('/assets/lifestyle/hero-olives-meze.webp');
$canonicalUrl = $canonicalUrl ?? ('https://morpakis.com' . $_SERVER['REQUEST_URI']);
$activeNav = $activeNav ?? 'home';
?>
<!DOCTYPE html>
<html lang="<?= e(CURRENT_LANG) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <link rel="canonical" href="<?= e($canonicalUrl) ?>">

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

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= asset('/assets/brand/logo-nav.png') ?>">

    <!-- Stylesheets -->
    <link rel="stylesheet" href="<?= asset('/css/style.css') ?>">
</head>
<body>
    <!-- Skip to Content Accessibility Link -->
    <a href="#mainContent" class="skip-link" style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;z-index:9999;" onfocus="this.style.position='static';this.style.width='auto';this.style.height='auto';">
        <?= e(t('Skip to main content', 'Μετάβαση στο κύριο περιεχόμενο')) ?>
    </a>

    <!-- Top Notice / Contact Bar -->
    <div class="header-topbar">
        <div class="container topbar-content">
            <div class="topbar-heritage">
                <span>📍 <?= e(t('Produced in Meneou, Larnaca · Family Tradition Since 1957', 'Παραγωγή στο Μενεού, Λάρνακα · Οικογενειακή Παράδοση από το 1957')) ?></span>
            </div>
            <div class="topbar-contact">
                <a href="tel:<?= str_replace(' ', '', COMPANY_PHONE) ?>">
                    <img src="<?= asset('/assets/icons/phone.svg') ?>" width="14" height="14" alt="" aria-hidden="true">
                    <?= COMPANY_PHONE ?>
                </a>
                <a href="mailto:<?= COMPANY_EMAIL ?>">
                    <img src="<?= asset('/assets/icons/mail.svg') ?>" width="14" height="14" alt="" aria-hidden="true">
                    <?= COMPANY_EMAIL ?>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Navigation Header -->
    <header class="site-header">
        <div class="container header-container">
            <!-- Brand Logo -->
            <a href="<?= url('/index.php') ?>" class="brand-logo" aria-label="Morphakis - Home">
                <img src="<?= asset('/assets/brand/logo-nav.png') ?>" alt="Morphakis" width="180" height="60">
            </a>

            <!-- Desktop Navigation -->
            <nav class="nav-desktop" aria-label="Main Navigation">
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
                    <?= e(t('Recipes', 'Συνταγές')) ?>
                </a>
                <a href="<?= url('/contact.php') ?>" class="nav-link <?= $activeNav === 'contact' ? 'active' : '' ?>">
                    <?= e(t('Contact', 'Επικοινωνία')) ?>
                </a>
            </nav>

            <!-- Actions: Language Toggle & CTA -->
            <div class="header-actions">
                <!-- Language Switcher -->
                <div class="lang-switcher" role="group" aria-label="Language Switcher">
                    <button type="button" class="lang-btn <?= CURRENT_LANG === 'en' ? 'active' : '' ?>" data-lang="en" aria-label="English Language">
                        EN
                    </button>
                    <button type="button" class="lang-btn <?= CURRENT_LANG === 'el' ? 'active' : '' ?>" data-lang="el" aria-label="Ελληνική Γλώσσα">
                        ΕΛ
                    </button>
                </div>

                <a href="<?= url('/wholesale.php') ?>" class="btn btn-primary btn-sm header-trade-cta">
                    <?= e(t('Trade Enquiry', 'Εμπορική Ζήτηση')) ?>
                </a>

                <!-- Mobile Hamburger Toggle -->
                <button type="button" class="mobile-nav-toggle" id="mobileNavToggle" aria-label="Open Navigation Menu" aria-expanded="false" aria-controls="mobileDrawer">
                    <img src="<?= asset('/assets/icons/menu.svg') ?>" width="26" height="26" alt="" aria-hidden="true">
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Drawer Backdrop -->
    <div class="drawer-backdrop" id="drawerBackdrop"></div>

    <!-- Mobile Navigation Drawer -->
    <div class="mobile-drawer" id="mobileDrawer" aria-hidden="true" role="dialog" aria-modal="true">
        <div class="drawer-header">
            <a href="<?= url('/index.php') ?>" class="brand-logo">
                <img src="<?= asset('/assets/brand/logo-nav.png') ?>" alt="Morphakis" width="140" height="46">
            </a>
            <button type="button" id="drawerCloseBtn" aria-label="Close Menu" style="background:none; border:none; cursor:pointer; padding:0.5rem;">
                <img src="<?= asset('/assets/icons/close.svg') ?>" width="24" height="24" alt="" aria-hidden="true">
            </button>
        </div>
        <nav class="drawer-nav">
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
                <?= e(t('Quality & Facilities', 'Ποιότητα & Παραγωγή')) ?>
            </a>
            <a href="<?= url('/wholesale.php') ?>" class="<?= $activeNav === 'wholesale' ? 'active' : '' ?>">
                <?= e(t('Wholesale & Export', 'Χονδρική & Εξαγωγές')) ?>
            </a>
            <a href="<?= url('/recipes.php') ?>" class="<?= $activeNav === 'recipes' ? 'active' : '' ?>">
                <?= e(t('Serving Ideas & Meze', 'Ιδέες Σερβιρίσματος & Μεζέ')) ?>
            </a>
            <a href="<?= url('/contact.php') ?>" class="<?= $activeNav === 'contact' ? 'active' : '' ?>">
                <?= e(t('Contact Us', 'Επικοινωνία')) ?>
            </a>
        </nav>

        <div style="margin-top:auto; padding-top:2rem; border-top:1px solid var(--border-subtle); display:flex; flex-direction:column; gap:0.75rem;">
            <a href="<?= url('/wholesale.php') ?>" class="btn btn-primary" style="width:100%;">
                <?= e(t('Wholesale Enquiry', 'Ζήτηση Χονδρικής')) ?>
            </a>
            <div style="font-size:0.875rem; color:var(--text-muted); text-align:center;">
                📞 <?= COMPANY_PHONE ?><br>
                ✉️ <?= COMPANY_EMAIL ?>
            </div>
        </div>
    </div>

    <main id="mainContent">
