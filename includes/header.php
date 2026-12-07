<?php

$siteUrl = 'https://statussaver.site';


$documentRoot = realpath(
    $_SERVER['DOCUMENT_ROOT']
    ?? ''
);

$siteRoot = realpath(
    dirname(__DIR__)
);

$basePath = '';

if (
    $documentRoot !== false &&
    $siteRoot !== false
) {

    $documentRootNormalized = rtrim(
        str_replace('\\', '/', $documentRoot),
        '/'
    );

    $siteRootNormalized = rtrim(
        str_replace('\\', '/', $siteRoot),
        '/'
    );

    if (
        str_starts_with(
            strtolower($siteRootNormalized . '/'),
            strtolower($documentRootNormalized . '/')
        )
    ) {

        $relativePath = substr(
            $siteRootNormalized,
            strlen($documentRootNormalized)
        );

        $basePath =
            '/'
            .
            trim($relativePath, '/');

        if ($basePath === '/') {
            $basePath = '';
        }
    }
}


if (!function_exists('site_path')) {

    function site_path(
        string $path = ''
    ): string {

        global $basePath;

        $path = trim($path);

        if (
            $path === '' ||
            $path === '/'
        ) {

            return
                $basePath === ''
                    ? '/'
                    : $basePath . '/';
        }

        return
            ($basePath === '' ? '' : $basePath)
            .
            '/'
            .
            ltrim($path, '/');
    }
}


if (!isset($pageTitle)) {

    $pageTitle =
        'Status Saver – Android Status Saving Guides & Resources';
}


if (!isset($pageDescription)) {

    $pageDescription =
        'Practical guides and information about Android status saving, folder permissions, local media storage, privacy, security and Status Saver.';
}


if (!isset($pageKeywords)) {

    $pageKeywords =
        'status saver, Android status saver, WhatsApp status folder, Storage Access Framework, MediaStore, Private Vault';
}


if (!isset($pageRobots)) {

    $pageRobots =
        'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
}


if (!isset($ogType)) {

    $ogType =
        'website';
}


$currentPage = basename(
    $_SERVER['SCRIPT_FILENAME']
    ?? 'index.php'
);


if ($currentPage === '404.php') {
    $pageRobots = 'noindex, follow';
}


if (!isset($pageName)) {

    $pageName = match ($currentPage) {

        'index.php' =>
            'Home',

        'about.php' =>
            'About App',

        'how-it-works.php' =>
            'How It Works',

        'faqs.php' =>
            'FAQs',

        'resources.php' =>
            'Guides & Resources',

        'android-status-folder-guide.php' =>
            'Android Status Folder Guide',

        'android-storage-access-framework-guide.php' =>
            'Storage Access Framework Guide',

        'privacy-policy.php' =>
            'Privacy Policy',

        'terms.php', 'terms-and-conditions.php' =>
            'Terms & Conditions',

        'contact.php' =>
            'Contact',

        '404.php' =>
            'Page Not Found',

        default =>
            'Status Saver'
    };
}


$canonicalPath = match ($currentPage) {

    'index.php' =>
        '/',

    'about.php' =>
        '/about',

    'how-it-works.php' =>
        '/how-it-works',

    'faqs.php' =>
        '/faqs',

    'resources.php' =>
        '/resources',

    'android-status-folder-guide.php' =>
        '/android-status-folder-guide',

    'android-storage-access-framework-guide.php' =>
        '/android-storage-access-framework-guide',

    'privacy-policy.php' =>
        '/privacy-policy',

    'terms.php', 'terms-and-conditions.php' =>
        '/terms-and-conditions',

    'contact.php' =>
        '/contact',

    default =>
        null
};


$canonicalUrl =
    $canonicalPath !== null
        ? $siteUrl . $canonicalPath
        : null;

// Unmapped PHP pages should not be indexed without a stable canonical URL.
if ($canonicalPath === null && $currentPage !== '404.php') {
    $pageRobots = 'noindex, follow';
}


$isResourcePage = in_array(
    $currentPage,
    [
        'resources.php',
        'android-status-folder-guide.php',
        'android-storage-access-framework-guide.php'
    ],
    true
);


$isArticlePage = in_array(
    $currentPage,
    [
        'android-status-folder-guide.php',
        'android-storage-access-framework-guide.php'
    ],
    true
);

?>
<!DOCTYPE html>

<html lang="en-GB">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title><?php echo htmlspecialchars($pageTitle); ?></title>

    <meta
        name="description"
        content="<?php echo htmlspecialchars($pageDescription); ?>"
    >

    <meta
        name="robots"
        content="<?php echo htmlspecialchars($pageRobots); ?>"
    >

    <meta
        name="googlebot"
        content="<?php echo htmlspecialchars($pageRobots); ?>"
    >

    <meta name="author" content="Muneeb Dev">

    <meta
        name="application-name"
        content="Status Saver – Save & Share"
    >


    <?php if ($canonicalUrl !== null): ?>

        <link
            rel="canonical"
            href="<?php echo htmlspecialchars($canonicalUrl); ?>"
        >

    <?php endif; ?>


    <meta
        name="theme-color"
        content="#081018"
    >

    <meta
        name="color-scheme"
        content="dark light"
    >


    <link
        rel="icon"
        href="<?php echo htmlspecialchars(
            site_path('assets/images/favicon.ico')
        ); ?>"
    >

    <link
        rel="icon"
        type="image/png"
        sizes="32x32"
        href="<?php echo htmlspecialchars(
            site_path('assets/images/favicon-32x32.png')
        ); ?>"
    >

    <link
        rel="icon"
        type="image/png"
        sizes="48x48"
        href="<?php echo htmlspecialchars(
            site_path('assets/images/favicon-48x48.png')
        ); ?>"
    >

    <link
        rel="apple-touch-icon"
        sizes="180x180"
        href="<?php echo htmlspecialchars(
            site_path('assets/images/apple-touch-icon.png')
        ); ?>"
    >

    <link
        rel="manifest"
        href="<?php echo htmlspecialchars(
            site_path('assets/site.webmanifest')
        ); ?>"
    >


    <meta
        property="og:type"
        content="<?php echo htmlspecialchars($ogType); ?>"
    >

    <meta
        property="og:site_name"
        content="Status Saver – Save & Share"
    >

    <meta
        property="og:title"
        content="<?php echo htmlspecialchars($pageTitle); ?>"
    >

    <meta
        property="og:description"
        content="<?php echo htmlspecialchars($pageDescription); ?>"
    >

    <meta
        property="og:locale"
        content="en_GB"
    >


    <?php if ($canonicalUrl !== null): ?>

        <meta
            property="og:url"
            content="<?php echo htmlspecialchars($canonicalUrl); ?>"
        >

    <?php endif; ?>


    <meta
        name="twitter:card"
        content="summary"
    >

    <meta
        name="twitter:title"
        content="<?php echo htmlspecialchars($pageTitle); ?>"
    >

    <meta
        name="twitter:description"
        content="<?php echo htmlspecialchars($pageDescription); ?>"
    >


    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >


    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    >


    <link
        rel="stylesheet"
        href="<?php echo htmlspecialchars(
            site_path('assets/css/style.css')
        ); ?>"
    >

    <link
        rel="stylesheet"
        href="<?php echo htmlspecialchars(
            site_path('assets/css/pages.css')
        ); ?>"
    >


    <script type="application/ld+json">
    <?php

    echo json_encode(
        [
            '@context' =>
                'https://schema.org',

            '@type' =>
                'WebSite',

            'name' =>
                'Status Saver – Save & Share',

            'url' =>
                $siteUrl . '/',

            'description' =>
                'Android status saving guides, privacy information, troubleshooting resources and official Status Saver support.',

            'publisher' => [

                '@type' =>
                    'Organization',

                'name' =>
                    'Muneeb Dev',

                'url' =>
                    $siteUrl . '/'
            ]
        ],
        JSON_UNESCAPED_SLASHES |
        JSON_UNESCAPED_UNICODE |
        JSON_PRETTY_PRINT |
        JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
    );

    ?>
    </script>


    <script type="application/ld+json">
    <?php

    echo json_encode(
        [
            '@context' =>
                'https://schema.org',

            '@type' =>
                'Organization',

            'name' =>
                'Muneeb Dev',

            'url' =>
                $siteUrl . '/',

            'email' =>
                'mailto:info@statussaver.site',

            'brand' => [

                '@type' =>
                    'Brand',

                'name' =>
                    'Status Saver – Save & Share'
            ]
        ],
        JSON_UNESCAPED_SLASHES |
        JSON_UNESCAPED_UNICODE |
        JSON_PRETTY_PRINT |
        JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
    );

    ?>
    </script>


    <?php if ($currentPage === 'index.php'): ?>

        <script type="application/ld+json">
        <?php

        echo json_encode(
            [
                '@context' =>
                    'https://schema.org',

                '@type' =>
                    'SoftwareApplication',

                'name' =>
                    'Status Saver – Save & Share',

                'url' =>
                    $siteUrl . '/',

                'description' =>
                    'A privacy-focused Android utility for viewing, saving, organising, sharing and protecting status photos and videos from folders explicitly authorised by the user.',

                'applicationCategory' =>
                    'UtilitiesApplication',

                'operatingSystem' =>
                    'Android',

                'author' => [

                    '@type' =>
                        'Organization',

                    'name' =>
                        'Muneeb Dev'
                ]
            ],
            JSON_UNESCAPED_SLASHES |
            JSON_UNESCAPED_UNICODE |
            JSON_PRETTY_PRINT |
        JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
        );

        ?>
        </script>

    <?php endif; ?>


    <?php if (
        $currentPage !== 'index.php' &&
        $currentPage !== '404.php' &&
        $canonicalUrl !== null
    ): ?>

        <script type="application/ld+json">
        <?php

        $breadcrumbItems = [

            [
                '@type' =>
                    'ListItem',

                'position' =>
                    1,

                'name' =>
                    'Home',

                'item' =>
                    $siteUrl . '/'
            ]
        ];


        if ($isArticlePage) {

            $breadcrumbItems[] = [

                '@type' =>
                    'ListItem',

                'position' =>
                    2,

                'name' =>
                    'Guides & Resources',

                'item' =>
                    'https://statussaver.site/resources'
            ];

            $breadcrumbItems[] = [

                '@type' =>
                    'ListItem',

                'position' =>
                    3,

                'name' =>
                    $pageName,

                'item' =>
                    $canonicalUrl
            ];

        } else {

            $breadcrumbItems[] = [

                '@type' =>
                    'ListItem',

                'position' =>
                    2,

                'name' =>
                    $pageName,

                'item' =>
                    $canonicalUrl
            ];
        }


        echo json_encode(
            [
                '@context' =>
                    'https://schema.org',

                '@type' =>
                    'BreadcrumbList',

                'itemListElement' =>
                    $breadcrumbItems
            ],
            JSON_UNESCAPED_SLASHES |
            JSON_UNESCAPED_UNICODE |
            JSON_PRETTY_PRINT |
        JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
        );

        ?>
        </script>

    <?php endif; ?>


    <script
        async
        src="https://www.googletagmanager.com/gtag/js?id=G-LLGTB78WGC"
    ></script>

    <script>

        window.dataLayer =
            window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }

        gtag(
            'js',
            new Date()
        );

        gtag(
            'config',
            'G-LLGTB78WGC'
        );

    </script>

</head>


<body>


<header class="site-header">

    <div class="container header-inner">


        <a
            href="<?php echo htmlspecialchars(site_path()); ?>"
            class="brand brand-logo"
            aria-label="Status Saver – Save & Share Home"
        >

            <img
                src="<?php echo htmlspecialchars(
                    site_path(
                        'assets/images/status-saver-logo-dark.png'
                    )
                ); ?>"
                alt="Status Saver – Save & Share"
                class="site-logo site-logo-dark"
                width="420"
                height="120"
            >


            <img
                src="<?php echo htmlspecialchars(
                    site_path(
                        'assets/images/status-saver-logo-light.png'
                    )
                ); ?>"
                alt=""
                aria-hidden="true"
                class="site-logo site-logo-light"
                width="420"
                height="120"
            >

        </a>


        <nav
            class="main-nav"
            id="mainNav"
            aria-label="Primary navigation"
        >

            <a
                href="<?php echo htmlspecialchars(site_path()); ?>"
                <?php
                echo
                    $currentPage === 'index.php'
                        ? 'class="active" aria-current="page"'
                        : '';
                ?>
            >
                Home
            </a>


            <a
                href="<?php echo htmlspecialchars(
                    site_path('about')
                ); ?>"
                <?php
                echo
                    $currentPage === 'about.php'
                        ? 'class="active" aria-current="page"'
                        : '';
                ?>
            >
                About
            </a>


            <a
                href="<?php echo htmlspecialchars(
                    site_path('how-it-works')
                ); ?>"
                <?php
                echo
                    $currentPage === 'how-it-works.php'
                        ? 'class="active" aria-current="page"'
                        : '';
                ?>
            >
                How It Works
            </a>


            <a
                href="<?php echo htmlspecialchars(
                    site_path('resources')
                ); ?>"
                <?php
                echo
                    $isResourcePage
                        ? 'class="active" aria-current="page"'
                        : '';
                ?>
            >
                Resources
            </a>


            <a
                href="<?php echo htmlspecialchars(
                    site_path('faqs')
                ); ?>"
                <?php
                echo
                    $currentPage === 'faqs.php'
                        ? 'class="active" aria-current="page"'
                        : '';
                ?>
            >
                FAQs
            </a>


            <a
                href="<?php echo htmlspecialchars(
                    site_path('privacy-policy')
                ); ?>"
                <?php
                echo
                    $currentPage === 'privacy-policy.php'
                        ? 'class="active" aria-current="page"'
                        : '';
                ?>
            >
                Privacy
            </a>


            <a
                href="<?php echo htmlspecialchars(
                    site_path('contact')
                ); ?>"
                <?php
                echo
                    $currentPage === 'contact.php'
                        ? 'class="active" aria-current="page"'
                        : '';
                ?>
            >
                Contact
            </a>

        </nav>


        <div class="header-actions">

            <button
                type="button"
                class="theme-toggle"
                id="themeToggle"
                aria-label="Switch light or dark theme"
                title="Switch light or dark theme"
            >

                <i
                    class="fa-solid fa-moon"
                    aria-hidden="true"
                ></i>

            </button>


            <a
                href="https://play.google.com/store/apps/details?id=com.muneebdev.statussaver"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="Get Status Saver on Google Play"
                class="btn btn-primary header-download"
            >

                <i
                    class="fa-brands fa-google-play"
                    aria-hidden="true"
                ></i>

                Get the App

            </a>


            <button
                type="button"
                class="mobile-menu-btn"
                id="mobileMenuBtn"
                aria-label="Open navigation menu"
                aria-controls="mainNav"
                aria-expanded="false"
            >

                <i
                    class="fa-solid fa-bars"
                    aria-hidden="true"
                ></i>

            </button>

        </div>

    </div>

</header>


<?php if (
    $currentPage !== 'index.php' &&
    $currentPage !== '404.php'
): ?>

    <nav
        aria-label="Breadcrumb"
        style="
            border-bottom:1px solid var(--border);
            background:var(--background-secondary);
        "
    >

        <div
            class="container"
            style="
                display:flex;
                align-items:center;
                gap:9px;
                min-height:46px;
                font-size:12px;
                color:var(--text-secondary);
                flex-wrap:wrap;
            "
        >

            <a
                href="<?php echo htmlspecialchars(site_path()); ?>"
                style="color:var(--text-secondary);"
            >

                <i
                    class="fa-solid fa-house"
                    aria-hidden="true"
                ></i>

                Home

            </a>


            <i
                class="fa-solid fa-chevron-right"
                aria-hidden="true"
                style="
                    font-size:8px;
                    color:var(--text-muted);
                "
            ></i>


            <?php if ($isArticlePage): ?>

                <a
                    href="<?php echo htmlspecialchars(
                        site_path('resources')
                    ); ?>"
                    style="color:var(--text-secondary);"
                >
                    Resources
                </a>


                <i
                    class="fa-solid fa-chevron-right"
                    aria-hidden="true"
                    style="
                        font-size:8px;
                        color:var(--text-muted);
                    "
                ></i>

            <?php endif; ?>


            <span
                aria-current="page"
                style="
                    color:var(--primary);
                    font-weight:700;
                "
            >
                <?php echo htmlspecialchars($pageName); ?>
            </span>

        </div>

    </nav>

<?php endif; ?>


<main id="main-content">