<?php
/**
 * MORPHAKIS CYPRIOT FOODS — ANIMATED ENQUIRY CONFIRMATION CARD
 * Renders after Contact or Wholesale submission with drawn SVG medallion,
 * copyable reference code, honest staging-mode disclosure, and next-step timeline.
 * Expects $flashSubmission = ['status' => 'sent'|'staged', 'reference' => string, 'name' => string, 'email' => string, 'form_type' => string]
 */
declare(strict_types=1);

if (!isset($flashSubmission) || !is_array($flashSubmission)) {
    return;
}

$_subStatus = $flashSubmission['status'] ?? 'sent';
$_subIsStaged = $_subStatus === 'staged';
$_subRef = (string)($flashSubmission['reference'] ?? '');
$_subName = (string)($flashSubmission['name'] ?? '');
$_subEmail = (string)($flashSubmission['email'] ?? '');
$_subType = (string)($flashSubmission['form_type'] ?? 'contact');

$_headingText = $_subIsStaged
    ? t('Enquiry Recorded in Staging Preview', 'Το Αίτημα Καταχωρήθηκε (Δοκιμαστική Λειτουργία)')
    : ($_subType === 'wholesale'
        ? t('Wholesale Enquiry Delivered', 'Το Αίτημα Χονδρικής Εστάλη')
        : t('Message Delivered to Morphakis', 'Το Μήνυμά σας Εστάλη στη Μορφάκης'));

$_greetingText = $_subName !== ''
    ? t('Thank you, ' . $_subName . '.', 'Ευχαριστούμε, ' . $_subName . '.')
    : t('Thank you for reaching out.', 'Ευχαριστούμε για την επικοινωνία.');

$_bodyText = $_subIsStaged
    ? t(
        'Your enquiry was validated and safely saved to our local enquiry log. Because this preview runs in staging mode, live email dispatch to ' . COMPANY_EMAIL . ' is paused.',
        'Το αίτημά σας επικυρώθηκε και αποθηκεύτηκε με ασφάλεια στο τοπικό αρχείο καταγραφής. Επειδή η προεπισκόπηση τρέχει σε δοκιμαστική λειτουργία, η αποστολή live email προς το ' . COMPANY_EMAIL . ' είναι απενεργοποιημένη.'
    )
    : t(
        'Your enquiry has been transmitted to our Kiti office inbox' . ($_subEmail !== '' ? ' and we will reply to ' . $_subEmail : '') . ' as soon as possible.',
        'Το αίτημά σας διαβιβάστηκε στο γραφείο μας στο Κίτι' . ($_subEmail !== '' ? ' και θα απαντήσουμε στο ' . $_subEmail : '') . ' το συντομότερο δυνατό.'
    );

$_anotherAnchor = $_subType === 'wholesale' ? '#wholesaleFormElement' : '#contactFormElement';
?>
<div id="submissionConfirmation"
     class="confirmation-card<?= $_subIsStaged ? ' confirmation-card--staged' : '' ?>"
     role="status"
     aria-live="polite"
     tabindex="-1">

    <div class="confirmation-visual" aria-hidden="true">
        <div class="confirmation-halo"></div>
        <svg class="confirmation-svg" viewBox="0 0 88 88" width="88" height="88" fill="none">
            <circle class="confirm-ring-dashed" cx="44" cy="44" r="41" stroke-width="1.75" stroke-dasharray="4 5" stroke-linecap="round"/>
            <circle class="confirm-circle" cx="44" cy="44" r="34" stroke-width="3" stroke-linecap="round"/>
            <path class="confirm-check" d="M29 45.5L39.5 55.5L60 34.5" stroke-width="3.75" stroke-linecap="round" stroke-linejoin="round"/>
            <path class="confirm-spark confirm-spark--1" d="M44 4V10" stroke-width="2" stroke-linecap="round"/>
            <path class="confirm-spark confirm-spark--2" d="M76 20L71 24" stroke-width="2" stroke-linecap="round"/>
            <path class="confirm-spark confirm-spark--3" d="M12 20L17 24" stroke-width="2" stroke-linecap="round"/>
        </svg>
    </div>

    <div class="confirmation-status-row">
        <span class="confirmation-status-label">
            <?= e($_subIsStaged ? t('Staging preview mode', 'Δοκιμαστική προεπισκόπηση') : t('Confirmed & logged', 'Επιβεβαιωμένη αποστολή')) ?>
        </span>
    </div>

    <h3 class="confirmation-title"><?= e($_headingText) ?></h3>
    <p class="confirmation-lead">
        <strong><?= e($_greetingText) ?></strong> <?= e($_bodyText) ?>
    </p>

    <?php if ($_subRef !== ''): ?>
        <div class="confirmation-ref-bar">
            <span class="confirmation-ref-label"><?= e(t('Reference code', 'Κωδικός αναφοράς')) ?></span>
            <code class="confirmation-ref-code" id="confirmationRefCode"><?= e($_subRef) ?></code>
            <button type="button"
                    class="btn btn-secondary btn-sm confirmation-copy-btn"
                    data-copy-target="confirmationRefCode"
                    data-copied-label="<?= e(t('Copied', 'Αντιγράφηκε')) ?>">
                <?= e(t('Copy code', 'Αντιγραφή')) ?>
            </button>
        </div>
    <?php endif; ?>

    <ol class="confirmation-steps" aria-label="<?= e(t('What happens next', 'Επόμενα βήματα')) ?>">
        <li class="confirmation-step confirmation-step--done">
            <span class="step-marker" aria-hidden="true">1</span>
            <div>
                <strong><?= e(t('Enquiry recorded', 'Καταχώρηση αιτήματος')) ?></strong>
                <span><?= e(t('Saved with reference ' . $_subRef, 'Αποθηκεύτηκε με κωδικό ' . $_subRef)) ?></span>
            </div>
        </li>
        <li class="confirmation-step">
            <span class="step-marker" aria-hidden="true">2</span>
            <div>
                <strong><?= e(t('Office review', 'Έλεγχος αιτήματος')) ?></strong>
                <span><?= e(t('Morphakis team in Kiti', 'Ομάδα Μορφάκης, Κίτι')) ?></span>
            </div>
        </li>
        <li class="confirmation-step">
            <span class="step-marker" aria-hidden="true">3</span>
            <div>
                <strong><?= e(t('Direct response', 'Άμεση απάντηση')) ?></strong>
                <span><?= e(t('Or call ' . COMPANY_PHONE, 'Ή καλέστε στο ' . COMPANY_PHONE)) ?></span>
            </div>
        </li>
    </ol>

    <div class="cta-row confirmation-actions">
        <a href="<?= e($_anotherAnchor) ?>" class="btn btn-secondary btn-sm js-focus-form">
            <?= e(t('Send another enquiry', 'Αποστολή νέου αιτήματος')) ?>
        </a>
        <a href="<?= url('/products.php') ?>" class="btn btn-primary btn-sm">
            <span><?= e(t('Browse products', 'Κατάλογος προϊόντων')) ?></span>
            <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" class="icon-light" width="15" height="15" alt="" aria-hidden="true">
        </a>
    </div>
</div>
