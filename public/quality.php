<?php
/**
 * MORPHAKIS CYPRIOT FOODS — QUALITY & PRODUCTION
 * Grounded in confirmed facts and catalogue range descriptions;
 * invites buyers to request official technical specifications directly.
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

$counts = get_category_counts();

$pageTitle = t('Quality & Production', 'Ποιότητα & Παραγωγή') . ' | ' . SITE_NAME;
$pageDescription = t(
    'Learn about Morphakis production in Meneou, Larnaca since 1957: five product ranges, retail and catering pack formats, and technical specification requests.',
    'Πληροφορίες για την παραγωγή της Μορφάκης στο Μενεού Λάρνακας από το 1957: πέντε σειρές προϊόντων, συσκευασίες λιανικής και εστίασης και αίτημα τεχνικών προδιαγραφών.'
);
$activeNav = 'quality';

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Header Section -->
<div class="page-hero page-hero--centered">
    <div class="container container-narrow">
        <nav aria-label="<?= e(t('Breadcrumbs', 'Πλοήγηση')) ?>" class="breadcrumbs breadcrumbs--centered">
            <a href="<?= url('/index.php') ?>"><?= e(t('Home', 'Αρχική')) ?></a>
            <span class="breadcrumbs-sep" aria-hidden="true">/</span>
            <span class="breadcrumbs-current"><?= e(t('Quality', 'Ποιότητα')) ?></span>
        </nav>
        <span class="section-eyebrow"><?= e(t('Production & Specifications', 'Παραγωγή & Προδιαγραφές')) ?></span>
        <h1 class="page-hero-title">
            <?= e(t('Quality Grounded in Tradition Since 1957', 'Ποιότητα και Παράδοση από το 1957')) ?>
        </h1>
        <p class="page-hero-lead">
            <?= e(t(
                'Charalampos Morphakis Limited produces ' . $counts['all'] . ' distinct food products in Meneou, Larnaca. Review our production standards or request official SKU specification sheets.',
                'Η Χαράλαμπος Μορφάκης Λίμιτεδ παράγει ' . $counts['all'] . ' προϊόντα στο Μενεού Λάρνακας. Δείτε τις αρχές παραγωγής μας ή ζητήστε απευθείας τεχνικές προδιαγραφές.'
            )) ?>
        </p>
    </div>
</div>

<!-- Quality Pillars Grid -->
<section class="section section-white">
    <div class="container container-wide-inner">
        <div class="feature-card-grid">
            <div class="feature-card">
                <div class="feature-icon feature-icon--olive">
                    <img src="<?= asset('/assets/icons/location.svg') ?>" width="22" height="22" alt="" aria-hidden="true">
                </div>
                <h2><?= e(t('Meneou, Larnaca Production', 'Παραγωγή στο Μενεού Λάρνακας')) ?></h2>
                <p><?= e(t(
                    'Situated in an active agricultural district of Larnaca, our facility has produced pickles, olives, jams, canned vegetables, sauces, and table sweets for more than two generations.',
                    'Με έδρα μια αγροτική περιοχή της επαρχίας Λάρνακας, η μονάδα μας παράγει τουρσιά, ελιές, μαρμελάδες, κονσέρβες, σάλτσες και γλυκά του κουταλιού επί δύο γενιές.'
                )) ?></p>
            </div>

            <div class="feature-card">
                <div class="feature-icon feature-icon--crimson">
                    <img src="<?= asset('/assets/icons/award.svg') ?>" width="22" height="22" alt="" aria-hidden="true">
                </div>
                <h2><?= e(t('Recipes Built Since 1957', 'Συνταγές από το 1957')) ?></h2>
                <p><?= e(t(
                    'From our long-established family recipe for piccalilli mustard pickles to traditional Cypriot spoon sweets and mosphilo jelly, our recipes are tuned for Mediterranean palates.',
                    'Από την παλιά οικογενειακή συνταγή για πίκλες μουστάρδας έως τα παραδοσιακά γλυκά του κουταλιού και τον ζελέ μοσφίλου, οι συνταγές μας τιμούν τη μεσογειακή γεύση.'
                )) ?></p>
            </div>

            <div class="feature-card">
                <div class="feature-icon feature-icon--gold">
                    <img src="<?= asset('/assets/icons/jar.svg') ?>" width="22" height="22" alt="" aria-hidden="true">
                </div>
                <h2><?= e(t('Dedicated Jam Ranges', 'Εξειδικευμένες Σειρές Μαρμελάδων')) ?></h2>
                <p><?= e(t(
                    'Our jams catalogue covers standard 340g jars, 360g Extra fruit jams, 240g Diabetic-Dietetic varieties sweetened with sorbitol instead of sugar, and 3 kg / 14 kg catering buckets (normal, oven-type, and diabetic on request).',
                    'Η σειρά μαρμελάδων μας περιλαμβάνει βάζα 340g, σειρά 360g Extra, 240g Διαβητικές-Διαιτητικές με σορβιτόλη αντί ζάχαρης, καθώς και κουβάδες εστίασης 3 kg / 14 kg (συνήθεις, φούρνου και διαβητικές κατόπιν ζήτησης).'
                )) ?></p>
            </div>

            <div class="feature-card">
                <div class="feature-icon feature-icon--leaf">
                    <img src="<?= asset('/assets/icons/package.svg') ?>" width="22" height="22" alt="" aria-hidden="true">
                </div>
                <h2><?= e(t('Retail & Foodservice Formats', 'Συσκευασίες Λιανικής & Εστίασης')) ?></h2>
                <p><?= e(t(
                    'Across our five catalogues we pack retail jars and bottles (190 ml–1 kg), catering cans and jars (1.4 kg–5 kg), and bulk foodservice tins, buckets, and barrels up to 20 kg net on selected pickle lines.',
                    'Στους πέντε καταλόγους μας συσκευάζουμε από βαζάκια και φιάλες λιανικής (190 ml–1 kg) έως επαγγελματικά δοχεία 1.4 kg–5 kg και μεγάλους περιέκτες έως 20 kg καθ. βάρος σε επιλεγμένα τουρσιά.'
                )) ?></p>
            </div>

            <div class="feature-card">
                <div class="feature-icon feature-icon--terracotta">
                    <img src="<?= asset('/assets/icons/shield-check.svg') ?>" width="22" height="22" alt="" aria-hidden="true">
                </div>
                <h2><?= e(t('Consistent Product Standards', 'Σταθερές Προδιαγραφές Προϊόντων')) ?></h2>
                <p><?= e(t(
                    'We welcome trade buyers, foodservice operators, and retail partners to verify exact product formulations, drained weights, ingredients, and allergen details directly with our team.',
                    'Εμπορικοί συνεργάτες, επαγγελματίες εστίασης και αγοραστές λιανικής μπορούν να ζητήσουν απευθείας από την ομάδα μας αναλυτικά στοιχεία συστατικών, αλλεργιογόνων και στραγγισμένου βάρους.'
                )) ?></p>
            </div>

            <div class="feature-card">
                <div class="feature-icon feature-icon--plum">
                    <img src="<?= asset('/assets/icons/file-text.svg') ?>" width="22" height="22" alt="" aria-hidden="true">
                </div>
                <h2><?= e(t('Documentation on Request', 'Τεκμηρίωση Κατόπιν Αιτήματος')) ?></h2>
                <p><?= e(t(
                    'Need current product specification sheets, EAN barcodes, shelf-life guidance, or documentation for a specific SKU? Ask us directly and our office will provide the latest details.',
                    'Χρειάζεστε φύλλα προδιαγραφών, κωδικούς EAN, πληροφορίες διατήρησης ή έγγραφα για συγκεκριμένο κωδικό; Επικοινωνήστε μαζί μας για τα επίσημα στοιχεία.'
                )) ?></p>
            </div>
        </div>

        <!-- Technical Specification Callout -->
        <div class="dark-callout dark-callout--centered">
            <h2><?= e(t('Ask Us for Product Specifications', 'Ζητήστε Προδιαγραφές Προϊόντων')) ?></h2>
            <p>
                <?= e(t(
                    'Tell us which products and pack sizes you are evaluating, and our office in Meneou will respond with current availability and specification details.',
                    'Ενημερώστε μας για τα προϊόντα και τις συσκευασίες που σας ενδιαφέρουν και το γραφείο μας στο Μενεού θα σας δώσει τις τρέχουσες πληροφορίες.'
                )) ?>
            </p>
            <div class="cta-row cta-row--center">
                <a href="<?= url('/wholesale.php#rfq') ?>" class="btn btn-primary">
                    <?= e(t('Request Trade Information', 'Υποβολή Εμπορικού Αιτήματος')) ?>
                </a>
                <a href="<?= url('/products.php#catalogues') ?>" class="btn btn-outline-white">
                    <?= e(t('View Catalogue PDFs', 'Κατάλογοι Προϊόντων PDF')) ?>
                </a>
            </div>
        </div>
    </div>
</section>

<script type="application/ld+json">
<?= render_breadcrumb_schema([
    ['name' => t('Home', 'Αρχική'), 'url' => '/index.php'],
    ['name' => t('Quality & Production', 'Ποιότητα & Παραγωγή'), 'url' => '/quality.php'],
]) ?>
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
