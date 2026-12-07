<?php

$pageTitle =
    'Status Saver FAQs | Android Permissions, Saving & Privacy';

$pageDescription =
    'Answers to common Status Saver questions about Android folder permissions, missing statuses, saved photos and videos, privacy, App Lock, Private Vault, ads and Premium.';

$pageKeywords =
    'status saver FAQs, status saver help, save status Android, private vault FAQ, WhatsApp status folder permission';

$faqs = [

    [
        'question' =>
            'What is Status Saver – Save & Share?',

        'answer' =>
            'Status Saver – Save & Share is an Android utility for browsing and saving photos or videos that are available in status folders you authorize. It provides media management tools, but does not access someone else’s account or recover deleted status files.'
    ],

    [
        'question' =>
            'Why is my status gallery empty?',

        'answer' =>
            'First open and view the status in WhatsApp or WhatsApp Business. Then check that Status Saver is connected to the matching source and that Android granted access to the correct .Statuses folder. Refresh the gallery. Status files may be temporary or unavailable on some Android versions.'
    ],

    [
        'question' =>
            'What if Android does not let me select the status folder?',

        'answer' =>
            'Folder-picker restrictions vary by Android version and device manufacturer. Confirm you selected the correct WhatsApp or WhatsApp Business source and follow the in-app instructions. Do not grant broad storage access or install untrusted file managers just to bypass Android restrictions.'
    ],

    [
        'question' =>
            'Can Status Saver recover expired or deleted statuses?',

        'answer' =>
            'No. A status-saving app can only work with media currently accessible on your device. If the original status media is no longer available and you did not save a copy earlier, Status Saver cannot reconstruct it.'
    ],

    [
        'question' =>
            'Does Status Saver read my WhatsApp messages?',

        'answer' =>
            'No. Status Saver does not need access to your WhatsApp chat database or private messages for its status-saving functionality.'
    ],

    [
        'question' =>
            'Why do I have to select a .Statuses folder?',

        'answer' =>
            'Android limits how apps access shared storage. Status Saver uses the system folder picker to request access to the status media folder you select. Choose the folder for your WhatsApp version and approve access only if you recognise it. Folder availability and selection options can differ by Android version.'
    ],

    [
        'question' =>
            'Does Status Saver require All Files Access?',

        'answer' =>
            'No. Status Saver is designed without the unrestricted MANAGE_EXTERNAL_STORAGE permission. Folder access is granted by you through Android\'s system folder picker.'
    ],

    [
        'question' =>
            'Can I use WhatsApp and WhatsApp Business?',

        'answer' =>
            'Yes. Status Saver supports separate connections for WhatsApp and WhatsApp Business status folders when those folders are available on your Android device.'
    ],

    [
        'question' =>
            'Where are downloaded statuses saved?',

        'answer' =>
            'Tap Save on a supported photo or video, then open the Saved section to find the copy. The original status is not changed. If you cannot find the file in your phone gallery, check the Saved section first and confirm the save completed; gallery indexing can vary by device.'
    ],

    [
        'question' =>
            'What is the difference between Saved and Favorites?',

        'answer' =>
            'Saved means Status Saver has created a separate media copy on supported device storage. Favorite is an app-level bookmark. Marking a status as a Favorite by itself does not necessarily create another gallery copy.'
    ],

    [
        'question' =>
            'Can I share several statuses together?',

        'answer' =>
            'Supported Status Saver screens include multi-select actions, allowing multiple compatible media items to be selected and shared through Android\'s standard share system.'
    ],

    [
        'question' =>
            'What is the Stories Viewer?',

        'answer' =>
            'The Stories Viewer provides a story-style way to move through available status photos and videos. Supported video statuses include playback controls inside the app.'
    ],

    [
        'question' =>
            'What does New or Seen mean?',

        'answer' =>
            'New and Seen labels, where available, help distinguish recently detected status items from those opened in the app. These labels do not indicate whether another person has viewed a status on WhatsApp.'
    ],

    [
        'question' =>
            'What is App Lock?',

        'answer' =>
            'App Lock lets you protect access to Status Saver with a six-digit PIN. On supported devices, fingerprint or face authentication can also be enabled. Biometric verification is handled by Android system security services.'
    ],

    [
        'question' =>
            'Does Status Saver store my fingerprint or face data?',

        'answer' =>
            'No. Fingerprint and face authentication are handled by Android. Status Saver does not receive or store your raw fingerprint, face scan or biometric template.'
    ],

    [
        'question' =>
            'What happens if I forget my App Lock PIN?',

        'answer' =>
            'PIN recovery depends on the app version and device security options. Check the App Lock screen for a recovery or reset option. Avoid clearing app data or uninstalling as a first step because locally stored data, including Vault content, may be lost.'
    ],

    [
        'question' =>
            'What is Private Vault?',

        'answer' =>
            'Private Vault is intended to keep selected media separate from the ordinary gallery. Its security depends on the installed app version and device configuration. Keep a separate backup of important files; do not assume Vault content is backed up online.'
    ],

    [
        'question' =>
            'Can normal gallery apps see my Private Vault files?',

        'answer' =>
            'Private Vault media is intended to be kept separate from ordinary gallery items. If you export or share a Vault item, a copy may become accessible to the destination app or location you choose. Review the destination before sharing sensitive media.'
    ],

    [
        'question' =>
            'What happens to Private Vault if I uninstall Status Saver?',

        'answer' =>
            'Private Vault is not a cloud backup. Uninstalling Status Saver, clearing application data, losing your device or losing access to the encryption key can permanently make Vault content unavailable. Important files should have a separate backup.'
    ],

    [
        'question' =>
            'Does Status Saver block screenshots in Private Vault?',

        'answer' =>
            'Screenshot blocking may be available on supported Vault screens and Android versions, but it is not an absolute privacy guarantee. Someone could still photograph the device screen using another camera.'
    ],

    [
        'question' =>
            'Why does Status Saver show advertisements?',

        'answer' =>
            'The free version may display advertising supplied by Google AdMob to help support app development. Availability of ads and privacy choices can depend on your region, consent settings and the app version. See the Privacy Policy for information about advertising-related data.'
    ],

    [
        'question' =>
            'Can I remove the advertisements?',

        'answer' =>
            'Status Saver offers paid Premium options through Google Play. Check the purchase screen to confirm whether the offer is a recurring subscription or another purchase type, its price, billing period, renewal terms and benefits before confirming. Manage or cancel an active subscription in Google Play subscriptions.'
    ],

    [
        'question' =>
            'Are core features locked behind Premium?',

        'answer' =>
            'Premium benefits depend on the plan shown in the app and Google Play purchase screen. Check that screen for the current feature list before subscribing; do not assume every feature is included in the free tier.'
    ],

    [
        'question' =>
            'Can I change my advertising privacy choices?',

        'answer' =>
            'If a Privacy Choices control is available in your app version and region, use it to review your advertising preferences. You can also consult the Privacy Policy for details about third-party advertising and data processing.'
    ],

    [
        'question' =>
            'Is Status Saver affiliated with WhatsApp or Meta?',

        'answer' =>
            'No. Status Saver – Save & Share is an independent application developed by Muneeb Dev. It is not affiliated with, endorsed by, sponsored by or officially associated with WhatsApp LLC or Meta Platforms, Inc.'
    ],

    [
        'question' =>
            'Am I allowed to save and share any status I see?',

        'answer' =>
            'You are responsible for respecting copyright, privacy and other rights of the person who owns or created the content. Only save, reproduce or share media when you have the necessary rights or permission.'
    ]

];

require_once __DIR__ . '/includes/header.php';

?>


<script type="application/ld+json">
<?php

$faqSchema = [

    '@context' =>
        'https://schema.org',

    '@type' =>
        'FAQPage',

    'mainEntity' =>
        array_map(

            function ($faq) {

                return [

                    '@type' =>
                        'Question',

                    'name' =>
                        $faq['question'],

                    'acceptedAnswer' => [

                        '@type' =>
                            'Answer',

                        'text' =>
                            $faq['answer']
                    ]
                ];
            },

            $faqs
        )
];

echo json_encode(
    $faqSchema,
    JSON_UNESCAPED_SLASHES |
    JSON_UNESCAPED_UNICODE |
    JSON_PRETTY_PRINT
);

?>
</script>


<section class="page-hero">

    <div class="container">

        <div class="page-hero-inner">

            <div class="eyebrow">

                <i class="fa-regular fa-circle-question"></i>

                Help & support

            </div>

            <h1>
                Frequently asked
                <span>questions.</span>
            </h1>

            <p>
                Learn how Status Saver works, why folder permission
                is needed, where saved media goes and how privacy,
                security, advertising and Premium features work.
            </p>

        </div>

    </div>

</section>


<section class="section section-soft">

    <div class="container">

        <div class="faq-layout">


            <aside class="faq-sidebar">

                <div class="faq-sidebar-icon">

                    <i class="fa-solid fa-headset"></i>

                </div>

                <h2>
                    Need more help?
                </h2>

                <p>
                    If your question is not answered here,
                    contact Muneeb Dev and include your
                    Android version, device model and a
                    short description of the issue.
                </p>

                <a
                    href="<?php echo htmlspecialchars(site_path('contact')); ?>"
                    class="btn btn-primary"
                >

                    <i class="fa-regular fa-envelope"></i>

                    Contact Support

                </a>

                <a
                    href="<?php echo htmlspecialchars(site_path('how-it-works')); ?>"
                    class="btn btn-secondary"
                    style="
                        margin-top:10px;
                        width:100%;
                    "
                >

                    <i class="fa-solid fa-book-open"></i>

                    Setup Guide

                </a>

            </aside>


            <div class="faq-list">

                <?php foreach ($faqs as $index => $faq): ?>

                    <article
                        class="faq-item <?php echo $index === 0 ? 'open' : ''; ?>"
                    >

                        <button
                            type="button"
                            class="faq-question"
                            aria-expanded="<?php echo $index === 0 ? 'true' : 'false'; ?>"
                        >

                            <?php
                            echo htmlspecialchars(
                                $faq['question']
                            );
                            ?>

                            <i
                                class="fa-solid fa-plus"
                                aria-hidden="true"
                            ></i>

                        </button>


                        <div class="faq-answer">

                            <p>
                                <?php
                                echo htmlspecialchars(
                                    $faq['answer']
                                );
                                ?>
                            </p>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        </div>

    </div>

</section>


<section class="section">

    <div class="container">

        <div class="section-heading center">

            <span class="section-label">
                Helpful resources
            </span>

            <h2>
                Learn more about Status Saver
            </h2>

            <p>
                Explore our setup, privacy and legal information
                for more details about the app.
            </p>

        </div>


        <div class="feature-grid">

            <article class="feature-card">

                <div class="feature-icon">

                    <i class="fa-solid fa-book-open"></i>

                </div>

                <h3>
                    How It Works
                </h3>

                <p>
                    Learn how to connect status folders,
                    browse media, save statuses and use
                    Private Vault.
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
                    See how local media, permissions,
                    AdMob, UMP consent, App Lock and
                    Private Vault data are handled.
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


            <article class="feature-card">

                <div class="feature-icon">

                    <i class="fa-solid fa-file-contract"></i>

                </div>

                <h3>
                    Terms & Conditions
                </h3>

                <p>
                    Review acceptable use, content responsibility,
                    subscriptions and other legal terms.
                </p>

                <div
                    class="hero-actions"
                    style="justify-content:flex-start;"
                >

                    <a
                        href="<?php echo htmlspecialchars(site_path('terms-and-conditions')); ?>"
                        class="btn btn-secondary"
                    >
                        Read Terms
                    </a>

                </div>

            </article>

        </div>

    </div>

</section>


<section class="section section-soft">

    <div class="container">

        <div
            class="privacy-panel"
            style="grid-template-columns:1fr 1fr;"
        >

            <div class="privacy-content">

                <span class="section-label">
                    Privacy
                </span>

                <h2>
                    Want more detail about your data?
                </h2>

                <p>
                    Our Privacy Policy explains folder access,
                    local storage, Private Vault encryption,
                    biometrics, notifications, Google AdMob,
                    UMP consent and subscription billing information.
                </p>

                <div class="hero-actions">

                    <a
                        href="<?php echo htmlspecialchars(site_path('privacy-policy')); ?>"
                        class="btn btn-primary"
                    >

                        <i class="fa-solid fa-shield-halved"></i>

                        Privacy Policy

                    </a>

                    <a
                        href="<?php echo htmlspecialchars(site_path('terms-and-conditions')); ?>"
                        class="btn btn-secondary"
                    >

                        <i class="fa-solid fa-file-contract"></i>

                        Terms & Conditions

                    </a>

                </div>

            </div>


            <div class="privacy-graphic">

                <div class="shield-large">

                    <i class="fa-solid fa-user-shield"></i>

                </div>

            </div>

        </div>

    </div>

</section>


<section class="download-section">

    <div class="container">

        <div class="download-card">

            <h2>
                Still need help with Status Saver?
            </h2>

            <p>
                Contact Muneeb Dev directly for technical support,
                privacy questions or feedback.
            </p>

            <a
                href="<?php echo htmlspecialchars(site_path('contact')); ?>"
                class="store-button"
            >

                <i class="fa-regular fa-envelope"></i>

                <span>

                    <small>
                        GET SUPPORT
                    </small>

                    <strong>
                        Contact Muneeb Dev
                    </strong>

                </span>

            </a>

        </div>

    </div>

</section>


<?php
require_once __DIR__ . '/includes/footer.php';
?>