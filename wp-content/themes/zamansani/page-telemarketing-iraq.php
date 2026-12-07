<?php
/**
 * Template Name: Telemarketing Iraq
 * Template Post Type: page
 */

defined('ABSPATH') || exit;
get_header();
$images = get_theme_file_uri('/assets/images/telemarketing');
$contact_page = get_page_by_path('contact');
$contact_url = $contact_page
    ? get_permalink($contact_page)
    : home_url('/contact/');

$services = [
    [
        'number' => '۰۱',
        'title' => 'شناسایی مشتریان بالقوه',
        'description' => 'شناسایی شرکت‌ها، تجار، عمده‌فروشان و خریداران متناسب با محصولات و بازار هدف.'
    ],
    [
        'number' => '۰۲',
        'title' => 'معرفی محصولات ایرانی',
        'description' => 'برقراری ارتباط با مشتریان عراقی و معرفی محصولات، برندها و توانمندی‌های تولیدکنندگان ایرانی.'
    ],
    [
        'number' => '۰۳',
        'title' => 'بازاریابی و مذاکره تلفنی',
        'description' => 'برقراری تماس‌های هدفمند و ایجاد زمینه ارتباط تجاری میان تولیدکنندگان ایرانی و خریداران عراقی.'
    ],
    [
        'number' => '۰۴',
        'title' => 'پیگیری مشتریان',
        'description' => 'پیگیری مذاکرات، پاسخ به درخواست‌ها و حفظ ارتباط با مشتریان بالقوه.'
    ],
    [
        'number' => '۰۵',
        'title' => 'تحقیقات تلفنی بازار',
        'description' => 'جمع‌آوری اطلاعات درباره نیازها، ترجیحات و بازخورد مشتریان بازار عراق.'
    ],
    [
        'number' => '۰۶',
        'title' => 'گزارش‌دهی و تحلیل',
        'description' => 'ثبت نتایج تماس‌ها، دسته‌بندی مشتریان و ارائه گزارش از فرصت‌های تجاری شناسایی‌شده.'
    ],
];

$steps = [
    [
        'number' => '۰۱',
        'title' => 'شناخت محصول و بازار',
        'description' => 'بررسی محصول، مزیت رقابتی و تعیین بازار و مشتریان هدف.'
    ],
    [
        'number' => '۰۲',
        'title' => 'شناسایی مخاطبان',
        'description' => 'تهیه فهرست مشتریان بالقوه و دسته‌بندی مخاطبان تجاری.'
    ],
    [
        'number' => '۰۳',
        'title' => 'برقراری تماس',
        'description' => 'تماس با مشتریان از طریق ظرفیت عملیاتی دفتر ایران و بصره.'
    ],
    [
        'number' => '۰۴',
        'title' => 'معرفی و پیگیری',
        'description' => 'معرفی محصولات، بررسی علاقه‌مندی مشتری و پیگیری مذاکرات.'
    ],
    [
        'number' => '۰۵',
        'title' => 'گزارش نتایج',
        'description' => 'ثبت بازخوردها و ارائه گزارش از وضعیت تماس‌ها و فرصت‌های همکاری.'
    ],
];

$faqs = [
    [
        'question' => 'بازاریابی تلفنی زمان ثانی در کدام کشورها انجام می‌شود؟',
        'answer' => 'فعالیت بازاریابی تلفنی از طریق ظرفیت عملیاتی دفتر ایران و دفتر بصره انجام می‌شود و هدف آن ارتباط با مشتریان و فعالان اقتصادی بازار عراق است.'
    ],
    [
        'question' => 'چه محصولاتی می‌توانند از خدمات بازاریابی تلفنی استفاده کنند؟',
        'answer' => 'تولیدکنندگان و شرکت‌هایی که محصولات یا خدمات متناسب با نیاز بازار عراق دارند، می‌توانند برای بررسی امکان همکاری درخواست خود را ثبت کنند.'
    ],
    [
        'question' => 'آیا اطلاعات تماس مشتریان ثبت و پیگیری می‌شود؟',
        'answer' => 'اطلاعات و نتایج تماس‌ها، متناسب با توافق پروژه، ثبت و دسته‌بندی می‌شوند تا امکان پیگیری و تحلیل فرصت‌های تجاری وجود داشته باشد.'
    ],
    [
        'question' => 'آیا بازاریابی تلفنی به معنی تضمین فروش است؟',
        'answer' => 'خیر. بازاریابی تلفنی با هدف ایجاد ارتباط و شناسایی فرصت‌های فروش انجام می‌شود و نتیجه نهایی به عواملی مانند کیفیت محصول، قیمت، شرایط رقابتی و تصمیم خریدار بستگی دارد.'
    ],
];
?>

<main id="telemarketing-iraq" dir="rtl" class="overflow-hidden bg-white text-[#3D3D3D]">

    <!-- HERO -->
    <section class="relative isolate min-h-[590px] flex items-center bg-[#3D3D3D] data-section="crm"">

        <div class="absolute inset-0 -z-10 data-animate="crm" ">
            <img
                src="<?php echo esc_url($images . '/Iran–Iraq Global Telecom Collaboration.webp'); ?>"
                alt="کارشناس بازاریابی تلفنی در حال ارتباط با مشتری"
                class="w-full h-full object-cover opacity-40"
                fetchpriority="high"
            >
            <div class="absolute inset-0 bg-gradient-to-l from-[#242424]/95 via-[#242424]/75 to-[#242424]/20"></div>
        </div>

        <div class="container mx-auto px-6 py-28">

            <div class="max-w-3xl text-white" data-animate="hero">

                <span class="inline-block text-[#A8D58F] font-semibold mb-6">
                    خدمات توسعه بازار در عراق
                </span>

                <h1 class="text-4xl md:text-6xl font-bold leading-[1.6] mb-7">
                    بازاریابی تلفنی در عراق؛
                    <span class="text-[#8BC66D]">
                        ارتباطی فراتر از مرزها
                    </span>
                </h1>

                <p class="text-gray-200 text-lg md:text-xl leading-9 mb-10 max-w-2xl">
                    از ایران تا بصره، با ایجاد ارتباط هدفمند با خریداران،
                    تجار و فعالان اقتصادی عراق، مسیر معرفی محصولات
                    ایرانی و توسعه فرصت‌های تجاری را هموار می‌کنیم.
                </p>

                <div class="flex flex-wrap gap-4">

                    <a href="#services"
                       class="bg-[#468432] hover:bg-[#376B27] text-white px-8 py-4 rounded-lg font-semibold transition">
                        مشاهده خدمات
                    </a>

                    <a href="<?php echo esc_url($contact_url); ?>"
                       class="border border-white/60 hover:bg-white hover:text-[#3D3D3D] px-8 py-4 rounded-lg transition">
                        درخواست مشاوره
                    </a>

                </div>

            </div>
        </div>
    </section>


    <!-- INTRODUCTION -->
    <section class="py-24">

        <div class="container mx-auto px-6">

            <div class="grid lg:grid-cols-2 gap-16 items-center">

                <div>

                    <span class="text-[#468432] font-semibold">
                        بازاریابی تلفنی فرامرزی
                    </span>

                    <h2 class="text-3xl md:text-4xl font-bold leading-relaxed mt-5 mb-8">
                        دو کشور، یک هدف؛
                        <span class="text-[#468432]">
                            توسعه بازار ایران و عراق
                        </span>
                    </h2>

                    <p class="text-gray-600 leading-9 mb-6">
                        توسعه بازار در کشور عراق نیازمند شناخت مشتریان،
                        ارتباط مستمر و پیگیری حرفه‌ای فرصت‌های تجاری است.
                        بازاریابی تلفنی یکی از ابزارهای مؤثر برای آغاز
                        و توسعه این ارتباطات محسوب می‌شود.
                    </p>

                    <p class="text-gray-600 leading-9">
                        گروه بازاریابی زمان ثانی با استفاده از ظرفیت
                        عملیاتی خود در ایران و بصره، امکان اجرای فعالیت‌های
                        بازاریابی تلفنی و پیگیری ارتباطات تجاری را در
                        دو سوی مرز فراهم می‌کند.
                    </p>

                </div>

                <div class="relative">

                    <div class="absolute -bottom-5 -right-5 w-2/3 h-2/3 bg-[#468432]/10 rounded-2xl"></div>

                    <img
                        src="<?php echo esc_url($images . '/zamansani-telemarketing.webp'); ?>"
                        alt="ارتباط تلفنی با مشتریان بازار عراق"
                        class="relative z-10 w-full h-[450px] object-cover rounded-2xl shadow-xl"
                        loading="lazy"
                    >

                </div>

            </div>

        </div>
    </section>


    <!-- TWO COUNTRIES -->
    <section class="bg-gray-50 py-24">

        <div class="container mx-auto px-6">

            <div class="max-w-3xl mx-auto text-center mb-16">

                <span class="text-[#468432] font-semibold">
                    شبکه عملیاتی زمان ثانی
                </span>

                <h2 class="text-3xl md:text-4xl font-bold mt-5 mb-6">
                    فعالیت بازاریابی از ایران و عراق
                </h2>

                <p class="text-gray-600 leading-9">
                    ترکیب ظرفیت دفتر ایران و حضور عملیاتی در بصره،
                    امکان هماهنگی بهتر فعالیت‌های بازاریابی و ارتباط
                    با بازار هدف را فراهم می‌کند.
                </p>

            </div>

            <div class="grid md:grid-cols-2 gap-8">

                <!-- IRAN -->
                <article class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 data-animate="country-card"">

                    <img
                        src="<?php echo esc_url($images . '/Iran–Iraq Telecommunication Connection.webp'); ?>"
                        alt="فعالیت بازاریابی تلفنی در دفتر ایران"
                        class="w-full h-72 object-cover"
                        loading="lazy"
                    >

                    <div class="p-8">

                        <span class="text-[#468432] text-sm font-semibold">
                            دفتر ایران
                        </span>

                        <h3 class="text-2xl font-bold mt-3 mb-5">
                            برنامه‌ریزی و هماهنگی بازاریابی
                        </h3>

                        <p class="text-gray-600 leading-8">
                            بررسی محصولات ایرانی، شناخت نیازهای بازار هدف،
                            برنامه‌ریزی تماس‌ها، هماهنگی با تولیدکنندگان
                            و مدیریت اطلاعات مشتریان.
                        </p>

                    </div>

                </article>


                <!-- BASRA -->
                <article class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 data-animate="country-card"">

                    <img
                        src="<?php echo esc_url($images . '/telephon-marketing.webp'); ?>"
                        alt="فعالیت تجاری و بازاریابی در دفتر بصره"
                        class="w-full h-72 object-cover"
                        loading="lazy"
                    >

                    <div class="p-8">

                        <span class="text-[#468432] text-sm font-semibold">
                            دفتر بصره
                        </span>

                        <h3 class="text-2xl font-bold mt-3 mb-5">
                            ارتباط با بازار محلی عراق
                        </h3>

                        <p class="text-gray-600 leading-8">
                            ارتباط با فعالان اقتصادی محلی، شناخت شرایط
                            بازار، پیگیری مذاکرات و ایجاد ارتباط نزدیک‌تر
                            با مشتریان و خریداران عراقی.
                        </p>

                    </div>

                </article>

            </div>

        </div>
    </section>


    <!-- SERVICES -->
    <section id="services" class="py-24">

        <div class="container mx-auto px-6">

            <div class="max-w-3xl mb-16">

                <span class="text-[#468432] font-semibold">
                    خدمات بازاریابی تلفنی
                </span>

                <h2 class="text-3xl md:text-4xl font-bold mt-5 mb-6">
                    از اولین تماس تا ایجاد فرصت تجاری
                </h2>

                <p class="text-gray-600 leading-9">
                    خدمات بازاریابی تلفنی زمان ثانی مجموعه‌ای از فعالیت‌های
                    ارتباطی و پیگیری را برای معرفی محصولات و شناسایی
                    فرصت‌های همکاری در بازار عراق پوشش می‌دهد.
                </p>

            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-7">

                <?php foreach ($services as $service) : ?>

                    <article class="group p-8 rounded-2xl border border-gray-100 hover:border-[#468432]/30 hover:shadow-xl transition duration-300 data-animate="service-card"">

                        <span class="text-4xl font-bold text-[#468432]/30 data-animate="process-step"">
                            <?php echo esc_html($service['number']); ?>
                        </span>

                        <h3 class="text-xl font-bold mt-6 mb-4 group-hover:text-[#468432] transition">
                            <?php echo esc_html($service['title']); ?>
                        </h3>

                        <p class="text-gray-600 leading-8">
                            <?php echo esc_html($service['description']); ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            </div>

        </div>
    </section>


    <!-- PROCESS -->
    <section class="bg-[#3D3D3D] py-24 text-white data-section="process" ">

        <div class="container mx-auto px-6">

            <div class="max-w-3xl mx-auto text-center mb-16">

                <span class="text-[#A8D58F] font-semibold">
                    فرآیند همکاری
                </span>

                <h2 class="text-3xl md:text-4xl font-bold mt-5 mb-6">
                    مراحل اجرای بازاریابی تلفنی
                </h2>

                <p class="text-gray-300 leading-9">
                    هر پروژه بازاریابی با شناخت محصول و تعیین مخاطبان
                    آغاز می‌شود و با پیگیری و تحلیل نتایج ادامه پیدا می‌کند.
                </p>

            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-7">

                <?php foreach ($steps as $step) : ?>

                    <article class="relative border-t-2 border-[#468432] pt-7">

                        <span class="text-4xl font-bold text-[#8BC66D]">
                            <?php echo esc_html($step['number']); ?>
                        </span>

                        <h3 class="text-lg font-bold mt-6 mb-4">
                            <?php echo esc_html($step['title']); ?>
                        </h3>

                        <p class="text-gray-300 text-sm leading-8">
                            <?php echo esc_html($step['description']); ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            </div>

        </div>
    </section>


    <!-- CRM AND REPORTING -->
    <section class="py-24">

        <div class="container mx-auto px-6">

            <div class="grid lg:grid-cols-2 gap-14 items-center">

                <div class="order-2 lg:order-1">

                    <span class="text-[#468432] font-semibold">
                        مدیریت ارتباط با مشتریان
                    </span>

                    <h2 class="text-3xl md:text-4xl font-bold leading-relaxed mt-5 mb-7">
                        هر تماس، یک فرصت برای شناخت بهتر بازار
                    </h2>

                    <p class="text-gray-600 leading-9 mb-8">
                        ثبت و دسته‌بندی اطلاعات تماس‌ها به ما کمک می‌کند
                        وضعیت ارتباط با مشتریان، میزان علاقه‌مندی و
                        درخواست‌های آن‌ها را بهتر بررسی کنیم.
                    </p>

                    <ul class="space-y-5">

                        <li class="flex items-start gap-3">
                            <span class="text-[#468432] text-xl">✓</span>
                            <span class="text-gray-600 leading-8">
                                ثبت اطلاعات و سوابق ارتباط با مشتریان
                            </span>
                        </li>

                        <li class="flex items-start gap-3">
                            <span class="text-[#468432] text-xl">✓</span>
                            <span class="text-gray-600 leading-8">
                                دسته‌بندی مشتریان بر اساس نیاز و علاقه‌مندی
                            </span>
                        </li>

                        <li class="flex items-start gap-3">
                            <span class="text-[#468432] text-xl">✓</span>
                            <span class="text-gray-600 leading-8">
                                پیگیری تماس‌ها و مذاکرات انجام‌شده
                            </span>
                        </li>

                        <li class="flex items-start gap-3">
                            <span class="text-[#468432] text-xl">✓</span>
                            <span class="text-gray-600 leading-8">
                                تهیه گزارش از نتایج و فرصت‌های تجاری
                            </span>
                        </li>

                    </ul>

                </div>

                <div class="order-1 lg:order-2">

                    <img
                        src="<?php echo esc_url($images . '/Iran–Iraq Global Call Center Connection.webp'); ?>"
                        alt="مدیریت اطلاعات مشتریان و گزارش‌های بازاریابی"
                        class="w-full h-[430px] object-cover rounded-2xl shadow-xl"
                        loading="lazy"
                    >

                </div>

            </div>

        </div>
    </section>


    <!-- FAQ -->
    <section class="bg-gray-50 py-24">

        <div class="container mx-auto px-6">

            <div class="max-w-3xl mx-auto text-center mb-14">

                <span class="text-[#468432] font-semibold">
                    پرسش‌های متداول
                </span>

                <h2 class="text-3xl md:text-4xl font-bold mt-5">
                    سؤالات شما درباره بازاریابی تلفنی
                </h2>

            </div>

            <div class="max-w-4xl mx-auto space-y-4">

                <?php foreach ($faqs as $index => $faq) : ?>

                    <details class="group bg-white rounded-xl border border-gray-100 p-6">

                        <summary class="cursor-pointer list-none flex items-center justify-between gap-5 font-bold text-lg">

                            <span>
                                <?php echo esc_html($faq['question']); ?>
                            </span>

                            <span class="text-[#468432] text-2xl transition-transform group-open:rotate-45">
                                +
                            </span>

                        </summary>

                        <p class="text-gray-600 leading-9 mt-5">
                            <?php echo esc_html($faq['answer']); ?>
                        </p>

                    </details>

                <?php endforeach; ?>

            </div>

        </div>
    </section>


    <!-- CTA -->
    <section class="relative isolate bg-[#3D3D3D] py-24 text-white">

        <div class="absolute inset-0 -z-10 opacity-15">

            <img
                src="<?php echo esc_url($images . '/Iran–Iraq Global Telecom Collaboration.webp'); ?>"
                alt=""
                class="w-full h-full object-cover"
                loading="lazy"
            >

        </div>

        <div class="container mx-auto px-6 text-center">

            <span class="text-[#A8D58F] font-semibold">
                توسعه بازار عراق با زمان ثانی
            </span>

            <h2 class="text-3xl md:text-5xl font-bold leading-relaxed mt-6 mb-7">
                آماده ارتباط با مشتریان بازار عراق هستید؟
            </h2>

            <p class="text-gray-300 max-w-2xl mx-auto leading-9 mb-10">
                برای بررسی ظرفیت محصولات و دریافت مشاوره درباره
                خدمات بازاریابی تلفنی در عراق با کارشناسان زمان ثانی
                ارتباط برقرار کنید.
            </p>

            <a
                href="<?php echo esc_url($contact_url); ?>"
                class="inline-block bg-[#468432] hover:bg-[#579B40] text-white px-10 py-4 rounded-lg font-bold transition"
            >
                درخواست مشاوره و همکاری
            </a>

        </div>

    </section>

</main>

<?php get_footer(); ?>
