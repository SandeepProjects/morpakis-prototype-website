<?php
/**
 * MORPHAKIS CYPRIOT FOODS — CONTACT & ENQUIRIES
 * Confirmed contact details + bilingual contact form with product prefill
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

$pageTitle = t('Contact Us', 'Επικοινωνία') . ' | ' . SITE_NAME;
$pageDescription = t(
    'Contact Charalampos Morphakis Limited in Meneou, Larnaca, Cyprus. Telephone ' . COMPANY_PHONE . ', fax ' . COMPANY_FAX . ', email ' . COMPANY_EMAIL . '.',
    'Επικοινωνήστε με τη Χαράλαμπος Μορφάκης Λίμιτεδ στο Μενεού Λάρνακας. Τηλέφωνο ' . COMPANY_PHONE . ', φαξ ' . COMPANY_FAX . ', email ' . COMPANY_EMAIL . '.'
);
$activeNav = 'contact';

// Pre-fill from query parameter if directed from a product page
$prefillProductSlug = trim((string)($_GET['product'] ?? ''));
$prefillProduct = $prefillProductSlug !== '' ? find_product_by_slug($prefillProductSlug) : null;
$prefillName = $prefillProduct
    ? (CURRENT_LANG === 'el' ? $prefillProduct['name_el'] : $prefillProduct['name_en'])
    : '';

// Flash messages & field errors
$flashSuccess = $_SESSION['flash_success'] ?? null;
$flashError = $_SESSION['flash_error'] ?? null;
$formData = $_SESSION['form_data'] ?? [];
$fieldErrors = $_SESSION['form_errors'] ?? [];
unset($_SESSION['flash_success'], $_SESSION['flash_error'], $_SESSION['form_data'], $_SESSION['form_errors']);

record_form_render_time('contact');

$selectedCategory = (string)($formData['category'] ?? ($prefillName !== '' ? 'product' : 'general'));

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Header -->
<div class="section section-cream" style="padding-top:clamp(3rem, 6vw, 5rem); padding-bottom:2.5rem; border-bottom:1px solid var(--border-subtle);">
    <div class="container" style="max-width:900px; text-align:center;">
        <span class="section-eyebrow"><?= e(t('Get in Touch', 'Επικοινωνήστε Μαζί μας')) ?></span>
        <h1 style="font-family:var(--font-heading); font-size:clamp(2.25rem, 4.5vw, 3.5rem); font-weight:800; line-height:1.15; margin-bottom:1rem;">
            <?= e(t('Contact Charalampos Morphakis Ltd', 'Επικοινωνία με τη Μορφάκης Λτδ')) ?>
        </h1>
        <p style="font-size:1.125rem; color:var(--text-muted); line-height:1.7;">
            <?= e(t(
                'Have a question about our products, pack sizes, or stockists? Send us a message or reach our office in Meneou, Larnaca directly.',
                'Έχετε ερώτηση για τα προϊόντα, τις συσκευασίες ή τα σημεία διάθεσης; Στείλτε μας μήνυμα ή επικοινωνήστε απευθείας με το γραφείο μας στο Μενεού.'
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
                <h2 style="font-family:var(--font-heading); font-size:1.5rem; font-weight:700; margin-bottom:1.5rem;">
                    <?= e(t('Company Office', 'Στοιχεία Επικοινωνίας')) ?>
                </h2>

                <div style="display:flex; flex-direction:column; gap:1.5rem; margin-bottom:2.5rem;">
                    <!-- Address -->
                    <div style="display:flex; gap:1rem; align-items:flex-start;">
                        <div style="width:44px; height:44px; border-radius:var(--radius-sm); background:var(--bg-cream-soft); display:flex; align-items:center; justify-content:center; flex-shrink:0; border:1px solid var(--border-subtle);">
                            <img src="<?= asset('/assets/icons/location.svg') ?>" width="20" height="20" alt="" aria-hidden="true">
                        </div>
                        <div>
                            <strong style="display:block; font-size:0.875rem; text-transform:uppercase; letter-spacing:0.05em; color:var(--text-light); margin-bottom:0.25rem;">
                                <?= e(t('Address', 'Διεύθυνση')) ?>
                            </strong>
                            <span style="font-size:1rem; color:var(--text-main); line-height:1.5;">
                                <?= e(t(COMPANY_LEGAL_NAME_EN, COMPANY_LEGAL_NAME_EL)) ?><br>
                                <?= e(t(COMPANY_ADDRESS_EN, COMPANY_ADDRESS_EL)) ?>
                            </span>
                        </div>
                    </div>

                    <!-- Telephone -->
                    <div style="display:flex; gap:1rem; align-items:flex-start;">
                        <div style="width:44px; height:44px; border-radius:var(--radius-sm); background:var(--bg-cream-soft); display:flex; align-items:center; justify-content:center; flex-shrink:0; border:1px solid var(--border-subtle);">
                            <img src="<?= asset('/assets/icons/phone.svg') ?>" width="20" height="20" alt="" aria-hidden="true">
                        </div>
                        <div>
                            <strong style="display:block; font-size:0.875rem; text-transform:uppercase; letter-spacing:0.05em; color:var(--text-light); margin-bottom:0.25rem;">
                                <?= e(t('Telephone', 'Τηλέφωνο')) ?>
                            </strong>
                            <a href="tel:<?= str_replace(' ', '', COMPANY_PHONE) ?>" style="font-size:1.125rem; font-weight:700; color:var(--color-crimson);">
                                <?= COMPANY_PHONE ?>
                            </a>
                        </div>
                    </div>

                    <!-- Fax -->
                    <div style="display:flex; gap:1rem; align-items:flex-start;">
                        <div style="width:44px; height:44px; border-radius:var(--radius-sm); background:var(--bg-cream-soft); display:flex; align-items:center; justify-content:center; flex-shrink:0; border:1px solid var(--border-subtle);">
                            <img src="<?= asset('/assets/icons/fax.svg') ?>" width="20" height="20" alt="" aria-hidden="true">
                        </div>
                        <div>
                            <strong style="display:block; font-size:0.875rem; text-transform:uppercase; letter-spacing:0.05em; color:var(--text-light); margin-bottom:0.25rem;">
                                <?= e(t('Fax', 'Φαξ')) ?>
                            </strong>
                            <span style="font-size:1rem; color:var(--text-main);">
                                <?= COMPANY_FAX ?>
                            </span>
                        </div>
                    </div>

                    <!-- Email -->
                    <div style="display:flex; gap:1rem; align-items:flex-start;">
                        <div style="width:44px; height:44px; border-radius:var(--radius-sm); background:var(--bg-cream-soft); display:flex; align-items:center; justify-content:center; flex-shrink:0; border:1px solid var(--border-subtle);">
                            <img src="<?= asset('/assets/icons/mail.svg') ?>" width="20" height="20" alt="" aria-hidden="true">
                        </div>
                        <div>
                            <strong style="display:block; font-size:0.875rem; text-transform:uppercase; letter-spacing:0.05em; color:var(--text-light); margin-bottom:0.25rem;">
                                <?= e(t('Email Address', 'Ηλεκτρονικό Ταχυδρομείο')) ?>
                            </strong>
                            <a href="mailto:<?= COMPANY_EMAIL ?>" style="font-size:1rem; font-weight:600; color:var(--text-main);">
                                <?= COMPANY_EMAIL ?>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Registration & Visit Note -->
                <div style="background:var(--bg-cream-soft); border:1px solid var(--border-subtle); border-radius:var(--radius-md); padding:1.5rem;">
                    <div style="display:flex; align-items:center; gap:0.5rem; font-size:0.875rem; font-weight:700; color:var(--text-main); margin-bottom:0.5rem;">
                        <img src="<?= asset('/assets/icons/clock.svg') ?>" width="16" height="16" alt="" aria-hidden="true">
                        <span><?= e(t('Visits & Collections', 'Επισκέψεις & Παραλαβές')) ?></span>
                    </div>
                    <p style="font-size:0.875rem; color:var(--text-muted); line-height:1.6; margin-bottom:1rem;">
                        <?= e(t(
                            'Please call or email in advance before visiting our facility in Meneou to confirm office hours and directions.',
                            'Παρακαλούμε επικοινωνήστε τηλεφωνικά ή μέσω email πριν επισκεφθείτε τις εγκαταστάσεις μας στο Μενεού για επιβεβαίωση ωρών και οδηγιών πρόσβασης.'
                        )) ?>
                    </p>
                    <div style="font-size:0.8125rem; color:var(--text-muted); border-top:1px solid var(--border-subtle); padding-top:0.75rem;">
                        <?= e(t('Company Registration:', 'Αριθμός Εγγραφής:')) ?> <strong><?= COMPANY_REG_NO ?></strong>
                        <?= e(t('(Cyprus Registrar of Companies)', '(Έφορος Εταιρειών Κύπρου)')) ?>
                    </div>
                </div>
            </div>

            <!-- Right: Interactive Contact Form -->
            <div id="contactForm" style="background:var(--surface-card); border:1px solid var(--border-subtle); border-radius:var(--radius-lg); padding:clamp(1.75rem, 4vw, 2.5rem); box-shadow:var(--shadow-md);">
                <h2 style="font-family:var(--font-heading); font-size:1.5rem; font-weight:700; margin-bottom:0.5rem;">
                    <?= e(t('Send Us a Message', 'Στείλτε μας Μήνυμα')) ?>
                </h2>
                <p style="color:var(--text-muted); font-size:0.9375rem; margin-bottom:1.5rem;">
                    <?= e(t('Fill out the form below and our office will reply as soon as possible.', 'Συμπληρώστε τη φόρμα και το γραφείο μας θα σας απαντήσει το συντομότερο δυνατό.')) ?>
                </p>

                <!-- Flash Alert Messages -->
                <?php if ($flashSuccess): ?>
                    <div class="alert alert-success" role="status" aria-live="polite">
                        <img src="<?= asset('/assets/icons/check.svg') ?>" width="20" height="20" alt="" aria-hidden="true" style="flex-shrink:0; margin-top:2px;">
                        <div><?= e($flashSuccess) ?></div>
                    </div>
                <?php endif; ?>

                <?php if ($flashError): ?>
                    <div class="alert alert-error" role="alert">
                        <div><?= e($flashError) ?></div>
                    </div>
                <?php endif; ?>

                <form action="<?= url('/handlers/contact-submit.php') ?>" method="POST" class="js-disable-on-submit" novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="form_type" value="contact">

                    <!-- Honeypot Anti-Spam Field -->
                    <div style="display:none;" aria-hidden="true">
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

                    <button type="submit" class="btn btn-primary" style="width:100%; padding:0.85rem; font-size:1rem;" data-submitting-label="<?= e(t('Sending...', 'Αποστολή...')) ?>">
                        <?= e(t('Send Message', 'Αποστολή Μηνύματος')) ?> →
                    </button>

                    <p class="form-help" style="margin-top:0.85rem; text-align:center;">
                        <?= e(t('By submitting this form, you agree that we may process your details to answer your enquiry as described in our', 'Με την υποβολή της φόρμας συμφωνείτε στην επεξεργασία των στοιχείων σας για την απάντηση του αιτήματός σας σύμφωνα με την')) ?>
                        <a href="<?= url('/privacy.php') ?>" style="text-decoration:underline; color:var(--color-crimson);"><?= e(t('Privacy Policy', 'Πολιτική Απορρήτου')) ?></a>.
                    </p>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
