<?php
/**
 * ZamanSani - Basra Showroom Gallery
 */

$gallery_images = [
    [
        'image'       => '1.webp',
        'title'       => 'محیط داخلی',
        'description' => '',
    ],
    [
        'image'       => '2.webp',
        'title'       => 'فضای داخلی شوروم',
        'description' => 'محیط اختصاصی معرفی و نمایش محصولات ایرانی در بازار عراق',
    ],
    [
        'image'       => '3.webp',
        'title'       => 'ورودی شوروم بصره',
        'description' => 'محل ارائه، معرفی و بررسی محصولات برندهای ایرانی',
    ],
    [
        'image'       => '4.webp',
        'title'       => 'فضای داخلی شوروم',
        'description' => 'محیط اختصاصی شوروم',
    ],
    [
        'image'       => '6.webp',
        'title'       => 'فضای داخلی شوروم',
        'description' => 'محیط اختصاصی شوروم',
    ],
    [
        'image'       => '7.webp',
        'title'       => 'فضای داخلی شوروم',
        'description' => 'محیط اختصاصی شوروم',
    ],
    [
        'image'       => '8.webp',
        'title'       => 'فضای بیرونی شوروم',
        'description' => 'محیط اختصاصی شوروم',
    ],
    [
        'image'       => '9.webp',
        'title'       => 'فضای بیرونی شوروم',
        'description' => 'محیط اختصاصی شوروم',
    ],
     [
        'image'       => '10.webp',
        'title'       => 'فضای VIP',
        'description' => '',
    ],
];

$gallery_base_url = get_template_directory_uri()
    . '/assets/images/showroomslider/';
?>

<section
    id="zs-showroom-gallery"
    dir="rtl"
    class="w-full bg-white py-16 md:py-24"
>
    <div class="mx-auto max-w-7xl px-5">

        <!-- Header -->
        <div class="mb-10 text-center">

            <span class="mb-4 inline-block rounded-full bg-[#468432]/10 px-5 py-2 text-sm font-bold text-[#468432]">
                شوروم اختصاصی بصره
            </span>

            <h2 class="mb-4 text-2xl font-black text-[#3D3D3D] md:text-4xl">
                فضای نمایش محصولات ایرانی در عراق
            </h2>

            <p class="mx-auto max-w-2xl text-sm leading-8 text-gray-500 md:text-base">
                نگاهی به فضای شوروم زمان ثانی و فرصت حضور برندهای ایرانی در بازار بصره
            </p>

        </div>

        <!-- Slider -->
        <div class="relative">

            <div
                id="zs-gallery-stage"
                class="relative h-[260px] w-full overflow-hidden rounded-2xl bg-gray-100 shadow-xl sm:h-[380px] md:h-[480px] lg:h-[560px]"
            >

                <?php foreach ($gallery_images as $index => $item) : ?>

                    <div
                        class="zs-gallery-slide absolute inset-0 transition-opacity duration-700 ease-in-out <?php echo $index === 0 ? 'opacity-100' : 'pointer-events-none opacity-0'; ?>"
                        data-index="<?php echo esc_attr($index); ?>"
                        aria-hidden="<?php echo $index === 0 ? 'false' : 'true'; ?>"
                    >

                        <img
                            src="<?php echo esc_url($gallery_base_url . $item['image']); ?>"
                            alt="<?php echo esc_attr($item['title']); ?>"
                            class="zs-gallery-image block h-full w-full object-cover"
                            loading="<?php echo $index === 0 ? 'eager' : 'lazy'; ?>"
                        >

                        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/10 to-transparent"></div>

                        <div class="absolute bottom-0 right-0 z-10 w-full p-6 text-white md:p-12">

                            <h3 class="zs-gallery-title mb-3 text-xl font-black md:text-3xl">
                                <?php echo esc_html($item['title']); ?>
                            </h3>

                            <p class="zs-gallery-description max-w-2xl text-sm leading-8 text-white/90 md:text-base">
                                <?php echo esc_html($item['description']); ?>
                            </p>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

            <!-- Previous -->
            <button
                type="button"
                id="zs-gallery-prev"
                aria-label="تصویر قبلی"
                class="absolute right-3 top-1/2 z-20 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl text-[#468432] shadow-lg transition hover:bg-[#468432] hover:text-white md:right-6"
            >
                &#10094;
            </button>

            <!-- Next -->
            <button
                type="button"
                id="zs-gallery-next"
                aria-label="تصویر بعدی"
                class="absolute left-3 top-1/2 z-20 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl text-[#468432] shadow-lg transition hover:bg-[#468432] hover:text-white md:left-6"
            >
                &#10095;
            </button>

            <!-- Counter -->
            <div class="absolute left-5 top-5 z-20 rounded-full bg-black/50 px-4 py-2 text-sm font-bold text-white backdrop-blur">
                <span id="zs-gallery-current">01</span>
                <span class="mx-1">/</span>
                <span id="zs-gallery-total"><?php echo count($gallery_images); ?></span>
            </div>

            <!-- Dots -->
            <div
                id="zs-gallery-dots"
                class="mt-6 flex items-center justify-center gap-3"
            >
                <?php foreach ($gallery_images as $index => $item) : ?>
                    <button
                        type="button"
                        class="zs-gallery-dot h-2.5 rounded-full transition-all duration-300 <?php echo $index === 0 ? 'w-8 bg-[#468432]' : 'w-2.5 bg-gray-300'; ?>"
                        data-index="<?php echo esc_attr($index); ?>"
                        aria-label="<?php echo esc_attr('نمایش تصویر ' . ($index + 1)); ?>"
                        aria-current="<?php echo $index === 0 ? 'true' : 'false'; ?>"
                    ></button>
                <?php endforeach; ?>
            </div>

        </div>

    </div>
</section>
