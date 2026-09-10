<?php
/**
 * MORPHAKIS CYPRIOT FOODS — PRODUCTS CATALOGUE
 * Full range with client-side filtering, live search & catalogue mapping
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

$allProducts = get_products();
$requestedCategory = strtolower(trim((string)($_GET['category'] ?? $_GET['cat'] ?? 'all')));
$validCategories = ['all', 'pickles', 'jams', 'sweets', 'canned', 'sauces'];
if (!in_array($requestedCategory, $validCategories, true)) {
    $requestedCategory = 'all';
}

$pageTitle = t('Authoritative Product Catalogue (39 Products)', 'Πλήρης Κατάλογος Προϊόντων (39)') . ' | ' . SITE_NAME;
$pageDescription = t(
    'Browse the complete range of Morphakis authentic Cypriot food products: 13 pickles & olives, 6 jams & marmalades, 6 Cyprus table sweets, 5 canned foods, and 9 sauces & condiments.',
    'Δείτε ολόκληρη τη συλλογή προϊόντων Μορφάκης: 13 τουρσιά & ελιές, 6 μαρμελάδες, 6 γλυκά του κουταλιού, 5 κονσέρβες και 9 σάλτσες & καρυκεύματα.'
);
$activeNav = 'products';

require_once __DIR__ . '/../includes/header.php';

// Calculate counts per category
$counts = [
    'all' => count($allProducts),
    'pickles' => 0,
    'jams' => 0,
    'sweets' => 0,
    'canned' => 0,
    'sauces' => 0,
];

foreach ($allProducts as $p) {
    $cat = $p['category'] ?? '';
    if (isset($counts[$cat])) {
        $counts[$cat]++;
    }
}
?>

<div class="section section-cream" style="padding-top:clamp(2.5rem, 5vw, 4rem); padding-bottom:1.5rem; border-bottom:1px solid var(--border-subtle);">
    <div class="container">
        <nav aria-label="Breadcrumbs" style="font-size:0.875rem; color:var(--text-light); margin-bottom:1rem;">
            <a href="<?= url('/index.php') ?>"><?= e(t('Home', 'Αρχική')) ?></a>
            <span style="margin: 0 0.5rem;">/</span>
            <span style="color:var(--text-main); font-weight:600;"><?= e(t('Products Range', 'Σειρά Προϊόντων')) ?></span>
        </nav>

        <h1 style="font-family:var(--font-heading); font-size:clamp(2rem, 4vw, 3rem); font-weight:800; line-height:1.15; margin-bottom:0.75rem;">
            <?= e(t('Authoritative Product Range', 'Η Συλλογή Προϊόντων Μορφάκη')) ?>
        </h1>
        <p style="max-width:720px; font-size:1.0625rem; color:var(--text-muted); line-height:1.6;">
            <?= e(t(
                'Directly compiled from the 5 official client catalogues. Every product below includes real catalogue photography, exact pack weights, bilingual names, and culinary recommendations.',
                'Αντλημένα απευθείας από τους 5 επίσημους καταλόγους της εταιρείας. Κάθε προϊόν περιλαμβάνει πραγματικές φωτογραφίες, ακριβή βάρη, δίγλωσσες ονομασίες και προτάσεις χρήσης.'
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
                <svg class="filter-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="search" 
                       id="productSearchInput" 
                       class="filter-search-input" 
                       placeholder="<?= e(t('Search by English name, Greek name (e.g. Αγγουράκια, Ελιές), or pack size...', 'Αναζήτηση με αγγλικό ή ελληνικό όνομα (π.χ. Αγγουράκια, Ελιές, Νεράντζι)...')) ?>" 
                       aria-label="<?= e(t('Search products', 'Αναζήτηση προϊόντων')) ?>">
            </div>

            <!-- Category Filter Pills -->
            <div class="filter-categories" role="tablist" aria-label="<?= e(t('Categories', 'Κατηγορίες')) ?>">
                <button type="button" 
                        class="filter-btn <?= $requestedCategory === 'all' ? 'active' : '' ?>" 
                        data-filter="all">
                    <?= e(t('All Products', 'Όλα τα Προϊόντα')) ?> (<?= $counts['all'] ?>)
                </button>
                <button type="button" 
                        class="filter-btn <?= $requestedCategory === 'pickles' ? 'active' : '' ?>" 
                        data-filter="pickles">
                    🫒 <?= e(t('Pickled Products', 'Τουρσιά & Ελιές')) ?> (<?= $counts['pickles'] ?>)
                </button>
                <button type="button" 
                        class="filter-btn <?= $requestedCategory === 'jams' ? 'active' : '' ?>" 
                        data-filter="jams">
                    🍓 <?= e(t('Jams & Marmalades', 'Μαρμελάδες')) ?> (<?= $counts['jams'] ?>)
                </button>
                <button type="button" 
                        class="filter-btn <?= $requestedCategory === 'sweets' ? 'active' : '' ?>" 
                        data-filter="sweets">
                    🍯 <?= e(t('Table Sweets', 'Γλυκά Κουταλιού')) ?> (<?= $counts['sweets'] ?>)
                </button>
                <button type="button" 
                        class="filter-btn <?= $requestedCategory === 'canned' ? 'active' : '' ?>" 
                        data-filter="canned">
                    🥫 <?= e(t('Canned Foods', 'Κονσέρβες')) ?> (<?= $counts['canned'] ?>)
                </button>
                <button type="button" 
                        class="filter-btn <?= $requestedCategory === 'sauces' ? 'active' : '' ?>" 
                        data-filter="sauces">
                    🥗 <?= e(t('Sauces & Condiments', 'Σάλτσες')) ?> (<?= $counts['sauces'] ?>)
                </button>
            </div>
        </div>

        <!-- Result Status -->
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem; color:var(--text-muted); font-size:0.9375rem;">
            <div>
                <?= e(t('Showing', 'Εμφάνιση')) ?> 
                <strong id="productCountDisplay" style="color:var(--text-main);"><?= count($allProducts) ?></strong> 
                <?= e(t('products', 'προϊόντων')) ?>
            </div>
            <div style="font-size:0.8125rem;">
                <span class="badge badge-source">📖 100% <?= e(t('Catalogue Verified', 'Επαληθευμένο από Κατάλογο')) ?></span>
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

        <!-- Empty State (hidden by default) -->
        <div id="noProductsFound" style="display:none; text-align:center; padding:4rem 1rem;">
            <p style="font-size:1.25rem; font-weight:700; color:var(--text-main); margin-bottom:0.5rem;">
                <?= e(t('No products matched your criteria', 'Δεν βρέθηκαν προϊόντα με αυτά τα κριτήρια')) ?>
            </p>
            <p style="color:var(--text-muted); margin-bottom:1.5rem;">
                <?= e(t('Try adjusting your search terms or clearing category filters.', 'Δοκιμάστε διαφορετικό όρο αναζήτησης ή επιλέξτε «Όλα τα Προϊόντα».')) ?>
            </p>
            <button type="button" class="btn btn-secondary" onclick="document.querySelector('[data-filter=\'all\']').click(); document.getElementById('productSearchInput').value='';">
                <?= e(t('Reset Filters', 'Επαναφορά Φίλτρων')) ?>
            </button>
        </div>
    </div>
</div>

<!-- Wholesale Inquiry Banner on Catalog -->
<section class="section section-cream" style="border-top:1px solid var(--border-subtle);">
    <div class="container" style="text-align:center; max-width:800px;">
        <h2 style="font-family:var(--font-heading); font-size:clamp(1.5rem, 3vw, 2.25rem); font-weight:700; margin-bottom:0.75rem;">
            <?= e(t('Need Custom Packaging or Foodservice Volumes?', 'Χρειάζεστε Ειδική Συσκευασία ή Ποσότητες Χονδρικής;')) ?>
        </h2>
        <p style="font-size:1.0625rem; color:var(--text-muted); line-height:1.6; margin-bottom:1.5rem;">
            <?= e(t(
                'In addition to standard glass jars, all Morphakis pickled vegetables, sauces, and jams are available in catering tins, PET buckets, and barrels up to 20kg for restaurants, hotels, bakeries, and export distributors.',
                'Εκτός από τα τυπικά γυάλινα βάζα, όλα τα τουρσιά, οι σάλτσες και οι μαρμελάδες Μορφάκη διατίθενται σε επαγγελματικά δοχεία, κουβάδες και βαρέλια έως 20kg για εστιατόρια, ξενοδοχεία, αρτοποιεία και εξαγωγείς.'
            )) ?>
        </p>
        <div style="display:flex; justify-content:center; gap:1rem; flex-wrap:wrap;">
            <a href="<?= url('/wholesale.php') ?>" class="btn btn-primary">
                <?= e(t('Explore Wholesale & Bulk Specifications', 'Προδιαγραφές Χονδρικής & Όγκοι')) ?>
            </a>
            <a href="<?= url('/contact.php') ?>" class="btn btn-secondary">
                <?= e(t('Contact Our Export Desk', 'Επικοινωνία με Τμήμα Εξαγωγών')) ?>
            </a>
        </div>
    </div>
</section>

<!-- ItemList Schema.org -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ItemList",
  "name": "Morphakis Product Catalogue",
  "numberOfItems": <?= count($allProducts) ?>,
  "itemListElement": [
    <?php 
    $itemsJson = [];
    foreach ($allProducts as $idx => $p) {
        $itemsJson[] = json_encode([
            '@type' => 'ListItem',
            'position' => $idx + 1,
            'name' => $p['name_en'],
            'url' => 'https://morpakis.com' . url('/product.php?slug=' . urlencode($p['slug'])),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
    echo implode(",\n    ", $itemsJson);
    ?>
  ]
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
