<?php
/**
 * Class for cache handling
 */
class Upgrade{

	private static $instance;
	private $current_version = THEME_VER;

	private function __construct()
	{
	}

	public static function getInstance()
	{
		if ( is_null( self::$instance ) )
		{
		  self::$instance = new self();
		}
		return self::$instance;
	}
	public function run(){
		if(!get_option( "soft_options")){
			update_option("soft_options", $this->defaultOptions());
		}
		elseif(version_compare($this->getDbVersion(), $this->current_version ?? "", '<')){
			$this->makeUpdates();
		}
		update_option('softdown_ver', $this->current_version);
	}
	private function getDbVersion()
	{
		$db = get_option( 'softdown_ver', '0' );
		return $db;
	}
	private function makeUpdates()
	{
		
		if(version_compare($this->getDbVersion(), "2.0.1", '<')){
			// Update settings
			$new_options = $this->defaultOptions();
			$new_options["enable_apps_category"] = !empty(soft_option("software_category"));
			$new_options["theme_layout"] = soft_option("theme_layout");
			$new_options["theme_skin"] = soft_option("theme_skin");
			$new_options["logo"] = soft_option("logo");
			$new_options["favicon"] = soft_option("favicon");
			$new_options["tracking_id"] = soft_option("tracking_id");
			$new_options["lazy_loading"] = soft_option("lazy_loading");
			$new_options["lazy_background"] = soft_option("lazy_background");
			$new_options["lazy_scripts"] = soft_option("lazy_scripts");
			$new_options["lazy_ads"] = soft_option("lazy_ads");
			$new_options["related_soft_title"] = soft_option("related_soft_title");
			$new_options["related_soft_icon"] = soft_option("related_soft_icon");
			$new_options["related_post_title"] = soft_option("related_post_title");
			$new_options["related_post_icon"] = soft_option("related_post_icon");
			$new_options["download_timer"] = soft_option("download_timer");
			$new_options["download_target"] = soft_option("download_target");
			$new_options["category_template"] = soft_option("category_template");
			$new_options["category_display"] = soft_option("category_display");
			$new_options["version_template"] = soft_option("version_template");
			$new_options["tag_template"] = soft_option("tag_template");
			$new_options["tag_display"] = soft_option("tag_display");
			$new_options["page_template"] = soft_option("page_template");
			$new_options["home_template"] = soft_option("home_template");
			$new_options["home_display"] = soft_option("home_display");
			$new_options["home_layout"] = soft_option("home_layout");
			$new_options["post_template"] = soft_option("single_template");
			$new_options["software_template"] = soft_option("single_template");
			$new_options["download_template"] = soft_option("download_template");
			$new_options["search_template"] = soft_option("search_template");
			$new_options["comment_icon"] = soft_option("comment_icon");
			$new_options["comment_color"] = soft_option("comment_color");
			$new_options["comment_title"] = soft_option("comment_title");
			$new_options["enable_comments"] = soft_option("enable_comments");
			$new_options["totop_position"] = soft_option("totop_position");
			$new_options["totop_icon"] = soft_option("totop_icon");
			$new_options["copyright"] = soft_option("copyright");
			$new_options["custom_header_code"] = soft_option("custom_header_code");
			$new_options["custom_footer_code"] = soft_option("custom_footer_code");
			$new_options["top_dl_btn"]["enable"] = soft_option("top_dl_btn");
			$new_options["bottom_dl_btn"]["enable"] = soft_option("bottom_dl_btn");
			$new_options["style"]["body"]["width"] = soft_option("layout_width");
			$new_options["style"]["logo"]["desktop"]["width"] = soft_option("logo_width");
			$new_options["style"]["logo"]["mobile"]["width"] = soft_option("logo_width");
			$new_options["header"]["desktop"]["icon"]= soft_option("enable_menu_icon");
			$new_options["header"]["mobile"]["icon"]= soft_option("enable_menu_icon");
			$new_options["software_header_banner"]= soft_option("single_header_banner");
			$new_options["post_header_banner"]= soft_option("single_header_banner");
			$new_options["software_footer_banner"]= soft_option("single_footer_banner");
			$new_options["post_footer_banner"]= soft_option("single_footer_banner");
			$new_options["enable_post_tags"]= soft_option("enable_tags");
			$new_options["enable_software_tags"]= soft_option("enable_tags");
			$new_options["top_dl_btn"]["title"]= soft_option("top_dl_btn_text");
			$new_options["bottom_dl_btn"]["title"]= soft_option("bottom_dl_btn_text");
			$new_options["software_faq_block"]= soft_option("faq_block");
			$new_options["post_faq_block"]= soft_option("faq_block");
			$new_options["software_faq_title"]= soft_option("faq_title");
			$new_options["post_faq_title"]= soft_option("faq_title");
			$new_options["socials"]= soft_option("socials");
			$new_options["show_top_social"]= soft_option("show_social");
			$new_options["show_bottom_social"]= soft_option("show_social");
			$new_options["version_ads"]= soft_option("version_banner");
			$new_options["software_faq_schema"]= soft_option("faq_schema");
			$new_options["post_faq_schema"]= soft_option("faq_schema");
			$new_options["post_schema"]= soft_option("article_schema");
			$new_options["post_schema"]= soft_option("article_schema");
			$new_options["default_font"] = soft_option("default_font");
			$new_options["style"]["post"]["content"]["font"]["size"] = soft_option("post_content_size");
			$new_options["style"]["post"]["content"]["font"]["height"] = soft_option("post_line_height");
			$new_options["pros_icon"]["code"] = soft_option("pros_icon_code");
			$new_options["cons_icon"]["code"] = soft_option("cons_icon_code");
			$new_options["placeholder"] = str_replace("softdown-2.0.0", "softdown", str_replace("https://softdown.test", home_url() , soft_option("placeholder")));
			
			// Update Ads
			$publisher = [];
			$publisher["id"] = !empty($new_options["adsense_id"]) ? $new_options["adsense_id"] : "Publisher 1#";
			$ads = [];
			$defAd = [
				"name" => "header",
				"title" => "Ad in header",
				"slot" => null,
				"code" => null,
				"min"  => null,
				"active" => "desktop",
				"mobile" => [
					"enable" => true,
					"size" => "auto"
				],
				"desktop" => [
					"enable" => true,
					"size" => 
					"728x90"
				]
			];
			
			// Header ad
			$defAd["name"] = "header";
			$defAd["title"] = __("Ad in header", "sd");
			$defAd["slot"] = soft_option("header_slot");
			$defAd["code"] = soft_option("custom_header_slot");
			$defAd["mobile"]["size"] = soft_option("header_slot_mobile_format");
			$defAd["desktop"]["size"] = soft_option("header_slot_desktop_format");
			$defAd["mobile"]["enable"] = soft_option("header_banner");
			$defAd["desktop"]["enable"] = soft_option("header_banner");
			$ads[] = $defAd;
			// Footer ad
			$defAd["name"] = "footer";
			$defAd["title"] = __("Ad in footer", "sd");
			$defAd["slot"] = soft_option("footer_slot");
			$defAd["code"] = soft_option("custom_footer_slot");
			$defAd["mobile"]["size"] = soft_option("footer_slot_mobile_format");
			$defAd["desktop"]["size"] = soft_option("footer_slot_desktop_format");
			$defAd["mobile"]["enable"] = soft_option("footer_banner");
			$defAd["desktop"]["enable"] = soft_option("footer_banner");
			$ads[] = $defAd;
			// Above content ad
			$defAd["name"] = "above_content";
			$defAd["title"] = __("Ad above content", "sd");
			$defAd["slot"] = soft_option("above_slot");
			$defAd["code"] = soft_option("custom_above_slot");
			$defAd["mobile"]["size"] = soft_option("above_slot_mobile_format");
			$defAd["desktop"]["size"] = soft_option("above_slot_desktop_format");
			$defAd["mobile"]["enable"] = soft_option("above_banner");
			$defAd["desktop"]["enable"] = soft_option("above_banner");
			$ads[] = $defAd;
			// Below content ad
			$defAd["name"] = "below_content";
			$defAd["title"] = __("Ad below content", "sd");
			$defAd["slot"] = soft_option("below_slot");
			$defAd["code"] = soft_option("custom_below_slot");
			$defAd["mobile"]["size"] = soft_option("below_slot_mobile_format");
			$defAd["desktop"]["size"] = soft_option("below_slot_desktop_format");
			$defAd["mobile"]["enable"] = soft_option("below_banner");
			$defAd["desktop"]["enable"] = soft_option("below_banner");
			$ads[] = $defAd;
			// Below post ad
			$defAd["name"] = "below_post";
			$defAd["title"] = __("Ad below post", "sd");
			$defAd["slot"] = soft_option("below_content_slot");
			$defAd["code"] = soft_option("custom_below_content_slot");
			$defAd["mobile"]["size"] = soft_option("below_content_slot_mobile_format");
			$defAd["desktop"]["size"] = soft_option("below_content_slot_desktop_format");
			$defAd["mobile"]["enable"] = soft_option("below_content_banner");
			$defAd["desktop"]["enable"] = soft_option("below_content_banner");
			$ads[] = $defAd;
			// Download ad
			$defAd["name"] = "download";
			$defAd["title"] = __("Ad in download page", "sd");
			$defAd["slot"] = soft_option("download_slot");
			$defAd["code"] = soft_option("custom_download_slot");
			$defAd["mobile"]["size"] = soft_option("download_slot_mobile_format");
			$defAd["desktop"]["size"] = soft_option("download_slot_desktop_format");
			$defAd["mobile"]["enable"] = soft_option("download_banner");
			$defAd["desktop"]["enable"] = soft_option("download_banner");
			$ads[] = $defAd;
			// version ad
			$defAd["name"] = "version";
			$defAd["title"] = __("Ad in version page", "sd");
			$defAd["slot"] = soft_option("version_slot");
			$defAd["code"] = soft_option("custom_version_slot");
			$defAd["mobile"]["size"] = soft_option("version_slot_mobile_format");
			$defAd["desktop"]["size"] = soft_option("version_slot_desktop_format");
			$defAd["mobile"]["enable"] = soft_option("version_banner");
			$defAd["desktop"]["enable"] = soft_option("version_banner");
			$ads[] = $defAd;
			// ad1 ad
			$defAd["name"] = "ad1";
			$defAd["title"] = __("Ad shortcode 1", "sd");
			$defAd["slot"] = soft_option("ad1_slot");
			$defAd["code"] = soft_option("custom_ad1_slot");
			$defAd["mobile"]["size"] = soft_option("ad1_slot_mobile_format");
			$defAd["desktop"]["size"] = soft_option("ad1_slot_desktop_format");
			$defAd["mobile"]["enable"] = soft_option("ad1_banner");
			$defAd["desktop"]["enable"] = soft_option("ad1_banner");
			$ads[] = $defAd;
			// ad2 ad
			$defAd["name"] = "ad2";
			$defAd["title"] = __("Ad shortcode 1", "sd");
			$defAd["slot"] = soft_option("ad2_slot");
			$defAd["code"] = soft_option("custom_ad2_slot");
			$defAd["mobile"]["size"] = soft_option("ad2_slot_mobile_format");
			$defAd["desktop"]["size"] = soft_option("ad2_slot_desktop_format");
			$defAd["mobile"]["enable"] = soft_option("ad2_banner");
			$defAd["desktop"]["enable"] = soft_option("ad2_banner");
			$ads[] = $defAd;
			// ad3 ad
			$defAd["name"] = "ad3";
			$defAd["title"] = __("Ad shortcode 1", "sd");
			$defAd["slot"] = soft_option("ad3_slot");
			$defAd["code"] = soft_option("custom_ad3_slot");
			$defAd["mobile"]["size"] = soft_option("ad3_slot_mobile_format");
			$defAd["desktop"]["size"] = soft_option("ad3_slot_desktop_format");
			$defAd["mobile"]["enable"] = soft_option("ad3_banner");
			$defAd["desktop"]["enable"] = soft_option("ad3_banner");
			$ads[] = $defAd;
			// auto ad
			$defAd["name"] = "auto";
			$defAd["title"] = __("Ad shortcode 1", "sd");
			$defAd["slot"] = soft_option("auto_slot");
			$defAd["code"] = soft_option("custom_auto_slot");
			$defAd["after"] = soft_option("auto_banner_interval");
			$defAd["number"] = soft_option("auto_banner_count");
			$defAd["mobile"]["size"] = soft_option("auto_slot_mobile_format");
			$defAd["desktop"]["size"] = soft_option("auto_slot_desktop_format");
			$defAd["mobile"]["enable"] = soft_option("auto_banner");
			$defAd["desktop"]["enable"] = soft_option("auto_banner");
			$ads[] = $defAd;

			$publisher["ads"] = $ads;
			$new_options["ads_accounts"] = [$publisher];
			$new_options["disable_ads"] = soft_option("disable_ads");
			
			update_option("soft_options", $new_options);
			
			
			// Update category icon & layout term meta
			$terms = get_terms();
			foreach($terms as $term){
				if(!is_wp_error( $term )){
					$category_meta = [];
					$layout = get_term_meta( $term->term_id, "layout" , true );
					$layout = !empty($layout) ? $layout : ($term->taxonomy == "categories" ? "software" : "post");
					$icon = get_term_meta( $term->term_id, "icon" , true );
					if(!empty($layout)){
						$category_meta["layout"] = $layout;
					}
					if(!empty($icon)){
						$category_meta["icon"] = $icon;
					}
					if(!empty($category_meta)){
						update_term_meta($term->term_id, "category_meta", $category_meta);
					}
				}
			}

			
			// Upgrade page builder
			global $get_meta;
			$args = array(
				'post_type' => 'page',
				'posts_per_page' => -1
			);
			$query = new WP_Query( $args );
			foreach($query->posts as $page){
				$get_meta = get_post_custom($page->ID);
				if(get_meta("soft_builder") && !empty(get_meta("soft_blocks"))){
					$soft_builder = [];
					$soft_builder["enable"] = true;

					$blocks = [];
					$oldBlocks = get_meta("soft_blocks");
					foreach($oldBlocks as $block){
						$newBlock = is_array($block) ? $block : [];
						$newBlock["hide_dbtn"] = empty($block["enable_dbtn"]);
						$newBlock["unique"] = soft_rand(8);
						$newBlock["post_type"] = in_array($block["id"], ["block_grid_post", "block_post_one_column"]) ? "post" : "software";
						$newBlock["style"]["header"]["icon"]["code"] = $block["icon"];
						$newBlock["style"]["header"]["icon"]["background"] = $block["color"];
						$newBlock["style"]["header"]["border"] = $block["color"];
						$blocks[] = $newBlock;
					}
					$soft_builder["blocks"] = $blocks;
					$save = update_post_meta( $page->ID, "soft_builder",  $soft_builder);
					if($save){
						delete_post_meta( $page->ID, "soft_blocks");
					}
				}
			}
		}
		if(version_compare($this->getDbVersion(), "2.0.4", '<') && !empty(soft_option("placeholder"))){
			$new_options = get_option( "soft_options");
			$new_options["placeholder"] = str_replace("softdown-2.0.0", "softdown", str_replace("https://softdown.test", home_url() , soft_option("placeholder")));
			update_option("soft_options", $new_options);
		}
	}

	public function defaultOptions()
	{
		$config_file = get_template_directory()."/app/Admin/default.conf";
		if(is_readable($config_file)){
			$conf = file_get_contents($config_file);
			$settings = unserialize(base64_decode($conf));
			return $settings;
		}
		return [];
	}
}

if(!function_exists('soft_upgrade')){
	function soft_upgrade(){
		return Upgrade::getInstance();
	}
}

soft_upgrade()->run();