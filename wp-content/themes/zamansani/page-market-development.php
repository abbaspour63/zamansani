<?php
/**
 * Template Name: Development-market
 * Template Post Type: page
 */

defined('ABSPATH') || exit;

get_header();

$services = [
        [
                'number' => '۰۱',
                'title' => 'تحقیقات و تحلیل بازار',
                'description' => 'بررسی ظرفیت بازار عراق، شناخت نیاز مشتریان، تحلیل رقبا و شناسایی فرصت‌های تجاری.',
                'tag' => 'Market Research',
        ],
        [
                'number' => '۰۲',
                'title' => 'شناسایی مشتریان و خریداران',
                'description' => 'شناسایی و ارزیابی مشتریان بالقوه، تجار، واردکنندگان و فعالان اقتصادی عراق.',
                'tag' => 'Customer Discovery',
        ],
        [
                'number' => '۰۳',
                'title' => 'بازاریابی و معرفی محصولات',
                'description' => 'معرفی محصولات ایرانی به بازار هدف و برنامه‌ریزی فعالیت‌های بازاریابی متناسب با بازار عراق.',
                'tag' => 'Product Marketing',
        ],
        [
                'number' => '۰۴',
                'title' => 'توسعه شبکه فروش',
                'description' => 'کمک به شناسایی مسیرهای فروش، کانال‌های توزیع و ایجاد ارتباطات تجاری.',
                'tag' => 'Sales Development',
        ],
        [
                'number' => '۰۵',
                'title' => 'ارتباطات و مذاکرات تجاری',
                'description' => 'تسهیل ارتباط میان شرکت‌های ایرانی و فعالان اقتصادی عراقی برای توسعه همکاری‌های تجاری.',
                'tag' => 'Business Relations',
        ],
        [
                'number' => '۰۶',
                'title' => 'مشاوره ورود به بازار',
                'description' => 'ارائه راهکارهای عملی برای برنامه‌ریزی ورود محصول و توسعه حضور در بازار عراق.',
                'tag' => 'Market Entry',
        ],
];

$steps = [
        [
                'number' => '۰۱',
                'title' => 'مشاوره و شناخت کسب‌وکار',
                'description' => 'بررسی محصول، اهداف صادراتی و ظرفیت‌های شرکت متقاضی.',
        ],
        [
                'number' => '۰۲',
                'title' => 'بررسی بازار هدف',
                'description' => 'شناخت بازار، مشتریان بالقوه، رقبا و فرصت‌های تجاری.',
        ],
        [
                'number' => '۰۳',
                'title' => 'طراحی برنامه ورود',
                'description' => 'تعیین مسیر بازاریابی، معرفی محصول و برنامه ارتباط با مشتریان.',
        ],
        [
                'number' => '۰۴',
                'title' => 'معرفی و توسعه ارتباطات',
                'description' => 'معرفی محصولات و ایجاد ارتباط با فعالان اقتصادی بازار عراق.',
        ],
        [
                'number' => '۰۵',
                'title' => 'پیگیری و توسعه بازار',
                'description' => 'پیگیری فرصت‌های همکاری و برنامه‌ریزی برای گسترش حضور در بازار.',
        ],
];
?>

<main id="market-development" dir="rtl" class="overflow-hidden">

    <!-- HERO -->
    <section class="relative isolate overflow-hidden bg-[#303B32] text-white">

        <div class="pointer-events-none absolute -left-32 -top-32 h-96 w-96 rounded-full bg-[#468432]/20 blur-3xl"></div>
        <div class="pointer-events-none absolute bottom-0 right-0 h-80 w-80 rounded-full bg-[#468432]/15 blur-3xl"></div>

        <div class="container relative mx-auto px-6 py-24 md:py-32">

            <div class="grid items-center gap-16 lg:grid-cols-2">

                <div class="max-w-2xl">

                    <span class="mb-6 inline-flex items-center gap-3 rounded-full border border-white/20 bg-white/5 px-5 py-2 text-sm text-[#B5D9A5]">
                        <span class="h-2 w-2 rounded-full bg-[#8BC34A]"></span>
                        خدمات تخصصی توسعه بازار
                    </span>

                    <h1 class="mb-7 text-4xl font-extrabold leading-[1.7] md:text-5xl lg:text-6xl">
                        توسعه بازار در
                        <span class="text-[#8BC34A]">کشور عراق</span>
                    </h1>

                    <p class="mb-9 max-w-xl text-base leading-9 text-gray-300 md:text-lg">
                        از شناخت فرصت‌های تجاری تا معرفی محصولات و ایجاد ارتباطات
                        تجاری؛ همراه شما هستیم تا مسیر ورود و توسعه کسب‌وکارتان
                        در بازار عراق را هدفمندتر طی کنید.
                    </p>

                    <div class="flex flex-wrap gap-4">

                        <a href="#market-services"
                           class="rounded-lg bg-[#468432] px-8 py-4 font-bold text-white transition hover:bg-[#579A40]">
                            مشاهده خدمات
                        </a>

                        <a href="<?php echo esc_url(home_url('/contact-us/')); ?>"
                           class="rounded-lg border border-white/30 px-8 py-4 font-semibold text-white transition hover:bg-white/10">
                            درخواست مشاوره
                        </a>

                    </div>

                    <div class="mt-12 flex flex-wrap gap-x-8 gap-y-4 text-sm text-gray-300">

                        <span class="flex items-center gap-2">
                            <span class="text-[#8BC34A]">✓</span>
                            شناخت بازار عراق
                        </span>

                        <span class="flex items-center gap-2">
                            <span class="text-[#8BC34A]">✓</span>
                            ارتباطات تجاری
                        </span>

                        <span class="flex items-center gap-2">
                            <span class="text-[#8BC34A]">✓</span>
                            حضور در بصره
                        </span>

                    </div>

                </div>

                <!-- HERO GRAPHIC -->
                <div class="relative mx-auto w-full max-w-lg">

                    <div class="relative rounded-3xl border border-white/10 bg-white/5 p-5 shadow-2xl backdrop-blur-sm md:p-8">

                        <div class="mb-8 flex items-center justify-between">
                            <div>
                                <span class="text-xs text-gray-400">مسیر توسعه کسب‌وکار</span>
                                <h2 class="mt-2 text-xl font-bold">ایران ← عراق</h2>
                            </div>

                            <div class="rounded-xl bg-[#468432]/20 p-3 text-2xl text-[#8BC34A]">
                                ↗
                            </div>
                        </div>

                        <div class="relative flex items-center justify-between gap-4 py-10">

                            <div class="z-10 flex flex-col items-center gap-3">
                                <div class="flex h-20 w-20 items-center justify-center rounded-2xl border border-white/20 bg-white/10 text-3xl">
                                    🇮🇷
                                </div>
                                <span class="font-bold">ایران</span>
                                <span class="text-xs text-gray-400">تولیدکننده</span>
                            </div>

                            <div class="relative flex-1">
                                <div class="h-px w-full border-t-2 border-dashed border-[#8BC34A]/70"></div>
                                <div class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-[#468432] px-3 py-1 text-xs">
                                    تجارت
                                </div>
                            </div>

                            <div class="z-10 flex flex-col items-center gap-3">
                                <div class="flex h-20 w-20 items-center justify-center rounded-2xl border border-[#8BC34A]/40 bg-[#468432]/30 text-3xl">
                                    🇮🇶
                                </div>
                                <span class="font-bold">عراق</span>
                                <span class="text-xs text-gray-400">بازار هدف</span>
                            </div>

                        </div>

                        <div class="rounded-2xl border border-white/10 bg-black/10 p-5">

                            <div class="mb-4 flex items-center justify-between">
                                <span class="font-bold">نقطه اتصال تجاری</span>
                                <span class="rounded-full bg-[#468432]/20 px-3 py-1 text-xs text-[#A9D994]">
                                    جنوب عراق
                                </span>
                            </div>

                            <div class="flex items-center gap-4">

                                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-[#468432]/20 text-2xl">
                                    ◈
                                </div>

                                <div>
                                    <h3 class="font-bold">بصره</h3>
                                    <p class="mt-1 text-sm text-gray-400">
                                        ارتباط با بازار جنوب عراق
                                    </p>
                                </div>

                            </div>

                        </div>

                        <div class="mt-5 grid grid-cols-3 gap-3">

                            <div class="rounded-xl bg-white/5 p-3 text-center">
                                <span class="text-xs text-gray-400">شناخت</span>
                                <p class="mt-2 text-sm font-bold">بازار</p>
                            </div>

                            <div class="rounded-xl bg-white/5 p-3 text-center">
                                <span class="text-xs text-gray-400">ایجاد</span>
                                <p class="mt-2 text-sm font-bold">ارتباط</p>
                            </div>

                            <div class="rounded-xl bg-white/5 p-3 text-center">
                                <span class="text-xs text-gray-400">توسعه</span>
                                <p class="mt-2 text-sm font-bold">فروش</p>
                            </div>

                        </div>

                    </div>

                </div>

            </div>
        </div>
    </section>


    <!-- INTRODUCTION -->
    <section class="bg-white py-20 md:py-28">

        <div class="container mx-auto px-6">

            <div class="grid items-center gap-12 lg:grid-cols-2">

                <div>

                    <span class="mb-4 block font-bold text-[#468432]">
                        بازار هدف ما
                    </span>

                    <h2 class="mb-7 text-3xl font-extrabold leading-relaxed text-[#3D3D3D] md:text-4xl">
                        ورود به بازار عراق،
                        <span class="text-[#468432]">فراتر از صادرات محصول</span>
                    </h2>

                    <p class="mb-5 text-justify leading-9 text-gray-600">
                        توسعه بازار در یک کشور جدید، تنها به ارسال کالا محدود نمی‌شود.
                        شناخت مشتریان، بررسی رقبا، آگاهی از شرایط بازار، ایجاد
                        ارتباطات تجاری و انتخاب مسیر مناسب فروش، از عوامل مهم
                        موفقیت در بازار هدف هستند.
                    </p>

                    <p class="text-justify leading-9 text-gray-600">
                        گروه بازاریابی بین‌المللی زمان ثانی با تمرکز بر بازار عراق
                        و ظرفیت‌های تجاری شهر بصره، خدمات بازاریابی و توسعه بازار
                        را برای شرکت‌ها و تولیدکنندگان ایرانی ارائه می‌کند.
                    </p>

                </div>

                <div class="rounded-3xl bg-gray-50 p-8 md:p-10">

                    <span class="mb-5 block text-sm font-bold text-[#468432]">
                        رویکرد زمان ثانی
                    </span>

                    <h3 class="mb-7 text-2xl font-bold text-[#3D3D3D]">
                        از شناخت بازار تا ایجاد فرصت تجاری
                    </h3>

                    <div class="space-y-6">

                        <div class="flex gap-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#468432]/10 font-bold text-[#468432]">۱</span>
                            <div>
                                <h4 class="font-bold text-[#3D3D3D]">شناخت بازار هدف</h4>
                                <p class="mt-2 text-sm leading-7 text-gray-600">بررسی نیازها، ظرفیت‌ها و ویژگی‌های بازار عراق.</p>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#468432]/10 font-bold text-[#468432]">۲</span>
                            <div>
                                <h4 class="font-bold text-[#3D3D3D]">ایجاد ارتباطات تجاری</h4>
                                <p class="mt-2 text-sm leading-7 text-gray-600">ارتباط با مشتریان و فعالان اقتصادی بازار هدف.</p>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#468432]/10 font-bold text-[#468432]">۳</span>
                            <div>
                                <h4 class="font-bold text-[#3D3D3D]">توسعه حضور در بازار</h4>
                                <p class="mt-2 text-sm leading-7 text-gray-600">برنامه‌ریزی برای بازاریابی و گسترش شبکه فروش.</p>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- SERVICES -->
    <section id="market-services" class="bg-gray-50 py-20 md:py-28">

        <div class="container mx-auto px-6">

            <div class="mx-auto mb-14 max-w-2xl text-center">

                <span class="mb-4 block font-bold text-[#468432]">
                    خدمات تخصصی ما
                </span>

                <h2 class="mb-5 text-3xl font-extrabold text-[#3D3D3D] md:text-4xl">
                    راهکارهای توسعه بازار عراق
                </h2>

                <p class="leading-8 text-gray-600">
                    مجموعه‌ای از خدمات تخصصی برای کمک به شرکت‌های ایرانی
                    در مسیر شناخت، ورود و توسعه فعالیت در بازار عراق.
                </p>

            </div>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">

                <?php foreach ($services as $service) : ?>

                    <article class="group rounded-2xl border border-gray-100 bg-white p-7 transition duration-300 hover:-translate-y-2 hover:border-[#468432]/30 hover:shadow-xl">

                        <div class="mb-7 flex items-center justify-between">

                            <span class="flex h-14 w-14 items-center justify-center rounded-xl bg-[#468432]/10 text-2xl text-[#468432] transition group-hover:bg-[#468432] group-hover:text-white">
                                ◈
                            </span>

                            <span class="text-3xl font-bold text-gray-100 transition group-hover:text-[#468432]/30">
                                <?php echo esc_html($service['number']); ?>
                            </span>

                        </div>

                        <span class="mb-3 block text-xs font-semibold tracking-wide text-[#468432]">
                            <?php echo esc_html($service['tag']); ?>
                        </span>

                        <h3 class="mb-4 text-xl font-bold text-[#3D3D3D]">
                            <?php echo esc_html($service['title']); ?>
                        </h3>

                        <p class="text-sm leading-8 text-gray-600">
                            <?php echo esc_html($service['description']); ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            </div>

        </div>

    </section>


    <!-- BASRA SHOWROOM -->
    <section class="bg-white py-20 md:py-28">

        <div class="container mx-auto px-6">

            <div class="relative overflow-hidden rounded-3xl bg-[#303B32] p-8 text-white md:p-14">

                <div class="pointer-events-none absolute -left-20 -top-20 h-72 w-72 rounded-full bg-[#468432]/20 blur-3xl"></div>

                <div class="relative grid items-center gap-10 lg:grid-cols-2">

                    <div>

                        <span class="mb-5 block font-bold text-[#8BC34A]">
                            حضور در بازار جنوب عراق
                        </span>

                        <h2 class="mb-6 text-3xl font-extrabold leading-relaxed md:text-4xl">
                            شوروم بصره؛
                            <span class="text-[#8BC34A]">فضایی برای معرفی محصولات ایرانی</span>
                        </h2>

                        <p class="mb-8 leading-9 text-gray-300">
                            معرفی محصولات به مشتریان و فعالان اقتصادی بازار هدف،
                            یکی از مراحل مهم توسعه بازار است. شوروم بصره بستری
                            برای نمایش نمونه محصولات و آشنایی بیشتر با ظرفیت‌های
                            همکاری تجاری فراهم می‌کند.
                        </p>

                        <a href="<?php echo esc_url(home_url('/contact-us/')); ?>"
                           class="inline-flex items-center gap-3 rounded-lg bg-[#468432] px-7 py-4 font-bold transition hover:bg-[#579A40]">
                            درباره شرایط همکاری
                            <span>←</span>
                        </a>

                    </div>

                    <div class="relative">

                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">

                            <div class="mb-5 flex items-center justify-between">
                                <span class="font-bold">شوروم تجاری بصره</span>
                                <span class="text-xs text-[#8BC34A]">Basra Showroom</span>
                            </div>

                            <div class="grid grid-cols-2 gap-4">

                                <div class="flex min-h-36 flex-col justify-between rounded-xl bg-[#468432]/20 p-5">
                                    <span class="text-3xl">◈</span>
                                    <span class="text-sm font-semibold">نمایش نمونه محصولات</span>
                                </div>

                                <div class="flex min-h-36 flex-col justify-between rounded-xl bg-white/10 p-5">
                                    <span class="text-3xl">◎</span>
                                    <span class="text-sm font-semibold">معرفی به مشتریان</span>
                                </div>

                                <div class="flex min-h-36 flex-col justify-between rounded-xl bg-white/10 p-5">
                                    <span class="text-3xl">↗</span>
                                    <span class="text-sm font-semibold">ایجاد ارتباط تجاری</span>
                                </div>

                                <div class="flex min-h-36 flex-col justify-between rounded-xl bg-[#468432]/20 p-5">
                                    <span class="text-3xl">◇</span>
                                    <span class="text-sm font-semibold">توسعه فرصت‌های فروش</span>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- PROCESS -->
    <section class="bg-gray-50 py-20 md:py-28">

        <div class="container mx-auto px-6">

            <div class="mx-auto mb-14 max-w-2xl text-center">

                <span class="mb-4 block font-bold text-[#468432]">
                    مسیر همکاری
                </span>

                <h2 class="mb-5 text-3xl font-extrabold text-[#3D3D3D] md:text-4xl">
                    چگونه وارد بازار عراق شویم؟
                </h2>

                <p class="leading-8 text-gray-600">
                    مسیر همکاری با زمان ثانی بر اساس نیازها و شرایط هر کسب‌وکار
                    برنامه‌ریزی می‌شود.
                </p>

            </div>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-5">

                <?php foreach ($steps as $step) : ?>

                    <div class="relative rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

                        <span class="mb-6 flex h-12 w-12 items-center justify-center rounded-xl bg-[#468432] text-lg font-bold text-white">
                            <?php echo esc_html($step['number']); ?>
                        </span>

                        <h3 class="mb-4 text-lg font-bold text-[#3D3D3D]">
                            <?php echo esc_html($step['title']); ?>
                        </h3>

                        <p class="text-sm leading-8 text-gray-600">
                            <?php echo esc_html($step['description']); ?>
                        </p>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>

    </section>


    <!-- CTA -->
    <section class="bg-[#468432] py-20 text-white">

        <div class="container mx-auto px-6 text-center">

            <span class="mb-5 block text-sm font-semibold text-white/80">
                شروع یک همکاری تجاری
            </span>

            <h2 class="mb-6 text-3xl font-extrabold leading-relaxed md:text-4xl">
                آماده توسعه کسب‌وکار خود در عراق هستید؟
            </h2>

            <p class="mx-auto mb-9 max-w-2xl leading-9 text-white/90">
                برای بررسی ظرفیت محصولات و آشنایی با خدمات توسعه بازار،
                با کارشناسان گروه بازاریابی بین‌المللی زمان ثانی در ارتباط باشید.
            </p>

            <a href="<?php echo esc_url(home_url('/contact-us/')); ?>"
               class="inline-block rounded-lg bg-white px-9 py-4 font-bold text-[#468432] transition hover:bg-gray-100">
                درخواست مشاوره
            </a>

        </div>

    </section>

</main>

<?php get_footer(); ?>

