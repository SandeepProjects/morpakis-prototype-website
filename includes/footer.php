<?php
/**
 * MORPHAKIS CYPRIOT FOODS — FOOTER
 * Comprehensive bilingual footer with microdata & schema
 */
declare(strict_types=1);
?>
    </main>

    <!-- Site Footer -->
    <footer class="site-footer" role="contentinfo">
        <div class="container">
            <div class="footer-grid">
                <!-- Brand & Heritage Column -->
                <div class="footer-brand">
                    <a href="<?= url('/index.php') ?>" aria-label="Morphakis Home">
                        <img src="<?= asset('/assets/brand/morphakis-logo.png') ?>" alt="Morphakis" width="180" height="60">
                    </a>
                    <p>
                        <?= e(t(
                            'Crafting authentic Cypriot flavours, traditional pickles, fine jams and pantry preserves since 1957. Family-owned craftsmanship based in Meneou, Larnaca District.',
                            'Παρασκευάζουμε αυθεντικά κυπριακά τουρσιά, εκλεκτές μαρμελάδες και παραδοσιακά γλυκά του κουταλιού από το 1957. Οικογενειακή παράδοση με έδρα το Μενεού Λάρνακας.'
                        )) ?>
                    </p>
                    <div style="font-size:0.8125rem; color:#8f8576; line-height:1.5;">
                        <strong><?= COMPANY_LEGAL_NAME_EN ?></strong><br>
                        <?= e(t('Registration No:', 'Αρ. Εγγραφής:')) ?> <?= COMPANY_REG_NO ?> (<?= e(t('Inc. 13 July 1977', 'Σύσταση 13 Ιουλίου 1977')) ?>)
                    </div>
                </div>

                <!-- Product Categories -->
                <div class="footer-col">
                    <h4><?= e(t('Product Range', 'Προϊόντα')) ?></h4>
                    <nav class="footer-links" aria-label="Footer Product Categories">
                        <a href="<?= url('/products.php?category=pickles') ?>">
                            <?= e(t('Pickled Products', 'Τουρσιά & Ελιές')) ?>
                        </a>
                        <a href="<?= url('/products.php?category=jams') ?>">
                            <?= e(t('Jams & Marmalades', 'Μαρμελάδες')) ?>
                        </a>
                        <a href="<?= url('/products.php?category=sweets') ?>">
                            <?= e(t('Table Sweets', 'Γλυκά Κουταλιού')) ?>
                        </a>
                        <a href="<?= url('/products.php?category=canned') ?>">
                            <?= e(t('Canned Foods', 'Κονσέρβες')) ?>
                        </a>
                        <a href="<?= url('/products.php?category=sauces') ?>">
                            <?= e(t('Sauces & Condiments', 'Σάλτσες & Μουστάρδες')) ?>
                        </a>
                        <a href="<?= url('/products.php') ?>" style="font-weight:600; color:var(--color-gold);">
                            <?= e(t('View Full Catalogue (39)', 'Πλήρης Κατάλογος (39)')) ?> →
                        </a>
                    </nav>
                </div>

                <!-- Company & Story -->
                <div class="footer-col">
                    <h4><?= e(t('Company', 'Η Εταιρεία')) ?></h4>
                    <nav class="footer-links" aria-label="Footer Company Links">
                        <a href="<?= url('/about.php') ?>">
                            <?= e(t('Our Story Since 1957', 'Η Ιστορία μας (1957)')) ?>
                        </a>
                        <a href="<?= url('/quality.php') ?>">
                            <?= e(t('Quality & Production', 'Ποιότητα & Παραγωγή')) ?>
                        </a>
                        <a href="<?= url('/wholesale.php') ?>">
                            <?= e(t('Wholesale & Foodservice', 'Χονδρική & Εξαγωγές')) ?>
                        </a>
                        <a href="<?= url('/recipes.php') ?>">
                            <?= e(t('Serving Ideas & Meze', 'Ιδέες Σερβιρίσματος')) ?>
                        </a>
                        <a href="<?= url('/contact.php') ?>">
                            <?= e(t('Contact & Inquiries', 'Επικοινωνία')) ?>
                        </a>
                    </nav>
                </div>

                <!-- Contact Details -->
                <div class="footer-col">
                    <h4><?= e(t('Contact Us', 'Επικοινωνία')) ?></h4>
                    <ul class="footer-contact-list">
                        <li>
                            <img src="<?= asset('/assets/icons/location.svg') ?>" width="18" height="18" alt="" aria-hidden="true" style="margin-top:2px;">
                            <span><?= e(t(COMPANY_ADDRESS_EN, COMPANY_ADDRESS_EL)) ?></span>
                        </li>
                        <li>
                            <img src="<?= asset('/assets/icons/phone.svg') ?>" width="18" height="18" alt="" aria-hidden="true" style="margin-top:2px;">
                            <a href="tel:<?= str_replace(' ', '', COMPANY_PHONE) ?>" style="color:#dfd7c8;">
                                <?= COMPANY_PHONE ?>
                            </a>
                        </li>
                        <li>
                            <img src="<?= asset('/assets/icons/fax.svg') ?>" width="18" height="18" alt="" aria-hidden="true" style="margin-top:2px;">
                            <span>Fax: <?= COMPANY_FAX ?></span>
                        </li>
                        <li>
                            <img src="<?= asset('/assets/icons/mail.svg') ?>" width="18" height="18" alt="" aria-hidden="true" style="margin-top:2px;">
                            <a href="mailto:<?= COMPANY_EMAIL ?>" style="color:#dfd7c8;">
                                <?= COMPANY_EMAIL ?>
                            </a>
                        </li>
                    </ul>

                    <div style="margin-top:1.25rem;">
                        <a href="<?= url('/wholesale.php') ?>" class="btn btn-secondary btn-sm" style="width:100%; border-color:rgba(255,255,255,0.2); background:rgba(255,255,255,0.06); color:#fff;">
                            <?= e(t('Request Wholesale Price List', 'Ζήτηση Τιμοκαταλόγου')) ?>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Footer Bottom / Copyright -->
            <div class="footer-bottom">
                <div>
                    &copy; <?= date('Y') ?> <?= COMPANY_LEGAL_NAME_EN ?>. <?= e(t('All rights reserved.', 'Με επιφύλαξη παντός δικαιώματος.')) ?>
                    <span style="display:inline-block; margin-left:0.5rem; color:#7c887a;">
                        · <?= e(t('Authentic Cyprus Product', 'Αυθεντικό Κυπριακό Προϊόν')) ?>
                    </span>
                </div>
                <div class="footer-legal-links">
                    <a href="<?= url('/privacy.php') ?>"><?= e(t('Privacy Policy', 'Πολιτική Απορρήτου')) ?></a>
                    <a href="<?= url('/terms.php') ?>"><?= e(t('Terms of Use', 'Όροι Χρήσης')) ?></a>
                    <a href="<?= url('/contact.php') ?>"><?= e(t('Support', 'Υποστήριξη')) ?></a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Schema.org Organization Structured Data -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "FoodEstablishment",
      "name": "Morphakis",
      "legalName": "<?= COMPANY_LEGAL_NAME_EN ?>",
      "foundingDate": "1957",
      "description": "Cypriot food manufacturer producing traditional pickles, olives, capers, jams, and pantry preserves.",
      "url": "https://morpakis.com",
      "logo": "https://morpakis.com<?= asset('/assets/brand/morphakis-logo.png') ?>",
      "image": "https://morpakis.com<?= asset('/assets/lifestyle/hero-olives-meze.webp') ?>",
      "telephone": "<?= COMPANY_PHONE ?>",
      "faxNumber": "<?= COMPANY_FAX ?>",
      "email": "<?= COMPANY_EMAIL ?>",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "7000 Meneou",
        "addressLocality": "Larnaca",
        "addressCountry": "CY"
      }
    }
    </script>

    <!-- Main JavaScript Application -->
    <script src="<?= asset('/js/main.js') ?>" defer></script>
</body>
</html>
