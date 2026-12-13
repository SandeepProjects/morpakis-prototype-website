<?php
/**
 * MORPHAKIS CYPRIOT FOODS — TERMS OF USE
 * Clean, plain bilingual website terms matching actual company operations
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

$pageTitle = t('Terms of Use', 'Όροι Χρήσης') . ' | ' . SITE_NAME;
$pageDescription = t(
    'Terms of Use for the website of Charalampos Morphakis Limited (HE 9720), Meneou, Larnaca, Cyprus.',
    'Όροι Χρήσης της ιστοσελίδας της Χαράλαμπος Μορφάκης Λίμιτεδ (HE 9720), Μενεού, Λάρνακα, Κύπρος.'
);
$activeNav = 'terms';

require_once __DIR__ . '/../includes/header.php';
?>

<div class="section section-cream" style="padding-top:clamp(3rem, 5vw, 4rem); padding-bottom:2rem; border-bottom:1px solid var(--border-subtle);">
    <div class="container" style="max-width:800px;">
        <span class="section-eyebrow"><?= e(t('Legal Information', 'Νομικές Πληροφορίες')) ?></span>
        <h1 style="font-family:var(--font-heading); font-size:clamp(2rem, 3.5vw, 2.75rem); font-weight:800; line-height:1.15; margin-bottom:0.5rem;">
            <?= e(t('Terms of Use', 'Όροι Χρήσης')) ?>
        </h1>
        <p style="color:var(--text-muted); font-size:0.9375rem;">
            <?= e(t(COMPANY_LEGAL_NAME_EN . ' · Registration No. ' . COMPANY_REG_NO . ' · Last Updated: December 2026', COMPANY_LEGAL_NAME_EL . ' · Αρ. Εγγραφής ' . COMPANY_REG_NO . ' · Τελευταία Ενημέρωση: Δεκέμβριος 2026')) ?>
        </p>
    </div>
</div>

<section class="section section-white">
    <div class="container" style="max-width:800px;">
        <div style="font-size:1rem; color:var(--text-main); line-height:1.75; display:flex; flex-direction:column; gap:1.75rem;">
            <div>
                <h2 style="font-family:var(--font-heading); font-size:1.35rem; font-weight:700; margin-bottom:0.5rem;">
                    1. <?= e(t('Website Purpose & Information Only', 'Σκοπός Ιστοσελίδας')) ?>
                </h2>
                <p style="color:var(--text-muted);">
                    <?= e(t(
                        'This website is operated by Charalampos Morphakis Limited (' . COMPANY_REG_NO . ') to present our product range and facilitate general and trade enquiries. No online sales, checkout, or binding price offers take place on this site.',
                        'Η παρούσα ιστοσελίδα λειτουργεί από την εταιρεία Χαράλαμπος Μορφάκης Λίμιτεδ (' . COMPANY_REG_NO . ') για την παρουσίαση της γκάμας προϊόντων μας και την υποβολή γενικών ή εμπορικών ερωτημάτων. Δεν πραγματοποιούνται ηλεκτρονικές πωλήσεις ή δεσμευτικές προσφορές τιμών μέσω της ιστοσελίδας.'
                    )) ?>
                </p>
            </div>

            <div>
                <h2 style="font-family:var(--font-heading); font-size:1.35rem; font-weight:700; margin-bottom:0.5rem;">
                    2. <?= e(t('Intellectual Property', 'Πνευματική Ιδιοκτησία')) ?>
                </h2>
                <p style="color:var(--text-muted);">
                    <?= e(t(
                        'All Morphakis brand marks, logos, product label artwork, catalogue PDFs, and photography displayed on this website belong to Charalampos Morphakis Limited or are used with permission. Reproduction or commercial redistribution without written consent is not permitted.',
                        'Όλα τα εμπορικά σήματα Μορφάκης, τα λογότυπα, οι ετικέτες προϊόντων, οι κατάλογοι PDF και το φωτογραφικό υλικό της ιστοσελίδας ανήκουν στη Χαράλαμπος Μορφάκης Λίμιτεδ. Απαγορεύεται η αναπαραγωγή ή εμπορική αναδιανομή χωρίς γραπτή άδεια.'
                    )) ?>
                </p>
            </div>

            <div>
                <h2 style="font-family:var(--font-heading); font-size:1.35rem; font-weight:700; margin-bottom:0.5rem;">
                    3. <?= e(t('Product Information & Trade Enquiries', 'Στοιχεία Προϊόντων & Εμπορικά Αιτήματα')) ?>
                </h2>
                <p style="color:var(--text-muted);">
                    <?= e(t(
                        'Product names, descriptions, and pack sizes are provided for general reference based on our product catalogues and may change subject to seasonal availability and packaging updates. Submitting an enquiry does not create a binding supply contract; commercial terms are agreed separately in writing with our office.',
                        'Οι ονομασίες, οι περιγραφές και τα μεγέθη συσκευασίας παρέχονται ενημερωτικά με βάση τους καταλόγους μας και ενδέχεται να μεταβάλλονται ανάλογα με την εποχική διαθεσιμότητα και τις συσκευασίες. Η υποβολή αιτήματος δεν συνιστά δεσμευτική σύμβαση — οι εμπορικοί όροι συμφωνούνται χωριστά εγγράφως.'
                    )) ?>
                </p>
            </div>

            <div>
                <h2 style="font-family:var(--font-heading); font-size:1.35rem; font-weight:700; margin-bottom:0.5rem;">
                    4. <?= e(t('Permitted Use & Liability', 'Αποδεκτή Χρήση & Ευθύνη')) ?>
                </h2>
                <p style="color:var(--text-muted);">
                    <?= e(t(
                        'You agree not to misuse the website forms, submit automated spam, or attempt to disrupt server availability. While we take reasonable care to keep information accurate and available, this website is provided as-is without warranties of uninterrupted operation.',
                        'Αποδέχεστε να μη γίνεται κατάχρηση των φορμών επικοινωνίας, αποστολή αυτοματοποιημένων μηνυμάτων ή προσπάθεια παρεμπόδισης της λειτουργίας του διακομιστή. Καταβάλλουμε κάθε εύλογη προσπάθεια για την ακρίβεια των στοιχείων, χωρίς εγγύηση αδιάλειπτης λειτουργίας.'
                    )) ?>
                </p>
            </div>

            <div>
                <h2 style="font-family:var(--font-heading); font-size:1.35rem; font-weight:700; margin-bottom:0.5rem;">
                    5. <?= e(t('Governing Law & Contact', 'Εφαρμοστέο Δίκαιο & Επικοινωνία')) ?>
                </h2>
                <p style="color:var(--text-muted);">
                    <?= e(t(
                        'These terms are governed by the laws of the Republic of Cyprus, and the Courts of the Republic of Cyprus have exclusive jurisdiction. Questions regarding these terms or intellectual property may be sent to ' . COMPANY_EMAIL . '.',
                        'Οι παρόντες όροι διέπονται από το δίκαιο της Κυπριακής Δημοκρατίας με αποκλειστική δικαιοδοσία των κυπριακών δικαστηρίων. Για ερωτήσεις σχετικά με τους όρους χρήσης, επικοινωνήστε στο ' . COMPANY_EMAIL . '.'
                    )) ?>
                </p>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
