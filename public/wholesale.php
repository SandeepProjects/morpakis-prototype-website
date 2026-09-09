<?php
/**
 * MORPHAKIS CYPRIOT FOODS — WHOLESALE & FOODSERVICE
 * B2B, HORECA, bakery bulk supply, export distribution & RFQ form
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

$pageTitle = t('Wholesale & Foodservice Distribution', 'Χονδρική & Επαγγελματική Τροφοδοσία') . ' | ' . SITE_NAME;
$pageDescription = t(
    'Morphakis B2B wholesale supply: retail jars, 4kg catering tins, and 20kg buckets for supermarkets, restaurants, kebab shops, bakeries and international export.',
    'Χονδρική προμήθεια Μορφάκη: βάζα λιανικής, δοχεία εστίασης 4kg και κουβάδες 20kg για υπεραγορές, ταβέρνες, ψησταριές, αρτοποιεία και εξαγωγές.'
);
$activeNav = 'wholesale';

// Pre-fill from query parameter if directed from product page
$prefillProductSlug = trim((string)($_GET['product'] ?? ''));
$prefillProduct = $prefillProductSlug ? find_product_by_slug($prefillProductSlug) : null;
$prefillName = $prefillProduct ? (CURRENT_LANG === 'el' ? $prefillProduct['name_el'] : $prefillProduct['name_en']) : '';

// Flash messages
$flashSuccess = $_SESSION['flash_success'] ?? null;
$flashError = $_SESSION['flash_error'] ?? null;
$formData = $_SESSION['form_data'] ?? [];
unset($_SESSION['flash_success'], $_SESSION['flash_error'], $_SESSION['form_data']);

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Header -->
<div class="section section-cream" style="padding-top:clamp(3rem, 6vw, 5rem); padding-bottom:2.5rem; border-bottom:1px solid var(--border-subtle);">
    <div class="container" style="max-width:900px; text-align:center;">
        <span class="section-eyebrow"><?= e(t('Commercial & Export Trade', 'Εμπορική Συνεργασία & Εξαγωγές')) ?></span>
        <h1 style="font-family:var(--font-heading); font-size:clamp(2.25rem, 4.5vw, 3.5rem); font-weight:800; line-height:1.15; margin-bottom:1rem;">
            <?= e(t('Wholesale, Foodservice & Export Solutions', 'Λύσεις Χονδρικής, Εστίασης & Εξαγωγών')) ?>
        </h1>
        <p style="font-size:1.125rem; color:var(--text-muted); line-height:1.7;">
            <?= e(t(
                'Direct-from-manufacturer supply with complete pack-size versatility. From individual retail shelf jars to 20kg catering buckets and export shipping containers.',
                'Απευθείας προμήθεια από τον κατασκευαστή σε πλήρη γκάμα συσκευασιών. Από βάζα ραφιού μέχρι δοχεία 20kg και εμπορευματοκιβώτια εξαγωγής.'
            )) ?>
        </p>
    </div>
</div>

<!-- Sector Breakdown -->
<section class="section section-white">
    <div class="container">
        <div class="section-header">
            <span class="section-eyebrow"><?= e(t('Sectors We Supply', 'Τομείς που Εξυπηρετούμε')) ?></span>
            <h2 class="section-title">
                <?= e(t('Tailored Supply for Every Food Sector', 'Προσαρμοσμένη Τροφοδοσία για Κάθε Κλάδο')) ?>
            </h2>
        </div>

        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:2rem; margin-bottom:4rem;">
            <!-- Sector 1 -->
            <div style="background:var(--bg-cream-soft); border:1px solid var(--border-subtle); border-radius:var(--radius-md); padding:2rem;">
                <div style="font-size:2rem; margin-bottom:0.75rem;">🛒</div>
                <h3 style="font-family:var(--font-heading); font-size:1.25rem; font-weight:700; margin-bottom:0.5rem;">
                    <?= e(t('Supermarkets & Retail Chains', 'Υπεραγορές & Λιανική')) ?>
                </h3>
                <p style="font-size:0.9375rem; color:var(--text-muted); line-height:1.6; margin-bottom:1rem;">
                    <?= e(t(
                        'Shelf-ready 200g–1kg glass jars equipped with standard GS1 EAN-13 barcodes, tamper-evident lids, bilingual labels, and sturdy display cartons.',
                        'Γυάλινα βάζα 200g–1kg έτοιμα για το ράφι, με επίσημους γραμμωτούς κώδικες GS1 EAN-13, καπάκια ασφαλείας, δίγλωσση σήμανση και ανθεκτικά χαρτοκιβώτια.'
                    )) ?>
                </p>
                <div style="font-size:0.8125rem; color:var(--color-crimson); font-weight:700;">
                    ✓ <?= e(t('High Shelf Turnover & Consumer Loyalty', 'Υψηλή Αναγνωρισιμότητα & Πιστότητα')) ?>
                </div>
            </div>

            <!-- Sector 2 -->
            <div style="background:var(--bg-cream-soft); border:1px solid var(--border-subtle); border-radius:var(--radius-md); padding:2rem;">
                <div style="font-size:2rem; margin-bottom:0.75rem;">🍢</div>
                <h3 style="font-family:var(--font-heading); font-size:1.25rem; font-weight:700; margin-bottom:0.5rem;">
                    <?= e(t('Tavernas, Restaurants & Meze Houses', 'Ταβέρνες & Εστιατόρια Μεζέ')) ?>
                </h3>
                <p style="font-size:0.9375rem; color:var(--text-muted); line-height:1.6; margin-bottom:1rem;">
                    <?= e(t(
                        'Catering-grade tins and plastic tubs (2.5kg–4.5kg) of cracked green olives, sliced pickled gherkins, piccalilli mustard pickles, and wild caper leaves.',
                        'Επαγγελματικές συσκευασίες (2.5kg–4.5kg) με τσακιστές ελιές, κομμένα αγγουράκια, πίκλες μουστάρδας και καππαρόφυλλα για καθημερινή χρήση κουζίνας.'
                    )) ?>
                </p>
                <div style="font-size:0.8125rem; color:var(--color-olive-dark); font-weight:700;">
                    ✓ <?= e(t('Authentic Cypriot Flavor Without Kitchen Prep', 'Αυθεντική Γεύση Χωρίς Χρονοβόρα Προετοιμασία')) ?>
                </div>
            </div>

            <!-- Sector 3 -->
            <div style="background:var(--bg-cream-soft); border:1px solid var(--border-subtle); border-radius:var(--radius-md); padding:2rem;">
                <div style="font-size:2rem; margin-bottom:0.75rem;">🥐</div>
                <h3 style="font-family:var(--font-heading); font-size:1.25rem; font-weight:700; margin-bottom:0.5rem;">
                    <?= e(t('Bakeries & Confectioners', 'Αρτοποιεία & Ζαχαροπλαστεία')) ?>
                </h3>
                <p style="font-size:0.9375rem; color:var(--text-muted); line-height:1.6; margin-bottom:1rem;">
                    <?= e(t(
                        '10kg and 20kg food-grade buckets of specialized bake-stable jams, glucose syrups, and whole-fruit table sweets (walnut, bitter orange) for traditional pastries.',
                        'Κουβάδες 10kg και 20kg με εξειδικευμένες μαρμελάδες φούρνου, γλυκόζη και γλυκά κουταλιού (καρυδάκι, νεραντζάκι) για παραδοσιακά γλυκίσματα.'
                    )) ?>
                </p>
                <div style="font-size:0.8125rem; color:var(--color-gold-dark); font-weight:700;">
                    ✓ <?= e(t('Bake-Stable Formulation (Will Not Scorch)', 'Ειδική Σύνθεση για Αντοχή στον Φούρνο')) ?>
                </div>
            </div>

            <!-- Sector 4 -->
            <div style="background:var(--bg-cream-soft); border:1px solid var(--border-subtle); border-radius:var(--radius-md); padding:2rem;">
                <div style="font-size:2rem; margin-bottom:0.75rem;">🚢</div>
                <h3 style="font-family:var(--font-heading); font-size:1.25rem; font-weight:700; margin-bottom:0.5rem;">
                    <?= e(t('International Importers & Export', 'Διεθνείς Εισαγωγείς & Εξαγωγές')) ?>
                </h3>
                <p style="font-size:0.9375rem; color:var(--text-muted); line-height:1.6; margin-bottom:1rem;">
                    <?= e(t(
                        'Serving the Mediterranean diaspora in the UK, Europe, Australia, and North America. Full pallet logistics, euro-pallet configurations, export health certificates.',
                        'Εξυπηρέτηση της ομογένειας σε Ηνωμένο Βασίλειο, Ευρώπη, Αυστραλία και Αμερική. Πλήρεις παλετοποιήσεις, έγγραφα εξαγωγής και υγειονομικά πιστοποιητικά.'
                    )) ?>
                </p>
                <div style="font-size:0.8125rem; color:var(--color-crimson); font-weight:700;">
                    ✓ <?= e(t('Full Customs & Phytosanitary Support', 'Πλήρης Τελωνειακή & Υγειονομική Υποστήριξη')) ?>
                </div>
            </div>
        </div>

        <!-- Packaging Formats Comparison Table -->
        <div style="margin-bottom:4rem;">
            <div class="section-header">
                <span class="section-eyebrow"><?= e(t('Pack Sizes', 'Μεγέθη Συσκευασίας')) ?></span>
                <h2 class="section-title"><?= e(t('Authoritative Packaging Range', 'Εύρος Συσκευασιών')) ?></h2>
            </div>

            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse:collapse; background:var(--surface-card); border-radius:var(--radius-md); overflow:hidden; box-shadow:var(--shadow-sm); border:1px solid var(--border-subtle);">
                    <thead>
                        <tr style="background:var(--bg-cream-soft); text-align:left; font-family:var(--font-heading); font-size:0.875rem; text-transform:uppercase; letter-spacing:0.05em; color:var(--text-main);">
                            <th style="padding:1rem 1.25rem; border-bottom:2px solid var(--border-strong);"><?= e(t('Format Tier', 'Κατηγορία')) ?></th>
                            <th style="padding:1rem 1.25rem; border-bottom:2px solid var(--border-strong);"><?= e(t('Standard Capacities', 'Χωρητικότητες')) ?></th>
                            <th style="padding:1rem 1.25rem; border-bottom:2px solid var(--border-strong);"><?= e(t('Container Type', 'Τύπος Δοχείου')) ?></th>
                            <th style="padding:1rem 1.25rem; border-bottom:2px solid var(--border-strong);"><?= e(t('Typical Channel', 'Κύριο Κανάλι')) ?></th>
                        </tr>
                    </thead>
                    <tbody style="font-size:0.9375rem; color:var(--text-muted); line-height:1.6;">
                        <tr style="border-bottom:1px solid var(--border-subtle);">
                            <td style="padding:1rem 1.25rem; font-weight:700; color:var(--text-main);"><?= e(t('Retail Consumer Jars', 'Βάζα Λιανικής')) ?></td>
                            <td style="padding:1rem 1.25rem;">200g, 350g, 550g, 700g, 850g, 1Kg</td>
                            <td style="padding:1rem 1.25rem;">Flint glass with twist-off safety vacuum cap</td>
                            <td style="padding:1rem 1.25rem;">Supermarket aisles, delicatessens, grocers</td>
                        </tr>
                        <tr style="border-bottom:1px solid var(--border-subtle); background:var(--bg-cream);">
                            <td style="padding:1rem 1.25rem; font-weight:700; color:var(--text-main);"><?= e(t('Foodservice Catering', 'Επαγγελματική Εστίαση')) ?></td>
                            <td style="padding:1rem 1.25rem;">2.3Kg, 2.5Kg, 4Kg, 4.5Kg</td>
                            <td style="padding:1rem 1.25rem;">Food-grade tinplate cans & heavy PET jars</td>
                            <td style="padding:1rem 1.25rem;">Tavernas, hotels, kebab restaurants, catering</td>
                        </tr>
                        <tr>
                            <td style="padding:1rem 1.25rem; font-weight:700; color:var(--text-main);"><?= e(t('Industrial & Bakeries', 'Βιομηχανία & Αρτοποιεία')) ?></td>
                            <td style="padding:1rem 1.25rem;">10Kg, 12Kg, 20Kg</td>
                            <td style="padding:1rem 1.25rem;">Hermetic food-grade plastic buckets & barrels</td>
                            <td style="padding:1rem 1.25rem;">Industrial bakeries, sweet manufacturers, bulk re-packers</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- RFQ Form Section -->
        <div id="rfq" style="background:var(--surface-card); border:1px solid var(--border-subtle); border-radius:var(--radius-lg); padding:clamp(2rem, 5vw, 3.5rem); box-shadow:var(--shadow-md); max-width:850px; margin:0 auto;">
            <div style="text-align:center; margin-bottom:2.5rem;">
                <span class="section-eyebrow"><?= e(t('Direct Manufacturer Inquiry', 'Απευθείας Ζήτηση')) ?></span>
                <h2 style="font-family:var(--font-heading); font-size:clamp(1.75rem, 3vw, 2.25rem); font-weight:700; margin-bottom:0.75rem;">
                    <?= e(t('Request Commercial Wholesale Price List', 'Ζήτηση Τιμοκαταλόγου & Προσφοράς')) ?>
                </h2>
                <p style="color:var(--text-muted); font-size:1rem;">
                    <?= e(t(
                        'Submit your business specifications below. Our trade desk will respond within 24 business hours with volume pricing and MOQ guidelines.',
                        'Συμπληρώστε τα στοιχεία της επιχείρησής σας παρακάτω. Το εμπορικό τμήμα θα επικοινωνήσει εντός 24 ωρών με τιμές χονδρικής και ελάχιστες ποσότητες.'
                    )) ?>
                </p>
            </div>

            <!-- Flash Status Messages -->
            <?php if ($flashSuccess): ?>
                <div class="alert alert-success" role="alert">
                    <span style="font-size:1.25rem;">✓</span>
                    <div><?= e($flashSuccess) ?></div>
                </div>
            <?php endif; ?>

            <?php if ($flashError): ?>
                <div class="alert alert-error" role="alert">
                    <span style="font-size:1.25rem;">⚠️</span>
                    <div><?= e($flashError) ?></div>
                </div>
            <?php endif; ?>

            <form action="<?= url('/handlers/contact-submit.php') ?>" method="POST" novalidate>
                <?= csrf_field() ?>
                <input type="hidden" name="form_type" value="wholesale">
                <input type="hidden" name="redirect_to" value="/wholesale.php#rfq">
                <input type="hidden" name="form_time" value="<?= time() ?>">

                <!-- Anti-spam Honeypot -->
                <div style="display:none;" aria-hidden="true">
                    <label for="website_hp_rfq">Leave this field blank</label>
                    <input type="text" id="website_hp_rfq" name="website_hp" tabindex="-1" autocomplete="off">
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem;">
                    <!-- Contact Name -->
                    <div class="form-group">
                        <label for="rfq_name" class="form-label">
                            <?= e(t('Full Name *', 'Ονοματεπώνυμο *')) ?>
                        </label>
                        <input type="text" 
                               id="rfq_name" 
                               name="name" 
                               class="form-control" 
                               required 
                               value="<?= e($formData['name'] ?? '') ?>"
                               placeholder="e.g. Maria Georgiou">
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
                               required 
                               value="<?= e($formData['company'] ?? '') ?>"
                               placeholder="e.g. Mediterranean Food Imports Ltd">
                    </div>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem;">
                    <!-- Email -->
                    <div class="form-group">
                        <label for="rfq_email" class="form-label">
                            <?= e(t('Business Email Address *', 'Επαγγελματικό Email *')) ?>
                        </label>
                        <input type="email" 
                               id="rfq_email" 
                               name="email" 
                               class="form-control" 
                               required 
                               value="<?= e($formData['email'] ?? '') ?>"
                               placeholder="name@company.com">
                    </div>

                    <!-- Phone -->
                    <div class="form-group">
                        <label for="rfq_phone" class="form-label">
                            <?= e(t('Phone / WhatsApp Number', 'Τηλέφωνο / WhatsApp')) ?>
                        </label>
                        <input type="tel" 
                               id="rfq_phone" 
                               name="phone" 
                               class="form-control" 
                               value="<?= e($formData['phone'] ?? '') ?>"
                               placeholder="+357 ...">
                    </div>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem;">
                    <!-- Business Sector -->
                    <div class="form-group">
                        <label for="rfq_sector" class="form-label">
                            <?= e(t('Business Type', 'Τύπος Επιχείρησης')) ?>
                        </label>
                        <select id="rfq_sector" name="category" class="form-control">
                            <option value="supermarket"><?= e(t('Supermarket / Retail Chain', 'Υπεραγορά / Λιανική')) ?></option>
                            <option value="horeca"><?= e(t('Restaurant / Taverna / HORECA', 'Εστιατόριο / Ταβέρνα / HORECA')) ?></option>
                            <option value="bakery"><?= e(t('Bakery / Confectionery', 'Αρτοποιείο / Ζαχαροπλαστείο')) ?></option>
                            <option value="export"><?= e(t('International Importer / Export Distributor', 'Διεθνής Εισαγωγέας / Εξαγωγέας')) ?></option>
                            <option value="other"><?= e(t('Other Commercial Buyer', 'Άλλος Επαγγελματίας')) ?></option>
                        </select>
                    </div>

                    <!-- Product Interest -->
                    <div class="form-group">
                        <label for="rfq_product_interest" class="form-label">
                            <?= e(t('Specific Product of Interest', 'Προϊόν Ενδιαφέροντος')) ?>
                        </label>
                        <input type="text" 
                               id="rfq_product_interest" 
                               name="product_interest" 
                               class="form-control" 
                               value="<?= e($formData['product_interest'] ?? $prefillName) ?>"
                               placeholder="<?= e(t('e.g. Pickled Gherkins, Green Cracked Olives, Bake-Stable Jam...', 'π.χ. Αγγουράκια, Ελιές Τσακιστές, Μαρμελάδες...')) ?>">
                    </div>
                </div>

                <!-- Message / Volume requirements -->
                <div class="form-group">
                    <label for="rfq_message" class="form-label">
                        <?= e(t('Estimated Order Volume & Destination Details *', 'Εκτιμώμενες Ποσότητες & Λεπτομέρειες Παράδοσης *')) ?>
                    </label>
                    <textarea id="rfq_message" 
                              name="message" 
                              class="form-control" 
                              rows="4" 
                              required 
                              placeholder="<?= e(t('Please share your approximate order frequency, preferred pack sizes (jars, tins, buckets), destination country, and any private label requirements...', 'Αναφέρετε συχνότητα παραγγελιών, επιθυμητές συσκευασίες, χώρα προορισμού και τυχόν ειδικές απαιτήσεις...')) ?>"><?= e($formData['message'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%; padding:0.9rem; font-size:1.0625rem;">
                    <?= e(t('Submit Wholesale Request for Quotation', 'Αποστολή Αιτήματος Προσφοράς')) ?> →
                </button>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
