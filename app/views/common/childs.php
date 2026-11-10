<?php 
    $term_meta = get_term_meta(get_queried_object_id(), 'category_meta', true);
    $childsIds = get_prop("childs", $term_meta, []);
    if(in_array("none", $childsIds)){
        return;
    }
    $term = get_queried_object();
    if(empty($childsIds)){
        $childsIds = get_term_children(get_queried_object_id(), $term->taxonomy);
    }
?>
<?php if(!empty($childsIds)):?>
    <ul class="childs f-row">
        <?php foreach($childsIds as $id):
            $child = get_term((int) $id); 
        ?>
            <?php if(!is_wp_error( $child ) && !empty($child)) :?>
                <li>
                    <a href="<?php echo get_category_link($child->term_id)?>" class="ellipsis">
                        <?php $child_meta = get_term_meta($child->term_id, 'category_meta', true);
                        if(!empty($child_meta["icon"])):?>
                        <span class="category-icon <?php echo 'icon-'.$child_meta["icon"] ?>">
                        </span>
                        <?php endif;?>
                        <span><?php echo $child->name; ?></span>
                    </a>
                </li>
            <?php endif;?>
        <?php endforeach;?>
    </ul>
<?php endif;?>