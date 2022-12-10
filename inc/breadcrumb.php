<?php if(!is_front_page()): ?>
<!-- breadcrumb -->
<section class="breadcrumb <?php echo $args; ?>">
    <div class="breadcrumb__inner margin-center">
        <ul class="breadcrumb--ul d-flex align-items-center">
            <li class="breadcrumb--li">
                <a href="/">TOP</a>
            </li>
            <li class="breadcrumb--li">&gt;</li>
            <?php if(is_page('business')): ?> 
                <li class="breadcrumb--li">
                    <a>TOP</a>
                </li>
                <li class="breadcrumb--li">&gt;</li>
            <?php endif; ?>
            <li class="breadcrumb--li">
                <a><?php the_title(); ?></a>
            </li>
        </ul>
    </div>
</section>
<?php endif; ?>