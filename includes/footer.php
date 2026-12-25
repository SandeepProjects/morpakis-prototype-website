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
                        <picture>
                            <source srcset="<?= asset('/assets/brand/logo-nav.webp') ?>" type="image/webp">
                            <img src="<?= asset('/assets/brand/logo-nav.png') ?>" alt="Morphakis" width="100" height="44" loading="lazy" decoding="async">
                        </picture>
                    </a>
                    <p>
                        <?= e(t(
                            'Producing traditional Cypriot pickles, olives, jams, canned foods, sauces, and table sweets since 1957. Family-owned food production in Kiti, Larnaca.',
                            'Παρασκευάζουμε παραδοσιακά κυπριακά τουρσιά, ελιές, μαρμελάδες, κονσέρβες, σάλτσες και γλυκά του κουταλιού από το 1957. Οικογενειακή παραγωγή στο Κίτι Λάρνακας.'
                        )) ?>
                    </p>
                    <div class="footer-legal-meta">
                        <strong><?= e($footerLegalName) ?></strong><br>
                        <?= e(t('Registration No:', 'Αρ. Εγγραφής:')) ?> <?= COMPANY_REG_NO ?> (<?= e(t('Inc. ' . COMPANY_INCORPORATED_DATE_EN, 'Σύσταση ' . COMPANY_INCORPORATED_DATE_EL)) ?>)
                    </div>
                </div>

                <!-- Product Categories -->
                <div class="footer-col">
                    <h2 class="footer-col-title"><?= e(t('Product range', 'Προϊόντα')) ?></h2>
                    <nav class="footer-links" aria-label="<?= e(t('Footer Product Categories', 'Κατηγορίες Προϊόντων Υποσέλιδου')) ?>">
                        <a href="<?= url('/products.php?category=pickles') ?>">
                            <?= e(t('Pickled products', 'Τουρσιά & ελιές')) ?> (<?= $footerCounts['pickles'] ?>)
                        </a>
                        <a href="<?= url('/products.php?category=jams') ?>">
                            <?= e(t('Jams & marmalades', 'Μαρμελάδες')) ?> (<?= $footerCounts['jams'] ?>)
                        </a>
                        <a href="<?= url('/products.php?category=sweets') ?>">
                            <?= e(t('Table sweets', 'Γλυκά κουταλιού')) ?> (<?= $footerCounts['sweets'] ?>)
                        </a>
                        <a href="<?= url('/products.php?category=canned') ?>">
                            <?= e(t('Canned foods', 'Κονσέρβες')) ?> (<?= $footerCounts['canned'] ?>)
                        </a>
                        <a href="<?= url('/products.php?category=sauces') ?>">
                            <?= e(t('Sauces & condiments', 'Σάλτσες & καρυκεύματα')) ?> (<?= $footerCounts['sauces'] ?>)
                        </a>
                        <a href="<?= url('/products.php') ?>" class="footer-highlight-link">
                            <span><?= e(t('Browse products (' . $footerCounts['all'] . ')', 'Όλα τα προϊόντα (' . $footerCounts['all'] . ')')) ?></span>
                            <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" class="icon-light" width="14" height="14" alt="" aria-hidden="true">
                        </a>
                        <a href="<?= url('/products.php#catalogues') ?>">
                            <?= e(t('Catalogue PDFs', 'Κατάλογοι PDF')) ?>
                        </a>
                    </nav>
                </div>

                <!-- Company & Story -->
                <div class="footer-col">
                    <h2 class="footer-col-title"><?= e(t('Company', 'Η εταιρεία')) ?></h2>
                    <nav class="footer-links" aria-label="<?= e(t('Footer Company Links', 'Εταιρικοί Σύνδεσμοι Υποσέλιδου')) ?>">
                        <a href="<?= url('/about.php') ?>">
                            <?= e(t('Our story', 'Η ιστορία μας')) ?>
                        </a>
                        <a href="<?= url('/quality.php') ?>">
                            <?= e(t('Quality & production', 'Ποιότητα & παραγωγή')) ?>
                        </a>
                        <a href="<?= url('/wholesale.php') ?>">
                            <?= e(t('Wholesale & foodservice', 'Χονδρική & εστίαση')) ?>
                        </a>
                        <a href="<?= url('/where-to-buy.php') ?>">
                            <?= e(t('Where to buy', 'Σημεία πώλησης')) ?>
                        </a>
                        <a href="<?= url('/recipes.php') ?>">
                            <?= e(t('Serving ideas', 'Ιδέες σερβιρίσματος')) ?>
                        </a>
                        <a href="<?= url('/guides.php') ?>">
                            <?= e(t('Guides', 'Οδηγοί')) ?>
                        </a>
                        <a href="<?= url('/contact.php') ?>">
                            <?= e(t('Contact', 'Επικοινωνία')) ?>
                        </a>
                    </nav>
                </div>

                <!-- Contact Details -->
                <div class="footer-col">
                    <h2 class="footer-col-title"><?= e(t('Contact us', 'Επικοινωνία')) ?></h2>
                    <ul class="footer-contact-list">
                        <li>
                            <img src="<?= asset('/assets/icons/location.svg') ?>" class="icon-light" width="18" height="18" alt="" aria-hidden="true">
                            <span><?= e(t(COMPANY_ADDRESS_EN, COMPANY_ADDRESS_EL)) ?></span>
                        </li>
                        <li>
                            <img src="<?= asset('/assets/icons/phone.svg') ?>" class="icon-light" width="18" height="18" alt="" aria-hidden="true">
                            <a href="tel:<?= str_replace(' ', '', COMPANY_PHONE) ?>">
                                <?= COMPANY_PHONE ?>
                            </a>
                        </li>
                        <li>
                            <img src="<?= asset('/assets/icons/fax.svg') ?>" class="icon-light" width="18" height="18" alt="" aria-hidden="true">
                            <span><?= e(t('Fax:', 'Φαξ:')) ?> <?= COMPANY_FAX ?></span>
                        </li>
                        <li>
                            <img src="<?= asset('/assets/icons/mail.svg') ?>" class="icon-light" width="18" height="18" alt="" aria-hidden="true">
                            <a href="mailto:<?= COMPANY_EMAIL ?>">
                                <?= COMPANY_EMAIL ?>
                            </a>
                        </li>
                    </ul>

                    <div class="footer-cta-wrap">
                        <a href="<?= url('/wholesale.php#rfq') ?>" class="btn btn-ghost-dark btn-sm btn-block">
                            <?= e(t('Trade enquiry', 'Αίτημα χονδρικής')) ?>
                        </a>
                    </div>

                    <?php if (SOCIAL_FACEBOOK !== '' || SOCIAL_INSTAGRAM !== '' || GOOGLE_REVIEWS_URL !== ''): ?>
                        <div class="footer-social-row" aria-label="<?= e(t('Social media and reviews', 'Κοινωνικά δίκτυα και κριτικές')) ?>">
                            <?php if (SOCIAL_FACEBOOK !== ''): ?>
                                <a href="<?= e(SOCIAL_FACEBOOK) ?>" target="_blank" rel="noopener noreferrer" class="footer-social-link" aria-label="Facebook">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                                    <span>Facebook</span>
                                </a>
                            <?php endif; ?>
                            <?php if (SOCIAL_INSTAGRAM !== ''): ?>
                                <a href="<?= e(SOCIAL_INSTAGRAM) ?>" target="_blank" rel="noopener noreferrer" class="footer-social-link" aria-label="Instagram">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                                    <span>Instagram</span>
                                </a>
                            <?php endif; ?>
                            <?php if (GOOGLE_REVIEWS_URL !== ''): ?>
                                <a href="<?= e(GOOGLE_REVIEWS_URL) ?>" target="_blank" rel="noopener noreferrer" class="footer-social-link">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                    <span><?= e(t('Google reviews', 'Κριτικές Google')) ?></span>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Footer Bottom / Copyright -->
            <div class="footer-bottom">
                <div class="footer-bottom-meta">
                    <span>&copy; <?= date('Y') ?> <?= e($footerLegalName) ?>. <?= e(t('All rights reserved.', 'Με επιφύλαξη παντός δικαιώματος.')) ?></span>
                    <div class="footer-legal-links">
                        <a href="<?= url('/privacy.php') ?>"><?= e(t('Privacy policy', 'Πολιτική απορρήτου')) ?></a>
                        <a href="<?= url('/terms.php') ?>"><?= e(t('Terms of use', 'Όροι χρήσης')) ?></a>
                        <a href="<?= url('/contact.php') ?>"><?= e(t('Contact', 'Επικοινωνία')) ?></a>
                    </div>
                </div>
                <div class="footer-credit">
                    Design and build by <a href="https://sandeep-gautam.com" target="_blank" rel="noopener noreferrer nofollow">Sandeep Gautam</a>
                    <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" class="icon-light" width="13" height="13" alt="" aria-hidden="true">
                </div>
            </div>
        </div>
    </footer>

    <!-- Schema.org Organization & WebSite Structured Data -->
    <script type="application/ld+json">
    <?= json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Organization',
                '@id' => abs_url('/index.php') . '#organization',
                'name' => SITE_NAME,
                'legalName' => COMPANY_LEGAL_NAME_EN,
                'foundingDate' => '1957',
                'description' => 'Cypriot food manufacturer producing traditional pickles, olives, capers, jams, canned foods, sauces, and Cyprus table sweets.',
                'url' => abs_url('/index.php'),
                'logo' => abs_asset_clean('/assets/brand/logo-nav.png'),
                'image' => abs_asset_clean('/assets/products/pimento-stuffed-olives.png'),
                'telephone' => COMPANY_PHONE,
                'faxNumber' => COMPANY_FAX,
                'email' => COMPANY_EMAIL,
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressLocality' => 'Kiti, Larnaca',
                    'postalCode' => '7550',
                    'addressCountry' => 'CY',
                ],
            ],
            [
                '@type' => 'WebSite',
                '@id' => abs_url('/index.php') . '#website',
                'name' => SITE_NAME,
                'url' => abs_url('/index.php'),
                'inLanguage' => ['en', 'el'],
                'publisher' => [
                    '@id' => abs_url('/index.php') . '#organization',
                ],
            ],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT) ?>
    </script>

    <!-- Main JavaScript Application -->
    <script src="<?= asset('/js/main.min.js') ?>" defer></script>
</body>
</html>
