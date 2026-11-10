<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
## widget_tabs
add_action( 'widgets_init', 'tabs_widget_box' );
function tabs_widget_box(){
	register_widget( 'WidgetTabs' );
}
class WidgetTabs extends WP_Widget {

	public function __construct(){
		$widget_ops = array( 'classname' => 'widget_tabs', 'description' => ''  );
		$control_ops = array( 'width' => 250, 'height' => 350, 'id_base' => 'widget_tabs' );
		parent::__construct( 'widget_tabs', THEME_NAME .' - '.__( 'Tabs' , 'sd' ) , $widget_ops, $control_ops );
	}

	public function widget( $args, $instance ) {
		extract( $args );
		$title 	= apply_filters('widget_title', $instance['title']);
		$posts_number = $instance['posts_number'] ?? 5;
		$orderBy = $instance['order'] ?? 'recent';
		$systems = $instance['systems'] ?? [];
		$post_title = $instance['post_title'] ?? 'software_name';
		$hide_title = $instance['hide_title'] ? true : false;
		$count = 0;
		if(empty($systems)) return;
		$widget_container = '<div class="widget-container">';
		$col_class = " col-".ceil((12/count($systems)));
		$tabs = "<ul class=\"softs-tabs".($hide_title || empty($title) ? " n-title" : "")."\">";
			foreach($systems as $system ):
				$systemArr = array_filter(soft_option("os", []), function($osArr)use($system){
					return $system == $osArr["slug"];
				});
				$systemArr = reset($systemArr);
				$iconCls = isset($systemArr["icon"]) ? $systemArr["icon"] : $system;
				$osTitle = isset($systemArr["title"]) ? $systemArr["title"] : _tr($iconCls);
				$tabs .= "<li class=\"tab".($count === 0 ? ' active' : '').$col_class."\" ><a href=\"#tab".$count."\" class=\"icon icon-".$iconCls."\" title=\"".$osTitle."\" aria-label=\"".$osTitle."\"></a></li>";
			$count++; 
			endforeach; 
			$tabs .= "</ul>";
			
		$blockTitleTag = soft_option("style.widget.title.heading", "h2");
		$widget_header = $before_title . '<'.$blockTitleTag.' class="title">'. $title.'</'.$blockTitleTag.'>'. $tabs . $after_title.$widget_container;
		if ($hide_title || empty($title)) $widget_header = $tabs . $widget_container;
		echo $before_widget.$widget_header; ?>
			<?php $count = 0; foreach ( $systems as $system ):?>
				<ul id="tab<?php echo $count ?>" class="pd-0 tabs-wrap<?php echo($count === 0 ? ' active' : '') ?>" <?php echo($count === 0 ? 'style="display:block"' : '')?> >
					<?php 
						$post_types = ['software', 'post'];
						// if(soft_option('default_category')){
						// 	$post_types[] = 'post';
						// }
						$softwares = soft_query([
							"type"	=> ['software', 'post'],
							"system" =>  $system, 
							"order" => $orderBy, 
							"perPage" => $posts_number
						]);
						?>
						<?php if( $softwares->have_posts() ):?>
						<?php
						global $get_meta;
						$original_meta = $get_meta;
						$titleTag = soft_option("style.widget.post.title.heading", "h3");
						while ($softwares->have_posts()): $softwares->the_post();
							$get_meta = get_post_custom(get_the_ID());
						?>
						<li class="soft mh100 pa10">
							<a class="soft-target" href="<?php the_permalink(); ?>" title="<?php echo get_the_title( ) ?>"><span class="hideable"><?php echo get_the_title( ) ?></span></a>
							<div class="list f-row">
								<?php if(soft_info('logo') || has_post_thumbnail()):?>
								<picture class="sq70">
									<?php if(soft_option('lazy_loading') && soft_option('lazy_background')): ?>
									<img class="lazyload cover sq70" <?php echo soft_placeholder()?> src="<?php echo soft_option('lazy_background'); ?>" data-original="<?php echo soft_info('logo', null) ?? get_the_post_thumbnail_url(null, 'software-logo-medium' ) ?>" width="60" height="60">
									<?php else:?>
									<img class="cover sq70" <?php echo soft_placeholder()?> src="<?php echo soft_info('logo', null) ?? get_the_post_thumbnail_url(null, 'software-logo-medium' ) ?>" width="60" height="60" alt="<?php echo get_the_title( ) ?>">
									<?php endif;?>
								</picture>
								<?php endif;?>
								<div class="soft-infos p-r-10<?php echo (!soft_info('logo') ? ' no-thumb' : '');?>">
									<<?php echo $titleTag?> class="soft-title"><a href="<?php the_permalink(); ?>">
											<?php echo($post_title === 'software_name' || $post_title === 'default' && !empty(soft_info('name')) ? soft_info('name') : get_the_title( )) ?></a>
									</<?php echo $titleTag?>>
									<p class="excerpt-home ellipsis"><?php soft_block_excerpt() ?></p>
									<p class="block-meta clearfix">
										<?php soft_rating()->prepare(null)->meta_box()?>
										<?php if (soft_info('version')):?>
											<span class="version icon-version"><?php echo soft_info('version');?></span>
										<?php endif; ?>
									</p>
								</div>
							</div>
						</li>
					<?php endwhile;?>
					<?php 
						$get_meta = $original_meta; 
						wp_reset_postdata();
						endif;
					?>
				</ul>
			<?php $count++; endforeach;?>
		<?php
			echo $after_widget;
			?>
			</div>
		<?php 
	}

	public function update( $new_instance, $old_instance ) {
		$instance = $old_instance;
		$instance['title'] = strip_tags($new_instance['title']);
		$instance['hide_title'] = strip_tags($new_instance['hide_title']);
		$instance['posts_number'] 	= strip_tags( $new_instance['posts_number'] );
		$instance['post_title'] = strip_tags( $new_instance['post_title'] );
		$instance['systems'] = esc_sql( $new_instance['systems'] );		
		$instance['order'] = strip_tags( $new_instance['order'] );
		cache()->flush();
		return $instance;
	}

	public function form( $instance ) {
		$title = $instance['title'] ?? '';
		$hide_title = !empty($instance['hide_title']) ? 'checked="checked"' : '';
		$ba_random_id = substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 5);
		$id = explode("-", $this->get_field_id("widget_id"));
		$widget_id =  $id[1]. "-"  .$ba_random_id;
		$systems = soft_option("os", []);
		$orderBy 	= $instance['order'] ?? 'recent';
		$selected_systems = !empty($instance['systems']) ? $instance['systems'] : [];
		$orders = ['recent', 'popular', 'rand'];		
		$post_title = !empty($instance['post_title']) ? $instance['post_title'] : 'default';
		$number = !empty($instance['posts_number']) ? $instance['posts_number'] : 5;
		$post_titles = ['default', 'software_name', 'post_title'];
		?>

		<p>
          <label for="<?php echo $this->get_field_id('title'); ?>"><?php _e('Title'); ?>:</label>
          <input class="widefat" id="<?php echo $this->get_field_id('title'); ?>" name="<?php echo $this->get_field_name('title'); ?>" type="text" value="<?php echo $title; ?>" />
        </p>
        <p>
          <input class="widefat" id="<?php echo $this->get_field_id('hide_title'); ?>" name="<?php echo $this->get_field_name('hide_title'); ?>" type="checkbox" <?php echo $hide_title; ?> />
          <label for="<?php echo $this->get_field_id('hide_title'); ?>"><?php _e('Hide title', 'sd'); ?>:</label>
        </p>
        <p>
          <label for="<?php echo $this->get_field_id('systems'); ?>"><?php _e('Check systems to display', 'sd'); ?>:</label>
          	<div class="systems_list">
	          	<?php if (!empty($systems)) :?>
					<p><strong><?php echo __('Systems', 'sd'); ?></strong></p>
	          		<?php foreach ($systems as $system): ?>
	          		<p>
		          	<input class="widefat" id="<?php echo $this->get_field_id('systems').$system["slug"]; ?>" name="<?php echo $this->get_field_name('systems'); ?>[]" type="checkbox" value="<?php echo $system["slug"]; ?>" <?php echo in_array($system["slug"], $selected_systems) ? 'checked="checked"' : ''; ?>/>
		          	<span><?php echo $system["title"]; ?></span>
		          	</p>
		          <?php endforeach;?>
	      		<?php endif;?>
      		</div>
        </p>
		<p>
          <label for="<?php echo $this->get_field_id('order'); ?>"><?php _e('Order by',"sd"); ?>:</label>
          <select class="widefat" id="<?php echo $this->get_field_id('order');?>" name="<?php echo $this->get_field_name('order'); ?>">
          	<?php foreach($orders as $order) :?>
          		<option value="<?php echo $order ?>" <?php echo ($orderBy === $order ? 'selected=""':'') ?>><?php echo ucfirst(_tr($order)) ?></option>
          	<?php endforeach; ?>
          </select>
        </p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'posts_number' ) ); ?>"><?php esc_attr_e( 'Results number', 'sd' ); ?>:</label> 
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'posts_number' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'posts_number' ) ); ?>" type="number" value="<?php echo esc_attr( $number ); ?>">
		</p>
		<p>
          <label for="<?php echo $this->get_field_id('post_title'); ?>"><?php _e('Custom title', 'sd'); ?>:</label>
          <select class="widefat" id="<?php echo $this->get_field_id('post_title');?>" name="<?php echo $this->get_field_name('post_title'); ?>">
          	<?php foreach($post_titles as $ptitle) :?>
          		<option value="<?php echo $ptitle ?>" <?php echo ($post_title === $ptitle ? 'selected=""':'') ?>><?php echo ucfirst(_tr($ptitle)) ?></option>
          	<?php endforeach; ?>
          </select>
        </p>

	<?php
	}
}
?>
