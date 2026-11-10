<?php if ( has_nav_menu( 'footer' ) ) :?>
    <div class="footer-menu f-auto">
    <?php wp_nav_menu( array(
        'theme_location' => 'footer',
        'walker' => new Soft_Custom_Menu(),
        'fallback_cb'    => false
        ));
    ?>
    </div>
<?php endif; ?>