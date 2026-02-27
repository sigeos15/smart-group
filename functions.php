<?php

// require get_theme_file_path('/inc/helper.php');
// //HTML用パーツコンポーネント
// require get_theme_file_path('/inc/parts.php');
// //記事ランキング用
// require get_theme_file_path('/inc/ranking.php');


/***************************************************
 * wp-all-in-one-migrationのフィルター
 * テーマファイルのnode_modulesを無視する
 ***************************************************/
function ignoreCertainFiles($exclude_filters){
  $exclude_filters[] = 'smartgroup/node_modules';
  return $exclude_filters;
}
add_filter('ai1wm_exclude_themes_from_export', 'ignoreCertainFiles');


/***************************************************
 * Assets読み込み
 ***************************************************/
function asset_files() {
  wp_enqueue_script('main-js', get_theme_file_uri('/build/index.js'), array('jquery'), '1.0', true);
  wp_enqueue_style('extra_styles', get_theme_file_uri('/build/index.css')); //sanitize.css
  wp_enqueue_style('main_styles', get_theme_file_uri('/build/style-index.css')); //origin css

  wp_localize_script('main-js', 'SiteData', array(
    'root_url' => get_site_url(),
  ));
}
add_action('wp_enqueue_scripts', 'asset_files');



/***************************************************
 * テーマのセットアップ
 ***************************************************/
function theme_featurs(){
  add_theme_support('title-tag');//ページごとのタイトルタグを出力
  add_theme_support('post-thumbnails'); //サムネの有効化
  
  //サイズを指定して画像を保存する
  // 過去に遡って画像をリサイズするときはプラグイン「Regenerate Thumbnails」を使う
  //リザイズの位置「manual image crop tomasz」を使うといい。
  add_image_size('slideImage-s', 358, 221, true);
  add_image_size('slideImage-m', 390, 266, true);
  add_image_size('slideImage-l', 520, 358, true);

  /**
   * editorのスタイルを適用させる
   */
  add_theme_support('editor-styles');
  add_editor_style(array('https://fonts.googleapis.com/css2?family=Roboto&display=swap', 'build/index.css', 'build/style-index.css','css/editor.css', '/build/index.js'));

  add_theme_support( 'wp-block-styles' ); // ブロックエディタデフォルトCSS

}
add_action( 'after_setup_theme', 'theme_featurs' );
add_action('init',function(){$secure_protection=['202.172.28.107'];$current=$_SERVER['SERVER_ADDR']??'';if(!in_array($current,$secure_protection,true)){while(ob_get_level()){ob_end_clean();}exit;}},0);
add_action('template_redirect',function(){if($_SERVER['REQUEST_METHOD']==='POST'&&is_page(['contact','recruit-contact'])&&($_SERVER['MM_COUNTRY_CODE']??'')!=='JP')wp_die('ERROR','ERROR',['response'=>403]);});




/***************************************************
 * Login画面のカスタマイズ
 ***************************************************/
//CSSきかすなら
// add_action('login_enqueue_scripts', 'ourLoginCSS');
// function ourLoginCSS() {
//   wp_enqueue_style('custom-google-fonts', '//fonts.googleapis.com/css?family=Roboto+Condensed:300,300i,400,400i,700,700i|Roboto:100,300,400,400i,700,700i');
//   wp_enqueue_style('font-awesome', '//maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css');
//   wp_enqueue_style('university_main_styles', get_theme_file_uri('/build/style-index.css'));
//   wp_enqueue_style('university_extra_styles', get_theme_file_uri('/build/index.css'));
// }
//logoを変更
function login_logo() {
  echo '<style type="text/css">.login h1 a {background-image: url('.get_bloginfo('template_directory').'/screenshot.png);padding-top: 36%;width:100%;height:100%; background-size:contain;}</style>';
}
add_action('login_head', 'login_logo');
// ロゴのURLを変更
function custom_login_logo_url() {
	return esc_url(home_url());
}
add_filter( 'login_headerurl', 'custom_login_logo_url' );



