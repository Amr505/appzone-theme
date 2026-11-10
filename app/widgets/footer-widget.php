<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

add_action( 'widgets_init', 'soft_footer_widget_box' );
function soft_footer_widget_box() {
	register_widget( 'FooterPostWidget' );
}
class FooterPostWidget extends WP_Widget {

	public function __construct(){
		$widget_ops 	= array( 'classname' => 'footer_widget' );
		$control_ops 	= array( 'width' => 250, 'height' => 350, 'id_base' => 'footer_widget' );
		parent::__construct( 'footer_widget',THEME_NAME .' - '.__( 'Footer Post widget' , 'sd' ) , $widget_ops, $control_ops );
	}

	public function widget( $args, $instance ) {
		extract( $args );
		$title 		= apply_filters('widget_title', $instance['title'] );
		$posts_number = $instance['posts_number'] ?? 5;
		$orderBy = $instance['order'] ?? 'recent';
		$post_type = $instance['type'] ?? 'software';
		$post_title = $instance['post_title'] ?? 'software_name';
		$widget_container = '<div class="widget-container pa0">';
		$widget_header = '<div class="widget-header">'. $before_title . $title.'</div>' . $after_title.$widget_container;
		 echo $before_widget.$widget_header;
			$articles = soft_query(['post', 'software'], $orderBy, $posts_number, false, false, [], $post_type);
		?>
		<ul>
			<?php 
				global $get_meta; 
				$original_meta = $get_meta; 
				while ( $articles->have_posts() ) : $articles->the_post(); 
					$get_meta = get_post_custom(get_the_ID());
				?>
				<li>
					<a href="<?php the_permalink(); ?>"><?php echo($post_title === 'software_name' && $post_type === 'software' ? soft_info('name') : get_the_title( )) ?></a>
				</li>
			<?php endwhile;?>
			<?php 
				$get_meta = $original_meta; ?>
		</ul>
		<?php
			echo $after_widget;
			?>
			</div>
		<?php 
	}

	public function update( $new_instance, $old_instance ) {
		$instance = $old_instance;
		$instance['title'] 	= strip_tags( $new_instance['title'] );
		$instance['posts_number'] 	= strip_tags( $new_instance['posts_number'] );
		$instance['type'] = strip_tags( $new_instance['type'] );
		$instance['post_title'] = strip_tags( $new_instance['post_title'] );
		$instance['order'] = strip_tags( $new_instance['order'] );
		cache()->flush();
		return $instance;
	}

	public function form( $instance ) {
		$defaults = array( 'title' =>__( 'Recent softwares' , 'sd') );
		$instance = wp_parse_args( (array) $instance, $defaults );
		$orderBy 	= $instance['order'] ?? 'recent';
		$number = !empty($instance['posts_number'])?$instance['posts_number']:5;
		$post_title = !empty($instance['post_title']) ? $instance['post_title'] : 'default';
		$post_type = !empty($instance['type']) ? $instance['type'] : 5;
		$orders = ['recent', 'popular', 'rand'];
		$post_types = ['software', 'post'];
		$post_titles = ['default', 'software_name'];
		?>
		<p>
			<label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php _e( 'Title' , 'sd') ?>:</label>
			<input id="<?php echo $this->get_field_id( 'title' ); ?>" name="<?php echo $this->get_field_name( 'title' ); ?>" value="<?php if( !empty($instance['title']) ) echo $instance['title']; ?>" class="widefat" type="text" />
		</p>
		<p>
          <label for="<?php echo $this->get_field_id('type'); ?>"><?php _e('Post type', 'sd'); ?>:</label>
          <select class="widefat" id="<?php echo $this->get_field_id('type');?>" name="<?php echo $this->get_field_name('type'); ?>">
          	<?php foreach($post_types as $type) :?>
          		<option value="<?php echo $type ?>" <?php echo ($post_type === $type ? 'selected=""':'') ?>><?php echo ucfirst(_tr($type)) ?></option>
          	<?php endforeach; ?>
          </select>
        </p>
		<p>
          <label for="<?php echo $this->get_field_id('post_title'); ?>"><?php _e('Post title', 'sd'); ?>:</label>
          <select class="widefat" id="<?php echo $this->get_field_id('post_title');?>" name="<?php echo $this->get_field_name('post_title'); ?>">
          	<?php foreach($post_titles as $ptitle) :?>
          		<option value="<?php echo $ptitle ?>" <?php echo ($post_title === $ptitle ? 'selected=""':'') ?>><?php echo ucfirst(_tr($ptitle)) ?></option>
          	<?php endforeach; ?>
          </select>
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
	<?php
	}
}
?>