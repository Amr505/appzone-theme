<?php 
    $text = post_option("notes.text");
    if(!empty($text)):
?>
<div class="notes alert <?php echo post_option("notes.type") ?>">
        <?php if($icon = post_option("notes.icon")) :?>
            <i class="icon-<?php echo $icon?>"></i>
        <?php endif;?>
    <?php echo $text ?>
</div>
<?php endif;?>