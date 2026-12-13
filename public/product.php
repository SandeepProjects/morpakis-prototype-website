<?php
/**
 * MORPHAKIS CYPRIOT FOODS — INDIVIDUAL PRODUCT DETAIL TEMPLATE
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

$slug = trim((string)($_GET['slug'] ?? ''));
$product = find_product_by_slug($slug);

if (!$product) {
    http_response_code(404);
    $pageTitle = t('Product Not Found', 'Το Προϊόν δεν Βρέθηκε') . ' | ' . SITE_NAME;
    $pageDescription = t(
        'The requested product could not be found in the Morphakis catalogue.',
        'Το προϊόν που αναζητήσατε δεν βρέθηκε στον κατάλογο της Μορφάκης.'
    );
    $pageRobots = 'noindex, nofollow';
    $activeNav = 'products';
    require_once __DIR__ . '/../includes/header.php';
    ?>
    <div class="section section-cream" style="min-height:50vh; display:flex; align-items:center;">
        <div class="container" style="text-align:center;">
            <div style="width:64px; height:64px; margin:0 auto 1rem; border-radius:50%; background:var(--surface-card); border:1px solid var(--border-subtle); display:flex; align-items:center; justify-content:center;">
                <img src="<?= asset('/assets/icons/search.svg') ?>" width="28" height="28" alt="" aria-hidden="true">
            </div>
            <h1 style="font-family:var(--font-heading); font-size:2rem; font-weight:700; margin-bottom:1rem;">
                <?= e(t('Product Not Found', 'Το προϊόν δεν βρέθηκε')) ?>
            </h1>
            <p style="color:var(--text-muted); max-width:500px; margin:0 auto 2rem; line-height:1.6;">
                <?= e(t(
                    'The product you requested could not be located in our catalogue. Please browse all ' . count(get_products()) . ' Morphakis products below.',
                    'Το προϊόν που αναζητήσατε δεν εντοπίστηκε στον κατάλογο. Μπορείτε να δείτε και τα ' . count(get_products()) . ' προϊόντα μας παρακάτω.'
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
$pSlug = $product['slug'];
$pName = CURRENT_LANG === 'el' ? ($product['name_el'] ?? $product['name_en']) : ($product['name_en'] ?? '');
$pAltName = CURRENT_LANG === 'el' ? ($product['name_en'] ?? '') : ($product['name_el'] ?? '');
$pEnglish = $product['name_en'] ?? '';
$pGreek = $product['name_el'] ?? '';
$pCat = $product['category'] ?? 'general';
$pPackSizes = $product['pack_sizes'] ?? [];
$pShortDesc = CURRENT_LANG === 'el' ? ($product['short_desc_el'] ?? $product['short_desc_en'] ?? '') : ($product['short_desc_en'] ?? '');
$pDesc = CURRENT_LANG === 'el' ? ($product['description_el'] ?? $product['description_en'] ?? '') : ($product['description_en'] ?? '');
$pUsage = CURRENT_LANG === 'el' ? ($product['usage_el'] ?? $product['usage_en'] ?? '') : ($product['usage_en'] ?? '');
$pImage = $product['image'] ?? '/assets/products/placeholder.webp';
$pImageFallback = $product['image_fallback'] ?? $pImage;

$catLabels = [
    'pickles' => t('Pickled Products', 'Τουρσιά & Ελιές'),
    'jams' => t('Jams & Marmalades', 'Μαρμελάδες & Ζελέ'),
    'sweets' => t('Table Sweets', 'Γλυκά του Κουταλιού'),
    'canned' => t('Canned Foods', 'Κονσέρβες'),
    'sauces' => t('Sauces & Condiments', 'Σάλτσες & Καρυκεύματα'),
];
$catLabel = $catLabels[$pCat] ?? ucfirst($pCat);

// Category-appropriate packaging/medium summary
$rangeNotes = [
    'pickles' => t('Vinegar brine / brine / olive oil (by product)', 'Ξυδάτη άλμη / άλμη / ελαιόλαδο (ανά κωδικό)'),
    'jams' => t('Fruit preserve / sorbitol-sweetened 240g range', 'Μαρμελάδα φρούτου / 240g με σορβιτόλη'),
    'sweets' => t('Traditional sugar syrup glass jars', 'Παραδοσιακό σιρόπι σε γυάλινο βάζο'),
    'canned' => t('Brine, tomato sauce, tahini blend, or syrup', 'Άλμη, σάλτσα ντομάτας, ταχίνι ή σιρόπι'),
    'sauces' => t('Table bottles, jars & catering packs', 'Φιάλες τραπεζιού, βάζα & επαγγελματικές συσκευασίες'),
];
$rangeNote = $rangeNotes[$pCat] ?? $catLabel;

// Matching downloadable catalogue PDF
$matchingPdf = null;
foreach (get_catalogue_pdfs() as $pdf) {
    if ($pdf['category'] === $pCat) {
        $matchingPdf = $pdf;
        break;
    }
}

// SEO Metadata
$pageTitle = $pName . ' | ' . SITE_NAME;
$pageDescription = $pShortDesc ?: ($pName . ' — ' . COMPANY_LEGAL_NAME_EN . ', Meneou, Larnaca.');
$pageOgImage = abs_asset_clean($pImageFallback);
$canonicalUrl = abs_url('/product.php?slug=' . urlencode($pSlug));
$activeNav = 'products';

require_once __DIR__ . '/../includes/header.php';

// Find related products in same category
$allProducts = get_products();
$relatedProducts = array_values(array_filter(
    $allProducts,
    static fn($p) => $p['category'] === $pCat && $p['slug'] !== $pSlug
));
$relatedProducts = array_slice($relatedProducts, 0, 3);

$formattedSizes = array_map('format_pack_size', $pPackSizes);
?>

<!-- Breadcrumbs Navigation -->
<div style="background:var(--bg-cream-soft); padding:1rem 0; border-bottom:1px solid var(--border-subtle);">
    <div class="container">
        <nav aria-label="<?= e(t('Breadcrumb', 'Διαδρομή')) ?>" style="font-size:0.875rem; color:var(--text-light);">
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
            <!-- Left: Product Visual & Catalogue Download -->
            <div>
                <div class="product-gallery">
                    <picture>
                        <source srcset="<?= asset($pImage) ?>" type="image/webp">
                        <img src="<?= asset($pImageFallback) ?>"
                             alt="<?= e($pName . ' — ' . t('Morphakis Cyprus', 'Μορφάκης Κύπρος')) ?>"
                             width="400"
                             height="400">
                    </picture>
                </div>

                <!-- Customer-Useful Product & Catalogue Box -->
                <div style="margin-top:1.5rem; background:var(--bg-cream-soft); border:1px solid var(--border-subtle); border-radius:var(--radius-md); padding:1.25rem;">
                    <div style="font-size:0.8125rem; font-weight:700; color:var(--color-crimson); text-transform:uppercase; letter-spacing:0.05em; margin-bottom:0.5rem;">
                        <?= e(t('Product Information', 'Πληροφορίες Προϊόντος')) ?>
                    </div>
                    <div style="font-size:0.9375rem; color:var(--text-muted); line-height:1.6;">
                        <strong><?= e(t('Producer:', 'Παραγωγός:')) ?></strong> <?= e(t(COMPANY_LEGAL_NAME_EN, COMPANY_LEGAL_NAME_EL)) ?><br>
                        <strong><?= e(t('Location:', 'Έδρα:')) ?></strong> <?= e(t(COMPANY_ADDRESS_EN, COMPANY_ADDRESS_EL)) ?><br>
                        <strong><?= e(t('Category:', 'Κατηγορία:')) ?></strong> <?= e($catLabel) ?>
                    </div>
                    <?php if ($matchingPdf): ?>
                        <div style="margin-top:1rem; padding-top:0.85rem; border-top:1px solid var(--border-subtle);">
                            <a href="<?= url($matchingPdf['file']) ?>" download class="btn btn-secondary btn-sm" style="width:100%;">
                                <img src="<?= asset('/assets/icons/download.svg') ?>" width="15" height="15" alt="" aria-hidden="true">
                                <?= e(t('Download ' . $catLabel . ' Catalogue (PDF)', 'Λήψη Καταλόγου «' . $catLabel . '» (PDF)')) ?>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right: Product Info & Pack Sizes -->
            <div class="product-info-panel">
                <div>
                    <span class="badge badge-crimson" style="margin-bottom:0.75rem;">
                        <?= e($catLabel) ?>
                    </span>
                    <h1><?= e($pName) ?></h1>
                    <?php if (!empty($pAltName)): ?>
                        <div class="product-detail-greek"><?= e($pAltName) ?></div>
                    <?php endif; ?>
                </div>

                <!-- Pack Sizes -->
                <?php if (!empty($formattedSizes)): ?>
                    <div>
                        <div style="font-size:0.875rem; font-weight:700; text-transform:uppercase; letter-spacing:0.05em; color:var(--text-main); margin-bottom:0.5rem;">
                            <?= e(t('Available Pack Sizes', 'Διαθέσιμες Συσκευασίες')) ?>
                        </div>
                        <div style="display:flex; flex-wrap:wrap; gap:0.5rem;">
                            <?php foreach ($formattedSizes as $size): ?>
                                <span style="display:inline-flex; align-items:center; gap:0.4rem; background:#ffffff; border:2px solid var(--border-strong); border-radius:var(--radius-sm); padding:0.4rem 0.85rem; font-family:var(--font-heading); font-weight:700; font-size:0.9375rem; color:var(--text-main);">
                                    <img src="<?= asset('/assets/icons/package.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                                    <?= e($size) ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Product Specifications Grid -->
                <div class="product-spec-box">
                    <div class="spec-item">
                        <strong><?= e(t('Producer', 'Παραγωγός')) ?></strong>
                        <span><?= e(t('Meneou, Cyprus', 'Μενεού, Κύπρος')) ?></span>
                    </div>
                    <div class="spec-item">
                        <strong><?= e(t('Established', 'Ίδρυση')) ?></strong>
                        <span>1957</span>
                    </div>
                    <div class="spec-item">
                        <strong><?= e(t('Preparation', 'Συσκευασία')) ?></strong>
                        <span><?= e($rangeNote) ?></span>
                    </div>
                    <div class="spec-item">
                        <strong><?= e(t('Pack Formats', 'Μεγέθη')) ?></strong>
                        <span><?= e(implode(' · ', $formattedSizes)) ?></span>
                    </div>
                </div>

                <!-- Detailed Description -->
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
                        <h2 style="font-family:var(--font-heading); font-size:1rem; font-weight:700; color:#734d00; margin-bottom:0.35rem; display:flex; align-items:center; gap:0.5rem;">
                            <img src="<?= asset('/assets/icons/utensils.svg') ?>" width="18" height="18" alt="" aria-hidden="true">
                            <?= e(t('Serving Suggestions', 'Προτάσεις Σερβιρίσματος')) ?>
                        </h2>
                        <p style="font-size:0.9375rem; color:#4a4231; line-height:1.6; margin:0;">
                            <?= e($pUsage) ?>
                        </p>
                    </div>
                <?php endif; ?>

                <!-- Trade & General Enquiry Actions -->
                <div style="display:flex; flex-direction:column; gap:0.75rem; padding-top:1rem; border-top:1px solid var(--border-subtle);">
                    <a href="<?= url('/wholesale.php?product=' . urlencode($pSlug) . '#rfq') ?>" class="btn btn-primary">
                        <?= e(t('Enquire About Wholesale Supply', 'Αίτημα Χονδρικής για αυτό το Προϊόν')) ?>
                    </a>
                    <a href="<?= url('/contact.php?product=' . urlencode($pSlug) . '#contactForm') ?>" class="btn btn-secondary">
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
                <?= e(t('Related Products', 'Σχετικά Προϊόντα')) ?>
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

<!-- Schema.org Product Structured Data (Marketing only — no fake price/offers) -->
<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => $pEnglish,
    'alternateName' => $pGreek,
    'url' => $canonicalUrl,
    'image' => abs_asset_clean($pImageFallback),
    'description' => $pShortDesc ?: ($pEnglish . ' — ' . COMPANY_LEGAL_NAME_EN . ', Cyprus.'),
    'category' => $catLabel,
    'brand' => [
        '@type' => 'Brand',
        'name' => SITE_NAME,
    ],
    'manufacturer' => [
        '@type' => 'Organization',
        'name' => COMPANY_LEGAL_NAME_EN,
    ],
    'countryOfOrigin' => 'Cyprus',
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
