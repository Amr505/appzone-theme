<div class="page-content error-page block__inner">
	<h1 class="title"><?php _e( 'Not Found!', 'sd' ); ?></h1>
	<p><?php _e( 'It looks like nothing was found at this location. Maybe try a search?', 'sd' ); ?></p>
	<div class="e-search">
		<?php if(soft_option('enable_ajax_search')): ?>
		<button class="e-search-button icon-search" type="submit"></button>
		<?php else: get_search_form();?>
		<?php endif;?>
	</div>
</div>