<?php
/**
 * MORPHAKIS PRODUCT CARD COMPONENT
 * Expects $product array
 */
declare(strict_types=1);

if (!isset($product) || !is_array($product)) {
    return;
}

$pSlug = $product['slug'] ?? '';
$pCat = $product['category'] ?? 'general';
$pName = CURRENT_LANG === 'el' ? ($product['name_el'] ?? $product['name_en']) : ($product['name_en'] ?? '');
$pGreek = $product['name_el'] ?? '';
$pShortDesc = CURRENT_LANG === 'el' ? ($product['short_desc_el'] ?? $product['short_desc_en'] ?? '') : ($product['short_desc_en'] ?? '');
$pImage = $product['image'] ?? '/assets/products/placeholder.webp';
$pImageFallback = $product['image_fallback'] ?? $pImage;
$pPackSizes = $product['pack_sizes'] ?? [];
$pCatalogue = $product['catalogue_source'] ?? '';
$pPage = $product['catalogue_page'] ?? '';

// Category labels
$catLabels = [
    'pickles' => t('Pickled Products', 'Τουρσιά'),
    'jams' => t('Jams & Marmalades', 'Μαρμελάδες'),
    'sweets' => t('Table Sweets', 'Γλυκά Κουταλιού'),
    'canned' => t('Canned Foods', 'Κονσέρβες'),
    'sauces' => t('Sauces & Condiments', 'Σάλτσες & Καρυκεύματα'),
];
$catLabel = $catLabels[$pCat] ?? ucfirst($pCat);
?>
<article class="product-card product-card-item" 
         data-category="<?= e($pCat) ?>" 
         data-title="<?= e($product['name_en'] ?? '') ?>" 
         data-greek="<?= e($product['name_el'] ?? '') ?>" 
         data-desc="<?= e(($product['short_desc_en'] ?? '') . ' ' . ($product['description_en'] ?? '')) ?>">
    
    <div class="product-thumb-wrap">
        <a href="<?= url('/product.php?slug=' . urlencode($pSlug)) ?>" aria-label="<?= e($pName) ?>">
            <picture>
                <source srcset="<?= asset($pImage) ?>" type="image/webp">
                <img src="<?= asset($pImageFallback) ?>" 
                     alt="<?= e($pName) ?> - Morphakis Cyprus" 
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
        <div class="product-card-cat"><?= e($catLabel) ?></div>
        <h3 class="product-card-title">
            <a href="<?= url('/product.php?slug=' . urlencode($pSlug)) ?>">
                <?= e($pName) ?>
            </a>
        </h3>
        <?php if (CURRENT_LANG === 'en' && !empty($pGreek)): ?>
            <div class="product-card-greek"><?= e($pGreek) ?></div>
        <?php endif; ?>

        <p class="product-card-desc"><?= e($pShortDesc) ?></p>

        <?php if (!empty($pPackSizes)): ?>
            <div class="product-card-sizes" aria-label="<?= e(t('Available pack sizes', 'Διαθέσιμες συσκευασίες')) ?>">
                <?php 
                $displaySizes = array_slice($pPackSizes, 0, 4);
                foreach ($displaySizes as $size): 
                ?>
                    <span class="size-tag"><?= e($size) ?></span>
                <?php endforeach; ?>
                <?php if (count($pPackSizes) > 4): ?>
                    <span class="size-tag">+<?= count($pPackSizes) - 4 ?></span>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="product-card-footer">
            <span class="badge badge-source" title="<?= e($pCatalogue) ?> (p. <?= e((string)$pPage) ?>)">
                📖 p. <?= e((string)$pPage) ?>
            </span>
            <a href="<?= url('/product.php?slug=' . urlencode($pSlug)) ?>" class="btn btn-secondary btn-sm">
                <?= e(t('View Details', 'Λεπτομέρειες')) ?> →
            </a>
        </div>
    </div>
</article>
