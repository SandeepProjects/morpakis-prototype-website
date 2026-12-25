<?php
/**
 * MORPHAKIS CYPRIOT FOODS — INDIVIDUAL PRODUCT DETAIL TEMPLATE
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

$slug = input_str($_GET, 'slug');
$product = find_product_by_slug($slug);

if (!$product) {
    http_response_code(404);
    $pageTitle = t('Product Not Found', 'Το Προϊόν δεν Βρέθηκε') . ' | ' . SITE_NAME;
    $pageDescription = t(
        'The requested product could not be found in the Morphakis catalogue.',
        'Το προϊόν που αναζητήσατε δεν βρέθηκε στον κατάλογο της Μορφάκης.'
    );
    $pageRobots = 'noindex, nofollow';
    $canonicalUrl = '';
    $activeNav = 'products';
    require_once __DIR__ . '/../includes/header.php';
    $counts = get_category_counts();
    ?>
    <section class="section section-cream not-found-section">
        <div class="container">
            <div class="not-found-icon">
                <img src="<?= asset('/assets/icons/search.svg') ?>" width="28" height="28" alt="" aria-hidden="true">
            </div>
            <h1 class="not-found-title">
                <?= e(t('Product not found', 'Το προϊόν δεν βρέθηκε')) ?>
            </h1>
            <p class="not-found-desc">
                <?= e(t(
                    'We could not find a matching item in our ' . $counts['all'] . '-product catalogue. Choose a category below or view the full range.',
                    'Δεν εντοπίστηκε αντίστοιχο προϊόν στον κατάλογο των ' . $counts['all'] . ' κωδικών μας. Επιλέξτε κατηγορία ή δείτε ολόκληρη τη συλλογή.'
                )) ?>
            </p>
            <a href="<?= url('/products.php') ?>" class="btn btn-primary">
                <?= e(t('Browse all ' . $counts['all'] . ' products', 'Όλα τα προϊόντα (' . $counts['all'] . ')')) ?>
                <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
            </a>
            <div class="recovery-chips">
                <a href="<?= url('/products.php?category=pickles') ?>" class="size-tag size-tag--link"><?= e(t('Pickled Products (' . $counts['pickles'] . ')', 'Τουρσιά & Ελιές (' . $counts['pickles'] . ')')) ?></a>
                <a href="<?= url('/products.php?category=jams') ?>" class="size-tag size-tag--link"><?= e(t('Jams & Marmalades (' . $counts['jams'] . ')', 'Μαρμελάδες (' . $counts['jams'] . ')')) ?></a>
                <a href="<?= url('/products.php?category=sweets') ?>" class="size-tag size-tag--link"><?= e(t('Table Sweets (' . $counts['sweets'] . ')', 'Γλυκά Κουταλιού (' . $counts['sweets'] . ')')) ?></a>
                <a href="<?= url('/products.php?category=canned') ?>" class="size-tag size-tag--link"><?= e(t('Canned Foods (' . $counts['canned'] . ')', 'Κονσέρβες (' . $counts['canned'] . ')')) ?></a>
                <a href="<?= url('/products.php?category=sauces') ?>" class="size-tag size-tag--link"><?= e(t('Sauces (' . $counts['sauces'] . ')', 'Σάλτσες (' . $counts['sauces'] . ')')) ?></a>
            </div>
        </div>
    </section>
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
$catSeoEn = [
    'pickles' => 'Pickles',
    'jams' => 'Jams',
    'sweets' => 'Table Sweets',
    'canned' => 'Canned Foods',
    'sauces' => 'Sauces',
];
$catSeoEl = [
    'pickles' => 'Τουρσιά',
    'jams' => 'Μαρμελάδες',
    'sweets' => 'Γλυκά Κουταλιού',
    'canned' => 'Κονσέρβες',
    'sauces' => 'Σάλτσες',
];
$formattedSizes = array_map('format_pack_size', $pPackSizes);
$mainSize = $formattedSizes[0] ?? '';
$catSeoWordEn = $catSeoEn[$pCat] ?? ucfirst($pCat);
$catSeoWordEl = $catSeoEl[$pCat] ?? $catLabel;
$cypriotAdjEl = in_array($pCat, ['jams', 'canned', 'sauces'], true) ? 'Κυπριακές' : 'Κυπριακά';
$pageTitle = CURRENT_LANG === 'el'
    ? trim('Μορφάκης ' . $pGreek . ' ' . $mainSize) . ' | ' . $cypriotAdjEl . ' ' . $catSeoWordEl
    : trim('Morphakis ' . $pEnglish . ' ' . $mainSize) . ' | Cypriot ' . $catSeoWordEn;
$pageDescription = $pDesc ?: ($pShortDesc ?: ($pName . ' — ' . COMPANY_LEGAL_NAME_EN . ', Kiti, Larnaca.'));
$pageOgImage = abs_asset_clean($pImageFallback);
$canonicalUrl = abs_url('/product.php?slug=' . urlencode($pSlug) . (CURRENT_LANG === 'el' ? '&lang=el' : ''));
$activeNav = 'products';
$pEanMap = is_array($product['ean'] ?? null) ? $product['ean'] : [];
$hasAnyEan = !empty($pEanMap);
$gtinValues = array_values(array_unique(array_filter(
    array_values($pEanMap),
    static fn($v): bool => is_string($v) && preg_match('/^\d{13}$/', $v) === 1
)));

require_once __DIR__ . '/../includes/header.php';

// Find related products in same category
$allProducts = get_products();
$relatedProducts = array_values(array_filter(
    $allProducts,
    static fn($p) => $p['category'] === $pCat && $p['slug'] !== $pSlug
));
$relatedProducts = array_slice($relatedProducts, 0, 3);
?>

<!-- Breadcrumbs -->
<div class="breadcrumb-bar">
    <div class="container">
        <nav aria-label="<?= e(t('Breadcrumb', 'Διαδρομή')) ?>" class="breadcrumbs breadcrumbs--flush">
            <a href="<?= url('/index.php') ?>"><?= e(t('Home', 'Αρχική')) ?></a>
            <span class="breadcrumbs-sep" aria-hidden="true">/</span>
            <a href="<?= url('/products.php') ?>"><?= e(t('Products', 'Προϊόντα')) ?></a>
            <span class="breadcrumbs-sep" aria-hidden="true">/</span>
            <a href="<?= url('/products.php?category=' . urlencode($pCat)) ?>"><?= e($catLabel) ?></a>
            <span class="breadcrumbs-sep" aria-hidden="true">/</span>
            <span class="breadcrumbs-current"><?= e($pName) ?></span>
        </nav>
    </div>
</div>

<!-- Product Detail Section -->
<section class="section section-white product-detail-section">
    <div class="container">
        <div class="print-spec-header" aria-hidden="true">
            <img src="<?= asset('/assets/brand/logo-nav.png') ?>" alt="Morphakis" width="120" height="53">
            <div class="print-spec-header-meta">
                <strong><?= e(t('Product specification sheet', 'Τεχνικό δελτίο προϊόντος')) ?></strong>
                <span><?= e(t(COMPANY_LEGAL_NAME_EN, COMPANY_LEGAL_NAME_EL)) ?> &middot; <?= COMPANY_REG_NO ?></span>
            </div>
        </div>
        <div class="product-detail-grid">
            <!-- Left: Product Visual & Official Catalogue PDF Download -->
            <div>
                <div class="product-gallery">
                    <picture>
                        <source srcset="<?= asset($pImage) ?>" type="image/webp">
                        <img src="<?= asset($pImageFallback) ?>"
                             alt="<?= e($pName . ' — ' . t('Morphakis Cyprus', 'Μορφάκης Κύπρος')) ?>"
                             width="400"
                             height="400"
                             fetchpriority="high"
                             decoding="sync">
                    </picture>
                </div>

                <?php if ($matchingPdf): ?>
                    <div class="product-catalogue-card">
                        <div class="product-catalogue-eyebrow">
                            <?= e(t('Official range literature', 'Επίσημος κατάλογος σειράς')) ?>
                        </div>
                        <div class="product-catalogue-meta">
                            <?= e(t($matchingPdf['title_en'], $matchingPdf['title_el'])) ?> — PDF (<?= e($matchingPdf['size_mb']) ?>)
                        </div>
                        <a href="<?= url($matchingPdf['file']) ?>" download class="btn btn-secondary btn-sm btn-block">
                            <img src="<?= asset('/assets/icons/download.svg') ?>" width="15" height="15" alt="" aria-hidden="true">
                            <?= e(t('Download ' . $catLabel . ' PDF', 'Λήψη καταλόγου PDF')) ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Right: Product Info & Pack Sizes -->
            <div class="product-info-panel">
                <div>
                    <div class="product-cat-label"><?= e($catLabel) ?></div>
                    <h1><?= e($pName) ?></h1>
                    <?php if (!empty($pAltName)): ?>
                        <div class="product-detail-greek"><?= e($pAltName) ?></div>
                    <?php endif; ?>
                </div>

                <?php if (!empty($pPackSizes)): ?>
                    <div class="product-barcodes-block">
                        <h2 class="pack-sizes-label">
                            <?= e(t('Pack sizes and barcodes', 'Συσκευασίες και κωδικοί EAN')) ?>
                        </h2>
                        <div class="product-ean-table-wrap">
                            <table class="product-ean-table">
                                <thead>
                                    <tr>
                                        <th scope="col"><?= e(t('Pack size', 'Συσκευασία')) ?></th>
                                        <?php if ($hasAnyEan): ?>
                                            <th scope="col"><?= e(t('EAN-13 barcode', 'Κωδικός EAN-13')) ?></th>
                                        <?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($pPackSizes as $rawSize):
                                        $dispSize = format_pack_size((string)$rawSize);
                                        $eanCode = (string)($pEanMap[$rawSize] ?? '');
                                    ?>
                                        <tr>
                                            <td><?= e($dispSize) ?></td>
                                            <?php if ($hasAnyEan): ?>
                                                <td class="pack-mono"><?= $eanCode !== '' ? e($eanCode) : '' ?></td>
                                            <?php endif; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="product-spec-box">
                    <div class="spec-item">
                        <strong><?= e(t('Manufacturer', 'Παραγωγός')) ?></strong>
                        <span><?= e(t(COMPANY_LEGAL_NAME_EN, COMPANY_LEGAL_NAME_EL)) ?></span>
                    </div>
                    <div class="spec-item">
                        <strong><?= e(t('Origin & Heritage', 'Προέλευση')) ?></strong>
                        <span><?= e(t('Kiti, Larnaca (est. 1957)', 'Κίτι, Λάρνακα (από το 1957)')) ?></span>
                    </div>
                    <div class="spec-item">
                        <strong><?= e(t('Range Format', 'Μορφή σειράς')) ?></strong>
                        <span><?= e($rangeNote) ?></span>
                    </div>
                    <div class="spec-item">
                        <strong><?= e(t('Pack Formats', 'Μεγέθη')) ?></strong>
                        <span class="pack-spec-line pack-spec-line--inline"><?= e(implode('   ', $formattedSizes)) ?></span>
                    </div>
                </div>

                <div>
                    <h2 class="product-desc-heading">
                        <?= e(t('Product description', 'Περιγραφή προϊόντος')) ?>
                    </h2>
                    <p class="editorial-copy">
                        <?= nl2br(e($pDesc)) ?>
                    </p>
                </div>

                <?php if (!empty($pUsage)): ?>
                    <div class="serving-callout">
                        <h2 class="serving-callout-title">
                            <img src="<?= asset('/assets/icons/utensils.svg') ?>" width="18" height="18" alt="" aria-hidden="true">
                            <?= e(t('Serving Suggestions', 'Προτάσεις Σερβιρίσματος')) ?>
                        </h2>
                        <p><?= e($pUsage) ?></p>
                    </div>
                <?php endif; ?>

                <div class="product-actions-box">
                    <a href="<?= url('/wholesale.php?product=' . urlencode($pSlug) . '#rfq') ?>" class="btn btn-primary btn-block">
                        <?= e(t('Request Wholesale Supply & Specs', 'Αίτημα Χονδρικής & Προδιαγραφών')) ?>
                    </a>
                    <div class="product-actions-row">
                        <a href="<?= url('/where-to-buy.php') ?>" class="btn btn-secondary">
                            <?= e(t('Where to buy', 'Σημεία πώλησης')) ?>
                        </a>
                        <button type="button" class="btn btn-secondary js-print-spec">
                            <?= e(t('Print spec sheet', 'Εκτύπωση δελτίου')) ?>
                        </button>
                    </div>
                    <a href="<?= url('/contact.php?product=' . urlencode($pSlug) . '#contactForm') ?>" class="btn btn-secondary btn-block">
                        <?= e(t('Ask About Availability or Stockists', 'Ερώτηση Διαθεσιμότητας & Σημείων Πώλησης')) ?>
                    </a>
                </div>
            </div>
        </div>
        <div class="print-spec-footer" aria-hidden="true">
            <div><strong><?= e(t(COMPANY_LEGAL_NAME_EN, COMPANY_LEGAL_NAME_EL)) ?></strong></div>
            <div><?= e(t(COMPANY_ADDRESS_EN, COMPANY_ADDRESS_EL)) ?></div>
            <div><?= e(t('Tel:', 'Τηλ:')) ?> <?= COMPANY_PHONE ?> &middot; <?= COMPANY_EMAIL ?> &middot; <?= COMPANY_REG_NO ?></div>
        </div>
    </div>
</section>

<!-- Related Products Section -->
<?php if (!empty($relatedProducts)): ?>
<section class="section section-cream section-bordered-top" aria-labelledby="relatedHeading">
    <div class="container">
        <div class="section-header section-header--compact">
            <h2 class="section-title" id="relatedHeading">
                <?= e(t('Related products', 'Σχετικά προϊόντα')) ?>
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

<!-- Schema.org Product & BreadcrumbList Structured Data (no price, reviews, or rating) -->
<script type="application/ld+json">
<?php
$productSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => $pName,
    'alternateName' => $pAltName,
    'url' => $canonicalUrl,
    'image' => abs_asset_clean($pImageFallback),
    'description' => $pDesc ?: ($pShortDesc ?: ($pEnglish . ' — ' . COMPANY_LEGAL_NAME_EN . ', Cyprus.')),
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
];
if (!empty($gtinValues)) {
    $productSchema['gtin13'] = count($gtinValues) === 1 ? $gtinValues[0] : $gtinValues;
}
?>
<?= json_encode($productSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT) ?>
</script>
<script type="application/ld+json">
<?php $_langQuery = CURRENT_LANG === 'el' ? '?lang=el' : ''; $_langSuffix = CURRENT_LANG === 'el' ? '&lang=el' : ''; ?>
<?= render_breadcrumb_schema([
    ['name' => t('Home', 'Αρχική'), 'url' => '/index.php' . $_langQuery],
    ['name' => t('Products', 'Προϊόντα'), 'url' => '/products.php' . $_langQuery],
    ['name' => $catLabel, 'url' => '/products.php?category=' . urlencode($pCat) . $_langSuffix],
    ['name' => $pName, 'url' => '/product.php?slug=' . urlencode($pSlug) . $_langSuffix],
]) ?>
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
