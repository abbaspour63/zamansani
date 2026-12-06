<?php
/**
 * Template Name: Market Research Iraq
 * Template Post Type: page
 */

get_header();

$theme_uri = get_template_directory_uri();
$images = $theme_uri . '/assets/images/reasearch';
?>

<main id="market-research-iraq" dir="rtl"
      class="overflow-hidden bg-white text-[#3D3D3D]">

    <!-- HERO -->
    <section class="relative overflow-hidden bg-[#263D2B] text-black">
        <div class="absolute inset-0 opacity-20">
            <div class="absolute -left-20 -top-20 h-80 w-80 rounded-full bg-[#468432] blur-5xl"></div>
            <div class="absolute -bottom-20 right-1/3 h-72 w-72 rounded-full bg-green-500 blur-3xl"></div>
        </div>

        <div class="container relative mx-auto grid items-center gap-12 px-6 py-24 lg:grid-cols-2 lg:py-32">

            <div class="max-w-2xl">
                <span class="mb-6 inline-block rounded-full border border-green-300/30 bg-green-500/10 px-5 py-2 text-sm text-green-200">
                    تحقیقات بازار و توسعه کسب‌وکار در عراق
                </span>

                <h1 class="mb-7 text-3xl font-bold leading-relaxed md:text-5xl">
                    بازار عراق را بشناسید،
                    <span class="text-[#8FC878]">هوشمندانه وارد شوید</span>
                </h1>

                <p class="mb-9 text-base leading-9 text-black-200 md:text-lg">
                    پیش از ورود محصولات ایرانی به بازار عراق،
                    شناخت مشتریان، بررسی رقبا، تحلیل قیمت‌ها و
                    شناسایی فرصت‌های تجاری مسیر موفقیت شما را روشن می‌کند.
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="<?php echo esc_url(home_url('/contact/')); ?>"
                       class="rounded-xl bg-[#468432] px-8 py-4 font-bold text-white transition hover:bg-[#356A26]">
                        درخواست مشاوره
                    </a>

                    <a href="#research-services"
                       class="rounded-xl border border-red/40 px-8 py-4 transition hover:bg-green/10">
                        مشاهده خدمات
                    </a>
                </div>
            </div>

            <div class="relative">
                <img
                    src="<?php echo esc_url($images . '/research-marketing.webp'); ?>"
                    alt="تحقیقات بازار و تحلیل فرصت‌های تجاری عراق"
                    class="w-full rounded-3xl object-cover shadow-2xl"
                    loading="eager"
                >
            </div>

        </div>
    </section>

    <!-- INTRODUCTION -->
    <section class="py-24">
        <div class="container mx-auto grid items-center gap-14 px-6 lg:grid-cols-2">

            <div>
                <span class="mb-4 block font-semibold text-[#468432]">
                    شناخت فرصت‌های تجاری
                </span>

                <h2 class="mb-7 text-3xl font-bold leading-relaxed">
                    چرا تحقیقات بازار عراق اهمیت دارد؟
                </h2>

                <p class="mb-5 leading-9 text-gray-600">
                    ورود موفق به بازار عراق تنها به صادرات محصول محدود نمی‌شود.
                    شناخت رفتار مصرف‌کننده، قدرت خرید، ساختار توزیع و شرایط
                    رقابت در این بازار نقش تعیین‌کننده‌ای در تصمیم‌گیری تجاری دارد.
                </p>

                <p class="leading-9 text-gray-600">
                    گروه بازاریابی زمان ثانی با بررسی میدانی و تحلیل اطلاعات بازار،
                    به کسب‌وکارهای ایرانی کمک می‌کند فرصت‌های واقعی فروش محصولات
                    خود را در شهرهای مختلف عراق شناسایی کنند.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="rounded-2xl bg-green-50 p-7">
                    <span class="mb-4 block text-3xl">📊</span>
                    <h3 class="mb-3 font-bold">تحلیل بازار</h3>
                    <p class="text-sm leading-7 text-gray-600">
                        بررسی اندازه بازار و ظرفیت تقاضا
                    </p>
                </div>

                <div class="mt-8 rounded-2xl bg-gray-100 p-7">
                    <span class="mb-4 block text-3xl">🎯</span>
                    <h3 class="mb-3 font-bold">شناخت مشتری</h3>
                    <p class="text-sm leading-7 text-gray-600">
                        شناسایی مشتریان و نیازهای مصرف‌کنندگان
                    </p>
                </div>

                <div class="rounded-2xl bg-gray-100 p-7">
                    <span class="mb-4 block text-3xl">🔎</span>
                    <h3 class="mb-3 font-bold">تحلیل رقبا</h3>
                    <p class="text-sm leading-7 text-gray-600">
                        بررسی رقبا و محصولات جایگزین
                    </p>
                </div>

                <div class="mt-8 rounded-2xl bg-green-50 p-7">
                    <span class="mb-4 block text-3xl">📈</span>
                    <h3 class="mb-3 font-bold">فرصت فروش</h3>
                    <p class="text-sm leading-7 text-gray-600">
                        شناسایی ظرفیت‌های توسعه بازار
                    </p>
                </div>
            </div>

        </div>
    </section>

    <!-- SERVICES -->
    <section id="research-services" class="bg-gray-50 py-24">
        <div class="container mx-auto px-6">

            <div class="mx-auto mb-16 max-w-3xl text-center">
                <span class="mb-4 block font-semibold text-[#468432]">
                    خدمات تخصصی ما
                </span>

                <h2 class="mb-6 text-3xl font-bold">
                    خدمات تحقیقات بازار در عراق
                </h2>

                <p class="leading-8 text-gray-600">
                    از شناخت بازار هدف تا تحلیل رقبا و شناسایی مسیرهای فروش،
                    اطلاعات موردنیاز برای تصمیم‌گیری تجاری را فراهم می‌کنیم.
                </p>
            </div>

            <div class="grid gap-7 md:grid-cols-2 lg:grid-cols-3">

                <?php
                $services = [
                    [
                        'icon' => '📊',
                        'title' => 'بررسی و تحلیل بازار',
                        'description' => 'بررسی ظرفیت بازار، میزان تقاضا و فرصت‌های تجاری محصولات ایرانی.'
                    ],
                    [
                        'icon' => '🏢',
                        'title' => 'شناسایی و تحلیل رقبا',
                        'description' => 'بررسی برندهای فعال، محصولات رقیب، مزیت‌ها و جایگاه رقابتی.'
                    ],
                    [
                        'icon' => '💰',
                        'title' => 'تحلیل قیمت و قدرت خرید',
                        'description' => 'بررسی قیمت محصولات مشابه و شناخت توان خرید مشتریان هدف.'
                    ],
                    [
                        'icon' => '👥',
                        'title' => 'شناخت مشتریان هدف',
                        'description' => 'شناسایی گروه‌های مصرف‌کننده و نیازهای بازار در عراق.'
                    ],
                    [
                        'icon' => '🚚',
                        'title' => 'بررسی شبکه توزیع',
                        'description' => 'شناسایی عمده‌فروشان، فروشگاه‌ها، نمایندگان و مسیرهای عرضه محصول.'
                    ],
                    [
                        'icon' => '📍',
                        'title' => 'تحقیقات میدانی در بصره',
                        'description' => 'جمع‌آوری اطلاعات میدانی و بررسی شرایط واقعی بازار در بصره.'
                    ],
                ];
                ?>

                <?php foreach ($services as $service) : ?>
                    <article class="group rounded-2xl border border-gray-100 bg-white p-8 shadow-sm transition duration-300 hover:-translate-y-2 hover:shadow-xl">

                        <div class="mb-6 flex h-16 w-16 items-center justify-center rounded-2xl bg-green-50 text-3xl transition group-hover:bg-[#468432]">
                            <?php echo esc_html($service['icon']); ?>
                        </div>

                        <h3 class="mb-4 text-xl font-bold">
                            <?php echo esc_html($service['title']); ?>
                        </h3>

                        <p class="leading-8 text-gray-600">
                            <?php echo esc_html($service['description']); ?>
                        </p>

                    </article>
                <?php endforeach; ?>

            </div>
        </div>
    </section>

    <!-- PROCESS -->
  

    <!-- DELIVERABLES -->
  

 

    <!-- CTA -->
    <section class="px-6 pb-20">
        <div class="container mx-auto rounded-3xl bg-green-50 px-8 py-16 text-center">

            <h2 class="mb-6 text-3xl font-bold">
                پیش از ورود به بازار عراق، آن را بشناسید
            </h2>

            <p class="mx-auto mb-8 max-w-2xl leading-8 text-gray-600">
                برای بررسی ظرفیت بازار محصول خود و طراحی مسیر توسعه
                کسب‌وکار در عراق با گروه بازاریابی زمان ثانی در ارتباط باشید.
            </p>

            <a href="<?php echo esc_url(home_url('/contact/')); ?>"
               class="inline-block rounded-xl bg-[#468432] px-9 py-4 font-bold text-white transition hover:bg-[#356A26]">
                درخواست مشاوره تخصصی
            </a>

        </div>
    </section>

</main>

<?php get_footer(); ?>
