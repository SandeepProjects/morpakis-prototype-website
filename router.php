<?php
/**
 * MORPHAKIS CYPRIOT FOODS — LOCAL DEVELOPMENT ROUTER
 * Used by PHP Built-in Web Server: php -S 127.0.0.1:8000 router.php
 */

declare(strict_types=1);

$sendRouterSecurityHeaders = static function (): void {
    if (headers_sent()) {
        return;
    }
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()');
    header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:; font-src 'self'; connect-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'self'");
};

$rawPath = parse_url((string)($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?? '/';
$uri = rawurldecode($rawPath);

// Reject null bytes and directory traversal segments immediately
if ($uri === '' || str_contains($uri, "\0") || preg_match('#(?:^|/)\.\.(?:/|$)#', str_replace('\\', '/', $uri))) {
    http_response_code(403);
    $sendRouterSecurityHeaders();
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'Forbidden';
    return true;
}

// 1. Direct handler routing (allowlist contact-submit.php strictly)
if ($uri === '/handlers/contact-submit.php') {
    $handlersRoot = realpath(__DIR__ . '/handlers');
    $handlerFile = realpath(__DIR__ . '/handlers/contact-submit.php');
    if ($handlersRoot !== false && $handlerFile !== false && str_starts_with($handlerFile, $handlersRoot . DIRECTORY_SEPARATOR) && is_file($handlerFile)) {
        require $handlerFile;
        return true;
    }
} elseif (str_starts_with($uri, '/handlers/')) {
    http_response_code(403);
    $sendRouterSecurityHeaders();
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'Forbidden';
    return true;
}

// 2. Root homepage routing
if ($uri === '/' || $uri === '/index.php') {
    require __DIR__ . '/public/index.php';
    return true;
}

// 3. Resolve files strictly within /public
$publicRoot = realpath(__DIR__ . '/public');
if ($publicRoot !== false) {
    $candidate = $publicRoot . str_replace('/', DIRECTORY_SEPARATOR, $uri);
    $realTarget = realpath($candidate);

    if ($realTarget !== false && str_starts_with($realTarget, $publicRoot . DIRECTORY_SEPARATOR) && is_file($realTarget)) {
        $ext = strtolower(pathinfo($realTarget, PATHINFO_EXTENSION));

        if ($ext === 'php') {
            require $realTarget;
            return true;
        }

        $mimeTypes = [
            'css'   => 'text/css; charset=UTF-8',
            'js'    => 'application/javascript; charset=UTF-8',
            'json'  => 'application/json; charset=UTF-8',
            'svg'   => 'image/svg+xml',
            'png'   => 'image/png',
            'jpg'   => 'image/jpeg',
            'jpeg'  => 'image/jpeg',
            'webp'  => 'image/webp',
            'ico'   => 'image/x-icon',
            'xml'   => 'application/xml; charset=UTF-8',
            'txt'   => 'text/plain; charset=UTF-8',
            'pdf'   => 'application/pdf',
            'woff'  => 'font/woff',
            'woff2' => 'font/woff2',
            'ttf'   => 'font/ttf',
        ];

        $sendRouterSecurityHeaders();
        if (isset($mimeTypes[$ext])) {
            header('Content-Type: ' . $mimeTypes[$ext]);
        }
        if (isset($_GET['v']) || $ext === 'woff2') {
            header('Cache-Control: public, max-age=31536000, immutable');
        } else {
            header('Cache-Control: public, max-age=86400');
        }
        readfile($realTarget);
        return true;
    }

    // 4. Support clean extensionless URLs within /public
    $realExtPhp = realpath($candidate . '.php');
    if ($realExtPhp !== false && str_starts_with($realExtPhp, $publicRoot . DIRECTORY_SEPARATOR) && is_file($realExtPhp)) {
        require $realExtPhp;
        return true;
    }
}

http_response_code(404);
$sendRouterSecurityHeaders();
header('Content-Type: text/html; charset=UTF-8');
echo '<h1>404 Not Found</h1><p>The requested URL was not found on this server.</p>';
return true;
