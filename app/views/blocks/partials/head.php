<?php $icon = get_meta("header.icon.code", $this->style);
	$titleTag = get_prop("header.title.heading", $this->style, "h2");
?>
<div class="block<?php $this->getStringCls() ?>">
	<div class="block__inner">
		<?php if($this->title): ?>
		<div class="block-header f-row">
			<?php if ( !empty($icon)): ?>
			<div class="bicon icon-<?php echo $icon?>">
			</div>
			<?php endif;?>
			<<?php echo $titleTag ?>>
				<?php if($this->link()): ?>
				<a href="<?php echo $this->link() ?>"><?php echo $this->title ; ?></a>
				<?php else: ?>
				<?php echo $this->title ; ?>
				<?php endif; ?>
			</<?php echo $titleTag ?>>
			<?php if($this->link() && $this->get('enable_more')): ?>
			<a href="<?php echo $this->link(); ?>" class="more" style="border-color:<?php echo esc_attr(soft_color_map(soft_option("theme_skin")));?>"><?php echo __('More', 'sd') ?></a>
			<?php endif;?>
		</div>
		<?php echo $this->afterHead ?>
		<?php endif; ?>