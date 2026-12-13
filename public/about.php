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
<div class="section section-cream" style="padding-top:clamp(3rem, 6vw, 5rem); padding-bottom:2.5rem; border-bottom:1px solid var(--border-subtle);">
    <div class="container" style="max-width:900px; text-align:center;">
        <span class="section-eyebrow"><?= e(t('Family Heritage', 'Οικογενειακή Παράδοση')) ?></span>
        <h1 style="font-family:var(--font-heading); font-size:clamp(2.25rem, 4.5vw, 3.5rem); font-weight:800; line-height:1.15; margin-bottom:1rem;">
            <?= e(t('Producing Cypriot Foods Since 1957', 'Παρασκευάζοντας Κυπριακά Προϊόντα από το 1957')) ?>
        </h1>
        <p style="font-size:1.125rem; color:var(--text-muted); line-height:1.7;">
            <?= e(t(
                'Charalampos Morphakis Limited is a family-run Cypriot food producer based in Meneou, Larnaca District, continuing two generations of food pickling and preserving experience.',
                'Η Χαράλαμπος Μορφάκης Λίμιτεδ είναι οικογενειακή κυπριακή επιχείρηση τροφίμων με έδρα το Μενεού Λάρνακας, που συνεχίζει την παράδοση δύο γενεών στα τουρσιά, τις μαρμελάδες και τα παραδοσιακά γλυκά.'
            )) ?>
        </p>
    </div>
</div>

<!-- Main Story Content -->
<section class="section section-white">
    <div class="container" style="max-width:1000px;">
        <div class="heritage-grid" style="margin-bottom:4rem;">
            <div>
                <h2 style="font-family:var(--font-heading); font-size:1.75rem; font-weight:700; margin-bottom:1rem; color:var(--text-main);">
                    <?= e(t('Based in Meneou, Larnaca District', 'Με Έδρα το Μενεού, Επαρχία Λάρνακας')) ?>
                </h2>
                <p style="font-size:1rem; color:var(--text-muted); line-height:1.7; margin-bottom:1rem;">
                    <?= e(t(
                        'Our food production and preserving journey began in 1957. Operating from the agricultural district of Meneou in Larnaca, our recipes are shaped for the Mediterranean table and Cypriot culinary tastes.',
                        'Η πορεία μας στην παραγωγή και συντήρηση τροφίμων ξεκίνησε το 1957. Από την αγροτική περιοχή του Μενεού στη Λάρνακα, οι συνταγές μας είναι προσαρμοσμένες στη μεσογειακή κουζίνα και στις κυπριακές γευστικές παραδόσεις.'
                    )) ?>
                </p>
                <p style="font-size:1rem; color:var(--text-muted); line-height:1.7;">
                    <?= e(t(
                        'Over two family generations, what began as small kitchen-developed recipes expanded into a dedicated food manufacturing facility producing ' . $counts['all'] . ' distinct products across pickled vegetables and olives, fruit jams, Cyprus table sweets, canned foods, and sauces.',
                        'Σε βάθος δύο οικογενειακών γενεών, οι πρώτες συνταγές εξελίχθηκαν σε μια οργανωμένη μονάδα παραγωγής με ' . $counts['all'] . ' προϊόντα σε τουρσιά και ελιές, μαρμελάδες, γλυκά του κουταλιού, κονσέρβες και σάλτσες.'
                    )) ?>
                </p>
            </div>
            <div>
                <div class="heritage-image-frame">
                    <picture>
                        <source srcset="<?= asset('/assets/lifestyle/lifestyle-peppers-herbs.webp') ?>" type="image/webp">
                        <img src="<?= asset('/assets/lifestyle/lifestyle-peppers-herbs.webp') ?>"
                             alt="<?= e(t('Fresh peppers, herbs, and Mediterranean pickling ingredients', 'Φρέσκες πιπεριές, μυρωδικά και μεσογειακά υλικά')) ?>"
                             width="500"
                             height="380"
                             loading="lazy">
                    </picture>
                </div>
            </div>
        </div>

        <!-- Company Timeline & Legal Identity -->
        <div style="background:var(--bg-cream-soft); border:1px solid var(--border-subtle); border-radius:var(--radius-lg); padding:2.5rem; margin-bottom:4rem;">
            <div style="display:flex; align-items:center; gap:0.75rem; margin-bottom:1rem;">
                <img src="<?= asset('/assets/icons/file-text.svg') ?>" width="24" height="24" alt="" aria-hidden="true">
                <h2 style="font-family:var(--font-heading); font-size:1.35rem; font-weight:700; color:var(--text-main); margin:0;">
                    <?= e(t('Company History & Legal Identity', 'Εταιρική Ιστορία & Νομική Ταυτότητα')) ?>
                </h2>
            </div>

            <p style="font-size:0.9375rem; color:var(--text-muted); line-height:1.6; margin-bottom:1.5rem;">
                <?= e(t(
                    'Food production and traditional pickling began in 1957 as a family enterprise. On 13 July 1977, the business was formally incorporated under Cyprus company law as Charalampos Morphakis Limited.',
                    'Η παραγωγή τροφίμων και τα παραδοσιακά τουρσιά ξεκίνησαν το 1957 ως οικογενειακή επιχείρηση. Στις 13 Ιουλίου 1977 η εταιρεία συστάθηκε επίσημα βάσει του κυπριακού δικαίου ως Χαράλαμπος Μορφάκης Λίμιτεδ.'
                )) ?>
            </p>

            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:1.5rem;">
                <div style="background:#ffffff; border:1px solid var(--border-strong); border-radius:var(--radius-md); padding:1.25rem;">
                    <div style="font-size:1.5rem; font-weight:800; color:var(--color-crimson); font-family:var(--font-heading);">1957</div>
                    <div style="font-weight:700; font-size:1rem; margin:0.25rem 0;"><?= e(t('Family Production Begins', 'Έναρξη Παραγωγής')) ?></div>
                    <div style="font-size:0.875rem; color:var(--text-muted);">
                        <?= e(t('Family-run food preserving and pickling begins in Cyprus, including traditional piccalilli mustard pickles.', 'Ξεκινά η οικογενειακή παραγωγή τουρσιών και συντηρημένων τροφίμων, συμπεριλαμβανομένων των πικλών μουστάρδας.')) ?>
                    </div>
                </div>

                <div style="background:#ffffff; border:1px solid var(--border-strong); border-radius:var(--radius-md); padding:1.25rem;">
                    <div style="font-size:1.5rem; font-weight:800; color:var(--color-olive-dark); font-family:var(--font-heading);"><?= e(t(COMPANY_INCORPORATED_DATE_EN, COMPANY_INCORPORATED_DATE_EL)) ?></div>
                    <div style="font-weight:700; font-size:1rem; margin:0.25rem 0;"><?= e(t('Corporate Registration', 'Επίσημη Εγγραφή HE 9720')) ?></div>
                    <div style="font-size:0.875rem; color:var(--text-muted);">
                        <?= e(t('Charalampos Morphakis Limited incorporated under registration number HE 9720.', 'Σύσταση της Χαράλαμπος Μορφάκης Λίμιτεδ με αριθμό εγγραφής HE 9720.')) ?>
                    </div>
                </div>

                <div style="background:#ffffff; border:1px solid var(--border-strong); border-radius:var(--radius-md); padding:1.25rem;">
                    <div style="font-size:1.5rem; font-weight:800; color:var(--color-gold-dark); font-family:var(--font-heading);"><?= e(t('Today', 'Σήμερα')) ?></div>
                    <div style="font-weight:700; font-size:1rem; margin:0.25rem 0;"><?= e(t('Five Core Product Ranges', 'Πέντε Σειρές Προϊόντων')) ?></div>
                    <div style="font-size:0.875rem; color:var(--text-muted);">
                        <?= e(t('Offering ' . $counts['all'] . ' distinct catalogue items in retail and foodservice pack sizes from Meneou, Larnaca.', 'Παραγωγή ' . $counts['all'] . ' προϊόντων σε συσκευασίες λιανικής και εστίασης από το Μενεού Λάρνακας.')) ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Culinary Traditions -->
        <div class="heritage-grid" style="margin-bottom:4rem;">
            <div>
                <div class="heritage-image-frame">
                    <picture>
                        <source srcset="<?= asset('/assets/lifestyle/lifestyle-table-sweets.webp') ?>" type="image/webp">
                        <img src="<?= asset('/assets/lifestyle/lifestyle-table-sweets.webp') ?>"
                             alt="<?= e(t('Traditional Cypriot spoon sweets served in glass dishes', 'Παραδοσιακά κυπριακά γλυκά του κουταλιού')) ?>"
                             width="500"
                             height="380"
                             loading="lazy">
                    </picture>
                </div>
            </div>
            <div>
                <h2 style="font-family:var(--font-heading); font-size:1.75rem; font-weight:700; margin-bottom:1rem; color:var(--text-main);">
                    <?= e(t('From Everyday Pantries to Hospitality Tables', 'Από το Καθημερινό Τραπέζι στη Φιλοξενία')) ?>
                </h2>
                <p style="font-size:1rem; color:var(--text-muted); line-height:1.7; margin-bottom:1rem;">
                    <?= e(t(
                        'From crisp pickled gherkins, olives, caper leaves, and piccalilli for the Cypriot meze table, to fruit jams, canned legumes and mushrooms, table sauces, and traditional spoon sweets served with coffee, our range reflects decades of local culinary tradition.',
                        'Από τραγανά αγγουράκια, ελιές, καππάρι και πίκλες μουστάρδας για τον κυπριακό μεζέ, μέχρι μαρμελάδες, κονσέρβες, σάλτσες και παραδοσιακά γλυκά του κουταλιού για τον καφέ, η γκάμα μας αντανακλά δεκαετίες κυπριακής παράδοσης.'
                    )) ?>
                </p>
                <p style="font-size:1rem; color:var(--text-muted); line-height:1.7;">
                    <?= e(t(
                        'For specific product details, bulk catering formats, or company history enquiries, please reach out directly to our office in Meneou.',
                        'Για περισσότερες πληροφορίες σχετικά με τα προϊόντα, τις συσκευασίες εστίασης ή την εταιρεία μας, επικοινωνήστε απευθείας με το γραφείο μας στο Μενεού.'
                    )) ?>
                </p>
            </div>
        </div>

        <!-- CTAs -->
        <div style="display:flex; justify-content:center; gap:1rem; flex-wrap:wrap; text-align:center;">
            <a href="<?= url('/products.php') ?>" class="btn btn-primary">
                <?= e(t('Browse All ' . $counts['all'] . ' Products', 'Δείτε και τα ' . $counts['all'] . ' Προϊόντα')) ?> →
            </a>
            <a href="<?= url('/contact.php') ?>" class="btn btn-secondary">
                <?= e(t('Contact Morphakis', 'Επικοινωνία')) ?>
            </a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
