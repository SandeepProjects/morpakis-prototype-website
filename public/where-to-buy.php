<?php
/**
 * MORPHAKIS CYPRIOT FOODS — WHERE TO BUY
 * Bilingual retail, online exporter links (flagged for client confirmation), and trade enquiry pointer
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

$pageTitle = t('Where to Buy Morphakis Products | Cyprus & Worldwide', 'Σημεία Πώλησης Προϊόντων Μορφάκης | Κύπρος & Εξωτερικό') . ' | ' . SITE_NAME;
$pageDescription = t(
    'Find Morphakis Cypriot pickles, olives, jams, canned foods, sauces, and table sweets in Cyprus retail or through online Cypriot food exporters, or contact our Kiti office for wholesale.',
    'Βρείτε τα κυπριακά τουρσιά, ελιές, μαρμελάδες, κονσέρβες, σάλτσες και γλυκά του κουταλιού Μορφάκης στην Κύπρο, σε ηλεκτρονικά καταστήματα ή επικοινωνήστε για χονδρική.'
);
$activeNav = 'where-to-buy';

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Page Hero -->
<div class="page-hero">
    <div class="container">
        <nav aria-label="<?= e(t('Breadcrumbs', 'Πλοήγηση')) ?>" class="breadcrumbs">
            <a href="<?= url('/index.php') ?>"><?= e(t('Home', 'Αρχική')) ?></a>
            <span class="breadcrumbs-sep" aria-hidden="true">/</span>
            <span class="breadcrumbs-current"><?= e(t('Where to buy', 'Σημεία πώλησης')) ?></span>
        </nav>
        <h1 class="page-hero-title">
            <?= e(t('Where to buy Morphakis products', 'Πού θα βρείτε τα προϊόντα Μορφάκης')) ?>
        </h1>
        <p class="page-hero-lead">
            <?= e(t(
                'Explore Cyprus retail stockist information, online stores carrying Cypriot food specialities, or contact our Kiti factory directly for wholesale and distribution.',
                'Πληροφορίες για σημεία λιανικής πώλησης στην Κύπρο, ηλεκτρονικά καταστήματα με κυπριακά τρόφιμα ή απευθείας επικοινωνία με το εργοστάσιό μας στο Κίτι για χονδρική.'
            )) ?>
        </p>
    </div>
</div>

<!-- In Cyprus & Buy Online Sections -->
<section class="section section-white">
    <div class="container container-wide-inner">
        <div class="where-buy-grid">
            <!-- Section 1: In Cyprus -->
            <div class="where-buy-card">
                <div class="pairing-kicker">
                    <img src="<?= asset('/assets/icons/map-pin.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                    <span><?= e(t('Cyprus retail', 'Λιανική στην Κύπρο')) ?></span>
                </div>
                <h2 class="editorial-heading">
                    <?= e(t('In Cyprus', 'Στην Κύπρο')) ?>
                </h2>
                <!-- CLIENT TO CONFIRM: stockist list -->
                <div class="stockist-placeholder">
                    <p class="editorial-copy">
                        <?= e(t(
                            'Morphakis retail jars, sauces, canned staples, and table sweets are supplied across Cyprus through supermarket and grocery partners. Our confirmed Cyprus stockist directory is currently being compiled with Charalampos Morphakis Limited.',
                            'Τα προϊόντα λιανικής Μορφάκης διατίθενται στην κυπριακή αγορά μέσω συνεργαζόμενων υπεραγορών και παντοπωλείων. Ο επιβεβαιωμένος κατάλογος σημείων πώλησης στην Κύπρο ενημερώνεται σε συνεργασία με την εταιρεία Χαράλαμπος Μορφάκης Λίμιτεδ.'
                        )) ?>
                    </p>
                    <p class="editorial-copy stockist-note">
                        <?= e(t(
                            'Looking for a specific jar or size near you? Call our Kiti office on ' . COMPANY_PHONE . ' or send an enquiry via the Contact page for the nearest stockist.',
                            'Αναζητάτε συγκεκριμένο προϊόν ή συσκευασία κοντά σας; Καλέστε το γραφείο μας στο Κίτι στο ' . COMPANY_PHONE . ' ή στείλτε μήνυμα από τη σελίδα Επικοινωνίας.'
                        )) ?>
                    </p>
                    <div class="stockist-action">
                        <a href="<?= url('/contact.php') ?>" class="btn btn-secondary btn-sm">
                            <?= e(t('Ask about local stockists', 'Ρωτήστε για σημεία πώλησης')) ?>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Section 2: Buy Online -->
            <div class="where-buy-card">
                <div class="pairing-kicker">
                    <img src="<?= asset('/assets/icons/globe.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                    <span><?= e(t('International & online stores', 'Διεθνείς αποστολές & online')) ?></span>
                </div>
                <h2 class="editorial-heading">
                    <?= e(t('Buy online', 'Αγορά online')) ?>
                </h2>
                <p class="editorial-copy">
                    <?= e(t(
                        'Online Cypriot food retailers and exporters carry selected Morphakis pantry items for delivery abroad. Please check current product availability directly on each retailer website:',
                        'Ηλεκτρονικά καταστήματα εξαγωγής κυπριακών τροφίμων διαθέτουν επιλεγμένους κωδικούς Μορφάκης για αποστολή εκτός Κύπρου. Ελέγξτε την τρέχουσα διαθεσιμότητα απευθείας στις ιστοσελίδες τους:'
                    )) ?>
                </p>
                <!-- CLIENT TO CONFIRM -->
                <ul class="online-retailer-list">
                    <li class="online-retailer-item">
                        <div>
                            <strong class="online-retailer-name">Products from Cyprus</strong>
                            <p class="online-retailer-desc">
                                <?= e(t('Online Cypriot food store — ships worldwide.', 'Ηλεκτρονικό κατάστημα κυπριακών τροφίμων — αποστολές παγκοσμίως.')) ?>
                            </p>
                        </div>
                        <a href="https://www.productsfromcyprus.com"
                           target="_blank"
                           rel="noopener"
                           class="btn btn-secondary btn-sm">
                            <?= e(t('Visit store', 'Μετάβαση')) ?>
                            <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="14" height="14" alt="" aria-hidden="true">
                        </a>
                    </li>
                    <li class="online-retailer-item">
                        <div>
                            <strong class="online-retailer-name">Food from Cyprus</strong>
                            <p class="online-retailer-desc">
                                <?= e(t('Online retailer of traditional Cypriot pantry products.', 'Ηλεκτρονικό κατάστημα παραδοσιακών κυπριακών τροφίμων.')) ?>
                            </p>
                        </div>
                        <a href="https://foodfromcyprus.com"
                           target="_blank"
                           rel="noopener"
                           class="btn btn-secondary btn-sm">
                            <?= e(t('Visit store', 'Μετάβαση')) ?>
                            <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="14" height="14" alt="" aria-hidden="true">
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Trade / Wholesale Pointer -->
        <div class="where-buy-trade-callout">
            <div>
                <h2 class="trade-callout-title">
                    <?= e(t('Supermarkets, restaurants & export buyers', 'Υπεραγορές, εστιατόρια & εισαγωγείς')) ?>
                </h2>
                <p class="editorial-copy">
                    <?= e(t(
                        'Buying for a supermarket, restaurant kitchen, hotel, or overseas distributor? Review full retail and foodservice pack sizes or send a direct trade enquiry.',
                        'Ενδιαφέρεστε για προμήθεια υπεραγοράς, εστιατορίου, ξενοδοχείου ή εξαγωγή; Δείτε τις συσκευασίες λιανικής και εστίασης ή υποβάλετε αίτημα στη σελίδα Χονδρικής.'
                    )) ?>
                </p>
            </div>
            <a href="<?= url('/wholesale.php#rfq') ?>" class="btn btn-primary">
                <?= e(t('Go to Wholesale supply', 'Σελίδα Χονδρικής')) ?>
                <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="15" height="15" alt="" aria-hidden="true">
            </a>
        </div>
    </div>
</section>

<?php
$_langQuery = CURRENT_LANG === 'el' ? '?lang=el' : '';
?>
<script type="application/ld+json">
<?= render_breadcrumb_schema([
    ['name' => t('Home', 'Αρχική'), 'url' => '/index.php' . $_langQuery],
    ['name' => t('Where to buy', 'Σημεία πώλησης'), 'url' => '/where-to-buy.php' . $_langQuery],
]) ?>
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
