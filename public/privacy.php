<?php
/**
 * MORPHAKIS CYPRIOT FOODS — PRIVACY POLICY
 * Accurate notice reflecting actual form data collection, storage, session cookie, and self-hosted fonts
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

$pageTitle = t('Privacy Policy', 'Πολιτική Απορρήτου') . ' | ' . SITE_NAME;
$pageDescription = t(
    'Privacy Policy and personal data notice for Charalampos Morphakis Limited (HE 9720).',
    'Πολιτική Απορρήτου και ενημέρωση επεξεργασίας προσωπικών δεδομένων της Χαράλαμπος Μορφάκης Λίμιτεδ (HE 9720).'
);
$activeNav = 'privacy';

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-hero">
    <div class="container container-narrow">
        <nav aria-label="<?= e(t('Breadcrumbs', 'Πλοήγηση')) ?>" class="breadcrumbs">
            <a href="<?= url('/index.php') ?>"><?= e(t('Home', 'Αρχική')) ?></a>
            <span class="breadcrumbs-sep" aria-hidden="true">/</span>
            <span class="breadcrumbs-current"><?= e(t('Privacy Policy', 'Πολιτική Απορρήτου')) ?></span>
        </nav>
        <span class="section-eyebrow"><?= e(t('Legal & Privacy', 'Νομικά & Απόρρητο')) ?></span>
        <h1 class="page-hero-title">
            <?= e(t('Privacy Policy', 'Πολιτική Απορρήτου')) ?>
        </h1>
        <p class="page-hero-lead">
            <?= e(t('Last Updated: December 2026', 'Τελευταία Ενημέρωση: Δεκέμβριος 2026')) ?>
        </p>
    </div>
</div>

<section class="section section-white">
    <div class="container container-narrow">
        <div class="legal-stack">
            <div>
                <h2>1. <?= e(t('Data Controller', 'Υπεύθυνος Επεξεργασίας')) ?></h2>
                <p>
                    <?= e(t(
                        'The data controller responsible for personal data collected through this website is Charalampos Morphakis Limited (Registration No. HE 9720), 7000 Meneou, Larnaca, Cyprus. Contact email: ' . COMPANY_EMAIL . ', telephone: ' . COMPANY_PHONE . '.',
                        'Υπεύθυνος επεξεργασίας για τα προσωπικά δεδομένα που συλλέγονται μέσω της παρούσας ιστοσελίδας είναι η εταιρεία Χαράλαμπος Μορφάκης Λίμιτεδ (Αρ. Εγγραφής HE 9720), 7000 Μενεού, Λάρνακα, Κύπρος. Email: ' . COMPANY_EMAIL . ', τηλέφωνο: ' . COMPANY_PHONE . '.'
                    )) ?>
                </p>
            </div>

            <div>
                <h2>2. <?= e(t('Information You Submit via Forms', 'Δεδομένα που Υποβάλλετε μέσω των Φορμών')) ?></h2>
                <p>
                    <?= e(t(
                        'When you submit the Contact or Wholesale Enquiry form, we collect only the details you provide: your name, email address, optional telephone number, company name (for wholesale enquiries), enquiry category, product interest, optional destination country, pack preference, estimated quantity, preferred reply method, and message text. We also record a submission timestamp, selected website language, reference code, and a keyed cryptographic hash of your IP address for spam and abuse protection.',
                        'Κατά την υποβολή της φόρμας Επικοινωνίας ή Χονδρικής συλλέγουμε μόνο τα στοιχεία που εισάγετε: ονοματεπώνυμο, διεύθυνση email, προαιρετικό τηλέφωνο, επωνυμία επιχείρησης (για αιτήματα χονδρικής), κατηγορία αιτήματος, προϊόν ενδιαφέροντος, προαιρετική χώρα προορισμού, προτίμηση συσκευασίας, εκτιμώμενη ποσότητα, προτιμώμενο τρόπο απάντησης και μήνυμα. Καταγράφεται επίσης ημερομηνία/ώρα υποβολής, επιλεγμένη γλώσσα ιστοσελίδας, κωδικός αναφοράς και κρυπτογραφημένο αποτύπωμα IP (HMAC hash) αποκλειστικά για προστασία από ανεπιθύμητα μηνύματα.'
                    )) ?>
                </p>
            </div>

            <div>
                <h2>3. <?= e(t('Purpose, Storage & Email Delivery', 'Σκοπός, Αποθήκευση & Αποστολή')) ?></h2>
                <p>
                    <?= e(t(
                        'Your enquiry is transmitted to our company email inbox and stored in a protected server enquiry log so no message is lost if email delivery encounters a temporary delay. We process these details solely to respond to your enquiry or trade request and to maintain business records (GDPR Article 6(1)(b) and 6(1)(f)). We do not sell or share your personal data with third-party marketers.',
                        'Το αίτημά σας αποστέλλεται στο εταιρικό μας email και καταχωρείται σε προστατευμένο αρχείο καταγραφής στον διακομιστή ώστε να μη χάνεται κανένα μήνυμα. Επεξεργαζόμαστε τα δεδομένα αποκλειστικά για να απαντήσουμε στο ερώτημα ή στο εμπορικό σας αίτημα (άρθρο 6(1)(β) και 6(1)(στ) του GDPR). Δεν πωλούμε ούτε κοινοποιούμε δεδομένα σε τρίτους για προωθητικούς σκοπούς.'
                    )) ?>
                </p>
            </div>

            <div>
                <h2>4. <?= e(t('Essential Session Cookie & Self-Hosted Web Fonts', 'Απαραίτητο Cookie Συνεδρίας & Τοπικές Γραμματοσειρές')) ?></h2>
                <p>
                    <?= e(t(
                        'This website sets one essential PHP session cookie (PHPSESSID) strictly required to store your selected language (English or Greek), protect forms against Cross-Site Request Forgery (CSRF), enforce anti-spam submission timing, and retain validation feedback across redirects. No advertising, analytics, or third-party tracking cookies are set. All web fonts (Manrope and Playfair Display) are self-hosted directly on this website so your browser makes zero third-party requests to external font servers.',
                        'Η ιστοσελίδα χρησιμοποιεί ένα απολύτως απαραίτητο cookie συνεδρίας (PHPSESSID) μόνο για την αποθήκευση της επιλεγμένης γλώσσας (Αγγλικά ή Ελληνικά), την προστασία των φορμών (CSRF), τον έλεγχο χρόνου υποβολής και τη διατήρηση μηνυμάτων επικύρωσης. Δεν χρησιμοποιούνται διαφημιστικά cookies ή τρίτοι ιχνηλάτες. Όλες οι γραμματοσειρές (Manrope και Playfair Display) φιλοξενούνται τοπικά στον διακομιστή μας, χωρίς αιτήματα σε εξωτερικούς παρόχους.'
                    )) ?>
                </p>
            </div>

            <div>
                <h2>5. <?= e(t('Retention & Security', 'Διάρκεια Διατήρησης & Ασφάλεια')) ?></h2>
                <p>
                    <?= e(t(
                        'Enquiry records are retained only as long as reasonably necessary to handle your enquiry and any resulting commercial correspondence, or as required by Cyprus law. Access to server enquiry logs is restricted to authorised personnel.',
                        'Τα αρχεία αιτημάτων διατηρούνται μόνο για όσο διάστημα απαιτείται εύλογα για την εξυπηρέτηση του αιτήματός σας και της σχετικής εμπορικής επικοινωνίας, ή όπως απαιτείται από την κυπριακή νομοθεσία. Η πρόσβαση στα αρχεία καταγραφής περιορίζεται σε εξουσιοδοτημένο προσωπικό.'
                    )) ?>
                </p>
            </div>

            <div>
                <h2>6. <?= e(t('Your Rights Under GDPR', 'Τα Δικαιώματά σας βάσει GDPR')) ?></h2>
                <p>
                    <?= e(t(
                        'Under Regulation (EU) 2016/679 (GDPR), you have the right to request access to, rectification of, or erasure of your personal data, and to restrict or object to processing. To exercise these rights, please email ' . COMPANY_EMAIL . '. You also have the right to lodge a complaint with the Office of the Commissioner for Personal Data Protection in the Republic of Cyprus.',
                        'Βάσει του Κανονισμού (ΕΕ) 2016/679 (GDPR), έχετε δικαίωμα πρόσβασης, διόρθωσης, διαγραφής, περιορισμού ή εναντίωσης στην επεξεργασία των δεδομένων σας. Για οποιοδήποτε αίτημα, επικοινωνήστε στο ' . COMPANY_EMAIL . '. Διατηρείτε επίσης το δικαίωμα υποβολής παραπόνου στο Γραφείο Επιτρόπου Προστασίας Δεδομένων Προσωπικού Χαρακτήρα της Κυπριακής Δημοκρατίας.'
                    )) ?>
                </p>
            </div>
        </div>
    </div>
</section>

<script type="application/ld+json">
<?= render_breadcrumb_schema([
    ['name' => t('Home', 'Αρχική'), 'url' => '/index.php'],
    ['name' => t('Privacy Policy', 'Πολιτική Απορρήτου'), 'url' => '/privacy.php'],
]) ?>
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
