<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
global $block, $post;
$count = 0;
if($this->posts->have_posts()):
    $this->partials('head');?>
    <ul class="block-content">
    <?php 
        global $get_meta; 
        $original_meta = $get_meta;
        $titleTag = get_prop("app.default.title.heading", $this->style, "h3");
        while ( $this->posts->have_posts() ) : $this->posts->the_post();
        $get_meta = get_post_custom($post->ID);?>
            <li class="post f-row">
                <a class="soft-target" href="<?php the_permalink(); ?>" title="<?php echo get_the_title( ) ?>"><span class="hideable"><?php echo get_the_title( ) ?></span></a>
                <?php if(has_post_thumbnail()):?>
				<picture class="cover">
                <?php if(soft_option('lazy_loading') && soft_option('lazy_background')): ?>
                <img class="lazyload" <?php echo soft_placeholder()?> src="<?php echo soft_option('lazy_background'); ?>" data-original="<?php echo get_the_post_thumbnail_url($post->ID, 'medium_large') ?>" width="145" height="120" alt="<?php echo get_the_title( ) ?>">
                <?php else:?>
                <img <?php echo soft_placeholder()?> src="<?php echo get_the_post_thumbnail_url($post->ID, 'medium_large') ?>" width="145" height="120" alt="<?php echo get_the_title( ) ?>">
                <?php endif;?>
                </picture>
                <?php endif;?>
                <div class="soft-infos p-r-10 f-row<?php echo (!has_post_thumbnail() ? ' no-thumb' : '');?>">
                    <?php if (!$this->get('hide_title')):?>
                    <<?php echo $titleTag?> class="soft-title"><?php the_title(); ?></<?php echo $titleTag?>>
                    <?php endif;?>
                    <?php if (!$this->get('hide_excerpt')):?>
                    <p class="excerpt-home ellipsis"><?php soft_block_excerpt() ?></p>
                    <?php endif;?>
                    <?php $this->partials('meta'); ?>
                    <?php if (!$this->get('hide_readmore')):?>
                    <?php $this->partials('button-more'); ?>
                    <?php endif;?>
                </div>
            </li>
    <?php 
        endwhile;
        $get_meta = $original_meta; 
        ?>
	</ul>
	<?php $this->partials('footer'); 
    endif; ?>
<?php wp_reset_query(); ?>