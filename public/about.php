<?php
/**
 * MORPHAKIS CYPRIOT FOODS — OUR STORY / ABOUT
 * Grounded in confirmed company history (1957 start, 13 July 1977 HE 9720)
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

$counts = get_category_counts();

$pageTitle = t('Our Story Since 1957', 'Η Ιστορία μας από το 1957') . ' | ' . SITE_NAME;
$pageDescription = t(
    'Learn about Charalampos Morphakis Limited: family food production, pickling, jams, canned foods, sauces, and Cyprus table sweets since 1957 in Meneou, Larnaca.',
    'Μάθετε για τη Χαράλαμπος Μορφάκης Λίμιτεδ: οικογενειακή παραγωγή τουρσιών, μαρμελάδων, κονσερβών, σαλτσών και γλυκών κουταλιού από το 1957 στο Μενεού Λάρνακας.'
);
$activeNav = 'about';

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Hero Header -->
<div class="page-hero page-hero--centered">
    <div class="container container-narrow">
        <nav aria-label="<?= e(t('Breadcrumbs', 'Πλοήγηση')) ?>" class="breadcrumbs breadcrumbs--centered">
            <a href="<?= url('/index.php') ?>"><?= e(t('Home', 'Αρχική')) ?></a>
            <span class="breadcrumbs-sep" aria-hidden="true">/</span>
            <span class="breadcrumbs-current"><?= e(t('Our Story', 'Η Ιστορία μας')) ?></span>
        </nav>
        <span class="section-eyebrow"><?= e(t('Family Heritage', 'Οικογενειακή Παράδοση')) ?></span>
        <h1 class="page-hero-title">
            <?= e(t('Producing Cypriot Foods Since 1957', 'Παρασκευάζοντας Κυπριακά Προϊόντα από το 1957')) ?>
        </h1>
        <p class="page-hero-lead">
            <?= e(t(
                'Charalampos Morphakis Limited is a family-run Cypriot food producer based in Meneou, Larnaca District, continuing two generations of food pickling and preserving experience.',
                'Η Χαράλαμπος Μορφάκης Λίμιτεδ είναι οικογενειακή κυπριακή επιχείρηση τροφίμων με έδρα το Μενεού Λάρνακας, που συνεχίζει την παράδοση δύο γενεών στα τουρσιά, τις μαρμελάδες και τα παραδοσιακά γλυκά.'
            )) ?>
        </p>
    </div>
</div>

<!-- Main Story Content -->
<section class="section section-white">
    <div class="container container-medium">
        <div class="heritage-grid heritage-grid--spaced">
            <div>
                <h2 class="editorial-heading">
                    <?= e(t('Based in Meneou, Larnaca District', 'Με Έδρα το Μενεού, Επαρχία Λάρνακας')) ?>
                </h2>
                <p class="editorial-copy">
                    <?= e(t(
                        'Our food production began in 1957. Operating from the agricultural district of Meneou in Larnaca, our recipes are shaped around the everyday Cypriot kitchen and meze table.',
                        'Η πορεία μας στην παραγωγή και συντήρηση τροφίμων ξεκίνησε το 1957. Από την αγροτική περιοχή του Μενεού στη Λάρνακα, οι συνταγές μας ακολουθούν την κυπριακή κουζίνα και το καθημερινό τραπέζι.'
                    )) ?>
                </p>
                <p class="editorial-copy">
                    <?= e(t(
                        'Over two family generations, those early kitchen recipes grew into a dedicated manufacturing facility producing ' . $counts['all'] . ' distinct SKUs across pickled vegetables and olives, fruit jams, Cyprus table sweets, canned foods, and sauces.',
                        'Σε βάθος δύο οικογενειακών γενεών, οι πρώτες συνταγές εξελίχθηκαν σε οργανωμένη μονάδα παραγωγής με ' . $counts['all'] . ' προϊόντα σε τουρσιά και ελιές, μαρμελάδες, γλυκά του κουταλιού, κονσέρβες και σάλτσες.'
                    )) ?>
                </p>
            </div>

            <div class="jar-vignette">
                <div class="jar-vignette-stage">
                    <div class="jar-vignette-item jar-vignette-item--side">
                        <picture>
                            <source srcset="<?= asset('/assets/products/pickled-gherkins.webp') ?>" type="image/webp">
                            <img src="<?= asset('/assets/products/pickled-gherkins.png') ?>" alt="<?= e(t('Pickled Gherkins', 'Αγγουράκια Ξυδάτα')) ?>" width="140" height="140" loading="lazy" decoding="async">
                        </picture>
                    </div>
                    <div class="jar-vignette-item jar-vignette-item--center">
                        <picture>
                            <source srcset="<?= asset('/assets/products/piccalilli-pickles.webp') ?>" type="image/webp">
                            <img src="<?= asset('/assets/products/piccalilli-pickles.png') ?>" alt="<?= e(t('Piccalilli Mustard Pickles', 'Πίκλες Μουστάρδας')) ?>" width="180" height="180" loading="lazy" decoding="async">
                        </picture>
                    </div>
                    <div class="jar-vignette-item jar-vignette-item--side">
                        <picture>
                            <source srcset="<?= asset('/assets/products/pimento-stuffed-olives.webp') ?>" type="image/webp">
                            <img src="<?= asset('/assets/products/pimento-stuffed-olives.png') ?>" alt="<?= e(t('Stuffed Green Olives', 'Ελιές Γεμιστές')) ?>" width="140" height="140" loading="lazy" decoding="async">
                        </picture>
                    </div>
                </div>
                <div class="jar-vignette-caption">
                    <?= e(t('Signature Morphakis pickles & olives produced in Meneou', 'Χαρακτηριστικά τουρσιά και ελιές Μορφάκης από το Μενεού')) ?>
                </div>
            </div>
        </div>

        <!-- Company Timeline & Legal Identity -->
        <div class="history-panel">
            <div class="history-panel-head">
                <img src="<?= asset('/assets/icons/file-text.svg') ?>" width="24" height="24" alt="" aria-hidden="true">
                <h2><?= e(t('Company History & Legal Identity', 'Εταιρική Ιστορία & Νομική Ταυτότητα')) ?></h2>
            </div>

            <p class="editorial-copy">
                <?= e(t(
                    'Food production and traditional pickling began in 1957 as a family enterprise. On 13 July 1977, the business was formally incorporated under Cyprus company law as Charalampos Morphakis Limited.',
                    'Η παραγωγή τροφίμων και τα παραδοσιακά τουρσιά ξεκίνησαν το 1957 ως οικογενειακή επιχείρηση. Στις 13 Ιουλίου 1977 η εταιρεία συστάθηκε επίσημα βάσει του κυπριακού δικαίου ως Χαράλαμπος Μορφάκης Λίμιτεδ.'
                )) ?>
            </p>

            <div class="milestone-grid">
                <div class="milestone-card">
                    <div class="milestone-date milestone-date--crimson">1957</div>
                    <div class="milestone-title"><?= e(t('Family Production Begins', 'Έναρξη Παραγωγής')) ?></div>
                    <div class="milestone-desc">
                        <?= e(t('Family-run food preserving and pickling begins in Cyprus, including traditional piccalilli mustard pickles.', 'Ξεκινά η οικογενειακή παραγωγή τουρσιών και συντηρημένων τροφίμων, συμπεριλαμβανομένων των πικλών μουστάρδας.')) ?>
                    </div>
                </div>

                <div class="milestone-card">
                    <div class="milestone-date milestone-date--olive"><?= e(t(COMPANY_INCORPORATED_DATE_EN, COMPANY_INCORPORATED_DATE_EL)) ?></div>
                    <div class="milestone-title"><?= e(t('Corporate Registration', 'Επίσημη Εγγραφή HE 9720')) ?></div>
                    <div class="milestone-desc">
                        <?= e(t('Charalampos Morphakis Limited incorporated under registration number HE 9720.', 'Σύσταση της Χαράλαμπος Μορφάκης Λίμιτεδ με αριθμό εγγραφής HE 9720.')) ?>
                    </div>
                </div>

                <div class="milestone-card">
                    <div class="milestone-date milestone-date--gold"><?= e(t('Today', 'Σήμερα')) ?></div>
                    <div class="milestone-title"><?= e(t('Five Core Product Ranges', 'Πέντε Σειρές Προϊόντων')) ?></div>
                    <div class="milestone-desc">
                        <?= e(t('Offering ' . $counts['all'] . ' distinct catalogue items in retail and foodservice pack sizes from Meneou, Larnaca.', 'Παραγωγή ' . $counts['all'] . ' προϊόντων σε συσκευασίες λιανικής και εστίασης από το Μενεού Λάρνακας.')) ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Culinary Traditions -->
        <div class="heritage-grid heritage-grid--spaced">
            <div class="jar-vignette">
                <div class="jar-vignette-stage">
                    <div class="jar-vignette-item jar-vignette-item--side">
                        <picture>
                            <source srcset="<?= asset('/assets/products/bitter-orange-peel-table-sweet.webp') ?>" type="image/webp">
                            <img src="<?= asset('/assets/products/bitter-orange-peel-table-sweet.png') ?>" alt="<?= e(t('Bitter Orange Peel Table Sweet', 'Κιτρόμηλο Τυλιχτό')) ?>" width="140" height="140" loading="lazy" decoding="async">
                        </picture>
                    </div>
                    <div class="jar-vignette-item jar-vignette-item--center">
                        <picture>
                            <source srcset="<?= asset('/assets/products/walnuts-table-sweet.webp') ?>" type="image/webp">
                            <img src="<?= asset('/assets/products/walnuts-table-sweet.png') ?>" alt="<?= e(t('Walnuts Table Sweet', 'Γλυκό Καρυδάκι')) ?>" width="180" height="180" loading="lazy" decoding="async">
                        </picture>
                    </div>
                    <div class="jar-vignette-item jar-vignette-item--side">
                        <picture>
                            <source srcset="<?= asset('/assets/products/bergamot-peel-table-sweet.webp') ?>" type="image/webp">
                            <img src="<?= asset('/assets/products/bergamot-peel-table-sweet.png') ?>" alt="<?= e(t('Bergamot Peel Table Sweet', 'Γλυκό Περγαμόντο')) ?>" width="140" height="140" loading="lazy" decoding="async">
                        </picture>
                    </div>
                </div>
                <div class="jar-vignette-caption">
                    <?= e(t('Cyprus Table Sweets — traditional walnuts, bitter orange, and bergamot', 'Κυπριακά Γλυκά Κουταλιού — καρυδάκι, κιτρόμηλο και περγαμόντο')) ?>
                </div>
            </div>

            <div>
                <h2 class="editorial-heading">
                    <?= e(t('From Everyday Pantries to Hospitality Tables', 'Από το Καθημερινό Τραπέζι στη Φιλοξενία')) ?>
                </h2>
                <p class="editorial-copy">
                    <?= e(t(
                        'From crisp pickled gherkins, olives, caper leaves, and piccalilli for the Cypriot meze table, to fruit jams, canned legumes and mushrooms, table sauces, and spoon sweets served with coffee, our range spans everyday meals and hospitality.',
                        'Από τραγανά αγγουράκια, ελιές, καππάρι και πίκλες μουστάρδας για τον κυπριακό μεζέ, μέχρι μαρμελάδες, κονσέρβες, σάλτσες και παραδοσιακά γλυκά του κουταλιού για τον καφέ, η γκάμα μας καλύπτει κάθε τραπέζι.'
                    )) ?>
                </p>
                <p class="editorial-copy">
                    <?= e(t(
                        'For specific SKU details, bulk catering formats, or company history enquiries, contact our office in Meneou directly.',
                        'Για πληροφορίες κωδικών, συσκευασίες εστίασης ή εταιρικές ερωτήσεις, επικοινωνήστε απευθείας με το γραφείο μας στο Μενεού.'
                    )) ?>
                </p>
            </div>
        </div>

        <div class="cta-row cta-row--center">
            <a href="<?= url('/products.php') ?>" class="btn btn-primary">
                <?= e(t('Browse All ' . $counts['all'] . ' Products', 'Δείτε και τα ' . $counts['all'] . ' Προϊόντα')) ?> →
            </a>
            <a href="<?= url('/contact.php') ?>" class="btn btn-secondary">
                <?= e(t('Contact Morphakis Office', 'Επικοινωνία με το Γραφείο μας')) ?>
            </a>
        </div>
    </div>
</section>

<script type="application/ld+json">
<?= render_breadcrumb_schema([
    ['name' => t('Home', 'Αρχική'), 'url' => '/index.php'],
    ['name' => t('Our Story', 'Η Ιστορία μας'), 'url' => '/about.php'],
]) ?>
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
