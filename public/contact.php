<?php
/**
 * MORPHAKIS CYPRIOT FOODS — CONTACT & ENQUIRIES
 * Confirmed contact details + bilingual contact form with product prefill
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

$pageTitle = t('Contact Us', 'Επικοινωνία') . ' | ' . SITE_NAME;
$pageDescription = t(
    'Contact Charalampos Morphakis Limited in Kiti, Larnaca, Cyprus. Telephone ' . COMPANY_PHONE . ', fax ' . COMPANY_FAX . ', email ' . COMPANY_EMAIL . '.',
    'Επικοινωνήστε με τη Χαράλαμπος Μορφάκης Λίμιτεδ στο Κίτι Λάρνακας. Τηλέφωνο ' . COMPANY_PHONE . ', φαξ ' . COMPANY_FAX . ', email ' . COMPANY_EMAIL . '.'
);
$activeNav = 'contact';

$prefillProductSlug = input_str($_GET, 'product');
$prefillProduct = $prefillProductSlug !== '' ? find_product_by_slug($prefillProductSlug) : null;
$prefillName = $prefillProduct
    ? (CURRENT_LANG === 'el' ? $prefillProduct['name_el'] : $prefillProduct['name_en'])
    : '';

$flashSubmission = $_SESSION['flash_submission'] ?? null;
$flashSuccess = $_SESSION['flash_success'] ?? null;
$flashError = $_SESSION['flash_error'] ?? null;
$formData = $_SESSION['form_data'] ?? [];
$fieldErrors = $_SESSION['form_errors'] ?? [];
unset($_SESSION['flash_submission'], $_SESSION['flash_success'], $_SESSION['flash_error'], $_SESSION['form_data'], $_SESSION['form_errors']);

record_form_render_time('contact');

$selectedCategory = (string)($formData['category'] ?? ($prefillName !== '' ? 'product' : 'general'));

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Header -->
<div class="page-hero">
    <div class="container">
        <nav aria-label="<?= e(t('Breadcrumbs', 'Πλοήγηση')) ?>" class="breadcrumbs">
            <a href="<?= url('/index.php') ?>"><?= e(t('Home', 'Αρχική')) ?></a>
            <span class="breadcrumbs-sep" aria-hidden="true">/</span>
            <span class="breadcrumbs-current"><?= e(t('Contact', 'Επικοινωνία')) ?></span>
        </nav>
        <h1 class="page-hero-title">
            <?= e(t('Contact Charalampos Morphakis Ltd', 'Επικοινωνία με τη Μορφάκης Λτδ')) ?>
        </h1>
        <p class="page-hero-lead">
            <?= e(t(
                'Questions about our products, pack sizes, or local stockists? Send a message or contact our office in Kiti, Larnaca directly.',
                'Έχετε ερώτηση για τα προϊόντα, τις συσκευασίες ή τα σημεία διάθεσης; Στείλτε μας μήνυμα ή επικοινωνήστε απευθείας με το γραφείο μας στο Κίτι.'
            )) ?>
        </p>
    </div>
</div>

<!-- Contact Info & Form Grid -->
<section class="section section-white">
    <div class="container">
        <div class="contact-layout-grid">
            <!-- Left: Contact Details -->
            <div>
                <h2 class="contact-column-title">
                    <?= e(t('Company office', 'Στοιχεία επικοινωνίας')) ?>
                </h2>

                <div class="contact-details-list">
                    <div class="contact-detail-row">
                        <div class="contact-icon-box">
                            <img src="<?= asset('/assets/icons/location.svg') ?>" width="20" height="20" alt="" aria-hidden="true">
                        </div>
                        <div>
                            <strong class="contact-detail-label"><?= e(t('Address', 'Διεύθυνση')) ?></strong>
                            <span class="contact-detail-value">
                                <?= e(t(COMPANY_LEGAL_NAME_EN, COMPANY_LEGAL_NAME_EL)) ?><br>
                                <?= e(t(COMPANY_ADDRESS_EN, COMPANY_ADDRESS_EL)) ?>
                            </span>
                        </div>
                    </div>

                    <div class="contact-detail-row">
                        <div class="contact-icon-box">
                            <img src="<?= asset('/assets/icons/phone.svg') ?>" width="20" height="20" alt="" aria-hidden="true">
                        </div>
                        <div>
                            <strong class="contact-detail-label"><?= e(t('Telephone', 'Τηλέφωνο')) ?></strong>
                            <a href="tel:<?= str_replace(' ', '', COMPANY_PHONE) ?>" class="contact-detail-phone">
                                <?= COMPANY_PHONE ?>
                            </a>
                        </div>
                    </div>

                    <div class="contact-detail-row">
                        <div class="contact-icon-box">
                            <img src="<?= asset('/assets/icons/fax.svg') ?>" width="20" height="20" alt="" aria-hidden="true">
                        </div>
                        <div>
                            <strong class="contact-detail-label"><?= e(t('Fax', 'Φαξ')) ?></strong>
                            <span class="contact-detail-value"><?= COMPANY_FAX ?></span>
                        </div>
                    </div>

                    <div class="contact-detail-row">
                        <div class="contact-icon-box">
                            <img src="<?= asset('/assets/icons/mail.svg') ?>" width="20" height="20" alt="" aria-hidden="true">
                        </div>
                        <div>
                            <strong class="contact-detail-label"><?= e(t('Email address', 'Ηλεκτρονικό ταχυδρομείο')) ?></strong>
                            <a href="mailto:<?= COMPANY_EMAIL ?>" class="contact-detail-value">
                                <?= COMPANY_EMAIL ?>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="contact-visit-card">
                    <div class="contact-visit-head">
                        <img src="<?= asset('/assets/icons/clock.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                        <span><?= e(t('Visits & collections', 'Επισκέψεις & παραλαβές')) ?></span>
                    </div>
                    <p class="contact-visit-copy">
                        <?= e(t(
                            'Please call or email in advance before visiting our facility in Kiti to confirm office hours and directions.',
                            'Παρακαλούμε επικοινωνήστε τηλεφωνικά ή μέσω email πριν επισκεφθείτε τις εγκαταστάσεις μας στο Κίτι για επιβεβαίωση ωρών και οδηγιών πρόσβασης.'
                        )) ?>
                    </p>
                    <div class="contact-reg-note">
                        <?= e(t('Company Registration:', 'Αριθμός Εγγραφής:')) ?> <strong><?= COMPANY_REG_NO ?></strong>
                        <?= e(t('(Cyprus Registrar of Companies)', '(Έφορος Εταιρειών Κύπρου)')) ?>
                    </div>
                </div>

                <div class="contact-visit-card">
                    <div class="contact-visit-head">
                        <img src="<?= asset('/assets/icons/file-text.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                        <span><?= e(t('Need wholesale terms or PDFs?', 'Χρειάζεστε όρους χονδρικής ή PDF;')) ?></span>
                    </div>
                    <p class="contact-visit-copy">
                        <?= e(t(
                            'For multi-case foodservice orders, catering buckets, or distributor supply, use our dedicated Wholesale Enquiry form.',
                            'Για εμπορικές παραγγελίες εστίασης, κουβάδες ή διανομή, χρησιμοποιήστε την ειδική φόρμα Αιτήματος Χονδρικής.'
                        )) ?>
                    </p>
                    <div class="cta-row">
                        <a href="<?= url('/wholesale.php#rfq') ?>" class="btn btn-secondary btn-sm">
                            <?= e(t('Open wholesale form', 'Φόρμα χονδρικής')) ?>
                            <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="15" height="15" alt="" aria-hidden="true">
                        </a>
                        <a href="<?= url('/products.php#catalogues') ?>" class="text-link-action">
                            <?= e(t('Catalogue PDFs', 'Κατάλογοι PDF')) ?>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right: Interactive Contact Form -->
            <div id="contactForm" class="form-card">
                <div class="form-card-header">
                    <h2 class="form-card-title"><?= e(t('Send a message', 'Στείλτε μας μήνυμα')) ?></h2>
                    <p class="form-card-subtitle">
                        <?= e(t('Fill out the form below and our office will reply as soon as possible.', 'Συμπληρώστε τη φόρμα και το γραφείο μας θα σας απαντήσει το συντομότερο δυνατό.')) ?>
                    </p>
                </div>

                <?php if ($flashSubmission): ?>
                    <?php require __DIR__ . '/../includes/submission-confirmation.php'; ?>
                <?php elseif ($flashSuccess): ?>
                    <div class="alert alert-success" role="status" aria-live="polite">
                        <img src="<?= asset('/assets/icons/check.svg') ?>" width="20" height="20" alt="" aria-hidden="true" class="icon-inline">
                        <div><?= e($flashSuccess) ?></div>
                    </div>
                <?php endif; ?>

                <?php if ($flashError): ?>
                    <div class="alert alert-error" role="alert">
                        <div><?= e($flashError) ?></div>
                    </div>
                <?php endif; ?>

                <form id="contactFormElement"
                      action="<?= url('/handlers/contact-submit.php') ?>"
                      method="POST"
                      class="js-disable-on-submit<?= $flashSubmission ? ' form-after-confirmation' : '' ?>"
                      data-err-required="<?= e(t('Please complete this required field.', 'Παρακαλούμε συμπληρώστε αυτό το υποχρεωτικό πεδίο.')) ?>"
                      data-err-email="<?= e(t('Please enter a valid email address.', 'Παρακαλούμε εισάγετε έγκυρη διεύθυνση email.')) ?>"
                      novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="form_type" value="contact">

                    <!-- Honeypot Anti-Spam Field -->
                    <div class="is-hidden" aria-hidden="true">
                        <label for="website_hp_contact"><?= e(t('Leave this field blank', 'Αφήστε αυτό το πεδίο κενό')) ?></label>
                        <input type="text" id="website_hp_contact" name="website_hp" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="c_name" class="form-label"><?= e(t('Your Name *', 'Το Όνομά σας *')) ?></label>
                            <input type="text"
                                   id="c_name"
                                   name="name"
                                   class="form-control"
                                   autocomplete="name"
                                   required
                                   aria-required="true"
                                   <?= isset($fieldErrors['name']) ? 'aria-invalid="true" aria-describedby="c_name_err"' : '' ?>
                                   value="<?= e($formData['name'] ?? '') ?>"
                                   placeholder="<?= e(t('e.g. Andreas Christou', 'π.χ. Ανδρέας Χρίστου')) ?>">
                            <?php if (isset($fieldErrors['name'])): ?>
                                <div id="c_name_err" class="field-error"><?= e($fieldErrors['name']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label for="c_email" class="form-label"><?= e(t('Email Address *', 'Διεύθυνση Email *')) ?></label>
                            <input type="email"
                                   id="c_email"
                                   name="email"
                                   class="form-control"
                                   autocomplete="email"
                                   required
                                   aria-required="true"
                                   <?= isset($fieldErrors['email']) ? 'aria-invalid="true" aria-describedby="c_email_err"' : '' ?>
                                   value="<?= e($formData['email'] ?? '') ?>"
                                   placeholder="<?= e(t('name@domain.com', 'name@domain.com')) ?>">
                            <?php if (isset($fieldErrors['email'])): ?>
                                <div id="c_email_err" class="field-error"><?= e($fieldErrors['email']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="c_phone" class="form-label"><?= e(t('Phone Number', 'Τηλέφωνο')) ?></label>
                            <input type="tel"
                                   id="c_phone"
                                   name="phone"
                                   class="form-control"
                                   autocomplete="tel"
                                   <?= isset($fieldErrors['phone']) ? 'aria-invalid="true" aria-describedby="c_phone_err"' : '' ?>
                                   value="<?= e($formData['phone'] ?? '') ?>"
                                   placeholder="+357 ...">
                            <?php if (isset($fieldErrors['phone'])): ?>
                                <div id="c_phone_err" class="field-error"><?= e($fieldErrors['phone']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label for="c_category" class="form-label"><?= e(t('Enquiry Subject', 'Θέμα Επικοινωνίας')) ?></label>
                            <select id="c_category" name="category" class="form-control">
                                <option value="general" <?= $selectedCategory === 'general' ? 'selected' : '' ?>><?= e(t('General Enquiry', 'Γενική Ερώτηση')) ?></option>
                                <option value="product" <?= $selectedCategory === 'product' ? 'selected' : '' ?>><?= e(t('Product Information', 'Πληροφορίες Προϊόντος')) ?></option>
                                <option value="wholesale" <?= $selectedCategory === 'wholesale' ? 'selected' : '' ?>><?= e(t('Wholesale / Catering Supply', 'Χονδρική / Εστίαση')) ?></option>
                                <option value="other" <?= $selectedCategory === 'other' ? 'selected' : '' ?>><?= e(t('Other', 'Άλλο Θέμα')) ?></option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="c_product" class="form-label"><?= e(t('Product of Interest (Optional)', 'Προϊόν Ενδιαφέροντος (Προαιρετικό)')) ?></label>
                        <input type="text"
                               id="c_product"
                               name="product_interest"
                               class="form-control"
                               value="<?= e($formData['product_interest'] ?? $prefillName) ?>"
                               placeholder="<?= e(t('e.g. Pickled Gherkins, Mosphilo Jelly...', 'π.χ. Αγγουράκια Ξυδάτα, Ζελέ Μόσφιλο...')) ?>">
                    </div>

                    <div class="form-group">
                        <label for="c_message" class="form-label"><?= e(t('Message *', 'Μήνυμα *')) ?></label>
                        <textarea id="c_message"
                                  name="message"
                                  class="form-control"
                                  rows="5"
                                  required
                                  aria-required="true"
                                  <?= isset($fieldErrors['message']) ? 'aria-invalid="true" aria-describedby="c_message_err"' : '' ?>
                                  placeholder="<?= e(t('How can we help you?', 'Πώς μπορούμε να σας εξυπηρετήσουμε;')) ?>"><?= e($formData['message'] ?? '') ?></textarea>
                        <?php if (isset($fieldErrors['message'])): ?>
                            <div id="c_message_err" class="field-error"><?= e($fieldErrors['message']) ?></div>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block btn-lg btn-submit-animated" data-submitting-label="<?= e(t('Sending message...', 'Αποστολή μηνύματος...')) ?>">
                        <span class="btn-spinner" aria-hidden="true"></span>
                        <span class="btn-label"><?= e(t('Send message', 'Αποστολή μηνύματος')) ?></span>
                        <img src="<?= asset('/assets/icons/arrow-right.svg') ?>" width="16" height="16" alt="" aria-hidden="true" class="btn-arrow-icon">
                    </button>

                    <p class="form-help">
                        <?= e(t('By submitting this form, you agree that we may process your details to answer your enquiry as described in our', 'Με την υποβολή της φόρμας συμφωνείτε στην επεξεργασία των στοιχείων σας για την απάντηση του αιτήματός σας σύμφωνα με την')) ?>
                        <a href="<?= url('/privacy.php') ?>"><?= e(t('Privacy Policy', 'Πολιτική Απορρήτου')) ?></a>.
                    </p>
                </form>
            </div>
        </div>
    </div>
</section>

<script type="application/ld+json">
<?= render_breadcrumb_schema([
    ['name' => t('Home', 'Αρχική'), 'url' => '/index.php'],
    ['name' => t('Contact', 'Επικοινωνία'), 'url' => '/contact.php'],
]) ?>
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
