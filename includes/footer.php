</main>


<footer class="site-footer">

    <div class="container">

        <div class="footer-grid">


            <div class="footer-brand">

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
                        style="height:64px;max-width:300px;"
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
                        style="height:64px;max-width:300px;"
                    >

                </a>


                <p>
                    Status Saver – Save & Share is an independent Android
                    app with practical guides to finding status folders,
                    saving supported photos and videos, managing local media
                    and understanding privacy and device permissions.
                </p>

                <a
                    href="https://play.google.com/store/apps/details?id=com.muneebdev.statussaver"
                    class="btn btn-primary"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="Get Status Saver on Google Play (opens in a new tab)"
                    style="display:inline-flex;align-items:center;gap:9px;margin:14px 0;"
                >
                    <i class="fa-brands fa-google-play" aria-hidden="true"></i>
                    Get it on Google Play
                </a>

                <div class="developer-badge">

                    <i
                        class="fa-solid fa-code"
                        aria-hidden="true"
                    ></i>

                    <span>

                        Developed by

                        <strong>
                            Muneeb Dev
                        </strong>

                    </span>

                </div>

            </div>


            <nav
                class="footer-column"
                aria-label="Status Saver pages"
            >

                <h3>
                    Status Saver
                </h3>


                <a
                    href="<?php echo htmlspecialchars(
                        site_path()
                    ); ?>"
                >
                    Home
                </a>


                <a
                    href="<?php echo htmlspecialchars(
                        site_path('about')
                    ); ?>"
                >
                    About App
                </a>


                <a
                    href="<?php echo htmlspecialchars(
                        site_path('how-it-works')
                    ); ?>"
                >
                    How It Works
                </a>


                <a
                    href="<?php echo htmlspecialchars(
                        site_path('resources')
                    ); ?>"
                >
                    Guides & Resources
                </a>


                <a
                    href="<?php echo htmlspecialchars(
                        site_path('faqs')
                    ); ?>"
                >
                    FAQs
                </a>

            </nav>


            <nav
                class="footer-column"
                aria-label="Privacy and legal pages"
            >

                <h3>
                    Privacy & Legal
                </h3>


                <a
                    href="<?php echo htmlspecialchars(
                        site_path('privacy-policy')
                    ); ?>"
                >
                    Privacy Policy
                </a>


                <a
                    href="<?php echo htmlspecialchars(
                        site_path('terms-and-conditions')
                    ); ?>"
                >
                    Terms & Conditions
                </a>


                <a
                    href="<?php echo htmlspecialchars(
                        site_path('contact')
                    ); ?>"
                >
                    Contact
                </a>

            </nav>


            <div class="footer-column">

                <h3>
                    Help & Resources
                </h3>


                <a
                    href="mailto:info@statussaver.site"
                    aria-label="Email Status Saver support"
                >

                    <i
                        class="fa-regular fa-envelope"
                        aria-hidden="true"
                    ></i>

                    info@statussaver.site

                </a>


                <a
                    href="<?php echo htmlspecialchars(
                        site_path('resources')
                    ); ?>"
                >
                    Android Guides
                </a>


                <a
                    href="<?php echo htmlspecialchars(
                        site_path('android-status-folder-guide')
                    ); ?>"
                >
                    Find Status Folders
                </a>


                <a
                    href="<?php echo htmlspecialchars(
                        site_path('android-storage-access-framework-guide')
                    ); ?>"
                >
                    Android Folder Permissions
                </a>


                <a
                    href="<?php echo htmlspecialchars(
                        site_path('how-it-works')
                    ); ?>"
                >
                    Setup Guide
                </a>


                <a
                    href="<?php echo htmlspecialchars(
                        site_path('faqs')
                    ); ?>"
                >
                    Help & FAQs
                </a>


                <a
                    href="<?php echo htmlspecialchars(
                        site_path('privacy-policy')
                    ); ?>"
                >
                    Privacy Information
                </a>


                <p class="footer-small">

                    <i
                        class="fa-brands fa-android"
                        aria-hidden="true"
                    ></i>

                    Android Help & Troubleshooting

                </p>

            </div>

        </div>


        <div class="footer-divider"></div>


        <div class="footer-bottom">

            <p>

                &copy;
                <?php echo date('Y'); ?>

                Muneeb Dev.
                All rights reserved.

            </p>


            <p>
                Status Saver – Save & Share is an independent app and
                information resource, not affiliated with or endorsed by
                WhatsApp LLC or Meta Platforms, Inc. Respect others’
                privacy and obtain permission before sharing their media.
            </p>

        </div>

    </div>

</footer>


<script
    src="<?php echo htmlspecialchars(
        site_path('assets/js/main.js')
    ); ?>"
    defer
></script>


</body>

</html>
