<?php
/**
 * WUXI HASEN — immyhitech.com — SEO head block
 * -----------------------------------------------------------------------------
 * PUT THIS FILE in your site's include folder, next to your header file.
 * Then, in the header file, replace the existing meta block with:
 *
 *     <?php include __DIR__ . '/seo-head.php'; ?>
 *
 * AND DELETE these three lines from the header file, because this file now
 * outputs them (leaving them in means every page has duplicate tags):
 *
 *     <title>...</title>
 *     <meta name="description" content="...">
 *     <meta name="keywords" content="...">
 *
 * The per-page titles and descriptions live in seo-pages.php. Edit text there,
 * not in the individual page files.
 *
 * Written to run on PHP 5.6 as well as 7/8 (no null-coalescing operator).
 * -----------------------------------------------------------------------------
 * WHAT THIS FIXES on all 50 crawled pages, all currently at 0% coverage:
 *   missing canonical, canonical not self-referencing, no JSON-LD,
 *   no breadcrumb schema, no og:title, no og:description, no Twitter Card,
 *   missing hreflang, obsolete meta keywords.
 */

/* ======================= CONFIG — edit these to match reality ============== */
$SEO_SITE  = 'https://www.immyhitech.com';
$SEO_NAME  = 'WUXI HASEN';
$SEO_ORG   = 'WUXI HASEN IMPORT AND EXPORT CO., LTD';
$SEO_EMAIL = 'amina@immyhitech.com';
$SEO_PHONE = '+86-138-1201-6908';

// Real 1200x630 image (deploy/og-default.jpg — already made, upload it).
// A missing or wrong og:image is why links look blank inside WhatsApp.
// /Public/images/ is an existing, publicly reachable folder on this site
// (verified via the live 404 page, which loads /Public/images/msn.jpg).
$SEO_OGIMG = $SEO_SITE . '/Public/images/og-default.jpg';
// TODO still points at a file that may not exist — open the live site, right-click
// the header logo, "Copy image address", and paste the real path here.
$SEO_LOGO  = $SEO_SITE . '/Public/images/logo.png';

// Found by the audit: the site says "Agriculture Machine Manufacturer", but
// this business is a supplier, not the manufacturer of these machines (and
// definitely not of the STIF explosion-protection range, which is French).
// Leave FALSE so the schema claims "brand" only. Set TRUE only if you are
// genuinely the manufacturer of every product on the page.
$SEO_CLAIM_MANUFACTURER = false;

// Optional hreflang map: 'English path' => 'Spanish path'. Only add pairs where
// BOTH pages really exist — a hreflang pointing at a 404 hurts you.
// Your Spanish article is at:
//   /news/SistemasIndustrialesdeManejoyDosificacióndeHarinaAGranel.html
// Add its English counterpart here once you have one.
$SEO_HREFLANG = array();

/* ======================= resolve the current page ========================= */
$SEO_PAGES = require __DIR__ . '/seo-pages.php';

$SEO_PATH = parse_url(isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/', PHP_URL_PATH);
if ($SEO_PATH === null || $SEO_PATH === false || $SEO_PATH === '') {
    $SEO_PATH = '/';
}
$SEO_PATH = preg_replace('#/+#', '/', $SEO_PATH);            // collapse //
$SEO_PATH = preg_replace('#/index\.php$#i', '/', $SEO_PATH); // /x/index.php -> /x/

$SEO_ENTRY = null;
if (isset($SEO_PAGES[$SEO_PATH])) {
    $SEO_ENTRY = $SEO_PAGES[$SEO_PATH];
} else {
    // tolerate trailing-slash differences between the table and the real URL
    $alt = rtrim($SEO_PATH, '/');
    if ($alt !== '') {
        if (isset($SEO_PAGES[$alt . '/'])) {
            $SEO_ENTRY = $SEO_PAGES[$alt . '/'];
        } elseif (isset($SEO_PAGES[$alt])) {
            $SEO_ENTRY = $SEO_PAGES[$alt];
        }
    }
}

/* ======================= defaults when a page is not listed =============== */
$SEO_TITLE_D = $SEO_NAME . ' | Flour Mill Equipment & Spare Parts Supplier';
$SEO_DESC_D  = 'Supplier of flour mill machines, equipment and spare parts from Wuxi, '
             . 'China. Complete grain processing lines from 60 to 3,000 t/day. '
             . 'More than 30 years in the trade.';

$SEO_TITLE  = isset($SEO_ENTRY['title']) ? $SEO_ENTRY['title'] : $SEO_TITLE_D;
$SEO_DESC   = isset($SEO_ENTRY['desc'])  ? $SEO_ENTRY['desc']  : $SEO_DESC_D;
$SEO_TYPE   = isset($SEO_ENTRY['type'])  ? $SEO_ENTRY['type']  : 'website';
$SEO_H1     = isset($SEO_ENTRY['h1'])    ? $SEO_ENTRY['h1']    : $SEO_TITLE;
$SEO_NOIDX  = !empty($SEO_ENTRY['noindex']);
$SEO_ISPROD = !empty($SEO_ENTRY['product']);
$SEO_IMG    = isset($SEO_ENTRY['image']) ? $SEO_ENTRY['image'] : $SEO_OGIMG;

$SEO_CANON  = $SEO_SITE . $SEO_PATH;
$SEO_ESC_T  = htmlspecialchars($SEO_TITLE, ENT_QUOTES, 'UTF-8');
$SEO_ESC_D  = htmlspecialchars($SEO_DESC,  ENT_QUOTES, 'UTF-8');

/* ======================= helpers for the page BODY ======================== */
/* Guarded with function_exists on purpose: if a page includes this file (or the
   header that includes it) more than once in a request - which several PHP
   templates do with include rather than include_once - an unguarded function
   would fatals with "Cannot redeclare seo_h1()" and white-screen the page. */
if (!function_exists('seo_h1')) {
    /** The one H1 for this page. Use it exactly once, in the body. */
    function seo_h1()        { return htmlspecialchars($GLOBALS['SEO_H1'], ENT_QUOTES, 'UTF-8'); }
    function seo_title()     { return htmlspecialchars($GLOBALS['SEO_TITLE'], ENT_QUOTES, 'UTF-8'); }
    function seo_desc()      { return htmlspecialchars($GLOBALS['SEO_DESC'], ENT_QUOTES, 'UTF-8'); }
    function seo_canonical() { return $GLOBALS['SEO_CANON']; }
    /** True when this page should carry noindex,follow (12 pages do). */
    function seo_is_noindex(){ return !empty($GLOBALS['SEO_NOIDX']); }
}
?>
<title><?php echo $SEO_ESC_T; ?></title>
<meta name="description" content="<?php echo $SEO_ESC_D; ?>">
<?php if ($SEO_NOIDX): ?>
<meta name="robots" content="noindex, follow">
<?php else: ?>
<meta name="robots" content="index, follow, max-image-preview:large">
<?php endif; ?>
<link rel="canonical" href="<?php echo htmlspecialchars($SEO_CANON, ENT_QUOTES, 'UTF-8'); ?>">
<?php
/* hreflang — only for pages that genuinely have a translated twin */
if (!empty($SEO_HREFLANG)) {
    $__en = isset($SEO_HREFLANG[$SEO_PATH]) ? $SEO_HREFLANG[$SEO_PATH] : ($SEO_PATH === '/' ? '/' : '');
    if ($__en !== '') {
        echo '<link rel="alternate" hreflang="en" href="'
           . htmlspecialchars($SEO_SITE . $SEO_PATH, ENT_QUOTES, 'UTF-8') . '">' . "\n";
        echo '<link rel="alternate" hreflang="es" href="'
           . htmlspecialchars($SEO_SITE . $__en, ENT_QUOTES, 'UTF-8') . '">' . "\n";
        echo '<link rel="alternate" hreflang="x-default" href="'
           . htmlspecialchars($SEO_SITE . $SEO_PATH, ENT_QUOTES, 'UTF-8') . '">' . "\n";
    }
}
?>
<meta property="og:type" content="<?php echo htmlspecialchars($SEO_TYPE, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:title" content="<?php echo $SEO_ESC_T; ?>">
<meta property="og:description" content="<?php echo $SEO_ESC_D; ?>">
<meta property="og:url" content="<?php echo htmlspecialchars($SEO_CANON, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:site_name" content="<?php echo $SEO_NAME; ?>">
<meta property="og:image" content="<?php echo htmlspecialchars($SEO_IMG, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo $SEO_ESC_T; ?>">
<meta name="twitter:description" content="<?php echo $SEO_ESC_D; ?>">
<meta name="twitter:image" content="<?php echo htmlspecialchars($SEO_IMG, ENT_QUOTES, 'UTF-8'); ?>">
<?php
/* ======================= JSON-LD: Organization + WebSite ================== */
$__org = array(
    '@type'    => 'Organization',
    '@id'      => $SEO_SITE . '/#organization',
    'name'     => $SEO_ORG,
    'alternateName' => $SEO_NAME,
    'url'      => $SEO_SITE . '/',
    'logo'     => $SEO_LOGO,
    'email'    => $SEO_EMAIL,
    'telephone'=> $SEO_PHONE,
    'address'  => array(
        '@type' => 'PostalAddress',
        'streetAddress'   => "#587-2-2015 Sheng'An West Road, Qianqiao",
        'addressLocality' => 'Wuxi',
        'addressRegion'   => 'Jiangsu',
        'addressCountry'  => 'CN',
    ),
    'description' => 'Supplier of flour mill machines, equipment and spare parts from Wuxi, '
                   . 'China, with more than 30 years in the trade. Complete grain processing '
                   . 'lines from 60 to 3,000 t/day, plus milling, sifting, conveying, weighing '
                   . 'and packing equipment.',
    'knowsAbout' => array(
        'flour mill machinery', 'grain processing equipment', 'roller mills',
        'plansifters', 'purifiers', 'pneumatic conveying', 'bulk powder handling',
        'grain mill spare parts',
    ),
    'areaServed' => array(
        array('@type' => 'Place', 'name' => 'Asia'),
        array('@type' => 'Place', 'name' => 'Middle East'),
        array('@type' => 'Place', 'name' => 'South America'),
    ),
    'contactPoint' => array(array(
        '@type' => 'ContactPoint',
        'telephone' => $SEO_PHONE,
        'email' => $SEO_EMAIL,
        'contactType' => 'sales',
        'availableLanguage' => array('en', 'zh', 'es'),
    )),
);
$__site = array(
    '@type'    => 'WebSite',
    '@id'      => $SEO_SITE . '/#website',
    'url'      => $SEO_SITE . '/',
    'name'     => $SEO_NAME,
    'publisher'=> array('@id' => $SEO_SITE . '/#organization'),
    'inLanguage' => 'en',
);
$__graph = array($__org, $__site);

/* ======================= JSON-LD: BreadcrumbList ========================== */
if ($SEO_PATH !== '/') {
    $__crumbs = array(array('name' => 'Home', 'item' => $SEO_SITE . '/'));
    if (strpos($SEO_PATH, '/product/') === 0) {
        $__crumbs[] = array('name' => 'Flour Mill Equipment',
                            'item' => $SEO_SITE . '/Flour-Mill-Machines.html');
    } elseif (strpos($SEO_PATH, '/news/') === 0) {
        $__crumbs[] = array('name' => 'Industry News',
                            'item' => $SEO_SITE . '/Industrial-news.html');
    }
    $__crumbs[] = array('name' => $SEO_H1, 'item' => $SEO_CANON);

    $__list = array();
    $__pos = 1;
    foreach ($__crumbs as $c) {
        $__list[] = array('@type' => 'ListItem', 'position' => $__pos,
                          'name' => $c['name'], 'item' => $c['item']);
        $__pos++;
    }
    $__graph[] = array('@type' => 'BreadcrumbList', 'itemListElement' => $__list);
}

/* ======================= JSON-LD: Product (24 pages) ====================== */
if ($SEO_ISPROD) {
    $__prod = array(
        '@type'       => 'Product',
        'name'        => $SEO_H1,
        'url'         => $SEO_CANON,
        'description' => $SEO_DESC,
        'brand'       => array('@type' => 'Brand', 'name' => $SEO_NAME),
        'category'    => 'Flour mill equipment',
    );
    if ($SEO_CLAIM_MANUFACTURER) {
        $__prod['manufacturer'] = array('@id' => $SEO_SITE . '/#organization');
    }
    // Deliberately NO offers and NO aggregateRating:
    //  - you have no independent customer reviews, and inventing ratings is
    //    treated as spam and can cost you rich results site-wide;
    //  - B2B machine prices are not published.
    $__graph[] = $__prod;
}

/* ======================= JSON-LD: FAQPage (opt-in per page) ================ */
// Only emitted when the page body actually shows these questions and answers.
// Google requires the markup to match visible content, so never list a FAQ
// here that is not printed on the page.
if (!empty($SEO_ENTRY['faq']) && is_array($SEO_ENTRY['faq'])) {
    $__faqitems = array();
    foreach ($SEO_ENTRY['faq'] as $__f) {
        if (empty($__f['q']) || empty($__f['a'])) { continue; }
        $__faqitems[] = array(
            '@type'          => 'Question',
            'name'           => $__f['q'],
            'acceptedAnswer' => array('@type' => 'Answer', 'text' => $__f['a']),
        );
    }
    if ($__faqitems) {
        $__graph[] = array('@type' => 'FAQPage', 'mainEntity' => $__faqitems);
    }
}

echo '<script type="application/ld+json">'
   . json_encode(array('@context' => 'https://schema.org', '@graph' => $__graph),
                 JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
   . '</script>' . "\n";
?>
