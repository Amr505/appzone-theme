<?php
if ( ! defined( 'ABSPATH' ) ) exit;
/**
 * Ajax search
 */
add_action( 'wp_ajax_soft_ajax_search', 'soft_ajax_search');
add_action( 'wp_ajax_nopriv_soft_ajax_search', 'soft_ajax_search');
function soft_ajax_search(){
	$query = sanitize_text_field($_POST['query']);
    $args = array(
        'post_type' 		=> ['post', 'software'],
        'post_status' 		=> 'publish',
        'orderby'			=>	'type',
        's' 				=> $query
    );
	$posts = new WP_Query($args);
	ob_start();
	if($posts->have_posts()):
		?>
		<div class="category-page">
			<ul>
			<?php while($posts->have_posts()): $posts->the_post();
				global $get_meta, $post; 
				$get_meta = get_post_custom(get_the_ID());
				$post_type = get_soft_post_type();
				?>
				<li class="soft mh100 pa10">
					<a class="soft-target" href="<?php the_permalink(); ?>" title="<?php echo get_the_title( ) ?>"><span class="hideable"><?php echo get_the_title( ) ?></span></a>
					<div class="list f-row mh80">
						<?php if(($post_type === 'software' && soft_info('logo')) || has_post_thumbnail()):?>
						<picture class="cover sq70">
						<img src="<?php echo soft_info('logo', null) ?? get_the_post_thumbnail_url(null, 'software-logo-medium' ) ?>" <?php echo soft_placeholder()?> width="60" height="60" alt="<?php echo get_the_title( ) ?>">
						</picture>
						<?php endif;?>
						<div class="soft-infos p-r-10<?php echo (!soft_info('logo') && has_post_thumbnail() ? ' no-thumb' : '');?>">
							<h3 class="soft-title"><a href="<?php the_permalink(); ?>">
								<?php echo (soft_info('name') ?? get_the_title()); ?></a>
							</h3>
							<p class="excerpt-home ellipsis"><?php soft_block_excerpt() ?></p>
							<p class="block-meta clearfix">
								<?php if( $post_type === 'software'): ?>
								<?php soft_rating()->prepare(null)->meta_box()?>
								<?php if (soft_info('version')):?>
									<span class="version icon-version"><?php echo soft_info('version');?></span>
								<?php endif; ?>
								<?php if (soft_info('size')):?>
									<span class="size icon-size"><?php echo soft_info('size');?>
									</span>
								<?php endif; ?>
								<?php else:?>
									<span class="user icon-user"><span><?php echo get_the_author() ?></span></span>	
									<span class="date icon-clock"><span><?php echo (soft_option("software_time") === "modified_time" ? get_the_modified_time(get_option('date_format')) : get_the_time(get_option('date_format'))); ?></span></span>
								<?php endif; ?>
							</p>
						</div>
					</div>
				</li>
			<?php endwhile;?>
			</ul>
		</div>
	<?php else: ?>
		<div class="no-results"><div class="icon-search"></div><?php _e('No results found.', 'sd') ?></div>
	<?php endif;
	$content = ob_get_clean();
	wp_reset_query();
	die($content);
}

/**
 * Ajax pagination
 */
add_action( 'wp_ajax_soft_ajax_pagination', 'soft_ajax_pagination');
add_action( 'wp_ajax_nopriv_soft_ajax_pagination', 'soft_ajax_pagination');
function soft_ajax_pagination(){
	if(!isset($_POST["args"])){
		return;
	}
	$options = $_POST['args'];
	$output = '';
	// Comment pagination
	if($options["post_type"] == "comment"){
		$args = array(
			'status'  => 'approve',
			'post_id' => $options["id"],
			'paged' => $options["paged"],
			'number' => get_option('comments_per_page')
		);
		$comments = get_comments($args);
		$comment_order = get_option( 'comment_order' );
		if ( 'desc' === $comment_order ) {
			$comments = array_reverse( $comments );
		}
		ob_start();
		wp_list_comments([
			"callback" => "soft_comments"
		], $comments);
		$output = ob_get_contents();
		ob_end_clean();
	}else{
		$meta = soft_option($options["meta"]);
		$orderby = soft_option("orderby", $meta, "modified");
		$query_args = [
			"paged"     		=> (int)$options["paged"],
			"posts_per_page"	=> soft_option("perpage", $meta, 15),
			"orderby"	=> $orderby,
			'post_status'     => 'publish',
			"order"	=> soft_option("order", $meta, "DESC"),
		];
		if(isset($options["s"])){
			$query_args["s"] = sanitize_text_field($options["s"]);
		}
		if(isset($options["post_type"])){
			$query_args["post_type"] = $options["post_type"];
		}
		if ($orderby === 'views') {
			$query_args['orderby']	=	'meta_value_num';
			$query_args['meta_key']	=  'soft_views';
		}
		if(isset($options["system"])){
			$query_args["meta_query"] = [
				[
					'key'		=>	'soft_system',
					'value'		=>	$options["system"],
					'compare'	=>	'='
				]
			];
		}
		if (isset($options["id"])) {
			$id = (int)$options["id"];
			if($id  && !is_wp_error($term = get_term( $id )) && is_object($term))
			{
				$query_args['tax_query'] = [
					[
						'taxonomy' => $term->taxonomy,
						'field'    => 'term_id',
						'terms'    => $id,
						'operator'  => 'IN'
					]
				];
			}
		}
		query_posts($query_args);
		$template = $options["template"];
		if(have_posts()){
			ob_start();
			global $get_meta;
			while(have_posts()): the_post();
				$get_meta = get_post_custom(get_the_ID());
				$layout = get_soft_post_type() == "software" ? "soft" : "post";
				$template = $layout . "_" . soft_option($options["meta"].'_display', 'list');
				block()->set(array_merge($meta, [
					"post_type"	=> $options["post_type"],
				]))->partials('display/'.$template); 
			endwhile;
			$output = ob_get_contents();
			ob_end_clean();
		}
	}
	$result = [
		'max' => 0,
		'html' => $output,
	  ];
	echo json_encode($result);
	exit;
}
