<?php
/**
 * MORPHAKIS CYPRIOT FOODS — PRIVACY POLICY
 * Verified GDPR placeholder awaiting final client legal confirmation
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

$pageTitle = t('Privacy Policy', 'Πολιτική Απορρήτου') . ' | ' . SITE_NAME;
$pageDescription = t(
    'Privacy Policy and GDPR compliance statement for Charalampos Morphakis Limited (HE 9720).',
    'Πολιτική Απορρήτου και δήλωση συμμόρφωσης GDPR για τη Χαράλαμπος Μορφάκης Λτδ (HE 9720).'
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
            <?= e(t('Effective Date: January 2025 · Last Updated: 2026', 'Ημερομηνία Έναρξης: Ιανουάριος 2025')) ?>
        </p>
    </div>
</div>

<section class="section section-white">
    <div class="container" style="max-width:800px;">
        <!-- Client Sign-off Notice -->
        <div style="background:#fff9eb; border:1px solid #f0dc9e; border-radius:var(--radius-md); padding:1.25rem; margin-bottom:2.5rem; font-size:0.875rem; color:#6b5311; line-height:1.5;">
            <strong>⚠️ <?= e(t('Draft Note for Client Approval:', 'Σημείωση Προς Έγκριση Πελάτη:')) ?></strong>
            <?= e(t(
                'This document reflects standard GDPR compliance principles for Charalampos Morphakis Limited (HE 9720). Final legal wording is subject to client corporate legal counsel confirmation.',
                'Το παρόν έγγραφο αντικατοπτρίζει τα βασικά πρότυπα GDPR για την εταιρεία Χαράλαμπος Μορφάκης Λτδ (HE 9720). Το τελικό κείμενο υπόκειται σε έγκριση των νομικών συμβούλων του πελάτη.'
            )) ?>
        </div>

        <div style="font-size:1rem; color:var(--text-main); line-height:1.75; display:flex; flex-direction:column; gap:1.75rem;">
            <div>
                <h2 style="font-family:var(--font-heading); font-size:1.35rem; font-weight:700; margin-bottom:0.5rem;">
                    1. <?= e(t('Data Controller Information', 'Στοιχεία Υπευθύνου Επεξεργασίας')) ?>
                </h2>
                <p style="color:var(--text-muted);">
                    <?= e(t(
                        'The entity responsible for the collection and processing of personal data on this website is Charalampos Morphakis Limited (Registration No. HE 9720), located at 7000 Meneou, Larnaca District, Cyprus. You may contact our data protection team via email at ch.morphakis@cytanet.com.cy.',
                        'Υπεύθυνος επεξεργασίας δεδομένων είναι η εταιρεία ΧΑΡΑΛΑΜΠΟΣ ΜΟΡΦΑΚΗΣ ΛΙΜΙΤΕΔ (Αρ. Μητρώου HE 9720), με έδρα στο 7000 Μενεού, Επαρχία Λάρνακας, Κύπρος. Email επικοινωνίας: ch.morphakis@cytanet.com.cy.'
                    )) ?>
                </p>
            </div>

            <div>
                <h2 style="font-family:var(--font-heading); font-size:1.35rem; font-weight:700; margin-bottom:0.5rem;">
                    2. <?= e(t('Information We Collect', 'Προσωπικά Δεδομένα που Συλλέγουμε')) ?>
                </h2>
                <p style="color:var(--text-muted);">
                    <?= e(t(
                        'We collect information only when voluntarily submitted by you through our contact or wholesale inquiry forms. This includes: full name, business name, email address, telephone number, geographic delivery destination, and message content.',
                        'Συλλέγουμε μόνο τα δεδομένα που υποβάλλετε οικειοθελώς μέσω των φορμών επικοινωνίας και χονδρικής: ονοματεπώνυμο, επωνυμία επιχείρησης, διεύθυνση ηλεκτρονικού ταχυδρομείου, τηλέφωνο και περιεχόμενο αιτήματος.'
                    )) ?>
                </p>
            </div>

            <div>
                <h2 style="font-family:var(--font-heading); font-size:1.35rem; font-weight:700; margin-bottom:0.5rem;">
                    3. <?= e(t('Purpose and Legal Basis', 'Σκοπός & Νομική Βάση Επεξεργασίας')) ?>
                </h2>
                <p style="color:var(--text-muted);">
                    <?= e(t(
                        'Your information is processed exclusively to answer commercial inquiries, fulfill wholesale price list requests, or satisfy legal/tax obligations. We do not sell, rent, or share personal data with third-party marketing brokers.',
                        'Τα δεδομένα σας χρησιμοποιούνται αποκλειστικά για την απάντηση σε εμπορικά ερωτήματα, την αποστολή προσφορών χονδρικής και τη συμμόρφωση με φορολογικές υποχρεώσεις. Δεν πωλούμε ούτε διαβιβάζουμε δεδομένα σε τρίτους διαφημιστές.'
                    )) ?>
                </p>
            </div>

            <div>
                <h2 style="font-family:var(--font-heading); font-size:1.35rem; font-weight:700; margin-bottom:0.5rem;">
                    4. <?= e(t('Your Rights Under GDPR', 'Τα Δικαιώματά σας (GDPR)')) ?>
                </h2>
                <p style="color:var(--text-muted);">
                    <?= e(t(
                        'Under the EU General Data Protection Regulation (Regulation 2016/679), you have the right to request access to, rectification of, or erasure of your personal data, as well as the right to restrict or object to processing. To exercise these rights, please write to us at ch.morphakis@cytanet.com.cy.',
                        'Σύμφωνα με τον Γενικό Κανονισμό Προστασίας Δεδομένων της ΕΕ (GDPR 2016/679), έχετε δικαίωμα πρόσβασης, διόρθωσης, διαγραφής, περιορισμού ή εναντίωσης στην επεξεργασία των δεδομένων σας, αποστέλλοντας αίτημα στο ch.morphakis@cytanet.com.cy.'
                    )) ?>
                </p>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
