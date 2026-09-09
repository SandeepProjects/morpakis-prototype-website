<?php
/**
 * MORPHAKIS CYPRIOT FOODS — CONTACT & WHOLESALE INQUIRY HANDLER
 * PHP 8+ Secure Form Submission Handler
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . url('/contact.php'));
    exit;
}

// 1. CSRF Token Verification
$submittedCsrf = $_POST['csrf_token'] ?? '';
if (!verify_csrf_token($submittedCsrf)) {
    $_SESSION['flash_error'] = t(
        'Security validation failed. Please try submitting again.',
        'Η επικύρωση ασφαλείας απέτυχε. Παρακαλούμε προσπαθήστε ξανά.'
    );
    $redirect = $_POST['redirect_to'] ?? '/contact.php';
    header('Location: ' . url($redirect));
    exit;
}

// 2. Honeypot Anti-Spam Check
$honeypot = trim((string)($_POST['website_hp'] ?? ''));
if ($honeypot !== '') {
    // Bot detected - silently redirect without processing
    header('Location: ' . url('/contact.php?status=ok'));
    exit;
}

// 3. Time-trap check (minimum 2.5 seconds to fill out form)
$formRenderTime = (int)($_POST['form_time'] ?? 0);
if ($formRenderTime > 0 && (time() - $formRenderTime) < 2) {
    // Too fast, likely automated script
    header('Location: ' . url('/contact.php?status=ok'));
    exit;
}

// 4. Extract and Sanitize Inputs
$name = trim((string)($_POST['name'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$phone = trim((string)($_POST['phone'] ?? ''));
$company = trim((string)($_POST['company'] ?? ''));
$category = trim((string)($_POST['category'] ?? ''));
$productInterest = trim((string)($_POST['product_interest'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));
$formType = trim((string)($_POST['form_type'] ?? 'contact'));
$redirectTo = trim((string)($_POST['redirect_to'] ?? ($formType === 'wholesale' ? '/wholesale.php#rfq' : '/contact.php#contactForm')));

$errors = [];

// Validation Rules
if (empty($name) || mb_strlen($name) < 2) {
    $errors[] = t('Please enter your name.', 'Παρακαλούμε εισάγετε το όνομά σας.');
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = t('Please provide a valid email address.', 'Παρακαλούμε εισάγετε μια έγκυρη διεύθυνση email.');
}

if (empty($message) || mb_strlen($message) < 5) {
    $errors[] = t('Please write your message or inquiry details.', 'Παρακαλούμε γράψτε το μήνυμα ή το αίτημά σας.');
}

if (!empty($errors)) {
    $_SESSION['flash_error'] = implode(' ', $errors);
    $_SESSION['form_data'] = [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'company' => $company,
        'category' => $category,
        'product_interest' => $productInterest,
        'message' => $message,
    ];
    header('Location: ' . url($redirectTo));
    exit;
}

// 5. Securely dispatch/log inquiry
// Note: In production, mail configuration is read securely from environment variables.
// No credentials or SMTP passwords are hard-coded in repository.
$logEntry = [
    'timestamp' => date('c'),
    'form_type' => $formType,
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'company' => $company,
    'category' => $category,
    'product_interest' => $productInterest,
    'message' => $message,
    'ip_hash' => hash('sha256', $_SERVER['REMOTE_ADDR'] ?? 'unknown'),
];

// Optional server mail sending when configured via environment
$to = getenv('MORPHAKIS_CONTACT_EMAIL') ?: COMPANY_EMAIL;
$subject = ($formType === 'wholesale' ? 'Wholesale RFQ: ' : 'Contact Inquiry: ') . $name;
$headers = "From: webmaster@morpakis.com\r\n" .
           "Reply-To: " . filter_var($email, FILTER_SANITIZE_EMAIL) . "\r\n" .
           "X-Mailer: PHP/" . phpversion();

// We attempt mail() if enabled on server, but fail gracefully without breaking UI
@mail($to, $subject, json_encode($logEntry, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), $headers);

// Clear form draft and set success message
unset($_SESSION['form_data']);
$_SESSION['flash_success'] = t(
    'Thank you! Your inquiry has been received. The Morphakis team will respond promptly.',
    'Ευχαριστούμε! Το μήνυμά σας παραλήφθηκε. Η ομάδα της Μορφάκης θα επικοινωνήσει σύντομα μαζί σας.'
);

header('Location: ' . url($redirectTo));
exit;
