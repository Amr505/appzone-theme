<?php
if ( post_password_required() ) {
	return;
}
function remove_website_field($fields) {
    unset($fields['url']);
	return $fields;
}
add_filter('comment_form_default_fields', 'remove_website_field');
if((soft_option('enable_comments') && comments_open()) || have_comments()):
?>
<div id="comments" class="block">
	<div class="block__inner">
		<div class="block-header f-row" style="border-color:<?php echo esc_attr(soft_option('comment_color'));?>">
			<?php if ( !empty(soft_option('comment_icon'))): ?>
			<div class="bicon pull-left icon-<?php echo soft_option('comment_icon')?>" style="background-color:<?php echo esc_attr(soft_option('comment_color'));?>">
			</div>
			<?php endif;?>
			<h2 style="color:<?php echo esc_attr(soft_option('comment_color'));?>"><?php _etr(soft_option('comment_title')) ?></h2>
			<div class="more" style="border-color:<?php echo esc_attr(soft_option('comment_color'));?>"><?php comments_number( '0', '1' , '%');?>
			</div>
		</div>
		<div class="c-form">
			<div class="block-content">
				<div class="block-container clearfix">
					<?php $comments_args = array(
				        'title_reply'		=>	'',
				        'comment_field' => '<p class="comment-form-comment pull-right pal-20"><textarea id="comment" name="comment" aria-required="true" placeholder="'._tr('Write comment here').'..."></textarea></p>',
					); comment_form($comments_args); ?>
				</div>
			</div>
		</div>
		<?php if ( have_comments() ) : ?>
		<div class="space-bordred"></div>
		<div id="comments-box">
			<div class="replies">
				<?php $comments_by_type = separate_comments($comments); ?>
				<?php if ( !empty($comments_by_type['comment']) ) : ?>
					<ul class="commentlist append-list" id="list-container">
						<?php
							$args = array(
								'status'  => 'approve',
								'post_id' => get_queried_object_id(),
								'paged' => soft_comment_page(),
								'number' => get_option('comments_per_page')
							);
							$comments = get_comments($args);
							$comment_order = get_option( 'comment_order' );
							if ( 'desc' === $comment_order ) {
								$comments = array_reverse( $comments );
							}
							wp_list_comments([
								'page' => soft_comment_page(),
								"callback" => "soft_comments"
							], $comments);
						?>
					</ul>
					<?php if( get_comment_pages_count() > 1):?>
						<?php soft_pagination([
							"post_type"	=>	"comment",
							"id"	    =>	get_queried_object_id(),
							"meta"		=>	"comment",
							"type"		=>	soft_option("comment.pagination", "next-prev")
						]);?>
					<?php endif; ?> 
				<?php endif; ?> 
				<?php $comment_counter = 0 ; ?>
			</div>
		</div><!-- #comments-box -->
		<?php 
			$soft = [
			'ajaxurl' 		=> site_url('wp-admin/admin-ajax.php'),
			];
			echo '<script>var soft = '.wp_json_encode($soft).'</script>';
		?>
		<?php endif; ?>
	</div>
</div>
<div class="space"></div>
<?php endif;?>