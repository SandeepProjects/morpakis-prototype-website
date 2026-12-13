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

require_once __DIR__ . '/../includes/header.php';

$allProducts = get_products();
$featuredProducts = array_values(array_filter($allProducts, static fn($p) => !empty($p['featured'])));
if (empty($featuredProducts)) {
    $featuredProducts = array_slice($allProducts, 0, 6);
}
?>

<!-- Hero Section -->
<section class="hero" aria-label="<?= e(t('Welcome to Morphakis', 'Καλωσορίσατε στη Μορφάκης')) ?>">
    <div class="hero-bg" style="background-image: url('<?= asset('/assets/lifestyle/cyprus-heritage-1960.webp') ?>');"></div>
    <div class="hero-overlay"></div>
    <div class="container hero-grid">
        <!-- Hero Text Content -->
        <div class="hero-content">
            <div class="hero-heritage-stamp">
                <img src="<?= asset('/assets/icons/star.svg') ?>" class="icon-light" width="14" height="14" alt="" aria-hidden="true">
                <span><?= e(t('Since 1957 · Meneou, Larnaca', 'Από το 1957 · Μενεού, Λάρνακα')) ?></span>
                <span class="stamp-dot" aria-hidden="true"></span>
                <span><?= e(t('Two Generations of Family Craft', 'Οικογενειακή Παράδοση Δύο Γενεών')) ?></span>
            </div>

            <h1 class="hero-title">
                <?= e(t('Traditional Cypriot Flavours from', 'Αυθεντικές Κυπριακές Γεύσεις από το')) ?>
                <span class="highlight"><?= e(t('Meneou, Cyprus', 'Μενεού, Κύπρος')) ?></span>
            </h1>

            <p class="hero-lead">
                <?= e(t(
                    'Charalampos Morphakis Limited has been producing pickles, olives, jams, canned foods, sauces, and Cyprus table sweets since 1957. Two family generations crafting familiar Mediterranean tastes for home kitchens and foodservice.',
                    'Η Χαράλαμπος Μορφάκης Λίμιτεδ παράγει τουρσιά, ελιές, μαρμελάδες, κονσέρβες, σάλτσες και γλυκά του κουταλιού από το 1957. Δύο οικογενειακές γενιές με μεσογειακές συνταγές για το σπίτι και την εστίαση.'
                )) ?>
            </p>

            <div class="hero-actions">
                <a href="<?= url('/products.php') ?>" class="btn btn-primary">
                    <?= e(t('Explore All ' . $counts['all'] . ' Products', 'Δείτε και τα ' . $counts['all'] . ' Προϊόντα')) ?>
                    <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" class="icon-light" width="18" height="18" alt="" aria-hidden="true">
                </a>
                <a href="<?= url('/about.php') ?>" class="btn btn-outline-white">
                    <?= e(t('Our Story Since 1957', 'Η Ιστορία μας από το 1957')) ?>
                </a>
            </div>

            <div class="hero-badges">
                <div class="hero-badge-item">
                    <span class="badge-icon" aria-hidden="true">
                        <img src="<?= asset('/assets/icons/award.svg') ?>" class="icon-light" width="22" height="22" alt="">
                    </span>
                    <div>
                        <strong><?= e(t('Family Tradition Since 1957', 'Οικογενειακή Παράδοση (1957)')) ?></strong>
                        <span><?= e(t('Incorporated 1977 (HE 9720)', 'Εγγραφή 1977 (HE 9720)')) ?></span>
                    </div>
                </div>
                <div class="hero-badge-item">
                    <span class="badge-icon" aria-hidden="true">
                        <img src="<?= asset('/assets/icons/location.svg') ?>" class="icon-light" width="22" height="22" alt="">
                    </span>
                    <div>
                        <strong><?= e(t('Meneou, Larnaca', 'Μενεού, Λάρνακα')) ?></strong>
                        <span><?= e(t('Cyprus Production Facility', 'Εργοστάσιο στην Κύπρο')) ?></span>
                    </div>
                </div>
                <div class="hero-badge-item">
                    <span class="badge-icon" aria-hidden="true">
                        <img src="<?= asset('/assets/icons/package.svg') ?>" class="icon-light" width="22" height="22" alt="">
                    </span>
                    <div>
                        <strong><?= e(t($counts['all'] . ' Catalogue Products', $counts['all'] . ' Προϊόντα Καταλόγου')) ?></strong>
                        <span><?= e(t('Retail Jars to Catering Packs', 'Από Βαζάκια έως Εστίαση')) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hero Showcase: Featured Product Card -->
        <div class="hero-showcase">
            <div class="hero-showcase-composition">
                <div class="hero-card-featured">
                    <div class="hero-product-stage">
                        <picture>
                            <source srcset="<?= asset('/assets/products/pimento-stuffed-olives.webp') ?>" type="image/webp">
                            <img src="<?= asset('/assets/products/pimento-stuffed-olives.png') ?>"
                                 alt="<?= e(t('Morphakis Stuffed Green Olives with Pimento', 'Μορφάκης Ελιές Πράσινες Γεμιστές με Πιπεριά')) ?>"
                                 class="hero-main-jar"
                                 width="250"
                                 height="250">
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
                                'Green table olives stuffed with red pimento in brine, available in 200g, 1 kg, and 2.5 kg jars.',
                                'Πράσινες επιτραπέζιες ελιές γεμιστές με κόκκινη πιπεριά σε άλμη, σε βάζα 200g, 1 kg και 2.5 kg.'
                            )) ?>
                        </p>
                        <a href="<?= url('/product.php?slug=pimento-stuffed-olives') ?>" class="btn btn-secondary btn-sm" style="width:100%;">
                            <?= e(t('View Product Details', 'Λεπτομέρειες Προϊόντος')) ?> →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5 Core Categories Section -->
<section class="section section-cream" id="categories" aria-labelledby="catHeading">
    <div class="container">
        <div class="section-header">
            <span class="section-eyebrow"><?= e(t('Our Product Range', 'Η Συλλογή Μορφάκη')) ?></span>
            <h2 class="section-title" id="catHeading">
                <?= e(t('Five Categories of Cypriot Food Craft', 'Πέντε Κατηγορίες Κυπριακών Προϊόντων')) ?>
            </h2>
            <p class="section-subtitle">
                <?= e(t(
                    'Explore our full ' . $counts['all'] . '-product range across pickled vegetables and olives, fruit jams, Cyprus table sweets, canned foods, and sauces.',
                    'Ανακαλύψτε και τα ' . $counts['all'] . ' προϊόντα μας σε τουρσιά και ελιές, μαρμελάδες, γλυκά του κουταλιού, κονσέρβες και σάλτσες.'
                )) ?>
            </p>
        </div>

        <div class="category-grid">
            <!-- Category 1: Pickles -->
            <a href="<?= url('/products.php?category=pickles') ?>" class="category-card cat-pickles">
                <div class="category-icon">
                    <img src="<?= asset('/assets/icons/olive.svg') ?>" width="28" height="28" alt="" aria-hidden="true">
                </div>
                <h3><?= e(t('Pickled Products', 'Τουρσιά & Ελιές')) ?></h3>
                <p><?= e(t(
                    'Gherkins, piccalilli, stuffed, green and black olives, capers (koutrouvi), caper leaves, chillies, roasted Florinis peppers, garlic, and vine leaves.',
                    'Αγγουράκια, πίκλες μουστάρδας, γεμιστές, πράσινες και μαύρες ελιές, κουτρούβι, καππάρι, πιπεράκια, ψητές πιπεριές Φλωρίνης, σκόρδο και αμπελόφυλλα.'
                )) ?></p>
                <div class="category-cta">
                    <span><?= $counts['pickles'] ?> <?= e(t('Products', 'Προϊόντα')) ?></span>
                    <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                </div>
            </a>

            <!-- Category 2: Jams -->
            <a href="<?= url('/products.php?category=jams') ?>" class="category-card cat-jams">
                <div class="category-icon">
                    <img src="<?= asset('/assets/icons/jar.svg') ?>" width="28" height="28" alt="" aria-hidden="true">
                </div>
                <h3><?= e(t('Jams & Marmalades', 'Μαρμελάδες & Ζελέ')) ?></h3>
                <p><?= e(t(
                    'Mosphilo jelly, strawberry, apricot, cherry, fig, quince, orange and bitter orange marmalades across 340g, 240g Diabetic-Dietetic, 360g Extra, and catering buckets.',
                    'Ζελές μόσφιλο, φράουλα, χρυσόμηλο, κεράσι, σύκο, κυδώνι, πορτοκάλι και κιτρόμηλο σε 340g, 240g Διαβητικές, 360g Extra και συσκευασίες εστίασης.'
                )) ?></p>
                <div class="category-cta">
                    <span><?= $counts['jams'] ?> <?= e(t('Products', 'Προϊόντα')) ?></span>
                    <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                </div>
            </a>

            <!-- Category 3: Table Sweets -->
            <a href="<?= url('/products.php?category=sweets') ?>" class="category-card cat-sweets">
                <div class="category-icon">
                    <img src="<?= asset('/assets/icons/sweet.svg') ?>" width="28" height="28" alt="" aria-hidden="true">
                </div>
                <h3><?= e(t('Cyprus Table Sweets', 'Γλυκά του Κουταλιού')) ?></h3>
                <p><?= e(t(
                    'Traditional spoon sweets served with cold water and Cypriot coffee: whole green walnuts, bitter orange peel, baby eggplants, bergamot, watermelon, cherries, and quince.',
                    'Παραδοσιακά γλυκά για τον κυπριακό καφέ: καρυδάκι, κιτρόμηλο τυλιχτό, βαζανάκι με αμύγδαλο, περγαμόντο, καρπούζι, κεράσι και κυδώνι.'
                )) ?></p>
                <div class="category-cta">
                    <span><?= $counts['sweets'] ?> <?= e(t('Products', 'Προϊόντα')) ?></span>
                    <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                </div>
            </a>

            <!-- Category 4: Canned Foods -->
            <a href="<?= url('/products.php?category=canned') ?>" class="category-card cat-canned">
                <div class="category-icon">
                    <img src="<?= asset('/assets/icons/can.svg') ?>" width="28" height="28" alt="" aria-hidden="true">
                </div>
                <h3><?= e(t('Canned Foods', 'Κονσέρβες')) ?></h3>
                <p><?= e(t(
                    'Artichoke bottoms, whole and sliced mushrooms, fava beans, red kidney beans, baked beans in tomato sauce, hummus with tahini, plus cherries and strawberries in syrup.',
                    'Πάτοι αγκινάρας, ολόκληρα και φέτες μανιταράκια, φούλια, κόκκινες φασόλες, φασόλια σε σάλτσα ντομάτας, χούμμοι με ταχίνι, κεράσια και φράουλες σε σιρόπι.'
                )) ?></p>
                <div class="category-cta">
                    <span><?= $counts['canned'] ?> <?= e(t('Products', 'Προϊόντα')) ?></span>
                    <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                </div>
            </a>

            <!-- Category 5: Sauces & Condiments -->
            <a href="<?= url('/products.php?category=sauces') ?>" class="category-card cat-sauces">
                <div class="category-icon">
                    <img src="<?= asset('/assets/icons/sauce.svg') ?>" width="28" height="28" alt="" aria-hidden="true">
                </div>
                <h3><?= e(t('Sauces & Condiments', 'Σάλτσες & Καρυκεύματα')) ?></h3>
                <p><?= e(t(
                    'Concentrated mint sauce, tomato ketchup, pizza sauce, chilli and BBQ sauces, soy and Worcestershire sauces, gravy browning, cranberry sauce, mincemeat, mango chutney, and mustard sauce.',
                    'Συμπυκνωμένη σάλτσα δυόσμο, κέτσαπ, σάλτσα πίτσας, τσίλι και BBQ, σόγια και Γούστερ, χρώμα καραμέλας, βούκινο, αγγλικό μίνσμιτ, μάγκο τσάτνεϊ και σώς μουστάρδας.'
                )) ?></p>
                <div class="category-cta">
                    <span><?= $counts['sauces'] ?> <?= e(t('Products', 'Προϊόντα')) ?></span>
                    <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Featured Products Showcase -->
<section class="section section-white" aria-labelledby="featuredHeading">
    <div class="container">
        <div class="section-header">
            <span class="section-eyebrow"><?= e(t('Across the Range', 'Από Όλες τις Κατηγορίες')) ?></span>
            <h2 class="section-title" id="featuredHeading">
                <?= e(t('Signature Cypriot Staples', 'Κλασικές Κυπριακές Επιλογές')) ?>
            </h2>
            <p class="section-subtitle">
                <?= e(t(
                    'A selection spanning our pickles, jams, canned foods, sauces, and Cyprus table sweets.',
                    'Μια επιλογή από τουρσιά, μαρμελάδες, κονσέρβες, σάλτσες και κυπριακά γλυκά του κουταλιού.'
                )) ?>
            </p>
        </div>

        <div class="product-grid">
            <?php
            foreach (array_slice($featuredProducts, 0, 6) as $product) {
                require __DIR__ . '/../includes/product-card.php';
            }
            ?>
        </div>

        <div style="text-align:center; margin-top:3rem;">
            <a href="<?= url('/products.php') ?>" class="btn btn-primary">
                <?= e(t('View All ' . $counts['all'] . ' Products', 'Δείτε και τα ' . $counts['all'] . ' Προϊόντα')) ?> →
            </a>
        </div>
    </div>
</section>

<!-- Heritage Story & Craft Preview -->
<section class="section section-cream" aria-labelledby="heritageHeading">
    <div class="container heritage-grid">
        <div class="heritage-visual">
            <div class="heritage-image-frame">
                <picture>
                    <source srcset="<?= asset('/assets/lifestyle/cyprus-artisan-1957.webp') ?>" type="image/webp">
                    <img src="<?= asset('/assets/lifestyle/cyprus-artisan-1957.jpg') ?>"
                         alt="<?= e(t('Traditional Cypriot pickling and olive preparation', 'Παραδοσιακή προετοιμασία τουρσιών και ελιών')) ?>"
                         width="600"
                         height="450"
                         loading="lazy">
                </picture>
                <div style="font-family:var(--font-editorial); font-style:italic; font-size:0.9375rem; color:#5a4b3d; text-align:center; padding:0.75rem 1rem; background:var(--surface-card);">
                    <?= e(t('Traditional Mediterranean pickling & preserving craft · Meneou, Larnaca', 'Παραδοσιακή μεσογειακή τέχνη τουρσιών και συντήρησης · Μενεού, Λάρνακα')) ?>
                </div>
            </div>
        </div>

        <div>
            <span class="section-eyebrow"><?= e(t('Our Heritage', 'Η Ιστορία μας')) ?></span>
            <h2 class="section-title" id="heritageHeading" style="margin-bottom:1.25rem;">
                <?= e(t('Two Generations of Food Craft in Meneou', 'Δύο Γενιές Οικογενειακής Παράδοσης στο Μενεού')) ?>
            </h2>
            <p style="font-size:1.0625rem; color:var(--text-muted); line-height:1.7; margin-bottom:1.5rem;">
                <?= e(t(
                    'What started as a small family enterprise in 1957 has grown into a dedicated Cypriot food-production business in Meneou, Larnaca District — continuing a family tradition of two generations.',
                    'Ό,τι ξεκίνησε ως μικρή οικογενειακή επιχείρηση το 1957 εξελίχθηκε σε μια σύγχρονη κυπριακή μονάδα παραγωγής τροφίμων στο Μενεού Λάρνακας, συνεχίζοντας μια οικογενειακή παράδοση δύο γενεών.'
                )) ?>
            </p>

            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-dot" aria-hidden="true"></div>
                    <div class="timeline-year">1957</div>
                    <div class="timeline-title"><?= e(t('Family Beginnings in Pickling & Preserves', 'Ξεκίνημα στην Παραγωγή Τροφίμων')) ?></div>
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
                    <div class="timeline-title"><?= e(t('Serving Households & Foodservice', 'Για το Σπίτι & την Εστίαση')) ?></div>
                    <div class="timeline-desc">
                        <?= e(t($counts['all'] . ' distinct products across retail jars, cans, bottles, and catering packs.', $counts['all'] . ' προϊόντα σε βάζα λιανικής, κονσέρβες, φιάλες και συσκευασίες εστίασης.')) ?>
                    </div>
                </div>
            </div>

            <div style="margin-top:2rem;">
                <a href="<?= url('/about.php') ?>" class="btn btn-secondary">
                    <?= e(t('Read Our Story', 'Διαβάστε την Ιστορία μας')) ?> →
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Wholesale & Foodservice Banner -->
<section class="section section-white" aria-label="<?= e(t('Trade & Wholesale Enquiries', 'Χονδρική & Επαγγελματικές Συνεργασίες')) ?>">
    <div class="container">
        <div class="wholesale-banner">
            <div class="wholesale-banner-grid">
                <div>
                    <div style="font-size:0.8125rem; font-weight:700; color:var(--color-gold); text-transform:uppercase; letter-spacing:0.1em; margin-bottom:0.5rem;">
                        <?= e(t('Commercial & Foodservice Supply', 'Εμπορική & Επαγγελματική Τροφοδοσία')) ?>
                    </div>
                    <h2><?= e(t('Pack Formats for Retail Kitchens & Catering', 'Συσκευασίες για Λιανική & Εστίαση')) ?></h2>
                    <p>
                        <?= e(t(
                            'Across our five product ranges we offer retail jars and bottles (190 ml–1 kg), catering cans and jars (1.4 kg–5 kg), and bulk tins, buckets, and barrels (7 kg–20 kg on selected lines). Contact our sales team to discuss trade orders and product specifications.',
                            'Στις πέντε κατηγορίες προϊόντων μας διαθέτουμε συσκευασίες λιανικής (190 ml–1 kg), επαγγελματικά βάζα και κονσέρβες (1.4 kg–5 kg) και μεγάλους περιέκτες εστίασης (7 kg–20 kg σε επιλεγμένους κωδικούς). Επικοινωνήστε μαζί μας για εμπορικές παραγγελίες.'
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
                            <span><?= e(t('Selected Bulk Buckets & Tins (up to 20 kg)', 'Επιλεγμένοι Κουβάδες & Δοχεία (έως 20 kg)')) ?></span>
                        </div>
                        <div class="wholesale-feature-item">
                            <img src="<?= asset('/assets/icons/check.svg') ?>" class="icon-light" width="18" height="18" alt="" aria-hidden="true">
                            <span><?= e(t('Ask Us About Export & Specifications', 'Ρωτήστε μας για Εξαγωγές & Προδιαγραφές')) ?></span>
                        </div>
                    </div>

                    <div style="display:flex; flex-wrap:wrap; gap:1rem;">
                        <a href="<?= url('/wholesale.php#rfq') ?>" class="btn btn-primary">
                            <?= e(t('Wholesale & Trade Enquiry', 'Αίτημα Χονδρικής & Συνεργασίας')) ?>
                        </a>
                        <a href="<?= url('/products.php#catalogues') ?>" class="btn btn-outline-white">
                            <?= e(t('Download Catalogue PDFs', 'Κατάλογοι Προϊόντων PDF')) ?>
                        </a>
                    </div>
                </div>

                <div style="text-align:center;">
                    <picture>
                        <source srcset="<?= asset('/assets/lifestyle/cyprus-meze-table.webp') ?>" type="image/webp">
                        <img src="<?= asset('/assets/lifestyle/cyprus-meze-table.jpg') ?>"
                             alt="<?= e(t('Traditional Cypriot meze dishes on a table', 'Παραδοσιακός κυπριακός μεζές στο τραπέζι')) ?>"
                             width="480"
                             height="340"
                             style="border-radius:var(--radius-md); box-shadow:var(--shadow-md); max-height:340px; width:100%; object-fit:cover;"
                             loading="lazy">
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
            <span class="section-eyebrow"><?= e(t('Meze & Kitchen Pairings', 'Κυπριακός Μεζές & Τραπέζι')) ?></span>
            <h2 class="section-title" id="servingHeading">
                <?= e(t('Serving Ideas for the Mediterranean Table', 'Ιδέες Σερβιρίσματος στο Μεσογειακό Τραπέζι')) ?>
            </h2>
            <p class="section-subtitle">
                <?= e(t(
                    'Everyday ways to serve Morphakis pickles, olives, capers, jams, and spoon sweets.',
                    'Κλασικοί τρόποι σερβιρίσματος για τα τουρσιά, τις ελιές, το καππάρι, τις μαρμελάδες και τα γλυκά μας.'
                )) ?>
            </p>
        </div>

        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:2rem;">
            <!-- Pairing 1 -->
            <div style="background:var(--surface-card); border:1px solid var(--border-subtle); border-radius:var(--radius-md); padding:1.75rem; box-shadow:var(--shadow-sm);">
                <div class="category-icon" style="background:var(--color-crimson-light); color:var(--color-crimson);">
                    <img src="<?= asset('/assets/icons/utensils.svg') ?>" width="24" height="24" alt="" aria-hidden="true">
                </div>
                <h3 style="font-family:var(--font-heading); font-size:1.25rem; font-weight:700; margin-bottom:0.5rem;">
                    <?= e(t('Souvla, Kebabs & Tangy Pickles', 'Σούβλα, Σουβλάκια & Τουρσιά')) ?>
                </h3>
                <p style="font-size:0.9375rem; color:var(--text-muted); line-height:1.6; margin-bottom:1rem;">
                    <?= e(t(
                        'Serve crisp Pickled Gherkins, Piccalilli Pickles, Pickled Celery, and Hot Chillies alongside charcoal-grilled meats.',
                        'Συνοδεύστε τη σούβλα και τα σουβλάκια με τραγανά αγγουράκια ξυδάτα, πίκλες μουστάρδας, σέλινο και καυτερά πιπεράκια.'
                    )) ?>
                </p>
                <a href="<?= url('/recipes.php') ?>" style="font-size:0.875rem; font-weight:700; color:var(--color-crimson);">
                    <?= e(t('Explore Serving Ideas', 'Δείτε Ιδέες Σερβιρίσματος')) ?> →
                </a>
            </div>

            <!-- Pairing 2 -->
            <div style="background:var(--surface-card); border:1px solid var(--border-subtle); border-radius:var(--radius-md); padding:1.75rem; box-shadow:var(--shadow-sm);">
                <div class="category-icon" style="background:var(--color-olive-light); color:var(--color-olive-dark);">
                    <img src="<?= asset('/assets/icons/olive.svg') ?>" width="24" height="24" alt="" aria-hidden="true">
                </div>
                <h3 style="font-family:var(--font-heading); font-size:1.25rem; font-weight:700; margin-bottom:0.5rem;">
                    <?= e(t('Meze, Olives & Caper Leaves', 'Μεζές, Ελιές & Καππάρι')) ?>
                </h3>
                <p style="font-size:0.9375rem; color:var(--text-muted); line-height:1.6; margin-bottom:1rem;">
                    <?= e(t(
                        'Dress Stuffed Green Olives, Pickled Caper Leaves, and Capers (Koutrouvi) with olive oil alongside village bread and grilled halloumi.',
                        'Σερβίρετε γεμιστές ελιές, καππάρι και κουτρούβι με ελαιόλαδο, χωριάτικο ψωμί και ψητό χαλούμι.'
                    )) ?>
                </p>
                <a href="<?= url('/recipes.php') ?>" style="font-size:0.875rem; font-weight:700; color:var(--color-crimson);">
                    <?= e(t('Explore Serving Ideas', 'Δείτε Ιδέες Σερβιρίσματος')) ?> →
                </a>
            </div>

            <!-- Pairing 3 -->
            <div style="background:var(--surface-card); border:1px solid var(--border-subtle); border-radius:var(--radius-md); padding:1.75rem; box-shadow:var(--shadow-sm);">
                <div class="category-icon" style="background:#fbf2ea; color:var(--color-terracotta);">
                    <img src="<?= asset('/assets/icons/sweet.svg') ?>" width="24" height="24" alt="" aria-hidden="true">
                </div>
                <h3 style="font-family:var(--font-heading); font-size:1.25rem; font-weight:700; margin-bottom:0.5rem;">
                    <?= e(t('Spoon Sweets & Cypriot Coffee', 'Γλυκό του Κουταλιού & Καφές')) ?>
                </h3>
                <p style="font-size:0.9375rem; color:var(--text-muted); line-height:1.6; margin-bottom:1rem;">
                    <?= e(t(
                        'Serve chilled Walnuts (Karydaki) or Bitter Orange Peel Table Sweet on a small glass plate with iced water and Cypriot coffee.',
                        'Σερβίρετε δροσερό καρυδάκι ή κιτρόμηλο τυλιχτό σε γυάλινο πιατάκι, με παγωμένο νερό και κυπριακό καφέ.'
                    )) ?>
                </p>
                <a href="<?= url('/recipes.php') ?>" style="font-size:0.875rem; font-weight:700; color:var(--color-crimson);">
                    <?= e(t('Explore Table Sweets', 'Όλα τα Γλυκά Κουταλιού')) ?> →
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
