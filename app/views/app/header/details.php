<?php $layout = soft_option('software_header.layout', 1)?>
<?php if(!post_option("hide_logo")):
  $logo = soft_info('logo', null) ?? get_the_post_thumbnail_url(null, 'software-logo-medium' );?>
    <div class="software-logo m-l-10">
        <img src="<?php echo $logo?>" <?php echo soft_placeholder()?> width="80" height="80" alt="<?php echo get_the_title( ) ?>">
    </div>
<?php endif;?>
<div class="software-details flex-1">
    <?php if($layout == 1): ?>
        <h1 class="post-title"><?php the_title()?></h1>
		<?php do_action('soft_breadcrumbs', null); ?>
    <?php endif; ?>
    <?php if($layout != 1): ?>
        <h1 class="post-title"><?php the_title()?></h1>
    <?php endif; ?>
    <?php if($layout == 2): ?>
		<?php do_action('soft_breadcrumbs', null); ?>
    <?php endif; ?>
    <?php get_template_part( 'app/views/common/meta' );?>
</div>