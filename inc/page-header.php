<?php
[ 'title' => $title,'sub_title' => $sub_title, 'page' => $page ] = $args;
?>

<section class="page-header <?php echo $page; ?>">
    <div class="container-m">
        <h1 class="page-header__title font-bold font-multi-display text-uppercase"><?php echo esc_html($title); ?></h1>
        <p class="page-header__sub-title font-bold"><?php echo esc_html($sub_title); ?></p>
    </div>
</section>