<?php

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

global $post, $block, $get_meta;

$blocks = get_meta('soft_builder.blocks');
if (!empty($blocks) && is_array($blocks)) {
	$blocks = maybe_unserialize($blocks);
	foreach ($blocks as $block) {
		block()->set($block)->render();
	}
}