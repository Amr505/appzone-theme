<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
    $categories = $this->categories;
 	if(!empty($categories)):
	    $this->partials('head');?>
        <ul class="block-content f-row align-start display-<?php echo $this->display; ?>">
            <?php 
                foreach($categories as $id): 
                $category = get_term((int) $id);
                if(!is_wp_error( $category ) && $category) :
                if($this->show_childs){
                    $childs = get_term_children($category->term_id, $category->taxonomy);
                }
            ?>
                <li <?php echo !empty($childs) ? "class=\"has-sub\"" : "" ?>>
                    <a href="<?php echo get_category_link($category->term_id)?>">
                        <?php $category_meta = get_term_meta($category->term_id, 'category_meta', true);
                        if(!empty($category_meta["icon"]) && $this->show_icon):?>
                        <span class="category-icon <?php echo 'icon-'.$category_meta["icon"] ?>">
                        </span>
                        <?php endif;?>
                        <?php echo $category->name; ?> 
                        <?php if($this->posts_count) :?>
                        (<?php echo $category->count;?>)
                        <?php endif;?>
                    </a>
                    <?php 
                        if(!empty($childs)) :
                    ?>
                        <ul class="sub">
                            <?php 
                                $count = 1;
                                foreach($childs as $id):
                                $child = get_term((int) $id); 
                                if(!is_wp_error( $child ) && $child && $count <= (int) $this->childs_number) :
                            ?>
                            <li>
                                <a href="<?php echo get_category_link($child->term_id)?>" class="ellipsis">
                                    <?php $child_meta = get_term_meta($child->term_id, 'category_meta', true);
                                    if(!empty($child_meta["icon"]) && $this->show_child_icon):?>
                                    <span class="category-icon <?php echo 'icon-'.$child_meta["icon"] ?>">
                                    </span>
                                    <?php endif;?>
                                    <?php echo $child->name; ?> 
                                    <?php if($this->posts_count) :?>
                                    (<?php echo $child->count;?>)
                                    <?php endif;?>
                                </a>
                            </li>
                            <?php 
                                endif;
                                $count++;
                            ?>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif;?>
                </li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>
	<?php $this->partials('footer'); ?>
    <?php endif; ?>
<?php wp_reset_query(); ?>