document.addEventListener(
    'DOMContentLoaded',
    function () {

        const menuButton =
            document.getElementById(
                'mobileMenuBtn'
            );

        const navigation =
            document.getElementById(
                'mainNav'
            );

        const themeToggle =
            document.getElementById(
                'themeToggle'
            );


        /*
        |--------------------------------------------------------------------------
        | MOBILE MENU
        |--------------------------------------------------------------------------
        */

        if (
            menuButton &&
            navigation
        ) {

            menuButton.addEventListener(
                'click',
                function () {

                    navigation
                        .classList
                        .toggle(
                            'open'
                        );

                    const isOpen =
                        navigation
                            .classList
                            .contains(
                                'open'
                            );

                    menuButton
                        .setAttribute(
                            'aria-expanded',
                            isOpen
                                ? 'true'
                                : 'false'
                        );

                    const icon =
                        menuButton
                            .querySelector(
                                'i'
                            );

                    if (
                        icon
                    ) {

                        if (
                            isOpen
                        ) {

                            icon
                                .classList
                                .remove(
                                    'fa-bars'
                                );

                            icon
                                .classList
                                .add(
                                    'fa-xmark'
                                );

                        } else {

                            icon
                                .classList
                                .remove(
                                    'fa-xmark'
                                );

                            icon
                                .classList
                                .add(
                                    'fa-bars'
                                );
                        }
                    }
                }
            );


            navigation
                .querySelectorAll(
                    'a'
                )
                .forEach(
                    function (
                        link
                    ) {

                        link.addEventListener(
                            'click',
                            function () {

                                navigation
                                    .classList
                                    .remove(
                                        'open'
                                    );

                                menuButton
                                    .setAttribute(
                                        'aria-expanded',
                                        'false'
                                    );

                                const icon =
                                    menuButton
                                        .querySelector(
                                            'i'
                                        );

                                if (
                                    icon
                                ) {

                                    icon
                                        .classList
                                        .remove(
                                            'fa-xmark'
                                        );

                                    icon
                                        .classList
                                        .add(
                                            'fa-bars'
                                        );
                                }
                            }
                        );
                    }
                );
        }


        /*
        |--------------------------------------------------------------------------
        | THEME
        |--------------------------------------------------------------------------
        */

        const savedTheme =
            localStorage
                .getItem(
                    'status-saver-theme'
                );

        if (
            savedTheme ===
            'light'
        ) {

            document
                .body
                .classList
                .add(
                    'light-theme'
                );
        }

        updateThemeIcon();


        if (
            themeToggle
        ) {

            themeToggle
                .addEventListener(
                    'click',
                    function () {

                        document
                            .body
                            .classList
                            .toggle(
                                'light-theme'
                            );

                        const isLight =
                            document
                                .body
                                .classList
                                .contains(
                                    'light-theme'
                                );

                        localStorage
                            .setItem(
                                'status-saver-theme',
                                isLight
                                    ? 'light'
                                    : 'dark'
                            );

                        updateThemeIcon();
                    }
                );
        }


        function updateThemeIcon() {

            if (
                !themeToggle
            ) {

                return;
            }

            const icon =
                themeToggle
                    .querySelector(
                        'i'
                    );

            if (
                !icon
            ) {

                return;
            }

            const isLight =
                document
                    .body
                    .classList
                    .contains(
                        'light-theme'
                    );

            if (
                isLight
            ) {

                icon.className =
                    'fa-solid fa-sun';

                themeToggle
                    .setAttribute(
                        'aria-label',
                        'Switch to dark theme'
                    );

            } else {

                icon.className =
                    'fa-solid fa-moon';

                themeToggle
                    .setAttribute(
                        'aria-label',
                        'Switch to light theme'
                    );
            }
        }


        /*
        |--------------------------------------------------------------------------
        | FAQ ACCORDION
        |--------------------------------------------------------------------------
        */

        document
            .querySelectorAll(
                '.faq-question'
            )
            .forEach(
                function (
                    question
                ) {

                    question
                        .addEventListener(
                            'click',
                            function () {

                                const item =
                                    question
                                        .closest(
                                            '.faq-item'
                                        );

                                if (
                                    !item
                                ) {

                                    return;
                                }

                                item
                                    .classList
                                    .toggle(
                                        'open'
                                    );

                                const isOpen =
                                    item
                                        .classList
                                        .contains(
                                            'open'
                                        );

                                question
                                    .setAttribute(
                                        'aria-expanded',
                                        isOpen
                                            ? 'true'
                                            : 'false'
                                    );
                            }
                        );
                }
            );


        /*
        |--------------------------------------------------------------------------
        | SCROLL HEADER
        |--------------------------------------------------------------------------
        */

        const header =
            document
                .querySelector(
                    '.site-header'
                );


        function updateHeader() {

            if (
                !header
            ) {

                return;
            }

            if (
                window.scrollY >
                20
            ) {

                header
                    .classList
                    .add(
                        'scrolled'
                    );

            } else {

                header
                    .classList
                    .remove(
                        'scrolled'
                    );
            }
        }


        window
            .addEventListener(
                'scroll',
                updateHeader,
                {
                    passive:
                        true
                }
            );

        updateHeader();

    }
);