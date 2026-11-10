<?php
if ( ! defined( 'ABSPATH' ) ) exit;
/**
 * The header for our theme
 */
global $soft_page, $noindex;
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php if($noindex):?>
<meta name="robots" content="noindex, nofollow">
<?php endif;?>
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<?php if($theme_color = soft_color_map(soft_option('theme_skin'))): ?>
<meta name="theme-color" content="<?php echo $theme_color; ?>">
<?php endif; ?>
<?php if(soft_option('favicon')):?>
<link rel="icon" type="image/png" href="<?php echo esc_url(soft_option('favicon')) ?>">
<?php endif;?>
<?php wp_head(); ?>
<link rel="profile" href="http://gmpg.org/xfn/11">
<?php if(soft_option("tracking_id")):?>
<link rel="preconnect" href="<?php echo (str_starts_with(soft_option("tracking_id"), "G-") ? "https://www.googletagmanager.com" : "https://www.google-analytics.com");?>">
<?php endif; ?>
<link rel="preload" href="<?php echo get_stylesheet_directory_uri().'/assets/fonts/fontello/'.icons_font_name();?>" as="font" type="font/woff" crossorigin>
<?php do_action('soft_header_codes'); ?>
<style>
	html{ min-height: 500px;height: auto;}
    @font-face {
        font-family: "soft";
        font-display: swap;
        src: url('<?php echo get_stylesheet_directory_uri().'/assets/fonts/fontello/'.icons_font_name();?>') format('woff');
        font-weight: normal;
        font-style: normal;
    }
</style>
<?php get_template_part( 'app/views/schemas/search-box-schema' );?>
<?php if(!soft_option('disable_ads') && !empty(soft_option('default_ads')) && (!soft_can_lazy($soft_page) || !soft_option('lazy_ads'))): ?>
	<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
<?php endif; ?>
</head>
<body <?php body_class(); ?>>
	<div id="wrapper" class="<?php echo (soft_option('theme_skin') ?: 'green') .' ' . soft_option('theme_layout') . (soft_option('sticky_menu') ? " has-sticked-menu" : "") ; ?>">
		<header>
			<nav class="primary-menu f-row">
				<div class="container f-row">
					<a href="#" title="<?php echo __('Menu', 'sd');?>" class="gn-icon gn-icon-menu opener" aria-label="<?php echo __('Open menu', 'sd');?>">
						<div class="bar1"></div>
							<div class="bar2"></div>
							<div class="bar3"></div>
					</a>
					<div class="logo">
						<?php if(is_front_page()): ?>
						<h1>
						<?php endif; ?>
							<a  href="<?php echo home_url(); ?>/" title="<?php bloginfo('name'); ?>" class="<?php echo (soft_option('logo', false) ? 'has-logo' : '');?>">
								<?php if (soft_option('logo')): ?>
								<img src="<?php echo soft_option('logo') ?>" height="50" width="100" alt="<?php echo soft_option('logo_alt', get_bloginfo( "name", 'display' )); ?>">
								<?php endif;?>
								<strong style="line-height: 30px;color: #e6e6e6;"><?php bloginfo('name'); ?></strong>
							</a>
						<?php if(is_front_page()): ?>
						</h1>
						<?php endif; ?>
					</div>
					<div class="mobile">
						<a href="#" title="<?php echo __('Close menu', 'sd');?>" class="gn-icon gn-icon-menu no-desk opened closer" aria-label="<?php echo __('Close menu', 'sd');?>">
							<div class="bar1"></div>
								<div class="bar2"></div>
								<div class="bar3"></div>
						</a>
						<div class="nav-container f-row">
							<?php if ( has_nav_menu( 'primary' ) ) :
								wp_nav_menu( array(
									'theme_location' => 'primary',
									'walker' => new Soft_Custom_Menu(),
									'fallback_cb'    => false
								) );
							endif; ?>
							<?php if (soft_option('show_top_social')) :?>
								<div class="social-mobile social-menu">
									<?php get_social();?>
								</div>
							<?php endif;?>
						</div>
					</div>
					<div class="nav-left text-right">
						<?php if (soft_option('show_top_social')) :?>
							<div class="social-desktop social-menu">
								<?php get_social();?>
							</div>
						<?php endif;?>
						<button class="search-button icon-search" type="submit" aria-label="<?php echo __("Search", "sd") ?>"></button>
						<div id="search">
							<div class="close-button">
							</div>
							<form method="get" class="searchform" action="<?php echo home_url(); ?>/">
								<?php $inputTitle = soft_option("search.field.title", __( "Search here", "sd")) ?>
								<div class="icon-<?php echo soft_option('search.ajax.icon', "spin1");?><?php echo((soft_option('search.ajax.desktop') ? "" : " no-desk").(soft_option('search.ajax.mobile') ? "" : " no-mob")) ?>" id="load-results"></div>
								<button type="submit" id="submitsearch" class="go-i icon-<?php echo soft_option("style.search.icon.desktop.default.code", "go") ?><?php echo(!soft_option('search.ajax.desktop') ? " no-desk" : "") ?>" aria-label="<?php echo __("Submit", "sd") ?>"></button>
								<input class="search-input" type="text" name="s" value="<?php echo $inputTitle; ?>" onfocus="if (this.value == '<?php echo $inputTitle; ?>') {this.value = '';}" onblur="if (this.value == '') {this.value = '<?php echo $inputTitle; ?>';}" aria-label="<?php echo __("Search input", "sd") ?>">
								<div id="search-results" class="f-row">
								</div>
							</form>
						</div>
					</div>
				</div>
			</nav>
		</header><!-- .primary-menu -->
