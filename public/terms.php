<?php
/**
 * MORPHAKIS CYPRIOT FOODS — TERMS OF USE
 * Verified legal placeholder awaiting final client confirmation
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

$pageTitle = t('Terms of Use', 'Όροι Χρήσης') . ' | ' . SITE_NAME;
$pageDescription = t(
    'Terms of Use for the website of Charalampos Morphakis Limited (HE 9720).',
    'Όροι Χρήσης της ιστοσελίδας της Χαράλαμπος Μορφάκης Λτδ (HE 9720).'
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
            <?= e(t('Charalampos Morphakis Limited · Registration No. HE 9720', 'Χαράλαμπος Μορφάκης Λίμιτεδ · Αριθμός Εγγραφής HE 9720')) ?>
        </p>
    </div>
</div>

<section class="section section-white">
    <div class="container" style="max-width:800px;">
        <!-- Client Sign-off Notice -->
        <div style="background:#fff9eb; border:1px solid #f0dc9e; border-radius:var(--radius-md); padding:1.25rem; margin-bottom:2.5rem; font-size:0.875rem; color:#6b5311; line-height:1.5;">
            <strong>⚠️ <?= e(t('Draft Note for Client Approval:', 'Σημείωση Προς Έγκριση Πελάτη:')) ?></strong>
            <?= e(t(
                'This document sets forth standard website terms for Charalampos Morphakis Limited. Final legal terms are subject to client corporate approval.',
                'Το παρόν έγγραφο καθορίζει τους γενικούς όρους χρήσης για τη Χαράλαμπος Μορφάκης Λτδ. Οι τελικοί όροι υπόκεινται σε έγκριση του πελάτη.'
            )) ?>
        </div>

        <div style="font-size:1rem; color:var(--text-main); line-height:1.75; display:flex; flex-direction:column; gap:1.75rem;">
            <div>
                <h2 style="font-family:var(--font-heading); font-size:1.35rem; font-weight:700; margin-bottom:0.5rem;">
                    1. <?= e(t('Ownership and Intellectual Property', 'Πνευματική Ιδιοκτησία & Εμπορικά Σήματα')) ?>
                </h2>
                <p style="color:var(--text-muted);">
                    <?= e(t(
                        'All brand names, trademarks, Morphakis logos, product label designs, catalogue artwork, and photography displayed on this site are the exclusive property of Charalampos Morphakis Limited (HE 9720) or licensed to it. Unauthorized reproduction, modification, or distribution is prohibited.',
                        'Όλα τα εμπορικά σήματα, τα λογότυπα Μορφάκης, οι ετικέτες προϊόντων και το φωτογραφικό υλικό αποτελούν αποκλειστική ιδιοκτησία της Χαράλαμπος Μορφάκης Λίμιτεδ (HE 9720). Απαγορεύεται η αναπαραγωγή ή τροποποίηση χωρίς γραπτή άδεια.'
                    )) ?>
                </p>
            </div>

            <div>
                <h2 style="font-family:var(--font-heading); font-size:1.35rem; font-weight:700; margin-bottom:0.5rem;">
                    2. <?= e(t('Product Catalogue Accuracy', 'Ακρίβεια Στοιχείων Καταλόγου')) ?>
                </h2>
                <p style="color:var(--text-muted);">
                    <?= e(t(
                        'Product names, packaging formats, and weight specifications presented on this website are extracted directly from official Morphakis product catalogues. Pack sizes and packaging materials may vary based on agricultural harvest variations or wholesale client specifications.',
                        'Τα στοιχεία και οι συσκευασίες των προϊόντων βασίζονται στους επίσημους καταλόγους της εταιρείας. Οι συσκευασίες ενδέχεται να τροποποιούνται ανάλογα με τη σοδειά ή ειδικές απαιτήσεις χονδρικής.'
                    )) ?>
                </p>
            </div>

            <div>
                <h2 style="font-family:var(--font-heading); font-size:1.35rem; font-weight:700; margin-bottom:0.5rem;">
                    3. <?= e(t('Wholesale Quotes and Inquiries', 'Προσφορές & Εμπορικά Αιτήματα')) ?>
                </h2>
                <p style="color:var(--text-muted);">
                    <?= e(t(
                        'Submission of a Wholesale Request for Quotation (RFQ) does not constitute a legally binding commercial contract until confirmed in writing with an official pro-forma invoice and signed sales confirmation from Charalampos Morphakis Limited.',
                        'Η υποβολή αιτήματος προσφοράς χονδρικής δεν συνιστά δεσμευτική σύμβαση μέχρι την έκδοση επίσημου τιμολογίου (pro-forma) και επιβεβαίωση παραγγελίας.'
                    )) ?>
                </p>
            </div>

            <div>
                <h2 style="font-family:var(--font-heading); font-size:1.35rem; font-weight:700; margin-bottom:0.5rem;">
                    4. <?= e(t('Governing Law and Jurisdiction', 'Εφαρμοστέο Δίκαιο & Δικαιοδοσία')) ?>
                </h2>
                <p style="color:var(--text-muted);">
                    <?= e(t(
                        'These terms shall be governed by and construed in accordance with the laws of the Republic of Cyprus. Any disputes arising out of the use of this website shall be subject to the exclusive jurisdiction of the Courts of the Republic of Cyprus.',
                        'Οι παρόντες όροι διέπονται από το δίκαιο της Κυπριακής Δημοκρατίας. Οποιαδήποτε διαφορά υπάγεται στην αποκλειστική δικαιοδοσία των δικαστηρίων της Κύπρου.'
                    )) ?>
                </p>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
