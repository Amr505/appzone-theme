
<?php if(!empty(soft_option("download.socials"))):?>
    <div class="following f-row">
        <?php foreach(soft_option("download.socials") as $social):
            $btnCss = "background:".get_prop("background", $social, "#fff").";";
            if($height = get_prop("height", $social, false)){
                $btnCss .= "height:".$height."px;";
            }
            $titleCss = null;
            $titleCss .= "color:".get_prop("title.color", $social, "#4B5054").";";
            $titleCss .= "font-size:".get_prop("title.size", $social, 15)."px;";
            $iconCss = null;
            $iconCss .= "color:".get_prop("icon.color", $social, "#4B5054").";";
            $iconCss .= "font-size:".get_prop("icon.size", $social, 15)."px;";
        ?>
            <?php if(get_prop("link", $social, false)): ?>
                <div class="follow-wrapper" style="<?php echo "width:".get_prop("width", $social, "50%").";"?>">
                    <a class="follow <?php echo get_prop("template", $social)?>" style="<?php echo $btnCss?>" href="<?php echo get_prop("link", $social)?>"<?php echo (get_prop("target", $social, true) ? " target=\"_blank\"" : "")?><?php echo (!empty(get_prop("title.text", $social)) ? " title=\"".get_prop("title.text", $social)."\"" : "")?>>
                        <?php if(get_prop("icon.code", $social, false)):?>
                            <i class="icon icon-<?php echo get_prop("icon.code", $social)?>"style="<?php echo $iconCss?>"></i>
                        <?php endif;?>
                        <?php if(!empty(get_prop("title.text", $social, false))):?>
                            <span class="title" style="<?php echo $titleCss?>"><?php echo get_prop("title.text", $social)?></span>
                        <?php endif;?>
                    </a>
                </div>
            <?php endif;?>
        <?php endforeach;?>
    </div>
<?php endif;?>