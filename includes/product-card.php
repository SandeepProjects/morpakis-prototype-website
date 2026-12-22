<?php
/**
 * MORPHAKIS PRODUCT CARD COMPONENT
 * Expects $product array
 */
declare(strict_types=1);

if (!isset($product) || !is_array($product)) {
    return;
}

$_cardSlug = $product['slug'] ?? '';
$_cardCat = $product['category'] ?? 'general';
$_cardNameEn = $product['name_en'] ?? '';
$_cardNameEl = $product['name_el'] ?? '';
$_cardName = CURRENT_LANG === 'el' ? ($_cardNameEl ?: $_cardNameEn) : $_cardNameEn;
$_cardAltName = CURRENT_LANG === 'el' ? $_cardNameEn : $_cardNameEl;
$_cardShortDesc = CURRENT_LANG === 'el'
    ? ($product['short_desc_el'] ?? $product['short_desc_en'] ?? '')
    : ($product['short_desc_en'] ?? '');
$_cardImage = $product['image'] ?? '/assets/products/placeholder.webp';
$_cardImageFallback = $product['image_fallback'] ?? $_cardImage;
$_cardPackSizes = $product['pack_sizes'] ?? [];

$_cardCatLabels = [
    'pickles' => t('Pickled Products', 'Τουρσιά & Ελιές'),
    'jams' => t('Jams & Marmalades', 'Μαρμελάδες'),
    'sweets' => t('Table Sweets', 'Γλυκά Κουταλιού'),
    'canned' => t('Canned Foods', 'Κονσέρβες'),
    'sauces' => t('Sauces & Condiments', 'Σάλτσες & Καρυκεύματα'),
];
$_cardCatLabel = $_cardCatLabels[$_cardCat] ?? ucfirst($_cardCat);

// Bilingual & tonos-normalized search index (EN + EL + descriptions + pack sizes)
$_searchBlob = normalize_search_text(implode(' ', [
    $_cardNameEn,
    $_cardNameEl,
    $product['short_desc_en'] ?? '',
    $product['short_desc_el'] ?? '',
    $product['description_en'] ?? '',
    $product['description_el'] ?? '',
    implode(' ', $_cardPackSizes),
]));

// Support server-rendered category filtering when ?category= is passed
$_isHiddenInitially = isset($requestedCategory) && $requestedCategory !== 'all' && $_cardCat !== $requestedCategory;
?>
<article class="product-card product-card-item<?= $_isHiddenInitially ? ' is-hidden' : '' ?>"
         data-category="<?= e($_cardCat) ?>"
         data-search="<?= e($_searchBlob) ?>">

    <div class="product-thumb-wrap">
        <a href="<?= url('/product.php?slug=' . urlencode($_cardSlug)) ?>"
           aria-label="<?= e($_cardName . ' — ' . t('View product details', 'Δείτε λεπτομέρειες προϊόντος')) ?>">
            <picture>
                <source srcset="<?= asset($_cardImage) ?>" type="image/webp">
                <img src="<?= asset($_cardImageFallback) ?>"
                     alt="<?= e($_cardName . ' — ' . t('Morphakis Cyprus', 'Μορφάκης Κύπρος')) ?>"
                     loading="lazy"
                     decoding="async"
                     width="200"
                     height="200">
            </picture>
        </a>
        <?php if (!empty($product['featured'])): ?>
            <span class="badge badge-gold product-featured-badge">
                <img src="<?= asset('/assets/icons/star.svg') ?>" width="12" height="12" alt="" aria-hidden="true">
                <?= e(t('Signature', 'Επιλογή')) ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="product-card-body">
        <div class="product-card-cat"><?= e($_cardCatLabel) ?></div>
        <h3 class="product-card-title">
            <a href="<?= url('/product.php?slug=' . urlencode($_cardSlug)) ?>">
                <?= e($_cardName) ?>
            </a>
        </h3>
        <?php if (!empty($_cardAltName)): ?>
            <div class="product-card-greek"><?= e($_cardAltName) ?></div>
        <?php endif; ?>

        <p class="product-card-desc"><?= e($_cardShortDesc) ?></p>

        <?php if (!empty($_cardPackSizes)): ?>
            <div class="product-card-sizes" aria-label="<?= e(t('Available pack sizes', 'Διαθέσιμες συσκευασίες')) ?>">
                <?php
                $displaySizes = array_slice($_cardPackSizes, 0, 4);
                foreach ($displaySizes as $size):
                ?>
                    <span class="size-tag"><?= e(format_pack_size($size)) ?></span>
                <?php endforeach; ?>
                <?php if (count($_cardPackSizes) > 4): ?>
                    <span class="size-tag">+<?= count($_cardPackSizes) - 4 ?></span>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="product-card-footer">
            <span class="product-size-count">
                <?= e(count($_cardPackSizes) === 1
                    ? t('1 pack size', '1 συσκευασία')
                    : t(count($_cardPackSizes) . ' pack sizes', count($_cardPackSizes) . ' συσκευασίες')) ?>
            </span>
            <a href="<?= url('/product.php?slug=' . urlencode($_cardSlug)) ?>" class="btn btn-secondary btn-sm">
                <?= e(t('View Specs', 'Λεπτομέρειες')) ?> →
            </a>
        </div>
    </div>
</article>
