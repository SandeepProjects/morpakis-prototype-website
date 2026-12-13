<?php
/**
 * MORPHAKIS CYPRIOT FOODS — PRODUCTS CATALOGUE
 * Full 79-product range with category filters, live bilingual search & PDF downloads
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

$allProducts = get_products();
$counts = get_category_counts();
$cataloguePdfs = get_catalogue_pdfs();

$requestedCategory = strtolower(trim((string)($_GET['category'] ?? $_GET['cat'] ?? 'all')));
$validCategories = ['all', 'pickles', 'jams', 'sweets', 'canned', 'sauces'];
if (!in_array($requestedCategory, $validCategories, true)) {
    $requestedCategory = 'all';
}

$initialVisibleCount = $counts[$requestedCategory] ?? $counts['all'];

$pageTitle = t('Products Catalogue (' . $counts['all'] . ' Products)', 'Κατάλογος Προϊόντων (' . $counts['all'] . ')') . ' | ' . SITE_NAME;
$pageDescription = t(
    'Browse all ' . $counts['all'] . ' Morphakis products: ' . $counts['pickles'] . ' pickled products, ' . $counts['jams'] . ' jams and marmalades, ' . $counts['sweets'] . ' Cyprus table sweets, ' . $counts['canned'] . ' canned foods, and ' . $counts['sauces'] . ' sauces and condiments.',
    'Δείτε και τα ' . $counts['all'] . ' προϊόντα Μορφάκης: ' . $counts['pickles'] . ' τουρσιά και ελιές, ' . $counts['jams'] . ' μαρμελάδες, ' . $counts['sweets'] . ' γλυκά του κουταλιού, ' . $counts['canned'] . ' κονσέρβες και ' . $counts['sauces'] . ' σάλτσες.'
);
$activeNav = 'products';

require_once __DIR__ . '/../includes/header.php';
?>

<div class="section section-cream" style="padding-top:clamp(2.5rem, 5vw, 4rem); padding-bottom:1.5rem; border-bottom:1px solid var(--border-subtle);">
    <div class="container">
        <nav aria-label="<?= e(t('Breadcrumbs', 'Πλοήγηση')) ?>" style="font-size:0.875rem; color:var(--text-light); margin-bottom:1rem;">
            <a href="<?= url('/index.php') ?>"><?= e(t('Home', 'Αρχική')) ?></a>
            <span style="margin: 0 0.5rem;">/</span>
            <span style="color:var(--text-main); font-weight:600;"><?= e(t('Products', 'Προϊόντα')) ?></span>
        </nav>

        <h1 style="font-family:var(--font-heading); font-size:clamp(2rem, 4vw, 3rem); font-weight:800; line-height:1.15; margin-bottom:0.75rem;">
            <?= e(t('Morphakis Product Catalogue', 'Κατάλογος Προϊόντων Μορφάκης')) ?>
        </h1>
        <p style="max-width:740px; font-size:1.0625rem; color:var(--text-muted); line-height:1.6;">
            <?= e(t(
                'Browse our complete range of ' . $counts['all'] . ' Cypriot pickles, jams, table sweets, canned foods, and sauces with exact retail and catering pack sizes.',
                'Εξερευνήστε ολόκληρη τη συλλογή των ' . $counts['all'] . ' προϊόντων μας σε τουρσιά, μαρμελάδες, γλυκά του κουταλιού, κονσέρβες και σάλτσες με τις διαθέσιμες συσκευασίες λιανικής και εστίασης.'
            )) ?>
        </p>
    </div>
</div>

<div class="section section-white">
    <div class="container">
        <!-- Interactive Filter & Search Toolbar -->
        <div class="filter-toolbar" role="region" aria-label="<?= e(t('Catalogue filters', 'Φίλτρα καταλόγου')) ?>">
            <!-- Search Bar -->
            <div class="filter-search-wrap">
                <img src="<?= asset('/assets/icons/search.svg') ?>" class="filter-search-icon" width="18" height="18" alt="" aria-hidden="true">
                <input type="search"
                       id="productSearchInput"
                       class="filter-search-input"
                       placeholder="<?= e(t('Search in English, Greek (with or without accents), or by pack size (e.g. 340g, 2.5 kg)...', 'Αναζήτηση στα Ελληνικά, Αγγλικά ή ανά συσκευασία (π.χ. Αγγουράκια, ελιες, 340g)...')) ?>"
                       aria-label="<?= e(t('Search products', 'Αναζήτηση προϊόντων')) ?>">
            </div>

            <!-- Category Filter Pills -->
            <div class="filter-categories" role="group" aria-label="<?= e(t('Categories', 'Κατηγορίες')) ?>">
                <button type="button"
                        class="filter-btn <?= $requestedCategory === 'all' ? 'active' : '' ?>"
                        data-filter="all"
                        aria-pressed="<?= $requestedCategory === 'all' ? 'true' : 'false' ?>">
                    <?= e(t('All Products', 'Όλα τα Προϊόντα')) ?> (<?= $counts['all'] ?>)
                </button>
                <button type="button"
                        class="filter-btn <?= $requestedCategory === 'pickles' ? 'active' : '' ?>"
                        data-filter="pickles"
                        aria-pressed="<?= $requestedCategory === 'pickles' ? 'true' : 'false' ?>">
                    <img src="<?= asset('/assets/icons/olive.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                    <?= e(t('Pickled Products', 'Τουρσιά & Ελιές')) ?> (<?= $counts['pickles'] ?>)
                </button>
                <button type="button"
                        class="filter-btn <?= $requestedCategory === 'jams' ? 'active' : '' ?>"
                        data-filter="jams"
                        aria-pressed="<?= $requestedCategory === 'jams' ? 'true' : 'false' ?>">
                    <img src="<?= asset('/assets/icons/jar.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                    <?= e(t('Jams & Marmalades', 'Μαρμελάδες')) ?> (<?= $counts['jams'] ?>)
                </button>
                <button type="button"
                        class="filter-btn <?= $requestedCategory === 'sweets' ? 'active' : '' ?>"
                        data-filter="sweets"
                        aria-pressed="<?= $requestedCategory === 'sweets' ? 'true' : 'false' ?>">
                    <img src="<?= asset('/assets/icons/sweet.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                    <?= e(t('Table Sweets', 'Γλυκά Κουταλιού')) ?> (<?= $counts['sweets'] ?>)
                </button>
                <button type="button"
                        class="filter-btn <?= $requestedCategory === 'canned' ? 'active' : '' ?>"
                        data-filter="canned"
                        aria-pressed="<?= $requestedCategory === 'canned' ? 'true' : 'false' ?>">
                    <img src="<?= asset('/assets/icons/can.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                    <?= e(t('Canned Foods', 'Κονσέρβες')) ?> (<?= $counts['canned'] ?>)
                </button>
                <button type="button"
                        class="filter-btn <?= $requestedCategory === 'sauces' ? 'active' : '' ?>"
                        data-filter="sauces"
                        aria-pressed="<?= $requestedCategory === 'sauces' ? 'true' : 'false' ?>">
                    <img src="<?= asset('/assets/icons/sauce.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                    <?= e(t('Sauces & Condiments', 'Σάλτσες')) ?> (<?= $counts['sauces'] ?>)
                </button>
            </div>
        </div>

        <!-- Result Status (aria-live for screen readers) -->
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.75rem; margin-bottom:1.5rem; color:var(--text-muted); font-size:0.9375rem;">
            <div id="productResultStatus" aria-live="polite" aria-atomic="true">
                <?= e(t('Showing', 'Εμφάνιση')) ?>
                <strong id="productCountDisplay" style="color:var(--text-main);"><?= $initialVisibleCount ?></strong>
                <span id="productCountNoun"
                      data-singular="<?= e(t('product', 'προϊόντος')) ?>"
                      data-plural="<?= e(t('products', 'προϊόντων')) ?>">
                    <?= e($initialVisibleCount === 1 ? t('product', 'προϊόντος') : t('products', 'προϊόντων')) ?>
                </span>
            </div>
            <div>
                <a href="#catalogues" style="font-size:0.875rem; font-weight:600; color:var(--color-crimson); display:inline-flex; align-items:center; gap:0.35rem;">
                    <img src="<?= asset('/assets/icons/download.svg') ?>" width="15" height="15" alt="" aria-hidden="true">
                    <?= e(t('Download Catalogue PDFs', 'Λήψη Καταλόγων PDF')) ?>
                </a>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="product-grid" id="productsCatalogGrid">
            <?php
            foreach ($allProducts as $product) {
                require __DIR__ . '/../includes/product-card.php';
            }
            ?>
        </div>

        <!-- Empty State -->
        <div id="noProductsFound" style="display:none; text-align:center; padding:4rem 1rem;">
            <p style="font-size:1.25rem; font-weight:700; color:var(--text-main); margin-bottom:0.5rem;">
                <?= e(t('No products matched your criteria', 'Δεν βρέθηκαν προϊόντα με αυτά τα κριτήρια')) ?>
            </p>
            <p style="color:var(--text-muted); margin-bottom:1.5rem;">
                <?= e(t('Try adjusting your search terms or clearing category filters.', 'Δοκιμάστε διαφορετικό όρο αναζήτησης ή επιλέξτε «Όλα τα Προϊόντα».')) ?>
            </p>
            <button type="button" id="resetFiltersBtn" class="btn btn-secondary">
                <?= e(t('Reset Filters', 'Επαναφορά Φίλτρων')) ?>
            </button>
        </div>
    </div>
</div>

<!-- Downloadable Catalogue PDFs Section -->
<section class="section section-cream" id="catalogues" aria-labelledby="cataloguesHeading" style="border-top:1px solid var(--border-subtle);">
    <div class="container">
        <div class="section-header" style="margin-bottom:2.25rem;">
            <span class="section-eyebrow"><?= e(t('Official Literature', 'Επίσημοι Κατάλογοι')) ?></span>
            <h2 class="section-title" id="cataloguesHeading">
                <?= e(t('Download Product Catalogues (PDF)', 'Λήψη Καταλόγων Προϊόντων (PDF)')) ?>
            </h2>
            <p class="section-subtitle">
                <?= e(t(
                    'All five official bilingual (English & Greek) Morphakis catalogues are available for download.',
                    'Κατεβάστε και τους πέντε επίσημους δίγλωσσους καταλόγους (Αγγλικά & Ελληνικά) της Μορφάκης.'
                )) ?>
            </p>
        </div>

        <div class="catalogue-pdf-grid">
            <?php foreach ($cataloguePdfs as $pdf): ?>
                <div class="catalogue-pdf-card">
                    <div class="catalogue-pdf-meta">
                        <div style="display:flex; align-items:center; gap:0.5rem; color:var(--color-crimson); font-weight:700; font-size:0.8125rem; text-transform:uppercase; letter-spacing:0.04em; margin-bottom:0.35rem;">
                            <img src="<?= asset('/assets/icons/file-text.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                            <span>PDF · <?= e($pdf['size_mb']) ?></span>
                        </div>
                        <h3 style="font-family:var(--font-heading); font-size:1.0625rem; font-weight:700; margin-bottom:0.25rem; color:var(--text-main);">
                            <?= e(t($pdf['title_en'], $pdf['title_el'])) ?>
                        </h3>
                        <p style="font-size:0.875rem; color:var(--text-muted); margin-bottom:1rem;">
                            <?= e(t($pdf['lang_note_en'], $pdf['lang_note_el'])) ?>
                        </p>
                    </div>
                    <a href="<?= url($pdf['file']) ?>"
                       download
                       class="btn btn-secondary btn-sm"
                       style="width:100%;">
                        <img src="<?= asset('/assets/icons/download.svg') ?>" width="15" height="15" alt="" aria-hidden="true">
                        <?= e(t('Download PDF', 'Λήψη PDF')) ?>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Wholesale Inquiry Banner -->
<section class="section section-white" style="border-top:1px solid var(--border-subtle);">
    <div class="container" style="text-align:center; max-width:800px;">
        <h2 style="font-family:var(--font-heading); font-size:clamp(1.5rem, 3vw, 2.25rem); font-weight:700; margin-bottom:0.75rem;">
            <?= e(t('Need Foodservice Volumes or Trade Specifications?', 'Χρειάζεστε Ποσότητες Εστίασης ή Εμπορικές Πληροφορίες;')) ?>
        </h2>
        <p style="font-size:1.0625rem; color:var(--text-muted); line-height:1.6; margin-bottom:1.5rem;">
            <?= e(t(
                'Alongside retail jars and bottles, selected Morphakis pickles, jams, table sweets, canned items, and sauces are offered in catering cans, jars, buckets, and barrels. Send an enquiry to discuss availability and specifications.',
                'Πέρα από τις συσκευασίες λιανικής, επιλεγμένα τουρσιά, μαρμελάδες, γλυκά κουταλιού, κονσέρβες και σάλτσες Μορφάκη διατίθενται σε επαγγελματικά δοχεία, κουβάδες και βαρέλια. Επικοινωνήστε μαζί μας για διαθεσιμότητα και προδιαγραφές.'
            )) ?>
        </p>
        <div style="display:flex; justify-content:center; gap:1rem; flex-wrap:wrap;">
            <a href="<?= url('/wholesale.php#rfq') ?>" class="btn btn-primary">
                <?= e(t('Submit Wholesale Enquiry', 'Αποστολή Αιτήματος Χονδρικής')) ?>
            </a>
            <a href="<?= url('/contact.php') ?>" class="btn btn-secondary">
                <?= e(t('Contact Our Office', 'Επικοινωνία με το Γραφείο μας')) ?>
            </a>
        </div>
    </div>
</section>

<!-- ItemList Schema.org -->
<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'ItemList',
    'name' => 'Morphakis Product Catalogue',
    'numberOfItems' => count($allProducts),
    'itemListElement' => array_map(
        static fn($p, $idx) => [
            '@type' => 'ListItem',
            'position' => $idx + 1,
            'name' => $p['name_en'],
            'url' => abs_url('/product.php?slug=' . urlencode($p['slug'])),
        ],
        $allProducts,
        array_keys($allProducts)
    ),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
