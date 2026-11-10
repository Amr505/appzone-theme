<?php 
global $fonts, $required_fonts;
$required_fonts = [];
$fonts = soft_option("fonts");

function soft_font_name($name){
	global $fonts, $required_fonts;
	$filteredFonts = array_filter($fonts, function($font)use($name){
		if(!isset($font["name"])){
			return false;
		}
		return $font["name"] == $name;
	});
	$font = reset($filteredFonts);
	if(!empty($font)){
		if(!empty($font["path"])){
			$required_fonts[] = $font;
		}
		return $font["name"];
	}
}
?>
<style>
	<?php 
		$type = get_soft_post_type();
		$dir = is_rtl() ? 'right' : 'left';
		$htmlCss = null;
		if($font = soft_option('style.default_font', "Kufi")){
			$htmlCss .= "font-family:\"".soft_font_name($font)."\";";
		}
		if(!soft_option('selection.enabled')){
			$htmlCss = "user-select: none;";
		}
		if(!empty($htmlCss)){
			echo "html body{".$htmlCss."}";
		}
		if($selection = soft_option('selection.enabled')){
			$selectionCss = null;
			
			if($bg = soft_option("selection.background")){
				$selectionCss .= "background-color:".$bg.";";
			}
			if($color = soft_option("selection.color")){
				$selectionCss .= "color:".$color.";";
			}
			if(!empty($selectionCss)){
				echo "::selection{".$selectionCss."}";
				echo "::-moz-selection{".$selectionCss."}";
			}
		}
		if($width = soft_option('style.body.width')){
			echo "#wrapper .container{max-width:".$width."px;}";
			if (soft_option('theme_layout') == 'boxed') {
				echo "#wrapper{max-width:".$width."px;}";
				echo "#wrapper .content .container{padding:0;}";
			}
		}
		if (soft_option('header_layout') == 'full') {
			echo ".primary-menu .container{max-width:100%!important;}";
		}
		
		$logoCss = null;
		if($width = soft_option('style.logo.desktop.width')){
			$logoCss .= "width:".$width."px;";
		}
		if($height = soft_option('style.logo.desktop.height')){
			$logoCss .= "height:".$height."px;";
		}
		if(!empty($logoCss)){
			echo "#wrapper .logo img{".$logoCss."}";
		}

		$bodyCss = null;
		if($bg = soft_option("style.body.background.color")){
			$bodyCss .= "background-color:".$bg.";";
		}
		if(soft_option("style.body.type", "color") === "color"){
			if(!empty($bodyCss)){
				echo "body{".$bodyCss."}";
			}
		}else{
			if($image = soft_option("style.body.background.image")){
				$bodyCss .= "background-image:url('".$image."');";
			}
			if($repeat = soft_option("style.body.background.repeat")){
				$bodyCss .= "background-repeat:".$repeat.";";
			}
			if($attachment = soft_option("style.body.background.attachment")){
				$bodyCss .= "background-attachment:".$attachment.";";
			}
			if(soft_option("style.body.background.xpos") && soft_option("style.body.background.ypos")){
				$bodyCss .= "background-position:". soft_option("style.body.background.xpos") ." ". soft_option("style.body.background.ypos") .";";
			}
			if($size = soft_option("style.body.background.size")){
				$bodyCss .= "background-size:".$size.";";
			}
			echo "body{".$bodyCss."}";
		}

		$headerCss = null;
		if($bg = soft_option("style.header.background.color")){
			$headerCss .= "background-color:".$bg.";";
		}
		if(soft_option("style.header.background.type", "color") === "color"){
			if(!empty($headerCss)){
				echo "header{".$headerCss."}";
			}
		}else{
			if($image = soft_option("header_bg.image")){
				$headerCss .= "background-image:url('".$image."');";
			}
			if($repeat = soft_option("style.header.background.repeat")){
				$headerCss .= "background-repeat:".$repeat.";";
			}
			if($attachment = soft_option("style.header.background.attachment")){
				$headerCss .= "background-attachment:".$attachment.";";
			}
			if(soft_option("style.header.background.xpos") && soft_option("style.header.background.ypos")){
				$headerCss .= "background-position:". soft_option("style.header.background.xpos") ." ". soft_option("style.header.background.ypos") .";";
			}
			if($size = soft_option("style.header.background.size")){
				$headerCss .= "background-size:".$size.";";
			}
			echo "header{".$headerCss."}";
		}
		if($color = soft_option("style.header.menu.primary.default.color")){
			$headerCss .= "color:".$color.";";
		}
		if($font = soft_option("style.header.menu.primary.font.family")){
			$headerCss .= "font-family:\"".soft_font_name($font)."\";";
		}
		if($size = soft_option("style.header.menu.primary.font.size")){
			$headerCss .= "font-size:".$size."px;";
		}

		$primaryMenuCss = null;
		if($bg = soft_option("style.header.menu.primary.background")){
			$primaryMenuCss .= "background-color:".$bg.";";
		}
		if(!empty($primaryMenuCss)){
			echo "#wrapper .primary-menu, #wrapper .mobile .menu, #wrapper .social-mobile{".$primaryMenuCss."}";
		}
		if($align = soft_option("style.header.menu.primary.align")){
			echo ".primary-menu .menu{justify-content:".$align."}";
		}
		$primaryMenuListCss = null;
		if($bg = soft_option("style.header.menu.primary.default.background")){
			$primaryMenuListCss .= "background-color:".$bg.";";
		}
		if($color = soft_option("style.header.menu.primary.default.color")){
			$primaryMenuListCss .= "color:".$color."!important;";
		}
		if($font = soft_option("style.header.menu.primary.font.family")){
			$primaryMenuListCss .= "font-family:\"".soft_font_name($font)."\";";
		}
		if($size = soft_option("style.header.menu.primary.font.size")){
			$primaryMenuListCss .= "font-size:".$size."px;";
		}
		if($height = soft_option("style.header.menu.primary.height")){
			$primaryMenuListCss .= "height:".$height."px;";
		}
		if(!empty($primaryMenuListCss)){
			echo ".primary-menu .menu > li{".$primaryMenuListCss."}";
		}

		if(soft_option("style.header.menu.primary.desktop.template") == 2){
			echo ".primary-menu .menu li a{display: block;flex: 1;padding: 0px 20px;}";
			echo ".primary-menu .menu li .menu-icon{margin: auto;margin-bottom: 5px;}";
		}
		
		$primaryMenuListHoverCss = null;
		if($bg = soft_option("style.header.menu.primary.hover.background")){
			$primaryMenuListHoverCss .= "background-color:".$bg."!important;";
		}
		if($color = soft_option("style.header.menu.primary.hover.color")){
			$primaryMenuListHoverCss .= "color:".$color."!important;";
		}
		if(!empty($primaryMenuListHoverCss)){
			echo ".primary-menu .menu > li:hover{".$primaryMenuListHoverCss."}";
		}

		$primaryMenuListCurrentCss = null;
		if($bg = soft_option("style.header.menu.primary.active.background")){
			$primaryMenuListCurrentCss .= "background-color:".$bg."!important;";
		}
		if($color = soft_option("style.header.menu.primary.active.color")){
			$primaryMenuListCurrentCss .= "color:".$color.";";
		}
		if(!empty($primaryMenuListCurrentCss)){
			echo ".primary-menu .menu  > .current-menu-item{".$primaryMenuListCurrentCss."}";
		}

		$submenuCss = null;
		$submenuBg = soft_option("style.header.menu.secondary.background");
		if($submenuBg){
			$submenuCss .= "background-color:".$submenuBg."!important;";
		}
		
		if($height = soft_option("style.header.menu.primary.height", 65)){
			$indicator = soft_option("style.header.menu.secondary.indicator");
			$submenuCss .= "top:".( $indicator ? ($height 
			+ 8) : ($height - 6))."px!important;";
			if($indicator){
				$submenuCss .= "border-radius:5px;";
			}
		}
		if(!empty($submenuCss)){
			echo ".primary-menu .mega-menu-block{".$submenuCss."}";
		}
		if(soft_option("style.header.menu.secondary.indicator")){
			$border = $submenuBg ? "transparent ".$submenuBg." transparent transparent!important" :"transparent ".soft_color_map(soft_option("theme_skin"))." transparent transparent";
			echo ".mega-menu-block:before{content: \"\";
				position:absolute;
				width: 0px;
				height: 0px;
				border-color:".$border.";
				border-style: solid;
				border-width: 10px 15px 10px 0;
				display: inline-block;
				vertical-align: middle;
				margin-right: 5px;
				rotate: 90deg;
				position: absolute;
				top: -15px;
				right: 5px;}";
		}
		$submenuListCss = null;
		if($bg = soft_option("style.header.menu.secondary.default.background")){
			$submenuListCss .= "background-color:".$bg.";";
		}
		if($color = soft_option("style.header.menu.secondary.default.color")){
			$submenuListCss .= "color:".$color.";";
		}
		if($border = soft_option("style.header.menu.secondary.default.border")){
			$submenuListCss .= "border-color:".$border."!important;";
		}
		if($font = soft_option("style.header.menu.secondary.font.family")){
			$submenuListCss .= "font-family:\"".soft_font_name($font)."\";";
		}
		if($size = soft_option("style.header.menu.secondary.font.size")){
			$submenuListCss .= "font-size:".$size."px;";
		}
		if($border = soft_option("style.header.menu.secondary.border")){
			$submenuListCss .= "border-bottom: 1px solid ".$border.";";
		}
		if(!empty($submenuListCss)){
			echo ".primary-menu .mega-menu-block li{".$submenuListCss."}";
		}

		$submenuListHoverCss = null;
		if($bg = soft_option("style.header.menu.secondary.hover.background")){
			$submenuListHoverCss .= "background-color:".$bg."!important;";
		}
		if($color = soft_option("style.header.menu.secondary.hover.color")){
			$submenuListHoverCss .= "color:".$color.";";
		}
		if(!empty($submenuListHoverCss)){
			echo ".primary-menu .mega-menu-block li:hover{".$submenuListHoverCss."}";
		}

		$submenuListCurrentCss = null;
		if($bg = soft_option("style.header.menu.secondary.active.background")){
			$submenuListCurrentCss .= "background-color:".$bg."!important;";
		}
		if($color = soft_option("style.header.menu.secondary.active.color")){
			$submenuListCurrentCss .= "color:".$color.";";
		}
		if(!empty($submenuListCurrentCss)){
			echo ".primary-menu .mega-menu-block .current-menu-item{".$submenuListCurrentCss."}";
		}

		$menuIconsCss = null;
		if($width = soft_option("style.header.menu.primary.icon.desktop.width")){
			$menuIconsCss .= "width:".$width."px;";
		}
		if($height = soft_option("style.header.menu.primary.icon.desktop.height")){
			$menuIconsCss .= "height:".$height."px;";
		}
		if($size = soft_option("style.header.menu.primary.icon.desktop.size")){
			$menuIconsCss .= "font-size:".$size."px;";
		}
		if($color = soft_option("style.header.menu.primary.icon.desktop.color")){
			$menuIconsCss .= "color:".$color.";";
		}
		if($border = soft_option("style.header.menu.primary.icon.desktop.border")){
			$menuIconsCss .= "border:1px solid ".$border.";";
		}
		if($bg = soft_option("style.header.menu.primary.icon.desktop.background")){
			$menuIconsCss .= "background-color:".$bg.";";
		}
		else{
			$menuIconsCss .= "margin:0;padding-".(is_rtl(  ) ? "right" :"left").":0;";
		}
		if($form = soft_option("style.header.menu.primary.icon.desktop.form")){
			if($form == "circle"){
				$menuIconsCss .= "border-radius:50%;";
			}
			else{
				$menuIconsCss .= "border-radius:5px;";
			}
		}

		if(!empty($menuIconsCss)){
			echo ".primary-menu .menu-icon{".$menuIconsCss."}";
		}

		$subMenuIconsCss = null;
		if($width = soft_option("style.header.menu.secondary.icon.desktop.width")){
			$subMenuIconsCss .= "width:".$width."px;";
		}
		if($height = soft_option("style.header.menu.secondary.icon.desktop.height")){
			$subMenuIconsCss .= "height:".$height."px;";
		}
		if($size = soft_option("style.header.menu.secondary.icon.desktop.size")){
			$subMenuIconsCss .= "font-size:".$size."px;";
		}
		if($color = soft_option("style.header.menu.secondary.icon.desktop.color")){
			$subMenuIconsCss .= "color:".$color.";";
		}
		if($bg = soft_option("style.header.menu.secondary.icon.desktop.background")){
			$subMenuIconsCss .= "background-color:".$bg.";";
		}
		if($border = soft_option("style.header.menu.secondary.icon.desktop.border")){
			$menuIconsCss .= "border:1px solid ".$border.";";
		}
		if($form = soft_option("style.header.menu.secondary.icon.desktop.form")){
			if($form == "circle"){
				$subMenuIconsCss .= "border-radius:50%;";
			}
			else{
				$subMenuIconsCss .= "border-radius:5px;";
			}
		}

		if(!empty($subMenuIconsCss)){
			echo ".primary-menu .mega-menu-block ul .menu-icon{".$subMenuIconsCss."}";
		}

		$socialMenuCss = null;
		if($color = soft_option("style.header.social.default.color")){
			$socialMenuCss .= "color:".$color.";";
		}
		if($size = soft_option("style.header.social.default.size")){
			$socialMenuCss .= "font-size:".$size."px;";
		}
		if(!empty($socialMenuCss)){
			$socialMenuCss .= "transition: all 0.2s ease;";
			echo ".social-menu li a{".$socialMenuCss."}";
		}

		$socialMenuHoverCss = null;
		if($color = soft_option("style.header.social.hover.color")){
			$socialMenuHoverCss .= "color:".$color.";";
		}
		if($size = soft_option("style.header.social.hover.size")){
			$socialMenuHoverCss .= "font-size:".$size."px;";
		}
		if(!empty($socialMenuHoverCss)){
			$socialMenuHoverCss .= "transition: all 0.2s ease;";
			echo ".social-menu li a:hover{".$socialMenuHoverCss."}";
		}

		$searchBtnCss = null;
		if($color = soft_option("style.search.icon.desktop.default.color")){
			$searchBtnCss .= "color:".$color.";";
		}
		if($bg = soft_option("style.search.icon.desktop.default.background")){
			$searchBtnCss .= "background-color:".$bg."!important;";
		}
		if($size = soft_option("style.search.icon.desktop.default.size")){
			$searchBtnCss .= "font-size:".$size."px;";
		}
		if(!empty($searchBtnCss)){
			$searchBtnCss .= "transition: all 0.2s ease;";
			echo "#wrapper .search-button{".$searchBtnCss."}";
		}

		$searchBtnHoverCss = null;
		if($color = soft_option("style.search.icon.desktop.hover.color")){
			$searchBtnHoverCss .= "color:".$color.";";
		}
		if($bg = soft_option("style.search.icon.desktop.hover.background")){
			$searchBtnHoverCss .= "background-color:".$bg."!important;";
		}
		if($size = soft_option("style.search.icon.desktop.hover.size")){
			$searchBtnHoverCss .= "font-size:".$size."px;";
		}
		if(!empty($searchBtnHoverCss)){
			$searchBtnHoverCss .= "transition: all 0.2s ease;";
			echo "#wrapper .search-button:hover{".$searchBtnHoverCss."}";
		}

		$searchBtnOpenCss = null;
		if($color = soft_option("style.search.icon.desktop.background")){
			$searchBtnOpenCss .= "color:".$color.";";
		}
		if(!empty($searchBtnOpenCss)){
			echo ".search.is-open .search-input{".$searchBtnOpenCss."}";
		}

		$footerCss = null;
		if($bg = soft_option("style.footer.background.color")){
			$footerCss .= "background-color:".$bg.";";
		}
		if(soft_option("style.footer.background.type", "color") === "color"){
			if(!empty($footerCss)){
				echo "#wrapper #footer{".$footerCss."}";
			}
		}else{
			if($image = soft_option("style.footer.background.image")){
				$footerCss .= "background-image:url('".$image."');";
			}
			if($repeat = soft_option("style.footer.background.repeat")){
				$footerCss .= "background-repeat:".$repeat.";";
			}
			if($attachment = soft_option("style.footer.background.attachment")){
				$footerCss .= "background-attachment:".$attachment.";";
			}
			if(soft_option("style.footer.background.xpos") && soft_option("style.footer.background.ypos")){
				$footerCss .= "background-position:". soft_option("style.footer.background.xpos") ." ". soft_option("style.footer.background.ypos") .";";
			}
			if($size = soft_option("style.footer.background.size")){
				$footerCss .= "background-size:".$size.";";
			}
			echo "#wrapper #footer{".$footerCss."}";
		}

		
		$footerWdgetHeaderCss = null;
		if($color = soft_option("style.footer.style.widget.color")){
			$footerWdgetHeaderCss .= "color:".$color."!important;";
		}
		if($bg = soft_option("style.footer.style.widget.background")){
			$footerWdgetHeaderCss .= "background-color:".$bg."!important;";
		}
		if($border = soft_option("style.footer.widget.border")){
			$footerWdgetHeaderCss .= "border-bottom: 1px solid ".$border."!important;";
		}
		if($align = soft_option("style.footer.widget.title.align")){
			if(soft_option("style.footer.widget.title.align") !== "center"){
				$footerWdgetHeaderCss .= "padding: 0 15px;";
			}
			$footerWdgetHeaderCss .= "text-align:".$align.";";
		}
		if($font = soft_option("style.footer.widget.title.font.family")){
			$footerWdgetHeaderCss .= "font-family:\"".soft_font_name($font)."\";";
		}
		if($size = soft_option("style.footer.widget.title.font.size")){
			$footerWdgetHeaderCss .= "font-size:".$size."px!important;";
		}
		if(!empty($footerWdgetHeaderCss)){
			echo "#footer .widget .widget-header{".$footerWdgetHeaderCss."}";
		}

		$footerWidgetListCss = null;
		if($color = soft_option("footer.default.color")){
			$footerWidgetListCss .= "color:".$color.";";
		}
		if($bg = soft_option("footer.default.background")){
			$footerWidgetListCss .= "background-color:".$bg."!important;";
		}
		if($font = soft_option("style.footer.font.family")){
			$footerWidgetListCss .= "font-family:\"".soft_font_name($font)."\";";
		}
		if($size = soft_option("style.footer.font.size")){
			$footerWidgetListCss .= "font-size:".$size."px;";
		}
		if(!empty($footerWidgetListCss)){
			echo "#footer li a{".$footerWidgetListCss."}";
		}

		$footerWidgetListHoverCss = null;
		if($color = soft_option("footer.hover.color")){
			$footerWidgetListHoverCss .= "color:".$color.";";
		}
		if($bg = soft_option("footer.hover.background")){
			$footerWidgetListHoverCss .= "background-color:".$bg."!important;";
		}
		if(!empty($footerWidgetListHoverCss)){
			echo "#footer li a:hover{".$footerWidgetListHoverCss."}";
		}

		$footerSecondCss = null;
		if($color = soft_option("style.footer.secondary.color")){
			$footerSecondCss .= "color:".$color.";";
		}
		if($bg = soft_option("style.footer.secondary.background")){
			$footerSecondCss .= "background-color:".$bg."!important;";
		}
		if($font = soft_option("style.footer.secondary.font.family")){
			$footerSecondCss .= "font-family:\"".soft_font_name($font)."\";";
		}
		if($size = soft_option("style.footer.secondary.font.size")){
			$footerSecondCss .= "font-size:".$size."px;";
		}
		if($align = soft_option("style.footer.secondary.align")){
			$footerSecondCss .= "text-align:".$align.";";
		}
		if(!empty($footerSecondCss)){
			echo "#footer .footer_2{".$footerSecondCss."}";
		}


		$footerMenuCss = null;
		if($bg = soft_option("style.footer.menu.background")){
			$footerMenuCss .= "background-color:".$bg.";";
		}
		if(!empty($footerMenuCss)){
			echo "#wrapper .footer-menu{".$footerMenuCss."}";
		}
		if($align = soft_option("style.footer.menu.align")){
			echo ".footer-menu .menu{justify-content:".$align."}";
		}
		$footerMenuListCss = "display: flex;align-items: center;";
		if($bg = soft_option("style.footer.menu.default.background")){
			$footerMenuListCss .= "background-color:".$bg.";";
		}
		if($color = soft_option("style.footer.menu.default.color")){
			$footerMenuListCss .= "color:".$color."!important;";
		}
		if($font = soft_option("style.footer.menu.font.family")){
			$footerMenuListCss .= "font-family:\"".soft_font_name($font)."\";";
		}
		if($size = soft_option("style.footer.menu.font.size")){
			$footerMenuListCss .= "font-size:".$size."px;";
		}
		if($height = soft_option("style.footer.menu.height")){
			$footerMenuListCss .= "height:".$height."px;";
		}
		if(!empty($footerMenuListCss)){
			echo ".footer-menu .menu > li{".$footerMenuListCss."}";
		}

		if(soft_option("style.footer.menu.desktop.template") == 2){
			echo ".footer-menu .menu li a{display: block;flex: 1;padding: 0px 20px;}";
			echo ".footer-menu .menu li .menu-icon{margin: auto;margin-bottom: 5px;}";
		}
		
		$footerMenuListHoverCss = null;
		if($bg = soft_option("style.footer.menu.hover.background")){
			$footerMenuListHoverCss .= "background-color:".$bg."!important;";
		}
		if($color = soft_option("style.footer.menu.hover.color")){
			$footerMenuListHoverCss .= "color:".$color."!important;";
		}
		if(!empty($footerMenuListHoverCss)){
			echo ".footer-menu .menu > li:hover{".$footerMenuListHoverCss."}";
		}

		$footerMenuListCurrentCss = null;
		if($bg = soft_option("style.footer.menu.active.background")){
			$footerMenuListCurrentCss .= "background-color:".$bg."!important;";
		}
		if($color = soft_option("style.footer.menu.active.color")){
			$footerMenuListCurrentCss .= "color:".$color.";";
		}
		if(!empty($footerMenuListCurrentCss)){
			echo ".footer-menu .menu  > .current-menu-item{".$footerMenuListCurrentCss."}";
		}

		if(has_nav_menu( 'footer' )){
			echo "#wrapper .footer_2{padding:0;}";
			echo ".footer-menu li a{padding:12.5px 10px;}";
			echo ".footer-menu li:first-child a{padding-".(is_rtl(  ) ? "right" :"left").":0;}";
			if(soft_option('show_bottom_social') && !empty(soft_option('socials'))){
				echo "#wrapper .copyright{text-align:center;}";
			}
		}
		if(!empty(soft_option("copyright"))){
			$copyrightCss = null;
			if($align = soft_option("style.footer.copyright.align")){
				$copyrightCss = "text-align:".$align.";";
			}
			if($color = soft_option("style.footer.copyright.color")){
				$copyrightCss = "color:".$color.";";
			}
			if($size = soft_option("style.footer.copyright.font.size")){
				$copyrightCss = "font-size:".$size."px;";
			}
			if($font = soft_option("style.footer.copyright.font.family")){
				$copyrightCss .= "font-family:\"".soft_font_name($font)."\";";
			}
			if(!empty($copyrightCss)){
				echo "#footer .copyright{".$copyrightCss."}";
			}
		}
		if($bg = soft_option("style.scrollbar.default.background")){
			$scrollbarCss = null;
			if($height = soft_option("style.scrollbar.height")){
				$scrollbarCss .= "height:".$height."px;";
			}
			if($width = soft_option("style.scrollbar.width")){
				$scrollbarCss .= "width:".$width."px;";
			}
			if(!empty($scrollbarCss)){
				$scrollbarCss .= "border-radius:5px;";
				echo "::-webkit-scrollbar{".$scrollbarCss."}";
			}

			$scrollbarThumbCss = null;
			$scrollbarThumbCss .= "background-color:".$bg.";";
			if(!empty($scrollbarThumbCss)){
				$scrollbarThumbCss .= "min-height:48px;min-width: 48px;border-radius: 5px;";
				echo "::-webkit-scrollbar-thumb{".$scrollbarThumbCss."}";
			}

			$scrollbarThumbHoverCss = null;
			if($bg = soft_option("style.scrollbar.hover.background")){
				$scrollbarThumbHoverCss .= "background-color:".$bg.";";
			}
			if(!empty($scrollbarThumbHoverCss)){
				echo "::-webkit-scrollbar-thumb{".$scrollbarThumbHoverCss."}";
			}
		}
		if($type == "software"){
			$ribbonFreeCss = null;
			if($color = soft_option("style.ribbon.free.color")){
				$ribbonFreeCss .= "color:" .$color. ";";
			}
			if($bg = soft_option("style.ribbon.free.background")){
				$ribbonFreeCss .= "background-color:" .$bg. ";";
			}
			if($shadow = soft_option("style.ribbon.free.shadow")){
				$ribbonFreeCss .= "box-shadow: 0px 1px 5px 1px " .$shadow. ";";
			}
			if(!empty($ribbonFreeCss)){
				echo ".software-header .style.ribbon.free{" . $ribbonFreeCss ."}";
			}
			$ribbonTrialCss = null;
			if($color = soft_option("style.ribbon.trial.color")){
				$ribbonTrialCss .= "color:" .$color. ";";
			}
			if($bg = soft_option("style.ribbon.trial.background")){
				$ribbonTrialCss .= "background-color:" .$bg. ";";
			}
			if($shadow = soft_option("style.ribbon.trial.shadow")){
				$ribbonTrialCss .= "box-shadow: 0px 1px 5px 1px " .$shadow. ";";
			}
			if(!empty($ribbonTrialCss)){
				echo ".software-header .style.ribbon.trial{" . $ribbonTrialCss ."}";
			}
			
			$ribbonPaidCss = null;
			if($color = soft_option("style.ribbon.paid.color")){
				$ribbonPaidCss .= "color:" .$color. ";";
			}
			if($bg = soft_option("style.ribbon.paid.background")){
				$ribbonPaidCss .= "background-color:" .$bg. ";";
			}
			if($shadow = soft_option("style.ribbon.paid.shadow")){
				$ribbonPaidCss .= "box-shadow: 0px 1px 5px 1px " .$shadow. ";";
			}
			if(!empty($ribbonPaidCss)){
				echo ".software-header .style.ribbon.paid{" . $ribbonPaidCss ."}";
			}
			// Logo
			$appLogoCss = null;
			$appLogoImgCss = null;
			if($width = soft_option("software_header.desktop.logo.width")){
				$appLogoCss .= "width:".($width + 24)."px;";
				$appLogoImgCss .="width:".$width ."px;";
			}
			if($height = soft_option("software_header.desktop.logo.height")){
				$appLogoCss .= "height:".($height + 24)."px;";
				$appLogoImgCss .="height:".$height."px;";
			}
			if(soft_option("software_header.desktop.logo.form") == "circle"){
				$appLogoCss .= "border-radius: 50%;";
				$appLogoImgCss .= "border-radius: 50%;";
			}
			if(soft_option("software_header.layout") == 5){
				$appLogoCss .= "bottom: auto;top: -".(($height + 24)/2)."px;";
			}else if(soft_option("software_header.layout") == 6){
				$appLogoCss .= "bottom: -".(($height + 24)/2)."px;";
			}
			if(!empty($appLogoCss)){
				echo ".software-page .software-logo{" . $appLogoCss ."}";
			}
			if(!empty($appLogoImgCss)){
				echo ".software-page .software-logo img{" . $appLogoImgCss ."}";
			}
		}

		$contentCss = null;
		if($color = soft_option("style.".$type.".content.background.type") == "color" && !empty(soft_option("style.".$type.".content.background.color"))){
			$contentCss .= "background-color:".$color.";";
		}
		elseif($image = soft_option("style.".$type.".content.background.type") == "image" && !empty(soft_option("style.".$type.".content.background.image"))){
			$contentCss .= "background-image: url(\"".$image."\");";
			if($repeat = soft_option("style.".$type.".content.background.repeat")){
				$contentCss .= "background-repeat:".$repeat.";";
			}
			if($attachment = soft_option("style.".$type.".content.background.attachment")){
				$contentCss .= "background-attachment:".$attachment.";";
			}
			if($position = soft_option("style.".$type.".content.background.position")){
				$contentCss .= "background-position:".$position.";";
			}
			if($size = soft_option("style.".$type.".content.background.size")){
				$contentCss .= "background-size:".$size.";";
			}
		
		}
		if(!empty($contentCss)){
			echo ".".$type."-page .software-wrap{" . $contentCss ."}";
		}

		$entryCss = null;
		if($font = soft_option("style.".$type.".content.font.family")){
			$entryCss .= "font-family: \"" .soft_font_name($font). "\";";
		}
		if($size = soft_option("style.".$type.".content.desktop.font.size")){
			$entryCss .= "font-size:" .$size. "px;";
		}
		if($height = soft_option("style.".$type.".content.desktop.font.height")){
			$entryCss .= "line-height:" .$height. "px;";
		}
		if($color = soft_option("style.".$type.".content.desktop.text.color")){
			$entryCss .= "color:" .$color. ";";
		}
		if(!empty($entryCss)){
			echo ".".$type."-page .entry{" . $entryCss ."}";
		}

		$entryLinksDefaultCss = null;
		if($color = soft_option("style.".$type.".content.links.default.color")){
			$entryLinksDefaultCss .= "color:" .$color. ";";
		}
		if($decoration = soft_option("style.".$type.".content.links.default.decoration")){
			$entryLinksDefaultCss .= "text-decoration:" .$decoration. ";";
		}
		if(!empty($entryLinksDefaultCss)){
			echo ".".$type."-page .entry a{" . $entryLinksDefaultCss ."}";
		}
		$entryLinksHovertCss = null;
		if($color = soft_option("style.".$type.".content.links.hover.color")){
			$entryLinksHovertCss .= "color:" .$color. ";";
		}
		if($decoration = soft_option("style.".$type.".content.links.hover.decoration")){
			$entryLinksHovertCss .= "text-decoration:" .$decoration. ";";
		}
		if(!empty($entryLinksHovertCss)){
			echo ".".$type."-page .entry a:hover{" . $entryLinksHovertCss ."}";
		}

		if($margin = soft_option("style.".$type.".content.desktop.margin")){
			echo ".".$type."-page .entry p{margin:" .$margin. "px 0;}";
		}
		if($font = soft_option("style.".$type.".content.heading.font.family")){
			echo ".".$type."-page .entry h1, 
			.".$type."-page .entry h2,
			.".$type."-page .entry h3,
			.".$type."-page .entry h4,
			.".$type."-page .entry h5,
			.".$type."-page .entry h6
			{
				font-family: \"" .soft_font_name($font). "\";
			}";
		}
		if($h1 = soft_option("style.".$type.".content.desktop.heading.h1.size")){
			echo ".".$type."-page .entry h1{font-size:" .$h1. "px;}";
		}
		if($h2 = soft_option("style.".$type.".content.desktop.heading.h2.size")){
			echo ".".$type."-page .entry h2{font-size:" .$h2. "px;}";
		}
		if($h3 = soft_option("style.".$type.".content.desktop.heading.h3.size")){
			echo ".".$type."-page .entry h3{font-size:" .$h3. "px;}";
		}
		if($h4 = soft_option("style.".$type.".content.desktop.heading.h4.size")){
			echo ".".$type."-page .entry h4{font-size:" .$h4. "px;}";
		}
		if($h5 = soft_option("style.".$type.".content.desktop.heading.h5.size")){
			echo ".".$type."-page .entry h5{font-size:" .$h5. "px;}";
		}
		if($h6 = soft_option("style.".$type.".content.desktop.heading.h6.size")){
			echo ".".$type."-page .entry h6{font-size:" .$h6. "px;}";
		}
		if($height = soft_option("style.".$type.".content.desktop.heading.height")){
			echo ".entry h1,.entry h2,.entry h3,.entry h4,.entry h5,.entry h6{line-height:" .$height. "px;}";
		}

		$postMetaCss = null;
		if($font = soft_option("style.".$type.".meta.font.family")){
			$postMetaCss .= "font-family: \"" .soft_font_name($font). "\";";
		}
		if($size = soft_option("style.".$type.".desktop.meta.font.size", 14)){
			$postMetaCss .= "font-size:" .$size. "px;";
		}
		if($height = soft_option("style.".$type.".desktop.meta.height")){
			$postMetaCss .= "line-height:" .$height. "px;";
		}
		if($color = soft_option("style.".$type.".desktop.meta.color")){
			$postMetaCss .= "color:" .$color. ";";
		}
		if(soft_option($type."_meta.mobile.meta.layout") == 2){
			$postMetaCss .= "display: flex;";
			if(in_array(soft_option($type.'_header.layout', 1), [4, 5])){
				$postMetaCss .= "justify-content: center;";
			}
		}
		if(!empty($postMetaCss)){
			echo ".".$type."-page .software-meta{" . $postMetaCss ."}";
		}

		$postMetaIconCss = null;
		if($size = soft_option("style.".$type.".desktop.meta.icon.size")){
			$postMetaIconCss .= "font-size:" .$size. "px;";
		}
		if($color = soft_option("style.".$type.".meta.icon.color")){
			$postMetaIconCss .= "color:" .$color. "!important;";
		}
		if(soft_option($type."_meta.desktop.meta.layout") == 2){
			$postMetaIconCss .= "float: none;";
		}
		if(!empty($postMetaIconCss)){
			echo ".".$type."-page .software-meta span:before{" . $postMetaIconCss ."}";
		}

		$postMetaLinksCss = null;
		if($color = soft_option("style.".$type.".meta.links.color")){
			$postMetaLinksCss .= "color:" .$color. "!important;";
		}
		if(!empty($postMetaLinksCss)){
			echo ".".$type."-page .software-meta a{" . $postMetaLinksCss ."}";
		}

		if(soft_option("breadcrumbs.".$type.".enabled")){
			$breadcrumbsAppCss = null;
			if($color = soft_option("style.".$type.".breadcrumbs.color")){
				$breadcrumbsAppCss .= "color:" .$color. ";";
			}
			if($bg = soft_option("style.".$type.".breadcrumbs.background")){
				$breadcrumbsAppCss .= "background-color:" .$bg. ";";
			}
			if($font = soft_option("style.".$type.".breadcrumbs.font.family")){
				$breadcrumbsAppCss .= "font-family: \"" .soft_font_name($font). "\";";
			}
			if($size = soft_option("style.".$type.".breadcrumbs.font.size")){
				$breadcrumbsAppCss .= "font-size:" .$size. "px;";
			}
			if(!empty($breadcrumbsAppCss)){
				echo "#crumbs a, #crumbs span{" . $breadcrumbsAppCss ."}";
			}
			if($color = soft_option("style.".$type.".breadcrumbs.current")){
				echo "#crumbs .current{color:".$color."!important;}";
			}

			$separatorCss = null;
			if($color = soft_option("style.".$type.".breadcrumbs.separator.color")){
				$separatorCss .= "color:".$color."!important;";
			}
			if($padding = soft_option("style.".$type.".breadcrumbs.separator.padding")){
				$separatorCss .= "padding: 0 ".$padding."px;";
			}

			if(!empty($separatorCss)){
				echo ".breadcrumbs .delimiter{".$separatorCss."}";
			}
			
		}

		$postTitleCss = null;
		if($font = soft_option("style.".$type.".title.font.family")){
			$postTitleCss .= "font-family: \"" .soft_font_name($font). "\"!important;";
		}
		if($size = soft_option("style.".$type.".desktop.title.font.size")){
			$postTitleCss .= "font-size:" .$size. "px!important;";
		}
		if($align = soft_option("style.".$type.".desktop.title.align")){
			$postTitleCss .= "text-align:" .$align. "!important;";
		}
		if($align = soft_option("style.".$type.".desktop.title.height")){
			$postTitleCss .= "line-height:" .$align. "px!important;";
		}
		if($color = soft_option("style.".$type.".title.color")){
			$postTitleCss .= "color:" .$color. "!important;";
		}
		if(!empty($postTitleCss)){
			echo ".post-title{" . $postTitleCss ."}";
		}
		

		$blocksTitleCss = null;
		if($font = soft_option("style.".$type.".blocks.title.font")){
			$blocksTitleCss .= "font-family: \"" .soft_font_name($font). "\"!important;";
		}
		if($size = soft_option("style.".$type.".blocks.title.size")){
			$blocksTitleCss .= "font-size:" .$size. "px!important;";
		}
		if($align = soft_option("style.".$type.".blocks.title.height")){
			$blocksTitleCss .= "line-height:" .$align. "px!important;";
		}
		if($color = soft_option("style.".$type.".blocks.title.color")){
			$blocksTitleCss .= "color:" .$color. "!important;";
		}
		if(!empty($blocksTitleCss)){
			echo ".line-title .title{" . $blocksTitleCss ."}";
		}

		if($width = soft_option("style.spec.width")){
			echo ".software-infos .spec{min-width:" . $width ."}";
		}
		$specCss = null;
		if($color = soft_option("style.spec.border.color")){
			$specCss .= "border: 1px solid " .$color. "!important;";
		}
		if($background = soft_option("style.spec.background")){
			$specCss .= "background:" .$background. "!important;";
		}
		if(soft_option("style.spec.border.edge") == "rounded"){
			if(soft_option("info_format") !== "rows"){
				$specCss .= "border-radius: 5px;";
			}
			$specCss .= "overflow: hidden;";
		}
		if(soft_option("info_format") !== "lines"){
			$specCss .= "flex-direction:".soft_option("spec.direction").";";
		}
		if(soft_option("info_format") == "slider"){
			$specCss .= "border: 1px solid #edf2f4";
		}
		if(!empty($specCss)){
			echo ".software-infos .spec .spec-wrapper{" . $specCss ."}";
		}

		$specTitleCss = null;
		if($color = soft_option("style.spec.title.color")){
			$specTitleCss .= "color:" .$color. "!important;";
		}
		if($background = soft_option("style.spec.title.background")){
			$specTitleCss .= "background:" .$background. "!important;";
		}
		if($font = soft_option("style.spec.title.font")){
			$specTitleCss .= "font-family: \"" .soft_font_name($font). "\";";
		}
		if($size = soft_option("style.spec.title.size")){
			$specTitleCss .= "font-size:" .$size. "px;";
		}
		if($height = soft_option("style.spec.title.height")){
			$specTitleCss .= "line-height:" .$height. "px;";
		}
		if($width = soft_option("style.spec.title.width")){
			$specTitleCss .= "min-width:" . $width ."px;";
		}
		if(!empty($specTitleCss)){
			echo ".software-infos .col-label{" . $specTitleCss ."}";
		}

		$specValueCss = null;
		if($color = soft_option("style.spec.value.color")){
			$specValueCss .= "color:" .$color. "!important;";
		}
		if($background = soft_option("style.spec.value.background")){
			$specValueCss .= "background:" .$background. "!important;";
		}
		if($font = soft_option("style.spec.value.font")){
			$specValueCss .= "font-family: \"" .soft_font_name($font). "\";";
		}
		if($size = soft_option("style.spec.value.size")){
			$specValueCss .= "font-size:" .$size. "px;";
		}
		if($height = soft_option("style.spec.value.height")){
			$specValueCss .= "line-height:" .$height. "px;";
		}
		if(!empty($specValueCss)){
			echo ".software-infos .col-val{" . $specValueCss ."}";
		}

		$specIconCss = null;
		if($color = soft_option("style.spec.icon.color")){
			$specIconCss .= "color:" .$color. ";";
		}
		if($size = soft_option("style.spec.icon.size")){
			$specIconCss .= "font-size:" .$size. "px;";
		}
		if(!empty($specIconCss)){
			echo ".software-infos .col-label .icon{" . $specIconCss ."}";
		}

		$faqQuestionCss = null;
		if($font = soft_option("style.faq.question.font.family")){
			$faqQuestionCss .= "font-family: \"" .soft_font_name($font). "\"!important;";
		}
		if($size = soft_option("style.faq.question.font.size")){
			$faqQuestionCss .= "font-size:" .$size. "px;";
		}
		if($color = soft_option("style.faq.question.collapsed.color")){
			$faqQuestionCss .= "color:" .$color. ";";
		}
		if($bg = soft_option("style.faq.question.collapsed.background", "#fdfeff")){
			$faqQuestionCss .= "background-color:" .$bg. ";";
		}
		if(!empty($faqQuestionCss)){ 
			echo ".soft-faq-block .faq-question{" . $faqQuestionCss ."}";
		}
		if($border = soft_option("style.faq.question.collapsed.border", "#d1dfee")){
			echo ".soft-faq-block .faq-section{border:1px solid " .$border. ";}";
			echo ".soft-faq-block .faq-question.faq-q-open, .soft-faq-block .faq-answer{border-bottom:1px solid " .$border. ";}";
		}
		
		echo ".faq-question.faq-q-open{color:" .soft_option("style.faq.question.expanded.color", "inherit"). ";background-color:" .soft_option("style.faq.question.expanded.background", "#fdfeff"). ";}";
		$faqAnswerCss = null;
		if($font = soft_option("style.faq.answer.font.family")){
			$faqAnswerCss .= "font-family:\"" .soft_font_name($font). "\"!important;";
		}
		if($size = soft_option("style.faq.answer.font.size")){
			$faqAnswerCss .= "font-size:" .$size. "px;";
		}
		if($color = soft_option("style.faq.answer.collapsed.color")){
			$faqAnswerCss .= "color:" .$color. ";";
		}
		if(!empty($faqAnswerCss)){
			echo ".soft-faq-block .faq-answer{" . $faqAnswerCss ."}";
		}
		echo ".faq-answer.faq-a-open{color:" .soft_option("style.faq.answer.expanded.color", "inherit"). ";background-color:" .soft_option("style.faq.answer.expanded.background", "#fff"). ";}";
		$totopCss = null;
		if($bg = soft_option("style.totop.background")){
			$totopCss .= "background-color:" .$bg. ";";
		}
		if($color = soft_option("style.totop.color")){
			$totopCss .= "color:" .$color. ";";
		}
		if($size = soft_option("style.totop.size")){
			$totopCss .= "font-size:" .$size. "px;";
		}
		if(!empty($totopCss)){
			echo "#wrapper .totop{" . $totopCss ."}";
		}

		if(soft_option("rating.enabled")){
			if($color = soft_option("style.rating.star.empty")){
				echo ".review-final .icon-medium-rate{color:" .$color. "!important;}";
			}
			if($color = soft_option("style.rating.star.full")){
				echo ".icon-medium-rate span, .icon-small-rate span{color:" .$color. "!important;}";
			}
			
			$totalScoreCss = null;
			if($color = soft_option("style.rating.score.color")){
				$totalScoreCss .= "color:" .$color. "!important;";
			}
			if($bg = soft_option("style.rating.score.background")){
				$totalScoreCss .= "background-color:" .$bg. "!important;";
			}
			if($size = soft_option("style.rating.score.size")){
				$totalScoreCss .= "font-size:" .$size. "px!important;";
			}
			if(!empty($totalScoreCss)){
				echo ".total-score span{" . $totalScoreCss ."}";
			}
		}

		if($color = soft_option("style.widget.icon.background")){
			echo ".widget-header, .widget_tabs .n-title{border-color:" .$color. "!important;}";
		}
		
		$widgetHeaderCss = null;
		if($color = soft_option("style.widget.icon.background")){
			$widgetHeaderCss .= "color:" .$color. "!important;";
		}
		if($font = soft_option("style.widget.title.font.family")){
			$widgetHeaderCss .= "font-family: \"" .soft_font_name($font). "\";";
		}
		if($size = soft_option("style.widget.title.font.size")){
			$widgetHeaderCss .= "font-size:" .$size. "px!important;";
		}
		if(!empty($widgetHeaderCss)){
			echo ".widget-header{" . $widgetHeaderCss ."}";
		}
		
		$widgetHeaderIconCss = null;
		if($bg = soft_option("style.widget.icon.background")){
			$totalScoreCss .= "background-color:" .$bg. "!important;";
			echo ".category_widget .display-list li:hover, .category_widget .display-list li.active{color:" .$bg. "!important;}";
			echo ".category_widget .display-box li:hover, .category_widget .display-box li.active{background-color:" .$bg. "!important;}";
		}
		if($color = soft_option("style.widget.icon.color")){
			$widgetHeaderIconCss .= "color:" .$color. "!important;";
		}
		if($size = soft_option("style.widget.icon.size")){
			$widgetHeaderIconCss .= "font-size:" .$size. "px!important;";
		}
		if(!empty($widgetHeaderIconCss)){
			echo ".widget-header .bicon{" . $widgetHeaderIconCss ."}";
		}
		$topPosition = soft_option("top_dl_btn.position");
		if(!empty($topPosition)){
			if($topPosition === "center"){
				echo ".tdlink{flex-direction:column;text-align:center;}";
				echo ".tdlink .col-link{width:auto;}";
			}
			elseif($topPosition === "right"){
				echo ".tdlink{flex-direction:row-reverse;}";
				echo ".tdlink .col-link{justify-content:flex-start;}";
				echo ".tdlink .col-rating{text-align: left;}";
			}
			elseif($topPosition === "left"){
				echo ".tdlink .col-link{justify-content:flex-end;}";
				echo ".tdlink .col-rating{text-align: right;}";
			}
		}
		$topPosition = soft_option("bottom_dl_btn.position");
		if(!empty($topPosition)){
			if($topPosition === "center"){
				echo ".bdlink{flex-direction:column;text-align:center;}";
				echo ".bdlink .col-link{width:auto;}";
			}
			elseif($topPosition === "right"){
				echo ".bdlink{flex-direction:row-reverse;}";
				echo ".col-link{justify-content:flex-start;}";
				echo ".bdlink .col-rating{text-align: left;}";
			}
			elseif($topPosition === "left"){
				echo ".bdlink .col-link{justify-content:flex-end;}";
				echo ".bdlink .col-rating{text-align: right;}";
			}
		}

		if($color = soft_option("top_dl_btn.shadow")){
			echo ".tdlink .dlink:hover{box-shadow: 0 0.5rem 1.5rem 0 " .hex2rgba($color, 0.15). ",  0 0 0 0.25rem ".hex2rgba($color, 0.15).";}";
		}
		if($color = soft_option("bottom_dl_btn.shadow")){
			echo ".tdlink .dlink:hover{box-shadow: 0 0.5rem 1.5rem 0 " .hex2rgba($color, 0.15). ",  0 0 0 0.25rem ".hex2rgba($color, 0.15).";}";
		}

		if(soft_option("top_dl_btn.align") == "center"){
			echo ".tdlink .text-c{padding: 0!important;}";
			echo ".tdlink .dtext, .tdlink .subtitle{text-align: center!important;}";
		}

		if(soft_option("bottom_dl_btn.align") == "center"){
			echo "#bottom-dl .text-c{padding: 0!important;}";
			echo "#bottom-dl .dtext, #bottom-dl .subtitle{text-align: center!important;}";

		}
		if($width = soft_option("top_dl_btn.width")){
			echo ".tdlink .dlink{width:".$width."px;}";
		}
		if($width = soft_option("bottom_dl_btn.width")){
			echo "#bottom-dl .dlink{width:".$width."px;}";
		}
		
		// Start blocks style
		
		$blockBtnCss = null;
		if($bg = soft_option("style.dbtn.background")){
			$blockBtnCss .= "background-color:" .$bg. "!important;";
		}
		if($color = soft_option("style.dbtn.color")){
			$blockBtnCss .= "color:" .$color. "!important;";
		}
		if($width = soft_option("style.dbtn.width")){
			$blockBtnCss .= "width:" .$width. "px!important;";
		}
		if(soft_option("style.dbtn.type") == "rounded"){
			$blockBtnCss .= "border-radius: 50%;";
		}
		if(!empty($blockBtnCss)){
			$blockBtnCss .= "max-width: 100%;";
			echo ".dl{" . $blockBtnCss ."}";
		}

		$blockBtnIconCss = null;
		if($bg = soft_option("style.dbtn.icon.background")){
			$blockBtnIconCss .= "background-color:" .$bg. "!important;";
		}
		if($color = soft_option("style.dbtn.icon.color")){
			$blockBtnIconCss .= "color:" .$color. "!important;";
		}
		if($color = soft_option("style.dbtn.separator")){
			$blockBtnIconCss .= "border-".(is_rtl(  ) ? "left" :"right").":1px solid" .$color. "!important;";
		}
		if(!empty($blockBtnIconCss)){
			echo ".dl .btn{" . $blockBtnIconCss ."}";
		}
		
		$blockBtnCss = null;
		if($bg = soft_option("style.mbtn.background")){
			$blockBtnCss .= "background-color:" .$bg. "!important;";
		}
		if($color = soft_option("style.mbtn.color")){
			$blockBtnCss .= "color:" .$color. "!important;";
		}
		if($width = soft_option("style.mbtn.width")){
			$blockBtnCss .= "width:" .$width. "px!important;";
		}
		if(soft_option("style.mbtn.type") == "rounded"){
			$blockBtnCss .= "border-radius: 50%;";
		}
		if(!empty($blockBtnCss)){
			$blockBtnCss .= "max-width: 100%;";
			echo ".rdmore{" . $blockBtnCss ."}";
		}

		$blockBtnIconCss = null;
		if($bg = soft_option("style.mbtn.icon.background")){
			$blockBtnIconCss .= "background-color:" .$bg. "!important;";
		}
		if($color = soft_option("style.mbtn.icon.color")){
			$blockBtnIconCss .= "color:" .$color. "!important;";
		}
		if($color = soft_option("style.mbtn.separator")){
			$blockBtnIconCss .= "border-".(is_rtl(  ) ? "left" :"right").":1px solid" .$color. "!important;";
		}
		if(!empty($blockBtnIconCss)){
			echo ".rdmore .btn{" . $blockBtnIconCss ."}";
		}

		$blocks = get_meta('soft_builder.blocks');

		if(!empty($blocks) && is_front_page()):
			foreach($blocks as $block){
				$type = $block["post_type"] == "software" ? ".soft" :".post";
				if($bg = get_meta("style.background", $block)) :?>
				.<?php echo($block["unique"]) ?> .block__inner{
					background: <?php echo $bg ?>;<?php echo "\n";?>
				}
				<?php endif;?>
				
				<?php if(!empty(get_meta("title", $block)) || !empty(get_meta("style.header.icon.code", $block))) :?>
					<?php if($bg = get_meta("style.header.background", $block)) :?>
					.<?php echo($block["unique"]) ?> .block-header{
						background: <?php echo $bg ?>;<?php echo "\n";?>
					}
					<?php endif;?>
					<?php if($br = get_meta("style.header.border", $block)) :?>
					.<?php echo($block["unique"]) ?> .block-header{
						border-bottom: 2px solid <?php echo $br ?>!important;<?php echo "\n";?>
					}
					<?php endif;?>
					<?php 
						$iconCss = null;
						
						if($size = get_meta("style.header.icon.size", $block)){
							$iconCss .= "font-size:" .$size. "px;";
						}
						if($color = get_meta("style.header.icon.color", $block)){
							$iconCss .= "color:" .$color. "!important;";
						}
						if($bg = get_meta("style.header.icon.background", $block)){
							$iconCss .= "background-color:" .$bg. "!important;";
						}
						if(!empty($iconCss) && get_meta("style.header.icon.code", $block)){
							echo "." .$block["unique"] . " .block-header .bicon{" . $iconCss ."}";
						}
					?>
					<?php if(!empty(get_meta("title", $block))) :?>
					<?php 
						$titleCss = null;
						if($size = get_meta("style.header.title.size", $block)){
							$titleCss .= "font-size:" .$size. "px;";
						}
						if($color = get_meta("style.header.title.color", $block)){
							$titleCss .= "color:" .$color. ";";
						}
						if($align = get_meta("style.header.title.align", $block)){
							$titleCss .= "text-align:" .$align. ";";
						}
						if($font = get_meta("style.header.title.font", $block)){
							$titleCss .= "font-family: \"" .soft_font_name($font). "\";";
						}
						if(!empty($titleCss)){
							echo "." .$block["unique"] . " .block-header h2{" . $titleCss ."}";
						}
						if(get_meta("id", $block) == "block_post_one_column"){
							echo "." .$unique . " .post:first-child .cover, .". $unique . " .post:first-child .cover img{border-radius:0;}";
						}
					?>
					<?php endif;?>
				<?php endif;?>

				<?php if($bg = get_meta("style.content.background", $block)) :?>
					.<?php echo($block["unique"]) ?> .block-content{
						background-color: <?php echo $bg ?>;<?php echo "\n";?>
					}	
				<?php endif;?>
				
				<?php if($width = get_meta("style.app.default.width", $block)) :?>
					.<?php echo($block["unique"]) ?> .soft{
							min-width: <?php echo $width ?>px!important;
					}
				<?php endif;?>
				<?php if($bg = get_meta("style.app.default.background", $block)) :?>
					<?php if(in_array($block["id"], ["block_grid", "slider_block"])) :?>
						.<?php echo($block["unique"]) ?> <?php echo $type?> .list, .<?php echo($block["unique"]) ?> <?php echo $type?> .cover{
							background-color: <?php echo $bg ?>;<?php echo "\n";?>
							transition: all .2s ease;
						}
					<?php else:?>	
						.<?php echo($block["unique"]) ?> <?php echo $type?>{
							background-color: <?php echo $bg ?>;<?php echo "\n";?>
							transition: all .2s ease;
						
						}
						<?php if($border = get_meta("style.app.default.border", $block)) :?>
							.<?php echo($block["unique"]) ?> <?php echo $type?>:not(:last-child){
								border-bottom: 1px solid <?php echo $border ?>;<?php echo "\n";?>
							}	
						<?php endif;?>
					<?php endif;?>	
				<?php endif;?>
				
				<?php if($bg = get_meta("style.app.hover.background", $block)) :?>
					<?php if(in_array($block["id"], ["block_grid", "slider_block"])) :?>
						.<?php echo($block["unique"]) ?> <?php echo $type?>:hover .soft-infos{
							background-color: <?php echo $bg ?>!important;<?php echo "\n";?>
						}
					<?php else:?>	
						.<?php echo($block["unique"]) ?> <?php echo $type?>:hover{
							background-color: <?php echo $bg ?>;<?php echo "\n";?>
						}
					<?php endif;?>	
				<?php endif;?>
				
				<?php 
					$imgCss = null;
					if($width = get_meta("style.app.default.logo.width", $block)){
						$imgCss .= "width:" .$width. "px!important;";
						$imgCss .= "flex-basis:" .($width + 10). "px!important;";
					}
					if($height = get_meta("style.app.default.logo.height", $block)){
						$imgCss .= "height:" .$height. "px!important;";
					}
					if($size = get_meta("style.app.default.logo.size", $block)){
						$imgCss .= "object-fit:" .$size. ";";
					}
					if(!empty($imgCss)){
						$imgCss .= "transition: all .2s ease;";
						echo "." .$block["unique"] . " ".$type." img{" . $imgCss ."}";
					}
					$imghoverCss = null;
					if($width = get_meta("style.app.hover.logo.width", $block)){
						$imghoverCss .= "width:" .$width. "px!important;";
						$imghoverCss .= "flex-basis:" .($width + 10). "px!important;";
					}
					if($height = get_meta("style.app.hover.logo.height", $block)){
						$imghoverCss .= "height:" .$height. "px!important;";
					}
					if(!empty($imghoverCss)){
						echo "." .$block["unique"] . " ".$type.":hover img{" . $imghoverCss ."}";
					}
				?>
				<?php 
					$softTitleCss = null;
					if($font = get_meta("style.app.default.title.font", $block)){
						$softTitleCss .= "font-family: \"" .soft_font_name($font). "\";";
					}
					if($size = get_meta("style.app.default.title.size", $block)){
						$softTitleCss .= "font-size:" .$size. "px;";
					}
					if($color = get_meta("style.app.default.title.color", $block)){
						$softTitleCss .= "color:" .$color. ";";
					}
					if($height = get_meta("style.app.default.title.height", $block)){
						$softTitleCss .= "line-height:" .$height. "px;";
					}
					if($align = get_meta("style.app.default.title.align", $block)){
						$softTitleCss .= "text-align:" .$align. ";";
					}
					if(!empty($softTitleCss)){
						$softTitleCss .= "transition: all .2s ease;";
						echo "." .$block["unique"] . " .soft-title{" . $softTitleCss ."}";
					}
					$softTitleHoverCss = null;
					if($color = get_meta("style.app.hover.title.color", $block)){
						$softTitleHoverCss .= "color:" .$color. ";";
					}
					if(!empty($softTitleHoverCss)){
						echo "." .$block["unique"] . " ".$type.":hover .soft-title{" . $softTitleHoverCss ."}";
					}
				?>	
				<?php 
					$excerptCss = null;
					if($font = get_meta("style.app.default.excerpt.font", $block)){
						$excerptCss .= "font-family: \"" .soft_font_name($font). "\";";
					}
					if($size = get_meta("style.app.default.excerpt.size", $block)){
						$excerptCss .= "font-size:" .$size. "px;";
					}
					if($color = get_meta("style.app.default.excerpt.color", $block)){
						$excerptCss .= "color:" .$color. ";";
					}
					if($height = get_meta("style.app.default.excerpt.height", $block)){
						$excerptCss .= "line-height:" .$height. "px!important;";
					}
					if($align = get_meta("style.app.default.excerpt.align", $block)){
						$excerptCss .= "text-align:" .$align. ";";
					}
					if(!empty($excerptCss)){
						$excerptCss .= "transition: all .2s ease;";
						echo "." .$block["unique"] . " .excerpt-home{" . $excerptCss ."}";
					}
					$ecerptHoverCss = null;
					if($color = get_meta("style.app.hover.excerpt.color", $block)){
						$ecerptHoverCss .= "color:" .$color. ";";
					}
					if(!empty($ecerptHoverCss)){
						echo "." .$block["unique"] . " ".$type.":hover .excerpt-home{" . $ecerptHoverCss ."}";
					}
				?>	
				<?php 
					$metaCss = null;
					if($font = get_meta("style.app.default.meta.font", $block)){
						$metaCss .= "font-family: \"" .soft_font_name($font). "\";";
					}
					if($size = get_meta("style.app.default.meta.size", $block)){
						$metaCss .= "font-size:" .$size. "px;";
					}
					if($color = get_meta("style.app.default.meta.color", $block)){
						$metaCss .= "color:" .$color. ";";
					}
					if($height = get_meta("style.app.default.meta.height", $block)){
						$metaCss .= "line-height:" .$height. "px;";
					}
					if($align = get_meta("style.app.default.meta.align", $block)){
						$flex = "center";
						if($align == "right"){
							$flex = "flex-start";
						}
						elseif($align == "left"){
							$flex = "flex-end";
						}
						$metaCss .= "justify-content:" .$flex. ";";
					}
					if(!empty($metaCss)){
						$metaCss .= "width: 100%;";
						echo "." .$block["unique"] . " .block-meta{" . $metaCss ."}";
					}
					$metaHoverCss = null;
					if($color = get_meta("style.app.hover.meta.color", $block)){
						$metaHoverCss .= "color:" .$color. ";";
					}
					if(!empty($metaHoverCss)){
						echo "." .$block["unique"] . " ".$type.":hover .block-meta{" . $metaHoverCss ."}";
					}
				?>
				<?php 
					$osCss = null;
					if(get_meta("enable_os_icon", $block)){
						$osCss .= "".get_meta("style.app.default.os.position", $block, "left").": 10px;";
						if($size = get_meta("style.app.default.os.size", $block)){
							$osCss .= "font-size:" .$size. "px;";
						}
						if($background = get_meta("style.app.default.os.background", $block)){
							$osCss .= "background-color:" .$background. ";";
							$osCss .= "padding:5px;border-radius:5px;";
						}
						if($color = get_meta("style.app.default.os.color", $block)){
							$osCss .= "color:" .$color. ";";
						}
						if(!empty($osCss)){
							echo "." .$block["unique"] . " .soft-os{" . $osCss ."}";
						}
						echo ".soft-os:before{margin:0;}";
						foreach(soft_option("os", []) as $os){
							if(!empty($os["color"]) && !empty($os["icon"])){
								echo ".soft-os.icon-".$os["icon"]."{color:".$os["color"]."}";
							}
						}
					}
			}
		endif;
	?>
	<?php if(is_single( )) : ?>
		<?php 
			$coverStyle = null;
			if(post_option("cover.enable")){
				$cover = post_option("cover.type") == "custom" ? post_option("cover.image") : get_the_post_thumbnail_url();
				if(!empty($cover)){
					$coverStyle .= ".".$type."-page .software-header{background-image:url('".$cover."');
						height:".post_option("cover.desktop.height", 475)."px;
						background-repeat: no-repeat;
						background-size: cover;
						background-position: center 0px;
					}";
				}

			}
			echo $coverStyle;
			
			if($logoHeight = soft_option("software_header.desktop.logo.height")){
				$appLayout = soft_option('software_header.layout');
				if($appLayout == 5 || ($appLayout == 6 && post_option("cover.enable"))){
					$margin = ($logoHeight + 44) / 2 ;
					echo ".software-page .software-details{padding:".$margin."px 0 0;}";
				}
			}
			if(soft_option('post_header.title.position') == "content_start"){
				
				
			}
			if(soft_option('post_header.title.position') == "content_start"){
				// echo ".software-page .tdlink{border-top:1px solid #edf2f4;margin-top:20px;}";
			}
			$type = get_soft_post_type();
			if(soft_option("related_".$type.".enable")){
				$unique = soft_option("related_".$type.".unique");
				$block = soft_option("related_".$type);
				if($bg = soft_option("related_".$type.".style.background")) :?>
				.<?php echo $unique ?> .block__inner{
					background: <?php echo $bg ?>;<?php echo "\n";?>
				}
				<?php endif;?>
				
				<?php if(!empty(soft_option("related_".$type.".title")) || !empty(soft_option("related_".$type.".style.header.icon.code"))) :?>
					<?php if($bg = soft_option("related_".$type.".style.header.background")) :?>
					.<?php echo $unique ?> .block-header{
						background: <?php echo $bg ?>;<?php echo "\n";?>
					}
					<?php endif;?>
					<?php if($br = soft_option("related_".$type.".style.header.border")) :?>
					.<?php echo $unique ?> .block-header{
						border-bottom: 2px solid <?php echo $br ?>!important;<?php echo "\n";?>
					}
					<?php endif;?>
					<?php 
						$iconCss = null;
						if($size = soft_option("related_".$type.".style.header.icon.size")){
							$iconCss .= "font-size:" .$size. "px;";
						}
						if($color = soft_option("related_".$type.".style.header.icon.color")){
							$iconCss .= "color:" .$color. "!important;";
						}
						if($bg = soft_option("related_".$type.".style.header.icon.background")){
							$iconCss .= "background-color:" .$bg. "!important;";
						}
						if(!empty($iconCss) && soft_option("related_".$type.".style.header.icon.code")){
							echo "." .$unique . " .block-header .bicon{" . $iconCss ."}";
						}
					?>
					<?php if(!empty(soft_option("related_".$type.".title"))) :?>
					<?php 
						$titleCss = null;
						if($size = soft_option("related_".$type.".style.header.title.size")){
							$titleCss .= "font-size:" .$size. "px;";
						}
						if($color = soft_option("related_".$type.".style.header.title.color")){
							$titleCss .= "color:" .$color. ";";
						}
						if($align = soft_option("related_".$type.".style.header.title.align")){
							$titleCss .= "text-align:" .$align. ";";
						}
						if($font = soft_option("related_".$type.".style.header.title.font")){
							$titleCss .= "font-family: \"" .soft_font_name($font). "\";";
						}
						if(!empty($titleCss)){
							echo "." .$unique . " .block-header h2{" . $titleCss ."}";
						}
						if(get_meta("id", $block) == "block_post_one_column"){
							echo "." .$unique . " .post:first-child .cover, .". $unique . " .post:first-child .cover img{border-radius:0;}";
						}
					?>
					<?php endif;?>
				<?php endif;?>
				
				<?php if($bg = soft_option("related_".$type.".style.content.background")) :?>
					.<?php echo $unique ?> .block-content{
						background-color: <?php echo $bg ?>;<?php echo "\n";?>
					}	
				<?php endif;?>
				
				<?php if($bg = soft_option("related_".$type.".style.app.default.background")) :?>
					<?php if(in_array(soft_option("related_".$type.".id"), ["block_grid", "slider_block"])) :?>
						.<?php echo $unique ?> <?php echo $type?> .list, .<?php echo $unique ?> <?php echo $type?> .cover{
							background-color: <?php echo $bg ?>;<?php echo "\n";?>
							transition: all .2s ease;
						}
					<?php else:?>	
						.<?php echo $unique ?> <?php echo $type?>{
							background-color: <?php echo $bg ?>;<?php echo "\n";?>
							transition: all .2s ease;
						
						}
						<?php if($border = get_meta("style.app.default.border", $block)) :?>
							.<?php echo $unique ?> <?php echo $type?>:not(:last-child){
								border-bottom: 1px solid <?php echo $border ?>;<?php echo "\n";?>
							}	
						<?php endif;?>
					<?php endif;?>	
				<?php endif;?>
				
				<?php if($bg = get_meta("style.app.hover.background", $block)) :?>
					<?php if(in_array($block["id"], ["block_grid", "slider_block"])) :?>
						.<?php echo($block["unique"]) ?> <?php echo $type?>:hover .soft-infos{
							background-color: <?php echo $bg ?>!important;<?php echo "\n";?>
						}
					<?php else:?>	
						.<?php echo($block["unique"]) ?> <?php echo $type?>:hover{
							background-color: <?php echo $bg ?>;<?php echo "\n";?>
						}
					<?php endif;?>	
				<?php endif;?>
				
				<?php 
				$imgCss = null;
				if($width = get_meta("style.app.default.logo.width", $block)){
					$imgCss .= "width:" .$width. "px!important;";
					$imgCss .= "flex-basis:" .($width + 10). "px!important;";
				}
				if($height = get_meta("style.app.default.logo.height", $block)){
					$imgCss .= "height:" .$height. "px!important;";
				}
				if(!empty($imgCss)){
					$imgCss .= "transition: all .2s ease;";
					echo "." .$block["unique"] . " ".$type." img{" . $imgCss ."}";
				}
				$imghoverCss = null;
				if($width = get_meta("style.app.hover.logo.width", $block)){
					$imghoverCss .= "width:" .$width. "px!important;";
					$imghoverCss .= "flex-basis:" .($width + 10). "px!important;";
				}
				if($height = get_meta("style.app.hover.logo.height", $block)){
					$imghoverCss .= "height:" .$height. "px!important;";
				}
				if(!empty($imghoverCss)){
					echo "." .$block["unique"] . " ".$type.":hover img{" . $imghoverCss ."}";
				}

				$softTitleCss = null;
				if($font = get_meta("style.app.default.title.font", $block)){
					$softTitleCss .= "font-family: \"" .soft_font_name($font). "\";";
				}
				if($size = get_meta("style.app.default.title.size", $block)){
					$softTitleCss .= "font-size:" .$size. "px;";
				}
				if($color = get_meta("style.app.default.title.color", $block)){
					$softTitleCss .= "color:" .$color. ";";
				}
				if($height = get_meta("style.app.default.title.height", $block)){
					$softTitleCss .= "line-height:" .$height. "px;";
				}
				if($align = get_meta("style.app.default.title.align", $block)){
					$softTitleCss .= "text-align:" .$align. ";";
				}
				if(!empty($softTitleCss)){
					$softTitleCss .= "transition: all .2s ease;";
					echo "." .$block["unique"] . " .soft-title{" . $softTitleCss ."}";
				}
				$softTitleHoverCss = null;
				if($color = get_meta("style.app.hover.title.color", $block)){
					$softTitleHoverCss .= "color:" .$color. ";";
				}
				if(!empty($softTitleHoverCss)){
					echo "." .$block["unique"] . " ".$type.":hover .soft-title{" . $softTitleHoverCss ."}";
				}
					
				$excerptCss = null;
				if($font = get_meta("style.app.default.excerpt.font", $block)){
					$excerptCss .= "font-family: \"" .soft_font_name($font). "\";";
				}
				if($size = get_meta("style.app.default.excerpt.size", $block)){
					$excerptCss .= "font-size:" .$size. "px;";
				}
				if($color = get_meta("style.app.default.excerpt.color", $block)){
					$excerptCss .= "color:" .$color. ";";
				}
				if($align = get_meta("style.app.default.excerpt.align", $block)){
					$excerptCss .= "text-align:" .$align. ";";
				}
				if($height = get_meta("style.app.default.excerpt.height", $block)){
					$excerptCss .= "line-height:" .$height. "px!important;";
				}
				if(!empty($excerptCss)){
					$excerptCss .= "transition: all .2s ease;";
					echo "." .$block["unique"] . " .excerpt-home{" . $excerptCss ."}";
				}
				$ecerptHoverCss = null;
				if($color = get_meta("style.app.hover.excerpt.color", $block)){
					$ecerptHoverCss .= "color:" .$color. ";";
				}
				if(!empty($ecerptHoverCss)){
					echo "." .$block["unique"] . " ".$type.":hover .excerpt-home{" . $ecerptHoverCss ."}";
				}

				$metaCss = null;
				if($font = get_meta("style.app.default.meta.font", $block)){
					$metaCss .= "font-family: \"" .soft_font_name($font). "\";";
				}
				if($size = get_meta("style.app.default.meta.size", $block)){
					$metaCss .= "font-size:" .$size. "px;";
				}
				if($color = get_meta("style.app.default.meta.color", $block)){
					$metaCss .= "color:" .$color. ";";
				}
				if($align = get_meta("style.app.default.meta.align", $block)){
					$metaCss .= "text-align:" .$align. ";";
				}
				if($height = get_meta("style.app.default.meta.height", $block)){
					$metaCss .= "line-height:" .$height. "px;";
				}
				if(!empty($metaCss)){
					$metaCss .= "transition: all .2s ease;";
					echo "." .$block["unique"] . " .block-meta{" . $metaCss ."}";
				}
				$metaHoverCss = null;
				if($color = get_meta("style.app.hover.meta.color", $block)){
					$metaHoverCss .= "color:" .$color. ";";
				}
				if(!empty($metaHoverCss)){
					echo "." .$block["unique"] . " ".$type.":hover .block-meta{" . $metaHoverCss ."}";
				}
			}

		?>
	<?php endif;?>
	<?php if(is_version( ) && !empty(soft_banner('version', "version", false))) : 
		echo ".version-page .related_block{margin-top:0;}";
	endif;?>
	<?php if(is_download( ) && soft_option('post_header.layout') != 1) : 
		echo ".down-page{padding-top: 15px;}";
		echo ".down-block{margin-top: 0;}";
	endif;?>
	<?php 
		$pagiProp = null;
		if(is_category()){
			$pagiProp = "category";
		}elseif(is_tax()){
			$pagiProp = "apps_category";
		}elseif(is_os()){
			$pagiProp = "os_page";
		}elseif(is_tag()){
			$pagiProp = "tag";
		}elseif(is_search()){
			$pagiProp = "search";
		}elseif(is_single()){
			$pagiProp = "category";
		}
		if(!empty($pagiProp)){
			$type = soft_option($pagiProp . ".pagination", "number");
			$paginationCss = null;
			$containerCss = null;
			if($bg = soft_option("style.pagination.background")){
				$containerCss .= "background-color:".$bg.";";
			}
			if($border = soft_option("style.pagination.border")){
				$containerCss .= "border: 1px solid ".$border.";";
			}
			if($height = soft_option("style.pagination.height")){
				$containerCss .= "height:".$height."px;";
			}
			if($align = soft_option("style.pagination.align")){
				$containerCss .= "justify-content:".$align.";";
				if($align == "flex-end"){
					$paginationCss .= "#pagination li:last-child{padding-".(is_rtl( ) ? "left" :"right").": 0;}";
				}
				elseif($align == "flex-start"){
					$paginationCss .= "#pagination li:first-child{padding-".(is_rtl( ) ? "right" :"left").": 0;}";
				}
			}
			if(!empty($containerCss)){
				$containerCss .= "border-radius:5px;margin-top:12.5px;";
				$paginationCss .= "#pagination{".$containerCss.";}";
			}
			// Pagination as numbers
			if($type == "number"){
				$numberDefaultCss = null;
				if($bg = soft_option("style.pagination.li.default.background")){
					$numberDefaultCss .= "background-color:".$bg.";";
				}
				if($color = soft_option("style.pagination.li.default.color")){
					$numberDefaultCss .= "color:".$color.";";
				}
				if($size = soft_option("style.pagination.li.default.font.size")){
					$numberDefaultCss .= "font-size:".$size."px;";
				}
				if($font = soft_option("style.pagination.li.default.font.family")){
					$numberDefaultCss .= "font-family:\"".soft_font_name($font)."\";";
				}
				if(soft_option("style.pagination.li.type") == "rounded"){
					$numberDefaultCss .= "border-radius: 50%;";
				}
				if($height = soft_option("style.pagination.li.default.height")){
					$numberDefaultCss .= "height:".$height."px;";
				}
				if($width = soft_option("style.pagination.li.default.width")){
					$numberDefaultCss .= "width:".$width."px;";
					$numberDefaultCss .= "flex-basis:".$width."px;";
				}
				if(!empty($numberDefaultCss)){
					$numberDefaultCss .= "transition:all 0.2s ease;";
					$paginationCss .= "#pagination li a{" . $numberDefaultCss . "}";
				}
				$nextPrevDefaultCss = null;
				if($bg = soft_option("style.pagination.arrow.default.background")){
					$nextPrevDefaultCss .= "background-color:".$bg.";";
				}
				if($color = soft_option("style.pagination.arrow.default.color")){
					$nextPrevDefaultCss .= "color:".$color.";";
				}
				if($height = soft_option("style.pagination.arrow.default.height")){
					$nextPrevDefaultCss .= "height:".$height."px;";
				}
				if($width = soft_option("style.pagination.arrow.default.width")){
					$nextPrevDefaultCss .= "width:".$width."px;";
					$nextPrevDefaultCss .= "flex-basis:".$width."px;";
				}
				if(!empty($nextPrevDefaultCss)){
					$nextPrevDefaultCss .= "border-radius:5px;";
					$paginationCss .= "#pagination .previous a, #pagination .next a{" . $nextPrevDefaultCss . "}";
				}
				// hover
				$numberHoverCss = null;
				if($bg = soft_option("style.pagination.li.hover.background")){
					$numberHoverCss .= "background-color:".$bg.";";
				}
				if($color = soft_option("style.pagination.li.hover.color")){
					$numberHoverCss .= "color:".$color.";";
				}
				if($size = soft_option("style.pagination.li.hover.font.size")){
					$numberHoverCss .= "font-size:".$size."px;";
				}
				if($height = soft_option("style.pagination.li.hover.height")){
					$numberHoverCss .= "height:".$height."px;";
				}
				if($width = soft_option("style.pagination.li.hover.width")){
					$numberHoverCss .= "width:".$width."px;";
				}
				if(!empty($numberHoverCss)){
					$paginationCss .= "#pagination li:not(.arrow):hover a{" . $numberHoverCss . "}";
				}
				$nextPrevHoverCss = null;
				if($bg = soft_option("style.pagination.arrow.hover.background")){
					$nextPrevHoverCss .= "background-color:".$bg.";";
				}
				if($color = soft_option("style.pagination.arrow.hover.color")){
					$nextPrevHoverCss .= "color:".$color.";";
				}
				if($height = soft_option("style.pagination.arrow.hover.height")){
					$nextPrevHoverCss .= "height:".$height."px;";
				}
				if($width = soft_option("style.pagination.arrow.hover.width")){
					$nextPrevHoverCss .= "width:".$width."px;";
				}
				if(!empty($nextPrevHoverCss)){
					$nextPrevHoverCss .= "border-radius:5px;";
					$paginationCss .= "#pagination .previous:hover a, #pagination .next:hover a{" . $nextPrevHoverCss . "}";
				}
				// active
				$numberActiveCss = null;
				if($bg = soft_option("style.pagination.li.active.background")){
					$numberActiveCss .= "background-color:".$bg.";";
				}
				if($color = soft_option("style.pagination.li.active.color")){
					$numberActiveCss .= "color:".$color.";";
				}
				if($size = soft_option("style.pagination.li.active.font.size")){
					$numberActiveCss .= "font-size:".$size."px;";
				}
				if($height = soft_option("style.pagination.li.active.height")){
					$numberActiveCss .= "height:".$height."px;";
				}
				if($width = soft_option("style.pagination.li.active.width")){
					$numberActiveCss .= "width:".$width."px;";
				}
				if(!empty($numberActiveCss)){
					$paginationCss .= "#pagination li.active a{" . $numberActiveCss . "}";
				}
			}
			// Pagination Load more 
			elseif($type == "load"){
				$loadDefaultCss = null;
				if($bg = soft_option("style.pagination.load.default.background")){
					$loadDefaultCss .= "background-color:".$bg."!important;";
				}
				if($color = soft_option("style.pagination.load.default.color")){
					$loadDefaultCss .= "color:".$color."!important;";
				}
				if($size = soft_option("style.pagination.load.default.font.size")){
					$loadDefaultCss .= "font-size:".$size."px;";
				}
				if($font = soft_option("style.pagination.load.default.font.family")){
					$loadDefaultCss .= "font-family:\"".soft_font_name($font)."\";";
				}
				if(soft_option("style.pagination.load.type") == "rounded"){
					$loadDefaultCss .= "border-radius: 50px;";
				}
				if($height = soft_option("style.pagination.load.default.height")){
					$loadDefaultCss .= "height:".$height."px;";
				}
				if($width = soft_option("style.pagination.load.default.width")){
					$loadDefaultCss .= "width:".$width."px;";
				}
				if(!empty($loadDefaultCss)){
					$loadDefaultCss .= "transition:all 0.2s ease;";
					$paginationCss .= "#pagination #soft-more{" . $loadDefaultCss . "}";
				}
				// hover
				$loadHoverCss = null;
				if($bg = soft_option("style.pagination.load.hover.background")){
					$loadHoverCss .= "background-color:".$bg."!important;";
				}
				if($color = soft_option("style.pagination.load.hover.color")){
					$loadHoverCss .= "color:".$color."!important;";
				}
				if($size = soft_option("style.pagination.load.hover.font.size")){
					$loadHoverCss .= "font-size:".$size."px;";
				}
				if($height = soft_option("style.pagination.load.hover.height")){
					$loadHoverCss .= "height:".$height."px;";
				}
				if($width = soft_option("style.pagination.load.hover.width")){
					$loadHoverCss .= "width:".$width."px;";
				}
				if(!empty($loadHoverCss)){
					$paginationCss .= "#pagination #soft-more:hover{" . $loadHoverCss . "}";
				}
				// fetching
				$numberFetchingCss = null;
				if($bg = soft_option("style.pagination.load.fetching.background")){
					$numberFetchingCss .= "background-color:".$bg."!important;";
				}
				if($color = soft_option("style.pagination.load.fetching.color")){
					$numberFetchingCss .= "color:".$color."!important;";
				}
				if($size = soft_option("style.pagination.load.fetching.font.size")){
					$numberFetchingCss .= "font-size:".$size."px;";
				}
				if(!empty($numberFetchingCss)){
					$paginationCss .= "#pagination #soft-more.fetching{" . $numberFetchingCss . "}";
				}
			}
			// Pagination load on scroll 
			elseif($type == "scroll"){
				$scrollDefaultCss = null;
				if($color = soft_option("style.pagination.scroll.icon.color")){
					$scrollDefaultCss .= "color:".$color."!important;";
				}
				if($size = soft_option("style.pagination.scroll.icon.size")){
					$scrollDefaultCss .= "font-size:".$size."px;";
				}
				
				if(!empty($scrollDefaultCss)){
					$scrollDefaultCss .= "transition:all 0.2s ease;";
					$paginationCss .= "#load-on-scroll .icon{" . $scrollDefaultCss . "}";
				}
			}
			// Pagination Next & Prev 
			elseif($type == "next-prev"){
				$nextPrevContCss = null;
				if($bg = soft_option("style.pagination.next_prev.background")){
					$nextPrevContCss .= "background-color:".$bg.";";
				}
				if($border = soft_option("style.pagination.next_prev.border")){
					$nextPrevContCss .= "border:1px solid ".$border.";";
					$paginationCss .="#next-prev .current-page{border-left: 1px solid ".$border.";border-right: 1px solid ".$border.";}";
				}
				if($width = soft_option("style.pagination.next_prev.width", 160)){
					$nextPrevContCss .= "width:".$width."px;";
				}
				if(soft_option("style.pagination.next_prev.type") == "rounded"){
					$nextPrevContCss .= "border-radius: 50px;";
				}
				if(!empty($nextPrevContCss)){
					$nextPrevContCss .= "transition:all 0.2s ease;";
					$paginationCss .= "#next-prev{" . $nextPrevContCss . "}";
				}
				
				$nextPrevDefaultCss = null;
				if($bg = soft_option("style.pagination.next_prev.arrow.default.background")){
					$nextPrevDefaultCss .= "background-color:".$bg."!important;";
				}
				if($color = soft_option("style.pagination.next_prev.arrow.default.color")){
					$nextPrevDefaultCss .= "color:".$color."!important;";
				}
				if($height = soft_option("style.pagination.next_prev.arrow.default.height")){
					$nextPrevDefaultCss .= "height:".$height."px;";
				}
				if($width = soft_option("style.pagination.next_prev.arrow.default.width")){
					$nextPrevDefaultCss .= "width:".$width."px;";
				}
				if($size = soft_option("style.pagination.next_prev.arrow.default.font.size")){
					$nextPrevDefaultCss .= "font-size:".$size."px;";
				}
				if(!empty($nextPrevDefaultCss)){
					$nextPrevDefaultCss .= "transition:all 0.2s ease;";
					$paginationCss .= "#next-prev .paginate{" . $nextPrevDefaultCss . "}";
				}
				
				$nextPrevHoverCss = null;
				if($bg = soft_option("style.pagination.next_prev.arrow.hover.background")){
					$nextPrevHoverCss .= "background-color:".$bg."!important;";
				}
				if($color = soft_option("style.pagination.next_prev.arrow.hover.color")){
					$nextPrevHoverCss .= "color:".$color."!important;";
				}
				if($size = soft_option("style.pagination.next_prev.arrow.hover.font.size")){
					$nextPrevHoverCss .= "font-size:".$size."px;";
				}
				if(!empty($nextPrevHoverCss)){
					$nextPrevHoverCss .= "transition:all 0.2s ease;";
					$paginationCss .= "#next-prev .paginate:not(.disabled):hover{" . $nextPrevHoverCss . "}";
				}
				
				$nextPrevdisabledCss = null;
				if($bg = soft_option("style.pagination.next_prev.arrow.disabled.background")){
					$nextPrevdisabledCss .= "background-color:".$bg."!important;";
				}
				if($color = soft_option("style.pagination.next_prev.arrow.disabled.color")){
					$nextPrevdisabledCss .= "color:".$color."!important;";
				}
				if($size = soft_option("style.pagination.next_prev.arrow.disabled.font.size")){
					$nextPrevdisabledCss .= "font-size:".$size."px;";
				}
				if(!empty($nextPrevdisabledCss)){
					$nextPrevdisabledCss .= "transition:all 0.2s ease;";
					$paginationCss .= "#next-prev .disabled{" . $nextPrevdisabledCss . "}";
				}
				
				$pageNumbertCss = null;
				if($bg = soft_option("style.pagination.next_prev.page.background")){
					$pageNumbertCss .= "background-color:".$bg.";";
				}
				if($color = soft_option("style.pagination.next_prev.page.color")){
					$pageNumbertCss .= "color:".$color.";";
				}
				if($height = soft_option("style.pagination.next_prev.page.height", 40)){
					$pageNumbertCss .= "height:".$height."px;";
				}
				if($width = soft_option("style.pagination.next_prev.page.width", 80)){
					$pageNumbertCss .= "width:".$width."px;";
				}
				if($size = soft_option("style.pagination.next_prev.page.size")){
					$pageNumbertCss .= "font-size:".$size."px;";
				}
				if(!empty($pageNumbertCss)){
					$paginationCss .= "#next-prev .current-page{" . $pageNumbertCss . "}";
				}
				
			}
			if(!empty($paginationCss)){
				echo $paginationCss;
			}

		} 
	?>
	<?php 
		if(soft_option("sponsored.enabled") || (!post_option("sponsored.disable") && !empty(post_option("sponsored.url")))) :
			$sponsorAppCss = null;
			$sponsorAppCss .= ".sponsor-app{
				position:fixed; 
				bottom:0;
				left:0;
				right:0;
				max-width: " . (soft_option('style.body.width') - 30) ."px;
				margin: auto;
				z-index:99;
				display:flex;
				align-items:center;
				justify-content:space-between;
				padding: 10px 25px;
				box-shadow: 0px 0px 13px -8px #838383;
				background-color: ".soft_option("sponsored.background", "#fff").";
			}";
			$sponsorAppCss .= ".sponsor-app.round{border-top-right-radius:25px;border-top-left-radius:25px;}";
			$sponsorAppCss .= ".sponsor-app .app-info{display:flex;align-items:center;}";
			$sponsorAppCss .= ".sponsor-app .dts{display:flex;flex-direction:column;line-height: 25px;margin-".(is_rtl(  ) ? "right" :"left").":15px;}";
			$sponsorTitleCss = null;
			if($color = soft_option("sponsored.title.color")){
				$sponsorTitleCss .= "color:" .$color. ";";
			}
			if($size = soft_option("sponsored.title.size")){
				$sponsorTitleCss .= "font-size:" .$size. "px;";
			}
			if(!empty($sponsorTitleCss)){
				$sponsorAppCss .= ".sponsor-app .title{" .$sponsorTitleCss. "}";
			}
			$sponsorSubtitleCss = null;
			if($color = soft_option("sponsored.subtitle.color")){
				$sponsorSubtitleCss .= "color:" .$color. ";";
			}
			if($size = soft_option("sponsored.subtitle.size")){
				$sponsorSubtitleCss .= "font-size:" .$size. "px;";
			}
			if(!empty($sponsorSubtitleCss)){
				$sponsorAppCss .= ".sponsor-app .subtitle{" .$sponsorSubtitleCss. "}";
			}
			$sponsorIconCss = null;
			if($color = soft_option("sponsored.icon.color")){
				$sponsorIconCss .= "color:" .$color. ";";
			}
			if($size = soft_option("sponsored.icon.size")){
				$sponsorIconCss .= "font-size:" .$size. "px;";
			}
			if(!empty($sponsorIconCss)){
				$sponsorAppCss .= ".sponsor-app .icon{" .$sponsorIconCss. "}";
			}
			echo $sponsorAppCss;
			echo ".totop.active {bottom: 90px!important;}";
		endif;
	?>
	<?php
	$skin = 'green';
	$parent_skins_path = get_template_directory()."/assets/css/skins";
	$child_skins_path = get_stylesheet_directory()."/assets/css/skins";
	$skins_path = is_readable($child_skins_path) ? $child_skins_path : $parent_skins_path;
	$soft_skin = soft_option('theme_skin') ?: $skin;
	$skin_path = $skins_path."/".$soft_skin.".css";
	if(is_readable($skin_path)){
		echo file_get_contents($skin_path);
	}
	$parent_icons_path = get_template_directory()."/assets/fonts/fontello/icons.css";
	$child_icons_path = get_stylesheet_directory()."/assets/fonts/fontello/icons.css";
	$skins_path = is_readable($child_icons_path) ? $child_icons_path : $parent_icons_path;
	$icons_path = get_stylesheet_directory()."/assets/fonts/fontello/icons.css";
	if(is_readable($icons_path)){
		echo file_get_contents($icons_path);
	}
	$out = '';
	// Add pros and cons icons
	$pros_icon = soft_option('pros_icon');
	$cons_icon = soft_option('cons_icon');
	if(isset($pros_icon["code"])){
		$out .= '.proslist li:before { content:'.$pros_icon["code"].';}';
	}
	if(isset($cons_icon["code"])){
		$out .= '.conslist li:before { content:'.$cons_icon["code"].';}';
	}
	echo $out;

	// Mobile styles
	?>
	@media screen and (max-width: 768px){
		<?php
		
			$logoCss = null;
			if($width = soft_option('style.logo.mobile.width')){
				$logoCss .= "width:".$width."px;";
			}
			if($height = soft_option('style.logo.mobile.height')){
				$logoCss .= "height:".$height."px;";
			}
			if(!empty($logoCss)){
				echo "#wrapper .logo img{".$logoCss."}";
			}
			$menuCss = null;
			$headerTemplate = soft_option("style.header.mobile.template");
			if($headerTemplate = 2){

			}

			$menuOpener = null;
			if($background = soft_option('style.menu.opener.default.background')){
				$menuOpener .= "background:".$background.";";
			}
			if($color = soft_option('style.menu.opener.default.color')){
				echo ".primary-menu .gn-icon div{background-color:".$color.";}";
			}
			if($width = soft_option('style.menu.opener.default.width')){
				$menuOpener .= "width:".$width."px;";
			}
			if($height = soft_option('style.menu.opener.default.height')){
				$menuOpener .= "height:".$height."px;";
			}
			if(!empty($menuOpener)){
				echo ".primary-menu .gn-icon{".$menuOpener."}";
			}

			$menuOpenerHover = null;
			if($background = soft_option('style.menu.opener.hover.background')){
				$menuOpenerHover .= "background-color:".$background.";";
			}
			if($color = soft_option('style.menu.opener.hover.color')){
				echo ".primary-menu .gn-icon:hover div, .primary-menu .gn-icon.opened div{background-color:".$color.";}";
			}
			if($width = soft_option('style.menu.opener.hover.width')){
				$menuOpenerHover .= "width:".$width."px;";
			}
			if($height = soft_option('style.menu.opener.hover.height')){
				$menuOpenerHover .= "height:".$height."px;";
			}
			if(!empty($menuOpenerHover)){
				echo ".primary-menu .gn-icon:hover, .primary-menu .gn-icon.opened{".$menuOpenerHover."}";
			}
			
			if($border = soft_option("style.header.menu.primary.border")){
				echo ".primary-menu .menu > li{border-bottom: 1px solid ".$border."!important;}";
				echo ".primary-menu .menu > li:first-child{border-top: 1px solid ".$border."!important;}";
			}

			$menuIconsCss = null;
			if($width = soft_option("style.header.menu.primary.icon.mobile.width")){
				$menuIconsCss .= "width:".$width."px;";
			}
			if($height = soft_option("style.header.menu.primary.icon.mobile.height")){
				$menuIconsCss .= "height:".$height."px;";
			}
			if($size = soft_option("style.header.menu.primary.icon.mobile.size")){
				$menuIconsCss .= "font-size:".$size."px;";
			}
			if($color = soft_option("style.header.menu.primary.icon.mobile.color")){
				$menuIconsCss .= "color:".$color.";";
			}
			if($bg = soft_option("style.header.menu.primary.icon.mobile.background")){
				$menuIconsCss .= "background-color:".$bg.";";
			}
			if($border = soft_option("style.header.menu.primary.icon.mobile.border")){
				$menuIconsCss .= "border:1px solid ".$border.";";
			}
			if($form = soft_option("style.header.menu.primary.icon.mobile..form")){
				if($form == "square"){
					$menuIconsCss .= "border-radius:5px;";
				}
				else{
					$menuIconsCss .= "border-radius:50%;";
				}
			}
			if(!empty($menuIconsCss)){
				echo ".menu-icon{".$menuIconsCss."}";
			}
			$mobileLogoHeight = soft_option("software_header.mobile.logo.height");
			

			$searchBtnCss = null;
			if($color = soft_option("style.search.icon.mobile.default.color")){
				$searchBtnCss .= "color:".$color.";";
			}
			if($bg = soft_option("style.search.icon.mobile.default.background")){
				$searchBtnCss .= "background-color:".$bg."!important;";
			}
			if($size = soft_option("style.search.icon.mobile.default.size")){
				$searchBtnCss .= "font-size:".$size."px;";
			}
			if($template = soft_option("style.header.mobile.template")){
				if(in_array($template, [2, 3])){
					$searchBtnCss .= "right:0!important;";
					echo ".primary-menu .container{flex-direction:row-reverse;}";
					echo ".gn-icon{
						margin-left:-15px;
						margin-right:0;
					}";
					echo ".primary-menu .mobile{right:auto; left:-830px;transition: left 0.2s linear;}";
					echo ".primary-menu .mobile.menu-opened{right:auto; left:0;}";
				}
				if(in_array($template, [1, 4])){
					echo ".gn-icon.opened.closer{margin-right:0;}";
				}
				if(in_array($template, [3, 4])){
					echo ".primary-menu .logo{
						width:auto;left:".($template == 3 ? "auto" :"15px")."; 
						right:".($template == 3 ? "15px" :"auto").";
					}";
					echo "#search{
						overflow:visible;
						opacity:1;
						position:absolute;
						top:0;
						margin:auto;
						left:".($template == 4 ? (soft_option("style.logo.mobile.width", 100) + 30) : 60)."px;
						right:".($template == 3 ? (soft_option("style.logo.mobile.width", 100) + 30) : 60)."px;
						z-index:1;
						text-align:center;
						bottom: 0;
						height: 40px;
					}";
					echo ".searchform{
						display:block;
						padding:0;
						width:100%;
						margin:auto;
						opacity: 1;
						visibility: visible;
						transform: translateY(0);
					}";
					
					$inputCss = "width:100%;height:40px;border-radius:50px;padding: 0 10px;";
					
					if($background = soft_option("style.search.input.mobile.default.background")){
						$inputCss .= "background-color:".$background."!important;";
					}
					if($color = soft_option("style.search.input.mobile.default.color")){
						$inputCss .= "color:".$color.";";
					}
					if($size = soft_option("style.search.input.mobile.default.size")){
						$inputCss .= "font-size:".$size."px;";
					}
					echo ".searchform .search-input{".$inputCss."}";
					echo "#search-results,#wrapper .search-button{display:none;}";

					$inputFocusCss = null;
					if($background = soft_option("style.search.input.mobile.focus.background")){
						$inputFocusCss .= "background-color:".$background.";";
					}
					if($color = soft_option("style.search.input.mobile.focus.color")){
						$inputFocusCss .= "color:".$color.";";
					}
					if(!empty($inputFocusCss)){
						echo ".searchform .search-input:focus{".$inputFocusCss."}";
					}

					$iconGoCss = "top:0;left:10px;height:27px;right:auto;";
					if($color = soft_option("style.search.icon.mobile.default.color")){
						$iconGoCss .= "color:".$color."!important;";
					}
					if($size = soft_option("style.search.icon.mobile.default.size")){
						$iconGoCss .= "font-size:".$size."px;";
					}
					echo ".go-i{".$iconGoCss."}";

					$iconGoFocusCss = "top:0;left:10px;height:27px;right:auto;";
					if($color = soft_option("style.search.icon.mobile.focus.color")){
						$iconGoFocusCss .= "color:".$color."!important;";
					}
					if($background = soft_option("style.search.icon.mobile.focus.background")){
						$iconGoFocusCss .= "background:".$background."!important;";
					}
					echo ".searching .go-i{".$iconGoFocusCss."}";
				}
			}
			if(!empty($searchBtnCss)){
				echo "#wrapper .search-button{".$searchBtnCss."}";
			}

			$searchBtnHoverCss = null;
			if($color = soft_option("style.search.icon.mobile.hover.color")){
				$searchBtnHoverCss .= "color:".$color.";";
			}
			if($bg = soft_option("style.search.icon.mobile.hover.background")){
				$searchBtnHoverCss .= "background-color:".$bg."!important;";
			}
			if($size = soft_option("style.search.icon.mobile.hover.size")){
				$searchBtnHoverCss .= "font-size:".$size."px;";
			}
			if(!empty($searchBtnHoverCss)){
				echo "#wrapper .search-button:hover{".$searchBtnHoverCss."}";
			}

			$searchBtnOpenCss = null;
			if($color = soft_option("style.search.icon.mobile.background")){
				$searchBtnOpenCss .= "color:".$color.";";
			}
			if(!empty($searchBtnOpenCss)){
				echo ".search.is-open .search-input{".$searchBtnOpenCss."}";
			}
		?>
		<?php if(post_option("cover.enable")): ;?>
			.post-page .software-header, .software-page .software-header{
				height: <?php echo post_option("cover.mobile.height", 160)?>px;
			}
		<?php endif;?>
		<?php
			// Logo
			$appLogoCss = null;
			$appLogoImgCss = null;
			if($width = soft_option("software_header.mobile.logo.width")){
				$appLogoCss .= "width:".($width + 24)."px;";
				$appLogoImgCss .="width:".$width ."px;";
			}
			if($mobileLogoHeight){
				$appLogoCss .= "height:".($mobileLogoHeight + 24)."px;";
				$appLogoImgCss .="height:".$mobileLogoHeight."px;";
			}
			if(soft_option("software_header.mobile.logo.form") == "circle"){
				$appLogoCss .= "border-radius: 50%;";
				$appLogoImgCss .= "border-radius: 50%;";
			}
			if(soft_option("software_header.layout") == 5){
				$appLogoCss .= "top: -".(($mobileLogoHeight + 24)/2)."px;";
			}else if(soft_option("software_header.layout") == 6){
				$appLogoCss .= "bottom: -".(($mobileLogoHeight + 24)/2)."px;";
			}
			if(!empty($appLogoCss)){
				echo ".software-page .software-logo{" . $appLogoCss ."}";
			}
			if(!empty($appLogoImgCss)){
				echo ".software-page .software-logo img{" . $appLogoImgCss ."}";
			}
			if(soft_option($type.'_header.layout') == 6 && post_option("cover.enable")){
				echo ".software-page .software-header{padding: 0;margin-bottom:".(($mobileLogoHeight + 24)/2)."px}";
				echo ".software-header.has-cover .software-details {padding:0;height:100%;}";
			}

			$postTitleCss = null;
			if($size = soft_option("style.".$type.".mobile.title.font.size")){
				$postTitleCss .= "font-size:" .$size. "px!important;";
			}
			if($align = soft_option("style.".$type.".mobile.title.align")){
				$postTitleCss .= "text-align:" .$align. "!important;";
			}
			if($align = soft_option("style.".$type.".mobile.title.height")){
				$postTitleCss .= "line-height:" .$align. "px!important;";
			}
			if(!empty($postTitleCss)){
				echo ".post-title{" . $postTitleCss ."}";
			}
			echo ".tdlink .col-rating{text-align: center;}";
		?>
		<?php 

			$postMetaCss = null;
			$postMetaIconCss = null;
			$layout = soft_option($type."_meta.mobile.meta.layout");
			if($layout == 2){
				$postMetaCss .= "display: flex;";
				if(in_array(soft_option($type.'_header.layout', 1), [4, 5])){
					$postMetaCss .= "justify-content: center;";
				}
				$postMetaIconCss .= "float: none;";
			}
			else{
				$postMetaCss .= "line-height:".soft_option("style.".$type.".mobile.meta.height", 30)."px!important;";
			}
			if($size = soft_option("style.".$type.".mobile.meta.font.size")){
				$postMetaCss .= "font-size:" .$size. "px;";
			}
			if($align = soft_option("style.".$type.".mobile.meta.align")){
				$postMetaCss .= "text-align:" .$align. "!important;";
			}
			if(!empty($postMetaCss)){
				echo ".".$type."-page .software-meta{" . $postMetaCss ."}";
			}

			if($size = soft_option("style.".$type.".mobile.meta.icon.size")){
				$postMetaIconCss .= "font-size:" .$size. "px;";
			}
			if(!empty($postMetaIconCss)){
				echo ".".$type."-page .software-meta span:before{" . $postMetaIconCss ."}";
			}
		?>
		<?php
			$entryCss = null;
			if($size = soft_option("style.".$type.".content.mobile.font.size")){
				$entryCss .= "font-size:" .$size. "px;";
			}
			if($height = soft_option("style.".$type.".content.mobile.font.height")){
				$entryCss .= "line-height:" .$height. "px;";
			}
			if($color = soft_option("style.".$type.".content.mobile.text.color")){
				$entryCss .= "color:" .$color. ";";
			}
			if(!empty($entryCss)){
				echo ".".$type."-page .entry{" . $entryCss ."}";
			}
			
			if($margin = soft_option("style.".$type.".content.mobile.margin")){
				echo ".".$type."-page .entry p{margin:" .$margin. "px 0;}";
			}

			if($h1 = soft_option("style.".$type.".content.mobile.heading.h1.size")){
				echo ".".$type."-page .entry h1{font-size:" .$h1. "px;}";
			}
			if($h2 = soft_option("style.".$type.".content.mobile.heading.h2.size")){
				echo ".".$type."-page .entry h2{font-size:" .$h2. "px;}";
			}
			if($h3 = soft_option("style.".$type.".content.mobile.heading.h3.size")){
				echo ".".$type."-page .entry h3{font-size:" .$h3. "px;}";
			}
			if($h4 = soft_option("style.".$type.".content.mobile.heading.h4.size")){
				echo ".".$type."-page .entry h4{font-size:" .$h4. "px;}";
			}
			if($h5 = soft_option("style.".$type.".content.mobile.heading.h5.size")){
				echo ".".$type."-page .entry h5{font-size:" .$h5. "px;}";
			}
			if($h6 = soft_option("style.".$type.".content.mobile.heading.h6.size")){
				echo ".".$type."-page .entry h6{font-size:" .$h6. "px;}";
			}
			if($height = soft_option("style.".$type.".content.mobile.heading.height")){
				echo ".entry h1,.entry h2,.entry h3,.entry h4,.entry h5,.entry h6{line-height:" .$height. "px;}";
			}

		?>
		<?php
		$copyrightCss = null;
		echo "#wrapper .footer_2{padding:15px 0;}";
		if(has_nav_menu( 'footer' )){
			echo ".footer-menu li a{padding:10px 10px;}";
			echo ".footer-menu li:first-child a{padding-".(is_rtl(  ) ? "right" :"left").":10px;}";
			$copyrightCss .= "text-align:center;";
		}
		$copyrightCss .= "order:3;";
		echo "#wrapper .copyright{".$copyrightCss."}";
		?>
		
	}

	<?php
	$included = [];
	$code_number = !empty(soft_option("code_number")) ? "?cd=". soft_option("code_number") : "";
	foreach($required_fonts as $font):
		if(in_array($font["name"], $included)):
			continue;
		endif;
		$included[] = $font["name"];
		?>
		<?php echo "\n";?>
		@font-face {
			font-family: '<?php echo $font['name']?>';
			font-display: <?php echo (isset($font['display']) ? $font['display'] :"swap")?>;
			src: url('<?php echo (wp_http_validate_url($font['path']) ? $font["path"] : get_template_directory_uri() . $font["path"] . $code_number)?>') format('<?php echo $font['format']?>');
			font-weight: <?php echo (isset($font['weight']) ? $font['weight'] :"swap")?>;
			font-style: <?php echo (isset($font['style']) ? $font['style'] :"normal")?>;
		}
	<?php endforeach;?>
</style>