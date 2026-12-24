<?php
/**
 * MORPHAKIS CYPRIOT FOODS — SERVING IDEAS & PAIRINGS
 * Bilingual culinary pairing suggestions grounded strictly in catalogue products & pack sizes
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

$pageTitle = t('Serving Ideas & Meze Pairings', 'Ιδέες Σερβιρίσματος & Κυπριακός Μεζές') . ' | ' . SITE_NAME;
$pageDescription = t(
    'Traditional Cypriot serving ideas for Morphakis pickled gherkins, olives, capers, table sweets, and fruit jams.',
    'Παραδοσιακές κυπριακές ιδέες σερβιρίσματος για τα τουρσιά, τις ελιές, το καππάρι, τα γλυκά του κουταλιού και τις μαρμελάδες Μορφάκης.'
);
$activeNav = 'recipes';

require_once __DIR__ . '/../includes/header.php';

/**
 * Render a live product chip generated directly from data/products.php
 */
function render_serving_chip(string $slug): string
{
    $p = find_product_by_slug($slug);
    if (!$p) {
        return '';
    }
    $name = CURRENT_LANG === 'el' ? $p['name_el'] : $p['name_en'];
    $sizes = array_map('format_pack_size', $p['pack_sizes']);
    $sizeSummary = count($sizes) > 1
        ? ($sizes[0] . ' – ' . $sizes[count($sizes) - 1])
        : ($sizes[0] ?? '');
    $label = $sizeSummary !== '' ? ($name . ' (' . $sizeSummary . ')') : $name;

    return '<a href="' . e(url('/product.php?slug=' . urlencode($slug))) . '" class="size-tag size-tag--link">' . e($label) . '</a>';
}
?>

<!-- Header -->
<div class="page-hero">
    <div class="container">
        <nav aria-label="<?= e(t('Breadcrumbs', 'Πλοήγηση')) ?>" class="breadcrumbs">
            <a href="<?= url('/index.php') ?>"><?= e(t('Home', 'Αρχική')) ?></a>
            <span class="breadcrumbs-sep" aria-hidden="true">/</span>
            <span class="breadcrumbs-current"><?= e(t('Serving Ideas', 'Ιδέες Σερβιρίσματος')) ?></span>
        </nav>
        <h1 class="page-hero-title">
            <?= e(t('Serving ideas & culinary pairings', 'Ιδέες σερβιρίσματος & συνδυασμοί')) ?>
        </h1>
        <p class="page-hero-lead">
            <?= e(t(
                'Traditional ways to serve Morphakis pickles, olives, capers, canned staples, jams, and table sweets across everyday Cypriot meals and hospitality tables.',
                'Παραδοσιακοί τρόποι σερβιρίσματος για τα τουρσιά, τις ελιές, το καππάρι, τις κονσέρβες, τις μαρμελάδες και τα γλυκά του κουταλιού Μορφάκης στο κυπριακό τραπέζι.'
            )) ?>
        </p>
    </div>
</div>

<!-- Serving Pairings Grid -->
<section class="section section-white">
    <div class="container container-wide-inner">
        <div class="pairing-stack">
            <!-- Pairing 1: Souvla & Pickles -->
            <div class="pairing-grid">
                <div>
                    <div class="pairing-kicker">
                        <img src="<?= asset('/assets/icons/utensils.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                        <span><?= e(t('Sunday table', 'Το κυριακάτικο τραπέζι')) ?></span>
                    </div>
                    <h2 class="editorial-heading">
                        <?= e(t('Charcoal-grilled souvla & tangy pickles', 'Κυπριακή σούβλα & τραγανά τουρσιά')) ?>
                    </h2>
                    <p class="editorial-copy">
                        <?= e(t(
                            'Grilled souvla and kebabs are traditionally served alongside crisp pickled gherkins, whole hot chillies, and tangy piccalilli mustard pickles to balance rich roasted meats.',
                            'Η σούβλα και τα σουβλάκια σερβίρονται παραδοσιακά με τραγανά ξυδάτα αγγουράκια, καυτερά πιπεράκια και πίκλες μουστάρδας που ισορροπούν τη γεύση των ψητών κρεάτων.'
                        )) ?>
                    </p>
                    <div class="pairing-products-box">
                        <strong class="pairing-products-label">
                            <?= e(t('Catalogue Products Used:', 'Προϊόντα Καταλόγου:')) ?>
                        </strong>
                        <div class="pairing-chips">
                            <?= render_serving_chip('pickled-gherkins') ?>
                            <?= render_serving_chip('piccalilli-pickles') ?>
                            <?= render_serving_chip('pickled-hot-chillies') ?>
                        </div>
                    </div>
                </div>

                <div class="jar-vignette">
                    <div class="jar-vignette-stage">
                        <div class="jar-vignette-item jar-vignette-item--side">
                            <picture>
                                <source srcset="<?= asset('/assets/products/pickled-hot-chillies.webp') ?>" type="image/webp">
                                <img src="<?= asset('/assets/products/pickled-hot-chillies.png') ?>" alt="<?= e(t('Pickled Hot Chillies', 'Καυτερά Πιπεράκια Ξυδάτα')) ?>" width="140" height="140" loading="lazy" decoding="async">
                            </picture>
                        </div>
                        <div class="jar-vignette-item jar-vignette-item--center">
                            <picture>
                                <source srcset="<?= asset('/assets/products/pickled-gherkins.webp') ?>" type="image/webp">
                                <img src="<?= asset('/assets/products/pickled-gherkins.png') ?>" alt="<?= e(t('Pickled Gherkins', 'Αγγουράκια Ξυδάτα')) ?>" width="180" height="180" loading="lazy" decoding="async">
                            </picture>
                        </div>
                        <div class="jar-vignette-item jar-vignette-item--side">
                            <picture>
                                <source srcset="<?= asset('/assets/products/piccalilli-pickles.webp') ?>" type="image/webp">
                                <img src="<?= asset('/assets/products/piccalilli-pickles.png') ?>" alt="<?= e(t('Piccalilli Pickles', 'Πίκλες Μουστάρδας')) ?>" width="140" height="140" loading="lazy" decoding="async">
                            </picture>
                        </div>
                    </div>
                    <div class="jar-vignette-caption">
                        <?= e(t('Chillies, gherkins, and piccalilli mustard pickles', 'Πιπεράκια, αγγουράκια ξυδάτα και πίκλες μουστάρδας')) ?>
                    </div>
                </div>
            </div>

            <!-- Pairing 2: Village Meze Platter -->
            <div class="pairing-grid pairing-grid-reverse">
                <div class="jar-vignette">
                    <div class="jar-vignette-stage">
                        <div class="jar-vignette-item jar-vignette-item--side">
                            <picture>
                                <source srcset="<?= asset('/assets/products/pickled-caper-leaves.webp') ?>" type="image/webp">
                                <img src="<?= asset('/assets/products/pickled-caper-leaves.png') ?>" alt="<?= e(t('Pickled Caper Leaves', 'Καππάρι Φύλλα Ξυδάτα')) ?>" width="140" height="140" loading="lazy" decoding="async">
                            </picture>
                        </div>
                        <div class="jar-vignette-item jar-vignette-item--center">
                            <picture>
                                <source srcset="<?= asset('/assets/products/pimento-stuffed-olives.webp') ?>" type="image/webp">
                                <img src="<?= asset('/assets/products/pimento-stuffed-olives.png') ?>" alt="<?= e(t('Pimento Stuffed Olives', 'Ελιές Γεμιστές με Πιπεριά')) ?>" width="180" height="180" loading="lazy" decoding="async">
                            </picture>
                        </div>
                        <div class="jar-vignette-item jar-vignette-item--side">
                            <picture>
                                <source srcset="<?= asset('/assets/products/pickled-capers.webp') ?>" type="image/webp">
                                <img src="<?= asset('/assets/products/pickled-capers.png') ?>" alt="<?= e(t('Pickled Capers', 'Κουτρούβι Ξυδάτο')) ?>" width="140" height="140" loading="lazy" decoding="async">
                            </picture>
                        </div>
                    </div>
                    <div class="jar-vignette-caption">
                        <?= e(t('Pimento stuffed olives, pickled caper leaves, and capers', 'Ελιές γεμιστές με πιπεριά, καππάρι και κουτρούβι')) ?>
                    </div>
                </div>

                <div>
                    <div class="pairing-kicker">
                        <img src="<?= asset('/assets/icons/olive.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                        <span><?= e(t('The meze starter', 'Η αρχή του μεζέ')) ?></span>
                    </div>
                    <h2 class="editorial-heading">
                        <?= e(t('Stuffed olives, caper leaves & koutrouvi', 'Ελιές με πιπεριά, καππάρι & κουτρούβι')) ?>
                    </h2>
                    <p class="editorial-copy">
                        <?= e(t(
                            'Dress stuffed green olives, pickled caper leaves (kappari), and pickled capers (koutrouvi) with a little olive oil and serve alongside village bread, tomato salad, and grilled halloumi.',
                            'Σερβίρετε πράσινες ελιές γεμιστές με πιπεριά, καππάρι (φύλλα και βλαστούς) και κουτρούβι με λίγο ελαιόλαδο, δίπλα σε χωριάτικο ψωμί, ντοματοσαλάτα και ψητό χαλούμι.'
                        )) ?>
                    </p>
                    <div class="pairing-products-box">
                        <strong class="pairing-products-label">
                            <?= e(t('Catalogue Products Used:', 'Προϊόντα Καταλόγου:')) ?>
                        </strong>
                        <div class="pairing-chips">
                            <?= render_serving_chip('pimento-stuffed-olives') ?>
                            <?= render_serving_chip('pickled-caper-leaves') ?>
                            <?= render_serving_chip('pickled-capers') ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pairing 3: Traditional Table Sweets & Coffee -->
            <div class="pairing-grid">
                <div>
                    <div class="pairing-kicker">
                        <img src="<?= asset('/assets/icons/sweet.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                        <span><?= e(t('The hospitality ritual', 'Το κέρασμα της φιλοξενίας')) ?></span>
                    </div>
                    <h2 class="editorial-heading">
                        <?= e(t('Afternoon table sweets & Cypriot coffee', 'Γλυκό του κουταλιού & κυπριακός καφές')) ?>
                    </h2>
                    <p class="editorial-copy">
                        <?= e(t(
                            'In Cypriot hospitality, spoon sweets are served chilled on a small glass saucer with iced water and freshly brewed coffee — or spooned over strained yoghurt and vanilla ice cream.',
                            'Στην κυπριακή φιλοξενία, τα γλυκά του κουταλιού προσφέρονται δροσερά σε γυάλινο πιατάκι με παγωμένο νερό και κυπριακό καφέ — ή πάνω σε στραγγιστό γιαούρτι και παγωτό.'
                        )) ?>
                    </p>
                    <div class="pairing-products-box">
                        <strong class="pairing-products-label">
                            <?= e(t('Catalogue Products Used:', 'Προϊόντα Καταλόγου:')) ?>
                        </strong>
                        <div class="pairing-chips">
                            <?= render_serving_chip('walnuts-table-sweet') ?>
                            <?= render_serving_chip('bitter-orange-peel-table-sweet') ?>
                            <?= render_serving_chip('bergamot-peel-table-sweet') ?>
                        </div>
                    </div>
                </div>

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
                                <img src="<?= asset('/assets/products/walnuts-table-sweet.png') ?>" alt="<?= e(t('Walnuts Table Sweet (Karydaki)', 'Γλυκό Καρυδάκι')) ?>" width="180" height="180" loading="lazy" decoding="async">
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
                        <?= e(t('Traditional syrup-preserved Cyprus spoon sweets', 'Παραδοσιακά κυπριακά γλυκά του κουταλιού σε σιρόπι')) ?>
                    </div>
                </div>
            </div>

            <!-- Pairing 4: Breakfast, Cheese Boards & Baking -->
            <div class="pairing-grid pairing-grid-reverse">
                <div class="jar-vignette">
                    <div class="jar-vignette-stage">
                        <div class="jar-vignette-item jar-vignette-item--side">
                            <picture>
                                <source srcset="<?= asset('/assets/products/bitter-orange-marmalade.webp') ?>" type="image/webp">
                                <img src="<?= asset('/assets/products/bitter-orange-marmalade.png') ?>" alt="<?= e(t('Bitter Orange Marmalade', 'Μαρμελάδα Κιτρόμηλο')) ?>" width="140" height="140" loading="lazy" decoding="async">
                            </picture>
                        </div>
                        <div class="jar-vignette-item jar-vignette-item--center">
                            <picture>
                                <source srcset="<?= asset('/assets/products/mosphilo-jelly.webp') ?>" type="image/webp">
                                <img src="<?= asset('/assets/products/mosphilo-jelly.png') ?>" alt="<?= e(t('Mosphilo Jelly', 'Ζελέ Μόσφιλο')) ?>" width="180" height="180" loading="lazy" decoding="async">
                            </picture>
                        </div>
                        <div class="jar-vignette-item jar-vignette-item--side">
                            <picture>
                                <source srcset="<?= asset('/assets/products/fig-jam.webp') ?>" type="image/webp">
                                <img src="<?= asset('/assets/products/fig-jam.png') ?>" alt="<?= e(t('Fig Jam', 'Μαρμελάδα Σύκο')) ?>" width="140" height="140" loading="lazy" decoding="async">
                            </picture>
                        </div>
                    </div>
                    <div class="jar-vignette-caption">
                        <?= e(t('Bitter orange marmalade, mosphilo jelly, and fig jam', 'Μαρμελάδα κιτρόμηλο, ζελές μόσφιλο και μαρμελάδα σύκο')) ?>
                    </div>
                </div>

                <div>
                    <div class="pairing-kicker">
                        <img src="<?= asset('/assets/icons/jar.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                        <span><?= e(t('Breakfast & cheese pairings', 'Πρωινό & πλατό τυριών')) ?></span>
                    </div>
                    <h2 class="editorial-heading">
                        <?= e(t('Mosphilo jelly, bitter orange & fig jam', 'Ζελές μόσφιλο, κιτρόμηλο & μαρμελάδα σύκο')) ?>
                    </h2>
                    <p class="editorial-copy">
                        <?= e(t(
                            'Spread bitter orange marmalade or mosphilo jelly on warm buttered toast and halloumi pastries, or serve fig jam alongside mature village cheeses and cold meats.',
                            'Αλείψτε μαρμελάδα κιτρόμηλο ή ζελέ μόσφιλο σε ζεστό ψωμί και χαλουμωτά, ή συνδυάστε τη μαρμελάδα σύκο με ώριμα κυπριακά τυριά και αλλαντικά.'
                        )) ?>
                    </p>
                    <div class="pairing-products-box">
                        <strong class="pairing-products-label">
                            <?= e(t('Catalogue Products Used:', 'Προϊόντα Καταλόγου:')) ?>
                        </strong>
                        <div class="pairing-chips">
                            <?= render_serving_chip('bitter-orange-marmalade') ?>
                            <?= render_serving_chip('fig-jam') ?>
                            <?= render_serving_chip('mosphilo-jelly') ?>
                            <?= render_serving_chip('strawberry-jam') ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script type="application/ld+json">
<?= render_breadcrumb_schema([
    ['name' => t('Home', 'Αρχική'), 'url' => '/index.php'],
    ['name' => t('Serving Ideas', 'Ιδέες Σερβιρίσματος'), 'url' => '/recipes.php'],
]) ?>
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
