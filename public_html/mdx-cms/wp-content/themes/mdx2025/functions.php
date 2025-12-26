<?php
//WYSWIGの自動整形を無効化（必要な場合は各表示テンプレートで有効化）
remove_filter('the_content', 'wpautop');
remove_filter('the_excerpt', 'wpautop');

// 親ページを持つ子ページの場合、親ページのスラッグを取得
function is_parent_slug() {
  global $post;
  if ($post->post_parent) {
    $post_data = get_post($post->post_parent);
    return $post_data->post_name;
  }
}

global $_initial_page_list;
$_initial_page_list = array(
  "seo-settings"  => "【設定用】SEO設定",
  //"site-settings" => "【設定用】サイト共通設定",
);

//管理画面のメニュー非表示
function remove_menu() {
		remove_menu_page('edit.php'); // 投稿
		remove_menu_page('link-manager.php'); // リンク
		remove_menu_page('edit-comments.php'); // コメント
		//remove_menu_page('tools.php'); // ツール
		}
add_action('admin_menu', 'remove_menu');
	
//ログイン画面のアイコン変更
function custom_login_logo() {
        echo '<style type="text/css">.login h1 a { background: url('.get_bloginfo('template_directory').'/img/common/logo.svg) 50% 50% no-repeat !important;width:320px;height:100px; }</style>';
}

add_action('login_head', 'custom_login_logo');


//ログインのURL変更
function custom_login_logo_url() {
	return get_bloginfo( 'url' );
}
add_filter( 'login_headerurl', 'custom_login_logo_url' );


//不要タグ削除
remove_action('wp_head','wp_generator');
remove_action('wp_head', 'wp_shortlink_wp_head');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'feed_links_extra', 3);
remove_action('wp_head', 'feed_links', 2);
remove_action('wp_head','adjacent_posts_rel_link_wp_head');
remove_action('wp_head', 'rel_canonical');
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
remove_action( 'wp_head', 'wp_oembed_add_host_js' );
remove_action('wp_head','rest_output_link_wp_head');
remove_filter( 'wp_robots', 'wp_robots_max_image_preview_large' );
add_action('wp_enqueue_scripts', 'remove_global_styles');
function remove_global_styles() {
  wp_dequeue_style('global-styles');
}


//管理画面ヘッダー非表示
function mytheme_admin_bar_render() {
    global $wp_admin_bar;
   	$wp_admin_bar->remove_menu('new-content'); //新規追加
   	$wp_admin_bar->remove_menu('view'); //プレビュー
    $wp_admin_bar->remove_menu('comments'); //コメント
}
add_action( 'wp_before_admin_bar_render', 'mytheme_admin_bar_render' );


//Types ショートコード非表示
/*
add_action('admin_print_styles', 'admin_preview_css_custom');
function admin_preview_css_custom() {
   echo '<style>.wp-core-ui .wp-editor-tools .wp-media-buttons .wpv-shortcode-post-icon {display: none;}</style>';
}
*/

//wordpressでiframeを許可
add_filter('content_save_pre','test_save_pre');
 
function test_save_pre($content){
    global $allowedposttags;
 
    // iframeとiframeで使える属性を指定する
    $allowedposttags['iframe'] = array('class' => array () , 'src'=>array() , 'width'=>array(),
    'height'=>array() , 'frameborder' => array() , 'scrolling'=>array(),'marginheight'=>array(),
    'marginwidth'=>array());
 
    return $content;
}
//wordpressでiframeを許可　ここまで


// 独自HTMLでのページネーション https://kotaeta.com/55551134
function the_pagination() {
  global $wp_query;
  $big = 999999999;//need an unlikely integer
  $paginate_links = paginate_links( array(
    'base'      => str_replace( $big, '%#%', get_pagenum_link( $big ) ),
    'format'    => '?paged=%#%',
    'current'   => max( 1, get_query_var('paged') ),
    'total'     => $wp_query->max_num_pages,
    'prev_text' => __('← Previous'),
    'next_text' => __('Next →'),
    'type'      => 'array'
  ));
  echo "<nav class='pagination'>\n<ul class='page-numbers-list'>"; //HTML改行
  foreach ( $paginate_links as $pgl ) {
    echo "<li>".$pgl."</li>";
  }
  echo "</ul>\n</nav>"; //HTML改行
}


//表示件数変更
function my_post_queries( $query ) {
  // 管理画面のクエリを変更せず、さらにメインクエリだけにする
  if ( ! is_admin() && $query->is_main_query() ) {
  }

}
add_action( 'pre_get_posts', 'my_post_queries' );


// アーカイブ表記に「年」を追加
function my_archives_link($html){
  if(preg_match('/[0-9]+?<\/a>/', $html))
  $html = preg_replace('/([0-9]+?)<\/a>/', '$1年</a>', $html);
  if(preg_match('/title=[\'\"][0-9]+?[\'\"]/', $html))
  $html = preg_replace('/(title=[\'\"][0-9]+?)([\'\"])/', '$1年$2', $html);
  return $html;
}
add_filter('get_archives_link', 'my_archives_link', 10);


//メディアにSVGアップロード許可
function cc_mime_types($mimes) {
  $mimes['svg'] = 'image/svg+xml';
  return $mimes;
}
add_filter('upload_mimes', 'cc_mime_types');

// All in one seo pack で出来ないTitle制御
add_filter( 'aioseop_title', 'custom_aioseop_title' );
function custom_aioseop_title( $title ) {
  if ( is_post_type_archive('news') ) {
    $title = 'ニュース';
  }
  return $title;
}

// パスワード保護「保護中：」の文言削除
add_filter('protected_title_format', 'remove_protected');
function remove_protected($title) {
	return '%s';
}


// パスワード保護 Cookie保持時間変更
function custom_postpass_time() {
    require_once ABSPATH . 'wp-includes/class-phpass.php';
    $hasher = new PasswordHash( 8, true );
    setcookie( 'wp-postpass_' . COOKIEHASH, $hasher->HashPassword( wp_unslash( $_POST['post_password'] ) ), time() + HOUR_IN_SECONDS, COOKIEPATH );
    wp_safe_redirect( wp_get_referer() );
    exit();
}
add_action( 'login_form_postpass', 'custom_postpass_time' );


// WordPressの「REST API」へのアクセスは誰でもできないように「ログインしているユーザーのみ許可する方法」
add_filter( 'rest_authentication_errors', function( $result ) {
  if ( ! empty( $result ) ) {
    return $result;
  }
  //wordpress-popular-postsのエンドポイントは許可する
  if ( strpos( $_SERVER['REQUEST_URI'], '/wordpress-popular-posts/v2' ) !== false ) {
    return $result;
  }
  
  if ( strpos( $_SERVER['REQUEST_URI'], '/search-regex/v1/search' ) !== false ) {
    return $result;
  }
  //aioi/v1のエンドポイントは許可する
  if ( strpos( $_SERVER['REQUEST_URI'], '/aioi/v1' ) !== false ) {
    return $result;
  }
  if ( ! is_user_logged_in() ) {
    return new WP_Error( 'restx_logged_out', 'Sorry, you must be logged in to make a request.', array( 'status' => 401 ) );
  }
  return $result;
});
include_once get_stylesheet_directory()."/include/define.php";
//管理画面用の設定追加
include_once get_stylesheet_directory()."/include/admin.php";
//独自関数設定追加
include_once get_stylesheet_directory()."/include/functions.php";
//カスタムポストタイプの設定読み込み
include_once get_stylesheet_directory()."/include/cpt.php";
//ACFの設定読み込み
include_once get_stylesheet_directory()."/include/acf.php";
//URLの設定読み込み
include_once get_stylesheet_directory()."/include/rewite.php";
//ショートコード設定
include_once get_stylesheet_directory()."/include/shortcode.php";

include_once get_stylesheet_directory()."/include/endpoint.php";
?>