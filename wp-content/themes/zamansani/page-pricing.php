<?php
/**
 * Template Name: Pricing - Basra Showroom 
 *  * Template Post Type: page
 */

get_header();

$packaged_stands = [
    ['name' => 'طبقه اول', 'price' => 92],
    ['name' => 'طبقه دوم', 'price' => 92],
    ['name' => 'طبقه سوم', 'price' => 92],
    ['name' => 'طبقه چهارم', 'price' => 128],
    ['name' => 'طبقه پنجم (تبلیغاتی)', 'price' => 128],
];

$bulk_stands = [
    ['name' => 'استندهای ۱ تا ۱۰', 'price' => 92],
    ['name' => 'استندهای ۱۱ تا ۲۰', 'price' => 128],
    ['name' => 'استندهای ۲۱ تا ۲۵', 'price' => 92],
    ['name' => 'استندهای ۲۶ تا ۳۰', 'price' => 92],
    ['name' => 'استندهای ۳۱ تا ۳۵', 'price' => 128],
];

$building = [
    ['name' => 'طبقه اول', 'price' => 92],
    ['name' => 'طبقه دوم', 'price' => 92],
    ['name' => 'طبقه سوم', 'price' => 92],
    ['name' => 'طبقه چهارم', 'price' => 128],
    ['name' => 'تاج تبلیغاتی', 'price' => 128],
];
$medical_stands = [
    ['name' => 'طبقه اول', 'price' => 92],
    ['name' => 'طبقه دوم', 'price' => 92],
    ['name' => 'طبقه سوم', 'price' => 92],
    ['name' => 'طبقه چهارم', 'price' => 128],
    ['name' => 'تاج تبلیغاتی', 'price' => 128],
];


$booths = [
    ['name' => 'غرفه شماره ۱', 'price' => 3200],
    ['name' => 'غرفه شماره ۲', 'price' => 4000],
    ['name' => 'غرفه شماره ۳', 'price' => 2750],
    ['name' => 'غرفه شماره ۴', 'price' => 3500],
    ['name' => 'غرفه شماره ۵', 'price' => 2750],
    ['name' => 'غرفه شماره ۶', 'price' => 3500],
];

function zs_pricing_table($items) {
    ?>
    <div class="overflow-hidden rounded-2xl border border-gray-100">
        <table class="w-full text-right">
            <thead class="bg-[#468432] text-white">
                <tr>
                    <th class="px-5 py-4 font-bold">عنوان</th>
                    <th class="px-5 py-4 font-bold">قیمت ماهانه</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                <?php foreach ($items as $item) : ?>
                    <tr class="transition hover:bg-green-50">
                        <td class="px-5 py-4 text-gray-700">
                            <?php echo esc_html($item['name']); ?>
                        </td>
                        <td class="px-5 py-4 font-bold text-[#468432]" dir="ltr">
                            $<?php echo number_format($item['price']); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
}
?>

<main id="showroom-pricing" dir="rtl" class="overflow-hidden bg-gray-50 text-[#3D3D3D]">

    <!-- Hero -->
    <section class="relative overflow-hidden bg-[#3D3D3D] py-20 text-white">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute -left-20 -top-20 h-80 w-80 rounded-full border-[40px] border-white">
                
            </div>
            <div class="absolute -bottom-32 -right-20 h-96 w-96 rounded-full border-[50px] border-white"></div>
        </div>

        <div class="container relative mx-auto px-6 text-center">
            <span class="mb-5 inline-block rounded-full bg-[#468432]/20 px-5 py-2 text-sm text-green-300">
                شوروم اختصاصی بصره
            </span>

            <h1 class="mb-6 text-3xl font-extrabold leading-relaxed md:text-5xl">
                تعرفه اجاره استند و غرفه
                <span class="block text-green-400">در شوروم بصره عراق</span>
            </h1>

            <p class="mx-auto max-w-2xl text-base leading-8 text-gray-300 md:text-lg">
                فضایی برای معرفی، نمایش و توسعه فروش محصولات ایرانی در بازار عراق
                با همراهی گروه بازاریابی زمان ثانی.
            </p>
        </div>
    </section>

    <!-- Pricing Sections -->
    <section class="py-16 md:py-24">
        <div class="container mx-auto space-y-16 px-6">

            <!-- Packaged Products -->
            <section>
                <div class="mb-7">
                    <h2 class="text-2xl font-extrabold md:text-3xl">
                        استند محصولات بسته‌بندی
                    </h2>
                    <p class="mt-3 text-gray-500">
                        تعرفه ماهانه طبقات استند محصولات بسته‌بندی
                    </p>
                </div>

                <div class="grid gap-6 lg:grid-cols-[1fr_280px]">
                    <div class="rounded-3xl bg-white p-3 shadow-sm md:p-5">
                        <?php zs_pricing_table($packaged_stands); ?>
                    </div>

                    <div class="flex flex-col justify-center rounded-3xl bg-[#468432] p-7 text-white">
                        <span class="mb-3 text-sm text-green-100">شرایط قرارداد</span>
                        <h3 class="mb-4 text-3xl font-extrabold">۳ ماه</h3>
                        <p class="leading-8 text-green-50">
                            حداقل مدت قرارداد برای استفاده از استند محصولات بسته‌بندی،
                            سه ماه است.
                        </p>
                    </div>
                </div>
            </section>

            <!-- Bulk Products -->
            <section>
                <div class="mb-7">
                    <h2 class="text-2xl font-extrabold md:text-3xl">
                        استند محصولات فله
                    </h2>
                    <p class="mt-3 text-gray-500">
                        تعرفه ماهانه بر اساس محدوده شماره استند
                    </p>
                </div>

                <div class="rounded-3xl bg-white p-3 shadow-sm md:p-5">
                    <?php zs_pricing_table($bulk_stands); ?>
                </div>
            </section>

            <!-- Medical Products -->
            <section>
                <div class="mb-7">
                    <h2 class="text-2xl font-extrabold md:text-3xl">
                        استند محصولات بسته‌بندی پزشکی
                    </h2>
                    <p class="mt-3 text-gray-500">
                        تعرفه ماهانه طبقات و تاج تبلیغاتی
                    </p>
                </div>

                <div class="rounded-3xl bg-white p-3 shadow-sm md:p-5">
                    <?php zs_pricing_table($medical_stands); ?>
                </div>
            </section>

            <!-- Advertising Sign -->
            <section>
                <div class="rounded-3xl border border-green-100 bg-white p-8 shadow-sm md:p-10">
                    <div class="flex flex-col items-center justify-between gap-6 md:flex-row">
                        <div>
                            <span class="mb-3 inline-block rounded-full bg-green-50 px-4 py-2 text-sm text-[#468432]">
                                تبلیغات محیطی
                            </span>
                            <h2 class="text-2xl font-extrabold">
                                تابلو تبلیغات استند
                            </h2>
                            <p class="mt-3 text-gray-500">
                                امکان معرفی برند و محصولات از طریق تابلو تبلیغاتی استند
                            </p>
                        </div>

                        <div class="text-center">
                            <div class="text-4xl font-extrabold text-[#468432]" dir="ltr">
                                $165
                            </div>
                            <p class="mt-2 text-sm text-gray-500">
                                قیمت ماهانه هر طرف استند
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Booths -->
            <section>
                <div class="mb-12">
                    <h2 class="text-2xl font-extrabold md:text-3xl">
                        تعرفه غرفه‌های ؤVIP
                    </h2>
                    <p class="mt-3 text-gray-500">
                        قیمت ماهانه غرفه‌های اختصاصی معرفی محصولات
                    </p>
                </div>

                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <?php foreach ($booths as $booth) : ?>
                        <article class="rounded-3xl border border-gray-100 bg-white p-7 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-green-200 hover:shadow-lg">
                            <div class="mb-6 flex items-center justify-between">
                                <h3 class="text-lg font-bold">
                                    <?php echo esc_html($booth['name']); ?>
                                </h3>
                                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 font-bold text-[#468432]">
                                    <?php echo esc_html(str_replace('غرفه شماره ', '', $booth['name'])); ?>
                                </span>
                            </div>

                            <div class="border-t border-gray-100 pt-5">
                                <p class="mb-2 text-sm text-gray-500">قیمت ماهانه</p>
                                <div class="text-3xl font-extrabold text-[#468432]" dir="ltr">
                                    $<?php echo number_format($booth['price']); ?>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
          
             <!-- Contact CTA -->

<!-- Contact Us -->
<section id="contact-us" class="relative overflow-hidden rounded-3xl bg-[#3D3D3D] px-6 py-14 text-white md:px-12 md:py-16">

    <div class="absolute -left-20 -top-20 h-64 w-64 rounded-full border-[35px] border-white/5"></div>
    <div class="absolute -bottom-24 -right-20 h-72 w-72 rounded-full border-[35px] border-[#468432]/20"></div>

    <div class="relative grid gap-12 lg:grid-cols-2">

        <!-- Contact Information -->
        <div>
            <span class="mb-4 inline-block rounded-full bg-[#468432]/20 px-4 py-2 text-sm text-green-300">
                ارتباط با گروه زمان ثانی
            </span>

            <h2 class="mb-5 text-3xl font-extrabold leading-relaxed md:text-4xl">
                برای حضور در بازار عراق
                <span class="block text-green-400">با ما در تماس باشید</span>
            </h2>

            <p class="mb-8 max-w-lg leading-9 text-gray-300">
                برای رزرو استند، انتخاب غرفه و دریافت مشاوره درباره معرفی محصولات
                در شوروم بصره، کارشناسان ما آماده پاسخگویی به شما هستند.
            </p>

            <div class="space-y-5">

                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#468432]">
                        <span class="text-xl">📍</span>
                    </div>
                    <div>
                        <p class="font-bold">دفتر شوروم بصره</p>
                        <p class="mt-1 text-sm text-gray-300">بصره، عراق</p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#468432]">
                        <span class="text-xl">☎</span>
                    </div>
                    <div>
                        <p class="font-bold">تماس با کارشناسان</p>
                        <p class="mt-1 text-sm text-gray-300">برای دریافت شماره تماس و هماهنگی</p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#468432]">
                        <span class="text-xl">✉</span>
                    </div>
                    <div>
                        <p class="font-bold">درخواست مشاوره</p>
                        <p class="mt-1 text-sm text-gray-300">از طریق فرم ارتباط با ما</p>
                    </div>
                </div>

            </div>
        </div>

        <!-- Contact Form Link -->
        <div class="flex flex-col justify-center rounded-3xl bg-white p-7 text-[#3D3D3D] md:p-9">

            <h3 class="mb-3 text-2xl font-extrabold">
                درخواست مشاوره و رزرو
            </h3>

            <p class="mb-7 leading-8 text-gray-500">
                برای بررسی شرایط حضور محصولات خود در شوروم بصره،
                درخواستتان را برای ما ارسال کنید.
            </p>

            <a href="<?php echo esc_url(home_url('/contact/')); ?>"
               class="flex w-full items-center justify-center rounded-xl bg-[#468432] px-6 py-4 font-bold text-white transition hover:bg-green-700">
                ورود به صفحه تماس با ما
            </a>

            <p class="mt-5 text-center text-xs text-gray-400">
                کارشناسان گروه بازاریابی زمان ثانی پاسخگوی شما هستند.
            </p>

        </div>

    </div>
</section>

        

        </div>
    </section>
</main>

<?php get_footer(); ?>
