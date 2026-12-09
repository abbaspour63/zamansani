<?php
/**
 * ZamanSani - Main Navigation
 * Shared desktop and mobile menu
 */

$zs_menu = [
    [                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   
        'title' => 'خانه',
        'url'   => '/',
    ],
    [
        'title' => 'خدمات',
        'children' => [
            [
                'title' => 'توسعه بازار در کشور عراق',
                'url'   => '/development-market/',
            ],
            [
                'title' => 'شوروم بصره',
                'url'   => '/showroom-basre/',
            ],
            [
                'title' => 'بازاریابی تلفنی در عراق',
                'url'   => '/telemarketing-iraq/',
            ],
            [
                'title' => 'دیجیتال مارکتینگ در عراق',
                'url'   => '/digital-marketing/',
            ],
            [
                'title' => 'تحقیقات بازار در عراق',
                'url'   => '/market-research-iraq/',
            ],
        ],
    ],
    [
        'title' => 'تعرفه',
        'url'   => '/pricing-basra-showroom/',
    ],
    [
        'title' => 'نمونه‌کارها',
        'url'   => '/portfolio/',
    ],
    [
        'title' => 'درباره ما',
        'url'   => '/about/',
    ],
    [
        'title' => 'مقالات',
        'url'   => '/blog/',
    ],
    [
        'title' => 'تماس با ما',
        'url'   => '/contact-us/',
    ],
    [
        'title' => 'فرصت‌های شغلی',
        'url'   => '/recruitment/',
    ],
];
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?> dir="rtl">

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<!-- Top Bar -->
<div class="bg-[#3D3D3D] text-white text-sm">

    <div class="max-w-7xl mx-auto px-6 py-3 flex justify-between items-center">

        <div class="flex items-center gap-4">

            <div class="ticker-wrapper">
                <span class="ticker-text">
                    گروه بازاریابی زمان ثانی | همراه رشد کسب‌وکار شما
                </span>
            </div>

        </div>

        <a href="tel:09177242498"
            class="flex items-center gap-6 hover:text-[#468432] transition">

            <span>09177242498</span>

        </a>

        <!-- Social Media -->
        <div class="flex items-center gap-3">

            <!-- Instagram -->
            <a href="https://instagram.com/"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="Instagram"
                class="hover:text-[#468432] transition">

                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M7 2C4.24 2 2 4.24 2 7v10c0 2.76 2.24 5 5 5h10c2.76 0 5-2.24 5-5V7c0-2.76-2.24-5-5-5H7zm0 2h10c1.66 0 3 1.34 3 3v10c0 1.66-1.34 3-3 3H7c-1.66 0-3-1.34-3-3V7c0-1.66 1.34-3 3-3zm10.5 1a1.5 1.5 0 100 3 1.5 1.5 0 000-3zM12 7a5 5 0 100 10 5 5 0 000-10zm0 2a3 3 0 110 6 3 3 0 010-6z" />
                </svg>

            </a>

            <!-- Telegram -->
            <a href="https://t.me/"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="Telegram"
                class="hover:text-[#468432] transition">

                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M21.94 4.34a1.5 1.5 0 00-1.56-.22L2.78 11.3a1.5 1.5 0 00.13 2.8l4.37 1.45 1.72 4.2a1.5 1.5 0 002.57.24l2.4-3.1 4.2 3.1a1.5 1.5 0 002.35-.92l2.15-13.2a1.5 1.5 0 00-.73-1.53zM9.4 14.85l8.3-7.1-6.8 8.4-.22 2.05-1.28-3.35z" />
                </svg>

            </a>

            <!-- WhatsApp -->
            <a href="https://wa.me/"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="WhatsApp"
                class="hover:text-[#468432] transition">

                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2a10 10 0 00-8.67 15L2 22l5.18-1.36A10 10 0 1012 2zm0 2a8 8 0 016.93 12 8 8 0 01-10.7 2.12l-.3-.18-3.08.81.82-3-.2-.31A8 8 0 0112 4zm-3.1 4c-.22 0-.58.08-.88.4-.3.32-1.15 1.12-1.15 2.73s1.18 3.17 1.35 3.4c.17.23 2.3 3.68 5.68 5.02 2.8 1.1 3.37.88 3.98.82.61-.06 1.97-.8 2.25-1.57.28-.77.28-1.43.2-1.57-.08-.14-.3-.22-.63-.39-.33-.17-1.97-.97-2.27-1.08-.3-.11-.52-.17-.74.17-.22.34-.85 1.08-1.04 1.3-.19.22-.38.25-.71.08-.33-.17-1.4-.52-2.67-1.66-.99-.88-1.66-1.97-1.85-2.3-.19-.33-.02-.51.14-.67.15-.15.33-.39.5-.58.17-.2.22-.33.33-.55.11-.22.05-.42-.03-.58-.08-.17-.74-1.78-1.02-2.44-.27-.63-.54-.55-.74-.56z" />
                </svg>

            </a>

        </div>

    </div>
</div>


<!-- Main Header -->
<header class="bg-white shadow-sm sticky top-0 z-50">

    <div class="max-w-7xl mx-auto px-6 py-4">

        <div dir="rtl" class="flex items-center justify-between gap-8">

            <!-- Logo -->
            <a href="<?php echo esc_url(home_url('/')); ?>"
                class="shrink-0 flex items-center">

                <?php if (has_custom_logo()) : ?>

                    <?php the_custom_logo(); ?>

                <?php else : ?>

                    <span class="text-2xl font-bold text-[#3D3D3D]">
                        زمان <span class="text-[#468432]">ثانی</span>
                    </span>

                <?php endif; ?>

            </a>


            <!-- Desktop Navigation -->
            <nav class="hidden md:flex items-center gap-7 text-[#3D3D3D] font-medium">

                <?php foreach ($zs_menu as $item) : ?>

                    <?php if (!empty($item['children'])) : ?>

                        <!-- Services Dropdown -->
                        <div class="relative group">

                            <button type="button"
                                class="flex items-center gap-1 hover:text-[#468432] transition">

                                <?php echo esc_html($item['title']); ?>

                                <svg class="w-4 h-4 transition-transform group-hover:rotate-180"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="m6 9 6 6 6-6" />

                                </svg>

                            </button>

                            <div class="absolute right-0 top-full pt-3 w-60
                                opacity-0 invisible translate-y-2
                                group-hover:opacity-100 group-hover:visible
                                group-hover:translate-y-0 transition-all duration-200">

                                <div class="bg-white rounded-xl shadow-xl border border-gray-100 p-2">

                                    <?php foreach ($item['children'] as $child) : ?>

                                        <a href="<?php echo esc_url(home_url($child['url'])); ?>"
                                            class="block px-4 py-3 rounded-lg hover:bg-green-50 hover:text-[#468432] transition">

                                            <?php echo esc_html($child['title']); ?>

                                        </a>

                                    <?php endforeach; ?>

                                </div>

                            </div>

                        </div>

                    <?php else : ?>

                        <a href="<?php echo esc_url(home_url($item['url'])); ?>"
                            class="hover:text-[#468432] transition whitespace-nowrap">

                            <?php echo esc_html($item['title']); ?>

                        </a>

                    <?php endif; ?>

                <?php endforeach; ?>

            </nav>


            <!-- Mobile Menu Button -->
            <button
                id="mobile-menu-button"
                type="button"
                aria-expanded="false"
                aria-controls="mobile-menu"
                aria-label="باز کردن منو"
                class="md:hidden flex items-center justify-center
                w-11 h-11 rounded-xl bg-green-50
                text-[#468432] text-2xl
                hover:bg-green-100 transition">

                ☰

            </button>


            <!-- Desktop CTA -->
            <a href="<?php echo esc_url(home_url('/login/')); ?>"
                class="hidden md:inline-flex bg-[#468432] text-white
                px-5 py-3 rounded-xl hover:bg-green-800
                transition text-sm font-semibold whitespace-nowrap">

                ورود / ثبت‌نام

            </a>

        </div>

    </div>

</header>


<!-- Mobile Navigation -->
<div id="mobile-menu"
    class="mobile-menu md:hidden"
    aria-hidden="true">

    <!-- Backdrop -->
    <button
        type="button"
        class="mobile-menu-backdrop"
        aria-label="بستن منو"
        data-menu-close>
    </button>


    <!-- Menu Panel -->
    <div class="mobile-menu-panel">

        <!-- Menu Header -->
        <div class="flex items-center justify-between border-b border-gray-100 pb-5">

            <a href="<?php echo esc_url(home_url('/')); ?>"
                class="text-2xl font-black text-[#3D3D3D]">

                زمان <span class="text-[#468432]">ثانی</span>

            </a>

            <button
                type="button"
                data-menu-close
                aria-label="بستن منو"
                class="w-10 h-10 rounded-xl bg-gray-100 text-gray-700 text-xl">

                ✕

            </button>

        </div>


        <!-- Mobile Navigation -->
        <nav class="py-6">

            <ul class="mobile-nav-list space-y-2">

                <?php foreach ($zs_menu as $item) : ?>

                    <li class="mobile-nav-item">

                        <?php if (!empty($item['children'])) : ?>

                            <!-- Mobile Services -->
                            <div class="flex items-center justify-between">

                                <span class="block py-3 font-semibold text-[#3D3D3D]">

                                    <?php echo esc_html($item['title']); ?>

                                </span>

                                <button
                                    type="button"
                                    class="mobile-submenu-toggle w-10 h-10 rounded-lg hover:bg-green-50 text-[#468432]"
                                    aria-expanded="false"
                                    aria-label="باز کردن زیرمنوی خدمات">

                                    <span>⌄</span>

                                </button>

                            </div>


                            <!-- Mobile Submenu -->
                            <ul class="mobile-submenu hidden pr-4 border-r-2 border-green-100">

                                <?php foreach ($item['children'] as $child) : ?>

                                    <li>

                                        <a href="<?php echo esc_url(home_url($child['url'])); ?>"
                                            class="block px-4 py-3 rounded-lg text-gray-600 hover:bg-green-50 hover:text-[#468432] transition">

                                            <?php echo esc_html($child['title']); ?>

                                        </a>

                                    </li>

                                <?php endforeach; ?>

                            </ul>

                        <?php else : ?>

                            <a href="<?php echo esc_url(home_url($item['url'])); ?>"
                                class="block py-3 font-semibold text-[#3D3D3D] hover:text-[#468432] transition">

                                <?php echo esc_html($item['title']); ?>

                            </a>

                        <?php endif; ?>

                    </li>

                <?php endforeach; ?>

            </ul>

        </nav>


        <!-- Mobile CTA -->
        <a href="<?php echo esc_url(home_url('/login/')); ?>"
            class="flex items-center justify-center w-full rounded-xl
            bg-[#468432] px-5 py-4 text-white font-bold
            hover:bg-green-800 transition">

            ورود / ثبت‌نام

        </a>


        <!-- Mobile Footer -->
        <div class="mt-8 border-t border-gray-100 pt-5">

            <p class="text-sm text-gray-400 leading-8">

                گروه بازاریابی زمان ثانی
                <br>
                پل ارتباطی ایران و عراق

            </p>

        </div>

    </div>

</div>


<!-- Mobile Menu JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const button = document.getElementById('mobile-menu-button');
    const menu = document.getElementById('mobile-menu');

    if (!button || !menu) return;


    // Open Menu
    function openMenu() {

        menu.classList.add('is-open');

        menu.setAttribute('aria-hidden', 'false');

        button.setAttribute('aria-expanded', 'true');

        button.setAttribute('aria-label', 'بستن منو');

        button.textContent = '✕';

        document.body.classList.add('menu-is-open');

    }


    // Close Menu
    function closeMenu() {

        menu.classList.remove('is-open');

        menu.setAttribute('aria-hidden', 'true');

        button.setAttribute('aria-expanded', 'false');

        button.setAttribute('aria-label', 'باز کردن منو');

        button.textContent = '☰';

        document.body.classList.remove('menu-is-open');

    }


    // Main Menu Toggle
    button.addEventListener('click', function () {

        if (menu.classList.contains('is-open')) {

            closeMenu();

        } else {

            openMenu();

        }

    });


    // Close Buttons and Backdrop
    menu.querySelectorAll('[data-menu-close]').forEach(function (item) {

        item.addEventListener('click', closeMenu);

    });


    // Mobile Submenu Accordion
    menu.querySelectorAll('.mobile-submenu-toggle').forEach(function (toggle) {

        toggle.addEventListener('click', function () {

            const item = toggle.closest('.mobile-nav-item');

            const submenu = item.querySelector('.mobile-submenu');

            if (!submenu) return;

            const expanded = toggle.getAttribute('aria-expanded') === 'true';

            toggle.setAttribute('aria-expanded', String(!expanded));

            submenu.classList.toggle('hidden', expanded);

            toggle.querySelector('span').textContent = expanded ? '⌄' : '⌃';

        });

    });


    // Close after selecting a link
    menu.querySelectorAll('a').forEach(function (link) {

        link.addEventListener('click', closeMenu);

    });


    // Escape Key
    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            closeMenu();

        }

    });


    // Close when switching to desktop
    window.addEventListener('resize', function () {

        if (window.innerWidth >= 768) {

            closeMenu();

        }

    });

});
</script>
</body>
</html>
