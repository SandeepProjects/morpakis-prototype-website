<?php
/**
 * MORPHAKIS CYPRIOT FOODS — LOCAL DEVELOPMENT ROUTER
 * Used by PHP Built-in Web Server: php -S localhost:8000 router.php
 */

declare(strict_types=1);

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');

// 1. Direct handlers routing
if (str_starts_with($uri, '/handlers/')) {
    $handlerFile = __DIR__ . $uri;
    if (file_exists($handlerFile)) {
        require $handlerFile;
        return true;
    }
}

// 2. Root homepage routing
if ($uri === '/' || $uri === '/index.php') {
    require __DIR__ . '/public/index.php';
    return true;
}

// 3. Resolve files within /public
$target = __DIR__ . '/public' . $uri;

if (file_exists($target) && !is_dir($target)) {
    $ext = strtolower(pathinfo($target, PATHINFO_EXTENSION));
    
    // Execute PHP templates
    if ($ext === 'php') {
        require $target;
        return true;
    }
    
    // Map static asset MIME types accurately
    $mimeTypes = [
        'css'   => 'text/css',
        'js'    => 'application/javascript',
        'json'  => 'application/json',
        'svg'   => 'image/svg+xml',
        'png'   => 'image/png',
        'jpg'   => 'image/jpeg',
        'jpeg'  => 'image/jpeg',
        'webp'  => 'image/webp',
        'ico'   => 'image/x-icon',
        'xml'   => 'application/xml',
        'txt'   => 'text/plain',
        'pdf'   => 'application/pdf',
        'woff'  => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf'   => 'font/ttf',
    ];
    
    if (isset($mimeTypes[$ext])) {
        header('Content-Type: ' . $mimeTypes[$ext]);
    }
    readfile($target);
    return true;
}

// 4. Support clean URLs without .php extension
if (file_exists($target . '.php')) {
    require $target . '.php';
    return true;
}

http_response_code(404);
echo "<h1>404 Not Found</h1><p>The requested URL was not found on this server.</p>";
return true;
