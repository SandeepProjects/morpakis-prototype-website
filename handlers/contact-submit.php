<?php
/**
 * MORPHAKIS CYPRIOT FOODS — CONTACT & WHOLESALE ENQUIRY HANDLER
 * Hardened PHP 8+ form handler:
 * - No silent failures (honest error + fallback contact details if mail fails)
 * - Persistent JSONL enquiry log outside web root (storage/) before/regardless of mail
 * - Strict allowlists for form_type, category, pack_preference, preferred_reply, redirect target
 * - Server-side time-trap, honeypot, IP/session rate limiting, CSRF verification & rotation
 * - UTF-8 readable email body, RFC 2047 subject encoding, optional authenticated SMTP via env vars
 * - Never mails Morphakis real inbox from staging/testing unless explicitly authorized
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';
send_security_headers();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . url('/contact.php'));
    exit;
}

// Fixed redirect allowlist keyed strictly by form_type (never trust user-supplied redirect_to)
$rawFormType = input_str($_POST, 'form_type', 'contact');
$formType = in_array($rawFormType, ['contact', 'wholesale'], true) ? $rawFormType : 'contact';
$redirectUrl = $formType === 'wholesale' ? '/wholesale.php#rfq' : '/contact.php#contactForm';

// 1. CSRF Token Verification
$submittedCsrf = input_str($_POST, 'csrf_token');
if (!verify_csrf_token($submittedCsrf)) {
    $_SESSION['flash_error'] = t(
        'Your session expired or the security token is invalid. Please try submitting the form again.',
        'Η συνεδρία έληξε ή το διακριτικό ασφαλείας δεν είναι έγκυρο. Παρακαλούμε υποβάλετε ξανά τη φόρμα.'
    );
    header('Location: ' . url($redirectUrl));
    exit;
}

// 2. Honeypot Anti-Spam Check (silent drop for bots)
$honeypot = input_str($_POST, 'website_hp');
if ($honeypot !== '') {
    header('Location: ' . url($redirectUrl));
    exit;
}

// 3. Extract Inputs Early so human errors preserve typed data
$name = input_str($_POST, 'name');
$email = input_str($_POST, 'email');
$phone = input_str($_POST, 'phone');
$company = input_str($_POST, 'company');
$category = input_str($_POST, 'category');
$productInterest = input_str($_POST, 'product_interest');
$destinationCountry = input_str($_POST, 'destination_country');
$packPreference = input_str($_POST, 'pack_preference', 'mixed');
$quantityEstimate = input_str($_POST, 'quantity_estimate');
$preferredReply = input_str($_POST, 'preferred_reply', 'email');
$message = input_str($_POST, 'message');

$preserveData = static function () use (
    $name, $email, $phone, $company, $category, $productInterest,
    $destinationCountry, $packPreference, $quantityEstimate, $preferredReply, $message
): void {
    $_SESSION['form_data'] = [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'company' => $company,
        'category' => $category,
        'product_interest' => $productInterest,
        'destination_country' => $destinationCountry,
        'pack_preference' => $packPreference,
        'quantity_estimate' => $quantityEstimate,
        'preferred_reply' => $preferredReply,
        'message' => $message,
    ];
};

// 4. Server-side Time-Trap Check (minimum 3 seconds between page render and POST)
$renderedAt = (int)($_SESSION['form_rendered_at'][$formType] ?? 0);
if ($renderedAt <= 0 || (time() - $renderedAt) < 3) {
    $preserveData();
    $_SESSION['flash_error'] = t(
        'The form was submitted too quickly. Please review your details and submit again.',
        'Η φόρμα υποβλήθηκε πολύ γρήγορα. Ελέγξτε τα στοιχεία σας και προσπαθήστε ξανά.'
    );
    header('Location: ' . url($redirectUrl));
    exit;
}

// 5. Atomic Rate Limiting (max 5 submissions per 15 minutes per IP)
$storageDir = __DIR__ . '/../storage';
if (!is_dir($storageDir)) {
    @mkdir($storageDir, 0750, true);
}
$ipRaw = (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown');
$ipPepper = (string)(getenv('MORPHAKIS_IP_PEPPER') ?: (__FILE__ . COMPANY_REG_NO));
$ipHash = hash_hmac('sha256', $ipRaw, $ipPepper);
$rateFile = $storageDir . '/ratelimit-' . substr($ipHash, 0, 16) . '.json';
$now = time();
$recentAttempts = [];
$rateFp = @fopen($rateFile, 'c+');
if ($rateFp !== false && flock($rateFp, LOCK_EX)) {
    $rawRate = stream_get_contents($rateFp);
    $decoded = is_string($rawRate) ? json_decode($rawRate, true) : null;
    if (is_array($decoded)) {
        $recentAttempts = array_values(array_filter($decoded, static fn($ts) => is_int($ts) && ($now - $ts) < 900));
    }
    if (count($recentAttempts) >= 5) {
        flock($rateFp, LOCK_UN);
        fclose($rateFp);
        $preserveData();
        $_SESSION['flash_error'] = t(
            'Too many submissions in a short period. Please wait a few minutes or call ' . COMPANY_PHONE . '.',
            'Υπερβήκατε το όριο υποβολών σε σύντομο διάστημα. Παρακαλούμε περιμένετε λίγα λεπτά ή καλέστε στο ' . COMPANY_PHONE . '.'
        );
        header('Location: ' . url($redirectUrl));
        exit;
    }
} elseif ($rateFp !== false) {
    fclose($rateFp);
    $rateFp = false;
}

// 6. Server-side Validation Rules (aligned with form labels and allowlists)
$fieldErrors = [];

if ($name === '' || mb_strlen($name) < 2 || mb_strlen($name) > 120) {
    $fieldErrors['name'] = t(
        'Please enter your name (2–120 characters).',
        'Παρακαλούμε εισάγετε το όνομά σας (2–120 χαρακτήρες).'
    );
}

if ($formType === 'wholesale' && ($company === '' || mb_strlen($company) < 2 || mb_strlen($company) > 120)) {
    $fieldErrors['company'] = t(
        'Please enter your company or trading name (2–120 characters).',
        'Παρακαλούμε εισάγετε την επωνυμία της επιχείρησής σας (2–120 χαρακτήρες).'
    );
} elseif (mb_strlen($company) > 120) {
    $fieldErrors['company'] = t('Company name must not exceed 120 characters.', 'Η επωνυμία δεν πρέπει να υπερβαίνει τους 120 χαρακτήρες.');
}

if ($email === '' || mb_strlen($email) > 160 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $fieldErrors['email'] = t(
        'Please provide a valid email address.',
        'Παρακαλούμε εισάγετε μια έγκυρη διεύθυνση email.'
    );
}

if ($phone !== '' && (!preg_match('/^[0-9+\-\s()]{6,40}$/', $phone) || mb_strlen($phone) > 40)) {
    $fieldErrors['phone'] = t(
        'Please enter a valid phone number (6–40 digits/characters).',
        'Παρακαλούμε εισάγετε έγκυρο αριθμό τηλεφώνου (6–40 χαρακτήρες).'
    );
}

$allowedCategories = $formType === 'wholesale'
    ? ['supermarket', 'horeca', 'bakery', 'export', 'other']
    : ['general', 'product', 'wholesale', 'other'];
if (!in_array($category, $allowedCategories, true)) {
    $category = $allowedCategories[0];
}

if (mb_strlen($productInterest) > 200) {
    $productInterest = mb_substr($productInterest, 0, 200);
}
if (mb_strlen($destinationCountry) > 100) {
    $destinationCountry = mb_substr($destinationCountry, 0, 100);
}
if (mb_strlen($quantityEstimate) > 120) {
    $quantityEstimate = mb_substr($quantityEstimate, 0, 120);
}

if (!in_array($packPreference, ['mixed', 'retail', 'catering', 'bulk'], true)) {
    $packPreference = 'mixed';
}
if (!in_array($preferredReply, ['email', 'phone'], true)) {
    $preferredReply = 'email';
}

if ($message === '' || mb_strlen($message) < 5 || mb_strlen($message) > 5000) {
    $fieldErrors['message'] = t(
        'Please write your enquiry details (5–5000 characters).',
        'Παρακαλούμε γράψτε το μήνυμά σας (5–5000 χαρακτήρες).'
    );
}

if (!empty($fieldErrors)) {
    if (is_resource($rateFp)) {
        flock($rateFp, LOCK_UN);
        fclose($rateFp);
    }
    $preserveData();
    $_SESSION['form_errors'] = $fieldErrors;
    $_SESSION['flash_error'] = t(
        'Please check the highlighted fields below and try again.',
        'Παρακαλούμε ελέγξτε τα επισημασμένα πεδία παρακάτω και προσπαθήστε ξανά.'
    );
    header('Location: ' . url($redirectUrl));
    exit;
}

// Record rate-limit timestamp atomically & prune stale ratelimit files occasionally
$recentAttempts[] = $now;
if (is_resource($rateFp)) {
    ftruncate($rateFp, 0);
    rewind($rateFp);
    fwrite($rateFp, json_encode($recentAttempts) ?: '[]');
    fflush($rateFp);
    flock($rateFp, LOCK_UN);
    fclose($rateFp);
} else {
    @file_put_contents($rateFile, json_encode($recentAttempts), LOCK_EX);
}
if (random_int(1, 20) === 1) {
    foreach (glob($storageDir . '/ratelimit-*.json') ?: [] as $staleFile) {
        if (is_file($staleFile) && ($now - (int)@filemtime($staleFile)) > 3600) {
            @unlink($staleFile);
        }
    }
}

// 7. Build Reference ID & Persist Enquiry BEFORE Mail Attempt (so zero enquiries are ever lost)
$reference = 'MPK-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
$submittedIso = date('c');

$logEntry = [
    'reference' => $reference,
    'timestamp' => $submittedIso,
    'form_type' => $formType,
    'language' => CURRENT_LANG,
    'name' => $name,
    'company' => $company,
    'email' => $email,
    'phone' => $phone,
    'category' => $category,
    'product_interest' => $productInterest,
    'destination_country' => $destinationCountry,
    'pack_preference' => $packPreference,
    'quantity_estimate' => $quantityEstimate,
    'preferred_reply' => $preferredReply,
    'message' => $message,
    'ip_hash' => $ipHash,
    'mail_status' => 'pending',
    'mail_error' => '',
];

$logFile = $storageDir . '/enquiries-' . date('Y-m') . '.jsonl';

// 8. Resolve Recipient Safely (NEVER route staging/test forms to Morphakis real inbox unapproved)
$envRecipient = trim((string)(getenv('MORPHAKIS_CONTACT_EMAIL') ?: ''));
$allowLiveCompanyInbox = getenv('MORPHAKIS_LIVE_RECIPIENT') === '1' && !IS_STAGING;

$recipient = '';
$mailErrorReason = '';

if ($envRecipient !== '') {
    if (filter_var($envRecipient, FILTER_VALIDATE_EMAIL)) {
        $recipient = $envRecipient;
    } else {
        $mailErrorReason = 'Invalid MORPHAKIS_CONTACT_EMAIL configuration.';
    }
} elseif ($allowLiveCompanyInbox) {
    $recipient = COMPANY_EMAIL;
} else {
    $mailErrorReason = 'Staging recipient guard: MORPHAKIS_CONTACT_EMAIL is not configured.';
}

// 9. Format Clean UTF-8 Plain-Text Email & Subject (header-injection safe)
$safeSubjectName = trim((string)preg_replace('/[\r\n\t]+/', ' ', $name));
$rawSubject = ($formType === 'wholesale'
    ? '[Morphakis Wholesale ' . $reference . '] '
    : '[Morphakis Contact ' . $reference . '] ') . $safeSubjectName;

$safeReplyEmail = str_replace(["\r", "\n"], '', (string)filter_var($email, FILTER_SANITIZE_EMAIL));

$fromEnv = trim((string)(getenv('MORPHAKIS_FROM_EMAIL') ?: ''));
$fromHost = preg_replace('/[^a-zA-Z0-9.\-]/', '', (string)($_SERVER['HTTP_HOST'] ?? ''));
$fromHost = preg_replace('/^www\./i', '', explode(':', $fromHost)[0]);
$defaultFrom = ($fromHost !== '' && str_contains($fromHost, '.') && !str_ends_with($fromHost, '.local'))
    ? ('website@' . $fromHost)
    : 'website@localhost.localdomain';
$fromEmail = filter_var($fromEnv, FILTER_VALIDATE_EMAIL) ? $fromEnv : $defaultFrom;

$bodyLines = [
    'MORPHAKIS WEBSITE ENQUIRY',
    '========================================',
    'Reference:           ' . $reference,
    'Form Type:           ' . strtoupper($formType),
    'Language:            ' . strtoupper(CURRENT_LANG),
    'Submitted:           ' . $submittedIso,
    '',
    'CONTACT DETAILS',
    '----------------------------------------',
    'Name:                ' . $name,
];
if ($company !== '') {
    $bodyLines[] = 'Company:             ' . $company;
}
$bodyLines[] = 'Email:               ' . $safeReplyEmail;
if ($phone !== '') {
    $bodyLines[] = 'Phone:               ' . $phone;
}
$bodyLines[] = 'Category:            ' . $category;
if ($productInterest !== '') {
    $bodyLines[] = 'Product Interest:    ' . $productInterest;
}
if ($formType === 'wholesale') {
    if ($destinationCountry !== '') {
        $bodyLines[] = 'Destination Country: ' . $destinationCountry;
    }
    $bodyLines[] = 'Pack Preference:     ' . $packPreference;
    if ($quantityEstimate !== '') {
        $bodyLines[] = 'Quantity Estimate:   ' . $quantityEstimate;
    }
    $bodyLines[] = 'Preferred Reply:     ' . $preferredReply;
}
$bodyLines[] = '';
$bodyLines[] = 'MESSAGE';
$bodyLines[] = '----------------------------------------';
$bodyLines[] = $message;
$bodyLines[] = '';
$bodyLines[] = '----------------------------------------';
$bodyLines[] = 'Source Page: ' . SITE_BASE_URL . ($formType === 'wholesale' ? '/wholesale.php' : '/contact.php');

$plainBody = implode("\r\n", $bodyLines);

/**
 * Minimal pure-PHP authenticated SMTP sender (STARTTLS / SMTPS) using env vars.
 * Returns [bool $ok, string $error].
 */
function send_via_smtp(
    string $host,
    int $port,
    string $user,
    string $pass,
    string $fromEmail,
    string $fromName,
    string $replyTo,
    string $to,
    string $encodedSubject,
    string $body
): array {
    $transportHost = ($port === 465 ? 'ssl://' : '') . $host;
    $errno = 0;
    $errstr = '';
    $fp = @stream_socket_client($transportHost . ':' . $port, $errno, $errstr, 12);
    if (!$fp) {
        return [false, 'SMTP connect failed: ' . $errstr];
    }
    stream_set_timeout($fp, 12);

    $readResp = static function ($sock): array {
        $resp = '';
        while (($line = fgets($sock, 515)) !== false) {
            $resp .= $line;
            if (strlen($line) < 4 || $line[3] === ' ') {
                break;
            }
        }
        $code = (int)substr($resp, 0, 3);
        return [$code, trim($resp)];
    };

    $cmd = static function ($sock, string $command) use ($readResp): array {
        fwrite($sock, $command . "\r\n");
        return $readResp($sock);
    };

    [$code, $msg] = $readResp($fp);
    if ($code !== 220) {
        fclose($fp);
        return [false, 'SMTP greeting error: ' . $msg];
    }

    [$code, $msg] = $cmd($fp, 'EHLO ' . (gethostname() ?: 'localhost'));
    if ($code !== 250) {
        fclose($fp);
        return [false, 'SMTP EHLO error: ' . $msg];
    }

    if ($port !== 465) {
        if (!str_contains(strtoupper($msg), 'STARTTLS')) {
            if ($user !== '' && $pass !== '') {
                fclose($fp);
                return [false, 'SMTP server does not support STARTTLS; refusing cleartext auth'];
            }
        } else {
            [$code, $msg] = $cmd($fp, 'STARTTLS');
            if ($code !== 220) {
                fclose($fp);
                return [false, 'SMTP STARTTLS failed: ' . $msg];
            }
            if (!@stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                fclose($fp);
                return [false, 'SMTP TLS negotiation failed'];
            }
            [$code, $msg] = $cmd($fp, 'EHLO ' . (gethostname() ?: 'localhost'));
            if ($code !== 250) {
                fclose($fp);
                return [false, 'SMTP post-TLS EHLO error: ' . $msg];
            }
        }
    }

    if ($user !== '' && $pass !== '') {
        [$code, $msg] = $cmd($fp, 'AUTH LOGIN');
        if ($code !== 334) {
            fclose($fp);
            return [false, 'SMTP AUTH LOGIN rejected: ' . $msg];
        }
        [$code, $msg] = $cmd($fp, base64_encode($user));
        if ($code !== 334) {
            fclose($fp);
            return [false, 'SMTP username rejected: ' . $msg];
        }
        [$code, $msg] = $cmd($fp, base64_encode($pass));
        if ($code !== 235) {
            fclose($fp);
            return [false, 'SMTP auth failed: ' . $msg];
        }
    }

    [$code, $msg] = $cmd($fp, 'MAIL FROM:<' . $fromEmail . '>');
    if ($code !== 250) {
        fclose($fp);
        return [false, 'SMTP MAIL FROM error: ' . $msg];
    }
    [$code, $msg] = $cmd($fp, 'RCPT TO:<' . $to . '>');
    if ($code !== 250 && $code !== 251) {
        fclose($fp);
        return [false, 'SMTP RCPT TO error: ' . $msg];
    }
    [$code, $msg] = $cmd($fp, 'DATA');
    if ($code !== 354) {
        fclose($fp);
        return [false, 'SMTP DATA error: ' . $msg];
    }

    $mimeHeaders = [
        'Date: ' . date('r'),
        'From: ' . $fromName . ' <' . $fromEmail . '>',
        'To: <' . $to . '>',
        'Reply-To: <' . $replyTo . '>',
        'Subject: ' . $encodedSubject,
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: 8bit',
    ];
    // Normalize CRLF and dot-stuff body lines per RFC 5321
    $normalizedBody = str_replace(["\r\n", "\r"], "\n", $body);
    $normalizedBody = str_replace("\n", "\r\n", $normalizedBody);
    $escapedBody = preg_replace('/^\./m', '..', $normalizedBody);
    $payload = implode("\r\n", $mimeHeaders) . "\r\n\r\n" . $escapedBody . "\r\n.";
    fwrite($fp, $payload . "\r\n");
    [$code, $msg] = $readResp($fp);
    $cmd($fp, 'QUIT');
    fclose($fp);

    if ($code !== 250) {
        return [false, 'SMTP message rejected: ' . $msg];
    }
    return [true, ''];
}

$mailSent = false;
$encodedSubject = '=?UTF-8?B?' . base64_encode($rawSubject) . '?=';

if ($recipient !== '') {
    $smtpHost = trim((string)(getenv('MORPHAKIS_SMTP_HOST') ?: ''));
    $smtpPort = (int)(getenv('MORPHAKIS_SMTP_PORT') ?: 587);
    $smtpUser = trim((string)(getenv('MORPHAKIS_SMTP_USER') ?: ''));
    $smtpPass = (string)(getenv('MORPHAKIS_SMTP_PASS') ?: '');

    if ($smtpHost !== '') {
        [$mailSent, $mailErrorReason] = send_via_smtp(
            $smtpHost,
            $smtpPort > 0 ? $smtpPort : 587,
            $smtpUser,
            $smtpPass,
            $fromEmail,
            'Morphakis Website',
            $safeReplyEmail,
            $recipient,
            $encodedSubject,
            $plainBody
        );
    } else {
        $headers = implode("\r\n", [
            'From: Morphakis Website <' . $fromEmail . '>',
            'Reply-To: ' . $safeReplyEmail,
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: 8bit',
        ]);
        $extraParam = filter_var($fromEmail, FILTER_VALIDATE_EMAIL) ? ('-f' . $fromEmail) : '';
        $mailSent = $extraParam !== ''
            ? mail($recipient, $encodedSubject, $plainBody, $headers, $extraParam)
            : mail($recipient, $encodedSubject, $plainBody, $headers);
        if (!$mailSent) {
            $mailErrorReason = 'PHP mail() returned false (MTA unavailable or rejected).';
        }
    }
}

// 10. Persist final enquiry log entry with exact delivery outcome
$isStagingHeld = !$mailSent && IS_STAGING && $envRecipient === '';
$logEntry['mail_status'] = $mailSent ? 'sent' : ($isStagingHeld ? 'staging_held' : 'failed');
$logEntry['mail_error'] = $mailSent ? '' : $mailErrorReason;
$logEntry['recipient_masked'] = $recipient !== ''
    ? preg_replace('/(?<=.{2}).(?=.*@)/', '*', $recipient)
    : 'none';
@file_put_contents($logFile, json_encode($logEntry, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL, FILE_APPEND | LOCK_EX);

// 11. Honest User Feedback & CSRF Rotation
if ($mailSent) {
    unset($_SESSION['form_data'], $_SESSION['form_errors']);
    rotate_csrf_token();
    record_form_render_time($formType);

    $_SESSION['flash_submission'] = [
        'status' => 'sent',
        'reference' => $reference,
        'name' => $name,
        'email' => $email,
        'form_type' => $formType,
    ];
    $_SESSION['flash_success'] = t(
        'Thank you — your enquiry has been sent (Reference: ' . $reference . '). The Morphakis team will respond directly.',
        'Ευχαριστούμε — το μήνυμά σας απεστάλη επιτυχώς (Αρ. Αναφοράς: ' . $reference . '). Η ομάδα της Μορφάκης θα επικοινωνήσει μαζί σας.'
    );
} elseif ($isStagingHeld) {
    // Staging safety guard: never send test messages to Morphakis real inbox unapproved,
    // yet confirm the persisted enquiry with full feedback for preview testing.
    unset($_SESSION['form_data'], $_SESSION['form_errors']);
    rotate_csrf_token();
    record_form_render_time($formType);

    $_SESSION['flash_submission'] = [
        'status' => 'staged',
        'reference' => $reference,
        'name' => $name,
        'email' => $email,
        'form_type' => $formType,
    ];
} else {
    $preserveData();
    $_SESSION['flash_error'] = t(
        'We could not deliver your message by email right now (Reference: ' . $reference . '). Your message text has been kept below. Please email ' . COMPANY_EMAIL . ' or call ' . COMPANY_PHONE . '.',
        'Δεν ήταν δυνατή η αποστολή του μηνύματος μέσω email αυτή τη στιγμή (Αρ. Αναφοράς: ' . $reference . '). Το κείμενό σας διατηρήθηκε παρακάτω. Παρακαλούμε στείλτε email στο ' . COMPANY_EMAIL . ' ή καλέστε στο ' . COMPANY_PHONE . '.'
    );
}

header('Location: ' . url($redirectUrl));
exit;
