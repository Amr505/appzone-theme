<?php

if (!defined('ABSPATH'))
	exit; // Exit if accessed directly

/*-----------------------------------------------*/
/* This file contains the main helper functions  */
/*-----------------------------------------------*/

/**
 * Fetch custom post meta value and return it if exists
 * if dosen't exist a default value will be returned if provided
 * @var string $key
 * @var default value
 */
if (!function_exists('get_meta')) {
	function get_meta($props, $data = null, $default = null)
	{
		global $post, $get_meta;
		if (!$post && !$get_meta)
			return $default;

		if (!is_array($data) || (empty($data) && is_null($default))) {
			$default = !empty($default) ? $default : $data;
			$data = null;
		}

		$meta = $get_meta ?? get_post_meta($post->ID);
		$data = is_array($data) || is_object($data) ? $data : $meta;

		$props = is_array($props) ? $props : explode('.', $props);
		$prop = array_shift($props);
		if (isset($data[$prop])) {
			if (empty($props)) {
				if (is_array($data[$prop])) {
					$key = array_key_last($data[$prop]);
					if ($key === 0 && is_serialized($data[$prop][0])) {
						return maybe_unserialize($data[$prop][0]);
					}
				}
				return maybe_unserialize($data[$prop]);
			}
			return get_meta($props, isset($data[$prop][0]) ? maybe_unserialize($data[$prop][0]) : $data[$prop], $default);
		}
		return $default;
	}
}


if (!function_exists('meta_exists')) {
	function meta_exists($props, $data = null)
	{
		return get_meta($props, $data, "notset") !== "notset";
	}
}

/**
 * Get operting system of current software
 */
function get_soft_system()
{
	return get_meta('software_infos.soft_system', get_meta('software_infos.system'));
}

/**
 * Fetch theme options and return desired option it if exists
 * if dosen't exist a default value will be returned if provided
 * @param string $key
 * @param $default value bool
 */
if (!function_exists('soft_option')) {
	function soft_option($props, $data = null, $default = null)
	{
		global $soft_options;
		if (empty($soft_options)) {
			$soft_options = get_option('soft_options');
		}
		if (!is_array($data) || (empty($data) && is_null($default))) {
			$default = $data;
			$data = null;
		}
		$data = is_array($data) ? $data : $soft_options;
		$props = is_array($props) ? $props : explode('.', $props);
		$prop = array_shift($props);
		if (isset($data[$prop])) {
			if (empty($props)) {
				return $data[$prop];
			}
			return soft_option($props, $data[$prop], $default);
		}
		return $default;
	}
}

/**
 * Get post option
 * @param string
 */
function soft_post_option($info, $default = null)
{
	return get_meta("post_options." . $info, $default);
}

/**
 * Get post option
 * @param string
 */
function post_option($info, $default = null)
{
	return get_meta("post_options." . $info, $default);
}

/**
 * return banner
 * @var string banner id
 */

function soft_banner($name = null, $page = null, $echo = true, $asArr = false)
{
	// Return early
	if (soft_option('disable_ads')) {
		return;
	}
	// Default account
	$accountID = soft_option("default_ads");
	$customAccount = get_meta("post_options.ads_account") ?? soft_option($page . "_default_ads");

	if ($customAccount) {
		$customExists = current(array_filter(soft_option("ads_accounts", []), function ($account) use ($customAccount) {
			return $account["id"] === $customAccount;
		}));
		if ($customExists) {
			$accountID = $customAccount;
		}
	}
	if (!$accountID) {
		return;
	}
	// Check if ads disable for $page type
	if (!soft_option($page . "_ads")) {
		return;
	}
	// Check if ads disable only for the current page
	if (is_single() && get_meta("post_options.disable_ads")) {
		return;
	}
	if (in_array($name, ["header", "footer"])) {
		if (meta_exists("post_options.{$name}_banner") && !get_meta("post_options.{$name}_banner")) {
			return;
		} elseif (
			soft_option("{$page}_{$name}_banner", null, "notset") !== "notset"
			&& !soft_option("{$page}_{$name}_banner")
		) {
			return;
		}

	}
	// Set ads
	$adsAccount = current(array_filter(soft_option("ads_accounts", []), function ($account) use ($accountID) {
		return $account["id"] === $accountID;
	}));
	if (!$adsAccount || empty($adsAccount["ads"])) {
		return;
	}

	// Search for ad by its name
	$ad = current(array_filter($adsAccount["ads"], function ($account) use ($name) {
		return $account["name"] === $name;
	}));
	if ($asArr) {
		return $ad;
	}
	if (!$ad) {
		return;
	}

	$slot = get_meta("slot", $ad);
	$code = get_meta("code", $ad);
	$mobileEnabled = get_meta("enable", get_meta("mobile", $ad), false);
	$desktopEnabled = get_meta("enable", get_meta("desktop", $ad), false);
	$phoneSize = !$mobileEnabled ? "_mobad_none" : "_mob_" . get_meta("size", get_meta("mobile", $ad), 'auto');
	$desktopSize = !$desktopEnabled ? "_deskad_none" : "_desk_" . get_meta("size", get_meta("desktop", $ad), 'auto');

	if (empty($slot) && empty($code) || (!$mobileEnabled && !$desktopEnabled)) {
		return;
	}
	$output = "<div class=\"banner {$name} {$phoneSize} {$desktopSize}\">";
	$minHeight = get_meta("min", $ad);
	$output .= '<div class="ad-content"' . (!empty($code) ? " style=\"display:flex;" . (!empty($minHeight) ? "min-height:" . $minHeight . "px;" : null) . "\"" : "") . '>';

	// Ad code has precedence if exists
	if (!empty($code)) {
		$output .= htmlspecialchars_decode($code);
	} else {
		$output .= '<ins class="adsbygoogle" ' . ("style=\"display:block;" . (!empty($minHeight) ? "min-height:" . $minHeight . "px;" : null) . "\"") . ' data-ad-client="' . $accountID . '" data-ad-slot="' . $slot . '" ' . ($phoneSize === '_mob_auto' || $desktopSize === '_desk_auto' ? ' data-ad-format="auto" data-full-width-responsive="true"' : '') . '></ins><script>(adsbygoogle = window.adsbygoogle || []).push({});</script>';
	}
	$output .= "</div></div>";
	if (!$echo) {
		return $output;
	}
	echo $output;
}

/**
 *	Article schema markup
 */
function post_schema()
{
	global $post;
	$article_body = strip_tags(strip_shortcodes(apply_filters('soft_content_only', $post->post_content)));
	$description = str_replace('"', '', wp_html_excerpt($article_body, 200));
	?>
	<script type="application/ld+json">
		{
		  "@context": "https://schema.org",
		  "@type": "NewsArticle",
		  "mainEntityOfPage": {
			"@type": "WebPage",
			"@id": "https://google.com/article"
		  },
		  "headline": "<?php echo get_the_title(); ?>",
		  "image": [
			"<?php echo get_the_post_thumbnail_url('', 'full'); ?>"
		   ],
		  "datePublished": "<?php echo get_the_modified_date('c'); ?>",
		  "dateModified": "<?php echo get_the_modified_date('c'); ?>",
		  "author": {
			"@type": "Person",
			"name": "<?php echo get_the_author('name'); ?>"
		  },
		   "publisher": {
			"@type": "Organization",
			"name": "<?php echo get_bloginfo(); ?>",
			"logo": {
			  "@type": "ImageObject",
			  "url": "<?php echo soft_option('logo'); ?>"
			}
		  },
		  "description": "<?php echo $description; ?>"
		}
		</script>
	<?php
}

/**
 * Application schema markup
 */
function software_schema()
{
	?>
	<script type="application/ld+json">
		{
		  "@context": "https://schema.org",
		  "@type": "SoftwareApplication",
		  "name": "<?php echo soft_info('name') ?>",
		  "operatingSystem": "<?php echo ucfirst(get_soft_system()) ?>",
		  "applicationCategory": "https://schema.org/<?php echo soft_info('category_schema') ?>",
		  "aggregateRating": {
			"@type": "AggregateRating",
			"ratingValue": "<?php echo soft_rating()->prepare()->average(); ?>",
			"ratingCount": "<?php echo soft_rating()->prepare()->raters ?>"
		  },
		  "offers": {
			"@type": "Offer",
			"price": "<?php echo (soft_info('license') === 'free' ? '0' : soft_info('price')); ?>",
			"priceCurrency": "USD"
		  }
		}
		</script>
	<?php
}

/**
 * FAQ Schema
 */
function faq_schema()
{
	if (!soft_info('faq', false) || empty(soft_info('faq'))) {
		return;
	}
	$faqs = soft_info('faq', []);
	$schemaObject = [
		"@context" => "https://schema.org",
		"@type" => "FAQPage",
	];
	$entities = [];
	foreach ($faqs as $faq) {
		$entities[] = [
			"@type" => "Question",
			"name" => $faq['question'],
			"acceptedAnswer" => [
				"@type" => "Answer",
				"text" => $faq['answer']
			]
		];
	}
	$schemaObject["mainEntity"] = $entities;
	echo "<script type=\"application/ld+json\">" . json_encode($schemaObject) . "</script>";
}

/**
 * Get software info
 * @var string name of software info [software_name]
 * @return string value
 */
function soft_info($info = '', $default = null, $postID = null)
{
	return get_meta("software_infos." . $info, $default);
}

/**
 * Get link info
 */
function soft_link($link = [], $option = '', $default = null)
{
	$res = $default;
	if (!empty($link) && is_array($link)) {
		if (isset($link[$option]) && !empty($link[$option])) {
			$res = $link[$option];
		}
	}
	return $res;
}

/**
 * Open graph for facebook and twitter
 */
function soft_open_graph()
{
	global $post;
	$og_image = get_the_post_thumbnail_url('', 'full');
	$og_title = strip_shortcodes(strip_tags((get_the_title()))) . ' - ' . get_bloginfo('name');
	$og_type = 'article';
	$og_description = strip_tags(strip_shortcodes(apply_filters('soft_content_only', $post->post_content)));
	if (is_home() || is_front_page()) {
		$og_title = get_bloginfo('name');
		$og_description = get_bloginfo('description');
		$og_type = 'website';
	} ?>
	<meta property="og:title" content="<?php echo $og_title ?>" />
	<meta property="og:type" content="<?php echo $og_type ?>" />
	<meta property="og:description" content="<?php echo wp_html_excerpt($og_description, 100) ?>" />
	<?php if (!empty($og_image)): ?>
		<meta property="og:image" content="<?php echo $og_image ?>" />
	<?php endif; ?>
	<meta property="og:url" content="<?php echo get_permalink(); ?>" />
	<meta property="og:site_name" content="<?php echo get_bloginfo('name') ?>" />
	<?php
}

/**
 * Remove shortcodes and return only content
 * @var shortcode
 */
function soft_remove_shortcode($text = '')
{
	$text = preg_replace('/(\[(padding)\s?.*?\])/', '', $text);
	return $text;
}
add_filter('soft_content_only', 'soft_remove_shortcode');


/**
 * Iclude ustom template
 * @var string $path
 * @var string $template name
 */
function soft_get_template($path, $name, $args = [])
{
	if ($args && is_array($args)) {
		extract($args);
	}
	if (!empty($path) && !empty($name)) {
		$template = locate_template("{$path}/{$name}.php");
		if (file_exists($template)) {
			include($template);
		}
	}
}

/**
 * Social media pages
 */
if (!function_exists('get_social')) {
	function get_social()
	{
		$socials = soft_option('socials');
		if (count($socials) <= 0)
			return;
		$li = '<li><a href="%s" target="_blank" class="icon-%s" rel="nofollow noopener noreferrer" aria-label="' . __("Follow us on ", "sd") . '%s"></a></li>';
		$output = '<ul>';
		foreach ($socials as $social):
			if (isset($social['link']) && isset($social['icon'])):
				$output .= sprintf($li, esc_url($social['link']), $social['icon'], (isset($social['title']) ? $social['title'] : _tr($social['icon'])));
			endif;
		endforeach;
		$output .= '</ul>';
		echo $output;
	}
}

/**
 * Increment post views
 */
function soft_increment_views()
{
	global $post, $page;
	$count = 0;
	$postID = $post->ID;
	$count_key = 'soft_views';
	$count = (int) get_post_meta($postID, $count_key, true);
	$count++;
	update_post_meta($postID, $count_key, (int) $count);
}

/**
 * Excerpt for software block
 */
function soft_block_excerpt($echo = true, $limit = 15)
{
	$excerpt = explode(' ', get_the_excerpt(), $limit);
	if (count($excerpt) >= $limit) {
		array_pop($excerpt);
		$excerpt = implode(" ", $excerpt) . '...';
	} else {
		$excerpt = implode(" ", $excerpt);
	}
	$excerpt = preg_replace('`\[[^\]]*\]`', '', $excerpt);
	if (!$echo) {
		return $excerpt;
	}
	echo $excerpt;
}

/**
 * Retreive posts
 * @param $type string
 * @param $order string
 * @param $perPage integer
 * @param $cat bool
 * @param $tag bool
 */
function soft_query($params = [])
{
	$defaults = [
		"type" => 'post',
		"order" => 'DESC',
		'orderby' => "modified",
		"offset" => 0,
		"perPage" => 5,
		"cat" => false,
		"system" => false,
		"excluded" => [],
		"software" => true,
		'paged' => 1,
		"include" => [],
	];
	$args = wp_parse_args((is_array($params) ? $params : []), $defaults);
	[
		"type" => $type,
		"order" => $order,
		"offset" => $offset,
		'orderby' => $orderby,
		"perPage" => $perPage,
		'paged' => $paged,
		"cat" => $cat,
		"system" => $system,
		"excluded" => $excluded,
		"software" => $software,
		"include" => $include,
	] = $args;

	$query_args = [
		'post_type' => $type,
		'posts_per_page' => $perPage,
		'paged' => (int) $paged,
		'post_status' => 'publish',
		'order' => $order,
		'orderby' => $orderby,
		'no_found_rows' => true,
		'ignore_sticky_posts' => true,
	];
	$taxonomy = 'category';
	// If include is set we return immediatelly data
	if (!empty($include)) {
		$query_args['post__in'] = $include;
		return new WP_Query($query_args);
	}
	// we will try to get taxonomy name using id tax
	$term_id = is_numeric($cat) ? (int) $cat : (is_array($cat) && isset($cat[0]) ? $cat[0] : false);
	if ($term_id && !is_wp_error($term = get_term($term_id)) && is_object($term)) {
		$taxonomy = $term->taxonomy;
	}
	if ($order === 'views' || $order === 'popular') {
		$query_args['orderby'] = 'meta_value_num';
		$query_args['meta_key'] = 'soft_views';
	} elseif ($order === 'recent') {
		$query_args['orderby'] = 'publish_date';
	} elseif ($order === 'rand') {
		$query_args['orderby'] = 'rand';
	}
	if ($cat) {
		$query_args['tax_query'] = [
			[
				'taxonomy' => $taxonomy,
				'field' => 'term_id',
				'terms' => $cat,
				'operator' => 'IN'
			]
		];
	}
	if ($system) {
		$query_args['meta_query'] = [
			[
				'key' => 'soft_system',
				'value' => $system,
				'compare' => '='
			],
		];
	} else if ($software) {
		$query_args['meta_query'][] =
			[
				'key' => 'soft_post_type',
				'value' => 'software',
				'compare' => '='
			];
	} else {
		$query_args['meta_query'][] =
			[
				'key' => 'soft_post_type',
				'compare' => 'NOT EXISTS'
			];
	}
	if ($excluded) {
		$query_args['post__not_in'] = $excluded;
	}
	if ($software === 'post' || !$software) {
		$query_args['post_type'] = 'post';
	}
	$posts = new WP_Query($query_args);
	return $posts;
}

/**
 * Custom Comments Template
 */
function soft_comments($comment, $args, $depth)
{
	$GLOBALS['comment'] = $comment;
	$admin = empty($comment->user_id) ? '' : ' mod';
	?>
	<li class="comment-item" id="comment-<?php comment_ID(); ?>">
		<div <?php comment_class('comment-wrap'); ?>>
			<div class="comment-content">
				<div class="author-comment clearfix">
					<?php printf('%s ', sprintf('<span class="fn%s">%s</span>', $admin, get_comment_author_link())); ?>
					<span
						class="comment-meta commentmetadata"><span><?php printf(' %1$s ', get_comment_date('Y/m/d')); ?></span><?php edit_comment_link(_tr('Edit'), ' '); ?></span>
				</div>
				<?php if ($comment->comment_approved == '0'): ?>
					<em class="comment-awaiting-moderation"><?php _etr('moderation'); ?></em>
					<br />
				<?php endif; ?>
				<div class="the-comment" id="the_comment_<?php comment_ID(); ?>">
					<?php comment_text(); ?>
					<span class="actions"><span class="reply"><?php
					$replyButton = get_comment_reply_link(array_merge($args, array('depth' => $depth, 'max_depth' => $args['max_depth'])));
					$replyButton = str_replace('data-belowelement', 'onclick="event.preventDefault(); return addComment.moveForm( \'the_comment_' . get_comment_ID() . '\', \'' . get_comment_ID() . '\', \'respond\', \'' . get_the_ID() . '\' )" data-belowelement', $replyButton);
					$replyButton = str_replace('href="', '#comment-' . get_comment_ID(), $replyButton);
					echo $replyButton;
					?></span></span>
				</div>
			</div>
		</div>
		<?php
}

/**
 * Map soft icons
 */
function soft_map_icon($icon)
{
	$icons = [
		'webapp' => 'globe',
		'web-app' => 'globe',
		'iphone' => 'mobile',
		'mac' => 'apple',
		'size' => 'database',
		'version' => 'refresh',
	];
	if (isset($icons[$icon])) {
		return $icons[$icon];
	}
	return $icon;
}

/**
 * Map soft icons
 */
function soft_map_os($system, $prop, $def = null)
{
	$oss = soft_option("os");
	if (is_array($oss)) {
		$filtOss = array_filter($oss, function ($os) use ($system) {
			return $os["slug"] === $system;
		});
		$reqOs = reset($filtOss);
		if (isset($reqOs[$prop])) {
			return $reqOs[$prop];
		}
	}
	return $def;
}

/**
 * Soft Theme Color Map
 */
function soft_color_map($skin, $def = "#7cbc28")
{
	$colors = [
		'green' => '#7cbc28',
		'blue' => '#1a77f4',
		'black' => '#383737',
		'pink' => '#b916c5',
		'red' => '#FD3424',
		'white' => '#3a3b3c',
	];
	if (isset($colors[$skin])) {
		return $colors[$skin];
	}
	return $def;
}

/**
 * Get sidebar name by widget name
 * @param string Widget name
 */
function soft_sidebar($widgetName = null)
{
	$sideBars = wp_get_sidebars_widgets();
	$sideName = null;
	foreach ($sideBars as $sideBarName => $widgets) {
		if (array_search($widgetName, $widgets) !== false) {
			$sideName = $sideBarName;
			break;
		}
	}
	return $sideName;
}

/**
 * Save menu action hook
 */
add_action('wp_update_nav_menu', 'soft_clear_menu_cache', 10, 2);
function soft_clear_menu_cache($id)
{
	$location_name = null;
	$locations = get_nav_menu_locations();
	foreach ($locations as $location => $menu_id) {
		if ($menu_id === $id) {
			$location_name = $location;
			break;
		}
	}
	if ($location_name === 'primary') {
		cache()->remove('header-cache');
	} elseif ($location_name === 'footer') {
		cache()->remove('footer-cache');
	}
}
add_filter('widget_update_callback', function ($instance, $new, $old, $obj) {
	cache()->flush();
	return $instance;
}, 10, 4);

/**
 * Flush cache after a post update
 */
add_action('save_post', 'soft_flush_cache', 10);
function soft_flush_cache()
{
	cache()->flush();
}

/**
 * Save log
 * @var string
 */
function soft_log($content = '')
{
	$file = get_template_directory() . '/logs.txt';
	$log = file_put_contents($file, $content);
	return $log;
}

/**
 * Create a directory.
 *
 * @param  string  $path
 * @param  int     $mode
 * @param  bool    $recursive
 * @param  bool    $force
 * @return bool
 */
function makeDirectory($path, $mode = 0755, $recursive = false, $force = false)
{
	if ($force) {
		return @mkdir($path, $mode, $recursive);
	}

	return mkdir($path, $mode, $recursive);
}

/**
 * Function to copy folders and files
 * @param string $source
 * @param string $destination
 */
function copyDirectory($directory, $destination, $options = null)
{
	if (!is_dir($directory)) {
		return false;
	}

	$options = $options ?: FilesystemIterator::SKIP_DOTS;

	// If the destination directory does not actually exist, we will go ahead and
	// create it recursively, which just gets the destination prepared to copy
	// the files over. Once we make the directory we'll proceed the copying.
	if (!is_dir($destination)) {
		makeDirectory($destination, 0777, true);
	}

	$items = new FilesystemIterator($directory, $options);

	foreach ($items as $item) {
		// As we spin through items, we will check to see if the current file is actually
		// a directory or a file. When it is actually a directory we will need to call
		// back into this function recursively to keep copying these nested folders.
		$target = $destination . '/' . $item->getBasename();

		if ($item->isDir()) {
			$path = $item->getPathname();

			if (!copyDirectory($path, $target, $options)) {
				return false;
			}
		}

		// If the current items is just a regular file, we will just copy this to the new
		// location and keep looping. If for some reason the copy fails we'll bail out
		// and return false, so the developer is aware that the copy process failed.
		else {
			if (!copy($item->getPathname(), $target)) {
				return false;
			}
		}
	}

	return true;
}

/**
 * Function to check if page external resource can be lazy loaded
 * @param string $page
 * @return bool
 */
function soft_can_lazy($page = null)
{
	$excludeds = ['version', 'download'];
	return !in_array($page, $excludeds);
}

/**
 * Fetch attachement by name
 * @param string
 * @return string
 */
function soft_get_attachement($slug)
{
	$args = array(
		'post_type' => 'attachment',
		'post_title' => sanitize_title($slug),
		'posts_per_page' => 1,
		'post_status' => 'inherit',
	);
	$attachement = get_posts($args);
	$attachement = $attachement ? array_pop($attachement) : null;
	return $attachement ? wp_get_attachment_url($attachement->ID) : '';
}

/**
 * Get icons font version
 * @return string
 */
function icons_font_name()
{
	$version = get_option('icons_version') ?: null;
	$default_font = 'fontello.woff';
	$font_name = !empty($version) ? $version . '.' . $default_font : $default_font;
	$fontExists = file_exists(get_stylesheet_directory() . '/assets/fonts/fontello/' . $font_name);
	$font = $fontExists ? $font_name : $default_font;
	if (!empty(soft_option("code_number"))) {
		$font .= "?cd=" . soft_option("code_number");
	}
	return $font;
}

/**
 * Fetch nested array
 * if dosen't exist a default value will be returned if provided
 * @var key $props
 * @var data $key
 * @var default $default
 * @return mixed
 */
if (!function_exists('get_prop')) {
	function get_prop($props, $data = null, $default = null)
	{
		if ((!is_array($data) && !is_object($data)) || empty($data)) {
			return $default;
		}
		$props = is_array($props) ? $props : explode('.', $props);
		$prop = array_shift($props);
		if (isset($data[$prop])) {
			if (empty($props)) {
				if (is_array($data[$prop])) {
					$key = array_key_last($data[$prop]);
					if ($key === 0 && is_serialized($data[$prop][0])) {
						return maybe_unserialize($data[$prop][0]);
					}
				}
				return maybe_unserialize($data[$prop]);
			}
			return get_prop($props, isset($data[$prop][0]) ? maybe_unserialize($data[$prop][0]) : $data[$prop], $default);
		}
		return $default;
	}
}

/**
 * @param  mixed  $item
 * @param  string  $key
 * @param  mixed  $default
 * @return mixed
 */
function soft_data_get($item, $key, $default = null)
{
	if (!is_array($item)) {
		return $default;
	}
	return isset($item[$key]) ? $item[$key] : $default;
}

/**
 * Return the download link depending on which
 * download page enabled or not
 * @return string
 */
if (!function_exists("soft_dlink")) {
	function soft_dlink()
	{
		global $post;
		$downloadPath = soft_option("download_path", "download");
		$endsWithSlash = str_ends_with((string) get_option('permalink_structure', ''), "/");
		$downVar = soft_option("download_path_var", "name") === "name" ? $post->post_name : $post->ID;
		$path = "/{$downloadPath}/{$downVar}";
		if (soft_option("enable_version_page", true) && !soft_option("remove_latest")) {
			$path .= "/latest";
		}
		if ($endsWithSlash) {
			$path .= "/";
		}
		$dlink = get_home_url(null, $path);
		if (!soft_option('enable_download_page', true)) {
			$dlink = release()->downloadLink();
		}
		return $dlink;
	}
}

/**
 * @param string
 * @param integer
 * @return integer
 */
function castToInteger($string, $default = 1)
{
	$number = abs(intval($string));
	if ($number) {
		return $number;
	}
	return $default;
}

/**
 * Check if is download page
 * @return bool
 */
if (!function_exists('is_download')) {
	function is_download()
	{
		global $soft_page, $wp;
		if (!empty($soft_page)) {
			return $soft_page === 'download';
		}
		return str_starts_with((string) ($wp->request ?? ''), soft_option("download_path", "download") . "/");
	}
}


/**
 * Check if is version page
 * @return bool
 */
if (!function_exists('is_version')) {
	function is_version()
	{
		global $soft_page, $wp;
		if (!empty($soft_page)) {
			return $soft_page === 'version';
		}
		return str_starts_with((string) ($wp->request ?? ''), "versions" . "/");
	}
}

/**
 * Check if is version page
 * @return bool
 */
if (!function_exists('is_os')) {
	function is_os()
	{
		global $soft_page;
		return $soft_page === 'os';
	}
}

/**
 * Get asset path
 * @return string
 */
function soft_asset_path()
{
	return '/wp-content/themes/' . get_template() . '/app/Admin/assets/';
}

/**
 * Output translation
 * @param string
 * @return mixed
 */
function soft_translation($filename)
{
	$translation = THEME_DIR . '/app/translations/' . $filename . '.php';
	if (file_exists($translation)) {
		return include($translation);

	}
	return [];
}

/**
 * get_soft_post_type
 *
 * @param  mixed $id
 * @param  mixed $def
 * @return void
 */
function get_soft_post_type($id = null, $def = "post")
{
	$get_meta = get_post_meta($id ?? get_the_ID());
	if (!empty($get_meta['soft_post_type'][0])) {
		return $get_meta['soft_post_type'][0];
	}
	return $def;
}

function hex2rgba($color, $opacity = false)
{

	$default = 'rgb(0,0,0)';

	//Return default if no color provided
	if (empty($color))
		return $default;

	//Sanitize $color if "#" is provided 
	if ($color[0] == '#') {
		$color = substr($color, 1);
	}

	//Check if color has 6 or 3 characters and get values
	if (strlen($color) == 6) {
		$hex = array($color[0] . $color[1], $color[2] . $color[3], $color[4] . $color[5]);
	} elseif (strlen($color) == 3) {
		$hex = array($color[0] . $color[0], $color[1] . $color[1], $color[2] . $color[2]);
	} else {
		return $default;
	}

	//Convert hexadec to rgb
	$rgb = array_map('hexdec', $hex);

	//Check if opacity is set(rgba or rgb)
	if ($opacity) {
		if (abs($opacity) > 1)
			$opacity = 1.0;
		$output = 'rgba(' . implode(",", $rgb) . ',' . $opacity . ')';
	} else {
		$output = 'rgb(' . implode(",", $rgb) . ')';
	}

	//Return rgb(a) color string
	return $output;
}

function darken($hexcolor, $percent)
{
	if (strlen($hexcolor) < 6) {
		$hexcolor = $hexcolor[0] . $hexcolor[0] . $hexcolor[1] . $hexcolor[1] . $hexcolor[2] . $hexcolor[2];
	}
	$hexcolor = array_map('hexdec', str_split(str_pad(str_replace('#', '', $hexcolor), 6, '0'), 2));

	foreach ($hexcolor as $i => $color) {
		$from = $percent < 0 ? 0 : $color;
		$to = $percent < 0 ? $color : 0;
		$pvalue = ceil(($to - $from) * $percent);
		$hexcolor[$i] = str_pad(dechex($color + $pvalue), 2, '0', STR_PAD_LEFT);
	}

	return '#' . implode($hexcolor);
}

function lighten($hexcolor, $percent)
{
	if (strlen($hexcolor) < 6) {
		$hexcolor = $hexcolor[0] . $hexcolor[0] . $hexcolor[1] . $hexcolor[1] . $hexcolor[2] . $hexcolor[2];
	}
	$hexcolor = array_map('hexdec', str_split(str_pad(str_replace('#', '', $hexcolor), 6, '0'), 2));

	foreach ($hexcolor as $i => $color) {
		$from = $percent < 0 ? 0 : $color;
		$to = $percent < 0 ? $color : 255;
		$pvalue = ceil(($to - $from) * $percent);
		$hexcolor[$i] = str_pad(dechex($color + $pvalue), 2, '0', STR_PAD_LEFT);
	}

	return '#' . implode($hexcolor);
}


function soft_rand($n = 5)
{
	$characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
	$randomString = '';

	for ($i = 0; $i < $n; $i++) {
		$index = rand(0, strlen($characters) - 1);
		$randomString .= $characters[$index];
	}

	return $randomString;
}

function defaultOS($def = "windows")
{
	$oss = soft_option("os", []);
	if (empty($oss)) {
		return $def;
	}
	$defOS = reset($oss);
	return isset($defOS["slug"]) ? $defOS["slug"] : $def;
}


function check_diff_multi($array1, $array2)
{
	$result = array();
	foreach ($array1 as $key => $val) {
		if (isset($array2[$key])) {
			if (is_array($val) && $array2[$key]) {
				$result[$key] = check_diff_multi($val, $array2[$key]);
			}
		} else {
			$result[$key] = $val;
		}
	}

	return $result;
}

function StrCamel($input)
{
	return ucfirst(str_replace(' ', '', ucwords(str_replace('_', ' ', $input))));
}

function return_bytes($size_str)
{
	switch (substr($size_str, -1)) {
		case 'M':
		case 'm':
			return (int) $size_str * 1048576;
		case 'K':
		case 'k':
			return (int) $size_str * 1024;
		case 'G':
		case 'g':
			return (int) $size_str * 1073741824;
		default:
			return $size_str;
	}
}

function soft_placeholder()
{
	$placeholder = soft_option('placeholder');
	if (empty($placeholder) || !wp_http_validate_url($placeholder)) {
		$placeholder = get_template_directory_uri() . "/assets/images/placeholder.svg";
	}
	if (soft_option("placeholder_behavior") == "hide" || !wp_http_validate_url($placeholder)) {
		return "onerror=\"this.style.display = 'none'\"";
	}
	return "onerror=\"this.src = '" . $placeholder . "'\"";
}

if (!function_exists('str_starts_with')) {
	function str_starts_with($haystack, $needle)
	{
		if ('' === $needle) {
			return true;
		}

		return 0 === strpos($haystack, $needle);
	}
}

if (!function_exists('str_ends_with')) {
	function str_ends_with($haystack, $needle)
	{
		if ('' === $haystack) {
			return '' === $needle;
		}

		$len = strlen($needle);

		return substr($haystack, -$len, $len) === $needle;
	}
}

function soft_comment_page()
{
	global $wp;
	$paged = (int) preg_replace('/[^0-9]/', '', substr((string) ($wp->request ?? ''), strlen('comment-page-')));
	if ($paged > 0) {
		return $paged;
	}
	return 1;
}
