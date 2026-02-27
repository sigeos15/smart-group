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
    <h2 class="gp-cp-header__title font-bold t-center load-fade">一般社団法人Amour（アムール尼崎）</h2>
    <p class="gp-cp-header__text font-bold t-center load-fade">障がいサービス事業 就労継続支援A・Ｂ型(多機能型)</p>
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
        <p class="gp-cp-about__text">あなたの“好き”と“得意”が輝く職場へ。<br>
古着の仕入れから販売までを通じて、一人ひとりの強みを活かしながら、自分らしく働ける環境を整えています。<br>古着に新たな価値を見出し、それを必要とする人へ届ける仕事。<br>私たちは、その一歩を共に育て、支えていきます。</p>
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
                    <p class="gp-cp-about__bottom-text--title font-bold t-center">就労継続支援とは</p>
                    <p class="gp-cp-about__bottom-text--text font-medium">障がいや難病により、一般就労が困難な原則18歳以上65歳未満の方が対象となり、支援を受けながら働くことができます。<br><br>
                    【A型】<br>雇用契約を結び、一定の勤務時間の中で最低賃金以上の給与を得ながら働く福祉サービスです。<br>安定した働き方を通じて、一般就労に近い経験を積むことができます。<br><br>
                    【B型】<br>雇用契約を結ばず、出来高工賃制のもと、体調や障害特性に合わせて自分のペースで働ける福祉サービスです。<br>生産活動を通じて工賃を得ながら、働く力や生活リズム、スキルの向上を目指します。<br><br>どちらも、将来の一般就労や社会参加に向けて、一人ひとりに合ったステップで成長を支援しています。</p>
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