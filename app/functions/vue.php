<?php

/**
 * Function to hold main vue data
 *
 */
function vue_app(){
  $config = [
      'assets_path'   =>  soft_asset_path(),
      'home_url'      =>  home_url(''),
      'blogname'      =>  get_bloginfo('name'),
      'theme_ver'     =>  THEME_VER,
      'developer_url' =>  'https://qalab.dev',
      'theme_name'    =>  THEME_NAME,
      'current_year'  =>  date('Y'),
      'translation'   =>  soft_translation('dashboard'),
      'default_icons' =>  soft_icons()->getIcons(),
      'soft_fonts'    =>  get_option('soft_fonts', [] ),
      'ajaxurl'       =>  admin_url('admin-ajax.php'),
      'isRtl'         =>  is_rtl(),
			'lang'         	=>  get_locale(  ),
      'action'        =>  "",
      'is_wordpress'  =>  true,
      'nonce'         =>  wp_create_nonce("wp_rest"),
    ];
    $config = apply_filters( "vue_config", $config );
    return $config;
}
