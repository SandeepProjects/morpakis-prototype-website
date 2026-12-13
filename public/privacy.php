<?php
/**
 * MORPHAKIS CYPRIOT FOODS — PRIVACY POLICY
 * Accurate notice reflecting actual form data collection, storage, session cookie, and third-party fonts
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

<div class="section section-cream" style="padding-top:clamp(3rem, 5vw, 4rem); padding-bottom:2rem; border-bottom:1px solid var(--border-subtle);">
    <div class="container" style="max-width:800px;">
        <span class="section-eyebrow"><?= e(t('Legal & Privacy', 'Νομικά & Απόρρητο')) ?></span>
        <h1 style="font-family:var(--font-heading); font-size:clamp(2rem, 3.5vw, 2.75rem); font-weight:800; line-height:1.15; margin-bottom:0.5rem;">
            <?= e(t('Privacy Policy', 'Πολιτική Απορρήτου')) ?>
        </h1>
        <p style="color:var(--text-muted); font-size:0.9375rem;">
            <?= e(t('Last Updated: December 2026', 'Τελευταία Ενημέρωση: Δεκέμβριος 2026')) ?>
        </p>
    </div>
</div>

<section class="section section-white">
    <div class="container" style="max-width:800px;">
        <div style="font-size:1rem; color:var(--text-main); line-height:1.75; display:flex; flex-direction:column; gap:1.75rem;">
            <div>
                <h2 style="font-family:var(--font-heading); font-size:1.35rem; font-weight:700; margin-bottom:0.5rem;">
                    1. <?= e(t('Data Controller', 'Υπεύθυνος Επεξεργασίας')) ?>
                </h2>
                <p style="color:var(--text-muted);">
                    <?= e(t(
                        'The data controller responsible for personal data collected through this website is Charalampos Morphakis Limited (Registration No. HE 9720), 7000 Meneou, Larnaca, Cyprus. Contact email: ' . COMPANY_EMAIL . ', telephone: ' . COMPANY_PHONE . '.',
                        'Υπεύθυνος επεξεργασίας για τα προσωπικά δεδομένα που συλλέγονται μέσω της παρούσας ιστοσελίδας είναι η εταιρεία Χαράλαμπος Μορφάκης Λίμιτεδ (Αρ. Εγγραφής HE 9720), 7000 Μενεού, Λάρνακα, Κύπρος. Email: ' . COMPANY_EMAIL . ', τηλέφωνο: ' . COMPANY_PHONE . '.'
                    )) ?>
                </p>
            </div>

            <div>
                <h2 style="font-family:var(--font-heading); font-size:1.35rem; font-weight:700; margin-bottom:0.5rem;">
                    2. <?= e(t('Information You Submit via Forms', 'Δεδομένα που Υποβάλλετε μέσω των Φορμών')) ?>
                </h2>
                <p style="color:var(--text-muted);">
                    <?= e(t(
                        'When you submit the Contact or Wholesale Enquiry form, we collect only the details you provide: your name, email address, optional telephone number, company name (for wholesale enquiries), enquiry category, product interest, optional destination country, pack preference, estimated quantity, preferred reply method, and message text. We also record a submission timestamp, reference code, and a one-way cryptographic hash of your IP address for spam and abuse protection.',
                        'Κατά την υποβολή της φόρμας Επικοινωνίας ή Χονδρικής συλλέγουμε μόνο τα στοιχεία που εισάγετε: ονοματεπώνυμο, διεύθυνση email, προαιρετικό τηλέφωνο, επωνυμία επιχείρησης (για αιτήματα χονδρικής), κατηγορία αιτήματος, προϊόν ενδιαφέροντος, προαιρετική χώρα προορισμού, προτίμηση συσκευασίας, εκτιμώμενη ποσότητα, προτιμώμενο τρόπο απάντησης και μήνυμα. Καταγράφεται επίσης ημερομηνία/ώρα υποβολής, κωδικός αναφοράς και κρυπτογραφημένο αποτύπωμα IP (hash) αποκλειστικά για προστασία από ανεπιθύμητα μηνύματα.'
                    )) ?>
                </p>
            </div>

            <div>
                <h2 style="font-family:var(--font-heading); font-size:1.35rem; font-weight:700; margin-bottom:0.5rem;">
                    3. <?= e(t('Purpose, Storage & Email Delivery', 'Σκοπός, Αποθήκευση & Αποστολή')) ?>
                </h2>
                <p style="color:var(--text-muted);">
                    <?= e(t(
                        'Your enquiry is transmitted to our company email inbox and stored in a protected server enquiry log so no message is lost if email delivery encounters a temporary delay. We process these details solely to respond to your enquiry or trade request and to maintain business records (GDPR Article 6(1)(b) and 6(1)(f)). We do not sell or share your personal data with third-party marketers.',
                        'Το αίτημά σας αποστέλλεται στο εταιρικό μας email και καταχωρείται σε προστατευμένο αρχείο καταγραφής στον διακομιστή ώστε να μη χάνεται κανένα μήνυμα. Επεξεργαζόμαστε τα δεδομένα αποκλειστικά για να απαντήσουμε στο ερώτημα ή στο εμπορικό σας αίτημα (άρθρο 6(1)(β) και 6(1)(στ) του GDPR). Δεν πωλούμε ούτε κοινοποιούμε δεδομένα σε τρίτους για προωθητικούς σκοπούς.'
                    )) ?>
                </p>
            </div>

            <div>
                <h2 style="font-family:var(--font-heading); font-size:1.35rem; font-weight:700; margin-bottom:0.5rem;">
                    4. <?= e(t('Cookies, Sessions & Web Fonts', 'Cookies, Συνεδρίες & Γραμματοσειρές')) ?>
                </h2>
                <p style="color:var(--text-muted);">
                    <?= e(t(
                        'This website uses an essential PHP session cookie strictly required to remember your selected language (English or Greek) and protect forms against Cross-Site Request Forgery (CSRF). No advertising or behavioural tracking cookies are set. Typography assets are loaded from Google Fonts (fonts.googleapis.com / fonts.gstatic.com), which involves standard technical request data (such as IP address) sent to Google when your browser loads the stylesheet.',
                        'Η ιστοσελίδα χρησιμοποιεί ένα απολύτως απαραίτητο cookie συνεδρίας (PHP session) μόνο για την αποθήκευση της επιλεγμένης γλώσσας (Αγγλικά ή Ελληνικά) και την προστασία των φορμών (CSRF). Δεν χρησιμοποιούνται διαφημιστικά cookies. Οι γραμματοσειρές φορτώνονται από το Google Fonts (fonts.googleapis.com / fonts.gstatic.com), γεγονός που συνεπάγεται τυπικό τεχνικό αίτημα από τον περιηγητή σας προς τους διακομιστές της Google.'
                    )) ?>
                </p>
            </div>

            <div>
                <h2 style="font-family:var(--font-heading); font-size:1.35rem; font-weight:700; margin-bottom:0.5rem;">
                    5. <?= e(t('Retention & Security', 'Διάρκεια Διατήρησης & Ασφάλεια')) ?>
                </h2>
                <p style="color:var(--text-muted);">
                    <?= e(t(
                        'Enquiry records are retained only as long as reasonably necessary to handle your enquiry and any resulting commercial correspondence, or as required by Cyprus law. Access to server enquiry logs is restricted to authorised personnel.',
                        'Τα αρχεία αιτημάτων διατηρούνται μόνο για όσο διάστημα απαιτείται εύλογα για την εξυπηρέτηση του αιτήματός σας και της σχετικής εμπορικής επικοινωνίας, ή όπως απαιτείται από την κυπριακή νομοθεσία. Η πρόσβαση στα αρχεία καταγραφής περιορίζεται σε εξουσιοδοτημένο προσωπικό.'
                    )) ?>
                </p>
            </div>

            <div>
                <h2 style="font-family:var(--font-heading); font-size:1.35rem; font-weight:700; margin-bottom:0.5rem;">
                    6. <?= e(t('Your Rights Under GDPR', 'Τα Δικαιώματά σας βάσει GDPR')) ?>
                </h2>
                <p style="color:var(--text-muted);">
                    <?= e(t(
                        'Under Regulation (EU) 2016/679 (GDPR), you have the right to request access to, rectification of, or erasure of your personal data, and to restrict or object to processing. To exercise these rights, please email ' . COMPANY_EMAIL . '. You also have the right to lodge a complaint with the Office of the Commissioner for Personal Data Protection in the Republic of Cyprus.',
                        'Βάσει του Κανονισμού (ΕΕ) 2016/679 (GDPR), έχετε δικαίωμα πρόσβασης, διόρθωσης, διαγραφής, περιορισμού ή εναντίωσης στην επεξεργασία των δεδομένων σας. Για οποιοδήποτε αίτημα, επικοινωνήστε στο ' . COMPANY_EMAIL . '. Διατηρείτε επίσης το δικαίωμα υποβολής παραπόνου στο Γραφείο Επιτρόπου Προστασίας Δεδομένων Προσωπικού Χαρακτήρα της Κυπριακής Δημοκρατίας.'
                    )) ?>
                </p>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
