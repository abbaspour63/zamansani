<section id="packaged-stand" dir="rtl" class="max-w-6xl mx-auto px-4 py-12">

    <h2 class="text-2xl md:text-3xl font-bold text-center mb-8">
        تعرفه استند محصولات بسته‌بندی
    </h2>

    <div class="relative max-w-[458px] mx-auto">

        <img
            src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/stand-packaged-pricing.jpg'); ?>"
            alt="تعرفه استند محصولات بسته‌بندی زمان ثانی"
            class="block w-full h-auto rounded-xl">

        <!-- نقاط قابل کلیک روی استند -->
        >
        <?php

        $levels = [
            [
                'name' => 'تاج تبلیغات',
                'price' => 128,
                'top' => 15,
                'height' => 10
            ],
            [
                'name' => 'طبقه ششم',
                'price' => 128,
                'top' => 25,
                'height' => 12
            ],
            [
                'name' => 'طبقه پنجم',
                'price' => 128,
                'top' => 37,
                'height' => 12
            ],
            [
                'name' => 'طبقه چهارم',
                'price' => 128,
                'top' => 49,
                'height' => 12
            ],
            [
                'name' => 'طبقه سوم',
                'price' => 92,
                'top' => 61,
                'height' => 11
            ],
            [
                'name' => 'طبقه دوم',
                'price' => 92,
                'top' => 72,
                'height' => 11
            ],
            [
                'name' => 'طبقه اول',
                'price' => 92,
                'top' => 83,
                'height' => 11
            ],
        ];

        ?>

        <?php foreach ($levels as $level) : ?>

            <button
                type="button"
                class="stand-level absolute left-[9.5%] w-[50%]
       border-2 border-transparent bg-transparent
       hover:border-green-500 hover:bg-green-500/20
       transition cursor-pointer
                style=" top: <?php echo esc_attr($level['top']); ?>%;
                height: <?php echo esc_attr($level['height']); ?>%;"
                data-name="<?php echo esc_attr($level['name']); ?>"
                data-price="<?php echo esc_attr($level['price']); ?>"
                aria-label="<?php echo esc_attr('مشاهده تعرفه ' . $level['name']); ?>">
                <span class="sr-only">
                    <?php echo esc_html($level['name']); ?>
                </span>
            </button>

        <?php endforeach; ?>

    </div>

    <!-- پنجره نمایش تعرفه -->

    <div id="stand-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center
                bg-black/60 p-4">

        <div class="bg-white rounded-2xl p-6 w-full max-w-md shadow-2xl">

            <button id="stand-close"
                type="button"
                class="text-gray-500 text-2xl mb-4"
                aria-label="بستن پنجره">
                &times;
            </button>

            <h3 id="stand-title"
                class="text-xl font-bold text-[#468432] mb-5">
            </h3>

            <p class="text-gray-500 mb-2">تعرفه ماهانه:</p>

            <p class="text-3xl font-bold text-[#468432] mb-5">
                $<span id="stand-price"></span>
            </p>

            <div class="border-t pt-4 space-y-3">

                <div class="flex justify-between">
                    <span>مدت قرارداد</span>
                    <strong>۳ ماه</strong>
                </div>

                <div class="flex justify-between">
                    <span>مبلغ کل قرارداد</span>
                    <strong>
                        $<span id="stand-total"></span>
                    </strong>
                </div>

            </div>

            <p class="mt-5 text-center text-sm text-gray-500">
                گروه بازاریابی زمان ثانی
            </p>

        </div>
    </div>

</section>