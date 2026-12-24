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
    implode(' ', array_map('format_pack_size', $_cardPackSizes)),
]));

// Support server-rendered category filtering when ?category= is passed
$_isHiddenInitially = isset($requestedCategory) && $requestedCategory !== 'all' && $_cardCat !== $requestedCategory;
$_eagerThreshold = isset($_cardEagerLimit) ? (int)$_cardEagerLimit : 0;
$_isEagerCard = !$_isHiddenInitially && $_eagerThreshold > 0 && (($_visibleCardIndex ?? 99) < $_eagerThreshold);
$_isPrimaryLcpCard = $_isEagerCard && (($_visibleCardIndex ?? 99) === 0);
if (!$_isHiddenInitially && isset($_visibleCardIndex)) {
    $_visibleCardIndex++;
}
?>
<article class="product-card product-card-item<?= $_isHiddenInitially ? ' is-hidden' : '' ?>"
         data-category="<?= e($_cardCat) ?>"
         data-search="<?= e($_searchBlob) ?>">

    <div class="product-thumb-wrap">
        <a href="<?= url('/product.php?slug=' . urlencode($_cardSlug)) ?>"
           aria-label="<?= e($_cardName . ' — ' . t('View product details', 'Δείτε λεπτομέρειες προϊόντος')) ?>">
            <picture>
                <source srcset="<?= e(product_thumb_srcset($_cardImage)) ?>"
                        sizes="(max-width: 639px) 220px, (max-width: 1023px) 240px, 210px"
                        type="image/webp">
                <img src="<?= asset($_cardImageFallback) ?>"
                     alt="<?= e($_cardName . ' — ' . t('Morphakis Cyprus', 'Μορφάκης Κύπρος')) ?>"
                     <?= $_isEagerCard ? ($_isPrimaryLcpCard ? 'fetchpriority="high" decoding="sync"' : 'decoding="sync"') : 'loading="lazy" decoding="async"' ?>
                     width="200"
                     height="200">
            </picture>
        </a>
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
            <div class="pack-spec-line" aria-label="<?= e(t('Available pack sizes', 'Διαθέσιμες συσκευασίες')) ?>">
                <?php foreach ($_cardPackSizes as $size): ?>
                    <span><?= e(format_pack_size($size)) ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="product-card-footer">
            <a href="<?= url('/product.php?slug=' . urlencode($_cardSlug)) ?>" class="text-link-action">
                <span><?= e(t('View specs', 'Προδιαγραφές')) ?></span>
                <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="14" height="14" alt="" aria-hidden="true">
            </a>
        </div>
    </div>
</article>
