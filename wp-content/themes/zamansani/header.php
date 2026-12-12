<!DOCTYPE html>
<html <?php language_attributes(); ?> dir="rtl">

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>                                                                                                                                                                                                                                         

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php
$zs_menu = [
    [
        'title' => 'خانه',
        'url'   => home_url('/'),
    ],
    [
        'title' => 'خدمات',
        'children' => [
            [
                'title' => 'توسعه بازار در کشور عراق',
                'url'   => home_url('/development-market/'),
            ],
            [
                'title' => 'شوروم بصره',
                'url'   => home_url('/showroom-basre/'),
            ],
            [
                'title' => 'بازاریابی تلفنی در عراق',
                'url'   => home_url('/telemarketing-iraq/'),
            ],
            [
                'title' => 'دیجیتال مارکتینگ در عراق',
                'url'   => home_url('/digital-marketing/'),
            ],
            [
                'title' => 'تحقیقات بازار در عراق',
                'url'   => home_url('/market-research-iraq/'),
            ],
        ],
    ],
    [
        'title' => 'تعرفه',
        'url'   => home_url('/pricing-basra-showroom/'),
    ],
     [
         'title' => 'رویدادها',
        'url'   => home_url('/pricing-basra-showroom/'),
     ]
    ,
    [
        'title' => 'درباره ما',
        'url'   => home_url('/about/'),
    ],
  
    [
        'title' => 'تماس با ما',
        'url'   => home_url('/contact-us/'),
    ],
    [
        'title' => 'فرصت‌های شغلی',
        'url'   => home_url('/recruitment/'),
    ],
];

$zs_login_url = home_url('/login/');
?>

<!-- Top Bar -->
<div class="bg-[#3D3D3D] text-white text-sm">
    <div class="max-w-7xl mx-auto px-6 py-3 flex justify-between items-center gap-4">

        <div class="ticker-wrapper">
            <span class="ticker-text">
                گروه بازاریابی زمان ثانی | همراه رشد کسب‌وکار شما
            </span>
        </div>

        <a href="tel:09177242498"
            class="whitespace-nowrap hover:text-[#468432] transition">
            09177242498
        </a>

      
    </div>
</div>

<!-- Main Header -->
<header class="bg-white shadow-sm sticky top-0 z-50">

    <div class="max-w-7xl mx-auto px-6 py-4">

        <div dir="rtl" class="flex items-center justify-between gap-6">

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
            <nav class="hidden lg:flex items-center gap-5 text-[#3D3D3D] font-medium">

                <?php foreach ($zs_menu as $item) : ?>

                    <?php if (!empty($item['children'])) : ?>

                        <div class="relative group">

                            <button type="button"
                                class="flex items-center gap-1 whitespace-nowrap hover:text-[#468432] transition">

                                <?php echo esc_html($item['title']); ?>

                                <span class="text-xs">⌄</span>

                            </button>

                            <div class="absolute right-0 top-full pt-3 w-64
                                opacity-0 invisible translate-y-2
                                group-hover:opacity-100 group-hover:visible
                                group-hover:translate-y-0 transition-all duration-200">

                                <div class="bg-white rounded-xl shadow-xl border border-gray-100 p-2">

                                    <?php foreach ($item['children'] as $child) : ?>

                                        <a href="<?php echo esc_url($child['url']); ?>"
                                            class="block px-4 py-3 rounded-lg hover:bg-green-50 hover:text-[#468432] transition">

                                            <?php echo esc_html($child['title']); ?>

                                        </a>

                                    <?php endforeach; ?>

                                </div>
                            </div>
                        </div>

                    <?php else : ?>

                        <a href="<?php echo esc_url($item['url']); ?>"
                            class="whitespace-nowrap hover:text-[#468432] transition">

                            <?php echo esc_html($item['title']); ?>

                        </a>

                    <?php endif; ?>

                <?php endforeach; ?>

            </nav>

            <!-- Desktop Login -->
            <a href="<?php echo esc_url($zs_login_url); ?>"
                class="hidden lg:inline-flex bg-[#468432] text-white
                px-5 py-3 rounded-xl hover:bg-green-800
                transition text-sm font-semibold whitespace-nowrap">

                ورود / ثبت‌نام

            </a>

            <!-- Mobile Menu Button -->
            <button id="mobile-menu-button"
                type="button"
                aria-expanded="false"
                aria-controls="mobile-menu"
                aria-label="باز کردن منو"
                class="lg:hidden flex items-center justify-center
                w-11 h-11 rounded-xl bg-green-50
                text-[#468432] text-2xl hover:bg-green-100 transition">

                ☰

            </button>

        </div>
    </div>
</header>

<!-- Mobile Navigation -->
<div id="mobile-menu"
    class="mobile-menu lg:hidden"
    aria-hidden="true">

    <!-- Backdrop -->
    <button type="button"
        class="mobile-menu-backdrop"
        aria-label="بستن منو"
        data-menu-close>
    </button>

    <!-- Panel -->
    <div class="mobile-menu-panel">

        <!-- Mobile Header -->
        <div class="flex items-center justify-between border-b border-gray-100 pb-5">

            <a href="<?php echo esc_url(home_url('/')); ?>"
                class="text-2xl font-black text-[#3D3D3D]">

                زمان <span class="text-[#468432]">ثانی</span>

            </a>

            <button type="button"
                data-menu-close
                aria-label="بستن منو"
                class="w-10 h-10 rounded-xl bg-gray-100 text-gray-700 text-xl">

                ✕

            </button>

        </div>

        <!-- Mobile Menu Items -->
        <nav class="py-6">

            <ul class="flex flex-col gap-2">

                <?php foreach ($zs_menu as $item) : ?>

                    <li>

                        <?php if (!empty($item['children'])) : ?>

                            <button type="button"
                                class="mobile-nav-toggle w-full flex items-center justify-between
                                px-4 py-3 rounded-xl text-[#3D3D3D]
                                hover:bg-green-50 hover:text-[#468432] transition"
                                aria-expanded="false">

                                <span><?php echo esc_html($item['title']); ?></span>

                                <span class="mobile-chevron">⌄</span>

                            </button>

                            <ul class="mobile-submenu hidden pr-5 mt-1 space-y-1">

                                <?php foreach ($item['children'] as $child) : ?>

                                    <li>
                                        <a href="<?php echo esc_url($child['url']); ?>"
                                            class="block px-4 py-3 rounded-lg text-sm text-gray-600
                                            hover:bg-green-50 hover:text-[#468432]">

                                            <?php echo esc_html($child['title']); ?>

                                        </a>
                                    </li>

                                <?php endforeach; ?>

                            </ul>

                        <?php else : ?>

                            <a href="<?php echo esc_url($item['url']); ?>"
                                class="block px-4 py-3 rounded-xl text-[#3D3D3D]
                                hover:bg-green-50 hover:text-[#468432] transition">

                                <?php echo esc_html($item['title']); ?>

                            </a>

                        <?php endif; ?>

                    </li>

                <?php endforeach; ?>

            </ul>

        </nav>

        <!-- Mobile Login -->
        <a href="<?php echo esc_url($zs_login_url); ?>"
            class="flex items-center justify-center w-full rounded-xl
            bg-[#468432] px-5 py-4 text-white font-bold hover:bg-green-800 transition">

            ورود / ثبت‌نام

        </a>

        <!-- Mobile Footer -->
        <div class="mt-8 border-t border-gray-100 pt-5">

            <p class="text-sm text-gray-500
             leading-8">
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

    function openMenu() {
        menu.classList.add('is-open');
        menu.setAttribute('aria-hidden', 'false');
        button.setAttribute('aria-expanded', 'true');
        button.textContent = '✕';
        document.body.classList.add('menu-is-open');
    }

    function closeMenu() {
        menu.classList.remove('is-open');
        menu.setAttribute('aria-hidden', 'true');
        button.setAttribute('aria-expanded', 'false');
        button.textContent = '☰';
        document.body.classList.remove('menu-is-open');
    }

    button.addEventListener('click', function () {
        if (menu.classList.contains('is-open')) {
            closeMenu();
        } else {
            openMenu();
        }
    });

    menu.querySelectorAll('[data-menu-close]').forEach(function (item) {
        item.addEventListener('click', closeMenu);
    });

    // Submenu accordion
    menu.querySelectorAll('.mobile-nav-toggle').forEach(function (toggle) {

        toggle.addEventListener('click', function () {

            const submenu = toggle.nextElementSibling;
            const expanded = toggle.getAttribute('aria-expanded') === 'true';

            toggle.setAttribute('aria-expanded', String(!expanded));
            submenu.classList.toggle('hidden');

            const chevron = toggle.querySelector('.mobile-chevron');

            if (chevron) {
                chevron.textContent = expanded ? '⌄' : '⌃';
            }

        });

    });

    menu.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', closeMenu);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeMenu();
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth >= 1024) closeMenu();
    });

});
</script>
