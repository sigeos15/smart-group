<?php
get_header();
?>

<?php echo get_template_part('/inc/page-header', null, [
    'title' => 'realestate',
    'sub_title' => '不動産事業',
    'page' => 'realestate',
]); ?>
<?php echo get_template_part('/inc/breadcrumb', null, 'pc-on-s'); ?>

<section class="business-show-panel">
    <?php echo get_template_part('/template/business-show-panel', 'realestate'); ?>
</section>


<?php
get_footer();
?>