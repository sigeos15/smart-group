<?php if(!is_front_page()): ?>
<!-- breadcrumb -->
<section class="breadcrumb <?php echo $args; ?>">
    <div class="breadcrumb__inner margin-center">
        <ul class="breadcrumb--ul d-flex align-items-center">
            <li class="breadcrumb--li">
                <a href="/">TOP</a>
            </li>
            <?php if(is_page('telecom') || is_page('wholesale') || is_page('sdgs')): ?> 
                <li class="breadcrumb--li parent">&gt;</li>
                <li class="breadcrumb--li parent">
                    <a href="<?php echo site_url('/business'); ?>">事業紹介</a>
                </li>
                <li class="breadcrumb--li">&gt;</li>
            <?php else: ?>
                <li class="breadcrumb--li">&gt;</li>
            <?php endif; ?>
            <li class="breadcrumb--li">
                <a><?php the_title(); ?></a>
            </li>
        </ul>
    </div>
</section>
<?php endif; ?>