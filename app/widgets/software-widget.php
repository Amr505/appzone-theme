<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

add_action( 'widgets_init', 'software_widget_box' );
function software_widget_box() {
	register_widget( 'SoftwareWidget' );
}
class SoftwareWidget extends WP_Widget {

	public function __construct(){
		$widget_ops 	= array( 'classname' => 'software_widget' );
		$control_ops 	= array( 'width' => 250, 'height' => 350, 'id_base' => 'software_widget' );
		parent::__construct( 'software_widget',THEME_NAME .' - '.__( 'Software widget' , 'sd' ) , $widget_ops, $control_ops );
	}

	public function widget( $args, $instance ) {
		extract( $args );
		global $software;
		$title 		= apply_filters('widget_title', $instance['title'] );
		$icon = !empty( $instance['icon'] ) ? $instance['icon'] : '';
		$hide_title = !empty( $instance['hide_title'] ) ? true : false;
		$hide_icon = !empty( $instance['hide_icon'] ) ? true : false;
		$posts_number = $instance['posts_number'] ?? 5;
		$orderBy = $instance['order'] ?? 'recent';
		$post_title = $instance['post_title'] ?? 'software_name';
		$widget_container = '<div class="widget-container pa0">';
		$icon_code = '';
		if ($icon && !$hide_icon) {
			$icon_code = '<div class="bicon icon-'.$icon.'"></div>';
		}
		$blockTitleTag = soft_option("style.widget.title.heading", "h2");
		$widget_header = $before_title.  $icon_code  . '<'.$blockTitleTag.' class="title">'.$title. '</'.$blockTitleTag.'>' . $after_title.$widget_container;
		if ($hide_title) $widget_header = $widget_container;
		?>
		<?php echo $before_widget.$widget_header;
			$post_types = ['software'];
			if(soft_option('enable_soft_info')){
				$post_types[] = 'post';
			}
			if(soft_option('soft_info_page')){
				$post_types[] = 'page';
			}
			$softwares = soft_query([
				"type"	=> $post_types,
				"order" => $orderBy, 
				"perPage" => $posts_number
			]);
		?>
		<div class="block-content">
		<ul>
			<?php if( $softwares->have_posts() ):?>
			<?php 
				global $get_meta;
				$original_meta = $get_meta;
				$titleTag = soft_option("style.widget.post.title.heading", "h3");
				while ( $softwares->have_posts() ) : $softwares->the_post();
				$get_meta = get_post_custom(get_the_ID());
				?>
					<li class="soft mh100 pa10">
						<a class="soft-target" href="<?php the_permalink(); ?>" title="<?php echo get_the_title( ) ?>"><span class="hideable"><?php echo get_the_title( ) ?></span></a>
						<div class="list f-row">
							<?php if(soft_info('logo') || has_post_thumbnail()):?>
							<picture class="sq70">
								<?php if(soft_option('lazy_loading') && soft_option('lazy_background')): ?>
								<img class="lazyload cover" <?php echo soft_placeholder()?> src="<?php echo soft_option('lazy_background'); ?>" data-original="<?php echo soft_info('logo', null) ?? get_the_post_thumbnail_url(null, 'software-logo-medium' ) ?>" width="60" height="60">
								<?php else:?>
								<img class="cover sq70" <?php echo soft_placeholder()?> src="<?php echo soft_info('logo', null) ?? get_the_post_thumbnail_url(null, 'software-logo-medium' ) ?>" width="60" height="60" alt="<?php echo get_the_title( ) ?>">
								<?php endif;?>
							</picture>
							<?php endif;?>
							<div class="soft-infos p-r-10<?php echo (!soft_info('logo') ? ' no-thumb' : '');?>">
								<<?php echo $titleTag?> class="soft-title">
									<a href="<?php the_permalink(); ?>">
										<?php echo(($post_title === 'software_name' || $post_title === 'default') && !empty(soft_info('name', false)) ? soft_info('name') : get_the_title( )) ?>
									</a>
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
		$instance['hide_icon'] = strip_tags($new_instance['hide_icon']);
		$instance['icon'] = ( ! empty( $new_instance['icon'] ) ) ? strip_tags( $new_instance['icon'] ) : '';
		$instance['posts_number'] = strip_tags($new_instance['posts_number']);
		$instance['post_title'] = strip_tags( $new_instance['post_title'] );
		$instance['order'] = strip_tags( $new_instance['order'] );
		cache()->flush();
		return $instance;
	}

	public function form( $instance ) {
		$defaults = array( 'title' =>__( 'Latest software' , 'sd') );
		$instance = wp_parse_args( (array) $instance, $defaults );
		$icon = $instance['icon'] ?? '';
		$orderBy 	= $instance['order'] ?? 'recent';
		$hide_title = !empty($instance['hide_title']) ? 'checked="checked"' : '';
		$hide_icon = !empty( $instance['hide_icon'] ) ? true : false;
		$number = !empty($instance['posts_number'])?$instance['posts_number']:5;
		$post_title = !empty($instance['post_title']) ? $instance['post_title'] : 'default';
		$orders = ['recent', 'popular', 'rand'];
		$post_titles = ['default', 'software_name', 'post_title'];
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
          <input class="widefat" id="<?php echo $this->get_field_id('hide_icon'); ?>" name="<?php echo $this->get_field_name('hide_icon'); ?>" type="checkbox" <?php echo ($hide_icon === true ? 'checked=""': '') ; ?>" />
          <label for="<?php echo $this->get_field_id('hide_icon'); ?>"><?php _e('Hide icon', 'sd'); ?>:</label>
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
          <label for="<?php echo $this->get_field_id('post_title'); ?>"><?php _e('Custom title', 'sd'); ?>:</label>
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