<?php
$position = soft_option('info_position');
$is_side = $position === 'side';

?>
<div class="software-infos soft-slider<?php echo ($position !== 'side'? ' line-title' : '') ?> clearfix info-<?php echo($position) ?>">
	<?php if(!empty(soft_option('info_title'))): ?>
		<?php if($is_side): ?>
			<div class="widget-header">
				<div class="title pull-left"><h3><?php echo soft_option('info_title') . " " . soft_info("name") ?></h3>
				</div>
			</div>
		<?php else: ?>
		<p class="title"><?php echo soft_option('info_title') . " " . soft_info("name") ?></p>
		<?php endif; ?>
	<?php endif; ?>
	<div class="cols<?php echo ' '.soft_option('info_format'); ?><?php echo ($position === 'side' ? ' widget-container' : ''); ?>">
		<?php if(!empty(soft_option("specs"))):
            $unique = soft_rand(5);
        ?>
        <ul<?php echo (soft_option("info_format") == "slider" ? " class=\"scrollable\"" : ""); ?> id="<?php echo $unique?>">
            <?php foreach(soft_option("specs") as $spec):?>
            <li class="col-3 spec">
                <span class="spec-wrapper">
                    <span class="col-label">
                        <?php if(!empty($spec["icon"])): ?>
                        <i class="icon icon-<?php echo $spec["icon"] ?>"></i>
                        <?php endif; ?>
                        <span class="stitle"><?php echo $spec["title"] ?></span>
                    </span>
                    <?php $val = is_array(soft_info($spec["name"], '-')) ? join(" ،", (array)soft_info($spec["name"], [])) : soft_info($spec["name"], '-');?>
                    <span class="col-val ellipsis">
                        <?php if($spec["name"] === "author"):?>
                        <?php 
                            $link = soft_info("website");
                            $devName = soft_info("author", "-");
                            $target = " target=\"_blank\"";
                            $rel = " rel=\"nofollow\"";
                            if(!empty(soft_info("developer"))){
                                $term = get_term(soft_info("developer"), "developer" );
                                if(!is_wp_error($term) && !empty($term) && $term->name){
                                    $link = get_term_link($term);
                                    $devName = $term->name;
                                    $target = " ";
                                    $rel = " ";
                                }
                            }
                            if(!empty($link)){
                                echo "<a class=\"stitle\" href=\"".$link."\"".$target.$rel.">".$devName."</a>";
                            }
                            elseif(!empty($devName)){
                                echo "<span class=\"stitle\">".$devName."</span>";
                            }
                        ?>
                        <?php elseif($spec["name"] === "license"):?>
                        <span class="stitle"><?php _etr($val);?></span>
                        <?php else:?>
                        <span class="stitle"><?php echo $val;?></span>
                        <?php endif;?>
                    </span>
                </span>
            </li>
            <?php endforeach;?>
        </ul>
        <?php if(soft_option("info_format") == "slider"):?>
            <div class="scroll-control right"><span class="scroll-right icon-angle-right" data-target="<?php echo $unique?>"></span></div><div class="scroll-control left"><span class="scroll-left icon-angle-left" data-target="<?php echo $unique?>"></span></div>
        <?php endif;?>
		<?php endif;?>
	</div>
</div>
