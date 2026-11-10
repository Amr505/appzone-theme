<?php if(soft_option('enable_reference') && !empty(soft_post_option('references')) && is_array(soft_post_option('references'))):?>
<div class="sharing references line-title clearfix">
	<?php if(!empty(soft_option('faq_title'))): ?>
	<h2 class="title"><?php echo soft_option('soft_references_title') ?></h2>
	<?php endif; ?>
	<ol>
		<?php foreach(soft_post_option('references') as $reference):?>
		<li><a href="<?php echo $reference['link'] ?>" target="_blank" rel="nofollow noopener"><?php echo $reference['title'] ?></a>
		</li>
		<?php endforeach;?>
	</ol>
</div>
<?php endif;?>