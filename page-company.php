<?php
get_header();
?>

<?php echo get_template_part('/inc/page-header', null, [
    'title' => 'company',
    'sub_title' => '会社紹介',
    'page' => 'company',
]); ?>
<?php echo get_template_part('/inc/breadcrumb', null, 'pc-on-s'); ?>

<section class="cp-switch">
    <div class="container-m load-fade">
        <h2 class="cp-switch__title t-center font-bold js-page-title">ご挨拶</h2>
        <ul class="cp-switch--ul d-grid">
            <li class="cp-switch--li font-bold flex-ce js-tab is-active">ご挨拶</li>
            <li class="cp-switch--li font-bold flex-ce js-tab ">会社概要</li>
            <li class="cp-switch--li font-bold flex-ce js-tab ">福利厚生</li>
            <li class="cp-switch--li font-bold flex-ce js-tab ">社内イベント</li>
            <li class="cp-switch--li font-bold flex-ce js-tab ">アクセス</li>
        </ul>
    </div>
</section>

<section class="cp-panel">
    <ul class="cp-panel--ul load-fade">
        <li class="cp-panel--li js-panel is-show">
            <?php echo get_template_part('/template/cp', 'greeting'); ?>
        </li>
        <li class="cp-panel--li js-panel">
            <?php echo get_template_part('/template/cp', 'overflow'); ?>
        </li>
        <li class="cp-panel--li js-panel ">
            <?php echo get_template_part('/template/cp', 'welfare'); ?>
        </li>
        <li class="cp-panel--li js-panel ">
            <?php echo get_template_part('/template/cp', 'event'); ?>
        </li>
        <li class="cp-panel--li js-panel ">
            <?php echo get_template_part('/template/cp', 'access'); ?>
        </li>
    </ul>
</section>


<?php
get_footer();
?>