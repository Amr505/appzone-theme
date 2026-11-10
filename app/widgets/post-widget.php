<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

add_action( 'widgets_init', 'post_widget_box' );
function post_widget_box() {
	register_widget( 'PostWidget' );
}
class PostWidget extends WP_Widget {

	public function __construct(){
		$widget_ops 	= array( 'classname' => 'post_widget' );
		$control_ops 	= array( 'width' => 250, 'height' => 350, 'id_base' => 'post_widget' );
		parent::__construct( 'post_widget',THEME_NAME .' - '.__( 'Post widget' , 'sd' ) , $widget_ops, $control_ops );
	}

	public function widget( $args, $instance ) {
		extract( $args );

		$title 		= apply_filters('widget_title', $instance['title'] );
		$icon = $instance['icon'] ?? '';
		$hide_title = !empty( $instance['hide_title'] ) ? true : false;
		$hide_icon = $instance['hide_icon'] ?? false;
		$posts_number = $instance['posts_number'] ?? 5;
		$orderBy = $instance['order'] ?? 'recent';
		$post_title = $instance['post_title'] ?? 'post_title';
		$widget_container = '<div class="widget-container">';
		$icon_code = '';
		if ($icon && !$hide_icon) {
			$icon_code = '<div class="bicon icon-'.$icon.'"></div>';
		}
		$blockTitleTag = soft_option("style.widget.title.heading", "h2");
		$widget_header = $before_title.  $icon_code  . '<'.$blockTitleTag.' class="title">'.$title. '</'.$blockTitleTag.'>' . $after_title.$widget_container;
		if ($hide_title) $widget_header = $widget_container;
		?>
		<?php 
			echo $before_widget.$widget_header; 
			
			$articles = soft_query([
				"type"	=> ['post'],
				"order" => $orderBy, 
				"perPage" => $posts_number,
				"software" => false
			]);
		?>
		<div class="block-content">
		<ul>
			<?php if( $articles->have_posts() ):?>
			<?php 
				global $get_meta;
				$original_meta = $get_meta;
				while ( $articles->have_posts() ) : $articles->the_post(); 
					$get_meta = get_post_custom(get_the_ID());?>
				<li class="post softs-list">
					<div class="list f-row">
						<a class="soft-target" href="<?php the_permalink(); ?>" title="<?php echo get_the_title( ) ?>"><span class="hideable"><?php echo get_the_title( ) ?></span></a>
						<?php if(has_post_thumbnail()):?>
						<picture class="cover">
							<?php if(soft_option('lazy_loading') && soft_option('lazy_loading') && soft_option('lazy_background')) :?>
							<img class="lazyload" <?php echo soft_placeholder()?> src="<?php echo soft_option('lazy_background'); ?>" data-original="<?php echo get_the_post_thumbnail_url( '','soft-image-medium' ) ?>" width="75" height="55">
							<?php else:?>
							<img <?php echo soft_placeholder()?> src="<?php echo get_the_post_thumbnail_url( '','soft-image-medium' ) ?>" width="75" height="55" class="radius-5" alt="<?php echo get_the_title( ) ?>">
							<?php endif;?>
						</picture>
						<?php endif;?>
						<div class="soft-infos p-r-10">
							<p class="excerpt">
								<?php echo($post_title === 'post_title' ?  get_the_title( ): soft_block_excerpt(false, 15)) ?>
							</p>
							<p class="block-meta clearfix">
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
		</div>
		<?php
			echo $after_widget;
			?>
			</div>
		<?php 
	}

	public function update( $new_instance, $old_instance ) {
		$instance = $old_instance;
		$instance['title'] 	= strip_tags( $new_instance['title'] );
		$instance['hide_title'] = strip_tags($new_instance['hide_title']);
		$instance['icon'] = ( ! empty( $new_instance['icon'] ) ) ? strip_tags( $new_instance['icon'] ) : '';
		$instance['posts_number'] 	= strip_tags( $new_instance['posts_number'] );
		$instance['post_title'] = strip_tags( $new_instance['post_title'] );
		$instance['order'] = strip_tags( $new_instance['order'] );
		cache()->flush();
		return $instance;
	}

	public function form( $instance ) {
		$defaults = array( 'title' =>__( 'Latest articles' , 'sd') );
		$instance = wp_parse_args( (array) $instance, $defaults );
		$icon  = $instance['icon'] ?? '';
		$orderBy 	= $instance['order'] ?? 'recent';
		$hide_title = !empty($instance['hide_title']) ? 'checked="checked"' : '';
		$number = !empty($instance['posts_number'])?$instance['posts_number']:5;	
		$post_title = !empty($instance['post_title']) ? $instance['post_title'] : 'default';
		$orders = ['recent', 'popular', 'rand'];
		$post_titles = ['default', 'excerpt', 'post_title'];
		?>
		<p>
			<label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php _e( 'Title' , 'sd') ?>:</label>
			<input id="<?php echo $this->get_field_id( 'title' ); ?>" name="<?php echo $this->get_field_name( 'title' ); ?>" value="<?php if( !empty($instance['title']) ) echo $instance['title']; ?>" class="widefat" type="text" />
		</p>
		<p>
          <label for="<?php echo $this->get_field_id('hide_title'); ?>"><?php _e('Hide Title', 'sd'); ?>:</label>
          <input class="widefat" id="<?php echo $this->get_field_id('hide_title'); ?>" name="<?php echo $this->get_field_name('hide_title'); ?>" type="checkbox" <?php echo $hide_title; ?>" />
        </p>
		<p>
          <label for="<?php echo $this->get_field_id('order'); ?>"><?php _e('Order by', "sd"); ?>:</label>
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
          <label for="<?php echo $this->get_field_id('post_title'); ?>"><?php _e('Post title', 'sd'); ?>:</label>
          <select class="widefat" id="<?php echo $this->get_field_id('post_title');?>" name="<?php echo $this->get_field_name('post_title'); ?>">
          	<?php foreach($post_titles as $ptitle) :?>
          		<option value="<?php echo $ptitle ?>" <?php echo ($post_title === $ptitle ? 'selected=""':'') ?>><?php echo ucfirst(_tr($ptitle)) ?></option>
          	<?php endforeach; ?>
          </select>
        </p>
		<p class="custom-field not-empty image">
			<span class="label"><?php echo __('Widget icon', 'sd') ?></span>
			<span class="button icon-picker" type="button" data-target="<?php echo esc_attr( $this->get_field_id( 'icon' ) ); ?>" data-preview="preview_<?php echo esc_attr( $this->get_field_id( 'icon' ) ); ?>">
				<span id="preview_<?php echo esc_attr( $this->get_field_id( 'icon' ) ); ?>" class="icon-<?php echo esc_attr( $icon ); ?>"></span>
			<input name="<?php echo esc_attr( $this->get_field_name( 'icon' ) ); ?>" type="hidden" id="<?php echo esc_attr( $this->get_field_id( 'icon' ) ); ?>" value="<?php echo esc_attr( $icon ); ?>">	
		</p>
	<?php
	}
}
?>