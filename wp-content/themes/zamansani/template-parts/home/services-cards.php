<?php

/**
 * ZamanSani Services Cards
 */

if (!defined('ABSPATH')) {
    exit;
}

$services = [
    [
        'title' => 'توسعه بازار در کشور عراق',
        'description' => 'ارائه راهکارهای تخصصی برای توسعه و رشد کسب‌وکار شما در بازارهای منطقه‌ای.',
        'url' => home_url('/development-market/'),
    ],
    [
        'title' => 'شوروم بصره',
        'description' => 'کمک به ورود، \n معرفی و گسترش محصولات شما در بازار عراق.',
        'url' => home_url('/showroom-basre/'),
    ],
    [
        'title' => 'دیجیتال مارکتینگ در عراق',
        'description' => 'طراحی و اجرای راهکارهای بازاریابی برای افزایش شناخت برند شما.',
        'url' => home_url('/telemarketing-iraq/'),
    ],
    [
        'title' => 'بازاریابی تلفنی در عراق',
        'description' => 'معرفی و نمایش حرفه‌ای محصولات در فضای نمایشگاهی زمان ثانی.',
        'url' => home_url('/digital-marketing/'),
    ],
    [
        'title' => 'تحقیقات بازار در عراق',
        'description' => 'ایجاد ارتباط مؤثر میان تولیدکنندگان، تأمین‌کنندگان و مشتریان.',
        'url' => home_url('/market-research-iraq/'),
    ],
    [
        'title' => 'پشتیبانی صادرات',
        'description' => 'همراهی در مسیر معرفی محصولات و توسعه فعالیت‌های صادراتی.',
        'url' => home_url('/export-support/'),
    ],
];

?>

<section class="zs-services pt-12 md:pt-16">
    <div class="zs-services-grid">

        <?php foreach ($services as $index => $service) : ?>

            <article class="zs-service-card">

                <?php if ($index === 0) : ?>
                    <div class="zs-service-card__art">
                        <img
                            src="<?php echo esc_url(
                                        get_template_directory_uri() .
                                            '/assets/images/cards/basra-line-art.webp'
                                    ); ?>"
                            alt="<?php echo esc_attr($service['title']); ?>"
                            loading="lazy">
                    </div>
                <?php endif; ?>

                <?php if ($index === 1) : ?>
                    <div class="zs-service-card__art">
                        <img
                            src="<?php echo esc_url(
                                        get_template_directory_uri() .
                                            '/assets/images/cards/showroom-basre.webp'
                                    ); ?>"
                            alt="<?php echo esc_attr($service['title']); ?>"
                            loading="lazy">
                            
                    </div>
                   
                <?php endif; ?>
                <?php if ($index === 2) : ?>
                    <div class="zs-service-card__art">
                        <img
                            src="<?php echo esc_url(
                                        get_template_directory_uri() .
                                            '/assets/images/cards/digital-marketing.png'
                                    ); ?>"
                            alt="<?php echo esc_attr($service['title']); ?>"
                            loading="lazy">
                    </div>
                <?php endif; ?>
                
                <?php if ($index === 3) : ?>
                    <div class="zs-service-card__art">
                        <img
                            src="<?php echo esc_url(
                                        get_template_directory_uri() .
                                            '/assets/images/cards/telephone.png'
                                    ); ?>"
                            alt="<?php echo esc_attr($service['title']); ?>"
                            loading="lazy">
                    </div>
                <?php endif; ?>
                 <?php if ($index === 4) : ?>
                    <div class="zs-service-card__art">
                        <img
                            src="<?php echo esc_url(
                                        get_template_directory_uri() .
                                            '/assets/images/cards/reserch-iraq.png'
                                    ); ?>"
                            alt="<?php echo esc_attr($service['title']); ?>"
                            loading="lazy">
                    </div>
                <?php endif; ?>

                  <?php if ($index === 5) : ?>
                    <div class="zs-service-card__art">
                        <img
                            src="<?php echo esc_url(
                                        get_template_directory_uri() .
                                            '/assets/images/cards/export.png'
                                    ); ?>"
                            alt="<?php echo esc_attr($service['title']); ?>"
                            loading="lazy">
                    </div>
                <?php endif; ?>

                <div class="zs-service-card__content">

                    <h3>
                        <?php echo esc_html($service['title']); ?>
                    </h3>

                    <p>
                        <?php echo esc_html($service['description']); ?>
                    </p>

                   <a href="<?php echo esc_url($service['url']); ?>"
   class="zs-service-card__link">
    اطلاعات بیشتر
    <span aria-hidden="true">←</span>
</a>

                </div>

            </article>



        <?php endforeach; ?>

    </div>

</section>