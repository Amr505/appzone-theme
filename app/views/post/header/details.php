<?php $layout = soft_option('post_header.layout', 1)?>
<div class="software-details flex-1">
    <?php if($layout == 1): ?>
        <?php get_template_part( 'app/views/common/breadcrumbs' );?>
    <?php endif; ?>
    <?php if($layout != 1): ?>
        <h1 class="post-title"><?php the_title()?></h1>
    <?php endif; ?>
    <?php get_template_part( 'app/views/common/meta' );?>
</div>