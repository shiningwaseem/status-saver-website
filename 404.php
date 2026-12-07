<?php

http_response_code(404);

$pageTitle =
    'Page Not Found | Status Saver – Save & Share';

$pageDescription =
    'The requested page could not be found on the Status Saver – Save & Share website.';

$pageKeywords =
    'Status Saver page not found';

$pageRobots =
    'noindex, follow';

$pageName =
    'Page Not Found';

require_once __DIR__ . '/includes/header.php';

?>


<section class="page-hero">

    <div class="container">

        <div class="page-hero-inner">


            <div class="eyebrow">

                <i class="fa-solid fa-triangle-exclamation"></i>

                Error 404

            </div>


            <h1>
                This page
                <span>doesn't exist.</span>
            </h1>


            <p>
                The page may have been moved, renamed or removed.
                Use one of the links below to continue browsing
                the Status Saver website.
            </p>


            <div
                class="hero-actions"
                style="justify-content:center;"
            >

                <a
                    href="<?php echo htmlspecialchars(site_path()); ?>"
                    class="btn btn-primary"
                >

                    <i class="fa-solid fa-house"></i>

                    Back to Home

                </a>


                <a
                    href="<?php echo htmlspecialchars(site_path('faqs')); ?>"
                    class="btn btn-secondary"
                >

                    <i class="fa-regular fa-circle-question"></i>

                    View FAQs

                </a>

            </div>

        </div>

    </div>

</section>


<section class="section section-soft">

    <div class="container">


        <div class="section-heading center">

            <span class="section-label">
                Useful links
            </span>

            <h2>
                Where would you like to go?
            </h2>

        </div>


        <div class="feature-grid">


            <article class="feature-card">

                <div class="feature-icon">

                    <i class="fa-solid fa-circle-info"></i>

                </div>

                <h3>
                    About App
                </h3>

                <p>
                    Learn about Status Saver and its
                    privacy-focused Android features.
                </p>

                <div
                    class="hero-actions"
                    style="justify-content:flex-start;"
                >

                    <a
                        href="<?php echo htmlspecialchars(site_path('about')); ?>"
                        class="btn btn-secondary"
                    >
                        About Status Saver
                    </a>

                </div>

            </article>


            <article class="feature-card">

                <div class="feature-icon">

                    <i class="fa-solid fa-book-open"></i>

                </div>

                <h3>
                    How It Works
                </h3>

                <p>
                    Learn how to connect folders,
                    save statuses and use Private Vault.
                </p>

                <div
                    class="hero-actions"
                    style="justify-content:flex-start;"
                >

                    <a
                        href="<?php echo htmlspecialchars(site_path('how-it-works')); ?>"
                        class="btn btn-secondary"
                    >
                        Read Guide
                    </a>

                </div>

            </article>


            <article class="feature-card">

                <div class="feature-icon">

                    <i class="fa-solid fa-shield-halved"></i>

                </div>

                <h3>
                    Privacy Policy
                </h3>

                <p>
                    Learn how Status Saver handles
                    permissions, media and advertising.
                </p>

                <div
                    class="hero-actions"
                    style="justify-content:flex-start;"
                >

                    <a
                        href="<?php echo htmlspecialchars(site_path('privacy-policy')); ?>"
                        class="btn btn-secondary"
                    >
                        Read Privacy Policy
                    </a>

                </div>

            </article>

        </div>

    </div>

</section>


<?php
require_once __DIR__ . '/includes/footer.php';
?>