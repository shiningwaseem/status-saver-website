<?php

$pageTitle =
    'How Status Saver Works | Save Status Photos & Videos';

$pageDescription =
    'Step-by-step guide to connecting WhatsApp status folders on Android, browsing and saving media, managing favourites, and troubleshooting folder access.';

$pageKeywords =
    'how status saver works, Android status folder access, save WhatsApp status, Storage Access Framework status saver, private vault Android';

require_once __DIR__ . '/includes/header.php';

?>

<section class="hero">

    <div class="container">

        <div
            class="section-heading center"
            style="margin-bottom:0;"
        >

            <div class="eyebrow">

                <i class="fa-solid fa-circle-play"></i>

                How it works

            </div>

            <h1
                style="
                    max-width:900px;
                    margin-inline:auto;
                    font-size:clamp(42px,5vw,66px);
                "
            >
                Learn how to find and save statuses in
                <span style="color:var(--primary);">
                    Status Saver.
                </span>
            </h1>

            <p
                class="hero-description"
                style="margin-inline:auto;"
            >
                This guide explains how to select a WhatsApp status folder,
                view available photos and videos, save a copy, and
                troubleshoot common Android folder-access problems.
            </p>

            <div
                class="hero-actions"
                style="justify-content:center;"
            >

                <a
                    href="#getting-started"
                    class="btn btn-primary"
                >

                    <i class="fa-solid fa-arrow-down"></i>

                    Start the Guide

                </a>

                <a
                    href="faqs"
                    class="btn btn-secondary"
                >

                    <i class="fa-regular fa-circle-question"></i>

                    View FAQs

                </a>

            </div>

        </div>

    </div>

</section>


<section
    class="section section-soft"
    id="getting-started"
>

    <div class="container">

        <div class="section-heading center">

            <span class="section-label">
                Getting started
            </span>

            <h2>
                Connect your status folder
            </h2>

            <p>
                The app does not automatically search your entire
                device. You explicitly select the folder you want
                Status Saver to access.
            </p>

        </div>

        <div class="steps-grid">

            <article class="step-card">

                <div class="step-number">
                    01
                </div>

                <h3>
                    Open Status Saver
                </h3>

                <p>
                    Launch the app and complete the short introductory
                    setup when using it for the first time.
                </p>

            </article>


            <article class="step-card">

                <div class="step-number">
                    02
                </div>

                <h3>
                    Choose WhatsApp source
                </h3>

                <p>
                    Select either WhatsApp or WhatsApp Business
                    depending on which status folder you want to view.
                </p>

            </article>


            <article class="step-card">

                <div class="step-number">
                    03
                </div>

                <h3>
                    Select the status folder
                </h3>

                <p>
                    Android opens its system folder picker. Look for the
                    .Statuses folder associated with your selected
                    WhatsApp app, then grant access if Android allows it.
                    Folder locations and access options vary by version.
                </p>

            </article>


            <article class="step-card">

                <div class="step-number">
                    04
                </div>

                <h3>
                    Start browsing
                </h3>

                <p>
                    Return to Status Saver after granting access.
                    Supported photos and videos found in the selected
                    folder should appear in the gallery. If it is empty,
                    check the troubleshooting section below.
                </p>

            </article>

        </div>

    </div>

</section>


<section class="section">

    <div class="container">

        <div class="privacy-panel">

            <div class="privacy-graphic">

                <div class="shield-large">

                    <i class="fa-solid fa-folder-tree"></i>

                </div>

            </div>

            <div class="privacy-content">

                <span class="section-label">
                    Folder permissions
                </span>

                <h2>
                    You choose what the app can access.
                </h2>

                <p>
                    Status Saver relies on Android's Storage Access
                    Framework. The folder selection interface is
                    provided by Android rather than by Status Saver.
                </p>

                <div class="check-list">

                    <div class="check-item">

                        <i class="fa-solid fa-circle-check"></i>

                        <span>
                            Access is limited to folders you authorize.
                        </span>

                    </div>

                    <div class="check-item">

                        <i class="fa-solid fa-circle-check"></i>

                        <span>
                            No MANAGE_EXTERNAL_STORAGE or unrestricted
                            All Files Access is required.
                        </span>

                    </div>

                    <div class="check-item">

                        <i class="fa-solid fa-circle-check"></i>

                        <span>
                            WhatsApp and WhatsApp Business can be
                            connected separately.
                        </span>

                    </div>

                    <div class="check-item">

                        <i class="fa-solid fa-circle-check"></i>

                        <span>
                            Folder access can be removed through
                            Android settings or changed by reconnecting.
                        </span>

                    </div>

                </div>

                <div
                    class="hero-actions"
                    style="justify-content:flex-start;"
                >

                    <a
                        href="privacy-policy"
                        class="btn btn-secondary"
                    >

                        <i class="fa-solid fa-shield-halved"></i>

                        Read Privacy Policy

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>


<section class="section section-soft">

    <div class="container">

        <div class="section-heading center">

            <span class="section-label">
                Browse
            </span>

            <h2>
                Find the media you want
            </h2>

            <p>
                After a folder is connected, available status photos
                and videos are displayed in the app.
            </p>

        </div>

        <div class="feature-grid">

            <article class="feature-card">

                <div class="feature-icon">

                    <i class="fa-solid fa-border-all"></i>

                </div>

                <h3>
                    All
                </h3>

                <p>
                    View supported images and videos together
                    in one status gallery.
                </p>

            </article>


            <article class="feature-card">

                <div class="feature-icon">

                    <i class="fa-regular fa-image"></i>

                </div>

                <h3>
                    Images
                </h3>

                <p>
                    Filter the gallery so only image statuses
                    are displayed.
                </p>

            </article>


            <article class="feature-card">

                <div class="feature-icon">

                    <i class="fa-solid fa-film"></i>

                </div>

                <h3>
                    Videos
                </h3>

                <p>
                    View video statuses separately with
                    supported playback controls.
                </p>

            </article>

        </div>

    </div>

</section>


<section class="section">

    <div class="container">

        <div class="section-heading">

            <span class="section-label">
                Saving media
            </span>

            <h2>
                Save a status to your device
            </h2>

            <p>
                Saving creates a separate copy of selected media rather
                than changing the original WhatsApp status. Only save
                and share media you have permission to use.
            </p>

        </div>

        <div class="steps-grid">

            <article class="step-card">

                <div class="step-number">
                    01
                </div>

                <h3>
                    Select media
                </h3>

                <p>
                    Open a photo or video, or use the download action
                    available from supported app screens.
                </p>

            </article>


            <article class="step-card">

                <div class="step-number">
                    02
                </div>

                <h3>
                    Tap Save
                </h3>

                <p>
                    Status Saver copies the media using Android's
                    supported media storage system.
                </p>

            </article>


            <article class="step-card">

                <div class="step-number">
                    03
                </div>

                <h3>
                    View Saved
                </h3>

                <p>
                    Open the Saved tab to find media copied to your
                    device. An item marked as a favourite is not
                    necessarily saved as a separate copy.
                </p>

            </article>


            <article class="step-card">

                <div class="step-number">
                    04
                </div>

                <h3>
                    Share or manage
                </h3>

                <p>
                    Open the saved item to view, share,
                    favourite or delete it.
                </p>

            </article>

        </div>

    </div>

</section>


<section class="section section-soft">

    <div class="container">

        <div class="section-heading center">

            <span class="section-label">
                Organization
            </span>

            <h2>
                Keep useful media easy to find
            </h2>

        </div>

        <div class="feature-grid">

            <article class="feature-card">

                <div class="feature-icon">
                    <i class="fa-solid fa-heart"></i>
                </div>

                <h3>
                    Favorites
                </h3>

                <p>
                    Mark a status as a favourite to create an
                    app-level bookmark. Favouriting alone does not
                    create a separate saved gallery copy.
                </p>

            </article>


            <article class="feature-card">

                <div class="feature-icon">
                    <i class="fa-solid fa-arrow-down-wide-short"></i>
                </div>

                <h3>
                    Sorting
                </h3>

                <p>
                    Choose your preferred sorting order for
                    supported status lists.
                </p>

            </article>


            <article class="feature-card">

                <div class="feature-icon">
                    <i class="fa-solid fa-table-cells-large"></i>
                </div>

                <h3>
                    Grid Options
                </h3>

                <p>
                    Adjust supported grid preferences for a viewing
                    layout that suits your device.
                </p>

            </article>


            <article class="feature-card">

                <div class="feature-icon">
                    <i class="fa-solid fa-check-double"></i>
                </div>

                <h3>
                    Multi-Select
                </h3>

                <p>
                    Select multiple items together for supported
                    bulk media actions.
                </p>

            </article>


            <article class="feature-card">

                <div class="feature-icon">
                    <i class="fa-solid fa-eye"></i>
                </div>

                <h3>
                    New / Seen Tracking
                </h3>

                <p>
                    When this feature is available, the app distinguishes
                    recently detected items from ones you have viewed.
                    Refresh the folder to check for newly available media.
                </p>

            </article>


            <article class="feature-card">

                <div class="feature-icon">
                    <i class="fa-solid fa-rotate"></i>
                </div>

                <h3>
                    Refresh
                </h3>

                <p>
                    Refresh a connected source to detect currently
                    available media in the authorized folder.
                </p>

            </article>

        </div>

    </div>

</section>


<section class="section">

    <div class="container">

        <div class="privacy-panel">

            <div class="privacy-graphic">

                <div class="shield-large">

                    <i class="fa-solid fa-lock"></i>

                </div>

            </div>

            <div class="privacy-content">

                <span class="section-label">
                    App security
                </span>

                <h2>
                    Protect access with App Lock
                </h2>

                <p>
                    App Lock provides additional protection when
                    somebody has access to your unlocked device.
                </p>

                <div class="check-list">

                    <div class="check-item">

                        <i class="fa-solid fa-circle-check"></i>

                        <span>
                            Configure a six-digit PIN.
                        </span>

                    </div>

                    <div class="check-item">

                        <i class="fa-solid fa-circle-check"></i>

                        <span>
                            The plain-text PIN is not stored directly.
                        </span>

                    </div>

                    <div class="check-item">

                        <i class="fa-solid fa-circle-check"></i>

                        <span>
                            Use fingerprint or face authentication
                            when supported and enabled.
                        </span>

                    </div>

                    <div class="check-item">

                        <i class="fa-solid fa-circle-check"></i>

                        <span>
                            PIN remains available as a fallback.
                        </span>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<section class="section section-soft">

    <div class="container">

        <div
            class="privacy-panel"
            style="grid-template-columns:1.1fr .9fr;"
        >

            <div class="privacy-content">

                <span class="section-label">
                    Private Vault
                </span>

                <h2>
                    Encrypt media you want to keep private.
                </h2>

                <p>
                    Private Vault is intended for media you want to keep
                    separate from the regular gallery. Check the app
                    settings for available protection options before
                    moving important files.
                </p>

                <div class="check-list">

                    <div class="check-item">

                        <i class="fa-solid fa-circle-check"></i>

                        <span>
                            Vault media is encrypted at rest.
                        </span>

                    </div>

                    <div class="check-item">

                        <i class="fa-solid fa-circle-check"></i>

                        <span>
                            Android Keystore is used to protect
                            the Vault encryption key.
                        </span>

                    </div>

                    <div class="check-item">

                        <i class="fa-solid fa-circle-check"></i>

                        <span>
                            Previewing or sharing protected media may require
                            temporary access to a readable copy.
                        </span>

                    </div>

                    <div class="check-item">

                        <i class="fa-solid fa-circle-check"></i>

                        <span>
                            Vault screens use Android screenshot
                            protection where supported.
                        </span>

                    </div>

                </div>

                <div
                    class="hero-actions"
                    style="justify-content:flex-start;"
                >

                    <a
                        href="faqs"
                        class="btn btn-secondary"
                    >
                        Private Vault FAQs
                    </a>

                </div>

            </div>


            <div class="privacy-graphic">

                <div class="shield-large">

                    <i class="fa-solid fa-vault"></i>

                </div>

            </div>

        </div>

    </div>

</section>


<section class="section">

    <div class="container">

        <div class="section-heading center">

            <span class="section-label">
                Sharing
            </span>

            <h2>
                Share using Android's standard tools
            </h2>

            <p>
                Status Saver integrates with Android's sharing system
                so you remain in control of where compatible media goes.
            </p>

        </div>

        <div class="feature-grid">

            <article class="feature-card">

                <div class="feature-icon">
                    <i class="fa-solid fa-share-nodes"></i>
                </div>

                <h3>
                    Standard Share Menu
                </h3>

                <p>
                    Use Android's system share chooser to select a
                    compatible destination.
                </p>

            </article>


            <article class="feature-card">

                <div class="feature-icon">
                    <i class="fa-solid fa-images"></i>
                </div>

                <h3>
                    Multiple Media
                </h3>

                <p>
                    Supported screens allow multiple selected
                    items to be shared together.
                </p>

            </article>


            <article class="feature-card">

                <div class="feature-icon">
                    <i class="fa-solid fa-user-shield"></i>
                </div>

                <h3>
                    Vault Sharing
                </h3>

                <p>
                    Vault media is temporarily decrypted into a
                    restricted cache location only when sharing is requested.
                </p>

            </article>

        </div>

    </div>

</section>


<section class="section section-soft" id="troubleshooting">
    <div class="container">
        <div class="section-heading center">
            <span class="section-label">Troubleshooting</span>
            <h2>What to do if no statuses appear</h2>
            <p>An empty gallery does not always mean something is broken. Try these checks before reconnecting your folder.</p>
        </div>
        <div class="feature-grid">
            <article class="feature-card">
                <div class="feature-icon"><i class="fa-solid fa-folder-open"></i></div>
                <h3>Check the selected folder</h3>
                <p>Confirm you selected the .Statuses folder for the correct app: WhatsApp and WhatsApp Business use separate locations. Android may restrict access to some folders.</p>
            </article>
            <article class="feature-card">
                <div class="feature-icon"><i class="fa-solid fa-images"></i></div>
                <h3>Check whether media exists</h3>
                <p>Open the status in WhatsApp first, then return to Status Saver and refresh. Only media that is currently available in the authorized folder can be shown.</p>
            </article>
            <article class="feature-card">
                <div class="feature-icon"><i class="fa-solid fa-rotate"></i></div>
                <h3>Reconnect if access changed</h3>
                <p>If you moved folders, reinstalled WhatsApp, or changed Android permissions, reconnect the source in Status Saver. Restarting the app may also help refresh the list.</p>
            </article>
        </div>
        <div class="hero-actions" style="justify-content:center;margin-top:28px;">
            <a href="android-status-folder-guide" class="btn btn-secondary">Android Status Folder Guide</a>
            <a href="contact" class="btn btn-secondary">Contact Support</a>
        </div>
    </div>
</section>


<section class="section section-soft">

    <div class="container">

        <div class="section-heading center">

            <span class="section-label">
                Important
            </span>

            <h2>
                Respect the rights of content owners
            </h2>

            <p>
                Status Saver provides tools for accessing and managing
                media available through folders you authorize.
            </p>

        </div>

        <div class="feature-grid">

            <article class="feature-card">

                <div class="feature-icon">
                    <i class="fa-solid fa-user-check"></i>
                </div>

                <h3>
                    Save Responsibly
                </h3>

                <p>
                    Only save or use content when you have the right
                    or permission to do so.
                </p>

            </article>


            <article class="feature-card">

                <div class="feature-icon">
                    <i class="fa-solid fa-share-from-square"></i>
                </div>

                <h3>
                    Share Responsibly
                </h3>

                <p>
                    You are responsible for deciding whether you
                    have permission to redistribute another person's media.
                </p>

            </article>


            <article class="feature-card">

                <div class="feature-icon">
                    <i class="fa-solid fa-circle-info"></i>
                </div>

                <h3>
                    Independent App
                </h3>

                <p>
                    Status Saver – Save & Share is not affiliated with,
                    endorsed by or sponsored by WhatsApp LLC or Meta.
                </p>

            </article>

        </div>

    </div>

</section>


<section class="section">

    <div class="container">

        <div class="section-heading center">

            <span class="section-label">
                More information
            </span>

            <h2>
                Explore privacy, support and legal information
            </h2>

        </div>


        <div class="feature-grid">

            <article class="feature-card">

                <div class="feature-icon">

                    <i class="fa-regular fa-circle-question"></i>

                </div>

                <h3>
                    FAQs
                </h3>

                <p>
                    Get answers about folder permissions,
                    saving, App Lock, Private Vault and Premium.
                </p>

                <div
                    class="hero-actions"
                    style="justify-content:flex-start;"
                >

                    <a
                        href="faqs"
                        class="btn btn-secondary"
                    >
                        Read FAQs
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
                    local media, permissions, advertising
                    and security information.
                </p>

                <div
                    class="hero-actions"
                    style="justify-content:flex-start;"
                >

                    <a
                        href="privacy-policy"
                        class="btn btn-secondary"
                    >
                        Read Privacy Policy
                    </a>

                </div>

            </article>


            <article class="feature-card">

                <div class="feature-icon">

                    <i class="fa-regular fa-envelope"></i>

                </div>

                <h3>
                    Support
                </h3>

                <p>
                    Contact Muneeb Dev for technical
                    support or privacy enquiries.
                </p>

                <div
                    class="hero-actions"
                    style="justify-content:flex-start;"
                >

                    <a
                        href="contact"
                        class="btn btn-secondary"
                    >
                        Contact Support
                    </a>

                </div>

            </article>

        </div>

    </div>

</section>


<section class="download-section">

    <div class="container">

        <div class="download-card">

            <h2>
                Want to know exactly how your data is handled?
            </h2>

            <p>
                Read the Status Saver Privacy Policy for information
                about permissions, advertising, consent,
                App Lock and Private Vault.
            </p>

            <a
                href="privacy-policy"
                class="store-button"
            >

                <i class="fa-solid fa-shield-halved"></i>

                <span>

                    <small>
                        VIEW
                    </small>

                    <strong>
                        Privacy Policy
                    </strong>

                </span>

            </a>

        </div>

    </div>

</section>


<?php
require_once __DIR__ . '/includes/footer.php';
?>