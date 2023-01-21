<?php
get_header();
?>

<?php echo get_template_part('/inc/page-header', null, [
    'title' => 'Group Companies',
    'sub_title' => 'グループ会社紹介',
    'page' => 'group-companies',
]); ?>
<?php echo get_template_part('/inc/breadcrumb', null, 'pc-on-s'); ?>

<section class="gp-cp-header">
    <h2 class="gp-cp-header__title font-bold t-center load-fade">一般社団法人Amour（アムール）</h2>
    <p class="gp-cp-header__text font-bold t-center load-fade">障がいサービス事業 就労継続支援A型</p>
</section>

<section class="gp-cp-logo flex-ce">
    <picture >
        <source srcset="<?php echo get_theme_file_uri('/build/images/gp-cp-logo-pc.svg') ?>" media="(min-width: 960px)">
        <img class="load-fade" src="<?php echo get_theme_file_uri('/build/images/gp-cp-logo-sm.svg') ?>" alt="一般社団法人Amour（アムール）">
    </picture> 
</section>

<section class="gp-cp-about">
    <div class="container-m load-fade">
        <h2 class="gp-cp-about__title font-bold ">Amourとは</h2>
        <p class="gp-cp-about__text">アムール尼崎は、兵庫県尼崎市に2022年12月にオープンする大阪・兵庫エリアで初めて「電話発信業務」を取り入れた就労継続支援A型事業所です。「Amour＝愛の溢れた」丁寧なキャリアプラン作成を信条とし、面談・プラン修正を繰り返しながら、利用者様ご自身が納得し「これこそが自分の仕事だ」と思える仕事を見つけていただくまで、とことんサポートいたします。</p>
        <ul class="gp-cp-about__imgs d-grid">
            <li class="gp-cp-about__imgs__img">
                <picture >
                    <source srcset="<?php echo get_theme_file_uri('/build/images/gp-cp-about-img1-pc.png') ?>" media="(min-width: 960px)">
                    <img class="w-100" src="<?php echo get_theme_file_uri('/build/images/gp-cp-about-img1-sm.png') ?>" alt="">
                </picture> 
            </li>
            <li class="gp-cp-about__imgs__img">
                <picture >
                    <source srcset="<?php echo get_theme_file_uri('/build/images/gp-cp-about-img2-pc.png') ?>" media="(min-width: 960px)">
                    <img class="w-100" src="<?php echo get_theme_file_uri('/build/images/gp-cp-about-img2-sm.png') ?>" alt="">
                </picture> 
            </li>
        </ul>
        <div class="gp-cp-about__bottom-text">
            <div class="gp-cp-about__bottom-text__wrapper">
                <div class="gp-cp-about__bottom-text__inner margin-center">
                    <p class="gp-cp-about__bottom-text--title font-bold t-center">就労継続支援A型とは</p>
                    <p class="gp-cp-about__bottom-text--text font-medium">障害者支援法に基づく福祉サービスです。<br>障がいや難病により、一般就労が困難な原則18歳以上65歳未満の方が対象となり、支援を受けながら働くことができます。</p>
                </div>
            </div>
        </div>
        <a class="gp-cp-about__btn flex-ce color-white font-bold margin-center" href="https://amour-amagasaki.com/" target="_blank">ホームページへ</a>
    </div>
</section>

<div style="padding-top: 160px;"></div>

<?php
get_footer();
?>