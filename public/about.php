<?php
/**
 * MORPHAKIS CYPRIOT FOODS — OUR STORY / ABOUT
 * Authentic 1957 heritage and company history
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

$pageTitle = t('Our Story Since 1957', 'Η Ιστορία μας από το 1957') . ' | ' . SITE_NAME;
$pageDescription = t(
    'Learn about Charalampos Morphakis Limited: over 65 years of traditional Cypriot food pickling, olive processing, and preserves craft in Meneou, Larnaca.',
    'Μάθετε για την εταιρεία Χαράλαμπος Μορφάκης Λτδ: πάνω από 65 χρόνια κυπριακής παράδοσης στα τουρσιά, τις ελιές και τις μαρμελάδες στο Μενεού Λάρνακας.'
);
$activeNav = 'about';

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Hero Header -->
<div class="section section-cream" style="padding-top:clamp(3rem, 6vw, 5rem); padding-bottom:2.5rem; border-bottom:1px solid var(--border-subtle);">
    <div class="container" style="max-width:900px; text-align:center;">
        <span class="section-eyebrow"><?= e(t('Family Heritage & Craft', 'Οικογενειακή Παράδοση & Τέχνη')) ?></span>
        <h1 style="font-family:var(--font-heading); font-size:clamp(2.25rem, 4.5vw, 3.5rem); font-weight:800; line-height:1.15; margin-bottom:1rem;">
            <?= e(t('Crafting Authentic Cypriot Flavours Since 1957', 'Παρασκευάζοντας Αυθεντικές Κυπριακές Γεύσεις από το 1957')) ?>
        </h1>
        <p style="font-size:1.125rem; color:var(--text-muted); line-height:1.7;">
            <?= e(t(
                'For more than six decades, the Morphakis family has preserved the authentic culinary identity of Cyprus. What began in 1957 as artisanal pickling and kettle preserves has grown into an internationally respected food enterprise.',
                'Για περισσότερες από έξι δεκαετίες, η οικογένεια Μορφάκη διαφυλάσσει την αυθεντική γαστρονομική ταυτότητα της Κύπρου. Ό,τι ξεκίνησε το 1957 ως παραδοσιακή τέχνη τουρσιών εξελίχθηκε σε μια καταξιωμένη επιχείρηση τροφίμων.'
            )) ?>
        </p>
    </div>
</div>

<!-- Main Story Content -->
<section class="section section-white">
    <div class="container" style="max-width:1000px;">
        <div class="heritage-grid" style="margin-bottom:4rem;">
            <div>
                <h2 style="font-family:var(--font-heading); font-size:1.75rem; font-weight:700; margin-bottom:1rem; color:var(--text-main);">
                    <?= e(t('Rooted in the Soil of Meneou, Larnaca', 'Ριζωμένοι στη Γη του Μενεού')) ?>
                </h2>
                <p style="font-size:1rem; color:var(--text-muted); line-height:1.7; margin-bottom:1rem;">
                    <?= e(t(
                        'Morphakis operates from the agricultural district of Meneou, just outside Larnaca. Situated adjacent to the fertile vegetable-growing plains of southern Cyprus, our processing plant enjoys direct proximity to local family farmers.',
                        'Η παραγωγή της Μορφάκης βρίσκεται στην αγροτική περιοχή του Μενεού, στην επαρχία Λάρνακας. Δίπλα στους εύφορους αγρούς της νότιας Κύπρου, οι εγκαταστάσεις μας βρίσκονται σε άμεση επαφή με τους τοπικούς παραγωγούς.'
                    )) ?>
                </p>
                <p style="font-size:1rem; color:var(--text-muted); line-height:1.7;">
                    <?= e(t(
                        'This proximity ensures that freshly picked gherkins, peppers, cauliflower, cabbage, and seasonal fruits are placed into natural brine or processing vats within hours of harvest—preserving their signature crunch and natural aroma.',
                        'Αυτή η εγγύτητα διασφαλίζει ότι τα φρεσκοκομμένα αγγουράκια, οι πιπεριές, το κουνουπίδι, το λάχανο και τα εποχιακά φρούτα μπαίνουν στη φυσική άλμη λίγες μόνο ώρες μετά τη συγκομιδή τους—διατηρώντας τη χαρακτηριστική τους τραγανότητα.'
                    )) ?>
                </p>
            </div>
            <div>
                <div class="heritage-image-frame">
                    <picture>
                        <source srcset="<?= asset('/assets/lifestyle/lifestyle-peppers-herbs.webp') ?>" type="image/webp">
                        <img src="<?= asset('/assets/lifestyle/lifestyle-peppers-herbs.webp') ?>" 
                             alt="Harvesting fresh ingredients in Cyprus" 
                             width="500" 
                             height="380" 
                             loading="lazy">
                    </picture>
                </div>
            </div>
        </div>

        <!-- The 1957 vs 1977 Clarification & Timeline -->
        <div style="background:var(--bg-cream-soft); border:1px solid var(--border-subtle); border-radius:var(--radius-lg); padding:2.5rem; margin-bottom:4rem;">
            <div style="display:flex; align-items:center; gap:0.75rem; margin-bottom:1rem;">
                <span style="font-size:1.5rem;">📜</span>
                <h3 style="font-family:var(--font-heading); font-size:1.35rem; font-weight:700; color:var(--text-main); margin:0;">
                    <?= e(t('Authoritative Company Timeline & Legal Identity', 'Επίσημο Χρονολόγιο & Εταιρική Ταυτότητα')) ?>
                </h3>
            </div>
            
            <p style="font-size:0.9375rem; color:var(--text-muted); line-height:1.6; margin-bottom:1.5rem;">
                <?= e(t(
                    'To reflect our factual corporate history faithfully: food production, traditional pickling, and confectionery preserving began in 1957 under founding family hands. On 13 July 1977, the enterprise was formally incorporated as a limited liability company under Cyprus company law.',
                    'Προς πιστή αποτύπωση της ιστορικής πραγματικότητας: η παραγωγή τροφίμων, τα τουρσιά και τα γλυκά ξεκίνησαν το 1957 από την ιδρυτική οικογένεια. Στις 13 Ιουλίου 1977 η επιχείρηση έλαβε την επίσημη νομική της μορφή ως εταιρεία περιορισμένης ευθύνης σύμφωνα με το κυπριακό δίκαιο.'
                )) ?>
            </p>

            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:1.5rem;">
                <div style="background:#ffffff; border:1px solid var(--border-strong); border-radius:var(--radius-md); padding:1.25rem;">
                    <div style="font-size:1.5rem; font-weight:800; color:var(--color-crimson); font-family:var(--font-heading);">1957</div>
                    <div style="font-weight:700; font-size:1rem; margin:0.25rem 0;"><?= e(t('Artisanal Production Begins', 'Έναρξη Παραγωγής')) ?></div>
                    <div style="font-size:0.875rem; color:var(--text-muted);">
                        <?= e(t('First batches of piccalilli, green cracked olives, and citrus marmalades created.', 'Πρώτες παρτίδες πίκλες μουστάρδας, τσακιστές ελιές και μαρμελάδες εσπεριδοειδών.')) ?>
                    </div>
                </div>

                <div style="background:#ffffff; border:1px solid var(--border-strong); border-radius:var(--radius-md); padding:1.25rem;">
                    <div style="font-size:1.5rem; font-weight:800; color:var(--color-olive-dark); font-family:var(--font-heading);">13 July 1977</div>
                    <div style="font-weight:700; font-size:1rem; margin:0.25rem 0;"><?= e(t('Corporate Registration', 'Επίσημη Εγγραφή HE 9720')) ?></div>
                    <div style="font-size:0.875rem; color:var(--text-muted);">
                        <?= e(t('Charalampos Morphakis Limited registered under registration number HE 9720.', 'Σύσταση της Charalampos Morphakis Limited με αριθμό μητρώου HE 9720.')) ?>
                    </div>
                </div>

                <div style="background:#ffffff; border:1px solid var(--border-strong); border-radius:var(--radius-md); padding:1.25rem;">
                    <div style="font-size:1.5rem; font-weight:800; color:var(--color-gold-dark); font-family:var(--font-heading);">Present Day</div>
                    <div style="font-weight:700; font-size:1rem; margin:0.25rem 0;"><?= e(t('Island-Wide & Global Export', 'Παγκύπρια Διάθεση & Εξαγωγές')) ?></div>
                    <div style="font-size:0.875rem; color:var(--text-muted);">
                        <?= e(t('Supplying supermarkets, restaurants, and international diaspora markets with 39 products.', 'Τροφοδοσία υπεραγορών, εστιατορίων και αγορών εξωτερικού με 39 προϊόντα.')) ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- The Preservation Philosophy -->
        <div class="heritage-grid" style="margin-bottom:4rem;">
            <div>
                <div class="heritage-image-frame">
                    <picture>
                        <source srcset="<?= asset('/assets/lifestyle/lifestyle-table-sweets.webp') ?>" type="image/webp">
                        <img src="<?= asset('/assets/lifestyle/lifestyle-table-sweets.webp') ?>" 
                             alt="Traditional Cypriot table sweets" 
                             width="500" 
                             height="380" 
                             loading="lazy">
                    </picture>
                </div>
            </div>
            <div>
                <h2 style="font-family:var(--font-heading); font-size:1.75rem; font-weight:700; margin-bottom:1rem; color:var(--text-main);">
                    <?= e(t('The Family Philosophy: Pure & Natural', 'Η Φιλοσοφία μας: Αγνά & Φυσικά')) ?>
                </h2>
                <p style="font-size:1rem; color:var(--text-muted); line-height:1.7; margin-bottom:1rem;">
                    <?= e(t(
                        'In an age of industrial shortcuts, Morphakis adheres to traditional Cypriot preservation methods. We rely on the natural preservative power of fine red wine vinegar, pure Mediterranean sea salt, natural citric acid, and concentrated sugar syrups.',
                        'Σε μια εποχή βιομηχανικών συντομεύσεων, η Μορφάκης επιμένει στις παραδοσιακές κυπριακές μεθόδους. Βασιζόμαστε στη φυσική συντήρηση του εκλεκτού ξυδιού, του θαλασσινού αλατιού και των αγνών σιροπιών ζάχαρης.'
                    )) ?>
                </p>
                <p style="font-size:1rem; color:var(--text-muted); line-height:1.7;">
                    <?= e(t(
                        'Our products contain no artificial colourants. When you taste a Morphakis Pickled Gherkin or Bitter Orange Sweet, you are tasting the exact flavor profile that graced Cypriot family dining tables over half a century ago.',
                        'Τα προϊόντα μας δεν περιέχουν τεχνητές χρωστικές. Όταν δοκιμάζετε ένα αγγουράκι τουρσί ή ένα νεραντζάκι Μορφάκη, απολαμβάνετε την ίδια αυθεντική γεύση που απολάμβαναν οι προηγούμενες γενιές.'
                    )) ?>
                </p>
            </div>
        </div>

        <!-- Wholesale and Quality CTAs -->
        <div style="display:flex; justify-content:center; gap:1rem; flex-wrap:wrap; text-align:center;">
            <a href="<?= url('/quality.php') ?>" class="btn btn-primary">
                <?= e(t('Explore Quality Standards & Production', 'Πρότυπα Ποιότητας & Παραγωγή')) ?> →
            </a>
            <a href="<?= url('/products.php') ?>" class="btn btn-secondary">
                <?= e(t('Browse Our 39 Products', 'Δείτε τα 39 Προϊόντα μας')) ?>
            </a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
