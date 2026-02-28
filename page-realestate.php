<?php
get_header();
?>

<?php echo get_template_part('/inc/page-header', null, [
    'title' => 'realestate',
    'sub_title' => '不動産事業',
    'page' => 'realestate',
]); ?>
<?php echo get_template_part('/inc/breadcrumb', null, 'pc-on-s'); ?>

<style>
        .page-header.realestate{
            background: url(<?php echo get_theme_file_uri('/build/images/realestate-header-bg-sm.png') ?>);
        }
    @media only screen and (min-width: 960px){
        .business-show-panel-icons--ul.page-realestate{
            gap:40px 110px ;
            grid-template-columns: repeat(auto-fit, calc((100% - 220px) / 3));
            padding: 0 60px;
        }
        .page-header.realestate{
            background: url(<?php echo get_theme_file_uri('/build/images/realestate-header-bg-pc.png') ?>);
            background-position:right;
            background-size:980px 100%;
            background-repeat: no-repeat;
        }
    }
    @media only screen and (min-width: 530px) {
        .page-header.realestate{
            background: url(<?php echo get_theme_file_uri('/build/images/realestate-header-bg-pc.png') ?>);
            background-position:right;
            background-size:980px 100%;
            background-repeat: no-repeat;
        }
    }

    @media only screen and (min-width: 1400px) {
        .business-show-panel-icons--ul.page-realestate{
            background-size: 980px 100%;
        }
        
    }
</style>

<section class="business-show-switch">
    <div class="business-show-switch__inner margin-center">
        <div class="business-show-switch__logo flex-ce">
            <img src="<?php echo get_theme_file_uri('/build/images/business-show-logo.png') ?>" alt="">
        </div>
        <ul class="business-show-switch--ul d-grid">
            <li class="business-show-switch--li font-bold "><a class="flex-ce is-active" href="https://www.smart-group.jp/realestate/">不動産事業</a></li>
            <li class="business-show-switch--li font-bold "><a class="flex-ce" href="<?php echo site_url('/telecom'); ?>">通信事業</a></li>
            <li class="business-show-switch--li font-bold "><a class="flex-ce" href="<?php echo site_url('/wholesale'); ?>">販売・卸し事業</a></li>
            <li class="business-show-switch--li font-bold "><a class="flex-ce" href="<?php echo site_url('/sdgs'); ?>">SDGsの取り組み</a></li>
        </ul>
    </div>
</section>

<section class="business-show-panel">
    <?php echo get_template_part('/template/business-show-panel', 'realestate'); ?>
</section>


<?php
get_footer();
?>