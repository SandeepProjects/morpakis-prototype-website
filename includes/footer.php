<?php
/**
 * MORPHAKIS CYPRIOT FOODS — FOOTER
 * Comprehensive bilingual footer with Organization Schema.org
 */
declare(strict_types=1);

$footerCounts = get_category_counts();
$footerLegalName = t(COMPANY_LEGAL_NAME_EN, COMPANY_LEGAL_NAME_EL);
?>
    </main>

    <!-- Site Footer -->
    <footer class="site-footer" role="contentinfo">
        <div class="container">
            <div class="footer-grid">
                <!-- Brand & Heritage Column -->
                <div class="footer-brand">
                    <a href="<?= url('/index.php') ?>" aria-label="<?= e(t('Morphakis — Home', 'Μορφάκης — Αρχική')) ?>">
                        <img src="<?= asset('/assets/brand/logo-nav.png') ?>" alt="Morphakis" width="180" height="60">
                    </a>
                    <p>
                        <?= e(t(
                            'Producing traditional Cypriot pickles, olives, jams, canned foods, sauces, and table sweets since 1957. Family-owned food production in Meneou, Larnaca.',
                            'Παρασκευάζουμε παραδοσιακά κυπριακά τουρσιά, ελιές, μαρμελάδες, κονσέρβες, σάλτσες και γλυκά του κουταλιού από το 1957. Οικογενειακή παραγωγή στο Μενεού Λάρνακας.'
                        )) ?>
                    </p>
                    <div style="font-size:0.8125rem; color:#b5ac9b; line-height:1.5;">
                        <strong><?= e($footerLegalName) ?></strong><br>
                        <?= e(t('Registration No:', 'Αρ. Εγγραφής:')) ?> <?= COMPANY_REG_NO ?> (<?= e(t('Inc. ' . COMPANY_INCORPORATED_DATE_EN, 'Σύσταση ' . COMPANY_INCORPORATED_DATE_EL)) ?>)
                    </div>
                </div>

                <!-- Product Categories -->
                <div class="footer-col">
                    <h2 class="footer-col-title"><?= e(t('Product Range', 'Προϊόντα')) ?></h2>
                    <nav class="footer-links" aria-label="<?= e(t('Footer Product Categories', 'Κατηγορίες Προϊόντων Υποσέλιδου')) ?>">
                        <a href="<?= url('/products.php?category=pickles') ?>">
                            <?= e(t('Pickled Products', 'Τουρσιά & Ελιές')) ?> (<?= $footerCounts['pickles'] ?>)
                        </a>
                        <a href="<?= url('/products.php?category=jams') ?>">
                            <?= e(t('Jams & Marmalades', 'Μαρμελάδες')) ?> (<?= $footerCounts['jams'] ?>)
                        </a>
                        <a href="<?= url('/products.php?category=sweets') ?>">
                            <?= e(t('Table Sweets', 'Γλυκά Κουταλιού')) ?> (<?= $footerCounts['sweets'] ?>)
                        </a>
                        <a href="<?= url('/products.php?category=canned') ?>">
                            <?= e(t('Canned Foods', 'Κονσέρβες')) ?> (<?= $footerCounts['canned'] ?>)
                        </a>
                        <a href="<?= url('/products.php?category=sauces') ?>">
                            <?= e(t('Sauces & Condiments', 'Σάλτσες & Καρυκεύματα')) ?> (<?= $footerCounts['sauces'] ?>)
                        </a>
                        <a href="<?= url('/products.php') ?>" style="font-weight:600; color:var(--color-gold);">
                            <?= e(t('View Full Catalogue (' . $footerCounts['all'] . ')', 'Πλήρης Κατάλογος (' . $footerCounts['all'] . ')')) ?> →
                        </a>
                        <a href="<?= url('/products.php#catalogues') ?>">
                            <?= e(t('Download Catalogue PDFs', 'Λήψη Καταλόγων PDF')) ?>
                        </a>
                    </nav>
                </div>

                <!-- Company & Story -->
                <div class="footer-col">
                    <h2 class="footer-col-title"><?= e(t('Company', 'Η Εταιρεία')) ?></h2>
                    <nav class="footer-links" aria-label="<?= e(t('Footer Company Links', 'Εταιρικοί Σύνδεσμοι Υποσέλιδου')) ?>">
                        <a href="<?= url('/about.php') ?>">
                            <?= e(t('Our Story Since 1957', 'Η Ιστορία μας (1957)')) ?>
                        </a>
                        <a href="<?= url('/quality.php') ?>">
                            <?= e(t('Quality & Production', 'Ποιότητα & Παραγωγή')) ?>
                        </a>
                        <a href="<?= url('/wholesale.php') ?>">
                            <?= e(t('Wholesale & Foodservice', 'Χονδρική & Εστίαση')) ?>
                        </a>
                        <a href="<?= url('/recipes.php') ?>">
                            <?= e(t('Serving Ideas', 'Ιδέες Σερβιρίσματος')) ?>
                        </a>
                        <a href="<?= url('/contact.php') ?>">
                            <?= e(t('Contact & Enquiries', 'Επικοινωνία')) ?>
                        </a>
                    </nav>
                </div>

                <!-- Contact Details -->
                <div class="footer-col">
                    <h2 class="footer-col-title"><?= e(t('Contact Us', 'Επικοινωνία')) ?></h2>
                    <ul class="footer-contact-list">
                        <li>
                            <img src="<?= asset('/assets/icons/location.svg') ?>" class="icon-light" width="18" height="18" alt="" aria-hidden="true" style="margin-top:2px;">
                            <span><?= e(t(COMPANY_ADDRESS_EN, COMPANY_ADDRESS_EL)) ?></span>
                        </li>
                        <li>
                            <img src="<?= asset('/assets/icons/phone.svg') ?>" class="icon-light" width="18" height="18" alt="" aria-hidden="true" style="margin-top:2px;">
                            <a href="tel:<?= str_replace(' ', '', COMPANY_PHONE) ?>" style="color:#dfd7c8;">
                                <?= COMPANY_PHONE ?>
                            </a>
                        </li>
                        <li>
                            <img src="<?= asset('/assets/icons/fax.svg') ?>" class="icon-light" width="18" height="18" alt="" aria-hidden="true" style="margin-top:2px;">
                            <span><?= e(t('Fax:', 'Φαξ:')) ?> <?= COMPANY_FAX ?></span>
                        </li>
                        <li>
                            <img src="<?= asset('/assets/icons/mail.svg') ?>" class="icon-light" width="18" height="18" alt="" aria-hidden="true" style="margin-top:2px;">
                            <a href="mailto:<?= COMPANY_EMAIL ?>" style="color:#dfd7c8;">
                                <?= COMPANY_EMAIL ?>
                            </a>
                        </li>
                    </ul>

                    <div style="margin-top:1.25rem;">
                        <a href="<?= url('/wholesale.php#rfq') ?>" class="btn btn-secondary btn-sm" style="width:100%; border-color:rgba(255,255,255,0.25); background:rgba(255,255,255,0.08); color:#ffffff;">
                            <?= e(t('Request Trade Information', 'Ζήτηση Εμπορικής Προσφοράς')) ?>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Footer Bottom / Copyright -->
            <div class="footer-bottom">
                <div>
                    &copy; <?= date('Y') ?> <?= e($footerLegalName) ?>. <?= e(t('All rights reserved.', 'Με επιφύλαξη παντός δικαιώματος.')) ?>
                    <span style="display:inline-block; margin-left:0.5rem; color:#b5ac9b;">
                        · <?= e(t('Meneou, Larnaca · Since 1957', 'Μενεού, Λάρνακα · Από το 1957')) ?>
                    </span>
                </div>
                <div class="footer-legal-links">
                    <a href="<?= url('/privacy.php') ?>"><?= e(t('Privacy Policy', 'Πολιτική Απορρήτου')) ?></a>
                    <a href="<?= url('/terms.php') ?>"><?= e(t('Terms of Use', 'Όροι Χρήσης')) ?></a>
                    <a href="<?= url('/contact.php') ?>"><?= e(t('Contact', 'Επικοινωνία')) ?></a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Schema.org Organization Structured Data -->
    <script type="application/ld+json">
    <?= json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => SITE_NAME,
        'legalName' => COMPANY_LEGAL_NAME_EN,
        'foundingDate' => '1957',
        'description' => 'Cypriot food manufacturer producing traditional pickles, olives, capers, jams, canned foods, sauces, and Cyprus table sweets.',
        'url' => abs_url('/index.php'),
        'logo' => abs_asset_clean('/assets/brand/logo-nav.png'),
        'image' => abs_asset_clean('/assets/lifestyle/hero-olives-meze.webp'),
        'telephone' => COMPANY_PHONE,
        'faxNumber' => COMPANY_FAX,
        'email' => COMPANY_EMAIL,
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => 'Meneou, Larnaca',
            'postalCode' => '7000',
            'addressCountry' => 'CY',
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
    </script>

    <!-- Main JavaScript Application -->
    <script src="<?= asset('/js/main.js') ?>" defer></script>
</body>
</html>
