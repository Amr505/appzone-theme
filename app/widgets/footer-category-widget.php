<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

function soft_footer_category_widget() {
	register_widget( 'CategoryFooterWidget' );
}
add_action( 'widgets_init', 'soft_footer_category_widget' );

class CategoryFooterWidget extends WP_Widget {

	public function __construct(){
		$widget_ops = array( 'classname' => 'footer_category_widget', 'description' => ''  );
		$control_ops = array( 'width' => 250, 'height' => 350, 'id_base' => 'footer_category_widget' );
		parent::__construct( 'footer_category_widget', THEME_NAME .' - '.__( 'Footer Category Widget' , 'sd' ) , $widget_ops, $control_ops );
	}

	/**
	 * Front-end display of widget.
	 *
	 * @see WP_Widget::widget()
	 *
	 * @param array $args     Widget arguments.
	 * @param array $instance Saved values from database.
	 */
	public function widget( $args, $instance ) {
		extract( $args );
		$title 	= apply_filters('widget_title', $instance['title'] );
		$selected_cats = !empty( $instance['categories'] ) && is_array($instance['categories']) ? $instance['categories'] : [];
		if (empty($selected_cats)) return;
		$widget_container = '<div class="widget-container pa0">';
		$widget_header = '<div class="widget-header">'. $before_title . $title.'</div>' . $after_title.$widget_container;
		?>
		<?php echo $before_widget.$widget_header;
		// the number of categories to show
		$taxonomy 	= 'category'; // the taxonomy to display
		$args = array(
			'taxonomy'	=> $taxonomy
		);
 
		// retrieves an array of categories or taxonomy terms
		$cats = get_categories($args);
		?>
			<ul class="clearfix">
				<?php foreach($selected_cats as $cat):?>
				<?php $term = get_term((int) $cat);
					$class = 'tax'; if((is_tax() || is_category()) && get_queried_object()->term_id === (int)$cat) $class .=' active';?>
					<li class="<?php echo $class; ?>">
						<a href="<?php echo get_category_link($term->term_id)?>" title="<?php printf( __( "View all posts in %s", 'sd' ), $term->name ); ?>">
						<?php echo $term->name; ?></a></li>
				<?php endforeach;?>
			</ul>
	  	</div>
		<?php
			echo $after_widget;
	}

	/**
	 * Back-end widget form.
	 *
	 * @see WP_Widget::form()
	 *
	 * @param array $instance Previously saved values from database.
	 */
	public function form( $instance ) {
		$title = ! empty( $instance['title'] ) ? esc_attr($instance['title']) : '';
		$selected_cats 	= ! empty( $instance['categories'] ) ? $instance['categories'] : [];
		?>
		<p>
          <label for="<?php echo $this->get_field_id('title'); ?>"><?php _e('Title'); ?>:</label>
          <input class="widefat" id="<?php echo $this->get_field_id('title'); ?>" name="<?php echo $this->get_field_name('title'); ?>" type="text" value="<?php echo $title; ?>" />
        </p>
        <p>
          <label for="<?php echo $this->get_field_id('categories'); ?>"><?php _e('Check categories to display', 'sd'); ?>:</label>
          <div class="categories_list">
          	<?php
          	$args = array(
				'hide_empty'    => false,
				'hierarchical'    => true
			);
			$categories_tax = []; 
			$category_tax = []; 
			$categories_obj = get_terms(['categories'], $args);
			$category_obj = get_terms(['category'], $args);
			foreach ($categories_obj as $cat) {
				$categories_tax[$cat->term_id] = $cat->name;
          	} 
          	foreach ($category_obj as $cat) {
				$category_tax[$cat->term_id] = $cat->name;
          	}
          	?>
          	<?php if (!empty($categories_tax)) :?>
				<p><strong><?php echo __('Software categories', 'sd'); ?></strong></p>
          		<?php foreach ($categories_tax as $key => $name): ?>
          		<p>
	          	<input class="widefat" id="<?php echo $this->get_field_id('categories').$key; ?>" name="<?php echo $this->get_field_name('categories'); ?>[]" type="checkbox" value="<?php echo $key; ?>" <?php echo in_array($key, $selected_cats) ? 'checked="checked"' : ''; ?>/>
	          	<span><?php echo $name; ?></span>
	          	</p>
	          <?php endforeach;?>
      			<?php endif;?>
          		<?php if (!empty($category_tax)) :?>
				<p><strong><?php echo __('Categories', 'sd'); ?></strong></p>
          		<?php foreach ($category_tax as $key => $name): ?>
          		<p>
	          	<input class="widefat" id="<?php echo $this->get_field_id('categories').$key; ?>" name="<?php echo $this->get_field_name('categories'); ?>[]" type="checkbox" value="<?php echo $key; ?>" <?php echo in_array($key, $selected_cats) ? 'checked="checked"' : ''; ?>/>
	          	<span><?php echo $name; ?></span>
	          	</p>
	          	<?php endforeach;?>
      			<?php endif;?>
      	   </div>
        </p>
		<?php 
	}

	/**
	 * Sanitize widget form values as they are saved.
	 *
	 * @see WP_Widget::update()
	 *
	 * @param array $new_instance Values just sent to be saved.
	 * @param array $old_instance Previously saved values from database.
	 *
	 * @return array Updated safe values to be saved.
	 */
	public function update( $new_instance, $old_instance ) {
		$instance = array();
		$instance['title'] = strip_tags($new_instance['title']);
		$instance['categories'] = esc_sql( $new_instance['categories'] );
		cache()->flush();
		return $instance;
	}
}
