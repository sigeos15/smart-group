<?php
get_header();
?>

<?php echo get_template_part('/inc/breadcrumb', null, 'pc-on-s'); ?>
<?php echo get_template_part('/inc/contact-header'); ?>

<section class="contact-tab margin-center">
    <ul class="contact-tab--ul d-grid">
        <li class="contact-tab--li t-center flex-ce font-bold"><a href="<?php echo site_url('/contact'); ?>">弊社サービスについての<br>お問い合わせ</a></li>
        <li class="contact-tab--li t-center flex-ce font-bold is-active"><a href="<?php echo site_url('/recruit-contact'); ?>">採用についての<br>お問い合わせ</a></li>
    </ul>
</section>
<section class="contact-panel margin-center">
    <div class="container-940">
        <?php echo do_shortcode('[mwform_formkey key="41"]'); ?>
    </div>
</section>

<div style="padding-top: 160px;"></div>

<?php
get_footer();
?>



