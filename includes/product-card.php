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
$_cardName = CURRENT_LANG === 'el' ? ($product['name_el'] ?? $product['name_en']) : ($product['name_en'] ?? '');
$_cardGreek = $product['name_el'] ?? '';
$_cardShortDesc = CURRENT_LANG === 'el' ? ($product['short_desc_el'] ?? $product['short_desc_en'] ?? '') : ($product['short_desc_en'] ?? '');
$_cardImage = $product['image'] ?? '/assets/products/placeholder.webp';
$_cardImageFallback = $product['image_fallback'] ?? $_cardImage;
$_cardPackSizes = $product['pack_sizes'] ?? [];
$_cardCatalogue = $product['catalogue_source'] ?? '';
$_cardPage = $product['catalogue_page'] ?? '';

// Category labels
$_cardCatLabels = [
    'pickles' => t('Pickled Products', 'Τουρσιά'),
    'jams' => t('Jams & Marmalades', 'Μαρμελάδες'),
    'sweets' => t('Table Sweets', 'Γλυκά Κουταλιού'),
    'canned' => t('Canned Foods', 'Κονσέρβες'),
    'sauces' => t('Sauces & Condiments', 'Σάλτσες & Καρυκεύματα'),
];
$_cardCatLabel = $_cardCatLabels[$_cardCat] ?? ucfirst($_cardCat);
?>
<article class="product-card product-card-item" 
         data-category="<?= e($_cardCat) ?>" 
         data-title="<?= e($product['name_en'] ?? '') ?>" 
         data-greek="<?= e($product['name_el'] ?? '') ?>" 
         data-desc="<?= e(($product['short_desc_en'] ?? '') . ' ' . ($product['description_en'] ?? '')) ?>">
    
    <div class="product-thumb-wrap">
        <a href="<?= url('/product.php?slug=' . urlencode($_cardSlug)) ?>" aria-label="<?= e($_cardName) ?>">
            <picture>
                <source srcset="<?= asset($_cardImage) ?>" type="image/webp">
                <img src="<?= asset($_cardImageFallback) ?>" 
                     alt="<?= e($_cardName) ?> - Morphakis Cyprus" 
                     loading="lazy" 
                     width="240" 
                     height="240">
            </picture>
        </a>
        <?php if (!empty($product['featured'])): ?>
            <span class="badge badge-gold" style="position:absolute; top:12px; left:12px;">
                ⭐ <?= e(t('Signature', 'Ξεχωριστό')) ?>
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
        <?php if (CURRENT_LANG === 'en' && !empty($_cardGreek)): ?>
            <div class="product-card-greek"><?= e($_cardGreek) ?></div>
        <?php endif; ?>

        <p class="product-card-desc"><?= e($_cardShortDesc) ?></p>

        <?php if (!empty($_cardPackSizes)): ?>
            <div class="product-card-sizes" aria-label="<?= e(t('Available pack sizes', 'Διαθέσιμες συσκευασίες')) ?>">
                <?php 
                $displaySizes = array_slice($_cardPackSizes, 0, 4);
                foreach ($displaySizes as $size): 
                ?>
                    <span class="size-tag"><?= e($size) ?></span>
                <?php endforeach; ?>
                <?php if (count($_cardPackSizes) > 4): ?>
                    <span class="size-tag">+<?= count($_cardPackSizes) - 4 ?></span>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="product-card-footer">
            <span class="badge badge-source" title="<?= e($_cardCatalogue) ?> (p. <?= e((string)$_cardPage) ?>)">
                📖 p. <?= e((string)$_cardPage) ?>
            </span>
            <a href="<?= url('/product.php?slug=' . urlencode($_cardSlug)) ?>" class="btn btn-secondary btn-sm">
                <?= e(t('View Details', 'Λεπτομέρειες')) ?> →
            </a>
        </div>
    </div>
</article>
