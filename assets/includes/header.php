<?php
// ---------------------------------------------------------------
// SEO defaults. Each page may set these BEFORE requiring this file.
// Any value a page does not set falls back to the site-wide default.
// ---------------------------------------------------------------
$seo_site_name = 'Punnagai Pookal Madurai';
$seo_base_url  = 'https://www.punnagaipookal.com';

$page_title       = $page_title       ?? 'Punnagai Pookal Madurai – Special School for Children with Special Needs | Aishwaryam Trust';
$page_description = $page_description ?? 'Punnagai Pookal Madurai (புன்னகைப் பூக்கள் மதுரை) is a special school run by Aishwaryam Trust, supporting children with autism, cerebral palsy, muscular dystrophy and intellectual disabilities. Free medicines and rural health camps.';
$page_keywords    = $page_keywords    ?? 'Punnagai Pookal Madurai, புன்னகைப் பூக்கள் மதுரை, Aishwaryam Trust, special needs school Madurai, autism, cerebral palsy, muscular dystrophy, intellectual disability, free medicines, rural health camps';
$page_robots      = $page_robots      ?? 'index, follow';
$page_image       = $page_image       ?? $seo_base_url . '/assets/img/home/punnagaipookal-home-1.jpg';

// Canonical URL: clean URL (no .php), matching the links in the navigation and sitemap.
// Pages may override with $page_canonical.
$seo_script = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php', '.php');
$seo_path   = ($seo_script === 'index') ? '' : $seo_script;
$page_canonical = $page_canonical ?? $seo_base_url . '/' . $seo_path;

// Structured data (JSON-LD): the school as an organization, the website, and this page.
$seo_schema = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type'           => 'EducationalOrganization',
            '@id'             => $seo_base_url . '/#organization',
            'name'            => 'Punnagai Pookal Madurai',
            'alternateName'   => ['Punnagai Pookal', 'புன்னகைப் பூக்கள் மதுரை'],
            'url'             => $seo_base_url . '/',
            'logo'            => $seo_base_url . '/assets/img/common/pp-black-text-logo.png',
            'description'     => 'Special school in Madurai, run by Aishwaryam Trust, for children with autism, cerebral palsy, muscular dystrophy and intellectual disabilities.',
            'parentOrganization' => [
                '@type' => 'Organization',
                'name'  => 'Aishwaryam Trust',
            ],
            'address' => [
                '@type'           => 'PostalAddress',
                'addressLocality' => 'Madurai',
                'addressRegion'   => 'Tamil Nadu',
                'addressCountry'  => 'IN',
            ],
            'telephone' => '+917418660200',
            'email'     => 'punnagaipookal619@gmail.com',
            'sameAs'    => [
                'https://www.facebook.com/people/Punnagai-Pookal-Madurai/61574666774045/',
                'https://www.instagram.com/aishwaryam_trust_official/',
            ],
        ],
        [
            '@type'     => 'WebSite',
            '@id'       => $seo_base_url . '/#website',
            'url'       => $seo_base_url . '/',
            'name'      => $seo_site_name,
            'publisher' => ['@id' => $seo_base_url . '/#organization'],
        ],
        [
            '@type'      => 'WebPage',
            '@id'        => $page_canonical . '#webpage',
            'url'        => $page_canonical,
            'name'       => $page_title,
            'description'=> $page_description,
            'isPartOf'   => ['@id' => $seo_base_url . '/#website'],
            'about'      => ['@id' => $seo_base_url . '/#organization'],
        ],
    ],
];
$seo_schema_json = json_encode($seo_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SEO -->
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($page_description); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($page_keywords); ?>">
    <meta name="author" content="Arputha Technologies">
    <meta name="robots" content="<?php echo htmlspecialchars($page_robots); ?>">
    <link rel="canonical" href="<?php echo htmlspecialchars($page_canonical); ?>">

    <!-- Open Graph (Facebook, WhatsApp, LinkedIn previews) -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?php echo htmlspecialchars($seo_site_name); ?>">
    <meta property="og:locale" content="en_IN">
    <meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($page_description); ?>">
    <meta property="og:url" content="<?php echo htmlspecialchars($page_canonical); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($page_image); ?>">

    <!-- Twitter / X card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($page_title); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($page_description); ?>">
    <meta name="twitter:image" content="<?php echo htmlspecialchars($page_image); ?>">

    <!-- Structured data -->
    <script type="application/ld+json"><?php echo $seo_schema_json; ?></script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

	<!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Baloo+Thambi+2:wght@400;600&family=Catamaran:wght@400;700&family=Noto+Sans+Tamil:wght@400;700&display=swap" rel="stylesheet">


	<!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/pp-styles.css">

    <!-- Favicon -->
	<link rel="icon" href="assets/img/common/favicon.png" type="image/x-icon">
	<link rel="apple-touch-icon" href="assets/img/common/apple-touch-icon.png">

</head>

<body class="d-flex flex-column min-vh-100">
    <a class="visually-hidden-focusable" href="#main-content">Skip to main content</a>
