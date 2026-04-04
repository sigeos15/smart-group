<?php
get_header();
?>

<?php echo get_template_part('/inc/page-header', null, [
    'title' => 'SDGs effort',
    'sub_title' => 'SDGsの取り組み',
    'page' => 'sdgs',
]); ?>
<?php echo get_template_part('/inc/breadcrumb', null, 'pc-on-s'); ?>

<section class="business-show-switch">
    <div class="business-show-switch__inner margin-center">
        <div class="business-show-switch__logo flex-ce">
            <img class="" src="<?php echo get_theme_file_uri('/build/images/business-show-logo.png') ?>" alt="">
        </div>
        <ul class="business-show-switch--ul d-grid">
            <li class="business-show-switch--li font-bold "><a class="flex-ce" href="https://www.smart-group.jp/realestate/">不動産事業</a></li>
            <li class="business-show-switch--li font-bold "><a class="flex-ce" href="<?php echo site_url('/wholesale'); ?>">販売・卸し事業</a></li>
            <li class="business-show-switch--li font-bold "><a class="flex-ce" href="<?php echo site_url('/telecom'); ?>">通信事業</a></li>
            <li class="business-show-switch--li font-bold "><a class="flex-ce is-active" href="<?php echo site_url('/sdgs'); ?>">SDGsの取り組み</a></li>
        </ul>
    </div>
</section>

<section class="business-show-panel">
    <?php echo get_template_part('/template/business-show-panel', 'sdgs'); ?>
</section>


<?php
get_footer();
?>