<?php
/**
 * MORPHAKIS CYPRIOT FOODS — HOMEPAGE
 * Authentic Cypriot Pickles, Jams, Table Sweets, Canned Foods & Sauces Since 1957
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

$counts = get_category_counts();

$pageTitle = SITE_NAME . ' | ' . t(SITE_TAGLINE_EN, SITE_TAGLINE_EL);
$pageDescription = t(
    'Discover ' . $counts['all'] . ' Cypriot food products from Charalampos Morphakis Limited: pickled vegetables and olives, jams and marmalades, table sweets, canned foods, and sauces since 1957 in Kiti, Larnaca.',
    'Ανακαλύψτε τα ' . $counts['all'] . ' προϊόντα της Χαράλαμπος Μορφάκης Λίμιτεδ: τουρσιά και ελιές, μαρμελάδες, γλυκά του κουταλιού, κονσέρβες και σάλτσες από το 1957 στο Κίτι Λάρνακας.'
);
$activeNav = 'home';
$pagePreloadHero = false;

require_once __DIR__ . '/../includes/header.php';

// Balanced 8-card showcase spanning all 5 categories (4x2 desktop grid, zero orphan row)
$signatureSlugs = [
    'pickled-gherkins',
    'pimento-stuffed-olives',
    'piccalilli-pickles',
    'mosphilo-jelly',
    'strawberry-jam',
    'walnuts-table-sweet',
    'artichoke-bottoms-brine',
    'mint-sauce-concentrated',
];
$featuredProducts = [];
foreach ($signatureSlugs as $slug) {
    $found = find_product_by_slug($slug);
    if ($found) {
        $featuredProducts[] = $found;
    }
}
if (count($featuredProducts) < 8) {
    $featuredProducts = array_slice(get_products(), 0, 8);
}

// Pantry shelf cut-outs across all 5 ranges (real catalogue photography on one baseline)
$shelfSlugs = [
    'pickled-gherkins',
    'pimento-stuffed-olives',
    'strawberry-jam',
    'walnuts-table-sweet',
    'artichoke-bottoms-brine',
    'mint-sauce-concentrated',
];
$shelfProducts = [];
foreach ($shelfSlugs as $sSlug) {
    $foundShelf = find_product_by_slug($sSlug);
    if ($foundShelf) {
        $shelfProducts[] = $foundShelf;
    }
}
?>

<!-- Hero Section: Cream Editorial + Real Pantry Shelf -->
<section class="hero" aria-label="<?= e(t('Welcome to Morphakis', 'Καλωσορίσατε στη Μορφάκης')) ?>">
    <div class="container hero-grid">
        <div class="hero-content">
            <h1 class="hero-title">
                <?= e(t('Cypriot preserves from Kiti since 1957', 'Κυπριακά εδέσματα από το Κίτι από το 1957')) ?>
            </h1>

            <p class="hero-lead">
                <?= e(t(
                    'Charalampos Morphakis Limited packs traditional pickles, olives, fruit jams, canned foods, sauces, and Cyprus spoon sweets for shelves and working kitchens.',
                    'Η Χαράλαμπος Μορφάκης Λίμιτεδ παρασκευάζει παραδοσιακά τουρσιά, ελιές, μαρμελάδες, κονσέρβες, σάλτσες και γλυκά του κουταλιού για το ράφι και την επαγγελματική κουζίνα.'
                )) ?>
            </p>

            <div class="hero-actions">
                <a href="<?= url('/products.php') ?>" class="btn btn-primary">
                    <span><?= e(t('Browse products', 'Όλα τα προϊόντα')) ?></span>
                    <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" class="icon-light" width="16" height="16" alt="" aria-hidden="true">
                </a>
                <a href="<?= url('/wholesale.php#rfq') ?>" class="btn btn-secondary">
                    <?= e(t('Trade enquiry', 'Αίτημα χονδρικής')) ?>
                </a>
            </div>
        </div>

        <!-- Right Column: Interactive Semi-Circle Swipeable Product Deck -->
        <div class="hero-arc-shell" id="heroArcDeck"
             role="region"
             aria-roledescription="<?= e(t('Product card deck', 'Διαδραστικές κάρτες προϊόντων')) ?>"
             aria-label="<?= e(t('Swipe through representative Morphakis products', 'Περιηγηθείτε στα αντιπροσωπευτικά προϊόντα Μορφάκης')) ?>">

            <div class="hero-arc-viewport" tabindex="0">
                <div class="hero-arc-stage">
                    <?php
                    $arcCatLabels = [
                        'pickles' => t('Pickled products', 'Τουρσιά & ελιές'),
                        'jams' => t('Jams & marmalades', 'Μαρμελάδες & ζελέ'),
                        'sweets' => t('Cyprus table sweets', 'Γλυκά του κουταλιού'),
                        'canned' => t('Canned foods', 'Κονσέρβες'),
                        'sauces' => t('Sauces & condiments', 'Σάλτσες'),
                    ];
                    $defaultArcActive = 1;
                    $totalShelf = count($shelfProducts);
                    foreach ($shelfProducts as $idx => $sp):
                        $spName = CURRENT_LANG === 'el' ? ($sp['name_el'] ?: $sp['name_en']) : $sp['name_en'];
                        $spCat = $arcCatLabels[$sp['category'] ?? ''] ?? '';
                        $spSizes = array_slice(array_map('format_pack_size', $sp['pack_sizes'] ?? []), 0, 4);
                        $relPos = $idx - $defaultArcActive;
                        if ($relPos > floor($totalShelf / 2)) {
                            $relPos -= $totalShelf;
                        } elseif ($relPos < -floor(($totalShelf - 1) / 2)) {
                            $relPos += $totalShelf;
                        }
                        $posAttr = abs($relPos) <= 2 ? (string)$relPos : 'back';
                        $isActiveCard = ($relPos === 0);
                    ?>
                        <article class="hero-arc-card<?= $isActiveCard ? ' is-active' : '' ?>"
                                 data-index="<?= (int)$idx ?>"
                                 data-pos="<?= e($posAttr) ?>"
                                 aria-hidden="<?= abs($relPos) > 2 ? 'true' : 'false' ?>">
                            <div class="hero-arc-card-media">
                                <picture>
                                    <source srcset="<?= e(product_thumb_srcset($sp['image'])) ?>"
                                            sizes="(max-width: 639px) 180px, 210px"
                                            type="image/webp">
                                    <img src="<?= asset($sp['image_fallback']) ?>"
                                         alt="<?= e($spName . ' — ' . t('Morphakis Cyprus', 'Μορφάκης Κύπρος')) ?>"
                                         width="200"
                                         height="200"
                                         <?= $idx <= 3 ? 'fetchpriority="high" decoding="sync"' : 'decoding="async"' ?>
                                         draggable="false">
                                </picture>
                            </div>
                            <div class="hero-arc-card-body">
                                <div class="hero-arc-card-cat"><?= e($spCat) ?></div>
                                <h2 class="hero-arc-card-title">
                                    <a href="<?= url('/product.php?slug=' . urlencode($sp['slug'])) ?>"
                                       class="hero-arc-card-link"
                                       tabindex="<?= $isActiveCard ? '0' : '-1' ?>">
                                        <?= e($spName) ?>
                                    </a>
                                </h2>
                                <?php if (!empty($spSizes)): ?>
                                    <div class="pack-spec-line hero-arc-spec">
                                        <?php foreach ($spSizes as $sz): ?>
                                            <span><?= e($sz) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="hero-arc-controls">
                <button type="button"
                        class="hero-arc-nav-btn"
                        id="heroArcPrev"
                        aria-label="<?= e(t('Previous product card', 'Προηγούμενο προϊόν')) ?>">
                    <img src="<?= asset('/assets/icons/chevron-right.svg') ?>" class="hero-arc-chevron--left" width="18" height="18" alt="" aria-hidden="true">
                </button>

                <div class="hero-arc-dots" role="tablist" aria-label="<?= e(t('Select product card', 'Επιλογή προϊόντος')) ?>">
                    <?php foreach ($shelfProducts as $idx => $sp):
                        $spName = CURRENT_LANG === 'el' ? ($sp['name_el'] ?: $sp['name_en']) : $sp['name_en'];
                        $isSel = ($idx === $defaultArcActive);
                    ?>
                        <button type="button"
                                class="hero-arc-dot<?= $isSel ? ' is-active' : '' ?>"
                                role="tab"
                                aria-selected="<?= $isSel ? 'true' : 'false' ?>"
                                aria-label="<?= e($spName) ?>"
                                data-index="<?= (int)$idx ?>"></button>
                    <?php endforeach; ?>
                </div>

                <button type="button"
                        class="hero-arc-nav-btn"
                        id="heroArcNext"
                        aria-label="<?= e(t('Next product card', 'Επόμενο προϊόν')) ?>">
                    <img src="<?= asset('/assets/icons/chevron-right.svg') ?>" width="18" height="18" alt="" aria-hidden="true">
                </button>

                <span class="hero-arc-counter" id="heroArcCounter" aria-live="polite">
                    <?= ($defaultArcActive + 1) ?> / <?= $totalShelf ?>
                </span>
            </div>
        </div>
    </div>
</section>

<!-- 5 Core Categories Section -->
<section class="section section-white" id="categories" aria-labelledby="catHeading">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title" id="catHeading">
                <?= e(t('The ' . $counts['all'] . '-product Morphakis range', 'Η γκάμα των ' . $counts['all'] . ' προϊόντων Μορφάκης')) ?>
            </h2>
            <p class="section-subtitle">
                <?= e(t(
                    'Select a category to filter retail jars, catering tins, and bulk foodservice packs.',
                    'Επιλέξτε κατηγορία για να δείτε τις συσκευασίες λιανικής και επαγγελματικής εστίασης.'
                )) ?>
            </p>
        </div>

        <div class="category-grid">
            <a href="<?= url('/products.php?category=pickles') ?>" class="category-card">
                <div class="category-jar-stage">
                    <picture>
                        <source srcset="<?= e(product_thumb_srcset('/assets/products/pickled-gherkins.webp')) ?>" sizes="(max-width: 639px) 160px, 180px" type="image/webp">
                        <img src="<?= asset('/assets/products/pickled-gherkins.png') ?>" alt="" width="110" height="110" loading="lazy" decoding="async">
                    </picture>
                </div>
                <div class="category-card-body">
                    <h3><?= e(t('Pickled products', 'Τουρσιά & ελιές')) ?></h3>
                    <p><?= e(t('Gherkins, piccalilli, green & black olives, caper leaves, chillies, and vine leaves.', 'Αγγουράκια, πίκλες μουστάρδας, ελιές, καππάρι, πιπεράκια και αμπελόφυλλα.')) ?></p>
                    <div class="category-cta">
                        <span><?= $counts['pickles'] ?> <?= e(t('products', 'προϊόντα')) ?></span>
                        <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                    </div>
                </div>
            </a>

            <a href="<?= url('/products.php?category=jams') ?>" class="category-card">
                <div class="category-jar-stage">
                    <picture>
                        <source srcset="<?= e(product_thumb_srcset('/assets/products/strawberry-jam.webp')) ?>" sizes="(max-width: 639px) 160px, 180px" type="image/webp">
                        <img src="<?= asset('/assets/products/strawberry-jam.png') ?>" alt="" width="110" height="110" loading="lazy" decoding="async">
                    </picture>
                </div>
                <div class="category-card-body">
                    <h3><?= e(t('Jams & marmalades', 'Μαρμελάδες & ζελέ')) ?></h3>
                    <p><?= e(t('340 g classic jams, 360 g Extra range, 240 g diabetic sorbitol jars, and 3–14 kg buckets.', 'Σειρές 340 g, 360 g Extra, 240 g διαβητικές με σορβιτόλη και κουβάδες 3–14 kg.')) ?></p>
                    <div class="category-cta">
                        <span><?= $counts['jams'] ?> <?= e(t('products', 'προϊόντα')) ?></span>
                        <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                    </div>
                </div>
            </a>

            <a href="<?= url('/products.php?category=sweets') ?>" class="category-card">
                <div class="category-jar-stage">
                    <picture>
                        <source srcset="<?= e(product_thumb_srcset('/assets/products/walnuts-table-sweet.webp')) ?>" sizes="(max-width: 639px) 160px, 180px" type="image/webp">
                        <img src="<?= asset('/assets/products/walnuts-table-sweet.png') ?>" alt="" width="110" height="110" loading="lazy" decoding="async">
                    </picture>
                </div>
                <div class="category-card-body">
                    <h3><?= e(t('Cyprus table sweets', 'Γλυκά του κουταλιού')) ?></h3>
                    <p><?= e(t('Whole green walnuts, bitter orange peel, baby eggplants, bergamot, cherry, and quince.', 'Καρυδάκι, κιτρόμηλο τυλιχτό, βαζανάκι, περγαμόντο, καρπούζι, κεράσι και κυδώνι.')) ?></p>
                    <div class="category-cta">
                        <span><?= $counts['sweets'] ?> <?= e(t('products', 'προϊόντα')) ?></span>
                        <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                    </div>
                </div>
            </a>

            <a href="<?= url('/products.php?category=canned') ?>" class="category-card">
                <div class="category-jar-stage">
                    <picture>
                        <source srcset="<?= e(product_thumb_srcset('/assets/products/hummus-tahini.webp')) ?>" sizes="(max-width: 639px) 160px, 180px" type="image/webp">
                        <img src="<?= asset('/assets/products/hummus-tahini.png') ?>" alt="" width="110" height="110" loading="lazy" decoding="async">
                    </picture>
                </div>
                <div class="category-card-body">
                    <h3><?= e(t('Canned foods', 'Κονσέρβες')) ?></h3>
                    <p><?= e(t('Artichoke bottoms, mushrooms, fava & red kidney beans, baked beans, hummus, and fruit in syrup.', 'Αγκινάρες, μανιταράκια, φούλια, φασόλια, χούμμοι με ταχίνι και φρούτα σε σιρόπι.')) ?></p>
                    <div class="category-cta">
                        <span><?= $counts['canned'] ?> <?= e(t('products', 'προϊόντα')) ?></span>
                        <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                    </div>
                </div>
            </a>

            <a href="<?= url('/products.php?category=sauces') ?>" class="category-card">
                <div class="category-jar-stage">
                    <picture>
                        <source srcset="<?= e(product_thumb_srcset('/assets/products/mint-sauce-concentrated.webp')) ?>" sizes="(max-width: 639px) 160px, 180px" type="image/webp">
                        <img src="<?= asset('/assets/products/mint-sauce-concentrated.png') ?>" alt="" width="110" height="110" loading="lazy" decoding="async">
                    </picture>
                </div>
                <div class="category-card-body">
                    <h3><?= e(t('Sauces & condiments', 'Σάλτσες & καρυκεύματα')) ?></h3>
                    <p><?= e(t('Concentrated mint sauce, ketchup, pizza sauce, BBQ, chilli, cranberry, mincemeat, and chutneys.', 'Σάλτσα δυόσμο, κέτσαπ, σάλτσα πίτσας, BBQ, τσίλι, βούκινο, μίνσμιτ και τσάτνεϊ.')) ?></p>
                    <div class="category-cta">
                        <span><?= $counts['sauces'] ?> <?= e(t('products', 'προϊόντα')) ?></span>
                        <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                    </div>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Family Story & Timeline Split -->
<!-- REPLACE: real photo from client -->
<section class="section section-cream section-bordered-top" aria-labelledby="heritageHeading">
    <div class="container heritage-text-split">
        <div>
            <p class="section-label-muted"><?= e(t('Family heritage', 'Οικογενειακή παράδοση')) ?></p>
            <h2 class="section-title" id="heritageHeading">
                <?= e(t('Family food craft in Kiti since 1957', 'Οικογενειακή παραγωγή στο Κίτι από το 1957')) ?>
            </h2>
            <p class="editorial-copy">
                <?= e(t(
                    'Founded as a family enterprise in 1957 and formally incorporated on 13 July 1977 (HE 9720), Charalampos Morphakis Limited operates from Kiti in Larnaca District.',
                    'Ξεκινώντας ως οικογενειακή επιχείρηση το 1957 και με επίσημη σύσταση στις 13 Ιουλίου 1977 (HE 9720), η Χαράλαμπος Μορφάκης Λίμιτεδ λειτουργεί στο Κίτι της επαρχίας Λάρνακας.'
                )) ?>
            </p>

            <div class="section-footer-cta section-footer-cta--left">
                <a href="<?= url('/about.php') ?>" class="btn btn-secondary">
                    <span><?= e(t('Our story', 'Η ιστορία μας')) ?></span>
                    <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                </a>
            </div>
        </div>

        <div class="timeline">
            <div class="timeline-item">
                <div class="timeline-dot" aria-hidden="true"></div>
                <div class="timeline-year">1957</div>
                <div class="timeline-title"><?= e(t('First pickles & preserves', 'Πρώτα τουρσιά & γλυκά')) ?></div>
                <div class="timeline-desc">
                    <?= e(t('Early family recipes for piccalilli mustard pickles, brined vegetables, and preserves.', 'Οι πρώτες οικογενειακές συνταγές για πίκλες μουστάρδας, ξυδάτα λαχανικά και γλυκά.')) ?>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-dot" aria-hidden="true"></div>
                <div class="timeline-year">1977</div>
                <div class="timeline-title"><?= e(t('Company incorporation (HE 9720)', 'Επίσημη σύσταση εταιρείας (HE 9720)')) ?></div>
                <div class="timeline-desc">
                    <?= e(t('Formal incorporation of Charalampos Morphakis Limited on 13 July 1977.', 'Σύσταση της Χαράλαμπος Μορφάκης Λίμιτεδ στις 13 Ιουλίου 1977.')) ?>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-dot" aria-hidden="true"></div>
                <div class="timeline-year"><?= e(t('Today', 'Σήμερα')) ?></div>
                <div class="timeline-title"><?= e(t('Household & foodservice supply', 'Λιανική & επαγγελματική εστίαση')) ?></div>
                <div class="timeline-desc">
                    <?= e(t($counts['all'] . ' distinct catalogue SKUs packed across jars, cans, bottles, buckets, and barrels.', $counts['all'] . ' προϊόντα σε βάζα, κονσέρβες, φιάλες, κουβάδες και βαρέλια.')) ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Signature Products Showcase (8 Balanced Items) -->
<section class="section section-white section-bordered-top" aria-labelledby="featuredHeading">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title" id="featuredHeading">
                <?= e(t('Pantry & foodservice staples', 'Βασικά προϊόντα για σπίτι & εστίαση')) ?>
            </h2>
            <p class="section-subtitle">
                <?= e(t(
                    'Eight representative products across all five Morphakis ranges.',
                    'Οκτώ αντιπροσωπευτικά προϊόντα από όλες τις κατηγορίες της συλλογής μας.'
                )) ?>
            </p>
        </div>

        <div class="product-grid-featured">
            <?php
            foreach (array_slice($featuredProducts, 0, 8) as $product) {
                require __DIR__ . '/../includes/product-card.php';
            }
            ?>
        </div>

        <div class="section-footer-cta section-footer-cta--left">
            <a href="<?= url('/products.php') ?>" class="btn btn-primary">
                <span><?= e(t('Browse products (' . $counts['all'] . ')', 'Όλα τα προϊόντα (' . $counts['all'] . ')')) ?></span>
                <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" class="icon-light" width="16" height="16" alt="" aria-hidden="true">
            </a>
        </div>
    </div>
</section>

<!-- Wholesale & Foodservice Banner -->
<section class="section section-white section-bordered-top" aria-label="<?= e(t('Trade & Wholesale Enquiries', 'Χονδρική & Επαγγελματικές Συνεργασίες')) ?>">
    <div class="container">
        <div class="dark-callout">
            <div class="wholesale-banner-grid">
                <div>
                    <p class="dark-callout-kicker">
                        <?= e(t('Retail, kitchens & trade', 'Λιανική, εστίαση & εμπόριο')) ?>
                    </p>
                    <h2><?= e(t('Pack sizes built for shelves and kitchens', 'Συσκευασίες για το ράφι και την επαγγελματική κουζίνα')) ?></h2>
                    <p>
                        <?= e(t(
                            'Order retail jars and bottles (190 ml–1 kg), catering cans and jars (1.4 kg–5 kg), or bulk tins, buckets, and barrels (7 kg–20 kg on selected lines) directly from our Kiti team.',
                            'Διαθέτουμε συσκευασίες λιανικής (190 ml–1 kg), επαγγελματικά βάζα και κονσέρβες (1.4 kg–5 kg) και μεγάλους περιέκτες εστίασης (7 kg–20 kg σε επιλεγμένους κωδικούς) απευθείας από το Κίτι.'
                        )) ?>
                    </p>

                    <div class="wholesale-features">
                        <div class="wholesale-feature-item">
                            <img src="<?= asset('/assets/icons/check.svg') ?>" class="icon-light" width="18" height="18" alt="" aria-hidden="true">
                            <span><?= e(t('Retail jars & bottles (190 ml–1 kg)', 'Βάζα & φιάλες λιανικής (190 ml–1 kg)')) ?></span>
                        </div>
                        <div class="wholesale-feature-item">
                            <img src="<?= asset('/assets/icons/check.svg') ?>" class="icon-light" width="18" height="18" alt="" aria-hidden="true">
                            <span><?= e(t('Catering packs (1.4 kg–5 kg)', 'Συσκευασίες εστίασης (1.4 kg–5 kg)')) ?></span>
                        </div>
                        <div class="wholesale-feature-item">
                            <img src="<?= asset('/assets/icons/check.svg') ?>" class="icon-light" width="18" height="18" alt="" aria-hidden="true">
                            <span><?= e(t('Selected bulk lines (up to 20 kg)', 'Επιλεγμένοι μεγάλοι περιέκτες (έως 20 kg)')) ?></span>
                        </div>
                        <div class="wholesale-feature-item">
                            <img src="<?= asset('/assets/icons/check.svg') ?>" class="icon-light" width="18" height="18" alt="" aria-hidden="true">
                            <span><?= e(t('Spec sheets on request', 'Τεχνικές προδιαγραφές κατόπιν αιτήματος')) ?></span>
                        </div>
                    </div>

                    <div class="cta-row">
                        <a href="<?= url('/wholesale.php#rfq') ?>" class="btn btn-primary">
                            <?= e(t('Trade enquiry', 'Αίτημα χονδρικής')) ?>
                        </a>
                        <a href="<?= url('/products.php#catalogues') ?>" class="btn btn-outline-white">
                            <?= e(t('Catalogue PDFs', 'Κατάλογοι PDF')) ?>
                        </a>
                    </div>
                </div>

                <div class="production-photo-frame">
                    <!-- REPLACE: real photo from client -->
                    <picture>
                        <source srcset="<?= asset('/assets/production/concept-warehouse-800w.webp') ?> 800w, <?= asset('/assets/production/concept-warehouse.webp') ?> 1600w"
                                sizes="(max-width: 1023px) 100vw, 45vw"
                                type="image/webp">
                        <img src="<?= asset('/assets/production/concept-warehouse.webp') ?>"
                             alt="<?= e(t('Warehouse pallet racks stacked with plain kraft cartons and wrapped pallets', 'Αποθηκευτικοί χώροι με παλέτες και χαρτοκιβώτια συσκευασίας')) ?>"
                             width="1600"
                             height="1066"
                             loading="lazy"
                             decoding="async">
                    </picture>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Serving Ideas & Culinary Culture Preview (Real Product Photos per Idea) -->
<section class="section section-cream section-bordered-top" aria-labelledby="servingHeading">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title" id="servingHeading">
                <?= e(t('On the Cypriot table', 'Στο κυπριακό τραπέζι')) ?>
            </h2>
            <p class="section-subtitle">
                <?= e(t(
                    'Traditional pairings for pickles, olives, caper leaves, jams, and spoon sweets.',
                    'Κλασικοί συνδυασμοί για τουρσιά, ελιές, καππάρι, μαρμελάδες και γλυκά του κουταλιού.'
                )) ?>
            </p>
        </div>

        <div class="feature-card-grid feature-card-grid--3col">
            <div class="feature-card feature-card--white">
                <div class="serving-card-media">
                    <picture>
                        <source srcset="<?= e(product_thumb_srcset('/assets/products/pickled-gherkins.webp')) ?>" sizes="(max-width: 639px) 160px, 180px" type="image/webp">
                        <img src="<?= asset('/assets/products/pickled-gherkins.png') ?>" alt="<?= e(t('Pickled Gherkins', 'Αγγουράκια Ξυδάτα')) ?>" width="120" height="120" loading="lazy" decoding="async">
                    </picture>
                </div>
                <h3><?= e(t('Souvla, kebabs & tangy pickles', 'Σούβλα, σουβλάκια & τουρσιά')) ?></h3>
                <p><?= e(t(
                    'Serve crisp Pickled Gherkins, Piccalilli Pickles, Pickled Celery, and Hot Chillies alongside charcoal-grilled meats.',
                    'Συνοδεύστε τη σούβλα και τα σουβλάκια με τραγανά αγγουράκια ξυδάτα, πίκλες μουστάρδας, σέλινο και καυτερά πιπεράκια.'
                )) ?></p>
                <a href="<?= url('/recipes.php') ?>" class="text-link-action">
                    <span><?= e(t('Grill pairings', 'Συνδυασμοί για ψητά')) ?></span>
                    <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="14" height="14" alt="" aria-hidden="true">
                </a>
            </div>

            <div class="feature-card feature-card--white">
                <div class="serving-card-media">
                    <picture>
                        <source srcset="<?= e(product_thumb_srcset('/assets/products/pimento-stuffed-olives.webp')) ?>" sizes="(max-width: 639px) 160px, 180px" type="image/webp">
                        <img src="<?= asset('/assets/products/pimento-stuffed-olives.png') ?>" alt="<?= e(t('Stuffed Green Olives', 'Ελιές Πράσινες Γεμιστές')) ?>" width="120" height="120" loading="lazy" decoding="async">
                    </picture>
                </div>
                <h3><?= e(t('Meze, olives & caper leaves', 'Μεζές, ελιές & καππάρι')) ?></h3>
                <p><?= e(t(
                    'Dress Stuffed Green Olives, Pickled Caper Leaves, and Capers (Koutrouvi) with olive oil alongside village bread and grilled halloumi.',
                    'Σερβίρετε γεμιστές ελιές, καππάρι και κουτρούβι με ελαιόλαδο, χωριάτικο ψωμί και ψητό χαλούμι.'
                )) ?></p>
                <a href="<?= url('/recipes.php') ?>" class="text-link-action">
                    <span><?= e(t('Meze pairings', 'Ιδέες μεζέ')) ?></span>
                    <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="14" height="14" alt="" aria-hidden="true">
                </a>
            </div>

            <div class="feature-card feature-card--white">
                <div class="serving-card-media">
                    <picture>
                        <source srcset="<?= e(product_thumb_srcset('/assets/products/walnuts-table-sweet.webp')) ?>" sizes="(max-width: 639px) 160px, 180px" type="image/webp">
                        <img src="<?= asset('/assets/products/walnuts-table-sweet.png') ?>" alt="<?= e(t('Walnuts Table Sweet', 'Γλυκό του Κουταλιού Καρυδάκι')) ?>" width="120" height="120" loading="lazy" decoding="async">
                    </picture>
                </div>
                <h3><?= e(t('Spoon sweets & Cypriot coffee', 'Γλυκό του κουταλιού & καφές')) ?></h3>
                <p><?= e(t(
                    'Serve chilled Walnuts (Karydaki) or Bitter Orange Peel Table Sweet on a small glass saucer with iced water and Cypriot coffee.',
                    'Σερβίρετε δροσερό καρυδάκι ή κιτρόμηλο τυλιχτό σε γυάλινο πιατάκι, με παγωμένο νερό και κυπριακό καφέ.'
                )) ?></p>
                <a href="<?= url('/recipes.php') ?>" class="text-link-action">
                    <span><?= e(t('Hospitality ideas', 'Προτάσεις φιλοξενίας')) ?></span>
                    <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="14" height="14" alt="" aria-hidden="true">
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
