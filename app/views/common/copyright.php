<?php if(soft_option('copyright')): ?>
    <?php 
    $copyright_vars = array('%year%' , '%site%' , '%url%');
    $copyright_val  = array( date('Y') , get_bloginfo('name') , home_url() );
    $copyright  = str_replace( $copyright_vars , $copyright_val , soft_option( 'copyright' ));?>
    <?php if($copyright) :?>
    <span class="copyright f-auto">
        <?php echo htmlspecialchars_decode($copyright);?>
    </span>
    <?php endif; ?>
<?php endif; ?>