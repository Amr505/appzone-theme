<?php

if ( ! defined( 'ABSPATH' ) ) exit;

get_header();
?>
<div class="content page">
	<?php if ( ! have_posts() ) : ?>
		<?php get_template_part( '404' ); ?>
	<?php else: ?>
	<?php if(!empty(get_meta('soft_builder.enable'))):?>
	<div class="section homepage">
		<div class="container">
			<?php soft_banner('header', "home", true); ?>
			<div class="blocks sticky_content">
				<div class="software-container">
					<div class="row-block clearfix">
						<?php get_template_part( 'app/views/blocks/loop' );?>
					</div>
				</div>
			</div>
			<?php if(soft_option('home_template', 'right') !== 'none'): ?>
				<?php get_sidebar(); ?>
			<?php endif; ?>
			<?php soft_banner('footer', "home", true); ?>
		</div>
	</div>
	<?php else: if ( have_posts() ) while ( have_posts() ) : the_post();
		?>
		<div class="container">
			<?php soft_banner('header', "page", true); ?>
			<div class="app sticky_content post-page no-logo">
				<div class="software-container">
					<?php get_template_part( 'app/views/common/breadcrumbs', null, ["position" => "start"] );?>
					<div class="page-content entry">
						<h1 class="b-title"><?php the_title(); ?></h1>
						<?php the_content(); ?>
					</div>
				</div>
			</div>
			<?php if(soft_option('page_template', 'none') !== 'none'): ?>
				<?php get_sidebar(); ?>
			<?php endif; ?>
			<?php soft_banner('footer', "page", true); ?>
			<?php endwhile;?>
		</div>
	<?php endif;?>
<?php endif; ?>
</div>
<?php get_footer();
