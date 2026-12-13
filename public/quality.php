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
<div class="section section-cream" style="padding-top:clamp(3rem, 6vw, 5rem); padding-bottom:2.5rem; border-bottom:1px solid var(--border-subtle);">
    <div class="container" style="max-width:900px; text-align:center;">
        <span class="section-eyebrow"><?= e(t('Production & Specifications', 'Παραγωγή & Προδιαγραφές')) ?></span>
        <h1 style="font-family:var(--font-heading); font-size:clamp(2.25rem, 4.5vw, 3.5rem); font-weight:800; line-height:1.15; margin-bottom:1rem;">
            <?= e(t('Quality Grounded in Tradition Since 1957', 'Ποιότητα και Παράδοση από το 1957')) ?>
        </h1>
        <p style="font-size:1.125rem; color:var(--text-muted); line-height:1.7;">
            <?= e(t(
                'Charalampos Morphakis Limited produces ' . $counts['all'] . ' distinct food products in Meneou, Larnaca. Explore our production approach below or ask our team directly for product specifications.',
                'Η Χαράλαμπος Μορφάκης Λίμιτεδ παράγει ' . $counts['all'] . ' προϊόντα στο Μενεού Λάρνακας. Δείτε τις βασικές αρχές παραγωγής μας ή ζητήστε απευθείας τεχνικές προδιαγραφές.'
            )) ?>
        </p>
    </div>
</div>

<!-- Quality Pillars Grid -->
<section class="section section-white">
    <div class="container" style="max-width:1100px;">
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:2rem; margin-bottom:4rem;">
            <!-- Pillar 1 -->
            <div style="background:var(--bg-cream-soft); border:1px solid var(--border-subtle); border-radius:var(--radius-lg); padding:2rem;">
                <div class="category-icon" style="background:var(--color-olive-light); color:var(--color-olive-dark);">
                    <img src="<?= asset('/assets/icons/location.svg') ?>" width="24" height="24" alt="" aria-hidden="true">
                </div>
                <h2 style="font-family:var(--font-heading); font-size:1.3rem; font-weight:700; margin-bottom:0.75rem;">
                    <?= e(t('Meneou, Larnaca Production', 'Παραγωγή στο Μενεού Λάρνακας')) ?>
                </h2>
                <p style="font-size:0.9375rem; color:var(--text-muted); line-height:1.6;">
                    <?= e(t(
                        'Situated in an active agricultural district of Larnaca, our facility has produced pickles, olives, jams, canned vegetables, sauces, and table sweets for more than two generations.',
                        'Με έδρα μια αγροτική περιοχή της επαρχίας Λάρνακας, η μονάδα μας παράγει τουρσιά, ελιές, μαρμελάδες, κονσέρβες, σάλτσες και γλυκά του κουταλιού επί δύο γενιές.'
                    )) ?>
                </p>
            </div>

            <!-- Pillar 2 -->
            <div style="background:var(--bg-cream-soft); border:1px solid var(--border-subtle); border-radius:var(--radius-lg); padding:2rem;">
                <div class="category-icon" style="background:var(--color-crimson-light); color:var(--color-crimson);">
                    <img src="<?= asset('/assets/icons/award.svg') ?>" width="24" height="24" alt="" aria-hidden="true">
                </div>
                <h2 style="font-family:var(--font-heading); font-size:1.3rem; font-weight:700; margin-bottom:0.75rem;">
                    <?= e(t('Recipes Built Since 1957', 'Συνταγές από το 1957')) ?>
                </h2>
                <p style="font-size:0.9375rem; color:var(--text-muted); line-height:1.6;">
                    <?= e(t(
                        'From our long-established family recipe for piccalilli mustard pickles to traditional Cypriot spoon sweets and mosphilo jelly, our recipes are tuned for Mediterranean palates.',
                        'Από την παλιά οικογενειακή συνταγή για πίκλες μουστάρδας έως τα παραδοσιακά γλυκά του κουταλιού και τον ζελέ μοσφίλου, οι συνταγές μας τιμούν τη μεσογειακή γεύση.'
                    )) ?>
                </p>
            </div>

            <!-- Pillar 3 -->
            <div style="background:var(--bg-cream-soft); border:1px solid var(--border-subtle); border-radius:var(--radius-lg); padding:2rem;">
                <div class="category-icon" style="background:var(--color-gold-light); color:var(--color-gold-dark);">
                    <img src="<?= asset('/assets/icons/jar.svg') ?>" width="24" height="24" alt="" aria-hidden="true">
                </div>
                <h2 style="font-family:var(--font-heading); font-size:1.3rem; font-weight:700; margin-bottom:0.75rem;">
                    <?= e(t('Dedicated Jam Ranges', 'Εξειδικευμένες Σειρές Μαρμελάδων')) ?>
                </h2>
                <p style="font-size:0.9375rem; color:var(--text-muted); line-height:1.6;">
                    <?= e(t(
                        'Our jams catalogue covers standard 340g jars, 360g Extra fruit jams, 240g Diabetic-Dietetic varieties sweetened with sorbitol instead of sugar, and 3 kg / 14 kg catering buckets (including normal, oven-type, and diabetic options on request).',
                        'Η σειρά μαρμελάδων μας περιλαμβάνει βάζα 340g, σειρά 360g Extra, 240g Διαβητικές-Διαιτητικές με σορβιτόλη αντί ζάχαρης, καθώς και κουβάδες εστίασης 3 kg / 14 kg (συνήθεις, φούρνου και διαβητικές κατόπιν ζήτησης).'
                    )) ?>
                </p>
            </div>

            <!-- Pillar 4 -->
            <div style="background:var(--bg-cream-soft); border:1px solid var(--border-subtle); border-radius:var(--radius-lg); padding:2rem;">
                <div class="category-icon" style="background:#edf5e8; color:var(--color-leaf);">
                    <img src="<?= asset('/assets/icons/package.svg') ?>" width="24" height="24" alt="" aria-hidden="true">
                </div>
                <h2 style="font-family:var(--font-heading); font-size:1.3rem; font-weight:700; margin-bottom:0.75rem;">
                    <?= e(t('Retail & Foodservice Formats', 'Συσκευασίες Λιανικής & Εστίασης')) ?>
                </h2>
                <p style="font-size:0.9375rem; color:var(--text-muted); line-height:1.6;">
                    <?= e(t(
                        'Across our five catalogues we pack retail jars and bottles (190 ml–1 kg), catering cans and jars (1.4 kg–5 kg), and bulk foodservice tins, buckets, and barrels up to 20 kg net on selected pickle lines.',
                        'Στους πέντε καταλόγους μας συσκευάζουμε από βαζάκια και φιάλες λιανικής (190 ml–1 kg) έως επαγγελματικά δοχεία 1.4 kg–5 kg και μεγάλους περιέκτες έως 20 kg καθ. βάρος σε επιλεγμένα τουρσιά.'
                    )) ?>
                </p>
            </div>

            <!-- Pillar 5 -->
            <div style="background:var(--bg-cream-soft); border:1px solid var(--border-subtle); border-radius:var(--radius-lg); padding:2rem;">
                <div class="category-icon" style="background:#fbf2ea; color:var(--color-terracotta);">
                    <img src="<?= asset('/assets/icons/shield-check.svg') ?>" width="24" height="24" alt="" aria-hidden="true">
                </div>
                <h2 style="font-family:var(--font-heading); font-size:1.3rem; font-weight:700; margin-bottom:0.75rem;">
                    <?= e(t('Consistent Product Standards', 'Σταθερές Προδιαγραφές Προϊόντων')) ?>
                </h2>
                <p style="font-size:0.9375rem; color:var(--text-muted); line-height:1.6;">
                    <?= e(t(
                        'We welcome trade buyers, foodservice operators, and retail partners to verify exact product formulations, drained weights, ingredients, and allergen details directly with our team.',
                        'Εμπορικοί συνεργάτες, επαγγελματίες εστίασης και αγοραστές λιανικής μπορούν να ζητήσουν απευθείας από την ομάδα μας αναλυτικά στοιχεία συστατικών, αλλεργιογόνων και στραγγισμένου βάρους.'
                    )) ?>
                </p>
            </div>

            <!-- Pillar 6 -->
            <div style="background:var(--bg-cream-soft); border:1px solid var(--border-subtle); border-radius:var(--radius-lg); padding:2rem;">
                <div class="category-icon" style="background:#faebf3; color:var(--color-plum);">
                    <img src="<?= asset('/assets/icons/file-text.svg') ?>" width="24" height="24" alt="" aria-hidden="true">
                </div>
                <h2 style="font-family:var(--font-heading); font-size:1.3rem; font-weight:700; margin-bottom:0.75rem;">
                    <?= e(t('Documentation on Request', 'Τεκμηρίωση Κατόπιν Αιτήματος')) ?>
                </h2>
                <p style="font-size:0.9375rem; color:var(--text-muted); line-height:1.6;">
                    <?= e(t(
                        'Need current product specification sheets, EAN barcodes, shelf-life guidance, or documentation for a specific SKU? Ask us directly and our office will provide the latest details.',
                        'Χρειάζεστε φύλλα προδιαγραφών, κωδικούς EAN, πληροφορίες διατήρησης ή έγγραφα για συγκεκριμένο κωδικό; Επικοινωνήστε μαζί μας για τα επίσημα στοιχεία.'
                    )) ?>
                </p>
            </div>
        </div>

        <!-- Technical Specification Callout -->
        <div style="background:linear-gradient(135deg, #1c221b 0%, #293327 100%); color:#ffffff; border-radius:var(--radius-lg); padding:2.5rem; text-align:center;">
            <h2 style="font-family:var(--font-heading); font-size:1.75rem; font-weight:700; color:var(--color-gold); margin-bottom:0.75rem;">
                <?= e(t('Ask Us for Product Specifications', 'Ζητήστε Προδιαγραφές Προϊόντων')) ?>
            </h2>
            <p style="color:#dfd7c8; max-width:650px; margin:0 auto 1.5rem; font-size:1rem; line-height:1.6;">
                <?= e(t(
                    'Tell us which products and pack sizes you are evaluating, and our office in Meneou will respond with current availability and specification details.',
                    'Ενημερώστε μας για τα προϊόντα και τις συσκευασίες που σας ενδιαφέρουν και το γραφείο μας στο Μενεού θα σας δώσει τις τρέχουσες πληροφορίες.'
                )) ?>
            </p>
            <div style="display:flex; justify-content:center; gap:1rem; flex-wrap:wrap;">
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

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
