<?php
/**
 * Template Name: Pricing - Basra Showroom
 * Template Post Type: page
 */

$js_file  = get_stylesheet_directory() . '/assets/js/pricing-basra-showroom.js';
wp_enqueue_script(
    'zs-pricing-basra',
    get_stylesheet_directory_uri() . '/assets/js/pricing-basra-showroom.js',
    [],
    file_exists($js_file) ? filemtime($js_file) : '1.0',
    true
);

$packaged_stands = [
    ['name' => 'طبقه اول', 'price' => 92],
    ['name' => 'طبقه دوم', 'price' => 92],
    ['name' => 'طبقه سوم', 'price' => 92],
    ['name' => 'طبقه چهارم', 'price' => 128],
    ['name' => 'طبقه پنجم', 'price' => 128],
    ['name' => 'طبقه ششم', 'price' => 128],
    ['name' => 'تاج تبلیغات', 'price' => 128],
];

$bulk_stands = [
    ['name' => 'استندهای ۱ تا ۱۰', 'price' => 92],
    ['name' => 'استندهای ۱۱ تا ۲۰', 'price' => 128],
    ['name' => 'استندهای ۲۱ تا ۲۵', 'price' => 92],
    ['name' => 'استندهای ۲۶ تا ۳۰', 'price' => 92],
    ['name' => 'استندهای ۳۱ تا ۳۵', 'price' => 92],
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

$render_table = static function ($items) {
    ?>
    <div class="overflow-hidden rounded-2xl border border-gray-100">
        <table class="w-full text-right">
            <thead class="bg-[#468432] text-white">
                <tr>
                    <th class="px-5 py-4">عنوان</th>
                    <th class="px-5 py-4">قیمت ماهانه</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                <?php foreach ($items as $item) : ?>
                    <tr class="hover:bg-green-50">
                        <td class="px-5 py-4">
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
};

get_header();
?>

<main id="zs-pricing" dir="rtl" class="overflow-hidden bg-gray-50 text-[#3D3D3D]">

    <!-- HERO -->
    <section class="bg-[#3D3D3D] py-20 text-center text-white">
        <div class="container mx-auto px-6">
            <span class="inline-block rounded-full bg-[#468432]/30 px-5 py-2 text-green-300">
                شوروم اختصاصی بصره
            </span>

            <h1 class="mt-6 text-3xl font-extrabold leading-relaxed md:text-5xl">
                تعرفه اجاره استند و غرفه
                <span class="block text-green-400">در شوروم بصره عراق</span>
            </h1>

            <p class="mx-auto mt-5 max-w-2xl leading-9 text-gray-300">
                فضایی برای معرفی، نمایش و توسعه فروش محصولات ایرانی
                در بازار عراق با همراهی گروه بازاریابی زمان ثانی.
            </p>
        </div>
    </section>

    <!-- INTERACTIVE STAND -->
    <section id="zs-interactive-stand" class="py-16 md:py-24">
        <div class="container mx-auto px-5">

            <div class="mb-12 text-center">
                <span class="text-sm font-bold text-[#468432]">
                    انتخاب هوشمندانه فضای نمایش
                </span>

                <h2 class="mt-3 text-2xl font-extrabold md:text-4xl">
                    استند محصولات بسته‌بندی
                </h2>

                <p class="mt-4 text-gray-500">
                    برای مشاهده قیمت و انتخاب هر قسمت، روی آن کلیک کن.
                </p>
            </div>

            <div class="grid items-center gap-12 lg:grid-cols-2">

                <!-- 3D STAND -->
                <div class="zs-stand-stage">

                    <div class="zs-stand">
                        <div class="zs-stand-back"></div>

                        <div class="zs-stand-header">
                            <span>Zamansani</span>
                            <small>تبلیغات و معرفی محصولات</small>
                        </div>

                        <button
                            type="button"
                            class="zs-level zs-crown"
                            data-name="تاج تبلیغات"
                            data-price="128"
                            aria-pressed="false">
                            <span>تاج تبلیغات</span>
                            <small>$128</small>
                        </button>

                        <?php
                        $levels = [
                            ['name' => 'طبقه ششم', 'price' => 128],
                            ['name' => 'طبقه پنجم', 'price' => 128],
                            ['name' => 'طبقه چهارم', 'price' => 128],
                            ['name' => 'طبقه سوم', 'price' => 92],
                            ['name' => 'طبقه دوم', 'price' => 92],
                            ['name' => 'طبقه اول', 'price' => 92],
                        ];

                        foreach ($levels as $level) :
                        ?>
                            <button
                                type="button"
                                class="zs-level"
                                data-name="<?php echo esc_attr($level['name']); ?>"
                                data-price="<?php echo esc_attr($level['price']); ?>"
                                aria-pressed="false">

                                <span><?php echo esc_html($level['name']); ?></span>
                                <small>
                                    $<?php echo number_format($level['price']); ?>
                                </small>
                            </button>
                        <?php endforeach; ?>

                        <div class="zs-stand-base"></div>
                    </div>

                    <p class="mt-10 text-center text-sm text-gray-400">
                        
                    </p>

                </div>

                <!-- PRICE PANEL -->
                <div class="rounded-3xl border border-gray-100 bg-white p-6 shadow-sm md:p-8">

                    <h3 class="text-xl font-extrabold text-[#468432]">
                        طبقات انتخاب‌شده
                    </h3>

                    <p class="mt-2 text-sm text-gray-400">
                        می‌توانی چند طبقه را هم‌زمان انتخاب کنی.
                    </p>

                    <div
                        id="zs-selected-levels"
                        class="mt-6 min-h-24 space-y-3"
                        aria-live="polite">

                        <p class="rounded-xl bg-gray-50 p-4 text-sm text-gray-500">
                            هنوز طبقه‌ای انتخاب نشده است.
                        </p>

                    </div>

                    <div class="mt-6 space-y-4 border-t pt-6">

                        <div class="flex justify-between">
                            <span class="text-gray-500">مجموع ماهانه</span>
                            <strong class="text-lg" dir="ltr">
                                $<span id="zs-monthly-total">0</span>
                            </strong>
                        </div>

                        <div class="flex justify-between text-lg font-extrabold text-[#468432]">
                            <span>قرارداد سه‌ماهه</span>
                            <strong dir="ltr">
                                $<span id="zs-contract-total">0</span>
                            </strong>
                        </div>

                    </div>

                    <button
                        type="button"
                        id="zs-clear-selection"
                        class="mt-7 w-full rounded-xl border border-red-200 bg-white px-5 py-4 font-bold text-red-600 transition hover:bg-red-50">
                        حذف همه انتخاب‌ها
                    </button>

                </div>

            </div>

            <div class="mt-16 grid gap-6 lg:grid-cols-2">

                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <h3 class="mb-5 text-xl font-extrabold">
                        تعرفه استند محصولات بسته‌بندی
                    </h3>
                    <?php $render_table($packaged_stands); ?>
                </div>

                <div class="flex flex-col justify-center rounded-3xl bg-[#468432] p-8 text-white">
                    <span class="text-green-100">شرایط قرارداد</span>
                    <h3 class="mt-4 text-4xl font-extrabold">۳ ماه</h3>
                    <p class="mt-4 leading-9 text-green-50">
                        حداقل مدت قرارداد برای استفاده از استند محصولات بسته‌بندی
                        سه ماه است.
                    </p>
                </div>

            </div>

        </div>
    </section>

    <!-- BULK -->
    <section class="container mx-auto px-5 py-12">
        <h2 class="mb-7 text-2xl font-extrabold">
            استند محصولات فله
        </h2>
        <?php $render_table($bulk_stands); ?>
    </section>

    <!-- MEDICAL -->
    <section class="container mx-auto px-5 py-12">
        <h2 class="mb-7 text-2xl font-extrabold">
            استند محصولات بسته‌بندی پزشکی
        </h2>
        <?php $render_table($medical_stands); ?>
    </section>

    <!-- ADVERTISING -->
    <section class="container mx-auto px-5 py-12">
        <div class="flex flex-col items-center justify-between gap-6 rounded-3xl bg-white p-8 shadow-sm md:flex-row">
            <div>
                <h2 class="text-2xl font-extrabold">تابلو تبلیغات استند</h2>
                <p class="mt-3 text-gray-500">
                    امکان معرفی برند از طریق تابلو تبلیغاتی
                </p>
            </div>

            <div class="text-center">
                <strong class="text-4xl text-[#468432]" dir="ltr">$165</strong>
                <p class="mt-2 text-sm text-gray-500">قیمت ماهانه هر طرف</p>
            </div>
        </div>
    </section>

    <!-- BOOTHS -->
    <section class="container mx-auto px-5 py-12">
        <h2 class="mb-8 text-2xl font-extrabold">
            تعرفه غرفه‌های VIP
        </h2>

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($booths as $booth) : ?>
                <article class="rounded-3xl bg-white p-7 shadow-sm">
                    <h3 class="font-bold">
                        <?php echo esc_html($booth['name']); ?>
                    </h3>

                    <div class="mt-6 border-t pt-5">
                        <p class="text-sm text-gray-500">قیمت ماهانه</p>
                        <strong class="mt-2 block text-3xl text-[#468432]" dir="ltr">
                            $<?php echo number_format($booth['price']); ?>
                        </strong>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- CONTACT -->
    <section class="container mx-auto px-5 py-16">
        <div class="rounded-3xl bg-[#3D3D3D] p-8 text-white md:p-12">
            <div class="grid items-center gap-8 md:grid-cols-2">
                <div>
                    <span class="text-green-400">گروه بازاریابی زمان ثانی</span>
                    <h2 class="mt-4 text-3xl font-extrabold leading-relaxed">
                        برای حضور در بازار عراق با ما در تماس باشید
                    </h2>
                    <p class="mt-5 leading-9 text-gray-300">
                        برای رزرو استند، انتخاب غرفه و دریافت مشاوره،
                        کارشناسان ما آماده پاسخگویی هستند.
                    </p>
                </div>

                <div class="rounded-2xl bg-white p-7 text-center text-[#3D3D3D]">
                    <h3 class="text-xl font-extrabold">
                        درخواست مشاوره و رزرو
                    </h3>

                    <p class="mt-4 text-sm leading-8 text-gray-500">
                        درخواست خود را برای بررسی شرایط حضور محصولات در شوروم ارسال کنید.
                    </p>

                    <a
                        href="<?php echo esc_url(home_url('/contact/')); ?>"
                        class="mt-6 block rounded-xl bg-[#468432] px-6 py-4 font-bold text-white hover:bg-green-700">
                        تماس با ما
                    </a>
                </div>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>
