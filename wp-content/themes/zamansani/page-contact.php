<?php

/**
 * Template Name: Contact Us - ZamanSani
 * Template Post Type: page
 */
get_header();
?>

<main id="contact-page" dir="rtl" class="overflow-hidden bg-gray-50 text-[#3D3D3D]">

    <!-- Hero -->
    <section class="bg-[#3D3D3D] py-20 text-center text-white">
        <div class="container mx-auto px-6">
            <span class="mb-4 inline-block rounded-full bg-[#468432]/20 px-5 py-2 text-sm text-green-300">
                ارتباط با ما
            </span>
            <h1 class="mb-5 text-3xl font-extrabold md:text-5xl">
                با گروه بازاریابی زمان ثانی در ارتباط باشید
            </h1>
            <p class="mx-auto max-w-2xl leading-9 text-gray-300">
                ما در ایران و عراق همراه شما هستیم تا مسیر ورود و توسعه محصولاتتان
                در بازار عراق را هموار کنیم.
            </p>
        </div>
    </section>

    <!-- Office Cards -->
    <section class="py-16">
        <div class="container mx-auto px-6">
            <div class="mb-10 text-center">
                <h2 class="text-2xl font-extrabold md:text-3xl">دفاتر ما</h2>
                <p class="mt-3 text-gray-500">در دو شهر شیراز و بصره همراه شما هستیم</p>
            </div>

            <div class="grid gap-6 md:grid-cols-2">

                <article class="rounded-3xl border border-gray-100 bg-white p-8 shadow-sm">
                    <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-green-50 text-2xl">
                        🇮🇷
                    </div>

                    <h3 class="text-xl font-extrabold">دفتر مرکزی ایران – شیراز</h3>

                    <p class="mt-4 leading-9 text-gray-600">
                        شیراز، خیابان هفت‌تیر، حدفاصل خیابان هدایت و معدل،
                        ساختمان آق‌بانو، طبقه اول، واحد ۲
                    </p>

                    <span class="mt-5 inline-block rounded-full bg-green-50 px-4 py-2 text-sm text-[#468432]">
                        دفتر مرکزی
                    </span>
                    <a href="tel:09177242498"
                        dir="rtl"
                        class="mt-5 inline-flex items-center gap-2 rounded-full bg-green-50 px-4 py-2 text-sm text-[#468432] transition hover:bg-green-100">

                        <i class="fas fa-phone-alt" aria-hidden="true"></i>

                        <span>شماره تماس: 09177242498</span>

                    </a>
                </article>

                <article class="rounded-3xl border border-gray-100 bg-white p-8 shadow-sm">
                    <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-green-50 text-2xl">
                        🇮🇶
                    </div>

                    <h3 class="text-xl font-extrabold">شوروم بصره – عراق</h3>

                    <p class="mt-4 leading-9 text-gray-600">
                        عراق، بصره، خیابان وفود، بعد از خیابان جزائر
                    </p>

                    <span class="mt-5 inline-block rounded-full bg-green-50 px-4 py-2 text-sm text-[#468432]">
                        شوروم بصره
                    </span>
                </article>

            </div>
        </div>
    </section>


    <!-- Interactive Maps -->

    <!-- Interactive Maps -->
    <section id="contact-maps" dir="rtl" class="bg-white py-16 md:py-24">

        <div class="container mx-auto px-6">

            <div class="mb-12 text-center">

                <span class="mb-4 inline-block rounded-full bg-[#468432]/10 px-5 py-2 text-sm text-[#468432]">
                    موقعیت مکانی
                </span>

                <h2 class="text-2xl font-extrabold md:text-3xl">
                    ما را روی نقشه پیدا کنید
                </h2>

                <p class="mt-4 text-gray-500">
                    برای مراجعه حضوری می‌توانید موقعیت دفاتر ما را روی نقشه مشاهده کنید.
                </p>

            </div>

            <div class="grid gap-8 md:grid-cols-2">

                <!-- Shiraz Map -->
                <article class="overflow-hidden rounded-3xl border border-gray-100 bg-white shadow-sm">

                    <div class="p-6">

                        <h3 class="text-xl font-extrabold">
                            دفتر مرکزی شیراز
                        </h3>

                        <p class="mt-2 text-sm leading-7 text-gray-500">
                            خیابان هفت‌تیر، ساختمان آق‌بانو، طبقه اول، واحد ۲
                        </p>

                    </div>

                    <div
                        id="zs-map-shiraz"
                        class="zs-map w-full bg-gray-100"
                        data-lat="29.5918"
                        data-lng="52.5837"
                        data-title="دفتر مرکزی زمان ثانی - شیراز">
                    </div>

                </article>

                <!-- Basra Map -->
                <article class="overflow-hidden rounded-3xl border border-gray-100 bg-white shadow-sm">

                    <div class="p-6">

                        <h3 class="text-xl font-extrabold">
                            شوروم بصره
                        </h3>

                        <p class="mt-2 text-sm leading-7 text-gray-500">
                            خیابان وفود، بعد از خیابان جزائر، بصره، عراق
                        </p>

                    </div>

                    <div
                        id="zs-map-basra"
                        class="zs-map w-full bg-gray-100"
                        data-lat="30.5085"
                        data-lng="47.7804"
                        data-title="شوروم زمان ثانی - بصره">
                    </div>

                </article>

            </div>

        </div>

    </section>


    <!-- Contact CTA -->

</main>



<?php get_footer(); ?>