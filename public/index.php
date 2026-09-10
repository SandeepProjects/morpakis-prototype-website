<?php
/**
 * MORPHAKIS CYPRIOT FOODS — HOMEPAGE
 * Authentic Mediterranean Heritage & Fine Preserves Since 1957
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

$pageTitle = SITE_NAME . ' | ' . t('Authentic Cypriot Pickles, Olives & Preserves Since 1957', 'Αυθεντικά Κυπριακά Τουρσιά, Ελιές & Γλυκά από το 1957');
$pageDescription = t(
    'Discover authentic Cypriot flavours from Morphakis. Handcrafted traditional pickles, cracked olives, sun-cooked jams, and table sweets since 1957 in Meneou, Larnaca.',
    'Ανακαλύψτε τις αυθεντικές κυπριακές γεύσεις Μορφάκης. Παραδοσιακά τουρσιά, τσακιστές ελιές, μαρμελάδες και γλυκά του κουταλιού από το 1957 στο Μενεού Λάρνακας.'
);
$activeNav = 'home';

require_once __DIR__ . '/../includes/header.php';

$allProducts = get_products();
$featuredProducts = array_filter($allProducts, static fn($p) => !empty($p['featured']));
// Fallback if needed
if (empty($featuredProducts)) {
    $featuredProducts = array_slice($allProducts, 0, 6);
}
?>

<!-- Hero Section — Authentic 1957 Cyprus Heritage -->
<section class="hero" aria-label="<?= e(t('Welcome to Morphakis', 'Καλωσορίσατε στη Μορφάκης')) ?>">
    <div class="hero-bg" style="background-image: url('<?= asset('/assets/lifestyle/cyprus-heritage-1960.webp') ?>');"></div>
    <div class="hero-overlay"></div>
    <div class="container hero-grid">
        <!-- Hero Text Content -->
        <div class="hero-content">
            <div class="hero-heritage-stamp">
                <img src="<?= asset('/assets/icons/star.svg') ?>" width="14" height="14" alt="" aria-hidden="true">
                <span><?= e(t('Est. 1957 · Meneou, Larnaca', 'Έτος Ίδρυσης 1957 · Μενεού, Λάρνακα')) ?></span>
                <span class="stamp-dot"></span>
                <span><?= e(t('Cypriot Heritage Preserves', 'Αυθεντική Κυπριακή Παράδοση')) ?></span>
            </div>

            <h1 class="hero-title">
                <?= e(t('The True Mediterranean Taste of', 'Η Αυθεντική Μεσογειακή Γεύση της')) ?> 
                <span class="highlight"><?= e(t('Cyprus', 'Κύπρου')) ?></span>
            </h1>

            <p class="hero-lead">
                <?= e(t(
                    'For over 65 years across two family generations, Morphakis has preserved the fresh agricultural harvest of Cyprus. Handcrafted cracked green olives, spiced garden pickles, pure fruit jams, and Cyprus table sweets produced in Meneou, Larnaca District.',
                    'Για περισσότερα από 65 χρόνια και δύο οικογενειακές γενιές, η Μορφάκης διατηρεί τη φρέσκια σοδειά της Κύπρου. Παραδοσιακές τσακιστές ελιές, τραγανά τουρσιά, αγνές μαρμελάδες και παραδοσιακά γλυκά του κουταλιού στο Μενεού της επαρχίας Λάρνακας.'
                )) ?>
            </p>

            <div class="hero-actions">
                <a href="<?= url('/products.php') ?>" class="btn btn-primary">
                    <?= e(t('Explore 39 Catalogue Products', 'Όλα τα 39 Προϊόντα Καταλόγου')) ?>
                    <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="18" height="18" alt="" aria-hidden="true">
                </a>
                <a href="<?= url('/about.php') ?>" class="btn btn-outline-white">
                    <?= e(t('Our 1957 Story', 'Η Ιστορία μας από το 1957')) ?>
                </a>
            </div>

            <div class="hero-badges">
                <div class="hero-badge-item">
                    <span class="badge-icon">🏛️</span>
                    <div>
                        <strong><?= e(t('65+ Years Family Legacy', '65+ Χρόνια Παράδοσης')) ?></strong>
                        <span><?= e(t('Founded 1957 in Larnaca', 'Από το 1957 στη Λάρνακα')) ?></span>
                    </div>
                </div>
                <div class="hero-badge-item">
                    <span class="badge-icon">📍</span>
                    <div>
                        <strong><?= e(t('Meneou Farm Sourcing', 'Σοδειά Μενεού Λάρνακας')) ?></strong>
                        <span><?= e(t('Fresh Local Harvest', 'Επιλεγμένη Ντόπια Παραγωγή')) ?></span>
                    </div>
                </div>
                <div class="hero-badge-item">
                    <span class="badge-icon">🏺</span>
                    <div>
                        <strong><?= e(t('39 Authoritative Recipes', '39 Αυθεντικές Συνταγές')) ?></strong>
                        <span><?= e(t('Small 250–300kg Batches', 'Μικρές Παρτίδες 250–300kg')) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hero Showcase: Composition Card -->
        <div class="hero-showcase">
            <div class="hero-showcase-composition">
                <!-- 1957 Archival Snapshot -->
                <div class="hero-archival-card" title="1957 Meneou Historical Archive">
                    <img src="<?= asset('/assets/lifestyle/cyprus-artisan-1957.webp') ?>" alt="Artisan pickling in Cyprus 1957" width="180" height="120">
                    <div class="hero-archival-caption">Meneou, Larnaca · 1957</div>
                </div>

                <!-- Featured Real Product Card -->
                <div class="hero-card-featured">
                    <img src="<?= asset('/assets/brand/cypriot-product-seal.png') ?>" 
                         alt="Cyprus Authentic Product" 
                         class="hero-seal-badge"
                         width="80"
                         height="80">
                    
                    <div class="hero-product-stage">
                        <picture>
                            <source srcset="<?= asset('/assets/products/pimento-stuffed-olives.webp') ?>" type="image/webp">
                            <img src="<?= asset('/assets/products/pimento-stuffed-olives.webp') ?>" 
                                 alt="Morphakis Stuffed Green Olives with Pimento" 
                                 class="hero-main-jar"
                                 width="230" 
                                 height="270">
                        </picture>
                    </div>

                    <div class="hero-product-info">
                        <div class="hero-recipe-tag">
                            <?= e(t('Traditional Recipe · Natural Brine', 'Παραδοσιακή Συνταγή · Φυσική Άλμη')) ?>
                        </div>
                        <h2 class="hero-product-title">
                            <?= e(t('Stuffed Green Olives with Pimento', 'Ελιές Πράσινες Γεμιστές με Πιπεριά')) ?>
                        </h2>
                        <p class="hero-product-desc">
                            <?= e(t('Firm, hand-selected cracked green olives stuffed with sweet red pimento pepper in natural sea salt brine.', 'Εκλεκτές πράσινες ελιές γεμιστές με γλυκιά κόκκινη πιπεριά σε φυσική θαλασσινή άλμη.')) ?>
                        </p>
                        <a href="<?= url('/product.php?slug=pimento-stuffed-olives') ?>" class="btn btn-secondary btn-sm" style="width:100%;">
                            <?= e(t('View Catalogue Details', 'Λεπτομέρειες Προϊόντος')) ?> →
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
            <span class="section-eyebrow"><?= e(t('The Morphakis Range', 'Η Συλλογή Μορφάκη')) ?></span>
            <h2 class="section-title" id="catHeading">
                <?= e(t('Five Pillars of Cypriot Food Heritage', 'Πέντε Πυλώνες Κυπριακής Γαστρονομίας')) ?>
            </h2>
            <p class="section-subtitle">
                <?= e(t(
                    'From crispy farm-fresh pickled vegetables to rich, sun-cooked whole-fruit table sweets, explore our five authoritative catalogue categories.',
                    'Από τραγανά τουρσιά ημέρας μέχρι παραδοσιακά γλυκά κουταλιού, ανακαλύψτε τις πέντε επίσημες κατηγορίες του καταλόγου μας.'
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
                <p><?= e(t('Traditional gherkins, piccalilli, cracked green olives, hot peppers, caper leaves, and pickled beetroot.', 'Τραγανά αγγουράκια, πίκλες μουστάρδας, τσακιστές ελιές, καυτερές πιπεριές, καππαρόφυλλα και παντζάρια.')) ?></p>
                <div class="category-cta">
                    <span>13 <?= e(t('Products', 'Προϊόντα')) ?></span>
                    <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                </div>
            </a>

            <!-- Category 2: Jams -->
            <a href="<?= url('/products.php?category=jams') ?>" class="category-card cat-jams">
                <div class="category-icon">
                    <img src="<?= asset('/assets/icons/jar.svg') ?>" width="28" height="28" alt="" aria-hidden="true">
                </div>
                <h3><?= e(t('Jams & Marmalades', 'Μαρμελάδες')) ?></h3>
                <p><?= e(t('Cooked in 250–300kg micro-batches to preserve fresh fruit aromas. Bitter orange, fig, strawberry, apricot, and bake-stable jams.', 'Μαγειρεμένες σε μικρές παρτίδες 250–300kg. Νεράντζι, σύκο, φράουλα, βερίκοκο και μαρμελάδες φούρνου.')) ?></p>
                <div class="category-cta">
                    <span>6 <?= e(t('Products', 'Προϊόντα')) ?></span>
                    <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                </div>
            </a>

            <!-- Category 3: Table Sweets -->
            <a href="<?= url('/products.php?category=sweets') ?>" class="category-card cat-sweets">
                <div class="category-icon">
                    <img src="<?= asset('/assets/icons/sweet.svg') ?>" width="28" height="28" alt="" aria-hidden="true">
                </div>
                <h3><?= e(t('Cyprus Table Sweets', 'Γλυκά Κουταλιού')) ?></h3>
                <p><?= e(t('Traditional "kerastika" served with cold water and Cypriot coffee. Whole green walnuts, bitter orange rolls, bergamot, and watermelon.', 'Παραδοσιακά κεραστικά που συνοδεύουν τον κυπριακό καφέ. Καρυδάκι, νεραντζάκι, περγαμόντο και καρπούζι.')) ?></p>
                <div class="category-cta">
                    <span>6 <?= e(t('Products', 'Προϊόντα')) ?></span>
                    <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                </div>
            </a>

            <!-- Category 4: Canned Foods -->
            <a href="<?= url('/products.php?category=canned') ?>" class="category-card cat-canned">
                <div class="category-icon">
                    <img src="<?= asset('/assets/icons/can.svg') ?>" width="28" height="28" alt="" aria-hidden="true">
                </div>
                <h3><?= e(t('Canned Foods', 'Κονσέρβες')) ?></h3>
                <p><?= e(t('Tender vine leaves in natural brine for dolmades/koupepia, baked beans in rich tomato sauce, processed peas, and chickpeas.', 'Τρυφερά αμπελόφυλλα για κουπέπια, baked beans σε σάλτσα τομάτας, μπιζέλι και ρεβίθια.')) ?></p>
                <div class="category-cta">
                    <span>5 <?= e(t('Products', 'Προϊόντα')) ?></span>
                    <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                </div>
            </a>

            <!-- Category 5: Sauces & Condiments -->
            <a href="<?= url('/products.php?category=sauces') ?>" class="category-card cat-sauces">
                <div class="category-icon">
                    <img src="<?= asset('/assets/icons/sauce.svg') ?>" width="28" height="28" alt="" aria-hidden="true">
                </div>
                <h3><?= e(t('Sauces & Condiments', 'Σάλτσες & Καρυκεύματα')) ?></h3>
                <p><?= e(t('Pure sesame tahini, Mild and English mustard, rich ketchup, smooth mayonnaise, red vinegar, and lemon dressing.', 'Αγνό ταχίνι, μουστάρδες Mild & English, κέτσαπ, μαγιονέζα, κόκκινο ξύδι και χυμός λεμονιού.')) ?></p>
                <div class="category-cta">
                    <span>9 <?= e(t('Products', 'Προϊόντα')) ?></span>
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
            <span class="section-eyebrow"><?= e(t('Catalogue Favourites', 'Επιλεγμένα Προϊόντα')) ?></span>
            <h2 class="section-title" id="featuredHeading">
                <?= e(t('Signature Cypriot Staples', 'Κλασικές Κυπριακές Επιλογές')) ?>
            </h2>
            <p class="section-subtitle">
                <?= e(t(
                    'Extracted directly from the official Morphakis product catalogues. Each item represents authentic recipes refined across two generations.',
                    'Απευθείας από τους επίσημους καταλόγους της Μορφάκης. Προϊόντα φτιαγμένα με συνταγές δύο γενεών.'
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
                <?= e(t('View All 39 Catalogue Products', 'Δείτε και τα 39 Προϊόντα Καταλόγου')) ?> →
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
                    <img src="<?= asset('/assets/lifestyle/cyprus-artisan-1957.webp') ?>" 
                         alt="Historic 1957 artisan preparing olives in Larnaca Cyprus" 
                         width="600" 
                         height="450" 
                         loading="lazy">
                </picture>
                <div style="font-family:var(--font-editorial); font-style:italic; font-size:0.875rem; color:#786959; text-align:center; margin-top:0.75rem;">
                    <?= e(t('Archival Record: Traditional olive cracking & pickling craft in Larnaca District, Cyprus (1957)', 'Ιστορικό Αρχείο: Παραδοσιακή παρασκευή τσακιστών ελιών & τουρσιών στην επαρχία Λάρνακας (1957)')) ?>
                </div>
            </div>
            <div class="heritage-seal-float">
                <img src="<?= asset('/assets/brand/cypriot-product-seal.png') ?>" alt="Seal" width="50" height="50">
                <div class="heritage-seal-text">
                    <strong><?= e(t('Authentic Cyprus Product', 'Αυθεντικό Κυπριακό Προϊόν')) ?></strong>
                    <span><?= e(t('Produced in Meneou, Larnaca', 'Παραγωγή στο Μενεού, Λάρνακα')) ?></span>
                </div>
            </div>
        </div>

        <div>
            <span class="section-eyebrow"><?= e(t('Our Heritage', 'Η Ιστορία μας')) ?></span>
            <h2 class="section-title" id="heritageHeading" style="margin-bottom:1.25rem;">
                <?= e(t('Two Generations of Preservation Craft', 'Δύο Γενιές Παράδοσης στη Συντήρηση')) ?>
            </h2>
            <p style="font-size:1.0625rem; color:var(--text-muted); line-height:1.7; margin-bottom:1.5rem;">
                <?= e(t(
                    'Our journey in food production, pickling and fine preserves began in 1957. Located in the fertile agricultural plains of Meneou in the Larnaca district, Morphakis has been family-owned and operated for over 65 years.',
                    'Το ταξίδι μας στην παραγωγή τροφίμων, τα τουρσιά και τις παραδοσιακές κονσέρβες ξεκίνησε το 1957. Στην καρδιά της αγροτικής περιοχής του Μενεού στην επαρχία Λάρνακας, η εταιρεία Μορφάκης παραμένει οικογενειακή επιχείρηση για περισσότερα από 65 χρόνια.'
                )) ?>
            </p>

            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-year">1957</div>
                    <div class="timeline-title"><?= e(t('Artisanal Preserving Origins', 'Οι Πρώτες Ύλες & τα Τουρσιά')) ?></div>
                    <div class="timeline-desc">
                        <?= e(t('First family recipes for piccalilli mustard pickles, brined green olives and traditional fruit preserves.', 'Οι πρώτες οικογενειακές συνταγές για πίκλες μουστάρδας, τσακιστές ελιές και γλυκά.')) ?>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-year">1977</div>
                    <div class="timeline-title"><?= e(t('Corporate Registration (HE 9720)', 'Επίσημη Σύσταση Εταιρείας (HE 9720)')) ?></div>
                    <div class="timeline-desc">
                        <?= e(t('Formal incorporation of Charalampos Morphakis Limited on 13 July 1977, expanding facility capacity in Meneou.', 'Σύσταση της Charalampos Morphakis Limited στις 13 Ιουλίου 1977 και επέκταση εγκαταστάσεων.')) ?>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-year"><?= e(t('Today', 'Σήμερα')) ?></div>
                    <div class="timeline-title"><?= e(t('Modern Standards, Authentic Taste', 'Σύγχρονα Πρότυπα, Αυθεντική Γεύση')) ?></div>
                    <div class="timeline-desc">
                        <?= e(t('Supplying major Cypriot retail supermarkets, horeca foodservice providers, and international export partners.', 'Προμηθευτής των μεγαλύτερων υπεραγορών, χώρων εστίασης και διεθνών συνεργατών εξαγωγής.')) ?>
                    </div>
                </div>
            </div>

            <div style="margin-top:2rem;">
                <a href="<?= url('/about.php') ?>" class="btn btn-secondary">
                    <?= e(t('Read Our Full Story', 'Διαβάστε την Πλήρη Ιστορία μας')) ?> →
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Wholesale & Foodservice Banner -->
<section class="section section-white" aria-label="<?= e(t('Trade & Wholesale Services', 'Υπηρεσίες Χονδρικής & Εστίασης')) ?>">
    <div class="container">
        <div class="wholesale-banner">
            <div class="wholesale-banner-grid">
                <div>
                    <div style="font-size:0.8125rem; font-weight:700; color:var(--color-gold); text-transform:uppercase; letter-spacing:0.1em; margin-bottom:0.5rem;">
                        <?= e(t('Commercial & Foodservice Solutions', 'Εμπορικές Λύσεις & Χονδρική')) ?>
                    </div>
                    <h2><?= e(t('Trusted Partner for Retail, Catering & Export', 'Αξιόπιστος Συνεργάτης Λιανικής, Horeca & Εξαγωγών')) ?></h2>
                    <p>
                        <?= e(t(
                            'We supply retail jars for supermarket shelves, 2.5kg–4kg catering tins for traditional tavernas and kebab shops, up to 10kg–20kg heavy catering buckets for industrial bakeries and confectioners.',
                            'Προμηθεύουμε βάζα λιανικής για υπεραγορές, δοχεία 2.5kg–4kg για ταβέρνες και σουβλατζίδικα, έως και επαγγελματικούς κουβάδες 10kg–20kg για αρτοποιεία και ζαχαροπλαστεία.'
                        )) ?>
                    </p>

                    <div class="wholesale-features">
                        <div class="wholesale-feature-item">
                            <img src="<?= asset('/assets/icons/check.svg') ?>" width="18" height="18" alt="" aria-hidden="true" style="color:var(--color-gold);">
                            <span><?= e(t('Retail Glass Jars (200g–1kg)', 'Βάζα Λιανικής (200g–1kg)')) ?></span>
                        </div>
                        <div class="wholesale-feature-item">
                            <img src="<?= asset('/assets/icons/check.svg') ?>" width="18" height="18" alt="" aria-hidden="true" style="color:var(--color-gold);">
                            <span><?= e(t('Catering Tins (2kg–4.5kg)', 'Δοχεία Εστίασης (2kg–4.5kg)')) ?></span>
                        </div>
                        <div class="wholesale-feature-item">
                            <img src="<?= asset('/assets/icons/check.svg') ?>" width="18" height="18" alt="" aria-hidden="true" style="color:var(--color-gold);">
                            <span><?= e(t('Industrial Buckets (10kg–20kg)', 'Βιομηχανικοί Κουβάδες (10kg–20kg)')) ?></span>
                        </div>
                        <div class="wholesale-feature-item">
                            <img src="<?= asset('/assets/icons/check.svg') ?>" width="18" height="18" alt="" aria-hidden="true" style="color:var(--color-gold);">
                            <span><?= e(t('Private Label & International Export', 'Private Label & Διεθνείς Εξαγωγές')) ?></span>
                        </div>
                    </div>

                    <div style="display:flex; flex-wrap:wrap; gap:1rem;">
                        <a href="<?= url('/wholesale.php') ?>" class="btn btn-primary">
                            <?= e(t('Request Wholesale Price List', 'Ζήτηση Τιμοκαταλόγου Χονδρικής')) ?>
                        </a>
                        <a href="<?= url('/contact.php') ?>" class="btn btn-outline-white">
                            <?= e(t('Speak with Sales Team', 'Επικοινωνία με Πωλήσεις')) ?>
                        </a>
                    </div>
                </div>

                <div style="text-align:center;">
                    <picture>
                        <source srcset="<?= asset('/assets/lifestyle/cyprus-meze-table.webp') ?>" type="image/webp">
                        <img src="<?= asset('/assets/lifestyle/cyprus-meze-table.webp') ?>" 
                             alt="Traditional Cypriot meze feast overlooking olive groves" 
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
            <span class="section-eyebrow"><?= e(t('Authentic Meze & Kitchen Pairings', 'Κυπριακός Μεζές & Γεύσεις')) ?></span>
            <h2 class="section-title" id="servingHeading">
                <?= e(t('Serving the Mediterranean Table', 'Στο Μεσογειακό Τραπέζι')) ?>
            </h2>
            <p class="section-subtitle">
                <?= e(t(
                    'Traditional serving notes extracted directly from our product catalogue packaging.',
                    'Παραδοσιακές προτάσεις σερβιρίσματος κατευθείαν από τις οδηγίες των καταλόγων μας.'
                )) ?>
            </p>
        </div>

        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:2rem;">
            <!-- Pairing 1 -->
            <div style="background:var(--surface-card); border:1px solid var(--border-subtle); border-radius:var(--radius-md); padding:1.75rem; box-shadow:var(--shadow-sm);">
                <div style="font-size:1.75rem; margin-bottom:0.75rem;">🍢</div>
                <h3 style="font-family:var(--font-heading); font-size:1.25rem; font-weight:700; margin-bottom:0.5rem;">
                    <?= e(t('The Traditional Cyprus Souvla', 'Η Κλασική Κυπριακή Σούβλα')) ?>
                </h3>
                <p style="font-size:0.9375rem; color:var(--text-muted); line-height:1.6; margin-bottom:1rem;">
                    <?= e(t(
                        'Serve crisp Pickled Gherkins and Piccalilli Pickles alongside charcoal-grilled meats and kebabs for the essential tangy contrast.',
                        'Συνοδεύστε τη σούβλα και τα σουβλάκια με τραγανά ξυδάτα αγγουράκια και πίκλες μουστάρδας για την απαραίτητη όξινη ισορροπία.'
                    )) ?>
                </p>
                <a href="<?= url('/recipes.php') ?>" style="font-size:0.875rem; font-weight:700; color:var(--color-crimson);">
                    <?= e(t('Explore Meze Ideas', 'Περισσότερα για τον Μεζέ')) ?> →
                </a>
            </div>

            <!-- Pairing 2 -->
            <div style="background:var(--surface-card); border:1px solid var(--border-subtle); border-radius:var(--radius-md); padding:1.75rem; box-shadow:var(--shadow-sm);">
                <div style="font-size:1.75rem; margin-bottom:0.75rem;">🫒</div>
                <h3 style="font-family:var(--font-heading); font-size:1.25rem; font-weight:700; margin-bottom:0.5rem;">
                    <?= e(t('Village Meze & Halloumi', 'Χωριάτικος Μεζές & Χαλούμι')) ?>
                </h3>
                <p style="font-size:0.9375rem; color:var(--text-muted); line-height:1.6; margin-bottom:1rem;">
                    <?= e(t(
                        'Cracked Green Olives tossed with freshly toasted coriander seeds, garlic, and wild caper leaves alongside warm grilled halloumi.',
                        'Τσακιστές πράσινες ελιές με κοπανισμένο κόλιανδρο, σκόρδο και καππαρόφυλλα δίπλα σε ζεστό ψητό χαλούμι.'
                    )) ?>
                </p>
                <a href="<?= url('/recipes.php') ?>" style="font-size:0.875rem; font-weight:700; color:var(--color-crimson);">
                    <?= e(t('Explore Meze Ideas', 'Περισσότερα για τον Μεζέ')) ?> →
                </a>
            </div>

            <!-- Pairing 3 -->
            <div style="background:var(--surface-card); border:1px solid var(--border-subtle); border-radius:var(--radius-md); padding:1.75rem; box-shadow:var(--shadow-sm);">
                <div style="font-size:1.75rem; margin-bottom:0.75rem;">☕</div>
                <h3 style="font-family:var(--font-heading); font-size:1.25rem; font-weight:700; margin-bottom:0.5rem;">
                    <?= e(t('The Afternoon "Kerastiko"', 'Το Απογευματινό Κέρασμα')) ?>
                </h3>
                <p style="font-size:0.9375rem; color:var(--text-muted); line-height:1.6; margin-bottom:1rem;">
                    <?= e(t(
                        'Crisp whole Walnut Sweet (Karidaki) or aromatic Bitter Orange Roll (Nerantzi) served on a small glass plate with ice-cold water and Greek coffee.',
                        'Τραγανό καρυδάκι ή αρωματικό νεραντζάκι σε γυάλινο πιατάκι, σερβιρισμένο με παγωμένο νερό και κυπριακό καφέ.'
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
