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
    'Discover ' . $counts['all'] . ' Cypriot food products from Charalampos Morphakis Limited: pickled vegetables and olives, jams and marmalades, table sweets, canned foods, and sauces since 1957 in Meneou, Larnaca.',
    'Ανακαλύψτε τα ' . $counts['all'] . ' προϊόντα της Χαράλαμπος Μορφάκης Λίμιτεδ: τουρσιά και ελιές, μαρμελάδες, γλυκά του κουταλιού, κονσέρβες και σάλτσες από το 1957 στο Μενεού Λάρνακας.'
);
$activeNav = 'home';
$pagePreloadHero = true;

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
?>

<!-- Hero Section -->
<section class="hero" aria-label="<?= e(t('Welcome to Morphakis', 'Καλωσορίσατε στη Μορφάκης')) ?>">
    <picture>
        <source srcset="<?= asset('/assets/lifestyle/cyprus-heritage-1960-800w.webp') ?> 900w, <?= asset('/assets/lifestyle/cyprus-heritage-1960.webp') ?> 1376w"
                sizes="100vw"
                type="image/webp">
        <img src="<?= asset('/assets/lifestyle/cyprus-heritage-1960.jpg') ?>"
             alt=""
             aria-hidden="true"
             class="hero-bg-img"
             width="1376"
             height="768"
             fetchpriority="high"
             decoding="sync">
    </picture>
    <div class="hero-overlay"></div>

    <div class="container hero-grid">
        <div class="hero-content">
            <div class="hero-heritage-stamp">
                <img src="<?= asset('/assets/icons/star.svg') ?>" class="icon-light" width="13" height="13" alt="" aria-hidden="true">
                <span><?= e(t('Est. 1957 · Meneou, Larnaca', 'Από το 1957 · Μενεού, Λάρνακα')) ?></span>
            </div>

            <h1 class="hero-title">
                <?= e(t('Traditional Cypriot Preserves from', 'Παραδοσιακές Κυπριακές Γεύσεις από το')) ?>
                <span class="highlight"><?= e(t('Meneou, Cyprus', 'Μενεού, Κύπρος')) ?></span>
            </h1>

            <p class="hero-lead">
                <?= e(t(
                    'Charalampos Morphakis Limited makes pickled vegetables, olives, fruit jams, canned foods, sauces, and Cyprus spoon sweets across two family generations — packed in Meneou for retail shelves and working kitchens.',
                    'Η Χαράλαμπος Μορφάκης Λίμιτεδ παράγει τουρσιά, ελιές, μαρμελάδες, κονσέρβες, σάλτσες και γλυκά του κουταλιού επί δύο οικογενειακές γενιές — με έδρα το Μενεού, για το σπίτι και την επαγγελματική κουζίνα.'
                )) ?>
            </p>

            <div class="hero-actions">
                <a href="<?= url('/products.php') ?>" class="btn btn-primary">
                    <?= e(t('Browse All ' . $counts['all'] . ' Products', 'Δείτε και τα ' . $counts['all'] . ' Προϊόντα')) ?>
                    <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" class="icon-light" width="18" height="18" alt="" aria-hidden="true">
                </a>
                <a href="<?= url('/wholesale.php#rfq') ?>" class="btn btn-outline-white">
                    <?= e(t('Wholesale & Trade Enquiry', 'Εμπορικό Αίτημα Χονδρικής')) ?>
                </a>
            </div>

            <div class="hero-badges">
                <div class="hero-badge-item">
                    <span class="badge-icon" aria-hidden="true">
                        <img src="<?= asset('/assets/icons/award.svg') ?>" class="icon-light" width="20" height="20" alt="">
                    </span>
                    <div>
                        <strong><?= e(t('Producing Since 1957', 'Παραγωγή από το 1957')) ?></strong>
                        <span><?= e(t('Inc. 13 July 1977 (HE 9720)', 'Σύσταση 1977 (HE 9720)')) ?></span>
                    </div>
                </div>
                <div class="hero-badge-item">
                    <span class="badge-icon" aria-hidden="true">
                        <img src="<?= asset('/assets/icons/location.svg') ?>" class="icon-light" width="20" height="20" alt="">
                    </span>
                    <div>
                        <strong><?= e(t('Meneou, Larnaca', 'Μενεού, Λάρνακα')) ?></strong>
                        <span><?= e(t('Cyprus Production Facility', 'Εγκαταστάσεις στην Κύπρο')) ?></span>
                    </div>
                </div>
                <div class="hero-badge-item">
                    <span class="badge-icon" aria-hidden="true">
                        <img src="<?= asset('/assets/icons/package.svg') ?>" class="icon-light" width="20" height="20" alt="">
                    </span>
                    <div>
                        <strong><?= e(t($counts['all'] . ' Products in 5 Ranges', $counts['all'] . ' Προϊόντα · 5 Κατηγορίες')) ?></strong>
                        <span><?= e(t('Retail Jars to 20 kg Bulk', 'Από Λιανική έως 20 kg')) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hero Showcase: Featured Product Card -->
        <div class="hero-showcase">
            <div class="hero-card-featured">
                <div class="hero-product-stage">
                    <picture>
                        <source srcset="<?= asset('/assets/products/pimento-stuffed-olives.webp') ?>" type="image/webp">
                        <img src="<?= asset('/assets/products/pimento-stuffed-olives.png') ?>"
                             alt="<?= e(t('Morphakis Stuffed Green Olives with Pimento', 'Μορφάκης Ελιές Πράσινες Γεμιστές με Πιπεριά')) ?>"
                             class="hero-main-jar"
                             width="230"
                             height="230"
                             decoding="sync">
                    </picture>
                </div>

                <div class="hero-product-info">
                    <div class="hero-recipe-tag">
                        <?= e(t('Pickled Products · Retail & Catering', 'Τουρσιά & Ελιές · Λιανική & Εστίαση')) ?>
                    </div>
                    <h2 class="hero-product-title">
                        <?= e(t('Stuffed Green Olives with Pimento', 'Ελιές Πράσινες Γεμιστές με Πιπεριά')) ?>
                    </h2>
                    <p class="hero-product-desc">
                        <?= e(t(
                            'Whole green olives stuffed with red pimento in brine — 200g, 1 kg, and 2.5 kg jars.',
                            'Πράσινες επιτραπέζιες ελιές γεμιστές με κόκκινη πιπεριά σε άλμη — 200g, 1 kg και 2.5 kg.'
                        )) ?>
                    </p>
                    <a href="<?= url('/product.php?slug=pimento-stuffed-olives') ?>" class="btn btn-secondary btn-sm btn-block">
                        <?= e(t('View Pack Sizes & Details', 'Συσκευασίες & Λεπτομέρειες')) ?> →
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5 Core Categories Section -->
<section class="section section-cream" id="categories" aria-labelledby="catHeading">
    <div class="container">
        <div class="section-header">
            <span class="section-eyebrow"><?= e(t('Five Core Catalogues', 'Πέντε Σειρές Προϊόντων')) ?></span>
            <h2 class="section-title" id="catHeading">
                <?= e(t('The Full ' . $counts['all'] . '-Product Morphakis Range', 'Ολόκληρη η Γκάμα των ' . $counts['all'] . ' Προϊόντων')) ?>
            </h2>
            <p class="section-subtitle">
                <?= e(t(
                    'Select a category to filter retail jars, catering tins, and bulk foodservice packs.',
                    'Επιλέξτε κατηγορία για να δείτε τις συσκευασίες λιανικής και επαγγελματικής εστίασης.'
                )) ?>
            </p>
        </div>

        <div class="category-grid">
            <!-- Category 1: Pickles -->
            <a href="<?= url('/products.php?category=pickles') ?>" class="category-card cat-pickles">
                <div class="category-jar-stage">
                    <picture>
                        <source srcset="<?= asset('/assets/products/pickled-gherkins.webp') ?>" type="image/webp">
                        <img src="<?= asset('/assets/products/pickled-gherkins.png') ?>" alt="" width="110" height="110" loading="lazy" decoding="async">
                    </picture>
                </div>
                <div class="category-card-body">
                    <h3><?= e(t('Pickled Products', 'Τουρσιά & Ελιές')) ?></h3>
                    <p><?= e(t('Gherkins, piccalilli, green & black olives, caper leaves, chillies, and vine leaves.', 'Αγγουράκια, πίκλες μουστάρδας, ελιές, καππάρι, πιπεράκια και αμπελόφυλλα.')) ?></p>
                    <div class="category-cta">
                        <span><?= $counts['pickles'] ?> <?= e(t('Products', 'Προϊόντα')) ?></span>
                        <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                    </div>
                </div>
            </a>

            <!-- Category 2: Jams -->
            <a href="<?= url('/products.php?category=jams') ?>" class="category-card cat-jams">
                <div class="category-jar-stage">
                    <picture>
                        <source srcset="<?= asset('/assets/products/strawberry-jam.webp') ?>" type="image/webp">
                        <img src="<?= asset('/assets/products/strawberry-jam.png') ?>" alt="" width="110" height="110" loading="lazy" decoding="async">
                    </picture>
                </div>
                <div class="category-card-body">
                    <h3><?= e(t('Jams & Marmalades', 'Μαρμελάδες & Ζελέ')) ?></h3>
                    <p><?= e(t('340g classic jams, 360g Extra range, 240g diabetic sorbitol jars, and 3–14 kg buckets.', 'Σειρές 340g, 360g Extra, 240g διαβητικές με σορβιτόλη και κουβάδες 3–14 kg.')) ?></p>
                    <div class="category-cta">
                        <span><?= $counts['jams'] ?> <?= e(t('Products', 'Προϊόντα')) ?></span>
                        <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                    </div>
                </div>
            </a>

            <!-- Category 3: Table Sweets -->
            <a href="<?= url('/products.php?category=sweets') ?>" class="category-card cat-sweets">
                <div class="category-jar-stage">
                    <picture>
                        <source srcset="<?= asset('/assets/products/walnuts-table-sweet.webp') ?>" type="image/webp">
                        <img src="<?= asset('/assets/products/walnuts-table-sweet.png') ?>" alt="" width="110" height="110" loading="lazy" decoding="async">
                    </picture>
                </div>
                <div class="category-card-body">
                    <h3><?= e(t('Cyprus Table Sweets', 'Γλυκά του Κουταλιού')) ?></h3>
                    <p><?= e(t('Whole green walnuts, bitter orange peel, baby eggplants, bergamot, cherry, and quince.', 'Καρυδάκι, κιτρόμηλο τυλιχτό, βαζανάκι, περγαμόντο, καρπούζι, κεράσι και κυδώνι.')) ?></p>
                    <div class="category-cta">
                        <span><?= $counts['sweets'] ?> <?= e(t('Products', 'Προϊόντα')) ?></span>
                        <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                    </div>
                </div>
            </a>

            <!-- Category 4: Canned Foods -->
            <a href="<?= url('/products.php?category=canned') ?>" class="category-card cat-canned">
                <div class="category-jar-stage">
                    <picture>
                        <source srcset="<?= asset('/assets/products/hummus-tahini.webp') ?>" type="image/webp">
                        <img src="<?= asset('/assets/products/hummus-tahini.png') ?>" alt="" width="110" height="110" loading="lazy" decoding="async">
                    </picture>
                </div>
                <div class="category-card-body">
                    <h3><?= e(t('Canned Foods', 'Κονσέρβες')) ?></h3>
                    <p><?= e(t('Artichoke bottoms, mushrooms, fava & red kidney beans, baked beans, hummus, and fruit in syrup.', 'Αγκινάρες, μανιταράκια, φούλια, φασόλια, χούμμοι με ταχίνι και φρούτα σε σιρόπι.')) ?></p>
                    <div class="category-cta">
                        <span><?= $counts['canned'] ?> <?= e(t('Products', 'Προϊόντα')) ?></span>
                        <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                    </div>
                </div>
            </a>

            <!-- Category 5: Sauces & Condiments -->
            <a href="<?= url('/products.php?category=sauces') ?>" class="category-card cat-sauces">
                <div class="category-jar-stage">
                    <picture>
                        <source srcset="<?= asset('/assets/products/mint-sauce-concentrated.webp') ?>" type="image/webp">
                        <img src="<?= asset('/assets/products/mint-sauce-concentrated.png') ?>" alt="" width="110" height="110" loading="lazy" decoding="async">
                    </picture>
                </div>
                <div class="category-card-body">
                    <h3><?= e(t('Sauces & Condiments', 'Σάλτσες & Καρυκεύματα')) ?></h3>
                    <p><?= e(t('Concentrated mint sauce, ketchup, pizza sauce, BBQ, chilli, cranberry, mincemeat, and chutneys.', 'Σάλτσα δυόσμο, κέτσαπ, σάλτσα πίτσας, BBQ, τσίλι, βούκινο, μίνσμιτ και τσάτνεϊ.')) ?></p>
                    <div class="category-cta">
                        <span><?= $counts['sauces'] ?> <?= e(t('Products', 'Προϊόντα')) ?></span>
                        <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                    </div>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Signature Products Showcase (8 Balanced Items) -->
<section class="section section-white" aria-labelledby="featuredHeading">
    <div class="container">
        <div class="section-header">
            <span class="section-eyebrow"><?= e(t('Signature Selection', 'Επιλεγμένοι Κωδικοί')) ?></span>
            <h2 class="section-title" id="featuredHeading">
                <?= e(t('Pantry & Foodservice Staples', 'Βασικά Προϊόντα για Σπίτι & Εστίαση')) ?>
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

        <div class="section-footer-cta">
            <a href="<?= url('/products.php') ?>" class="btn btn-primary">
                <?= e(t('View Full ' . $counts['all'] . '-Product Catalogue', 'Δείτε Ολόκληρο τον Κατάλογο (' . $counts['all'] . ')')) ?> →
            </a>
        </div>
    </div>
</section>

<!-- Heritage Story Preview -->
<section class="section section-cream" aria-labelledby="heritageHeading">
    <div class="container heritage-grid">
        <div class="heritage-visual">
            <div class="heritage-image-frame">
                <picture>
                    <source srcset="<?= asset('/assets/lifestyle/cyprus-artisan-1957-800w.webp') ?> 800w, <?= asset('/assets/lifestyle/cyprus-artisan-1957.webp') ?> 1200w"
                            sizes="(max-width: 1023px) 100vw, 50vw"
                            type="image/webp">
                    <img src="<?= asset('/assets/lifestyle/cyprus-artisan-1957.jpg') ?>"
                         alt="<?= e(t('Traditional Cypriot pickling and olive preparation', 'Παραδοσιακή προετοιμασία τουρσιών και ελιών')) ?>"
                         width="600"
                         height="448"
                         loading="lazy"
                         decoding="async">
                </picture>
                <div class="image-caption">
                    <?= e(t('Two generations of pickling & preserving · Meneou, Larnaca', 'Δύο γενιές στην παραγωγή τουρσιών & γλυκών · Μενεού, Λάρνακα')) ?>
                </div>
            </div>
        </div>

        <div>
            <span class="section-eyebrow"><?= e(t('Our Heritage', 'Η Ιστορία μας')) ?></span>
            <h2 class="section-title" id="heritageHeading">
                <?= e(t('Family Food Craft in Meneou Since 1957', 'Οικογενειακή Παραγωγή στο Μενεού από το 1957')) ?>
            </h2>
            <p class="editorial-copy">
                <?= e(t(
                    'Founded as a family enterprise in 1957 and formally incorporated on 13 July 1977 (HE 9720), Charalampos Morphakis Limited operates from Meneou in Larnaca District.',
                    'Ξεκινώντας ως οικογενειακή επιχείρηση το 1957 και με επίσημη σύσταση στις 13 Ιουλίου 1977 (HE 9720), η Χαράλαμπος Μορφάκης Λίμιτεδ λειτουργεί στο Μενεού της επαρχίας Λάρνακας.'
                )) ?>
            </p>

            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-dot" aria-hidden="true"></div>
                    <div class="timeline-year">1957</div>
                    <div class="timeline-title"><?= e(t('First Pickles & Preserves', 'Πρώτα Τουρσιά & Γλυκά')) ?></div>
                    <div class="timeline-desc">
                        <?= e(t('Early family recipes for piccalilli mustard pickles, brined vegetables, and preserves.', 'Οι πρώτες οικογενειακές συνταγές για πίκλες μουστάρδας, ξυδάτα λαχανικά και γλυκά.')) ?>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot" aria-hidden="true"></div>
                    <div class="timeline-year">1977</div>
                    <div class="timeline-title"><?= e(t('Company Incorporation (HE 9720)', 'Επίσημη Σύσταση Εταιρείας (HE 9720)')) ?></div>
                    <div class="timeline-desc">
                        <?= e(t('Formal incorporation of Charalampos Morphakis Limited on 13 July 1977.', 'Σύσταση της Χαράλαμπος Μορφάκης Λίμιτεδ στις 13 Ιουλίου 1977.')) ?>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot" aria-hidden="true"></div>
                    <div class="timeline-year"><?= e(t('Today', 'Σήμερα')) ?></div>
                    <div class="timeline-title"><?= e(t('Household & Foodservice Supply', 'Λιανική & Επαγγελματική Εστίαση')) ?></div>
                    <div class="timeline-desc">
                        <?= e(t($counts['all'] . ' distinct catalogue SKUs packed across jars, cans, bottles, buckets, and barrels.', $counts['all'] . ' προϊόντα σε βάζα, κονσέρβες, φιάλες, κουβάδες και βαρέλια.')) ?>
                    </div>
                </div>
            </div>

            <div class="section-footer-cta section-footer-cta--left">
                <a href="<?= url('/about.php') ?>" class="btn btn-secondary">
                    <?= e(t('Company Story & Legal Details', 'Ιστορία & Στοιχεία Εταιρείας')) ?> →
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Wholesale & Foodservice Banner -->
<section class="section section-white" aria-label="<?= e(t('Trade & Wholesale Enquiries', 'Χονδρική & Επαγγελματικές Συνεργασίες')) ?>">
    <div class="container">
        <div class="dark-callout">
            <div class="wholesale-banner-grid">
                <div>
                    <div class="dark-callout-eyebrow">
                        <?= e(t('Retail, Kitchens & Trade', 'Λιανική, Εστίαση & Εμπόριο')) ?>
                    </div>
                    <h2><?= e(t('Pack Sizes Built for Both Shelves and Kitchens', 'Συσκευασίες για το Ράφι και την Επαγγελματική Κουζίνα')) ?></h2>
                    <p>
                        <?= e(t(
                            'Order retail jars and bottles (190 ml–1 kg), catering cans and jars (1.4 kg–5 kg), or bulk tins, buckets, and barrels (7 kg–20 kg on selected lines) directly from our Meneou team.',
                            'Διαθέτουμε συσκευασίες λιανικής (190 ml–1 kg), επαγγελματικά βάζα και κονσέρβες (1.4 kg–5 kg) και μεγάλους περιέκτες εστίασης (7 kg–20 kg σε επιλεγμένους κωδικούς) απευθείας από το Μενεού.'
                        )) ?>
                    </p>

                    <div class="wholesale-features">
                        <div class="wholesale-feature-item">
                            <img src="<?= asset('/assets/icons/check.svg') ?>" class="icon-light" width="18" height="18" alt="" aria-hidden="true">
                            <span><?= e(t('Retail Jars & Bottles (190 ml–1 kg)', 'Βάζα & Φιάλες Λιανικής (190 ml–1 kg)')) ?></span>
                        </div>
                        <div class="wholesale-feature-item">
                            <img src="<?= asset('/assets/icons/check.svg') ?>" class="icon-light" width="18" height="18" alt="" aria-hidden="true">
                            <span><?= e(t('Catering Packs (1.4 kg–5 kg)', 'Συσκευασίες Εστίασης (1.4 kg–5 kg)')) ?></span>
                        </div>
                        <div class="wholesale-feature-item">
                            <img src="<?= asset('/assets/icons/check.svg') ?>" class="icon-light" width="18" height="18" alt="" aria-hidden="true">
                            <span><?= e(t('Selected Bulk Lines (up to 20 kg)', 'Επιλεγμένοι Μεγάλοι Περιέκτες (έως 20 kg)')) ?></span>
                        </div>
                        <div class="wholesale-feature-item">
                            <img src="<?= asset('/assets/icons/check.svg') ?>" class="icon-light" width="18" height="18" alt="" aria-hidden="true">
                            <span><?= e(t('Direct Spec Sheets on Request', 'Τεχνικές Προδιαγραφές Κατόπιν Αιτήματος')) ?></span>
                        </div>
                    </div>

                    <div class="cta-row">
                        <a href="<?= url('/wholesale.php#rfq') ?>" class="btn btn-primary">
                            <?= e(t('Request Trade Pricing & Specs', 'Αίτημα Χονδρικής & Προδιαγραφών')) ?>
                        </a>
                        <a href="<?= url('/products.php#catalogues') ?>" class="btn btn-outline-white">
                            <?= e(t('Download 5 Official PDFs', 'Λήψη 5 Καταλόγων PDF')) ?>
                        </a>
                    </div>
                </div>

                <div class="wholesale-banner-media">
                    <picture>
                        <source srcset="<?= asset('/assets/lifestyle/cyprus-meze-table-800w.webp') ?> 800w, <?= asset('/assets/lifestyle/cyprus-meze-table.webp') ?> 1376w"
                                sizes="(max-width: 1023px) 100vw, 45vw"
                                type="image/webp">
                        <img src="<?= asset('/assets/lifestyle/cyprus-meze-table.jpg') ?>"
                             alt="<?= e(t('Traditional Cypriot meze dishes served on a wooden table', 'Παραδοσιακός κυπριακός μεζές σε ξύλινο τραπέζι')) ?>"
                             width="520"
                             height="325"
                             loading="lazy"
                             decoding="async">
                    </picture>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Serving Ideas & Culinary Culture Preview -->
<section class="section section-cream" aria-labelledby="servingHeading">
    <div class="container">
        <div class="section-header">
            <span class="section-eyebrow"><?= e(t('Serving Notes', 'Τρόποι Σερβιρίσματος')) ?></span>
            <h2 class="section-title" id="servingHeading">
                <?= e(t('On the Cypriot Table', 'Στο Κυπριακό Τραπέζι')) ?>
            </h2>
            <p class="section-subtitle">
                <?= e(t(
                    'Traditional pairings for pickles, olives, caper leaves, jams, and spoon sweets.',
                    'Κλασικοί συνδυασμοί για τουρσιά, ελιές, καππάρι, μαρμελάδες και γλυκά του κουταλιού.'
                )) ?>
            </p>
        </div>

        <div class="feature-card-grid">
            <div class="feature-card feature-card--white">
                <div class="feature-icon feature-icon--crimson">
                    <img src="<?= asset('/assets/icons/utensils.svg') ?>" width="22" height="22" alt="" aria-hidden="true">
                </div>
                <h3><?= e(t('Souvla, Kebabs & Tangy Pickles', 'Σούβλα, Σουβλάκια & Τουρσιά')) ?></h3>
                <p><?= e(t(
                    'Serve crisp Pickled Gherkins, Piccalilli Pickles, Pickled Celery, and Hot Chillies alongside charcoal-grilled meats.',
                    'Συνοδεύστε τη σούβλα και τα σουβλάκια με τραγανά αγγουράκια ξυδάτα, πίκλες μουστάρδας, σέλινο και καυτερά πιπεράκια.'
                )) ?></p>
                <a href="<?= url('/recipes.php') ?>" class="text-link-action">
                    <?= e(t('See Grill Pairings', 'Συνδυασμοί για Ψητά')) ?> →
                </a>
            </div>

            <div class="feature-card feature-card--white">
                <div class="feature-icon feature-icon--olive">
                    <img src="<?= asset('/assets/icons/olive.svg') ?>" width="22" height="22" alt="" aria-hidden="true">
                </div>
                <h3><?= e(t('Meze, Olives & Caper Leaves', 'Μεζές, Ελιές & Καππάρι')) ?></h3>
                <p><?= e(t(
                    'Dress Stuffed Green Olives, Pickled Caper Leaves, and Capers (Koutrouvi) with olive oil alongside village bread and grilled halloumi.',
                    'Σερβίρετε γεμιστές ελιές, καππάρι και κουτρούβι με ελαιόλαδο, χωριάτικο ψωμί και ψητό χαλούμι.'
                )) ?></p>
                <a href="<?= url('/recipes.php') ?>" class="text-link-action">
                    <?= e(t('See Meze Pairings', 'Ιδέες Μεζέ')) ?> →
                </a>
            </div>

            <div class="feature-card feature-card--white">
                <div class="feature-icon feature-icon--terracotta">
                    <img src="<?= asset('/assets/icons/sweet.svg') ?>" width="22" height="22" alt="" aria-hidden="true">
                </div>
                <h3><?= e(t('Spoon Sweets & Cypriot Coffee', 'Γλυκό του Κουταλιού & Καφές')) ?></h3>
                <p><?= e(t(
                    'Serve chilled Walnuts (Karydaki) or Bitter Orange Peel Table Sweet on a small glass saucer with iced water and Cypriot coffee.',
                    'Σερβίρετε δροσερό καρυδάκι ή κιτρόμηλο τυλιχτό σε γυάλινο πιατάκι, με παγωμένο νερό και κυπριακό καφέ.'
                )) ?></p>
                <a href="<?= url('/recipes.php') ?>" class="text-link-action">
                    <?= e(t('See Hospitality Ideas', 'Προτάσεις Φιλοξενίας')) ?> →
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
