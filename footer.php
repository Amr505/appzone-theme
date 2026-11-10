<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
global $soft_page;
?>
	<div id="footer">
		<?php if(!soft_option('hide_footer')): ?>
		<div class="footer_1 clearfix">
			<div class="container">
				<?php 
					if(is_active_sidebar( 'footer-widget' )):
						dynamic_sidebar('footer-widget');
					endif;
				?>
			</div>
		</div>
		<?php endif; ?>
		<?php 
			$parts = [["value" => "menu"],["value" => "copyright"],["value" => "social"]];
			if(soft_option("footer.parts", false)){
				$parts = soft_option("footer.parts");
			}
			$social = array_filter($parts, function($part){
				return $part["value"] === "copyright";
			});
			$hasSocial = reset($social);
		?>	
		<div class="footer_2<?php echo (soft_option('show_bottom_social') && !empty(soft_option('socials')) && !empty($hasSocial) ? " has-social" : "") ?>">
			<div class="container f-row">
				<?php 
					foreach($parts as $part) {
						get_template_part('app/views/common/'.$part["value"]);
					}
				?>
			</div>
		</div>
		<?php if(soft_option('totop_button')): ?>
			<div class="totop icon-<?php echo esc_attr(soft_option('totop_icon')).' '.esc_attr(soft_option('totop_position')) ?>">
			</div>
		<?php endif;?>
	</div><!-- #footer -->
</div><!-- #wrapper -->
<?php get_template_part('app/views/common/sponsor'); ?>
<script>
<?php 
	$soft_data = [
		"ajaxurl" => site_url('wp-admin/admin-ajax.php') ,
		"post_id" => get_the_ID(),
		"search"	=> [
			"mobile" => soft_option('search.ajax.mobile') && !in_array(soft_option("style.header.mobile.template"), [3, 4]),
			"desktop" => soft_option('search.ajax.desktop'),
			"icon" => [
				"default"	=> soft_option('style.search.icon.desktop.default.code'),
				"focus"	=> soft_option('style.search.icon.desktop.focus.code'),
			],
		]
	]
?>
var soft = <?php echo json_encode($soft_data); ?>
</script>
<?php if(!soft_option('selection.enabled')):?>
<script type="text/javascript">
	window.addEventListener('contextmenu', (event) => {
		event.preventDefault();
		alert("<?php echo soft_option('selection.message', __("Copying is not allowed!", "sd")); ?>");
	});
</script>
<?php endif;?>
<?php if(soft_can_lazy($soft_page) && (soft_option('lazy_scripts') || soft_option('lazy_ads') || soft_option('lazy_loading'))):?>
<script>
  var fired = false;
  function lazyScript(e){
    if (fired) return;
    fired = true;
    ['touchstart', 'click', 'scroll', 'mousemove'].forEach(function(event){
      window.removeEventListener(event, lazyScript);
    });
		// Analytics
		<?php get_template_part('app/parts/analytics');?>
		// Ads
		<?php if(!soft_option('disable_ads') && !empty(soft_option('default_ads')) && soft_option('lazy_ads')):?>
		(function() { var ad = document.createElement('script'); ad.type = 'text/javascript'; ad.async = true; ad.src = 'https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js'; var sc = document.getElementsByTagName('script')[0]; sc.parentNode.insertBefore(ad, sc); })();
		<?php endif;?>
		<?php if(soft_option('lazy_scripts')):
			$code_number = !empty(soft_option("code_number")) ? "&cd=". soft_option("code_number") : "";
		?>
			(function(d, s, id) {setTimeout(function () {var js, fjs = d.getElementsByTagName(s)[0];if (d.getElementById(id)) return;js = d.createElement(s); js.id = id;js.src ='<?php echo get_template_directory_uri().'/assets/js/jquery.js'?>';fjs.parentNode.insertBefore(js, fjs);},1000);}(document, 'script', 'jquery'));
			var load_app = setInterval(function(){
				if(window.jQuery){
				(function(d, s, id) {setTimeout(function () {var js, fjs = d.getElementsByTagName(s)[0];if (d.getElementById(id)) return;js = d.createElement(s); js.id = id;js.src ='<?php echo get_template_directory_uri().'/assets/js/app.js?ver='.THEME_VER . ($code_number)?>';fjs.parentNode.insertBefore(js, fjs);},1000);}(document, 'script', 'app'));
				clear();
				}
			}, 500);
			function clear(){
				clearInterval(load_app);
			}
		<?php endif;?>
  }
  ['touchstart', 'click', 'scroll', 'mousemove'].forEach(function(event){
      window.addEventListener(event, lazyScript);
  });
</script>
<?php endif;?>
<?php if(soft_option('tracking_id') && (!soft_can_lazy($soft_page) || !soft_option('lazy_scripts'))):?>
<?php if(str_starts_with(soft_option("tracking_id"), "G-")): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo soft_option('tracking_id'); ?>"></script>
<?php endif; ?>
<script>
<?php get_template_part('app/parts/analytics');?>
</script>
<?php endif;?>
<?php wp_footer();?>
<?php do_action('soft_footer_codes'); ?>
</body>
</html>
