<?php
/**
 * MORPHAKIS CYPRIOT FOODS — INDIVIDUAL PRODUCT DETAIL TEMPLATE
 * Authoritative single product presentation with catalogue provenance
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

$slug = trim((string)($_GET['slug'] ?? ''));
$product = find_product_by_slug($slug);

if (!$product) {
    http_response_code(404);
    $pageTitle = t('Product Not Found', 'Το Προϊόν δεν Βρέθηκε') . ' | ' . SITE_NAME;
    require_once __DIR__ . '/../includes/header.php';
    ?>
    <div class="section section-cream" style="min-height:50vh; display:flex; align-items:center;">
        <div class="container" style="text-align:center;">
            <div style="font-size:3.5rem; margin-bottom:1rem;">🔍</div>
            <h1 style="font-family:var(--font-heading); font-size:2rem; font-weight:700; margin-bottom:1rem;">
                <?= e(t('Product Not Found', 'Το προϊόν δεν βρέθηκε')) ?>
            </h1>
            <p style="color:var(--text-muted); max-width:500px; margin:0 auto 2rem; line-height:1.6;">
                <?= e(t(
                    'The product you requested could not be located in our catalogue. Please explore our full product range below.',
                    'Το προϊόν που αναζητήσατε δεν εντοπίστηκε στον κατάλογο. Μπορείτε να δείτε όλα τα διαθέσιμα προϊόντα παρακάτω.'
                )) ?>
            </p>
            <a href="<?= url('/products.php') ?>" class="btn btn-primary">
                <?= e(t('View All Products', 'Όλα τα Προϊόντα')) ?> →
            </a>
        </div>
    </div>
    <?php
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

// Extract product attributes
$pId = $product['id'];
$pName = CURRENT_LANG === 'el' ? ($product['name_el'] ?? $product['name_en']) : ($product['name_en'] ?? '');
$pGreek = $product['name_el'] ?? '';
$pEnglish = $product['name_en'] ?? '';
$pCat = $product['category'] ?? 'general';
$pPackSizes = $product['pack_sizes'] ?? [];
$pShortDesc = CURRENT_LANG === 'el' ? ($product['short_desc_el'] ?? $product['short_desc_en'] ?? '') : ($product['short_desc_en'] ?? '');
$pDesc = CURRENT_LANG === 'el' ? ($product['description_el'] ?? $product['description_en'] ?? '') : ($product['description_en'] ?? '');
$pUsage = CURRENT_LANG === 'el' ? ($product['usage_el'] ?? $product['usage_en'] ?? '') : ($product['usage_en'] ?? '');
$pImage = $product['image'] ?? '/assets/products/placeholder.webp';
$pImageFallback = $product['image_fallback'] ?? $pImage;
$pCatalogue = $product['catalogue_source'] ?? 'Client Catalogue';
$pPage = $product['catalogue_page'] ?? 1;

// Category labels
$catLabels = [
    'pickles' => t('Pickled Products', 'Τουρσιά & Ελιές'),
    'jams' => t('Jams & Marmalades', 'Μαρμελάδες'),
    'sweets' => t('Table Sweets', 'Γλυκά Κουταλιού'),
    'canned' => t('Canned Foods', 'Κονσέρβες'),
    'sauces' => t('Sauces & Condiments', 'Σάλτσες & Καρυκεύματα'),
];
$catLabel = $catLabels[$pCat] ?? ucfirst($pCat);

// SEO Metadata
$pageTitle = $pName . ' (' . implode(', ', array_slice($pPackSizes, 0, 3)) . ') | ' . SITE_NAME;
$pageDescription = $pShortDesc ?: ($pName . ' from Morphakis, Cyprus. Traditional recipe packaged in Meneou, Larnaca.');
$pageOgImage = asset($pImageFallback);
$activeNav = 'products';

require_once __DIR__ . '/../includes/header.php';

// Find related products in same category
$allProducts = get_products();
$relatedProducts = array_filter($allProducts, static fn($p) => $p['category'] === $pCat && $p['slug'] !== $slug);
$relatedProducts = array_slice($relatedProducts, 0, 3);
?>

<!-- Breadcrumbs Navigation -->
<div style="background:var(--bg-cream-soft); padding:1rem 0; border-bottom:1px solid var(--border-subtle);">
    <div class="container">
        <nav aria-label="Breadcrumb" style="font-size:0.875rem; color:var(--text-light);">
            <a href="<?= url('/index.php') ?>" style="color:var(--text-muted);"><?= e(t('Home', 'Αρχική')) ?></a>
            <span style="margin: 0 0.5rem;">/</span>
            <a href="<?= url('/products.php') ?>" style="color:var(--text-muted);"><?= e(t('Products', 'Προϊόντα')) ?></a>
            <span style="margin: 0 0.5rem;">/</span>
            <a href="<?= url('/products.php?category=' . urlencode($pCat)) ?>" style="color:var(--text-muted);"><?= e($catLabel) ?></a>
            <span style="margin: 0 0.5rem;">/</span>
            <span style="color:var(--text-main); font-weight:600;"><?= e($pName) ?></span>
        </nav>
    </div>
</div>

<!-- Product Detail Section -->
<section class="section section-white">
    <div class="container">
        <div class="product-detail-grid">
            <!-- Left: High-Resolution Product Showcase -->
            <div>
                <div class="product-gallery">
                    <picture>
                        <source srcset="<?= asset($pImage) ?>" type="image/webp">
                        <img src="<?= asset($pImageFallback) ?>" 
                             alt="<?= e($pName) ?> - Morphakis Cyprus" 
                             width="400" 
                             height="440">
                    </picture>

                    <div style="margin-top:1.5rem; display:flex; justify-content:center; gap:0.75rem; flex-wrap:wrap;">
                        <span class="badge badge-olive">
                            🌿 <?= e(t('Authentic Cypriot Recipe', 'Αυθεντική Κυπριακή Συνταγή')) ?>
                        </span>
                        <span class="badge badge-source">
                            📖 <?= e($pCatalogue) ?> (p. <?= e((string)$pPage) ?>)
                        </span>
                    </div>
                </div>

                <!-- Provenance & Source Gate Box -->
                <div style="margin-top:1.5rem; background:var(--bg-cream-soft); border:1px solid var(--border-subtle); border-radius:var(--radius-md); padding:1.25rem;">
                    <div style="font-size:0.8125rem; font-weight:700; color:var(--color-crimson); text-transform:uppercase; letter-spacing:0.05em; margin-bottom:0.35rem;">
                        <?= e(t('Authoritative Source of Truth', 'Επίσημη Πηγή Καταλόγου')) ?>
                    </div>
                    <div style="font-size:0.875rem; color:var(--text-muted); line-height:1.5;">
                        <strong><?= e(t('Catalogue File:', 'Αρχείο Καταλόγου:')) ?></strong> <?= e($pCatalogue) ?><br>
                        <strong><?= e(t('Catalogue Page:', 'Σελίδα Καταλόγου:')) ?></strong> <?= e((string)$pPage) ?><br>
                        <strong><?= e(t('Manufacturer:', 'Παραγωγός:')) ?></strong> <?= COMPANY_LEGAL_NAME_EN ?> (Meneou, Larnaca)
                    </div>
                </div>
            </div>

            <!-- Right: Product Info & Pack Sizes -->
            <div class="product-info-panel">
                <div>
                    <span class="badge badge-crimson" style="margin-bottom:0.75rem;">
                        <?= e($catLabel) ?>
                    </span>
                    <h1><?= e($pName) ?></h1>
                    <?php if (CURRENT_LANG === 'en' && !empty($pGreek)): ?>
                        <div class="product-detail-greek"><?= e($pGreek) ?></div>
                    <?php elseif (CURRENT_LANG === 'el' && !empty($pEnglish)): ?>
                        <div class="product-detail-greek" style="font-family:var(--font-heading);"><?= e($pEnglish) ?></div>
                    <?php endif; ?>
                </div>

                <!-- Pack Sizes -->
                <?php if (!empty($pPackSizes)): ?>
                    <div>
                        <div style="font-size:0.875rem; font-weight:700; text-transform:uppercase; letter-spacing:0.05em; color:var(--text-main); margin-bottom:0.5rem;">
                            <?= e(t('Available Pack Sizes', 'Διαθέσιμες Συσκευασίες')) ?>
                        </div>
                        <div style="display:flex; flex-wrap:wrap; gap:0.5rem;">
                            <?php foreach ($pPackSizes as $size): ?>
                                <span style="background:#ffffff; border:2px solid var(--border-strong); border-radius:var(--radius-sm); padding:0.4rem 0.85rem; font-family:var(--font-heading); font-weight:700; font-size:0.9375rem; color:var(--text-main);">
                                    📦 <?= e($size) ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Product Specifications Grid -->
                <div class="product-spec-box">
                    <div class="spec-item">
                        <strong><?= e(t('Origin', 'Προέλευση')) ?></strong>
                        <span>Cyprus (Meneou)</span>
                    </div>
                    <div class="spec-item">
                        <strong><?= e(t('Established', 'Ίδρυση')) ?></strong>
                        <span>1957</span>
                    </div>
                    <div class="spec-item">
                        <strong><?= e(t('Preservation', 'Συντήρηση')) ?></strong>
                        <span><?= e(t('Natural Brine / Syrup', 'Φυσική Άλμη / Σιρόπι')) ?></span>
                    </div>
                    <div class="spec-item">
                        <strong><?= e(t('Foodservice', 'Εστίαση')) ?></strong>
                        <span><?= e(t('Catering Tins & Buckets', 'Επαγγελματικά Δοχεία')) ?></span>
                    </div>
                </div>

                <!-- Detailed Catalogue Description -->
                <div>
                    <h2 style="font-family:var(--font-heading); font-size:1.125rem; font-weight:700; margin-bottom:0.5rem;">
                        <?= e(t('Product Description', 'Περιγραφή Προϊόντος')) ?>
                    </h2>
                    <div style="font-size:1rem; color:var(--text-muted); line-height:1.7;">
                        <?= nl2br(e($pDesc)) ?>
                    </div>
                </div>

                <!-- Culinary Usage & Serving Advice -->
                <?php if (!empty($pUsage)): ?>
                    <div style="background:var(--color-gold-light); border:1px solid #f2e3bc; border-radius:var(--radius-md); padding:1.25rem;">
                        <h2 style="font-family:var(--font-heading); font-size:1rem; font-weight:700; color:var(--color-gold-dark); margin-bottom:0.35rem; display:flex; align-items:center; gap:0.4rem;">
                            🍽️ <?= e(t('Culinary Serving Suggestions', 'Προτάσεις Σερβιρίσματος')) ?>
                        </h2>
                        <p style="font-size:0.9375rem; color:#4a4231; line-height:1.6; margin:0;">
                            <?= e($pUsage) ?>
                        </p>
                    </div>
                <?php endif; ?>

                <!-- Wholesale / Trade Actions -->
                <div style="display:flex; flex-direction:column; gap:0.75rem; padding-top:1rem; border-top:1px solid var(--border-subtle);">
                    <a href="<?= url('/wholesale.php?product=' . urlencode($slug)) ?>" class="btn btn-primary">
                        <?= e(t('Request Wholesale Pricing for this Item', 'Ζήτηση Τιμολογίου Χονδρικής για αυτό το Προϊόν')) ?>
                    </a>
                    <a href="<?= url('/contact.php?product=' . urlencode($slug)) ?>" class="btn btn-secondary">
                        <?= e(t('General Product Enquiry', 'Γενική Ερώτηση για το Προϊόν')) ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Products Section -->
<?php if (!empty($relatedProducts)): ?>
<section class="section section-cream" aria-labelledby="relatedHeading">
    <div class="container">
        <div class="section-header">
            <span class="section-eyebrow"><?= e(t('More in this Category', 'Περισσότερα σε αυτή την Κατηγορία')) ?></span>
            <h2 class="section-title" id="relatedHeading">
                <?= e(t('You Might Also Like', 'Σχετικά Προϊόντα')) ?>
            </h2>
        </div>

        <div class="product-grid">
            <?php 
            foreach ($relatedProducts as $product) {
                require __DIR__ . '/../includes/product-card.php';
            }
            ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Schema.org Product Structured Data -->
<?php
$productSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => $pEnglish,
    'alternateName' => $pGreek,
    'image' => 'https://morpakis.com' . asset($pImageFallback),
    'description' => $pShortDesc ?: ($pName . ' from Morphakis, Cyprus.'),
    'brand' => [
        '@type' => 'Brand',
        'name' => 'Morphakis',
    ],
    'manufacturer' => [
        '@type' => 'Organization',
        'name' => COMPANY_LEGAL_NAME_EN,
    ],
    'countryOfOrigin' => 'Cyprus',
    'offers' => [
        '@type' => 'Offer',
        'availability' => 'https://schema.org/InStock',
        'priceCurrency' => 'EUR',
        'price' => '0.00',
        'priceValidUntil' => '2027-12-31',
        'url' => 'https://morpakis.com' . url('/product.php?slug=' . urlencode($slug)),
    ],
];
?>
<script type="application/ld+json">
<?= json_encode($productSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
