<?php 
$type = get_soft_post_type();
$faqs = $type == "software" ? soft_info("faq") : post_option('faq');
$title = soft_option($type."_faq_title", __("Frequently Asked Questions", "sd"));
?>
<?php if(soft_option($type."_faq_block") && !empty($faqs) && is_array($faqs)):?>
<div class="<?php echo (!empty($title) ? "sharing references line-title clearfix " : "")?>soft-faq-block">
	<?php if(!empty($title)): ?>
	<h2 class="title"><?php echo $title; ?></h2>
	<?php endif; ?>
	<?php 
	$count = 0;
	foreach($faqs as $faq):
		$count++;
	?>
	<div class="faq-section">
		<a class="faq-question question icon-angle-down" href="#" aria-expanded="false" id="faq-question-<?php echo $count?>" aria-controls="faq-answer-<?php echo $count?>"><?php echo $faq["question"] ?></a>
		<p class="faq-answer answer"><?php echo $faq["answer"] ?></p>
	</div>
	<?php endforeach;?>
</div>
<?php endif;?>