<?php
    $style = null;
    $template = isset($args["template"]) ? $args["template"] : 1;
    if(isset($args["background"])){
        $style .= "background-color: {$args['background']};";
    }
    
    if(isset($args["color"])){
        $style .= "color: {$args['color']};";
    }
    
    if(!empty($style)){
        $style = " style=\"{$style}\" ";
    }
    $iconStyle = null;
    
    if(isset($args["separator"]) && $template != 2){
        $iconStyle .= "border-color: {$args['separator']};";
    }
    if(!empty($iconStyle)){
        $iconStyle = " style=\"{$iconStyle}\" ";
    }
    $link = isset($args["link"]) ? $args["link"] : soft_dlink();
    
    $target = !empty($args["target"]) ? " target=\"_blank\" " : " ";
    
    $behavior = isset($args["behavior"]) ? $args["behavior"] : null;
    
    $type = isset($args["type"]) ? " " . $args["type"] : " default";
    
    $rel = isset($args["rel"]) ? " rel=\"". $args["rel"]."\"" : null;
    
    $beClass = null;  

    if($behavior == "scroll"){
        $beClass = " scroll-to";  
    }
?>
<a href="<?php echo $link; ?>"<?php echo $target;?><?php echo $rel;?>class="dlink f-row nowrap temp-<?php echo $template;?><?php echo $beClass;?><?php echo $type;?>"<?php echo $style;?>>
    <?php if(isset($args["icon"])):?>
    <span class="bicon icon-<?php echo $args["icon"] ?>"<?php echo $iconStyle;?>></span>
    <?php endif;?>
    <?php if(isset($args["subtitle"]) && $template == 3):?>
        <div class="text-c f-row">
    <?php endif;?>
    <?php if(isset($args["title"])):?>
    <span class="dtext" title="<?php echo $args["title"] ?>">
        <?php echo $args["title"] ?>
    </span>
    <?php endif;?>
    <?php if(isset($args["subtitle"]) && $template == 3):?>
        <?php 
            $subtitle = $args["subtitle"];
            $info = isset($args["info"]) ? soft_info($args["info"]) : "";
            if($info){
                $subtitle = $info . " - " . $subtitle;
            }   
        ?>
        <span class="subtitle"><?php echo $subtitle; ?></span>
    <?php endif;?>
    <?php if(isset($args["subtitle"]) && $template == 3):?>
        </div>
    <?php endif;?>
</a>
<?php 
    
    if($behavior == "scroll"){
        echo "<script>
            function getElementY(query) {
                return window.pageYOffset + document.querySelector(query).getBoundingClientRect().top
            }
          
          function doScrolling(element, duration) {
              var startingY = window.pageYOffset
            var elementY = getElementY(element)
            var targetY = document.body.scrollHeight - elementY < window.innerHeight ? document.body.scrollHeight - window.innerHeight : elementY
              var diff = targetY - startingY
            var easing = function (t) { return t<.5 ? 4*t*t*t : (t-1)*(2*t-2)*(2*t-2)+1 }
            var start
            if (!diff) return
              window.requestAnimationFrame(function step(timestamp) {
              if (!start) start = timestamp
              var time = timestamp - start
              var percent = Math.min(time / duration, 1)
              percent = easing(percent)
              window.scrollTo(0, startingY + (diff - 50) * percent)
              if (time < duration) {
                window.requestAnimationFrame(step)
              }
            })
          }
          var nodes = document.getElementsByClassName('scroll-to');
          var scrollable = nodes[0];
          if(scrollable){
            scrollable.addEventListener('click', function(e){
                doScrolling('#bottom-dl', 1000);
                e.preventDefault();
            });
          }
        </script>";
    }
?>
