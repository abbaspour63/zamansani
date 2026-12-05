<?php
/**
 * Template Name: Digital Marketing
 * Template Post Type: page
 */

get_header();

$images = get_template_directory_uri() . '/assets/images/digital-marketing';
?>

<main id="digital-marketing" dir="rtl" class="overflow-hidden bg-white text-[#3D3D3D]">

    <!-- Hero Section -->
    <section class="relative overflow-hidden bg-[#26352B] text-white py-24 lg:py-32">

        <div class="absolute inset-0 opacity-20">
            <div class="absolute -top-32 -left-20 w-96 h-96 rounded-full bg-[#468432] blur-3xl"></div>
          
        </div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="grid lg:grid-cols-2 gap-14 items-center">

                <div>
                    <span class="inline-block text-[#A5D58C] font-semibold mb-6">
                        خدمات دیجیتال مارکتینگ زمان ثانی
                    </span>

                    <h1 class="text-3xl md:text-5xl font-bold leading-relaxed mb-7">
                        توسعه کسب‌وکار شما
                        <span class="text-[#8BC66C]">در بازار دیجیتال ایران و عراق</span>
                    </h1>

                    <p class="text-gray-200 text-lg leading-9 mb-9 max-w-xl">
                        با استفاده از بازاریابی دیجیتال، تولید محتوای تخصصی،
                        تبلیغات هدفمند و شناخت رفتار مشتریان، مسیر معرفی
                        محصولات و توسعه بازار در ایران و عراق را هموار می‌کنیم.
                    </p>

                    <a href="#services"
                       class="inline-block bg-[#468432] hover:bg-[#579D40] text-white px-8 py-4 rounded-xl font-bold transition">
                        مشاهده خدمات
                    </a>
                </div>

                <div class="relative">
                    <img
                        src="<?php echo esc_url($images . '/digital-hero.webp'); ?>"
                        alt="دیجیتال مارکتینگ در بازار ایران و عراق"
                        class="w-full rounded-3xl shadow-2xl"
                    >
                </div>

            </div>
        </div>
    </section>


    <!-- Introduction -->
    <section class="py-24">
        <div class="container mx-auto px-6 max-w-5xl text-center">

            <span class="text-[#468432] font-bold">نگاهی به خدمات ما</span>

            <h2 class="text-3xl md:text-4xl font-bold mt-5 mb-8">
                بازاریابی دیجیتال، پلی میان کسب‌وکارها و مشتریان
            </h2>

            <p class="text-gray-600 text-lg leading-10">
                حضور مؤثر در بازارهای ایران و عراق نیازمند شناخت مخاطبان،
                انتخاب کانال‌های ارتباطی مناسب و اجرای برنامه‌های بازاریابی
                متناسب با فرهنگ و نیازهای هر بازار است. گروه بازاریابی زمان ثانی
                با رویکردی تخصصی، خدمات دیجیتال مارکتینگ را برای توسعه ارتباط
                برندها با مشتریان در هر دو کشور ارائه می‌کند.
            </p>

        </div>
    </section>


    <!-- Services -->
    <section id="services" class="bg-gray-50 py-24">

        <div class="container mx-auto px-6">

            <div class="text-center mb-16">
                <span class="text-[#468432] font-bold">خدمات تخصصی</span>
                <h2 class="text-3xl md:text-4xl font-bold mt-4">
                    راهکارهای دیجیتال مارکتینگ
                </h2>
                <p class="text-gray-500 mt-5">
                    از معرفی برند تا جذب مشتری و توسعه بازار
                </p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">

                <?php
                $services = [
                    [
                        'number' => '01',
                        'title' => 'مدیریت شبکه‌های اجتماعی',
                        'description' => 'مدیریت و توسعه حضور برند در شبکه‌های اجتماعی متناسب با مخاطبان ایران و عراق.'
                    ],
                    [
                        'number' => '02',
                        'title' => 'تولید محتوای فارسی و عربی',
                        'description' => 'تولید محتوای متناسب با زبان، فرهنگ و نیازهای مخاطبان دو بازار.'
                    ],
                    [
                        'number' => '03',
                        'title' => 'تبلیغات دیجیتال',
                        'description' => 'طراحی و اجرای کمپین‌های تبلیغاتی هدفمند برای معرفی محصولات و خدمات.'
                    ],
                    [
                        'number' => '04',
                        'title' => 'سئو و بهینه‌سازی وب‌سایت',
                        'description' => 'بهبود حضور در موتورهای جستجو و افزایش دسترسی مشتریان بالقوه.'
                    ],
                    [
                        'number' => '05',
                        'title' => 'بازاریابی محتوایی',
                        'description' => 'طراحی استراتژی محتوا برای افزایش آگاهی از برند و ایجاد اعتماد.'
                    ],
                    [
                        'number' => '06',
                        'title' => 'تحلیل و ارزیابی دیجیتال',
                        'description' => 'بررسی عملکرد کمپین‌ها، رفتار مخاطبان و فرصت‌های رشد کسب‌وکار.'
                    ]
                ];
                ?>

                <?php foreach ($services as $service) : ?>

                    <article class="bg-white rounded-2xl p-8 border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-2 transition duration-300">

                        <span class="text-4xl font-bold text-[#468432]/30">
                            <?php echo esc_html($service['number']); ?>
                        </span>

                        <h3 class="text-xl font-bold mt-6 mb-4">
                            <?php echo esc_html($service['title']); ?>
                        </h3>

                        <p class="text-gray-500 leading-8">
                            <?php echo esc_html($service['description']); ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            </div>
        </div>
    </section>


    <!-- Iran & Iraq Markets -->
    <section class="py-24">

        <div class="container mx-auto px-6">

            <div class="text-center mb-16">
                <span class="text-[#468432] font-bold">بازارهای هدف</span>
                <h2 class="text-3xl md:text-4xl font-bold mt-4">
                    بازاریابی متناسب با هر بازار
                </h2>
            </div>

            <div class="grid md:grid-cols-2 gap-8">

                <article class="rounded-3xl overflow-hidden bg-[#F5F8F3]">
                    <img
                        src="<?php echo esc_url($images . '/iran-market.webp'); ?>"
                        alt="بازاریابی دیجیتال در ایران"
                        class="w-full h-72 object-cover"
                    >
                    <div class="p-8">
                        <h3 class="text-2xl font-bold mb-4">بازار ایران</h3>
                        <p class="text-gray-600 leading-8">
                            تقویت حضور دیجیتال برندها، معرفی محصولات و
                            توسعه ارتباط با مشتریان و کسب‌وکارهای ایرانی.
                        </p>
                    </div>
                </article>

                <article class="rounded-3xl overflow-hidden bg-[#F5F8F3]">
                    <img
                        src="<?php echo esc_url($images . '/iraq-market.webp'); ?>"
                        alt="بازاریابی دیجیتال در عراق"
                        class="w-full h-72 object-cover"
                    >
                    <div class="p-8">
                        <h3 class="text-2xl font-bold mb-4">بازار عراق</h3>
                        <p class="text-gray-600 leading-8">
                            معرفی محصولات و خدمات به مخاطبان عراقی،
                            تولید محتوای عربی و توسعه فرصت‌های تجاری.
                        </p>
                    </div>
                </article>

            </div>
        </div>
    </section>


    <!-- Process -->
    <section class="bg-gray-50 py-24">
        <div class="container mx-auto px-6">

            <div class="text-center mb-16">
                <span class="text-[#468432] font-bold">مراحل همکاری</span>
                <h2 class="text-3xl md:text-4xl font-bold mt-4">
                    مسیر اجرای پروژه دیجیتال مارکتینگ
                </h2>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">

                <?php
                $steps = [
                    'شناخت کسب‌وکار و اهداف',
                    'تحلیل بازار و مخاطبان',
                    'طراحی استراتژی دیجیتال',
                    'اجرا، پایش و بهینه‌سازی'
                ];
                ?>

                <?php foreach ($steps as $index => $step) : ?>
                    <div class="bg-white rounded-2xl p-7 text-center shadow-sm">
                        <div class="w-14 h-14 mx-auto rounded-full bg-[#468432] text-white flex items-center justify-center text-xl font-bold">
                            <?php echo esc_html($index + 1); ?>
                        </div>

                        <h3 class="font-bold text-lg mt-6 leading-8">
                            <?php echo esc_html($step); ?>
                        </h3>
                    </div>
                <?php endforeach; ?>

            </div>
        </div>
    </section>


    <!-- CTA -->
    <section id="contact" class="bg-[#3D3D3D] py-20 text-white">

        <div class="container mx-auto px-6 text-center">

            <h2 class="text-3xl md:text-4xl font-bold mb-6">
                برای توسعه بازار خود آماده‌اید؟
            </h2>

            <p class="text-gray-300 leading-9 mb-9 max-w-2xl mx-auto">
                برای بررسی فرصت‌های دیجیتال مارکتینگ در ایران و عراق
                با کارشناسان گروه بازاریابی زمان ثانی در ارتباط باشید.
            </p>

            <a href="<?php echo esc_url(home_url('/contact/')); ?>"
               class="inline-block bg-[#468432] hover:bg-[#579D40] px-9 py-4 rounded-xl font-bold transition">
                درخواست مشاوره
            </a>

        </div>
    </section>

</main>

<?php get_footer(); ?>
