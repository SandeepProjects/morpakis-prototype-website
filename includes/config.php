<?php
/**
 * MORPHAKIS CYPRIOT FOODS — CORE CONFIGURATION & HELPERS
 * PHP 8+ Architecture
 */

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Company & Brand Constants
define('SITE_NAME', 'Morphakis');
define('SITE_TAGLINE_EN', 'Authentic Cypriot Pickles, Olives & Preserves Since 1957');
define('SITE_TAGLINE_EL', 'Αυθεντικά Κυπριακά Τουρσιά, Ελιές & Γλυκά από το 1957');
define('COMPANY_LEGAL_NAME_EN', 'Charalampos Morphakis Limited');
define('COMPANY_LEGAL_NAME_EL', 'ΧΑΡΑΛΑΜΠΟΣ ΜΟΡΦΑΚΗΣ ΛΙΜΙΤΕΔ');
define('COMPANY_REG_NO', 'HE 9720');
define('COMPANY_ESTABLISHED_YEAR', 1957);
define('COMPANY_INCORPORATED_DATE', '13 July 1977');
define('COMPANY_PHONE', '+357 24 422749');
define('COMPANY_FAX', '+357 24 424722');
define('COMPANY_EMAIL', 'ch.morphakis@cytanet.com.cy');
define('COMPANY_ADDRESS_EN', '7000 Meneou, Larnaca District, Cyprus');
define('COMPANY_ADDRESS_EL', '7000 Μενεού, Επαρχία Λάρνακας, Κύπρος');

// Determine Language (EN or EL)
if (isset($_GET['lang'])) {
    $requestedLang = strtolower(trim((string)$_GET['lang']));
    if (in_array($requestedLang, ['en', 'el'], true)) {
        $_SESSION['lang'] = $requestedLang;
    }
}

$currentLang = $_SESSION['lang'] ?? 'en';
define('CURRENT_LANG', $currentLang);

/**
 * Escape output safely
 */
function e(?string $str): string
{
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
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
    $cleanPath = '/' . ltrim($path, '/');
    return $cleanPath;
}

/**
 * Resolve asset URL with cache-busting hash/time
 */
function asset(string $path): string
{
    $fullPath = __DIR__ . '/../public/' . ltrim($path, '/');
    $version = file_exists($fullPath) ? (string)filemtime($fullPath) : '1';
    return url($path) . '?v=' . $version;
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
 * Load authoritative product catalogue data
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
    return array_filter($products, static fn($p) => $p['category'] === $category);
}
