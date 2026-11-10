<?php if (soft_option('show_bottom_social') && !empty(soft_option('socials'))) :?>
    <div class="social-menu f-auto">
        <?php get_social();?>
    </div>
<?php endif;?>