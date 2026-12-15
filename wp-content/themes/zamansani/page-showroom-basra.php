<?php
/**
 * Template Name: Basra Showroom
 * Template Post Type: page
 */

defined('ABSPATH') || exit;
get_header();
$showroom_images = get_theme_file_uri('/assets/images/showroom');
$contact_page = get_page_by_path('contact');
$contact_url  = $contact_page
    ? get_permalink($contact_page)
    : home_url('/contact/');
?>

<main id="basra-showroom" dir="rtl" class="overflow-hidden bg-white text-[#3D3D3D]">

    <!-- HERO -->
    <section class="relative isolate min-h-[580px] flex items-center bg-[#3D3D3D]">

        <div class="absolute inset-0 -z-10">
            <img
                src="<?php echo esc_url($showroom_images . '/hero.webp'); ?>"
                alt="شوروم بصره گروه بازاریابی زمان ثانی"
                class="w-full h-full object-cover opacity-40"
                fetchpriority="high"
            >
            <div class="absolute inset-0 bg-gradient-to-l from-[#222222]/95 via-[#222222]/70 to-transparent"></div>
        </div>

        <div class="container mx-auto px-6 py-28">
            <div class="max-w-3xl text-white">

                <span class="inline-block mb-6 text-sm text-[#A8D58F] font-semibold">
                    حضور تجاری در بازار عراق
                </span>

                <h1 class="text-4xl md:text-6xl font-bold leading-tight mb-8">
                    شوروم بصره؛
                    <span class="text-[#8BC66D]">
                        دریچه ورود به بازار عراق
                    </span>
                </h1>

                <p class="text-lg md:text-xl text-gray-200 leading-9 max-w-2xl mb-10">
                    بستری برای معرفی محصولات ایرانی، ایجاد ارتباط مستقیم
                    با فعالان اقتصادی عراق و توسعه فرصت‌های تجاری
                    در بازار جنوب این کشور.
                </p>

                <div class="flex flex-wrap gap-4">

                    <a href="#showroom-intro"
                       class="bg-[#468432] hover:bg-[#376B27] text-white px-8 py-4 rounded-lg transition">
                        آشنایی با شوروم
                    </a>

                    <a href="<?php echo esc_url($contact_url); ?>"
                       class="border border-white/60 hover:bg-white hover:text-[#3D3D3D] px-8 py-4 rounded-lg transition">
                        درخواست همکاری
                    </a>

                </div>
            </div>
        </div>
    </section>


    <!-- INTRODUCTION -->
    <section id="showroom-intro" class="py-24">

        <div class="container mx-auto px-6">

            <div class="grid lg:grid-cols-2 gap-16 items-center">

                <div>
                    <span class="text-[#468432] font-semibold mb-4 block">
                        معرفی شوروم
                    </span>

                    <h2 class="text-3xl md:text-4xl font-bold leading-relaxed mb-8">
                        محصولات شما،
                        <span class="text-[#468432]">نزدیک‌تر به بازار عراق</span>
                    </h2>

                    <p class="text-gray-600 leading-9 mb-6">
                        شوروم بصره با هدف ایجاد بستری مناسب برای معرفی
                        محصولات و ظرفیت‌های تولیدی ایران به بازار عراق
                        طراحی شده است.
                    </p>

                    <p class="text-gray-600 leading-9 mb-8">
                        این فضا امکان نمایش محصولات، آشنایی مشتریان
                        عراقی با برندهای ایرانی و ایجاد ارتباطات تجاری
                        را فراهم می‌کند.
                    </p>

                    <a href="<?php echo esc_url($contact_url); ?>"
                       class="inline-flex items-center gap-3 text-[#468432] font-bold hover:gap-5 transition-all">
                        شروع همکاری
                        <span aria-hidden="true">←</span>
                    </a>
                </div>

                <div class="relative">
                    <div class="absolute -bottom-5 -right-5 w-2/3 h-2/3   h-2/4 bg-[#468432]/10 rounded-2xl"></div>

                    <img
                        src="<?php echo esc_url($showroom_images . '/showroom-interitor -basre.webp'); ?>"
                        alt="فضای داخلی شوروم بصره"
                        class="relative z-10 w-full h-[500px]   object-cover     rounded-2xl shadow-xl"
                        loading="lazy"
                    >
                </div>

            </div>
        </div>
    </section>
    
    <!-- BENEFITS -->
    <section class="bg-gray-50 py-24">

        <div class="container mx-auto px-6">

            <div class="max-w-2xl mx-auto text-center mb-16">

                <span class="text-[#468432] font-semibold">
                    فرصت‌های تجاری
                </span>

                <h2 class="text-3xl md:text-4xl font-bold mt-4 mb-6">
                    چرا حضور در شوروم بصره؟
                </h2>

                <p class="text-gray-600 leading-8">
                    حضور فیزیکی محصولات در بازار هدف می‌تواند مسیر
                    آشنایی مشتریان و ایجاد ارتباطات تجاری را هموار کند.
                </p>

            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-7">

                <?php
                $benefits = [
                    [
                        'number' => '01',
                        'title' => 'معرفی مستقیم محصولات',
                        'description' => 'امکان مشاهده و بررسی محصولات توسط مشتریان و فعالان اقتصادی بازار عراق.'
                    ],
                    [
                        'number' => '02',
                        'title' => 'معرفی برند ایرانی',
                        'description' => 'افزایش شناخت بازار هدف نسبت به برند، کیفیت و ظرفیت‌های تولیدی شما.'
                    ],
                    [
                        'number' => '03',
                        'title' => 'ارتباط با خریداران',
                        'description' => 'ایجاد فرصت ارتباط با تجار، شرکت‌ها و مشتریان بالقوه در بازار بصره.'
                    ],
                    [
                        'number' => '04',
                        'title' => 'شناخت بازار هدف',
                        'description' => 'دریافت بازخورد از بازار و شناخت بهتر نیازها و سلیقه مشتریان عراقی.'
                    ],
                    [
                        'number' => '05',
                        'title' => 'توسعه شبکه فروش',
                        'description' => 'کمک به ایجاد ارتباطات تجاری و توسعه فرصت‌های همکاری در عراق.'
                    ],
                    [
                        'number' => '06',
                        'title' => 'حضور در بازار عراق',
                        'description' => 'استفاده از ظرفیت شوروم به‌عنوان بستری برای توسعه حضور تجاری.'
                    ],
                ];
                ?>

                <?php foreach ($benefits as $benefit) : ?>

                    <article class="bg-white p-8 rounded-2xl border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition duration-300">

                        <span class="text-4xl font-bold text-[#468432]/30">
                            <?php echo esc_html($benefit['number']); ?>
                        </span>

                        <h3 class="text-xl font-bold mt-6 mb-4">
                            <?php echo esc_html($benefit['title']); ?>
                        </h3>

                        <p class="text-gray-600 leading-8">
                            <?php echo esc_html($benefit['description']); ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            </div>
        </div>
    </section>


    <!-- INTERIOR -->
    <section class="py-24">

        <div class="container mx-auto px-6">

            <div class="grid lg:grid-cols-2 gap-14 items-center">

                <div class="grid grid-cols-2 gap-4">

                    <img
                        src="<?php echo esc_url($showroom_images . '/showroom-interitor -basre2.webp'); ?>"
                        alt="نمای داخلی شوروم"
                        class="w-full h-64 object-cover rounded-2xl"
                        loading="lazy"
                    >

                    <img
                        src="<?php echo esc_url($showroom_images . '/showroombasre.webp'); ?>"
                        alt="محصولات قابل نمایش در شوروم"
                        class="w-full h-64 object-cover rounded-2xl mt-10"
                        loading="lazy"
                    >

                </div>

                <div>

                    <span class="text-[#468432] font-semibold">
                        فضای نمایش محصولات
                    </span>

                    <h2 class="text-3xl md:text-4xl font-bold leading-relaxed mt-5 mb-7">
                        فرصتی برای دیده‌شدن محصولات شما
                    </h2>

                    <p class="text-gray-600 leading-9">
                        نمایش حرفه‌ای محصولات، معرفی مشخصات و ویژگی‌ها
                        و فراهم‌کردن زمینه آشنایی خریداران با توانمندی‌های
                        تولیدکنندگان ایرانی، از اهداف حضور در شوروم است.
                    </p>

                </div>

            </div>
        </div>
    </section>


    <!-- GALLERY -->
    <section class="bg-gray-50 py-24">

        <div class="container mx-auto px-6">

            <div class="flex flex-wrap items-end justify-between gap-6 mb-12">

                <div>
                    <span class="text-[#468432] font-semibold">
                        تصاویر شوروم
                    </span>

                    <h2 class="text-3xl md:text-4xl font-bold mt-4">
                        گالری تصاویر
                    </h2>
                </div>

                <p class="text-gray-500 leading-8 max-w-md">
                    نگاهی به فضای نمایش محصولات و فعالیت‌های تجاری
                    شوروم بصره.
                </p>

            </div>

            <div class="grid md:grid-cols-3 gap-6">

                <img
                    src="<?php echo esc_url($showroom_images . '/showroombasre.webp'); ?>"
                    alt="فضای شوروم بصره"
                    class="w-full h-80 object-cover rounded-2xl"
                    loading="lazy"
                >

                <img
                    src="<?php echo esc_url($showroom_images . '/meeting.webp'); ?>"
                    alt="جلسه تجاری در شوروم"
                    class="w-full h-80 object-cover rounded-2xl"
                    loading="lazy"
                >

                <img
                    src="<?php echo esc_url($showroom_images . '/gallery-1.webp'); ?>"
                    alt="نمایش محصولات در شوروم"
                    class="w-full h-80 object-cover rounded-2xl"
                    loading="lazy"
                >

            </div>

        </div>
    </section>


    <!-- COOPERATION -->
    <section id="cooperation" class="py-24 bg-[#3D3D3D] text-white">

        <div class="container mx-auto px-6 text-center">

            <span class="text-[#A8D58F] font-semibold">
                همکاری با زمان ثانی
            </span>

            <h2 class="text-3xl md:text-4xl font-bold mt-5 mb-8">
                آماده معرفی محصولات خود در بازار عراق هستید؟
            </h2>

            <p class="text-gray-300 leading-9 max-w-2xl mx-auto mb-10">
                برای آشنایی با شرایط پذیرش محصولات و فرصت‌های همکاری
                در شوروم بصره با کارشناسان ما ارتباط برقرار کنید.
            </p>

            <a href="<?php echo esc_url($contact_url); ?>"
               class="inline-block bg-[#468432] hover:bg-[#579B40] px-10 py-4 rounded-lg font-bold transition">
                ارتباط با کارشناسان زمان ثانی
            </a>

        </div>
    </section>

</main>

<?php get_footer(); ?>
