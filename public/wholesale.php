<?php
/**
 * MORPHAKIS CYPRIOT FOODS — WHOLESALE & FOODSERVICE
 * Honest B2B packaging overview grounded in catalogue data + bilingual FAQ + RFQ form
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

$pageTitle = t('Wholesale & Foodservice Supply', 'Χονδρική & Επαγγελματική Τροφοδοσία') . ' | ' . SITE_NAME;
$pageDescription = t(
    'Morphakis wholesale and foodservice packaging: retail jars and bottles, catering cans and jars, and bulk buckets and barrels on selected lines. Request trade information.',
    'Χονδρική και επαγγελματική τροφοδοσία Μορφάκης: βάζα και φιάλες λιανικής, συσκευασίες εστίασης και μεγάλοι περιέκτες σε επιλεγμένους κωδικούς.'
);
$activeNav = 'wholesale';

$prefillProductSlug = input_str($_GET, 'product');
$prefillProduct = $prefillProductSlug !== '' ? find_product_by_slug($prefillProductSlug) : null;
$prefillName = $prefillProduct
    ? (CURRENT_LANG === 'el' ? $prefillProduct['name_el'] : $prefillProduct['name_en'])
    : '';

$flashSubmission = $_SESSION['flash_submission'] ?? null;
$flashSuccess = $_SESSION['flash_success'] ?? null;
$flashError = $_SESSION['flash_error'] ?? null;
$formData = $_SESSION['form_data'] ?? [];
$fieldErrors = $_SESSION['form_errors'] ?? [];
unset($_SESSION['flash_submission'], $_SESSION['flash_success'], $_SESSION['flash_error'], $_SESSION['form_data'], $_SESSION['form_errors']);

record_form_render_time('wholesale');

$selectedCategory = (string)($formData['category'] ?? 'supermarket');
$selectedPackPref = (string)($formData['pack_preference'] ?? 'mixed');
$selectedReplyMethod = (string)($formData['preferred_reply'] ?? 'email');

$faqItems = [
    [
        'q' => t('What foodservice and catering pack sizes do you manufacture?', 'Ποιες επαγγελματικές συσκευασίες εστίασης παράγετε;'),
        'a' => t(
            'Depending on the product line, catering sizes include 2.3 kg–5 kg jars, cans, and jugs across pickles, canned vegetables, and sauces; 3.4 kg jars across five Cyprus table sweets; 3 kg and 14 kg catering jam buckets (normal, oven-type, and diabetic on request); and 7 kg–20 kg tins and barrels on selected brined items.',
            'Ανάλογα με τη σειρά προϊόντων, διαθέτουμε συσκευασίες 2.3 kg–5 kg σε βάζα, κονσέρβες και δοχεία για τουρσιά, κονσέρβες και σάλτσες, βάζα 3.4 kg σε πέντε γλυκά κουταλιού, κουβάδες μαρμελάδας 3 kg και 14 kg (συνήθεις, φούρνου και διαβητικές κατόπιν ζήτησης) και τενεκέδες/βαρέλια 7 kg–20 kg σε επιλεγμένα είδη.'
        ),
    ],
    [
        'q' => t('Do you offer diabetic or no-added-sugar jam varieties?', 'Υπάρχουν διαβητικές μαρμελάδες χωρίς προσθήκη ζάχαρης;'),
        'a' => t(
            'Yes. Our Jams catalogue includes 240g Diabetic-Dietetic varieties sweetened with sorbitol instead of sugar, as well as diabetic catering buckets available on special order.',
            'Ναι. Ο κατάλογος Μαρμελάδων μας περιλαμβάνει σειρά 240g Διαβητικές-Διαιτητικές με σορβιτόλη αντί ζάχαρης, καθώς και επαγγελματικούς κουβάδες κατόπιν ειδικής παραγγελίας.'
        ),
    ],
    [
        'q' => t('How can trade buyers request product specifications or EAN codes?', 'Πώς μπορούν οι συνεργάτες να ζητήσουν τεχνικές προδιαγραφές ή κωδικούς EAN;'),
        'a' => t(
            'Submit the Wholesale & Trade Enquiry form below listing the products and pack sizes you need, or email ' . COMPANY_EMAIL . ' / call ' . COMPANY_PHONE . ' to speak with our Kiti office.',
            'Συμπληρώστε τη φόρμα Χονδρικής παρακάτω αναφέροντας τα προϊόντα και τις συσκευασίες ενδιαφέροντος, ή επικοινωνήστε στο ' . COMPANY_EMAIL . ' και στο ' . COMPANY_PHONE . '.'
        ),
    ],
    [
        'q' => t('Do you handle distributor and export enquiries outside Cyprus?', 'Εξυπηρετείτε ερωτήματα διανομέων και εξαγωγών εκτός Κύπρου;'),
        'a' => t(
            'Yes — select "Importer / Distributor" in the form below and include your destination country so our office can confirm availability, palletisation, and trade documentation.',
            'Ναι — επιλέξτε «Εισαγωγέας / Διανομέας» στη φόρμα παρακάτω και αναφέρετε τη χώρα προορισμού ώστε το γραφείο μας να σας ενημερώσει για διαθεσιμότητα και εμπορικά έγγραφα.'
        ),
    ],
];

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Header -->
<div class="page-hero">
    <div class="container page-hero-split">
        <div>
            <nav aria-label="<?= e(t('Breadcrumbs', 'Πλοήγηση')) ?>" class="breadcrumbs">
                <a href="<?= url('/index.php') ?>"><?= e(t('Home', 'Αρχική')) ?></a>
                <span class="breadcrumbs-sep" aria-hidden="true">/</span>
                <span class="breadcrumbs-current"><?= e(t('Wholesale', 'Χονδρική')) ?></span>
            </nav>
            <h1 class="page-hero-title">
                <?= e(t('Wholesale & foodservice supply', 'Χονδρική & επαγγελματική τροφοδοσία')) ?>
            </h1>
            <p class="page-hero-lead">
                <?= e(t(
                    'Supplying retail jars and bottles alongside catering and bulk packs across our five product categories. Contact our sales office in Kiti to discuss availability, pack options, and trade terms.',
                    'Διαθέτουμε συσκευασίες λιανικής καθώς και επαγγελματικές συσκευασίες εστίασης και χονδρικής στις πέντε κατηγορίες προϊόντων μας. Επικοινωνήστε με το γραφείο μας στο Κίτι για διαθεσιμότητα και εμπορικούς όρους.'
                )) ?>
            </p>
        </div>

        <div class="production-photo-frame">
            <!-- REPLACE: real photo from client -->
            <picture>
                <source srcset="<?= asset('/assets/production/concept-warehouse-800w.webp') ?> 800w, <?= asset('/assets/production/concept-warehouse.webp') ?> 1600w"
                        sizes="(max-width: 1023px) 100vw, 46vw"
                        type="image/webp">
                <img src="<?= asset('/assets/production/concept-warehouse.webp') ?>"
                     alt="<?= e(t('Warehouse pallet racks stacked with plain kraft cartons and wrapped pallets', 'Αποθηκευτικοί χώροι με παλέτες και χαρτοκιβώτια συσκευασίας')) ?>"
                     width="1600"
                     height="1066"
                     fetchpriority="high"
                     decoding="sync">
            </picture>
        </div>
    </div>
</div>

<!-- Sector Breakdown -->
<section class="section section-white">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">
                <?= e(t('Formats for retail, kitchens & trade', 'Συσκευασίες για λιανική, εστίαση & εμπόριο')) ?>
            </h2>
        </div>

        <div class="feature-card-grid feature-card-grid--4col">
            <div class="feature-card">
                <div class="feature-icon">
                    <img src="<?= asset('/assets/icons/building.svg') ?>" width="22" height="22" alt="" aria-hidden="true">
                </div>
                <h3><?= e(t('Supermarkets & retail grocers', 'Υπεραγορές & λιανική')) ?></h3>
                <p><?= e(t(
                    'Consumer glass jars, tins, and bottles across pickles (200 g–1 kg), jams (240 g–360 g), table sweets (425 g–1 kg), canned foods (400 g–1400 g), and sauces (190 ml–1000 ml).',
                    'Συσκευασίες λιανικής για το ράφι: τουρσιά (200 g–1 kg), μαρμελάδες (240 g–360 g), γλυκά κουταλιού (425 g–1 kg), κονσέρβες (400 g–1400 g) και σάλτσες (190 ml–1000 ml).'
                )) ?></p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <img src="<?= asset('/assets/icons/utensils.svg') ?>" width="22" height="22" alt="" aria-hidden="true">
                </div>
                <h3><?= e(t('Restaurants, tavernas & catering', 'Εστιατόρια, ταβέρνες & catering')) ?></h3>
                <p><?= e(t(
                    'Foodservice jars, cans, and bottles (1.4 kg–5 kg) including 2.5 kg pickled vegetables, 3 kg hummus and artichoke cans, 5 kg pizza sauce, and 4 kg–12 kg drained vine leaves.',
                    'Επαγγελματικές συσκευασίες (1.4 kg–5 kg): τουρσιά 2.5 kg, χούμμοι και αγκινάρες 3 kg, σάλτσα πίτσας 5 kg και αμπελόφυλλα άλμης 4 kg–12 kg στραγγισμένα.'
                )) ?></p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <img src="<?= asset('/assets/icons/jar.svg') ?>" width="22" height="22" alt="" aria-hidden="true">
                </div>
                <h3><?= e(t('Bakeries & confectioners', 'Αρτοποιεία & ζαχαροπλαστεία')) ?></h3>
                <p><?= e(t(
                    '3 kg and 14 kg plastic catering jam buckets (normal, oven-type, and diabetic-dietetic options noted in our Jams catalogue), plus 3.4 kg table sweets on selected lines.',
                    'Κουβάδες μαρμελάδας 3 kg και 14 kg (συνήθεις, φούρνου και διαβητικές επιλογές όπως αναγράφονται στον κατάλογο), καθώς και γλυκά κουταλιού 3.4 kg σε επιλεγμένες γεύσεις.'
                )) ?></p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <img src="<?= asset('/assets/icons/globe.svg') ?>" width="22" height="22" alt="" aria-hidden="true">
                </div>
                <h3><?= e(t('Distributors & export enquiries', 'Διανομείς & ερωτήματα εξαγωγών')) ?></h3>
                <p><?= e(t(
                    'Ask us directly about distributor supply, export arrangements, palletisation, and required trade documentation for your destination.',
                    'Ρωτήστε μας απευθείας για εμπορική διανομή, δυνατότητες εξαγωγής, παλετοποίηση και τα απαραίτητα εμπορικά έγγραφα για τον προορισμό σας.'
                )) ?></p>
            </div>
        </div>

        <!-- Packaging Formats Comparison Table (Responsive Stacked Cards below 768px) -->
        <div class="pack-table-section">
            <div class="production-split production-split--tight">
                <div>
                    <h2 class="section-title"><?= e(t('Pack sizes across our five ranges', 'Μεγέθη συσκευασίας ανά κατηγορία')) ?></h2>
                    <p class="editorial-copy">
                        <?= e(t(
                            'Retail jars and bottles ship in outer kraft trade cartons alongside catering cans, foodservice buckets, and brine barrels across our five official catalogues.',
                            'Τα βάζα και οι φιάλες λιανικής διατίθενται σε εξωτερικά χαρτοκιβώτια εμπορίου, παράλληλα με επαγγελματικές κονσέρβες, κουβάδες και βαρέλια εστίασης.'
                        )) ?>
                    </p>
                </div>

                <div class="cartons-stage">
                    <div class="production-photo-frame">
                        <!-- REPLACE: real photo from client -->
                        <picture>
                            <source srcset="<?= asset('/assets/production/concept-cartons-closeup-800w.webp') ?> 800w, <?= asset('/assets/production/concept-cartons-closeup.webp') ?> 1600w"
                                    sizes="(max-width: 1023px) 100vw, 46vw"
                                    type="image/webp">
                            <img src="<?= asset('/assets/production/concept-cartons-closeup.webp') ?>"
                                 alt="<?= e(t('Stacked plain kraft cartons with blank red panels on a brushed steel packing table', 'Στοιβαγμένα χαρτοκιβώτια με κόκκινο πλαίσιο σε ανοξείδωτο τραπέζι συσκευασίας')) ?>"
                                 width="1600"
                                 height="1066"
                                 loading="lazy"
                                 decoding="async">
                        </picture>
                    </div>
                    <div class="cartons-products-row" aria-label="<?= e(t('Representative Morphakis jars and canned packs', 'Ενδεικτικά βάζα και κονσέρβες Μορφάκης')) ?>">
                        <a href="<?= url('/product.php?slug=hummus-tahini') ?>" class="cartons-product-cutout" title="<?= e(t('Hummus with Tahini', 'Χούμμοι με Ταχίνι')) ?>">
                            <picture>
                                <source srcset="<?= e(product_thumb_srcset('/assets/products/hummus-tahini.webp')) ?>" sizes="120px" type="image/webp">
                                <img src="<?= asset('/assets/products/hummus-tahini.png') ?>" alt="<?= e(t('Hummus with Tahini tin', 'Κονσέρβα Χούμμοι με Ταχίνι Μορφάκης')) ?>" width="120" height="120" loading="lazy" decoding="async">
                            </picture>
                        </a>
                        <a href="<?= url('/product.php?slug=pimento-stuffed-olives') ?>" class="cartons-product-cutout" title="<?= e(t('Stuffed Green Olives with Pimento', 'Ελιές Πράσινες Γεμιστές με Πιπεριά')) ?>">
                            <picture>
                                <source srcset="<?= e(product_thumb_srcset('/assets/products/pimento-stuffed-olives.webp')) ?>" sizes="120px" type="image/webp">
                                <img src="<?= asset('/assets/products/pimento-stuffed-olives.png') ?>" alt="<?= e(t('Stuffed Green Olives jar', 'Βάζο Ελιές Γεμιστές Μορφάκης')) ?>" width="120" height="120" loading="lazy" decoding="async">
                            </picture>
                        </a>
                        <a href="<?= url('/product.php?slug=pickled-gherkins') ?>" class="cartons-product-cutout" title="<?= e(t('Pickled Gherkins', 'Αγγουράκια Ξυδάτα')) ?>">
                            <picture>
                                <source srcset="<?= e(product_thumb_srcset('/assets/products/pickled-gherkins.webp')) ?>" sizes="120px" type="image/webp">
                                <img src="<?= asset('/assets/products/pickled-gherkins.png') ?>" alt="<?= e(t('Pickled Gherkins jar', 'Βάζο Αγγουράκια Ξυδάτα Μορφάκης')) ?>" width="120" height="120" loading="lazy" decoding="async">
                            </picture>
                        </a>
                    </div>
                </div>
            </div>

            <div class="pack-table-wrap">
                <table class="pack-table">
                    <caption class="visually-hidden">
                        <?= e(t('Pack sizes by product category from the five Morphakis catalogues', 'Μεγέθη συσκευασίας ανά κατηγορία προϊόντων από τους πέντε καταλόγους Μορφάκης')) ?>
                    </caption>
                    <thead>
                        <tr>
                            <th scope="col"><?= e(t('Category', 'Κατηγορία')) ?></th>
                            <th scope="col"><?= e(t('Retail Sizes', 'Μεγέθη Λιανικής')) ?></th>
                            <th scope="col"><?= e(t('Catering & Bulk Sizes', 'Εστίαση & Χονδρική')) ?></th>
                            <th scope="col"><?= e(t('Container Formats', 'Μορφή Συσκευασίας')) ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="pack-table-cat"><?= e(t('Pickled Products', 'Τουρσιά & Ελιές')) ?></td>
                            <td data-label="<?= e(t('Retail Sizes', 'Μεγέθη Λιανικής')) ?>">200g, 260g, 270g, 330g, 350g, 460g, 540g, 670g, 700g, 1 kg</td>
                            <td data-label="<?= e(t('Catering & Bulk Sizes', 'Εστίαση & Χονδρική')) ?>"><?= e(t('2.3 kg, 2.5 kg, 2.6 kg, 4 kg, 10 kg; 4 kg / 12 kg drained vine leaves; 7 kg drained / 15 kg net tin; 8 kg drained / 20 kg net barrel', '2.3 kg, 2.5 kg, 2.6 kg, 4 kg, 10 kg, 4 kg / 12 kg στραγγ. αμπελόφυλλα, τενεκές 7 kg στραγγ. / 15 kg καθ., βαρέλι 8 kg στραγγ. / 20 kg καθ.')) ?></td>
                            <td data-label="<?= e(t('Container Formats', 'Μορφή Συσκευασίας')) ?>"><?= e(t('Glass jars, buckets, tins & barrels (by SKU)', 'Γυάλινα βάζα, κουβάδες, δοχεία & βαρέλια (ανά κωδικό)')) ?></td>
                        </tr>
                        <tr>
                            <td class="pack-table-cat"><?= e(t('Jams & Marmalades', 'Μαρμελάδες & Ζελέ')) ?></td>
                            <td data-label="<?= e(t('Retail Sizes', 'Μεγέθη Λιανικής')) ?>"><?= e(t('240g (Diabetic-Dietetic), 340g, 360g Extra', '240g (Διαβητική-Διαιτητική), 340g, 360g Extra')) ?></td>
                            <td data-label="<?= e(t('Catering & Bulk Sizes', 'Εστίαση & Χονδρική')) ?>"><?= e(t('3 kg, 14 kg (selected flavours; special orders on request)', '3 kg, 14 kg (επιλεγμένες γεύσεις, ειδικές παραγγελίες κατόπιν αιτήματος)')) ?></td>
                            <td data-label="<?= e(t('Container Formats', 'Μορφή Συσκευασίας')) ?>"><?= e(t('Glass jars & plastic catering buckets', 'Γυάλινα βάζα & πλαστικοί κουβάδες εστίασης')) ?></td>
                        </tr>
                        <tr>
                            <td class="pack-table-cat"><?= e(t('Cyprus Table Sweets', 'Γλυκά του Κουταλιού')) ?></td>
                            <td data-label="<?= e(t('Retail Sizes', 'Μεγέθη Λιανικής')) ?>">425g, 770g (<?= e(t('Walnuts', 'Καρυδάκι')) ?>), 1 kg</td>
                            <td data-label="<?= e(t('Catering & Bulk Sizes', 'Εστίαση & Χονδρική')) ?>">3.4 kg (<?= e(t('5 pictured flavours', '5 εικονιζόμενες γεύσεις')) ?>)</td>
                            <td data-label="<?= e(t('Container Formats', 'Μορφή Συσκευασίας')) ?>"><?= e(t('Glass jars', 'Γυάλινα βάζα')) ?></td>
                        </tr>
                        <tr>
                            <td class="pack-table-cat"><?= e(t('Canned Foods', 'Κονσέρβες')) ?></td>
                            <td data-label="<?= e(t('Retail Sizes', 'Μεγέθη Λιανικής')) ?>">400g, 410g, 420g, 425g, 560g, 740g, 780g, 800g, 850g, 1400g</td>
                            <td data-label="<?= e(t('Catering & Bulk Sizes', 'Εστίαση & Χονδρική')) ?>">2.5 kg, 3 kg, 4 kg</td>
                            <td data-label="<?= e(t('Container Formats', 'Μορφή Συσκευασίας')) ?>"><?= e(t('Cans (by product)', 'Κονσέρβες (ανά κωδικό)')) ?></td>
                        </tr>
                        <tr>
                            <td class="pack-table-cat"><?= e(t('Sauces & Condiments', 'Σάλτσες & Καρυκεύματα')) ?></td>
                            <td data-label="<?= e(t('Retail Sizes', 'Μεγέθη Λιανικής')) ?>">190 ml, 200g, 220g, 340g, 350g, 411g, 500 ml, 570g, 800g, 1000 ml, 1 kg</td>
                            <td data-label="<?= e(t('Catering & Bulk Sizes', 'Εστίαση & Χονδρική')) ?>">2.10 kg, 2.25 kg, 2.5 kg, 4.5 kg, 5 kg</td>
                            <td data-label="<?= e(t('Container Formats', 'Μορφή Συσκευασίας')) ?>"><?= e(t('Glass bottles & jars, squeeze bottles, catering jugs & buckets', 'Γυάλινες φιάλες & βάζα, φιάλες, δοχεία & κουβάδες εστίασης')) ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="pack-table-note">
                <?= e(t(
                    'Note: Individual pack-size availability varies by product. See each product page or ask our office to confirm current availability.',
                    'Σημείωση: Η διαθεσιμότητα μεγεθών διαφέρει ανά προϊόν. Δείτε την αντίστοιχη σελίδα προϊόντος ή ρωτήστε το γραφείο μας.'
                )) ?>
            </p>
        </div>

        <!-- Trade & Packaging FAQ -->
        <div class="section-header section-header--compact">
            <h2 class="section-title"><?= e(t('Trade & packaging FAQ', 'Ερωτήσεις χονδρικής & συσκευασίας')) ?></h2>
        </div>
        <div class="faq-list">
            <?php foreach ($faqItems as $idx => $faq): ?>
                <details class="faq-item"<?= $idx === 0 ? ' open' : '' ?>>
                    <summary><?= e($faq['q']) ?></summary>
                    <div class="faq-answer"><?= e($faq['a']) ?></div>
                </details>
            <?php endforeach; ?>
        </div>

        <!-- RFQ Form Section -->
        <div id="rfq" class="form-card form-card--rfq">
            <div class="form-card-header">
                <h2 class="form-card-title">
                    <?= e(t('Wholesale & trade enquiry form', 'Φόρμα αιτήματος χονδρικής & συνεργασίας')) ?>
                </h2>
                <p class="form-card-subtitle">
                    <?= e(t(
                        'Tell us about your business, destination, and the products you need. Our team in Kiti replies directly.',
                        'Συμπληρώστε τα στοιχεία της επιχείρησής σας, τον προορισμό και τα προϊόντα ενδιαφέροντος. Η ομάδα μας στο Κίτι θα επικοινωνήσει μαζί σας.'
                    )) ?>
                </p>
            </div>

            <?php if ($flashSubmission): ?>
                <?php require __DIR__ . '/../includes/submission-confirmation.php'; ?>
            <?php elseif ($flashSuccess): ?>
                <div class="alert alert-success" role="status" aria-live="polite">
                    <img src="<?= asset('/assets/icons/check.svg') ?>" width="20" height="20" alt="" aria-hidden="true" class="icon-inline">
                    <div><?= e($flashSuccess) ?></div>
                </div>
            <?php endif; ?>

            <?php if ($flashError): ?>
                <div class="alert alert-error" role="alert">
                    <div><?= e($flashError) ?></div>
                </div>
            <?php endif; ?>

            <form id="wholesaleFormElement"
                  action="<?= url('/handlers/contact-submit.php') ?>"
                  method="POST"
                  class="js-disable-on-submit<?= $flashSubmission ? ' form-after-confirmation' : '' ?>"
                  data-err-required="<?= e(t('Please complete this required field.', 'Παρακαλούμε συμπληρώστε αυτό το υποχρεωτικό πεδίο.')) ?>"
                  data-err-email="<?= e(t('Please enter a valid email address.', 'Παρακαλούμε εισάγετε έγκυρη διεύθυνση email.')) ?>"
                  novalidate>
                <?= csrf_field() ?>
                <input type="hidden" name="form_type" value="wholesale">

                <!-- Anti-spam Honeypot -->
                <div class="is-hidden" aria-hidden="true">
                    <label for="website_hp_rfq"><?= e(t('Leave this field blank', 'Αφήστε αυτό το πεδίο κενό')) ?></label>
                    <input type="text" id="website_hp_rfq" name="website_hp" tabindex="-1" autocomplete="off">
                </div>

                <div class="form-fieldset-title"><?= e(t('1. Business & Contact Details', '1. Στοιχεία Εταιρείας & Επικοινωνίας')) ?></div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="rfq_name" class="form-label"><?= e(t('Full Name *', 'Ονοματεπώνυμο *')) ?></label>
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

                    <div class="form-group">
                        <label for="rfq_company" class="form-label"><?= e(t('Company / Trading Name *', 'Επωνυμία Επιχείρησης *')) ?></label>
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
                    <div class="form-group">
                        <label for="rfq_email" class="form-label"><?= e(t('Business Email Address *', 'Επαγγελματικό Email *')) ?></label>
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

                    <div class="form-group">
                        <label for="rfq_phone" class="form-label"><?= e(t('Telephone Number', 'Τηλέφωνο Επικοινωνίας')) ?></label>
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

                <div class="form-fieldset-title"><?= e(t('2. Supply & Volume Requirements', '2. Ανάγκες Προμήθειας & Συσκευασίας')) ?></div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="rfq_sector" class="form-label"><?= e(t('Business Sector', 'Κλάδος Επιχείρησης')) ?></label>
                        <select id="rfq_sector" name="category" class="form-control">
                            <option value="supermarket" <?= $selectedCategory === 'supermarket' ? 'selected' : '' ?>><?= e(t('Supermarket / Retail Store', 'Υπεραγορά / Κατάστημα Λιανικής')) ?></option>
                            <option value="horeca" <?= $selectedCategory === 'horeca' ? 'selected' : '' ?>><?= e(t('Restaurant / Taverna / Catering', 'Εστιατόριο / Ταβέρνα / Catering')) ?></option>
                            <option value="bakery" <?= $selectedCategory === 'bakery' ? 'selected' : '' ?>><?= e(t('Bakery / Confectionery', 'Αρτοποιείο / Ζαχαροπλαστείο')) ?></option>
                            <option value="export" <?= $selectedCategory === 'export' ? 'selected' : '' ?>><?= e(t('Importer / Distributor', 'Εισαγωγέας / Διανομέας')) ?></option>
                            <option value="other" <?= $selectedCategory === 'other' ? 'selected' : '' ?>><?= e(t('Other Commercial Buyer', 'Άλλος Επαγγελματικός Αγοραστής')) ?></option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="rfq_country" class="form-label"><?= e(t('Destination Country / Region', 'Χώρα / Περιοχή Προορισμού')) ?></label>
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
                    <div class="form-group">
                        <label for="rfq_pack_pref" class="form-label"><?= e(t('Preferred Pack Format', 'Επιθυμητή Συσκευασία')) ?></label>
                        <select id="rfq_pack_pref" name="pack_preference" class="form-control">
                            <option value="mixed" <?= $selectedPackPref === 'mixed' ? 'selected' : '' ?>><?= e(t('Mixed / Discuss Options', 'Μικτή / Συζήτηση Επιλογών')) ?></option>
                            <option value="retail" <?= $selectedPackPref === 'retail' ? 'selected' : '' ?>><?= e(t('Retail Jars, Cans & Bottles', 'Βάζα, Κονσέρβες & Φιάλες Λιανικής')) ?></option>
                            <option value="catering" <?= $selectedPackPref === 'catering' ? 'selected' : '' ?>><?= e(t('Catering Packs (1.4 kg–5 kg)', 'Συσκευασίες Εστίασης (1.4 kg–5 kg)')) ?></option>
                            <option value="bulk" <?= $selectedPackPref === 'bulk' ? 'selected' : '' ?>><?= e(t('Bulk Buckets, Tins & Barrels (7 kg–20 kg)', 'Κουβάδες, Δοχεία & Βαρέλια (7 kg–20 kg)')) ?></option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="rfq_qty" class="form-label"><?= e(t('Estimated Quantity / Frequency', 'Εκτιμώμενη Ποσότητα / Συχνότητα')) ?></label>
                        <input type="text"
                               id="rfq_qty"
                               name="quantity_estimate"
                               class="form-control"
                               value="<?= e($formData['quantity_estimate'] ?? '') ?>"
                               placeholder="<?= e(t('e.g. 20 cases monthly, 1 pallet', 'π.χ. 20 κιβώτια/μήνα, 1 παλέτα')) ?>">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="rfq_product_interest" class="form-label"><?= e(t('Products of Interest', 'Προϊόντα Ενδιαφέροντος')) ?></label>
                        <input type="text"
                               id="rfq_product_interest"
                               name="product_interest"
                               class="form-control"
                               value="<?= e($formData['product_interest'] ?? $prefillName) ?>"
                               placeholder="<?= e(t('e.g. Pickled Gherkins, Strawberry Jam, Walnuts Table Sweet', 'π.χ. Αγγουράκια Ξυδάτα, Μαρμελάδα Φράουλα, Καρυδάκι')) ?>">
                    </div>

                    <div class="form-group">
                        <label for="rfq_reply" class="form-label"><?= e(t('Preferred Reply Method', 'Προτιμώμενος Τρόπος Απάντησης')) ?></label>
                        <select id="rfq_reply" name="preferred_reply" class="form-control">
                            <option value="email" <?= $selectedReplyMethod === 'email' ? 'selected' : '' ?>><?= e(t('Email', 'Email')) ?></option>
                            <option value="phone" <?= $selectedReplyMethod === 'phone' ? 'selected' : '' ?>><?= e(t('Telephone', 'Τηλέφωνο')) ?></option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="rfq_message" class="form-label"><?= e(t('Enquiry Details & Notes *', 'Λεπτομέρειες Αιτήματος *')) ?></label>
                    <textarea id="rfq_message"
                              name="message"
                              class="form-control"
                              rows="4"
                              required
                              aria-required="true"
                              <?= isset($fieldErrors['message']) ? 'aria-invalid="true" aria-describedby="rfq_message_err"' : '' ?>
                              placeholder="<?= e(t('List any specific products, pack sizes, delivery questions, or specification sheets you need...', 'Αναφέρετε συγκεκριμένα προϊόντα, συσκευασίες, ερωτήσεις παράδοσης ή προδιαγραφές που χρειάζεστε...')) ?>"><?= e($formData['message'] ?? '') ?></textarea>
                    <?php if (isset($fieldErrors['message'])): ?>
                        <div id="rfq_message_err" class="field-error"><?= e($fieldErrors['message']) ?></div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg btn-submit-animated" data-submitting-label="<?= e(t('Sending enquiry...', 'Αποστολή αιτήματος...')) ?>">
                    <span class="btn-spinner" aria-hidden="true"></span>
                    <span class="btn-label"><?= e(t('Submit wholesale enquiry', 'Αποστολή αιτήματος χονδρικής')) ?></span>
                    <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="16" height="16" alt="" aria-hidden="true" class="btn-arrow-icon">
                </button>

                <p class="form-help">
                    <?= e(t('By submitting this form, you agree that we may process your details to answer your enquiry as described in our', 'Με την υποβολή της φόρμας συμφωνείτε στην επεξεργασία των στοιχείων σας για την απάντηση του αιτήματός σας σύμφωνα με την')) ?>
                    <a href="<?= url('/privacy.php') ?>"><?= e(t('Privacy Policy', 'Πολιτική Απορρήτου')) ?></a>.
                </p>
            </form>
        </div>
    </div>
</section>

<!-- Schema.org FAQPage & BreadcrumbList -->
<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(
        static fn($item) => [
            '@type' => 'Question',
            'name' => $item['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $item['a'],
            ],
        ],
        $faqItems
    ),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT) ?>
</script>
<script type="application/ld+json">
<?= render_breadcrumb_schema([
    ['name' => t('Home', 'Αρχική'), 'url' => '/index.php'],
    ['name' => t('Wholesale & Foodservice', 'Χονδρική & Εστίαση'), 'url' => '/wholesale.php'],
]) ?>
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
