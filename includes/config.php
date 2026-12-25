<?php
/**
 * MORPHAKIS CYPRIOT FOODS — CORE CONFIGURATION & HELPERS
 * PHP 8+ Architecture
 */

declare(strict_types=1);

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443)
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

if (session_status() === PHP_SESSION_NONE) {
    @ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Company & Brand Constants (confirmed from official Morphakis catalogues)
define('SITE_NAME', 'Morphakis');
define('SITE_TAGLINE_EN', 'Cypriot Pickles, Olives, Jams & Preserves Since 1957');
define('SITE_TAGLINE_EL', 'Κυπριακά Τουρσιά, Ελιές, Μαρμελάδες & Γλυκά από το 1957');
define('COMPANY_LEGAL_NAME_EN', 'Charalampos Morphakis Limited');
define('COMPANY_LEGAL_NAME_EL', 'Χαράλαμπος Μορφάκης Λίμιτεδ');
define('COMPANY_REG_NO', 'HE 9720');
define('COMPANY_ESTABLISHED_YEAR', 1957);
define('COMPANY_INCORPORATED_DATE_EN', '13 July 1977');
define('COMPANY_INCORPORATED_DATE_EL', '13 Ιουλίου 1977');
define('COMPANY_PHONE', '+357 24 422749');
define('COMPANY_FAX', '+357 24 424722');
define('COMPANY_EMAIL', 'ch.morpakis@cytanet.com.cy');
define('COMPANY_ADDRESS_EN', '7550 Kiti, Larnaca, Cyprus');
define('COMPANY_ADDRESS_EL', '7550 Κίτι, Λάρνακα, Κύπρος');

// Social & Review URLs (rendered in footer when confirmed and populated)
define('SOCIAL_FACEBOOK', '');
define('SOCIAL_INSTAGRAM', '');
define('GOOGLE_REVIEWS_URL', '');

// Canonical Site Base URL & Staging Detection
// Set MORPHAKIS_SITE_URL in server environment once final domain is confirmed.
$envSiteUrl = trim((string)(getenv('MORPHAKIS_SITE_URL') ?: ''));
$scheme = $isHttps ? 'https' : 'http';
$rawHost = (string)($_SERVER['HTTP_HOST'] ?? 'localhost:8000');
$safeHost = preg_replace('/[^a-zA-Z0-9.\-:]/', '', $rawHost) ?: 'localhost:8000';
define('SITE_BASE_URL', $envSiteUrl !== '' ? rtrim($envSiteUrl, '/') : ($scheme . '://' . $safeHost));
define(
    'IS_STAGING',
    $envSiteUrl === ''
    || str_contains(SITE_BASE_URL, 'hostingersite.com')
    || str_contains(SITE_BASE_URL, 'localhost')
    || str_contains(SITE_BASE_URL, '127.0.0.1')
);

/**
 * Safely extract scalar string input from superglobals (guards against ?param[]=array warnings)
 */
function input_str(array $source, string $key, string $default = ''): string
{
    if (!isset($source[$key]) || !is_string($source[$key])) {
        return $default;
    }
    return trim($source[$key]);
}

// Determine Language (EN or EL)
if (isset($_GET['lang'])) {
    $requestedLang = strtolower(input_str($_GET, 'lang'));
    if (in_array($requestedLang, ['en', 'el'], true)) {
        $_SESSION['lang'] = $requestedLang;
    }
}

$currentLang = $_SESSION['lang'] ?? 'en';
define('CURRENT_LANG', $currentLang);

/**
 * Send baseline HTTP security headers cleanly before output (CLI-safe)
 */
function send_security_headers(): void
{
    if (PHP_SAPI === 'cli' || headers_sent()) {
        return;
    }
    $isHttpsReq = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443)
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()');
    header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:; font-src 'self'; connect-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'self'");
    if ($isHttpsReq) {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
}

/**
 * Escape output safely
 */
function e(?string $str): string
{
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Render JSON-LD BreadcrumbList schema cleanly
 */
function render_breadcrumb_schema(array $items): string
{
    $list = [];
    foreach (array_values($items) as $idx => $item) {
        $entry = [
            '@type' => 'ListItem',
            'position' => $idx + 1,
            'name' => $item['name'],
        ];
        if (!empty($item['url'])) {
            $entry['item'] = abs_url($item['url']);
        }
        $list[] = $entry;
    }

    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $list,
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT) ?: '';
}

/**
 * Bilingual translation helper
 */
function t(string $en, string $el): string
{
    return CURRENT_LANG === 'el' ? $el : $en;
}

/**
 * Resolve application URL
 */
function url(string $path = ''): string
{
    if ($path === '' || $path === '/') {
        return '/';
    }
    return '/' . ltrim($path, '/');
}

/**
 * Resolve absolute URL for canonicals, OG metadata, and Schema.org
 */
function abs_url(string $path = ''): string
{
    return SITE_BASE_URL . url($path);
}

/**
 * Resolve asset URL with cache-busting filemtime
 */
function asset(string $path): string
{
    $fullPath = __DIR__ . '/../public/' . ltrim($path, '/');
    $version = file_exists($fullPath) ? (string)filemtime($fullPath) : '1';
    return url($path) . '?v=' . $version;
}

/**
 * Resolve clean absolute asset URL (without cache-buster) for OG / Schema
 */
function abs_asset_clean(string $path): string
{
    return SITE_BASE_URL . url($path);
}

/**
 * Build a language-switch URL preserving current path & safe query parameters
 */
function lang_switch_url(string $targetLang): string
{
    $script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
    $basePath = '/' . ltrim(basename($script), '/');
    if ($basePath === '/router.php') {
        $parsedPath = parse_url((string)($_SERVER['REQUEST_URI'] ?? '/index.php'), PHP_URL_PATH) ?: '/index.php';
        $basePath = $parsedPath === '/' ? '/index.php' : $parsedPath;
    }

    $params = [];
    if (isset($_GET['slug']) && is_string($_GET['slug'])) {
        $params['slug'] = $_GET['slug'];
    }
    if (isset($_GET['category']) && is_string($_GET['category'])) {
        $params['category'] = $_GET['category'];
    } elseif (isset($_GET['cat']) && is_string($_GET['cat'])) {
        $params['category'] = $_GET['cat'];
    }
    if (isset($_GET['product']) && is_string($_GET['product'])) {
        $params['product'] = $_GET['product'];
    }
    $params['lang'] = $targetLang;

    return url($basePath) . '?' . http_build_query($params);
}

/**
 * CSRF Token Management
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function rotate_csrf_token(): string
{
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf_token(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Record server-side form render timestamp for anti-spam time-trap
 */
function record_form_render_time(string $formType): void
{
    if (!isset($_SESSION['form_rendered_at']) || !is_array($_SESSION['form_rendered_at'])) {
        $_SESSION['form_rendered_at'] = [];
    }
    $_SESSION['form_rendered_at'][$formType] = time();
}

/**
 * Load product catalogue data
 */
function get_products(): array
{
    static $products = null;
    if ($products === null) {
        $dataFile = __DIR__ . '/../data/products.php';
        if (file_exists($dataFile)) {
            $products = require $dataFile;
        } else {
            $products = [];
        }
    }
    return $products;
}

/**
 * Find single product by slug
 */
function find_product_by_slug(string $slug): ?array
{
    $products = get_products();
    foreach ($products as $prod) {
        if ($prod['slug'] === $slug) {
            return $prod;
        }
    }
    return null;
}

/**
 * Get products by category
 */
function get_products_by_category(string $category): array
{
    $products = get_products();
    if ($category === 'all') {
        return $products;
    }
    return array_values(array_filter($products, static fn($p) => $p['category'] === $category));
}

/**
 * Compute live product counts per category
 */
function get_category_counts(): array
{
    $all = get_products();
    $counts = [
        'all' => count($all),
        'pickles' => 0,
        'jams' => 0,
        'sweets' => 0,
        'canned' => 0,
        'sauces' => 0,
    ];
    foreach ($all as $p) {
        $cat = $p['category'] ?? '';
        if (isset($counts[$cat])) {
            $counts[$cat]++;
        }
    }
    return $counts;
}

/**
 * Format pack size consistently for current language and printed spec display
 */
function format_pack_size(string $size): string
{
    $formatted = preg_replace('/(\d)(g)\b/', '$1 $2', $size) ?? $size;
    if (CURRENT_LANG !== 'el') {
        return $formatted;
    }
    $replacements = [
        '8 kg drained / 20 kg net' => '8 kg στραγγισμένα / 20 kg καθ. βάρος',
        '7 kg drained / 15 kg net' => '7 kg στραγγισμένα / 15 kg καθ. βάρος',
        '12 kg drained' => '12 kg στραγγισμένα',
        '4 kg drained' => '4 kg στραγγισμένα',
        '240 g (Diabetic)' => '240 g (Διαβητική)',
    ];
    return $replacements[$formatted] ?? $replacements[$size] ?? $formatted;
}

/**
 * Strip Greek diacritics (tonos/dialytika) for accent-insensitive search indexing
 */
function normalize_search_text(string $text): string
{
    $lower = mb_strtolower($text, 'UTF-8');
    $map = [
        'ά' => 'α', 'έ' => 'ε', 'ή' => 'η', 'ί' => 'ι', 'ό' => 'ο', 'ύ' => 'υ', 'ώ' => 'ω',
        'ϊ' => 'ι', 'ΐ' => 'ι', 'ϋ' => 'υ', 'ΰ' => 'υ', 'ς' => 'σ',
    ];
    return strtr($lower, $map);
}

/**
 * Official downloadable catalogue PDFs metadata
 */
function get_catalogue_pdfs(): array
{
    $pdfs = [
        [
            'category' => 'pickles',
            'file' => '/assets/catalogues/pickled-products.pdf',
            'title_en' => 'Pickled & Brined Products Catalogue',
            'title_el' => 'Κατάλογος Ξυδάτων & Τουρσιών',
            'lang_note_en' => 'English & Greek, 10 pages',
            'lang_note_el' => 'Αγγλικά & Ελληνικά, 10 σελίδες',
        ],
        [
            'category' => 'jams',
            'file' => '/assets/catalogues/jams.pdf',
            'title_en' => 'Jams, Jellies & Marmalades Catalogue',
            'title_el' => 'Κατάλογος Μαρμελάδων & Ζελέ',
            'lang_note_en' => 'English & Greek, 6 pages',
            'lang_note_el' => 'Αγγλικά & Ελληνικά, 6 σελίδες',
        ],
        [
            'category' => 'sweets',
            'file' => '/assets/catalogues/table-sweets.pdf',
            'title_en' => 'Cyprus Table Sweets Catalogue',
            'title_el' => 'Κατάλογος Γλυκών του Κουταλιού',
            'lang_note_en' => 'English & Greek, 6 pages',
            'lang_note_el' => 'Αγγλικά & Ελληνικά, 6 σελίδες',
        ],
        [
            'category' => 'canned',
            'file' => '/assets/catalogues/canned-foods.pdf',
            'title_en' => 'Canned Fruits, Vegetables & Sauces Catalogue',
            'title_el' => 'Κατάλογος Κονσερβών Φρούτων & Λαχανικών',
            'lang_note_en' => 'English & Greek, 6 pages',
            'lang_note_el' => 'Αγγλικά & Ελληνικά, 6 σελίδες',
        ],
        [
            'category' => 'sauces',
            'file' => '/assets/catalogues/sauces.pdf',
            'title_en' => 'Sauces & Fruit Chutneys Catalogue',
            'title_el' => 'Κατάλογος Σαλτσών & Τσάτνεϊ',
            'lang_note_en' => 'English & Greek, 6 pages',
            'lang_note_el' => 'Αγγλικά & Ελληνικά, 6 σελίδες',
        ],
    ];

    foreach ($pdfs as &$pdf) {
        $fullPath = __DIR__ . '/../public' . $pdf['file'];
        $bytes = file_exists($fullPath) ? filesize($fullPath) : 0;
        $pdf['size_mb'] = $bytes > 0 ? number_format($bytes / (1024 * 1024), 2) . ' MB' : '';
    }
    unset($pdf);

    return $pdfs;
}

/**
 * Return responsive srcset combining the 320w WebP thumbnail and 500w WebP cut-out when available.
 */
function product_thumb_srcset(string $webpPath): string
{
    if (str_starts_with($webpPath, '/assets/products/') && str_ends_with($webpPath, '.webp')) {
        $thumbPath = '/assets/products/thumbs/' . basename($webpPath);
        if (is_file(__DIR__ . '/../public' . $thumbPath)) {
            return asset($thumbPath) . ' 320w, ' . asset($webpPath) . ' 500w';
        }
    }
    return asset($webpPath);
}
