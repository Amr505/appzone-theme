<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

function soft_category_widget() {
	register_widget( 'CategoryWidget' );
}

add_action( 'widgets_init', 'soft_category_widget' );

class CategoryWidget extends WP_Widget {

	public function __construct(){
		$widget_ops = array( 'classname' => 'category_widget', 'description' => ''  );
		$control_ops = array( 'width' => 250, 'height' => 350, 'id_base' => 'category_widget' );
		parent::__construct( 'category_widget', THEME_NAME .' - '.__( 'Category Widget' , 'sd' ) , $widget_ops, $control_ops );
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
		$title 	= apply_filters('widget_title', $instance['title']);
		$display = !empty( $instance['display'] ) ? $instance['display'] : 'box';
		$show_count = !empty( $instance['show_count'] ) ? $instance['show_count'] : false;
		$hide_category_icon = !empty( $instance['hide_category_icon'] ) ? $instance['hide_category_icon'] : false;
		$icon = !empty( $instance['icon'] ) ? $instance['icon'] : '';
		$selected_cats = !empty( $instance['categories'] ) && is_array($instance['categories']) ? $instance['categories'] : [];
		if (empty($selected_cats)) return;
		$widget_container = '<div class="widget-container">';
		$header_code = '';
		if (!empty($instance['icon'])) {
			$header_code .= '<i class="bicon icon-'.$icon.'"></i>';
		}
		if (!empty($title)) {
			$blockTitleTag = soft_option("style.widget.title.heading", "h2");
			$header_code .= '<'.$blockTitleTag.' class="title">'.$title.'</'.$blockTitleTag.'>';
		}
		$widget_header = $before_title . $header_code. $after_title . $widget_container;
		$number 	= !empty($instance['number']) ? $instance['number'] : 5; // the number of categories to show
		$taxonomy 	= 'category'; // the taxonomy to display
		$args = array(
			'number' 	=> $number,
			'taxonomy'	=> $taxonomy
		);
		?>
		<?php echo $before_widget.$widget_header; ?>
			<ul class="clearfix display-<?php echo $display; ?>">
				<?php foreach($selected_cats as $cat):?>
					<?php $term = get_term((int) $cat);
						if(!is_wp_error($term) && $term && taxonomy_exists($term->taxonomy)):
						$class = $display == "box" ? "col-4" : "col-12"; 
						if((is_tax() || is_category()) && get_queried_object()->term_id === (int)$cat){
							$class .=' active';
						}
					?>
						<li class="<?php echo $class; ?>">
							<a href="<?php echo get_category_link($term->term_id)?>" title="<?php printf( __( "View all posts in %s", 'sd' ), $term->name ); ?>">
								<?php $category_meta = get_term_meta($term->term_id, 'category_meta', true);
								if(!empty($category_meta["icon"]) && !$hide_category_icon):?>
								<span class="category-icon <?php echo 'icon-'.$category_meta["icon"] ?>">
								</span>
								<?php endif;?>
								<?php echo $term->name; ?> 
								<?php if($show_count) :?>
								(<?php echo $term->count;?>)
								<?php endif;?>
							</a>
						</li>
							
					<?php endif;
					endforeach;?>
			</ul>
		<?php
			echo $after_widget;
			?>
			</div>
		<?php 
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
		$icon = !empty( $instance['icon'] ) ? $instance['icon'] : '';
		$selected_cats 	= ! empty( $instance['categories'] ) ? $instance['categories'] : [];
		$hide_category_icon = !empty( $instance['hide_category_icon'] ) ? true : false;
		$show_count = !empty( $instance['show_count'] ) ? true : false;
		$display = !empty( $instance['display'] ) ? $instance['display'] : "box";
		?>
		<p>
          <label for="<?php echo $this->get_field_id('title'); ?>"><?php _e('Title'); ?>:</label>
          <input class="widefat" id="<?php echo $this->get_field_id('title'); ?>" name="<?php echo $this->get_field_name('title'); ?>" type="text" value="<?php echo $title; ?>" />
        </p>
        <p>
          <input class="widefat" id="<?php echo $this->get_field_id('hide_category_icon'); ?>" name="<?php echo $this->get_field_name('hide_category_icon'); ?>" type="checkbox" <?php checked('1', $hide_category_icon)?> />
          <label for="<?php echo $this->get_field_id('hide_category_icon'); ?>"><?php _e('Hide Category icon', 'sd'); ?></label>
        </p>
        <p>
          <input class="widefat" id="<?php echo $this->get_field_id('show_count'); ?>" name="<?php echo $this->get_field_name('show_count'); ?>" type="checkbox" <?php checked('1', $show_count)?>/>
          <label for="<?php echo $this->get_field_id('show_count'); ?>"><?php _e('Show posts count', 'sd'); ?></label>
        </p>
        <p>
			<p><strong><?php _e('Display format', 'sd'); ?></strong></p>
			<?php foreach([["name" => __("List", "sd"), "value" => "list"], ["name" => __("Box", "sd"), "value" => "box"]] as $option) : ?>
			<p>
				<label for="<?php echo $this->get_field_id('display'); ?>">
					<input 
						class="widefat" 
						id="<?php echo $this->get_field_id('display'); ?>" 
						name="<?php echo $this->get_field_name('display'); ?>" 
						type="radio" 
						value="<?php echo $option["value"]; ?>" 
						<?php checked('1', $display == $option["value"])?>/>
					<label for="<?php echo $this->get_field_id('display'); ?>"><?php echo $option["name"]; ?></label>
				</label>
			</p>
			<?php endforeach;?>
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
			if(!is_wp_error($categories_obj)){
				foreach ($categories_obj as $cat) {
					$categories_tax[$cat->term_id] = $cat->name;
				  } 
			}
			if(!is_wp_error($category_obj)){
				foreach ($category_obj as $cat) {
					$category_tax[$cat->term_id] = $cat->name;
				}
			}
          	?>
          	<?php if (!empty($categories_tax)) :?>
				<p><strong><?php echo __('Software categories', 'sd'); ?></strong></p>
          		<?php foreach ($categories_tax as $key => $name): ?>
          		<p>
				<label for="<?php echo $this->get_field_id('categories').$key; ?>" name="<?php echo $this->get_field_name('categories'); ?>[]">
					<input 
						class="widefat" 
						id="<?php echo $this->get_field_id('categories').$key; ?>" 
						name="<?php echo $this->get_field_name('categories'); ?>[]" 
						type="checkbox" 
						value="<?php echo $key; ?>" 
						<?php checked('1', in_array($key, $selected_cats))?>/>
					<label for="<?php echo $this->get_field_id('categories').$key; ?>"><?php echo $name; ?></label>
				</label>
	          	</p>
	          <?php endforeach;?>
      		<?php endif;?>
          	<?php if (!empty($category_tax)) :?>
				<p><strong><?php echo __('Categories', 'sd'); ?></strong></p>
          		<?php foreach ($category_tax as $key => $name): ?>
          		<p>
				<label for="<?php echo $this->get_field_id('categories').$key; ?>" name="<?php echo $this->get_field_name('categories'); ?>[]">
					<input 
						class="widefat" 
						id="<?php echo $this->get_field_id('categories').$key; ?>" 
						name="<?php echo $this->get_field_name('categories'); ?>[]" 
						type="checkbox" 
						value="<?php echo $key; ?>" 
						<?php checked('1', in_array($key, $selected_cats))?>/>
					<label for="<?php echo $this->get_field_id('categories').$key; ?>"><?php echo $name; ?></label>
				</label>
	          	</p>
	          <?php endforeach;?>
      		<?php endif;?>
      	</div>
        </p>
		<p class="custom-field not-empty image">
			<span class="label"><?php echo __('Widget icon', 'sd') ?></span>
			<span class="button icon-picker" type="button" data-target="<?php echo esc_attr( $this->get_field_id( 'icon' ) ); ?>" data-preview="preview_<?php echo esc_attr( $this->get_field_id( 'icon' ) ); ?>">
				<span id="preview_<?php echo esc_attr( $this->get_field_id( 'icon' ) ); ?>" class="icon-<?php echo esc_attr( $icon ); ?>"></span>
			<input name="<?php echo esc_attr( $this->get_field_name( 'icon' ) ); ?>" type="hidden" id="<?php echo esc_attr( $this->get_field_id( 'icon' ) ); ?>" value="<?php echo esc_attr( $icon ); ?>">	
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
		$instance['hide_category_icon'] = strip_tags($new_instance['hide_category_icon']);
		$instance['display'] = strip_tags($new_instance['display']);
		$instance['show_count'] = strip_tags($new_instance['show_count']);
		$instance['icon'] = strip_tags( $new_instance['icon']);
		$instance['categories'] = esc_sql( $new_instance['categories'] );
		return $instance;
	}
}
