<?php

/**
 * Template Name: Contact Us - Zaman Sani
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
                        شوروم و نمایشگاه محصولات
                    </span>
                </article>

            </div>
        </div>
    </section>

    <!-- Interactive Map -->
  <section class="py-20 bg-gray-50">
    <div class="container mx-auto px-6">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">

            <!-- نقشه شیراز -->
            <div class="bg-white rounded-3xl p-5 shadow-sm">
                <h3 class="text-xl font-extrabold mb-4">
                    موقعیت دفتر مرکزی شیراز
                </h3>

                <div id="shiraz-map"
                     class="w-full h-[400px] rounded-2xl overflow-hidden">
                </div>
            </div>

            <!-- نقشه بصره -->
            <div class="bg-white rounded-3xl p-5 shadow-sm">
                <h3 class="text-xl font-extrabold mb-4">
                    موقعیت شوروم بصره
                </h3>

                <div id="basra-map"
                     class="w-full h-[400px] rounded-2xl overflow-hidden">
                </div>
            </div>

        </div>
    </div>
</section>

    <!-- Contact CTA -->
    <section class="pb-20">
        <div class="container mx-auto px-6">
            <div class="rounded-3xl bg-[#468432] px-7 py-12 text-center text-white md:px-12">
                <h2 class="mb-4 text-2xl font-extrabold md:text-3xl">
                    برای همکاری با ما آماده‌اید؟
                </h2>
                <p class="mx-auto mb-7 max-w-2xl leading-8 text-green-50">
                    برای دریافت مشاوره درباره توسعه بازار عراق و خدمات شوروم بصره
                    با گروه بازاریابی زمان ثانی ارتباط بگیرید.
                </p>
                <a href="<?php echo esc_url(home_url('/')); ?>"
                    class="inline-flex rounded-xl bg-white px-8 py-4 font-bold text-[#468432] transition hover:bg-gray-100">
                    بازگشت به صفحه اصلی
                </a>
            </div>
        </div>
    </section>

</main>

<!-- Leaflet Map -->
<link rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const shirazMap = L.map('shiraz-map').setView(
        [29.5918, 52.5837], 15
    );

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(shirazMap);

    L.marker([29.5918, 52.5837])
        .addTo(shirazMap)
        .bindPopup('دفتر مرکزی زمان ثانی – شیراز')
        .openPopup();


    const basraMap = L.map('basra-map').setView(
        [30.5085, 47.7804], 15
    );

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(basraMap);

    L.marker([30.5085, 47.7804])
        .addTo(basraMap)
        .bindPopup('شوروم زمان ثانی – بصره')
        .openPopup();

});
</script>


<!-- <script>
    document.addEventListener('DOMContentLoaded', function() {
        const mapElement = document.getElementById('zamansani-contact-map');

        if (!mapElement || typeof L === 'undefined') return;

        const shiraz = [29.5918, 52.5837];
        const basra = [30.5085, 47.7804];

        const map = L.map(mapElement).fitBounds(
            [shiraz, basra], {
                padding: [45, 45]
            }
        );

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(map);

        L.marker(shiraz)
            .addTo(map)
            .bindPopup('<strong>دفتر ایران – شیراز</strong><br>شیراز، ایران');

        L.marker(basra)
            .addTo(map)
            .bindPopup('<strong>دفتر عراق – بصره</strong><br>بصره، عراق');

        setTimeout(function() {
            map.invalidateSize();
        }, 300);
    });
</script> -->


<?php get_footer(); ?>