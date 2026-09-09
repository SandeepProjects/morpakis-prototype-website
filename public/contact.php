<?php
/**
 * MORPHAKIS CYPRIOT FOODS — CONTACT & ENQUIRIES
 * Contact details, facility location, and secure form
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

$pageTitle = t('Contact Us', 'Επικοινωνία') . ' | ' . SITE_NAME;
$pageDescription = t(
    'Contact Charalampos Morphakis Limited in Meneou, Larnaca District, Cyprus. Phone +357 24 422749, email ch.morphakis@cytanet.com.cy.',
    'Επικοινωνήστε με τη Χαράλαμπος Μορφάκης Λτδ στο Μενεού Λάρνακας. Τηλέφωνο +357 24 422749, email ch.morphakis@cytanet.com.cy.'
);
$activeNav = 'contact';

// Flash messages
$flashSuccess = $_SESSION['flash_success'] ?? null;
$flashError = $_SESSION['flash_error'] ?? null;
$formData = $_SESSION['form_data'] ?? [];
unset($_SESSION['flash_success'], $_SESSION['flash_error'], $_SESSION['form_data']);

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Header -->
<div class="section section-cream" style="padding-top:clamp(3rem, 6vw, 5rem); padding-bottom:2.5rem; border-bottom:1px solid var(--border-subtle);">
    <div class="container" style="max-width:900px; text-align:center;">
        <span class="section-eyebrow"><?= e(t('Get in Touch', 'Ελάτε σε Επαφή')) ?></span>
        <h1 style="font-family:var(--font-heading); font-size:clamp(2.25rem, 4.5vw, 3.5rem); font-weight:800; line-height:1.15; margin-bottom:1rem;">
            <?= e(t('We Welcome Your Inquiries', 'Είμαστε στη Διάθεσή σας')) ?>
        </h1>
        <p style="font-size:1.125rem; color:var(--text-muted); line-height:1.7;">
            <?= e(t(
                'Whether you are a retail customer, restaurant chef, supermarket buyer, or export partner, our team in Meneou, Larnaca is ready to assist.',
                'Είτε είστε καταναλωτής, σεφ, υπεύθυνος υπεραγοράς ή εταίρος εξαγωγών, η ομάδα μας στο Μενεού Λάρνακας είναι έτοιμη να σας εξυπηρετήσει.'
            )) ?>
        </p>
    </div>
</div>

<!-- Contact Info & Form Grid -->
<section class="section section-white">
    <div class="container">
        <div style="display:grid; grid-template-columns:1fr 1.2fr; gap:clamp(2rem, 5vw, 4.5rem); align-items:flex-start;">
            <!-- Left: Contact Details & Location -->
            <div>
                <h2 style="font-family:var(--font-heading); font-size:1.5rem; font-weight:700; margin-bottom:1.5rem;">
                    <?= e(t('Company Office & Facility', 'Έδρα & Εργοστάσιο Παραγωγής')) ?>
                </h2>

                <div style="display:flex; flex-direction:column; gap:1.5rem; margin-bottom:2.5rem;">
                    <!-- Address -->
                    <div style="display:flex; gap:1rem; align-items:flex-start;">
                        <div style="width:44px; height:44px; border-radius:var(--radius-sm); background:var(--bg-cream-soft); display:flex; align-items:center; justify-content:center; flex-shrink:0; border:1px solid var(--border-subtle);">
                            <img src="<?= asset('/assets/icons/location.svg') ?>" width="20" height="20" alt="" aria-hidden="true">
                        </div>
                        <div>
                            <strong style="display:block; font-size:0.875rem; text-transform:uppercase; letter-spacing:0.05em; color:var(--text-light); margin-bottom:0.25rem;">
                                <?= e(t('Factory Address', 'Διεύθυνση')) ?>
                            </strong>
                            <span style="font-size:1rem; color:var(--text-main); line-height:1.5;">
                                <?= COMPANY_LEGAL_NAME_EN ?><br>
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

                <!-- Operating Hours & Registration Badge -->
                <div style="background:var(--bg-cream-soft); border:1px solid var(--border-subtle); border-radius:var(--radius-md); padding:1.5rem;">
                    <div style="font-size:0.875rem; font-weight:700; color:var(--text-main); margin-bottom:0.5rem;">
                        🕒 <?= e(t('Production & Office Hours', 'Ώρες Λειτουργίας')) ?>
                    </div>
                    <div style="font-size:0.875rem; color:var(--text-muted); line-height:1.6; margin-bottom:1rem;">
                        <?= e(t('Monday – Friday: 07:30 – 16:30 (EET)', 'Δευτέρα – Παρασκευή: 07:30 – 16:30')) ?><br>
                        <?= e(t('Saturday & Sunday: Closed', 'Σάββατο & Κυριακή: Κλειστά')) ?>
                    </div>
                    <div style="font-size:0.8125rem; color:var(--text-light); border-top:1px solid var(--border-subtle); padding-top:0.75rem;">
                        <?= e(t('Company Registration:', 'Αριθμός Εγγραφής:')) ?> <strong><?= COMPANY_REG_NO ?></strong> (Cyprus Registrar of Companies)
                    </div>
                </div>
            </div>

            <!-- Right: Interactive Contact Form -->
            <div id="contactForm" style="background:var(--surface-card); border:1px solid var(--border-subtle); border-radius:var(--radius-lg); padding:clamp(1.75rem, 4vw, 2.5rem); box-shadow:var(--shadow-md);">
                <h2 style="font-family:var(--font-heading); font-size:1.5rem; font-weight:700; margin-bottom:0.5rem;">
                    <?= e(t('Send Us a Message', 'Στείλτε μας Μήνυμα')) ?>
                </h2>
                <p style="color:var(--text-muted); font-size:0.9375rem; margin-bottom:1.5rem;">
                    <?= e(t('Fill out the form below and we will get back to you promptly.', 'Συμπληρώστε τη φόρμα και θα επικοινωνήσουμε άμεσα μαζί σας.')) ?>
                </p>

                <!-- Flash Alert Messages -->
                <?php if ($flashSuccess): ?>
                    <div class="alert alert-success" role="alert">
                        <span style="font-size:1.25rem;">✓</span>
                        <div><?= e($flashSuccess) ?></div>
                    </div>
                <?php endif; ?>

                <?php if ($flashError): ?>
                    <div class="alert alert-error" role="alert">
                        <span style="font-size:1.25rem;">⚠️</span>
                        <div><?= e($flashError) ?></div>
                    </div>
                <?php endif; ?>

                <form action="<?= url('/handlers/contact-submit.php') ?>" method="POST" novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="form_type" value="contact">
                    <input type="hidden" name="redirect_to" value="/contact.php#contactForm">
                    <input type="hidden" name="form_time" value="<?= time() ?>">

                    <!-- Honeypot Anti-Spam Field -->
                    <div style="display:none;" aria-hidden="true">
                        <label for="website_hp_contact">Leave this field blank</label>
                        <input type="text" id="website_hp_contact" name="website_hp" tabindex="-1" autocomplete="off">
                    </div>

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                        <div class="form-group">
                            <label for="c_name" class="form-label"><?= e(t('Your Name *', 'Το Όνομά σας *')) ?></label>
                            <input type="text" id="c_name" name="name" class="form-control" required value="<?= e($formData['name'] ?? '') ?>" placeholder="e.g. Andreas">
                        </div>

                        <div class="form-group">
                            <label for="c_email" class="form-label"><?= e(t('Email Address *', 'Διεύθυνση Email *')) ?></label>
                            <input type="email" id="c_email" name="email" class="form-control" required value="<?= e($formData['email'] ?? '') ?>" placeholder="name@domain.com">
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                        <div class="form-group">
                            <label for="c_phone" class="form-label"><?= e(t('Phone Number', 'Τηλέφωνο')) ?></label>
                            <input type="tel" id="c_phone" name="phone" class="form-control" value="<?= e($formData['phone'] ?? '') ?>" placeholder="+357 ...">
                        </div>

                        <div class="form-group">
                            <label for="c_category" class="form-label"><?= e(t('Inquiry Nature', 'Θέμα')) ?></label>
                            <select id="c_category" name="category" class="form-control">
                                <option value="general"><?= e(t('General Inquiry', 'Γενική Ερώτηση')) ?></option>
                                <option value="wholesale"><?= e(t('Trade / Wholesale', 'Χονδρική Πώληση')) ?></option>
                                <option value="foodservice"><?= e(t('HORECA Catering Supplies', 'Τροφοδοσία Εστίασης')) ?></option>
                                <option value="export"><?= e(t('International Export', 'Διεθνείς Εξαγωγές')) ?></option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="c_message" class="form-label"><?= e(t('Message *', 'Μήνυμα *')) ?></label>
                        <textarea id="c_message" name="message" class="form-control" rows="5" required placeholder="<?= e(t('How can we help you?', 'Πώς μπορούμε να σας εξυπηρετήσουμε;')) ?>"><?= e($formData['message'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width:100%; padding:0.85rem; font-size:1rem;">
                        <?= e(t('Send Message', 'Αποστολή Μηνύματος')) ?> →
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
