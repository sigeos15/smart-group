<?php
get_header();
?>

<?php echo get_template_part('/inc/page-header', null, [
    'title' => 'Business',
    'sub_title' => '事業紹介',
    'page' => 'business'
]); ?>
<?php echo get_template_part('/inc/breadcrumb', null, 'pc-on-s'); ?>


<section class="business-group">
    <div class="container-m">
        <h2 class="business-group__title font-heavy t-center scroll-up">スマートグループの事業一覧</h2>
        <ul class="business-group--ul d-grid scroll-up">
            <li class="business-group--li">
                <a href="<?php echo site_url('/business-show/?panel=telecom'); ?>">
                    <div class="business-group__img position-r">
                        <picture>
                            <source srcset="<?php echo get_theme_file_uri('/build/images/business-group-img1-pc.png') ?>" media="(min-width: 960px)">
                            <img class="w-100" src="<?php echo get_theme_file_uri('/build/images/business-group-img1-sm.png') ?>" alt="">
                        </picture>
                        <a href="<?php echo site_url('/business-show/?panel=telecom'); ?>" class="business-group__img__link color-white flex-ce text-uppercase font-multi-display">Read More</a>
                    </div>
                    <p class="business-group__text font-heavy">通信事業</p>
                </a>
            </li>
            <li class="business-group--li">
                <a href="<?php echo site_url('/business-show/?panel=wholesale'); ?>">
                    <div class="business-group__img position-r">
                        <picture>
                            <source srcset="<?php echo get_theme_file_uri('/build/images/business-group-img2-pc.png') ?>" media="(min-width: 960px)">
                            <img class="w-100" src="<?php echo get_theme_file_uri('/build/images/business-group-img2-sm.png') ?>" alt="">
                        </picture>
                        <a href="<?php echo site_url('/business-show/?panel=wholesale'); ?>" class="business-group__img__link color-white flex-ce text-uppercase font-multi-display">Read More</a>
                    </div>
                    <p class="business-group__text font-heavy">販売・卸し事業</p>
                </a>
            </li>
            <li class="business-group--li">
                <a href="<?php echo site_url('/business-show/?panel=sdgs'); ?>">
                    <div class="business-group__img position-r">
                        <picture>
                            <source srcset="<?php echo get_theme_file_uri('/build/images/business-group-img3-pc.png') ?>" media="(min-width: 960px)">
                            <img class="w-100" src="<?php echo get_theme_file_uri('/build/images/business-group-img3-sm.png') ?>" alt="">
                        </picture>
                        <a href="<?php echo site_url('/business-show/?panel=sdgs'); ?>" class="business-group__img__link color-white flex-ce text-uppercase font-multi-display">Read More</a>
                    </div>
                    <p class="business-group__text font-heavy">SDGsの取り組み</p>
                </a>
            </li>
        </ul>
    </div>
</section>

<section class="business-group business-group--pattern2">
    <div class="container-m">
        <ul class="business-group--ul d-grid scroll-up">
            <li class="business-group--li">
                <a href="https://www.instagram.com/smartgroup.co.ltd.all/" target="_blank">
                    <div class="business-group__img position-r">
                        <picture>
                            <source srcset="<?php echo get_theme_file_uri('/build/images/business-group-img4-pc.png') ?>" media="(min-width: 960px)">
                            <img class="w-100" src="<?php echo get_theme_file_uri('/build/images/business-group-img4-sm.png') ?>" alt="">
                        </picture>
                        <a href="https://www.instagram.com/smartgroup.co.ltd.all/" target="_blank" class="business-group__img__link color-white flex-ce text-uppercase font-multi-display">Read More</a>
                    </div>
                    <p class="business-group__text font-heavy">Instagramで最新情報をお届け</p>
                    <p class="business-group__text2">株式会社スマートグループの最新情報やお知らせ、事業紹介や社内イベントなど、様々な情報を発信しています。</p>
                </a>
            </li>
            <li class="business-group--li">
                <a href="<?php echo site_url('/group-company'); ?>">
                    <div class="business-group__img position-r">
                        <picture>
                            <source srcset="<?php echo get_theme_file_uri('/build/images/business-group-img5-pc.png') ?>" media="(min-width: 960px)">
                            <img class="w-100" src="<?php echo get_theme_file_uri('/build/images/business-group-img5-sm.png') ?>" alt="">
                        </picture>
                        <a href="<?php echo site_url('/group-company'); ?>" class="business-group__img__link color-white flex-ce text-uppercase font-multi-display">Read More</a>
                    </div>
                    <p class="business-group__text font-heavy">障がい福祉事業</p>
                    <p class="business-group__text2 ">障がい福祉事業【就労継続支援A型】Amour(アムール)のホームページはこちら</p>
                </a>
            </li>
        </ul>
    </div>
</section>



<?php
get_footer();
?>