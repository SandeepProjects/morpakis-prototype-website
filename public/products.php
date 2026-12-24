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

$requestedCategory = strtolower(input_str($_GET, 'category', input_str($_GET, 'cat', 'all')));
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

<div class="page-hero">
    <div class="container">
        <nav aria-label="<?= e(t('Breadcrumbs', 'Πλοήγηση')) ?>" class="breadcrumbs">
            <a href="<?= url('/index.php') ?>"><?= e(t('Home', 'Αρχική')) ?></a>
            <span class="breadcrumbs-sep" aria-hidden="true">/</span>
            <span class="breadcrumbs-current"><?= e(t('Products', 'Προϊόντα')) ?></span>
        </nav>

        <h1 class="page-hero-title">
            <?= e(t('Morphakis Product Catalogue', 'Κατάλογος Προϊόντων Μορφάκης')) ?>
        </h1>
        <p class="page-hero-lead">
            <?= e(t(
                'All ' . $counts['all'] . ' Morphakis products across five categories, with verified retail and catering pack sizes.',
                'Και τα ' . $counts['all'] . ' προϊόντα Μορφάκης σε πέντε κατηγορίες, με τις συσκευασίες λιανικής και εστίασης.'
            )) ?>
        </p>
    </div>
</div>

<div class="section section-white">
    <div class="container">
        <!-- Interactive Filter & Search Toolbar -->
        <div class="filter-toolbar" role="region" aria-label="<?= e(t('Catalogue filters', 'Φίλτρα καταλόγου')) ?>">
            <div class="filter-search-wrap">
                <img src="<?= asset('/assets/icons/search.svg') ?>" class="filter-search-icon" width="18" height="18" alt="" aria-hidden="true">
                <input type="search"
                       id="productSearchInput"
                       class="filter-search-input"
                       placeholder="<?= e(t('Search products, ελιές, 340g...', 'Αναζήτηση προϊόντος, 340g...')) ?>"
                       aria-label="<?= e(t('Search products', 'Αναζήτηση προϊόντων')) ?>">
                <button type="button"
                        id="clearSearchBtn"
                        class="filter-clear-btn is-hidden"
                        aria-label="<?= e(t('Clear search', 'Καθαρισμός αναζήτησης')) ?>">×</button>
            </div>

            <!-- Category Filter Pills (single row desktop, swipeable rail on mobile) -->
            <div class="filter-categories" role="group" aria-label="<?= e(t('Categories', 'Κατηγορίες')) ?>">
                <button type="button"
                        class="filter-btn <?= $requestedCategory === 'all' ? 'active' : '' ?>"
                        data-filter="all"
                        aria-pressed="<?= $requestedCategory === 'all' ? 'true' : 'false' ?>">
                    <?= e(t('All', 'Όλα')) ?> (<?= $counts['all'] ?>)
                </button>
                <button type="button"
                        class="filter-btn <?= $requestedCategory === 'pickles' ? 'active' : '' ?>"
                        data-filter="pickles"
                        aria-pressed="<?= $requestedCategory === 'pickles' ? 'true' : 'false' ?>">
                    <img src="<?= asset('/assets/icons/olive.svg') ?>" width="15" height="15" alt="" aria-hidden="true">
                    <?= e(t('Pickled Products', 'Τουρσιά & Ελιές')) ?> (<?= $counts['pickles'] ?>)
                </button>
                <button type="button"
                        class="filter-btn <?= $requestedCategory === 'jams' ? 'active' : '' ?>"
                        data-filter="jams"
                        aria-pressed="<?= $requestedCategory === 'jams' ? 'true' : 'false' ?>">
                    <img src="<?= asset('/assets/icons/jar.svg') ?>" width="15" height="15" alt="" aria-hidden="true">
                    <?= e(t('Jams & Marmalades', 'Μαρμελάδες')) ?> (<?= $counts['jams'] ?>)
                </button>
                <button type="button"
                        class="filter-btn <?= $requestedCategory === 'sweets' ? 'active' : '' ?>"
                        data-filter="sweets"
                        aria-pressed="<?= $requestedCategory === 'sweets' ? 'true' : 'false' ?>">
                    <img src="<?= asset('/assets/icons/sweet.svg') ?>" width="15" height="15" alt="" aria-hidden="true">
                    <?= e(t('Table Sweets', 'Γλυκά Κουταλιού')) ?> (<?= $counts['sweets'] ?>)
                </button>
                <button type="button"
                        class="filter-btn <?= $requestedCategory === 'canned' ? 'active' : '' ?>"
                        data-filter="canned"
                        aria-pressed="<?= $requestedCategory === 'canned' ? 'true' : 'false' ?>">
                    <img src="<?= asset('/assets/icons/can.svg') ?>" width="15" height="15" alt="" aria-hidden="true">
                    <?= e(t('Canned Foods', 'Κονσέρβες')) ?> (<?= $counts['canned'] ?>)
                </button>
                <button type="button"
                        class="filter-btn <?= $requestedCategory === 'sauces' ? 'active' : '' ?>"
                        data-filter="sauces"
                        aria-pressed="<?= $requestedCategory === 'sauces' ? 'true' : 'false' ?>">
                    <img src="<?= asset('/assets/icons/sauce.svg') ?>" width="15" height="15" alt="" aria-hidden="true">
                    <?= e(t('Sauces & Condiments', 'Σάλτσες')) ?> (<?= $counts['sauces'] ?>)
                </button>
            </div>
        </div>

        <!-- Result Status -->
        <div class="catalogue-status-bar">
            <div id="productResultStatus" aria-live="polite" aria-atomic="true">
                <?= e(t('Showing', 'Εμφάνιση')) ?>
                <strong id="productCountDisplay"><?= $initialVisibleCount ?></strong>
                <span id="productCountNoun"
                      data-singular="<?= e(t('product', 'προϊόντος')) ?>"
                      data-plural="<?= e(t('products', 'προϊόντων')) ?>">
                    <?= e($initialVisibleCount === 1 ? t('product', 'προϊόντος') : t('products', 'προϊόντων')) ?>
                </span>
            </div>
            <div>
                <a href="#catalogues" class="text-link-action">
                    <img src="<?= asset('/assets/icons/download.svg') ?>" width="15" height="15" alt="" aria-hidden="true">
                    <?= e(t('Download Official PDFs', 'Επίσημοι Κατάλογοι PDF')) ?>
                </a>
            </div>
        </div>

        <!-- Product Grid -->
        <h2 class="visually-hidden"><?= e(t('Product Catalogue Results', 'Αποτελέσματα Καταλόγου Προϊόντων')) ?></h2>
        <div class="product-grid" id="productsCatalogGrid">
            <?php
            foreach ($allProducts as $product) {
                require __DIR__ . '/../includes/product-card.php';
            }
            ?>
        </div>

        <!-- Empty State -->
        <div id="noProductsFound" class="empty-state is-hidden">
            <p class="empty-state-title">
                <?= e(t('No products matched your search', 'Δεν βρέθηκαν προϊόντα με αυτά τα κριτήρια')) ?>
            </p>
            <p class="empty-state-desc">
                <?= e(t('Try a different keyword, pack size, or reset back to all categories.', 'Δοκιμάστε διαφορετική λέξη-κλειδί, συσκευασία ή επαναφέρετε όλα τα φίλτρα.')) ?>
            </p>
            <button type="button" id="resetFiltersBtn" class="btn btn-secondary">
                <?= e(t('Show All ' . $counts['all'] . ' Products', 'Εμφάνιση Όλων (' . $counts['all'] . ')')) ?>
            </button>
        </div>
    </div>
</div>

<!-- Downloadable Catalogue PDFs Section -->
<section class="section section-cream section-bordered-top" id="catalogues" aria-labelledby="cataloguesHeading">
    <div class="container">
        <div class="section-header section-header--compact">
            <span class="section-eyebrow"><?= e(t('Official Literature', 'Επίσημοι Κατάλογοι')) ?></span>
            <h2 class="section-title" id="cataloguesHeading">
                <?= e(t('Download Product Catalogues (PDF)', 'Λήψη Καταλόγων Προϊόντων (PDF)')) ?>
            </h2>
            <p class="section-subtitle">
                <?= e(t(
                    'All five official bilingual (English & Greek) Morphakis catalogues in PDF format.',
                    'Και οι πέντε επίσημοι δίγλωσσοι κατάλογοι (Αγγλικά & Ελληνικά) της Μορφάκης σε μορφή PDF.'
                )) ?>
            </p>
        </div>

        <div class="catalogue-pdf-grid">
            <?php foreach ($cataloguePdfs as $pdf): ?>
                <div class="catalogue-pdf-card">
                    <div>
                        <div class="pdf-meta-tag">
                            <img src="<?= asset('/assets/icons/file-text.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                            <span>PDF · <?= e($pdf['size_mb']) ?></span>
                        </div>
                        <h3><?= e(t($pdf['title_en'], $pdf['title_el'])) ?></h3>
                        <p class="pdf-lang-note"><?= e(t($pdf['lang_note_en'], $pdf['lang_note_el'])) ?></p>
                    </div>
                    <a href="<?= url($pdf['file']) ?>" download class="btn btn-secondary btn-sm btn-block">
                        <img src="<?= asset('/assets/icons/download.svg') ?>" width="15" height="15" alt="" aria-hidden="true">
                        <?= e(t('Download PDF', 'Λήψη PDF')) ?>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Wholesale Inquiry Banner -->
<section class="section section-white section-bordered-top">
    <div class="container container-narrow">
        <div class="section-header section-header--tight">
            <h2 class="section-title"><?= e(t('Need Foodservice Volumes or Trade Specifications?', 'Χρειάζεστε Ποσότητες Εστίασης ή Προδιαγραφές;')) ?></h2>
            <p class="section-subtitle">
                <?= e(t(
                    'Alongside retail jars and bottles, selected lines are packed in catering cans, jars, buckets, and barrels. Send an enquiry to confirm current stock and trade terms.',
                    'Πέρα από τις συσκευασίες λιανικής, επιλεγμένοι κωδικοί διατίθενται σε επαγγελματικά δοχεία, κουβάδες και βαρέλια. Επικοινωνήστε μαζί μας για διαθεσιμότητα και όρους συνεργασίας.'
                )) ?>
            </p>
        </div>
        <div class="cta-row cta-row--center">
            <a href="<?= url('/wholesale.php#rfq') ?>" class="btn btn-primary">
                <?= e(t('Submit Wholesale Enquiry', 'Αποστολή Αιτήματος Χονδρικής')) ?>
            </a>
            <a href="<?= url('/contact.php') ?>" class="btn btn-secondary">
                <?= e(t('Contact Our Office', 'Επικοινωνία με το Γραφείο μας')) ?>
            </a>
        </div>
    </div>
</section>

<!-- ItemList & BreadcrumbList Schema.org -->
<?php $_langSuffix = CURRENT_LANG === 'el' ? '&lang=el' : ''; $_langQuery = CURRENT_LANG === 'el' ? '?lang=el' : ''; ?>
<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'ItemList',
    'name' => t('Morphakis Product Catalogue', 'Κατάλογος Προϊόντων Μορφάκης'),
    'numberOfItems' => count($allProducts),
    'itemListElement' => array_map(
        static fn($p, $idx) => [
            '@type' => 'ListItem',
            'position' => $idx + 1,
            'name' => CURRENT_LANG === 'el' ? ($p['name_el'] ?: $p['name_en']) : $p['name_en'],
            'url' => abs_url('/product.php?slug=' . urlencode($p['slug']) . $_langSuffix),
        ],
        $allProducts,
        array_keys($allProducts)
    ),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT) ?>
</script>
<script type="application/ld+json">
<?= render_breadcrumb_schema([
    ['name' => t('Home', 'Αρχική'), 'url' => '/index.php' . $_langQuery],
    ['name' => t('Products', 'Προϊόντα'), 'url' => '/products.php' . $_langQuery],
]) ?>
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
