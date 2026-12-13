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

    return '<a href="' . e(url('/product.php?slug=' . urlencode($slug))) . '" class="size-tag" style="background:#fff; padding:0.35rem 0.65rem; font-size:0.8125rem;">' . e($label) . '</a>';
}
?>

<!-- Header -->
<div class="section section-cream" style="padding-top:clamp(3rem, 6vw, 5rem); padding-bottom:2.5rem; border-bottom:1px solid var(--border-subtle);">
    <div class="container" style="max-width:900px; text-align:center;">
        <span class="section-eyebrow"><?= e(t('Mediterranean Table Traditions', 'Μεσογειακές Γαστρονομικές Παραδόσεις')) ?></span>
        <h1 style="font-family:var(--font-heading); font-size:clamp(2.25rem, 4.5vw, 3.5rem); font-weight:800; line-height:1.15; margin-bottom:1rem;">
            <?= e(t('Serving Ideas & Culinary Pairings', 'Ιδέες Σερβιρίσματος & Συνδυασμοί')) ?>
        </h1>
        <p style="font-size:1.125rem; color:var(--text-muted); line-height:1.7;">
            <?= e(t(
                'Traditional ways to serve Morphakis pickles, olives, capers, canned staples, jams, and table sweets across everyday Cypriot meals and hospitality tables.',
                'Παραδοσιακοί τρόποι σερβιρίσματος για τα τουρσιά, τις ελιές, το καππάρι, τις κονσέρβες, τις μαρμελάδες και τα γλυκά του κουταλιού Μορφάκης στο κυπριακό τραπέζι.'
            )) ?>
        </p>
    </div>
</div>

<!-- Serving Pairings Grid -->
<section class="section section-white">
    <div class="container" style="max-width:1100px;">
        <div style="display:flex; flex-direction:column; gap:4rem;">
            <!-- Pairing 1: Souvla & Pickles -->
            <div class="pairing-grid">
                <div>
                    <div style="display:inline-flex; align-items:center; gap:0.4rem; font-size:0.8125rem; font-weight:700; color:var(--color-crimson); text-transform:uppercase; letter-spacing:0.05em; margin-bottom:0.5rem;">
                        <img src="<?= asset('/assets/icons/utensils.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                        <span><?= e(t('The Sunday Celebration', 'Το Κυριακάτικο Τραπέζι')) ?></span>
                    </div>
                    <h2 style="font-family:var(--font-heading); font-size:clamp(1.75rem, 2.5vw, 2.25rem); font-weight:700; margin-bottom:1rem;">
                        <?= e(t('Charcoal Grilled Souvla & Tangy Pickles', 'Κυπριακή Σούβλα & Τραγανά Τουρσιά')) ?>
                    </h2>
                    <p style="font-size:1rem; color:var(--text-muted); line-height:1.7; margin-bottom:1.25rem;">
                        <?= e(t(
                            'Grilled souvla and kebabs are traditionally served alongside crisp pickled gherkins, whole hot chillies, and tangy piccalilli mustard pickles to balance rich roasted meats.',
                            'Η σούβλα και τα σουβλάκια σερβίρονται παραδοσιακά με τραγανά ξυδάτα αγγουράκια, καυτερά πιπεράκια και πίκλες μουστάρδας που ισορροπούν τη γεύση των ψητών κρεάτων.'
                        )) ?>
                    </p>
                    <div style="background:var(--bg-cream-soft); border-left:4px solid var(--color-crimson); padding:1rem; margin-bottom:1.5rem; border-radius:0 var(--radius-sm) var(--radius-sm) 0;">
                        <strong style="font-size:0.875rem; color:var(--text-main); display:block; margin-bottom:0.5rem;">
                            <?= e(t('Catalogue Products Used:', 'Προϊόντα Καταλόγου:')) ?>
                        </strong>
                        <div style="display:flex; flex-wrap:wrap; gap:0.5rem;">
                            <?= render_serving_chip('pickled-gherkins') ?>
                            <?= render_serving_chip('piccalilli-pickles') ?>
                            <?= render_serving_chip('pickled-hot-chillies') ?>
                        </div>
                    </div>
                </div>

                <div>
                    <picture>
                        <source srcset="<?= asset('/assets/lifestyle/hero-olives-meze.webp') ?>" type="image/webp">
                        <img src="<?= asset('/assets/lifestyle/hero-olives-meze.webp') ?>"
                             alt="<?= e(t('Traditional Cypriot meze table spread', 'Παραδοσιακός κυπριακός μεζές')) ?>"
                             width="500"
                             height="360"
                             style="border-radius:var(--radius-lg); box-shadow:var(--shadow-md); width:100%; height:auto;"
                             loading="lazy">
                    </picture>
                </div>
            </div>

            <!-- Pairing 2: Village Meze Platter -->
            <div class="pairing-grid pairing-grid-reverse">
                <div>
                    <picture>
                        <source srcset="<?= asset('/assets/lifestyle/lifestyle-peppers-herbs.webp') ?>" type="image/webp">
                        <img src="<?= asset('/assets/lifestyle/lifestyle-peppers-herbs.webp') ?>"
                             alt="<?= e(t('Peppers, herbs, and Mediterranean pickling ingredients', 'Πιπεριές, μυρωδικά και υλικά μεσογειακού μεζέ')) ?>"
                             width="500"
                             height="360"
                             style="border-radius:var(--radius-lg); box-shadow:var(--shadow-md); width:100%; height:auto;"
                             loading="lazy">
                    </picture>
                </div>

                <div>
                    <div style="display:inline-flex; align-items:center; gap:0.4rem; font-size:0.8125rem; font-weight:700; color:var(--color-olive-dark); text-transform:uppercase; letter-spacing:0.05em; margin-bottom:0.5rem;">
                        <img src="<?= asset('/assets/icons/olive.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                        <span><?= e(t('The Meze Starter', 'Η Αρχή του Μεζέ')) ?></span>
                    </div>
                    <h2 style="font-family:var(--font-heading); font-size:clamp(1.75rem, 2.5vw, 2.25rem); font-weight:700; margin-bottom:1rem;">
                        <?= e(t('Stuffed Olives, Caper Leaves & Koutrouvi', 'Ελιές με Πιπεριά, Καππάρι & Κουτρούβι')) ?>
                    </h2>
                    <p style="font-size:1rem; color:var(--text-muted); line-height:1.7; margin-bottom:1.25rem;">
                        <?= e(t(
                            'Dress stuffed green olives, pickled caper leaves (kappari), and pickled capers (koutrouvi) with a little olive oil and serve alongside village bread, tomato salad, and grilled halloumi.',
                            'Σερβίρετε πράσινες ελιές γεμιστές με πιπεριά, καππάρι (φύλλα και βλαστούς) και κουτρούβι με λίγο ελαιόλαδο, δίπλα σε χωριάτικο ψωμί, ντοματοσαλάτα και ψητό χαλούμι.'
                        )) ?>
                    </p>
                    <div style="background:var(--bg-cream-soft); border-left:4px solid var(--color-olive); padding:1rem; margin-bottom:1.5rem; border-radius:0 var(--radius-sm) var(--radius-sm) 0;">
                        <strong style="font-size:0.875rem; color:var(--text-main); display:block; margin-bottom:0.5rem;">
                            <?= e(t('Catalogue Products Used:', 'Προϊόντα Καταλόγου:')) ?>
                        </strong>
                        <div style="display:flex; flex-wrap:wrap; gap:0.5rem;">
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
                    <div style="display:inline-flex; align-items:center; gap:0.4rem; font-size:0.8125rem; font-weight:700; color:var(--color-terracotta); text-transform:uppercase; letter-spacing:0.05em; margin-bottom:0.5rem;">
                        <img src="<?= asset('/assets/icons/sweet.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                        <span><?= e(t('The Hospitality Ritual', 'Το Κέρασμα της Φιλοξενίας')) ?></span>
                    </div>
                    <h2 style="font-family:var(--font-heading); font-size:clamp(1.75rem, 2.5vw, 2.25rem); font-weight:700; margin-bottom:1rem;">
                        <?= e(t('Afternoon Table Sweets & Cypriot Coffee', 'Γλυκό του Κουταλιού & Κυπριακός Καφές')) ?>
                    </h2>
                    <p style="font-size:1rem; color:var(--text-muted); line-height:1.7; margin-bottom:1.25rem;">
                        <?= e(t(
                            'In Cypriot hospitality, spoon sweets are served chilled on a small glass saucer with iced water and freshly brewed coffee — or spooned over strained yoghurt and vanilla ice cream.',
                            'Στην κυπριακή φιλοξενία, τα γλυκά του κουταλιού προσφέρονται δροσερά σε γυάλινο πιατάκι με παγωμένο νερό και κυπριακό καφέ — ή πάνω σε στραγγιστό γιαούρτι και παγωτό.'
                        )) ?>
                    </p>
                    <div style="background:var(--bg-cream-soft); border-left:4px solid var(--color-terracotta); padding:1rem; margin-bottom:1.5rem; border-radius:0 var(--radius-sm) var(--radius-sm) 0;">
                        <strong style="font-size:0.875rem; color:var(--text-main); display:block; margin-bottom:0.5rem;">
                            <?= e(t('Catalogue Products Used:', 'Προϊόντα Καταλόγου:')) ?>
                        </strong>
                        <div style="display:flex; flex-wrap:wrap; gap:0.5rem;">
                            <?= render_serving_chip('walnuts-table-sweet') ?>
                            <?= render_serving_chip('bitter-orange-peel-table-sweet') ?>
                            <?= render_serving_chip('bergamot-peel-table-sweet') ?>
                        </div>
                    </div>
                </div>

                <div>
                    <picture>
                        <source srcset="<?= asset('/assets/lifestyle/lifestyle-table-sweets.webp') ?>" type="image/webp">
                        <img src="<?= asset('/assets/lifestyle/lifestyle-table-sweets.webp') ?>"
                             alt="<?= e(t('Traditional Cypriot spoon sweets served on a glass plate', 'Παραδοσιακά κυπριακά γλυκά του κουταλιού')) ?>"
                             width="500"
                             height="360"
                             style="border-radius:var(--radius-lg); box-shadow:var(--shadow-md); width:100%; height:auto;"
                             loading="lazy">
                    </picture>
                </div>
            </div>

            <!-- Pairing 4: Breakfast, Cheese Boards & Baking -->
            <div class="pairing-grid pairing-grid-reverse">
                <div>
                    <picture>
                        <source srcset="<?= asset('/assets/lifestyle/lifestyle-jams-strawberries.webp') ?>" type="image/webp">
                        <img src="<?= asset('/assets/lifestyle/lifestyle-jams-strawberries.webp') ?>"
                             alt="<?= e(t('Fresh strawberries and fruit jam preparation', 'Φρέσκες φράουλες και μαρμελάδα φρούτου')) ?>"
                             width="500"
                             height="360"
                             style="border-radius:var(--radius-lg); box-shadow:var(--shadow-md); width:100%; height:auto;"
                             loading="lazy">
                    </picture>
                </div>

                <div>
                    <div style="display:inline-flex; align-items:center; gap:0.4rem; font-size:0.8125rem; font-weight:700; color:var(--color-berry); text-transform:uppercase; letter-spacing:0.05em; margin-bottom:0.5rem;">
                        <img src="<?= asset('/assets/icons/jar.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                        <span><?= e(t('Breakfast & Cheese Pairings', 'Πρωινό & Πλατό Τυριών')) ?></span>
                    </div>
                    <h2 style="font-family:var(--font-heading); font-size:clamp(1.75rem, 2.5vw, 2.25rem); font-weight:700; margin-bottom:1rem;">
                        <?= e(t('Mosphilo Jelly, Bitter Orange & Fig Jam', 'Ζελές Μόσφιλο, Κιτρόμηλο & Μαρμελάδα Σύκο')) ?>
                    </h2>
                    <p style="font-size:1rem; color:var(--text-muted); line-height:1.7; margin-bottom:1.25rem;">
                        <?= e(t(
                            'Spread bitter orange marmalade or mosphilo jelly on warm buttered toast and halloumi pastries, or serve fig jam alongside mature village cheeses and cold meats.',
                            'Αλείψτε μαρμελάδα κιτρόμηλο ή ζελέ μόσφιλο σε ζεστό ψωμί και χαλουμωτά, ή συνδυάστε τη μαρμελάδα σύκο με ώριμα κυπριακά τυριά και αλλαντικά.'
                        )) ?>
                    </p>
                    <div style="background:var(--bg-cream-soft); border-left:4px solid var(--color-berry); padding:1rem; margin-bottom:1.5rem; border-radius:0 var(--radius-sm) var(--radius-sm) 0;">
                        <strong style="font-size:0.875rem; color:var(--text-main); display:block; margin-bottom:0.5rem;">
                            <?= e(t('Catalogue Products Used:', 'Προϊόντα Καταλόγου:')) ?>
                        </strong>
                        <div style="display:flex; flex-wrap:wrap; gap:0.5rem;">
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

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
