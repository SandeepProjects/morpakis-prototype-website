<?php
/**
 * MORPHAKIS CYPRIOT FOODS — SERVING IDEAS & CULINARY PAIRINGS
 * Authentic Mediterranean meze culture derived from catalogue usage copy
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

$pageTitle = t('Culinary Serving Ideas & Authentic Meze', 'Ιδέες Σερβιρίσματος & Κυπριακός Μεζές') . ' | ' . SITE_NAME;
$pageDescription = t(
    'Explore authentic Cypriot serving traditions: pairing pickled gherkins with souvla, cracked olives with coriander, and walnut table sweets with afternoon coffee.',
    'Ανακαλύψτε παραδοσιακές κυπριακές προτάσεις σερβιρίσματος: τουρσιά με σούβλα, τσακιστές ελιές με κόλιανδρο και γλυκό καρυδάκι με κυπριακό καφέ.'
);
$activeNav = 'recipes';

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Header -->
<div class="section section-cream" style="padding-top:clamp(3rem, 6vw, 5rem); padding-bottom:2.5rem; border-bottom:1px solid var(--border-subtle);">
    <div class="container" style="max-width:900px; text-align:center;">
        <span class="section-eyebrow"><?= e(t('Mediterranean Culinary Traditions', 'Μεσογειακές Γαστρονομικές Παραδόσεις')) ?></span>
        <h1 style="font-family:var(--font-heading); font-size:clamp(2.25rem, 4.5vw, 3.5rem); font-weight:800; line-height:1.15; margin-bottom:1rem;">
            <?= e(t('Authentic Cypriot Serving Inspiration', 'Αυθεντικές Προτάσεις Σερβιρίσματος')) ?>
        </h1>
        <p style="font-size:1.125rem; color:var(--text-muted); line-height:1.7;">
            <?= e(t(
                'In Cyprus, preserving food is more than a technique—it is the foundation of the generous meze table. Explore traditional serving recommendations straight from our catalogue archives.',
                'Στην Κύπρο, η συντήρηση τροφίμων αποτελεί τη βάση του πλούσιου μεζέ. Δείτε παραδοσιακές προτάσεις σερβιρίσματος αντλημένες από τις οδηγίες των καταλόγων μας.'
            )) ?>
        </p>
    </div>
</div>

<!-- Recipes & Pairings Grid -->
<section class="section section-white">
    <div class="container" style="max-width:1100px;">
        <div style="display:flex; flex-direction:column; gap:4rem;">
            <!-- Pairing 1: Souvla & Pickles -->
            <div style="display:grid; grid-template-columns:1.1fr 0.9fr; gap:3rem; align-items:center;">
                <div>
                    <div style="font-size:0.8125rem; font-weight:700; color:var(--color-crimson); text-transform:uppercase; letter-spacing:0.05em; margin-bottom:0.5rem;">
                        🍢 <?= e(t('The Sunday Celebration', 'Το Κυριακάτικο Τραπέζι')) ?>
                    </div>
                    <h2 style="font-family:var(--font-heading); font-size:clamp(1.75rem, 2.5vw, 2.25rem); font-weight:700; margin-bottom:1rem;">
                        <?= e(t('Charcoal Grilled Souvla & Tangy Pickles', 'Κυπριακή Σούβλα & Τραγανά Τουρσιά')) ?>
                    </h2>
                    <p style="font-size:1rem; color:var(--text-muted); line-height:1.7; margin-bottom:1.25rem;">
                        <?= e(t(
                            'The rich, savory fats of charcoal-roasted pork or lamb souvla require the crisp, acidic bite of traditional pickles. Morphakis Pickled Gherkins are spiced with fragrant dill, while our Piccalilli pickles feature a family mustard recipe specially balanced toward tartness rather than sweetness.',
                            'Τα ψημένα στα κάρβουνα κρέατα αναδεικνύονται ιδανικά δίπλα στην όξινη, τραγανή γεύση των τουρσιών. Τα αγγουράκια Μορφάκη με άνηθο και οι πίκλες μουστάρδας ισορροπούν απόλυτα τη λιπαρότητα του κρέατος.'
                        )) ?>
                    </p>
                    <div style="background:var(--bg-cream-soft); border-left:4px solid var(--color-crimson); padding:1rem; margin-bottom:1.5rem; border-radius:0 var(--radius-sm) var(--radius-sm) 0;">
                        <strong style="font-size:0.875rem; color:var(--text-main); display:block; margin-bottom:0.25rem;">
                            <?= e(t('Featured Catalogue Products:', 'Προϊόντα Καταλόγου:')) ?>
                        </strong>
                        <div style="display:flex; flex-wrap:wrap; gap:0.5rem;">
                            <a href="<?= url('/product.php?slug=pickled-gherkins') ?>" class="size-tag" style="background:#fff;">
                                🥒 Pickled Gherkins (550g–4Kg)
                            </a>
                            <a href="<?= url('/product.php?slug=piccalilli-pickles') ?>" class="size-tag" style="background:#fff;">
                                🟡 Piccalilli Pickles (350g–10Kg)
                            </a>
                            <a href="<?= url('/product.php?slug=pickled-peppers-hot') ?>" class="size-tag" style="background:#fff;">
                                🌶️ Hot Pickled Peppers (500g–4Kg)
                            </a>
                        </div>
                    </div>
                </div>

                <div>
                    <picture>
                        <source srcset="<?= asset('/assets/lifestyle/hero-olives-meze.webp') ?>" type="image/webp">
                        <img src="<?= asset('/assets/lifestyle/hero-olives-meze.webp') ?>" 
                             alt="Traditional Cypriot meze table" 
                             style="border-radius:var(--radius-lg); box-shadow:var(--shadow-md); width:100%; height:auto;"
                             loading="lazy">
                    </picture>
                </div>
            </div>

            <!-- Pairing 2: Village Meze Platter -->
            <div style="display:grid; grid-template-columns:0.9fr 1.1fr; gap:3rem; align-items:center;">
                <div>
                    <picture>
                        <source srcset="<?= asset('/assets/lifestyle/lifestyle-peppers-herbs.webp') ?>" type="image/webp">
                        <img src="<?= asset('/assets/lifestyle/lifestyle-peppers-herbs.webp') ?>" 
                             alt="Green cracked olives and wild capers" 
                             style="border-radius:var(--radius-lg); box-shadow:var(--shadow-md); width:100%; height:auto;"
                             loading="lazy">
                    </picture>
                </div>

                <div>
                    <div style="font-size:0.8125rem; font-weight:700; color:var(--color-olive-dark); text-transform:uppercase; letter-spacing:0.05em; margin-bottom:0.5rem;">
                        🫒 <?= e(t('The Authentic Meze Starter', 'Η Αρχή του Μεζέ')) ?>
                    </div>
                    <h2 style="font-family:var(--font-heading); font-size:clamp(1.75rem, 2.5vw, 2.25rem); font-weight:700; margin-bottom:1rem;">
                        <?= e(t('Cracked Olives with Coriander & Caper Leaves', 'Τσακιστές Ελιές με Κόλιανδρο & Καππαρόφυλλα')) ?>
                    </h2>
                    <p style="font-size:1rem; color:var(--text-muted); line-height:1.7; margin-bottom:1.25rem;">
                        <?= e(t(
                            'No tavern table in Cyprus is complete without green cracked olives ("elies tsakistes"). Pour them into a bowl, drizzle with robust extra virgin olive oil, sprinkle with crushed toasted coriander seeds, and scatter wild pickled caper leaves and sliced garlic over top.',
                            'Κανένα κυπριακό τραπέζι δεν νοείται χωρίς πράσινες τσακιστές ελιές. Περιχύστε τις με έξτρα παρθένο ελαιόλαδο, πασπαλίστε με κοπανισμένο κόλιανδρο και προσθέστε άγρια καππαρόφυλλα και φρέσκο σκόρδο.'
                        )) ?>
                    </p>
                    <div style="background:var(--bg-cream-soft); border-left:4px solid var(--color-olive); padding:1rem; margin-bottom:1.5rem; border-radius:0 var(--radius-sm) var(--radius-sm) 0;">
                        <strong style="font-size:0.875rem; color:var(--text-main); display:block; margin-bottom:0.25rem;">
                            <?= e(t('Featured Catalogue Products:', 'Προϊόντα Καταλόγου:')) ?>
                        </strong>
                        <div style="display:flex; flex-wrap:wrap; gap:0.5rem;">
                            <a href="<?= url('/product.php?slug=green-cracked-olives') ?>" class="size-tag" style="background:#fff;">
                                🫒 Green Cracked Olives (850g–13Kg)
                            </a>
                            <a href="<?= url('/product.php?slug=caper-leaves-brine') ?>" class="size-tag" style="background:#fff;">
                                🌿 Caper Leaves in Brine (350g–4Kg)
                            </a>
                            <a href="<?= url('/product.php?slug=crushed-capers-brine') ?>" class="size-tag" style="background:#fff;">
                                🌱 Crushed Capers in Brine (350g–4Kg)
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pairing 3: Traditional Table Sweets & Coffee -->
            <div style="display:grid; grid-template-columns:1.1fr 0.9fr; gap:3rem; align-items:center;">
                <div>
                    <div style="font-size:0.8125rem; font-weight:700; color:var(--color-terracotta); text-transform:uppercase; letter-spacing:0.05em; margin-bottom:0.5rem;">
                        ☕ <?= e(t('The Hospitality Ritual', 'Το Κέρασμα της Φιλοξενίας')) ?>
                    </div>
                    <h2 style="font-family:var(--font-heading); font-size:clamp(1.75rem, 2.5vw, 2.25rem); font-weight:700; margin-bottom:1rem;">
                        <?= e(t('The Afternoon "Spoon Sweet" & Greek Coffee', 'Το Γλυκό του Κουταλιού & Κυπριακός Καφές')) ?>
                    </h2>
                    <p style="font-size:1rem; color:var(--text-muted); line-height:1.7; margin-bottom:1.25rem;">
                        <?= e(t(
                            'When guests arrive at a Cypriot home, hospitality dictates a traditional "glyko tou koutaliou" served on a decorative glass saucer with an intricate silver spoon, alongside a tall glass of icy spring water and freshly brewed Cypriot coffee.',
                            'Η παραδοσιακή κυπριακή φιλοξενία προσφέρει πάντα ένα γλυκό του κουταλιού σε κρυστάλλινο πιατάκι με το κουταλάκι του, συνοδευόμενο από δροσερό νερό και μυρωδάτο κυπριακό καφέ.'
                        )) ?>
                    </p>
                    <div style="background:var(--bg-cream-soft); border-left:4px solid var(--color-terracotta); padding:1rem; margin-bottom:1.5rem; border-radius:0 var(--radius-sm) var(--radius-sm) 0;">
                        <strong style="font-size:0.875rem; color:var(--text-main); display:block; margin-bottom:0.25rem;">
                            <?= e(t('Featured Catalogue Products:', 'Προϊόντα Καταλόγου:')) ?>
                        </strong>
                        <div style="display:flex; flex-wrap:wrap; gap:0.5rem;">
                            <a href="<?= url('/product.php?slug=walnut-table-sweet') ?>" class="size-tag" style="background:#fff;">
                                🌰 Walnut Sweet / Karidaki (450g–5Kg)
                            </a>
                            <a href="<?= url('/product.php?slug=bitter-orange-roll-sweet') ?>" class="size-tag" style="background:#fff;">
                                🍊 Bitter Orange Roll / Nerantzi (450g–5Kg)
                            </a>
                            <a href="<?= url('/product.php?slug=bergamot-table-sweet') ?>" class="size-tag" style="background:#fff;">
                                🍋 Bergamot Sweet (450g–5Kg)
                            </a>
                        </div>
                    </div>
                </div>

                <div>
                    <picture>
                        <source srcset="<?= asset('/assets/lifestyle/lifestyle-table-sweets.webp') ?>" type="image/webp">
                        <img src="<?= asset('/assets/lifestyle/lifestyle-table-sweets.webp') ?>" 
                             alt="Traditional Cypriot table sweets" 
                             style="border-radius:var(--radius-lg); box-shadow:var(--shadow-md); width:100%; height:auto;"
                             loading="lazy">
                    </picture>
                </div>
            </div>

            <!-- Pairing 4: Breakfast & Halloumi -->
            <div style="display:grid; grid-template-columns:0.9fr 1.1fr; gap:3rem; align-items:center;">
                <div>
                    <picture>
                        <source srcset="<?= asset('/assets/lifestyle/lifestyle-jams-strawberries.webp') ?>" type="image/webp">
                        <img src="<?= asset('/assets/lifestyle/lifestyle-jams-strawberries.webp') ?>" 
                             alt="Fresh fruit jams" 
                             style="border-radius:var(--radius-lg); box-shadow:var(--shadow-md); width:100%; height:auto;"
                             loading="lazy">
                    </picture>
                </div>

                <div>
                    <div style="font-size:0.8125rem; font-weight:700; color:var(--color-berry); text-transform:uppercase; letter-spacing:0.05em; margin-bottom:0.5rem;">
                        🥖 <?= e(t('Island Breakfast', 'Κυπριακό Πρόγευμα')) ?>
                    </div>
                    <h2 style="font-family:var(--font-heading); font-size:clamp(1.75rem, 2.5vw, 2.25rem); font-weight:700; margin-bottom:1rem;">
                        <?= e(t('Bitter Orange Marmalade on Crusty Bread', 'Μαρμελάδα Νεράντζι σε Χωριάτικο Ψωμί')) ?>
                    </h2>
                    <p style="font-size:1rem; color:var(--text-muted); line-height:1.7; margin-bottom:1.25rem;">
                        <?= e(t(
                            'The tart and aromatic peel of Seville bitter oranges creates the quintessential Mediterranean breakfast marmalade. Spread over toasted sourdough with fresh unsalted anari cheese or alongside grilled halloumi for an unforgettable sweet-savory pairing.',
                            'Η αρωματική φλούδα του νεραντζιού δίνει τη χαρακτηριστική γλυκόπικρη γεύση που ταιριάζει απόλυτα σε φρυγανισμένο χωριάτικο ψωμί με φρέσκια ανάλατη αναρή ή δίπλα σε ζεστό χαλούμι.'
                        )) ?>
                    </p>
                    <div style="background:var(--bg-cream-soft); border-left:4px solid var(--color-berry); padding:1rem; margin-bottom:1.5rem; border-radius:0 var(--radius-sm) var(--radius-sm) 0;">
                        <strong style="font-size:0.875rem; color:var(--text-main); display:block; margin-bottom:0.25rem;">
                            <?= e(t('Featured Catalogue Products:', 'Προϊόντα Καταλόγου:')) ?>
                        </strong>
                        <div style="display:flex; flex-wrap:wrap; gap:0.5rem;">
                            <a href="<?= url('/product.php?slug=bitter-orange-marmalade') ?>" class="size-tag" style="background:#fff;">
                                🍊 Bitter Orange Marmalade (350g–20Kg)
                            </a>
                            <a href="<?= url('/product.php?slug=fig-jam') ?>" class="size-tag" style="background:#fff;">
                                🫒 Fig Jam (350g–20Kg)
                            </a>
                            <a href="<?= url('/product.php?slug=strawberry-jam') ?>" class="size-tag" style="background:#fff;">
                                🍓 Strawberry Jam (350g–20Kg)
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
