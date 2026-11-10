<?php
/**
 * Paging pagination
 *
 * @package SoftDown
 */

if (!defined('ABSPATH'))
	exit;
if (!function_exists('soft_pagination')) {

	function soft_pagination($args = array())
	{
		global $wp_query;
		/** Stop execution if there's only 1 page */
		if ((is_single() || $wp_query->max_num_pages <= 1) && $args["post_type"] !== "comment")
			return;

		$paged = get_query_var('paged') ? absint(get_query_var('paged')) : 1;

		# Defaults ----------
		$defaults = wp_parse_args($args, array(
			'type' => "number",
			'before' => '<div class="pagination f-row ' . $args["type"] . '-type" id="pagination">',
			'after' => '</div>',
			'query' => false,
		));

		extract($defaults);
		if ($type !== "number") {
			$maxPages = $args["post_type"] !== "comment" ? $wp_query->max_num_pages : get_comment_pages_count();
			$options = [
				"args" => array_merge($args, [
					"max" => $maxPages,
				])
			];
			if ($type == "load") {
				$options["title"] = [
					"default" => soft_option("style.pagination.load.default.title"),
					"fetching" => soft_option("style.pagination.load.fetching.title")
				];
				$icon = soft_option("style.pagination.load.default.icon");
				if (!empty($icon)) {
					$iconCode = "<i class=\"icon icon-" . $icon . "\"></i>";
				}
				echo $before . "<button id=\"soft-more\" alt=\"" . soft_option("style.pagination.load.default.title", __("Load More", "sd")) . "\">
				" . $iconCode . "<span>" . soft_option("style.pagination.load.default.title", __("Load More", "sd")) . "</span></button>" . $after;

			} elseif ($type == "scroll") {
				$icon = soft_option("style.pagination.scroll.icon.code");
				if (!empty($icon)) {
					$iconCode = "<i class=\"icon icon-" . $icon . " animate-spin\"></i>";
				}
				echo $before . "<div id=\"load-on-scroll\">" . $iconCode . "</div>" . $after;
			} elseif ($type == "next-prev") {
				$curretPage = get_query_var('paged') ? get_query_var('paged') : 1;
				$nextIconCode = soft_option("style.pagination.next_prev.arrow.next.icon", "angle-" . (is_rtl() ? "left" : "right"));
				$prevIconCode = soft_option("style.pagination.next_prev.arrow.previous.icon", "angle-" . (is_rtl() ? "right" : "left"));
				$output = "<div id=\"next-prev\">";
				if (is_rtl()) {
					$output .= "<span class=\"" . ($curretPage == 1 ? "disabled " : "") . "paginate previous icon icon-" . $prevIconCode . "\"></span>";
				} else {
					$output .= "<span class=\"" . ($maxPages == $curretPage ? "disabled " : "") . "paginate next icon icon-" . $nextIconCode . "\"></span>";
				}
				$output .= "<span class=\"icon current-page\">" . $curretPage . "</span>";
				if (is_rtl()) {
					$output .= "<span class=\"" . ($maxPages == $curretPage ? "disabled " : "") . "paginate next icon icon-" . $nextIconCode . "\"></span>";
				} else {
					$output .= "<span class=\"" . ($curretPage == 1 ? "disabled " : "") . "paginate previous icon icon-" . $prevIconCode . "\"></span>";
				}
				echo $before . $output . "</div>" . $after;
			}
			echo "<script>var pagination =" . json_encode($options) . ";</script>";
		} else {
			# Numeric Navigation ----------
			// if($args["post_type"] == "comment"){
			// 	echo $before . '<div id="next-prev">';
			// 	paginate_comments_links(['prev_text' => __('Previous', 'sd'), 'next_text' => __('Next', 'sd')]);
			// 	echo '</div>' .  $after;
			// }else{
			// 	soft_numeric_pagination($args["post_type"], $before, $after );
			// }

			soft_numeric_pagination($args["post_type"], $before, $after);
		}
	}
}

/**
 * Numeric Navigation
 */
if (!function_exists('soft_numeric_pagination')) {

	function soft_numeric_pagination($type = "post", $before = '', $after = '')
	{

		// if ( is_single() ) return;
		global $wp_query;
		$maxPages = $type !== "comment" ? $wp_query->max_num_pages : get_comment_pages_count();
		/** Stop execution if there's only 1 page */
		if ($maxPages <= 1)
			return;

		$paged = get_query_var('paged') ? absint(get_query_var('paged')) : 1;
		$max = intval($maxPages);

		/** Add current page to the array */
		if ($paged >= 1)
			$links[] = $paged;

		/** Add the pages around the current page to the array */
		if ($paged >= 3) {
			$links[] = $paged - 1;
			$links[] = $paged - 2;
		}

		if (($paged + 2) <= $max) {
			$links[] = $paged + 2;
			$links[] = $paged + 1;
		}

		echo '<ul class="pagination f-row" id="pagination">' . "\n";

		/** Previous Post Link */
		$prev_link = $type !== "comment" ? get_previous_posts_link(__('Previous')) : get_previous_comments_link(__('Previous'));
		if ($prev_link)
			printf('<li class="previous arrow">%s</li>' . "\n", $prev_link);

		/** Link to first page, plus ellipses if necessary */
		if (!in_array(1, $links)) {
			$class = 1 == $paged ? ' class="active"' : '';

			printf('<li%s><a href="%s">%s</a></li>' . "\n", $class, esc_url(soft_get_pagenum($type, 1, $max)), '1');

			if (!in_array(2, $links))
				echo '<li>…</li>';
		}

		/** Link to current page, plus 2 pages in either direction if necessary */
		sort($links);
		foreach ((array) $links as $link) {
			$class = $paged == $link ? ' class="active arrow"' : '';
			printf('<li%s><a href="%s">%s</a></li>' . "\n", $class, esc_url(soft_get_pagenum($type, $link, $max)), $link);
		}

		/** Link to last page, plus ellipses if necessary */
		if (!in_array($max, $links)) {
			if (!in_array($max - 1, $links))
				echo '<li>…</li>' . "\n";

			$class = $paged == $max ? ' class="active"' : '';
			printf('<li%s><a href="%s">%s</a></li>' . "\n", $class, esc_url(soft_get_pagenum($type, $max, $max)), $max);
		}

		/** Next Post Link */
		$next_link = $type !== "comment" ? get_next_posts_link(__('Next')) : get_next_comments_link(__('Next'));
		if ($next_link)
			printf('<li class="next arrow">%s</li>' . "\n", get_next_posts_link(__('Next')));

		echo '</ul>' . "\n";

	}

}

function soft_get_pagenum($type = null, $num = 1, $max = 0)
{

	if ($type !== "comment") {
		return get_pagenum_link($num);
	}
	return get_comments_pagenum_link($num);
}
