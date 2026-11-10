<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
	global $block;
	if (!empty($block['banner']) || !empty($block['custom_banner'])) :?>
		<div class="block ad block_ad">
			<div class="ad-content">
				<?php if(!empty($block['banner'])): ?>
				<div class="adsbygoogle"><?php echo htmlspecialchars_decode($block['banner'])?></div>
				<?php else: ?>
					<?php echo htmlspecialchars_decode($block['custom_banner'])?>
				<?php endif; ?>
			</div>
		</div>
	<?php endif;?>