import '../css/app.css';

document.addEventListener('DOMContentLoaded', function () {
    // Dropdown menus: open on hover (CSS) or with the button, which also
    // works with the keyboard. Escape closes the menu and keeps focus on
    // its button.
    document.querySelectorAll('[data-dropdown]').forEach(function (dropdown) {
        const button = dropdown.querySelector('[data-dropdown-button]');

        const setOpen = function (open) {
            dropdown.toggleAttribute('data-open', open);
            button.setAttribute('aria-expanded', String(open));
        };

        button.addEventListener('click', function () {
            setOpen(!dropdown.hasAttribute('data-open'));
        });

        dropdown.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && dropdown.hasAttribute('data-open')) {
                setOpen(false);
                button.focus();
            }
        });

        dropdown.addEventListener('focusout', function (event) {
            if (
                event.relatedTarget &&
                !dropdown.contains(event.relatedTarget)
            ) {
                setOpen(false);
            }
        });

        document.addEventListener('click', function (event) {
            if (!dropdown.contains(event.target)) {
                setOpen(false);
            }
        });
    });

    // Mobile menu toggle
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    const menuIcon = document.getElementById('menu-icon');
    const closeIcon = document.getElementById('close-icon');

    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', function () {
            const open = mobileMenu.classList.toggle('hidden') === false;
            menuIcon.classList.toggle('hidden', open);
            closeIcon.classList.toggle('hidden', !open);
            mobileMenuButton.setAttribute('aria-expanded', String(open));
        });
    }

    // Mobile categories toggle
    const mobileCategoriesToggle = document.getElementById(
        'mobile-categories-toggle',
    );
    const mobileCategories = document.getElementById('mobile-categories');

    if (mobileCategoriesToggle && mobileCategories) {
        mobileCategoriesToggle.addEventListener('click', function () {
            const open = mobileCategories.classList.toggle('hidden') === false;
            mobileCategoriesToggle.setAttribute('aria-expanded', String(open));
        });
    }

    // Close mobile menu when clicking outside
    document.addEventListener('click', function (event) {
        if (
            mobileMenu &&
            !mobileMenu.contains(event.target) &&
            !mobileMenuButton.contains(event.target)
        ) {
            if (!mobileMenu.classList.contains('hidden')) {
                mobileMenu.classList.add('hidden');
                menuIcon.classList.remove('hidden');
                closeIcon.classList.add('hidden');
                mobileMenuButton.setAttribute('aria-expanded', 'false');
            }
        }
    });
});
