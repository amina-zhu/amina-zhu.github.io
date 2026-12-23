<?php
/**
 * WUXI HASEN — stand-alone verifier for seo-head.php
 * -----------------------------------------------------------------------------
 * Upload this next to seo-head.php and seo-pages.php, look at it, then DELETE it.
 * It prints exactly what seo-head.php would output for any path, so you can
 * confirm the tags are right BEFORE you touch the live header file.
 *
 *   Browser:  https://www.immyhitech.com/test-seo-head.php?p=/product/High-Plansifter.html
 *   CLI:      php test-seo-head.php /product/High-Plansifter.html
 *
 * No argument = it runs a built-in sweep over the homepage, a product page, a
 * page that must be noindexed, and a URL that is not in the table at all.
 */

$paths = array();
if (isset($_GET['p'])) {
    $paths[] = $_GET['p'];
} elseif (isset($argv[1])) {
    $paths[] = $argv[1];
} else {
    $paths = array(
        '/',                                          // homepage
        '/product/High-Plansifter.html',              // a real product page
        '/product_tags_53.html',                      // must come out noindex
        '/photo-23-417.html',                         // must come out noindex
        '/this-page-does-not-exist.html',             // fallback behaviour
    );
}

if (!headers_sent()) {
    header('Content-Type: text/plain; charset=utf-8');
}

foreach ($paths as $p) {
    $_SERVER['REQUEST_URI'] = $p;
    echo str_repeat('=', 78) . "\n";
    echo "REQUEST: $p\n";
    echo str_repeat('=', 78) . "\n";
    include __DIR__ . '/seo-head.php';
    echo "\n\n";
}
