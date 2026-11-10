<?php $layout = soft_option('software_header.layout', 1)?>
<div class="software-header f-row<?php echo (post_option("cover.enable") ? " has-cover" : " no-cover") ?><?php echo " layout-" . $layout ;?>">
    <?php if($layout != 5) :?>
    <?php get_template_part( 'app/views/app/header/details');?>
    <?php endif; ?>
    <?php if(soft_info('license')):?>
        <span class="ribbon <?php echo soft_info('license') ?><?php echo ((!in_array("ribbon", soft_option("software_meta.desktop.elements")) ? " no-desk" : "") . (!in_array("ribbon", soft_option("software_meta.mobile.elements")) ? " no-mob" : "")) ?>"><?php _etr(soft_info('license'))?></span>
    <?php endif;?>
</div>
<?php if($layout == 5) :?>
    <div class="f-row layout-5">
    <?php get_template_part( 'app/views/app/header/details');?>
    </div>
<?php endif; ?>