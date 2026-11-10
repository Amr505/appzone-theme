<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

##ASD 300*600 ------------------------------------------ #
add_action( 'widgets_init', 'ad_auto_widget' );
function ad_auto_widget() {
	register_widget( 'AdsWidget' );
}

class AdsWidget extends WP_Widget {

	public function __construct(){
		$widget_ops = array( 'classname' => 'ad_widget', 'description' => __('Width: 300px, Height: auto', 'sd')  );
		$control_ops = array( 'width' => 300, 'height' => 350, 'id_base' => 'ad_widget' );
		parent::__construct( 'ad_widget', THEME_NAME .' - '.__( 'Responsive ad 300*auto' , 'sd' ) , $widget_ops, $control_ops );
	}

	public function widget( $args, $instance ) {
		extract( $args );
		$title 	= apply_filters('widget_title', $instance['title'] );
		$icon = !empty( $instance['icon'] ) ? $instance['icon'] : '';
		$hide_title = !empty( $instance['hide_title'] ) ? true : false;
		$hide_icon = !empty( $instance['hide_icon'] ) ? true : false;
		$ad = !empty($instance['ad_code']) ? htmlspecialchars_decode($instance['ad_code']):'';
		$widget_container = '<div class="widget-container pa0">';
		$icon_code = '';
		if ($icon && !$hide_icon) {
			$icon_code = '<div class="bicon icon-'.$icon.'"></div>';
		}
		$widget_header = '<div class="widget-header">'. $before_title . $icon_code . $title. '</div>' . $after_title.$widget_container;
		if ($hide_title) $widget_header = $widget_container;
		?>
		<?php echo $before_widget.$widget_header;?>
		<div class="ad">
			<?php echo $ad; ?>
		</div>
	<?php echo $after_widget; ?>
		</div>
	<?php 
	}

	public function update( $new_instance, $old_instance ) {
		$instance = $old_instance;
		$instance['title'] = strip_tags( $new_instance['title'] );
		$instance['hide_title'] = strip_tags( $new_instance['hide_title'] );
		$instance['hide_icon'] = strip_tags( $new_instance['hide_icon'] );
		$instance['ad_code'] =  htmlspecialchars($new_instance['ad_code'] );
		$instance['icon'] = ( ! empty( $new_instance['icon'] ) ) ? strip_tags( $new_instance['icon'] ) : '';
		cache()->flush();
		return $instance;
	}

	public function form( $instance ) {
		$empty = get_stylesheet_directory_uri().'/assets/images/empty.png';
		$defaults = array( 'title' => __('Advertisement', 'sd') );
		$instance = wp_parse_args( (array) $instance, $defaults );
		$icon  = ! empty( $instance['icon'] ) ? $instance['icon'] : $empty;
		$preview = !empty($icon) ? $icon : $empty;
		$hide_title = !empty($instance['hide_title']) ? 'checked="checked"' : '';
		$hide_title = !empty($instance['hide_icon']) ? 'checked="checked"' : '';
		$ad_code = !empty($instance['ad_code']) ? htmlspecialchars_decode($instance['ad_code']) : '';
		 ?>
		<p>
			<label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php _e( 'Title' , 'sd') ?>:</label>
			<input name="<?php echo $this->get_field_name( 'title' ); ?>" value="<?php if( !empty( $instance['title'] ) ) echo $instance['title']; ?>" class="widefat" type="text" />
		</p>
		<p>
          <label for="<?php echo $this->get_field_id('hide_title'); ?>"><?php _e('Hide Title', 'sd'); ?>:</label>
          <input class="widefat" name="<?php echo $this->get_field_name('hide_title'); ?>" type="checkbox" <?php echo $hide_title; ?>" />
        </p>
		<p>
          <label for="<?php echo $this->get_field_id('hide_icon'); ?>"><?php _e('Hide Icon', 'sd'); ?>:</label>
          <input class="widefat" name="<?php echo $this->get_field_name('hide_icon'); ?>" type="checkbox" <?php echo $hide_icon; ?>" />
        </p>
		<p>
			<label for="<?php echo $this->get_field_id( 'ad_code' ); ?>"><?php _e( 'Ad code' , 'sd') ?>:</label>
			<textarea name="<?php echo $this->get_field_name( 'ad_code' ); ?>" class="widefat" ><?php echo $ad_code; ?></textarea> 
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