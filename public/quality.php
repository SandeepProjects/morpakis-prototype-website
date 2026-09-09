<?php
/**
 * MORPHAKIS CYPRIOT FOODS — QUALITY & PRODUCTION
 * Agricultural advantage, 250-300kg micro-batches, bake-stable jam technology
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

$pageTitle = t('Quality & Production Standards', 'Ποιότητα & Παραγωγή') . ' | ' . SITE_NAME;
$pageDescription = t(
    'Discover how Morphakis maintains quality: rapid farm-to-brine processing in Meneou, 250-300kg micro-batches for jams, and bake-stable fruit preserves.',
    'Ανακαλύψτε τα πρότυπα ποιότητας Μορφάκης: άμεση επεξεργασία σοδειάς στο Μενεού, μικρές παρτίδες 250-300kg για μαρμελάδες και αντοχή στο ψήσιμο.'
);
$activeNav = 'quality';

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Header Section -->
<div class="section section-cream" style="padding-top:clamp(3rem, 6vw, 5rem); padding-bottom:2.5rem; border-bottom:1px solid var(--border-subtle);">
    <div class="container" style="max-width:900px; text-align:center;">
        <span class="section-eyebrow"><?= e(t('Excellence in Preserving', 'Υπεροχή στην Παραγωγή')) ?></span>
        <h1 style="font-family:var(--font-heading); font-size:clamp(2.25rem, 4.5vw, 3.5rem); font-weight:800; line-height:1.15; margin-bottom:1rem;">
            <?= e(t('Quality, Craftsmanship & Batch Consistency', 'Ποιότητα, Παράδοση & Εγγυημένη Συνέπεια')) ?>
        </h1>
        <p style="font-size:1.125rem; color:var(--text-muted); line-height:1.7;">
            <?= e(t(
                'Our manufacturing philosophy combines agricultural proximity with small-batch artisanal methods. We believe true Mediterranean flavour begins with fresh harvesting and unhurried processing.',
                'Η φιλοσοφία παραγωγής μας συνδυάζει την εγγύτητα στην κυπριακή γη με παραδοσιακές μεθόδους μικρών παρτίδων, διατηρώντας αναλλοίωτη τη γεύση της φρέσκιας σοδειάς.'
            )) ?>
        </p>
    </div>
</div>

<!-- Quality Pillars Grid -->
<section class="section section-white">
    <div class="container" style="max-width:1100px;">
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(320px, 1fr)); gap:2.5rem; margin-bottom:4rem;">
            <!-- Pillar 1 -->
            <div style="background:var(--bg-cream-soft); border:1px solid var(--border-subtle); border-radius:var(--radius-lg); padding:2rem;">
                <div style="width:52px; height:52px; border-radius:var(--radius-md); background:var(--color-olive-light); color:var(--color-olive-dark); display:flex; align-items:center; justify-content:center; font-size:1.5rem; margin-bottom:1.25rem;">
                    🌱
                </div>
                <h2 style="font-family:var(--font-heading); font-size:1.35rem; font-weight:700; margin-bottom:0.75rem;">
                    <?= e(t('Immediate Farm-to-Brine Processing', 'Άμεση Επεξεργασία Σοδειάς')) ?>
                </h2>
                <p style="font-size:0.9375rem; color:var(--text-muted); line-height:1.6;">
                    <?= e(t(
                        'Located in Meneou, Larnaca, our facility receives vegetables directly from local growers. Gherkins, peppers, and cauliflower are placed into brine baths within hours of harvest to preserve maximum natural crispness and cellular integrity.',
                        'Στο Μενεού Λάρνακας, παραλαμβάνουμε τα λαχανικά κατευθείαν από τους παραγωγούς. Αγγουράκια, πιπεριές και κουνουπίδι μπαίνουν στην άλμη λίγες ώρες μετά τη συλλογή για απόλυτη τραγανότητα.'
                    )) ?>
                </p>
            </div>

            <!-- Pillar 2 -->
            <div style="background:var(--bg-cream-soft); border:1px solid var(--border-subtle); border-radius:var(--radius-lg); padding:2rem;">
                <div style="width:52px; height:52px; border-radius:var(--radius-md); background:var(--color-crimson-light); color:var(--color-crimson); display:flex; align-items:center; justify-content:center; font-size:1.5rem; margin-bottom:1.25rem;">
                    🍓
                </div>
                <h2 style="font-family:var(--font-heading); font-size:1.35rem; font-weight:700; margin-bottom:0.75rem;">
                    <?= e(t('250–300kg Micro-Batch Kettles', 'Μικρές Παρτίδες 250–300kg')) ?>
                </h2>
                <p style="font-size:0.9375rem; color:var(--text-muted); line-height:1.6;">
                    <?= e(t(
                        'Rather than industrial mega-vats, our jams and marmalades are simmered in controlled batches of just 250–300kg. This prevents fruit destruction and prolonged heating, keeping natural fruit pieces intact and retaining volatile aromatics.',
                        'Οι μαρμελάδες μας δεν βράζουν σε τεράστιες δεξαμενές, αλλά σε μικρές παρτίδες 250–300kg. Αυτό αποτρέπει την υπερθέρμανση και διατηρεί ολόκληρα κομμάτια φρούτου και τα φυσικά τους αρώματα.'
                    )) ?>
                </p>
            </div>

            <!-- Pillar 3 -->
            <div style="background:var(--bg-cream-soft); border:1px solid var(--border-subtle); border-radius:var(--radius-lg); padding:2rem;">
                <div style="width:52px; height:52px; border-radius:var(--radius-md); background:var(--color-gold-light); color:var(--color-gold-dark); display:flex; align-items:center; justify-content:center; font-size:1.5rem; margin-bottom:1.25rem;">
                    🥐
                </div>
                <h2 style="font-family:var(--font-heading); font-size:1.35rem; font-weight:700; margin-bottom:0.75rem;">
                    <?= e(t('Oven-Stable Bakery Technology', 'Αντοχή στο Ψήσιμο (Bake-Stable)')) ?>
                </h2>
                <p style="font-size:0.9375rem; color:var(--text-muted); line-height:1.6;">
                    <?= e(t(
                        'Formulated specifically for pastry chefs and bakeries, our bake-stable jams withstand high confectionery oven temperatures without boiling over, thinning, or separating inside croissants, tarts, and filled biscuits.',
                        'Ειδικά σχεδιασμένες για αρτοποιεία και ζαχαροπλαστεία, οι μαρμελάδες φούρνου αντέχουν σε υψηλές θερμοκρασίες ψησίματος χωρίς να χύνονται ή να αλλοιώνονται μέσα σε κρουασάν και τάρτες.'
                    )) ?>
                </p>
            </div>

            <!-- Pillar 4 -->
            <div style="background:var(--bg-cream-soft); border:1px solid var(--border-subtle); border-radius:var(--radius-lg); padding:2rem;">
                <div style="width:52px; height:52px; border-radius:var(--radius-md); background:#edf5e8; color:var(--color-leaf); display:flex; align-items:center; justify-content:center; font-size:1.5rem; margin-bottom:1.25rem;">
                    🌿
                </div>
                <h2 style="font-family:var(--font-heading); font-size:1.35rem; font-weight:700; margin-bottom:0.75rem;">
                    <?= e(t('No Artificial Colourants', 'Χωρίς Τεχνητές Χρωστικές')) ?>
                </h2>
                <p style="font-size:0.9375rem; color:var(--text-muted); line-height:1.6;">
                    <?= e(t(
                        'Authentic products do not require cosmetic deception. The deep green of our gherkins, the rich crimson of our strawberry jam, and the golden amber of our bergamot sweets come exclusively from nature.',
                        'Τα αυθεντικά προϊόντα δεν χρειάζονται τεχνητά χρώματα. Το βαθύ πράσινο στα αγγουράκια, το ρουμπινί στη μαρμελάδα φράουλα και το κεχριμπαρένιο στο περγαμόντο οφείλονται αποκλειστικά στη φύση.'
                    )) ?>
                </p>
            </div>

            <!-- Pillar 5 -->
            <div style="background:var(--bg-cream-soft); border:1px solid var(--border-subtle); border-radius:var(--radius-lg); padding:2rem;">
                <div style="width:52px; height:52px; border-radius:var(--radius-md); background:#fbf2ea; color:var(--color-terracotta); display:flex; align-items:center; justify-content:center; font-size:1.5rem; margin-bottom:1.25rem;">
                    🔬
                </div>
                <h2 style="font-family:var(--font-heading); font-size:1.35rem; font-weight:700; margin-bottom:0.75rem;">
                    <?= e(t('Food Safety & Batch Traceability', 'Ασφάλεια Τροφίμων & Ιχνηλασιμότητα')) ?>
                </h2>
                <p style="font-size:0.9375rem; color:var(--text-muted); line-height:1.6;">
                    <?= e(t(
                        'Every production run is tracked from incoming raw material lot to finished pallet. Vacuum-sealed lids with audible tamper-evident clicks guarantee seal integrity from our plant to the consumer kitchen.',
                        'Κάθε παρτίδα καταγράφεται με πλήρη ιχνηλασιμότητα από την πρώτη ύλη μέχρι το τελικό προϊόν. Τα καπάκια ασφαλείας εγγυώνται ερμητικό κλείσιμο από το εργοστάσιο μέχρι την κουζίνα σας.'
                    )) ?>
                </p>
            </div>

            <!-- Pillar 6 -->
            <div style="background:var(--bg-cream-soft); border:1px solid var(--border-subtle); border-radius:var(--radius-lg); padding:2rem;">
                <div style="width:52px; height:52px; border-radius:var(--radius-md); background:#faebf3; color:var(--color-plum); display:flex; align-items:center; justify-content:center; font-size:1.5rem; margin-bottom:1.25rem;">
                    ⚖️
                </div>
                <h2 style="font-family:var(--font-heading); font-size:1.35rem; font-weight:700; margin-bottom:0.75rem;">
                    <?= e(t('Bespoke Foodservice Formats', 'Επαγγελματικές Συσκευασίες')) ?>
                </h2>
                <p style="font-size:0.9375rem; color:var(--text-muted); line-height:1.6;">
                    <?= e(t(
                        'To meet high commercial demand without sacrificing quality, we offer identical recipe consistency across 350g consumer jars, 4.5kg restaurant tins, and 20kg food-grade buckets.',
                        'Για να εξυπηρετούμε τον κλάδο HORECA, διατηρούμε την ίδια ακριβώς συνταγή και ποιότητα από τα βαζάκια 350g μέχρι τους κουβάδες 20kg.'
                    )) ?>
                </p>
            </div>
        </div>

        <!-- Technical Specification Callout -->
        <div style="background:linear-gradient(135deg, #1c221b 0%, #293327 100%); color:#ffffff; border-radius:var(--radius-lg); padding:2.5rem; text-align:center;">
            <h2 style="font-family:var(--font-heading); font-size:1.75rem; font-weight:700; color:var(--color-gold); margin-bottom:0.75rem;">
                <?= e(t('Need Technical Data Sheets or Quality Documentation?', 'Χρειάζεστε Τεχνικά Φυλλάδια ή Προδιαγραφές;')) ?>
            </h2>
            <p style="color:#dfd7c8; max-width:650px; margin:0 auto 1.5rem; font-size:1rem; line-height:1.6;">
                <?= e(t(
                    'Our technical department provides full product specifications, Brix sugar levels, pack dimensions, pallet configurations, and certificate of analysis for export clients.',
                    'Το τεχνικό μας τμήμα παρέχει αναλυτικές προδιαγραφές, δείκτες σακχάρων Brix, διαστάσεις παλετών και πιστοποιητικά ανάλυσης για εξαγωγείς.'
                )) ?>
            </p>
            <a href="<?= url('/wholesale.php') ?>" class="btn btn-primary">
                <?= e(t('Request Commercial Technical Pack', 'Ζήτηση Τεχνικού Φακέλου')) ?>
            </a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
