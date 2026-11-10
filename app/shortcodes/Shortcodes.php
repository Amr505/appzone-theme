<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

## soft_list  -------------------------------------------------- #
function soft_shortcode_list( $atts, $content = null ) {
	$type = 'proslist';
    if( is_array( $atts ) ) extract($atts);
	$icon = ($type == 'proslist' ? soft_option('pros_icon', 'ok') : soft_option('cons_icon', 'cancel'));
	$content = str_replace('<li', '<li class="icon-'.$icon.'"', $content);
    return '<div class="'.$type.'">'.do_shortcode($content).'</div>';  
}
add_shortcode('soft_list', 'soft_shortcode_list');

## Boxes -------------------------------------------------- #
function soft_shortcode_box( $atts, $content = null ) {
	$type  = 'info';
	$align  = is_rtl() ? 'right' : 'left';
    if( is_array( $atts ) ) extract($atts);
	$align = is_rtl() && $align === 'right' ? 'left' : $align;
	$out = '<div class="alert '.$type.' text-'.$align.'">' .do_shortcode($content). '</div>';
    return $out;
}
add_shortcode('box', 'soft_shortcode_box');
## Ads1 -------------------------------------------------- #
function soft_shortcode_ad1( $atts, $content = null ) {
    return soft_banner('ad1', get_post_type(), false);
}
add_shortcode('ad1', 'soft_shortcode_ad1');

## Ads2 -------------------------------------------------- #
function soft_shortcode_ad2( $atts, $content = null ) {
    return soft_banner('ad2', get_post_type(), false);
}
add_shortcode('ad2', 'soft_shortcode_ad2');

## Ads3 -------------------------------------------------- #
function soft_shortcode_ad3( $atts, $content = null ) {
    return soft_banner('ad3', get_post_type(), false);
}
add_shortcode('ad3', 'soft_shortcode_ad3');

## FAQ -------------------------------------------------- #
function soft_shortcode_faq( $atts, $content = null ) {
	ob_start();
	get_template_part( 'app/views/common/faq' );
	return ob_get_clean();
}
add_shortcode('faq', 'soft_shortcode_faq');

## FAQ -------------------------------------------------- #
function soft_shortcode_specs( $atts, $content = null ) {
	ob_start();
	get_template_part( 'app/views/app/details' );
	return ob_get_clean();
}
add_shortcode('specs', 'soft_shortcode_specs');

## Buttons -------------------------------------------------- #
function soft_shortcode_button( $atts, $content = null ) {
	$size  = 'small';
	$color = 'gray';
	$color = 'gray';
	$link  = $button_target = $align = $icon   = $no_follow ='';
    if( is_array( $atts ) ) extract($atts);

	if( !empty( $target ) && $target == 'true' ) $button_target = ' target="_blank"';
	if( !empty( $nofollow ) && $nofollow == 'true' ) $no_follow = ' rel="nofollow"';
	
	$out = '<a href="'.$link.'"'.$button_target.''.$no_follow.' class="shortc-button '.$size.' '.$color.' '.$align.'">'. do_shortcode($content). '</a>';
    return $out;
}
add_shortcode('button', 'soft_shortcode_button');
## Custom_title
function soft_custom_title($atts, $content = null){
	$default_format = 'h2';
	$color = '#228ae6';
	$size = '18';
	$bg = '#fff';
	$align  = 'center';
	if( is_array( $atts ) ) extract($atts);
	$align = is_rtl() && $align === 'right' ? 'left' : ($align === 'left' ? 'right' : $align);
	$style = ' style="';
	if( !empty( $color ) )	$style .= 'color:'.$color.';';
	if( !empty( $bg ) )	$style .= 'background-color:'.$bg.';';
	if( !empty( $size ) )	$style .= 'font-size:'.preg_replace('/[^0-9]/', '', $size).'px;';
	$style .='"';
	if (!empty($format)) {
			$default_format = $format;
	}
	$output = '<'.$format.''.$style.' class="custom-title text-'.$align.'">' .do_shortcode($content). '</'.$format.'>';
	return $output;
}
add_shortcode('title', 'soft_custom_title');