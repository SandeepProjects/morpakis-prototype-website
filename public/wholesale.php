<?php
/**
 * MORPHAKIS CYPRIOT FOODS — WHOLESALE & FOODSERVICE
 * Honest B2B packaging overview grounded in catalogue data + complete bilingual RFQ form
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

$pageTitle = t('Wholesale & Foodservice Supply', 'Χονδρική & Επαγγελματική Τροφοδοσία') . ' | ' . SITE_NAME;
$pageDescription = t(
    'Morphakis wholesale and foodservice packaging: retail jars and bottles, catering cans and jars, and bulk buckets and barrels on selected lines. Request trade information.',
    'Χονδρική και επαγγελματική τροφοδοσία Μορφάκης: βάζα και φιάλες λιανικής, συσκευασίες εστίασης και μεγάλοι περιέκτες σε επιλεγμένους κωδικούς.'
);
$activeNav = 'wholesale';

// Pre-fill from query parameter if directed from product page
$prefillProductSlug = trim((string)($_GET['product'] ?? ''));
$prefillProduct = $prefillProductSlug !== '' ? find_product_by_slug($prefillProductSlug) : null;
$prefillName = $prefillProduct
    ? (CURRENT_LANG === 'el' ? $prefillProduct['name_el'] : $prefillProduct['name_en'])
    : '';

// Flash messages & field errors
$flashSuccess = $_SESSION['flash_success'] ?? null;
$flashError = $_SESSION['flash_error'] ?? null;
$formData = $_SESSION['form_data'] ?? [];
$fieldErrors = $_SESSION['form_errors'] ?? [];
unset($_SESSION['flash_success'], $_SESSION['flash_error'], $_SESSION['form_data'], $_SESSION['form_errors']);

record_form_render_time('wholesale');

$selectedCategory = (string)($formData['category'] ?? 'supermarket');
$selectedPackPref = (string)($formData['pack_preference'] ?? 'mixed');
$selectedReplyMethod = (string)($formData['preferred_reply'] ?? 'email');

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Header -->
<div class="section section-cream" style="padding-top:clamp(3rem, 6vw, 5rem); padding-bottom:2.5rem; border-bottom:1px solid var(--border-subtle);">
    <div class="container" style="max-width:900px; text-align:center;">
        <span class="section-eyebrow"><?= e(t('Trade & Foodservice', 'Εμπορικές Συνεργασίες')) ?></span>
        <h1 style="font-family:var(--font-heading); font-size:clamp(2.25rem, 4.5vw, 3.5rem); font-weight:800; line-height:1.15; margin-bottom:1rem;">
            <?= e(t('Wholesale & Foodservice Supply', 'Χονδρική & Επαγγελματική Τροφοδοσία')) ?>
        </h1>
        <p style="font-size:1.125rem; color:var(--text-muted); line-height:1.7;">
            <?= e(t(
                'Supplying retail jars and bottles alongside catering and bulk packs across our five product categories. Contact our sales office in Meneou to discuss product availability, pack options, and trade terms.',
                'Διαθέτουμε συσκευασίες λιανικής καθώς και επαγγελματικές συσκευασίες εστίασης και χονδρικής στις πέντε κατηγορίες προϊόντων μας. Επικοινωνήστε με το γραφείο μας στο Μενεού για διαθεσιμότητα και εμπορικούς όρους.'
            )) ?>
        </p>
    </div>
</div>

<!-- Sector Breakdown -->
<section class="section section-white">
    <div class="container">
        <div class="section-header">
            <span class="section-eyebrow"><?= e(t('Who We Serve', 'Επαγγελματικοί Κλάδοι')) ?></span>
            <h2 class="section-title">
                <?= e(t('Formats for Retail, Kitchens & Trade', 'Συσκευασίες για Λιανική, Εστίαση & Εμπόριο')) ?>
            </h2>
        </div>

        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:1.75rem; margin-bottom:4rem;">
            <!-- Sector 1 -->
            <div style="background:var(--bg-cream-soft); border:1px solid var(--border-subtle); border-radius:var(--radius-md); padding:2rem;">
                <div class="category-icon" style="background:var(--color-crimson-light); color:var(--color-crimson);">
                    <img src="<?= asset('/assets/icons/building.svg') ?>" width="24" height="24" alt="" aria-hidden="true">
                </div>
                <h3 style="font-family:var(--font-heading); font-size:1.25rem; font-weight:700; margin-bottom:0.5rem;">
                    <?= e(t('Supermarkets & Retail Grocers', 'Υπεραγορές & Λιανική')) ?>
                </h3>
                <p style="font-size:0.9375rem; color:var(--text-muted); line-height:1.6;">
                    <?= e(t(
                        'Consumer glass jars, tins, and bottles across pickles (200g–1 kg), jams (240g–360g), table sweets (425g–1 kg), canned foods (400g–1400g), and sauces (190 ml–1000 ml).',
                        'Συσκευασίες λιανικής για το ράφι: τουρσιά (200g–1 kg), μαρμελάδες (240g–360g), γλυκά κουταλιού (425g–1 kg), κονσέρβες (400g–1400g) και σάλτσες (190 ml–1000 ml).'
                    )) ?>
                </p>
            </div>

            <!-- Sector 2 -->
            <div style="background:var(--bg-cream-soft); border:1px solid var(--border-subtle); border-radius:var(--radius-md); padding:2rem;">
                <div class="category-icon" style="background:var(--color-olive-light); color:var(--color-olive-dark);">
                    <img src="<?= asset('/assets/icons/utensils.svg') ?>" width="24" height="24" alt="" aria-hidden="true">
                </div>
                <h3 style="font-family:var(--font-heading); font-size:1.25rem; font-weight:700; margin-bottom:0.5rem;">
                    <?= e(t('Restaurants, Tavernas & Catering', 'Εστιατόρια, Ταβέρνες & Catering')) ?>
                </h3>
                <p style="font-size:0.9375rem; color:var(--text-muted); line-height:1.6;">
                    <?= e(t(
                        'Foodservice jars, cans, and bottles (1.4 kg–5 kg) including 2.5 kg pickled vegetables, 3 kg hummus and artichoke cans, 5 kg pizza sauce, and 4 kg–12 kg drained vine leaves.',
                        'Επαγγελματικές συσκευασίες (1.4 kg–5 kg): τουρσιά 2.5 kg, χούμμοι και αγκινάρες 3 kg, σάλτσα πίτσας 5 kg και αμπελόφυλλα άλμης 4 kg–12 kg στραγγισμένα.'
                    )) ?>
                </p>
            </div>

            <!-- Sector 3 -->
            <div style="background:var(--bg-cream-soft); border:1px solid var(--border-subtle); border-radius:var(--radius-md); padding:2rem;">
                <div class="category-icon" style="background:var(--color-gold-light); color:var(--color-gold-dark);">
                    <img src="<?= asset('/assets/icons/jar.svg') ?>" width="24" height="24" alt="" aria-hidden="true">
                </div>
                <h3 style="font-family:var(--font-heading); font-size:1.25rem; font-weight:700; margin-bottom:0.5rem;">
                    <?= e(t('Bakeries & Confectioners', 'Αρτοποιεία & Ζαχαροπλαστεία')) ?>
                </h3>
                <p style="font-size:0.9375rem; color:var(--text-muted); line-height:1.6;">
                    <?= e(t(
                        '3 kg and 14 kg plastic catering jam buckets (normal, oven-type, and diabetic-dietetic options noted in our Jams catalogue), plus 3.4 kg table sweets on selected lines.',
                        'Κουβάδες μαρμελάδας 3 kg και 14 kg (συνήθεις, φούρνου και διαβητικές επιλογές όπως αναγράφονται στον κατάλογο), καθώς και γλυκά κουταλιού 3.4 kg σε επιλεγμένες γεύσεις.'
                    )) ?>
                </p>
            </div>

            <!-- Sector 4 -->
            <div style="background:var(--bg-cream-soft); border:1px solid var(--border-subtle); border-radius:var(--radius-md); padding:2rem;">
                <div class="category-icon" style="background:#edf5e8; color:var(--color-leaf);">
                    <img src="<?= asset('/assets/icons/globe.svg') ?>" width="24" height="24" alt="" aria-hidden="true">
                </div>
                <h3 style="font-family:var(--font-heading); font-size:1.25rem; font-weight:700; margin-bottom:0.5rem;">
                    <?= e(t('Distributors & Export Enquiries', 'Διανομείς & Ερωτήματα Εξαγωγών')) ?>
                </h3>
                <p style="font-size:0.9375rem; color:var(--text-muted); line-height:1.6;">
                    <?= e(t(
                        'Ask us directly about distributor supply, export arrangements, palletisation, and required trade documentation for your destination.',
                        'Ρωτήστε μας απευθείας για εμπορική διανομή, δυνατότητες εξαγωγής, παλετοποίηση και τα απαραίτητα εμπορικά έγγραφα για τον προορισμό σας.'
                    )) ?>
                </p>
            </div>
        </div>

        <!-- Packaging Formats Comparison Table (rebuilt directly from catalogue data) -->
        <div style="margin-bottom:4rem;">
            <div class="section-header">
                <span class="section-eyebrow"><?= e(t('Catalogue Pack Formats', 'Συσκευασίες Καταλόγου')) ?></span>
                <h2 class="section-title"><?= e(t('Pack Sizes Across Our Five Ranges', 'Μεγέθη Συσκευασίας ανά Κατηγορία')) ?></h2>
            </div>

            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse:collapse; background:var(--surface-card); border-radius:var(--radius-md); overflow:hidden; box-shadow:var(--shadow-sm); border:1px solid var(--border-subtle);">
                    <caption class="visually-hidden">
                        <?= e(t('Pack sizes by product category from the five Morphakis catalogues', 'Μεγέθη συσκευασίας ανά κατηγορία προϊόντων από τους πέντε καταλόγους Μορφάκης')) ?>
                    </caption>
                    <thead>
                        <tr style="background:var(--bg-cream-soft); text-align:left; font-family:var(--font-heading); font-size:0.875rem; text-transform:uppercase; letter-spacing:0.05em; color:var(--text-main);">
                            <th scope="col" style="padding:1rem 1.25rem; border-bottom:2px solid var(--border-strong);"><?= e(t('Category', 'Κατηγορία')) ?></th>
                            <th scope="col" style="padding:1rem 1.25rem; border-bottom:2px solid var(--border-strong);"><?= e(t('Retail Sizes', 'Μεγέθη Λιανικής')) ?></th>
                            <th scope="col" style="padding:1rem 1.25rem; border-bottom:2px solid var(--border-strong);"><?= e(t('Catering & Bulk Sizes', 'Εστίαση & Χονδρική')) ?></th>
                            <th scope="col" style="padding:1rem 1.25rem; border-bottom:2px solid var(--border-strong);"><?= e(t('Container Formats', 'Μορφή Συσκευασίας')) ?></th>
                        </tr>
                    </thead>
                    <tbody style="font-size:0.9375rem; color:var(--text-muted); line-height:1.6;">
                        <tr style="border-bottom:1px solid var(--border-subtle);">
                            <td style="padding:1rem 1.25rem; font-weight:700; color:var(--text-main);"><?= e(t('Pickled Products', 'Τουρσιά & Ελιές')) ?></td>
                            <td style="padding:1rem 1.25rem;">200g, 260g, 270g, 330g, 350g, 460g, 540g, 670g, 700g, 1 kg</td>
                            <td style="padding:1rem 1.25rem;"><?= e(t('2.3 kg, 2.5 kg, 2.6 kg, 4 kg, 10 kg; 4 kg / 12 kg drained vine leaves; 7 kg drained / 15 kg net tin; 8 kg drained / 20 kg net barrel', '2.3 kg, 2.5 kg, 2.6 kg, 4 kg, 10 kg· 4 kg / 12 kg στραγγ. αμπελόφυλλα· τενεκές 7 kg στραγγ. / 15 kg καθ.· βαρέλι 8 kg στραγγ. / 20 kg καθ.')) ?></td>
                            <td style="padding:1rem 1.25rem;"><?= e(t('Glass jars, buckets, tins & barrels (varies by item)', 'Γυάλινα βάζα, κουβάδες, δοχεία & βαρέλια (ανά κωδικό)')) ?></td>
                        </tr>
                        <tr style="border-bottom:1px solid var(--border-subtle); background:var(--bg-cream);">
                            <td style="padding:1rem 1.25rem; font-weight:700; color:var(--text-main);"><?= e(t('Jams & Marmalades', 'Μαρμελάδες & Ζελέ')) ?></td>
                            <td style="padding:1rem 1.25rem;"><?= e(t('240g (Diabetic-Dietetic), 340g, 360g Extra', '240g (Διαβητική-Διαιτητική), 340g, 360g Extra')) ?></td>
                            <td style="padding:1rem 1.25rem;"><?= e(t('3 kg, 14 kg (selected flavours; special orders on request)', '3 kg, 14 kg (επιλεγμένες γεύσεις· ειδικές παραγγελίες κατόπιν αιτήματος)')) ?></td>
                            <td style="padding:1rem 1.25rem;"><?= e(t('Glass jars & plastic catering buckets', 'Γυάλινα βάζα & πλαστικοί κουβάδες εστίασης')) ?></td>
                        </tr>
                        <tr style="border-bottom:1px solid var(--border-subtle);">
                            <td style="padding:1rem 1.25rem; font-weight:700; color:var(--text-main);"><?= e(t('Cyprus Table Sweets', 'Γλυκά του Κουταλιού')) ?></td>
                            <td style="padding:1rem 1.25rem;">425g, 770g (<?= e(t('Walnuts', 'Καρυδάκι')) ?>), 1 kg</td>
                            <td style="padding:1rem 1.25rem;">3.4 kg (<?= e(t('5 pictured flavours', '5 εικονιζόμενες γεύσεις')) ?>)</td>
                            <td style="padding:1rem 1.25rem;"><?= e(t('Glass jars', 'Γυάλινα βάζα')) ?></td>
                        </tr>
                        <tr style="border-bottom:1px solid var(--border-subtle); background:var(--bg-cream);">
                            <td style="padding:1rem 1.25rem; font-weight:700; color:var(--text-main);"><?= e(t('Canned Foods', 'Κονσέρβες')) ?></td>
                            <td style="padding:1rem 1.25rem;">400g, 410g, 420g, 425g, 560g, 740g, 780g, 800g, 850g, 1400g</td>
                            <td style="padding:1rem 1.25rem;">2.5 kg, 3 kg, 4 kg</td>
                            <td style="padding:1rem 1.25rem;"><?= e(t('Cans (by product)', 'Κονσέρβες (ανά κωδικό)')) ?></td>
                        </tr>
                        <tr>
                            <td style="padding:1rem 1.25rem; font-weight:700; color:var(--text-main);"><?= e(t('Sauces & Condiments', 'Σάλτσες & Καρυκεύματα')) ?></td>
                            <td style="padding:1rem 1.25rem;">190 ml, 200g, 220g, 340g, 350g, 411g, 500 ml, 570g, 800g, 1000 ml, 1 kg</td>
                            <td style="padding:1rem 1.25rem;">2.10 kg, 2.25 kg, 2.5 kg, 4.5 kg, 5 kg</td>
                            <td style="padding:1rem 1.25rem;"><?= e(t('Glass bottles & jars, squeeze bottles, catering jugs & buckets', 'Γυάλινες φιάλες & βάζα, φιάλες, δοχεία & κουβάδες εστίασης')) ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p style="font-size:0.875rem; color:var(--text-muted); margin-top:0.75rem;">
                <?= e(t(
                    'Note: Individual pack-size availability varies by product. See each product page or ask our office to confirm current availability.',
                    'Σημείωση: Η διαθεσιμότητα μεγεθών διαφέρει ανά προϊόν. Δείτε την αντίστοιχη σελίδα προϊόντος ή ρωτήστε το γραφείο μας.'
                )) ?>
            </p>
        </div>

        <!-- RFQ Form Section -->
        <div id="rfq" style="background:var(--surface-card); border:1px solid var(--border-subtle); border-radius:var(--radius-lg); padding:clamp(2rem, 5vw, 3.5rem); box-shadow:var(--shadow-md); max-width:860px; margin:0 auto;">
            <div style="text-align:center; margin-bottom:2.25rem;">
                <span class="section-eyebrow"><?= e(t('Direct Manufacturer Enquiry', 'Απευθείας Εμπορικό Αίτημα')) ?></span>
                <h2 style="font-family:var(--font-heading); font-size:clamp(1.75rem, 3vw, 2.25rem); font-weight:700; margin-bottom:0.75rem;">
                    <?= e(t('Wholesale & Trade Enquiry Form', 'Φόρμα Αιτήματος Χονδρικής & Συνεργασίας')) ?>
                </h2>
                <p style="color:var(--text-muted); font-size:1rem;">
                    <?= e(t(
                        'Tell us about your business, destination, and the products you are interested in. Our team in Meneou will follow up directly.',
                        'Συμπληρώστε τα στοιχεία της επιχείρησής σας, τον προορισμό και τα προϊόντα ενδιαφέροντος. Η ομάδα μας στο Μενεού θα επικοινωνήσει μαζί σας.'
                    )) ?>
                </p>
            </div>

            <!-- Flash Status Messages -->
            <?php if ($flashSuccess): ?>
                <div class="alert alert-success" role="status" aria-live="polite">
                    <img src="<?= asset('/assets/icons/check.svg') ?>" width="20" height="20" alt="" aria-hidden="true" style="flex-shrink:0; margin-top:2px;">
                    <div><?= e($flashSuccess) ?></div>
                </div>
            <?php endif; ?>

            <?php if ($flashError): ?>
                <div class="alert alert-error" role="alert">
                    <div><?= e($flashError) ?></div>
                </div>
            <?php endif; ?>

            <form action="<?= url('/handlers/contact-submit.php') ?>" method="POST" class="js-disable-on-submit" novalidate>
                <?= csrf_field() ?>
                <input type="hidden" name="form_type" value="wholesale">

                <!-- Anti-spam Honeypot -->
                <div style="display:none;" aria-hidden="true">
                    <label for="website_hp_rfq"><?= e(t('Leave this field blank', 'Αφήστε αυτό το πεδίο κενό')) ?></label>
                    <input type="text" id="website_hp_rfq" name="website_hp" tabindex="-1" autocomplete="off">
                </div>

                <div class="form-grid-2">
                    <!-- Contact Name -->
                    <div class="form-group">
                        <label for="rfq_name" class="form-label">
                            <?= e(t('Full Name *', 'Ονοματεπώνυμο *')) ?>
                        </label>
                        <input type="text"
                               id="rfq_name"
                               name="name"
                               class="form-control"
                               autocomplete="name"
                               required
                               aria-required="true"
                               <?= isset($fieldErrors['name']) ? 'aria-invalid="true" aria-describedby="rfq_name_err"' : '' ?>
                               value="<?= e($formData['name'] ?? '') ?>"
                               placeholder="<?= e(t('e.g. Maria Georgiou', 'π.χ. Μαρία Γεωργίου')) ?>">
                        <?php if (isset($fieldErrors['name'])): ?>
                            <div id="rfq_name_err" class="field-error"><?= e($fieldErrors['name']) ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Company Name -->
                    <div class="form-group">
                        <label for="rfq_company" class="form-label">
                            <?= e(t('Company / Trading Name *', 'Επωνυμία Επιχείρησης *')) ?>
                        </label>
                        <input type="text"
                               id="rfq_company"
                               name="company"
                               class="form-control"
                               autocomplete="organization"
                               required
                               aria-required="true"
                               <?= isset($fieldErrors['company']) ? 'aria-invalid="true" aria-describedby="rfq_company_err"' : '' ?>
                               value="<?= e($formData['company'] ?? '') ?>"
                               placeholder="<?= e(t('e.g. Cyprus Food Distributors Ltd', 'π.χ. Διανομές Τροφίμων Λτδ')) ?>">
                        <?php if (isset($fieldErrors['company'])): ?>
                            <div id="rfq_company_err" class="field-error"><?= e($fieldErrors['company']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-grid-2">
                    <!-- Email -->
                    <div class="form-group">
                        <label for="rfq_email" class="form-label">
                            <?= e(t('Business Email Address *', 'Επαγγελματικό Email *')) ?>
                        </label>
                        <input type="email"
                               id="rfq_email"
                               name="email"
                               class="form-control"
                               autocomplete="email"
                               required
                               aria-required="true"
                               <?= isset($fieldErrors['email']) ? 'aria-invalid="true" aria-describedby="rfq_email_err"' : '' ?>
                               value="<?= e($formData['email'] ?? '') ?>"
                               placeholder="<?= e(t('name@company.com', 'name@company.com')) ?>">
                        <?php if (isset($fieldErrors['email'])): ?>
                            <div id="rfq_email_err" class="field-error"><?= e($fieldErrors['email']) ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Phone -->
                    <div class="form-group">
                        <label for="rfq_phone" class="form-label">
                            <?= e(t('Telephone / Contact Number', 'Τηλέφωνο Επικοινωνίας')) ?>
                        </label>
                        <input type="tel"
                               id="rfq_phone"
                               name="phone"
                               class="form-control"
                               autocomplete="tel"
                               <?= isset($fieldErrors['phone']) ? 'aria-invalid="true" aria-describedby="rfq_phone_err"' : '' ?>
                               value="<?= e($formData['phone'] ?? '') ?>"
                               placeholder="+357 ...">
                        <?php if (isset($fieldErrors['phone'])): ?>
                            <div id="rfq_phone_err" class="field-error"><?= e($fieldErrors['phone']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-grid-2">
                    <!-- Business Sector -->
                    <div class="form-group">
                        <label for="rfq_sector" class="form-label">
                            <?= e(t('Business Sector', 'Κλάδος Επιχείρησης')) ?>
                        </label>
                        <select id="rfq_sector" name="category" class="form-control">
                            <option value="supermarket" <?= $selectedCategory === 'supermarket' ? 'selected' : '' ?>><?= e(t('Supermarket / Retail Store', 'Υπεραγορά / Κατάστημα Λιανικής')) ?></option>
                            <option value="horeca" <?= $selectedCategory === 'horeca' ? 'selected' : '' ?>><?= e(t('Restaurant / Taverna / Catering', 'Εστιατόριο / Ταβέρνα / Catering')) ?></option>
                            <option value="bakery" <?= $selectedCategory === 'bakery' ? 'selected' : '' ?>><?= e(t('Bakery / Confectionery', 'Αρτοποιείο / Ζαχαροπλαστείο')) ?></option>
                            <option value="export" <?= $selectedCategory === 'export' ? 'selected' : '' ?>><?= e(t('Importer / Distributor', 'Εισαγωγέας / Διανομέας')) ?></option>
                            <option value="other" <?= $selectedCategory === 'other' ? 'selected' : '' ?>><?= e(t('Other Commercial Buyer', 'Άλλος Επαγγελματικός Αγοραστής')) ?></option>
                        </select>
                    </div>

                    <!-- Destination Country -->
                    <div class="form-group">
                        <label for="rfq_country" class="form-label">
                            <?= e(t('Destination Country / Region', 'Χώρα / Περιοχή Προορισμού')) ?>
                        </label>
                        <input type="text"
                               id="rfq_country"
                               name="destination_country"
                               class="form-control"
                               autocomplete="country-name"
                               value="<?= e($formData['destination_country'] ?? '') ?>"
                               placeholder="<?= e(t('e.g. Cyprus, UK, EU...', 'π.χ. Κύπρος, Ελλάδα, Ην. Βασίλειο...')) ?>">
                    </div>
                </div>

                <div class="form-grid-2">
                    <!-- Pack Preference -->
                    <div class="form-group">
                        <label for="rfq_pack_pref" class="form-label">
                            <?= e(t('Preferred Pack Format', 'Επιθυμητή Συσκευασία')) ?>
                        </label>
                        <select id="rfq_pack_pref" name="pack_preference" class="form-control">
                            <option value="mixed" <?= $selectedPackPref === 'mixed' ? 'selected' : '' ?>><?= e(t('Mixed / Discuss Options', 'Μικτή / Συζήτηση Επιλογών')) ?></option>
                            <option value="retail" <?= $selectedPackPref === 'retail' ? 'selected' : '' ?>><?= e(t('Retail Jars, Cans & Bottles', 'Βάζα, Κονσέρβες & Φιάλες Λιανικής')) ?></option>
                            <option value="catering" <?= $selectedPackPref === 'catering' ? 'selected' : '' ?>><?= e(t('Catering Packs (1.4 kg–5 kg)', 'Συσκευασίες Εστίασης (1.4 kg–5 kg)')) ?></option>
                            <option value="bulk" <?= $selectedPackPref === 'bulk' ? 'selected' : '' ?>><?= e(t('Bulk Buckets, Tins & Barrels (7 kg–20 kg)', 'Κουβάδες, Δοχεία & Βαρέλια (7 kg–20 kg)')) ?></option>
                        </select>
                    </div>

                    <!-- Estimated Quantity -->
                    <div class="form-group">
                        <label for="rfq_qty" class="form-label">
                            <?= e(t('Estimated Quantity / Frequency', 'Εκτιμώμενη Ποσότητα / Συχνότητα')) ?>
                        </label>
                        <input type="text"
                               id="rfq_qty"
                               name="quantity_estimate"
                               class="form-control"
                               value="<?= e($formData['quantity_estimate'] ?? '') ?>"
                               placeholder="<?= e(t('e.g. 20 cases monthly, 1 pallet', 'π.χ. 20 κιβώτια/μήνα, 1 παλέτα')) ?>">
                    </div>
                </div>

                <div class="form-grid-2">
                    <!-- Product Interest -->
                    <div class="form-group">
                        <label for="rfq_product_interest" class="form-label">
                            <?= e(t('Products of Interest', 'Προϊόντα Ενδιαφέροντος')) ?>
                        </label>
                        <input type="text"
                               id="rfq_product_interest"
                               name="product_interest"
                               class="form-control"
                               value="<?= e($formData['product_interest'] ?? $prefillName) ?>"
                               placeholder="<?= e(t('e.g. Pickled Gherkins, Strawberry Jam, Walnuts Table Sweet', 'π.χ. Αγγουράκια Ξυδάτα, Μαρμελάδα Φράουλα, Καρυδάκι')) ?>">
                    </div>

                    <!-- Preferred Reply Method -->
                    <div class="form-group">
                        <label for="rfq_reply" class="form-label">
                            <?= e(t('Preferred Reply Method', 'Προτιμώμενος Τρόπος Απάντησης')) ?>
                        </label>
                        <select id="rfq_reply" name="preferred_reply" class="form-control">
                            <option value="email" <?= $selectedReplyMethod === 'email' ? 'selected' : '' ?>><?= e(t('Email', 'Email')) ?></option>
                            <option value="phone" <?= $selectedReplyMethod === 'phone' ? 'selected' : '' ?>><?= e(t('Telephone', 'Τηλέφωνο')) ?></option>
                        </select>
                    </div>
                </div>

                <!-- Message / Volume requirements -->
                <div class="form-group">
                    <label for="rfq_message" class="form-label">
                        <?= e(t('Enquiry Details & Notes *', 'Λεπτομέρειες Αιτήματος *')) ?>
                    </label>
                    <textarea id="rfq_message"
                              name="message"
                              class="form-control"
                              rows="4"
                              required
                              aria-required="true"
                              <?= isset($fieldErrors['message']) ? 'aria-invalid="true" aria-describedby="rfq_message_err"' : '' ?>
                              placeholder="<?= e(t('List any specific products, pack sizes, delivery questions, or documentation you need...', 'Αναφέρετε συγκεκριμένα προϊόντα, συσκευασίες, ερωτήσεις παράδοσης ή προδιαγραφές που χρειάζεστε...')) ?>"><?= e($formData['message'] ?? '') ?></textarea>
                    <?php if (isset($fieldErrors['message'])): ?>
                        <div id="rfq_message_err" class="field-error"><?= e($fieldErrors['message']) ?></div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%; padding:0.9rem; font-size:1.0625rem;" data-submitting-label="<?= e(t('Sending...', 'Αποστολή...')) ?>">
                    <?= e(t('Submit Wholesale Enquiry', 'Αποστολή Αιτήματος Χονδρικής')) ?> →
                </button>

                <p class="form-help" style="margin-top:0.85rem; text-align:center;">
                    <?= e(t('By submitting this form, you agree that we may process your details to answer your enquiry as described in our', 'Με την υποβολή της φόρμας συμφωνείτε στην επεξεργασία των στοιχείων σας για την απάντηση του αιτήματός σας σύμφωνα με την')) ?>
                    <a href="<?= url('/privacy.php') ?>" style="text-decoration:underline; color:var(--color-crimson);"><?= e(t('Privacy Policy', 'Πολιτική Απορρήτου')) ?></a>.
                </p>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
