<?php
// カスタム投稿タイプ設定
function add_custom_post_type() {
  global $singular_name , $_initial_page_list;
  //アイキャッチ画像をサポート
  add_theme_support( 'post-thumbnails' );

  //-----------------------------------
  // Post Type: ニュース
  //-----------------------------------
  $post_type_name = "ニュース";
  $post_type_slug = "news";
  $labels = [
    "name" => __( $post_type_name, $singular_name ),
    "singular_name" => __( $post_type_name, $singular_name ),
    "menu_name" => __( $post_type_name, $singular_name ),
    "all_items" => __( $post_type_name."一覧", $singular_name ),
    "add_new" => __( "新規追加", $singular_name ),
    "add_new_item" => __( "新規項目追加", $singular_name ),
    "edit_item" => __( "項目を編集", $singular_name ),
    "new_item" => __( "新規項目", $singular_name ),
    "view_item" => __( "項目を表示", $singular_name ),
  ];
  $args = [
    "label" => __( $post_type_name, $singular_name ),
    "labels" => $labels,
    "description" => "",
    "menu_icon" => 'dashicons-admin-page',
    "public" => true,
    "publicly_queryable" => true,
    "show_ui" => true,
    "show_in_rest" => true,
    "rest_base" => "",
    "rest_controller_class" => "WP_REST_Posts_Controller",
    "has_archive" => true,
    "with_front" => false,
    "show_in_menu" => true,
    "show_in_nav_menus" => true,
    "delete_with_user" => false,
    "exclude_from_search" => false,
    "map_meta_cap" => true,
    "hierarchical" => false,
    "rewrite" => [ "slug" => $post_type_slug, "with_front" => true ],
    "query_var" => true,
    "supports" => [ "title" , "thumbnail" , "revisions" , "page-attributes" ],
    "taxonomies" => [ "template_type" ],
  ];
  register_post_type( $post_type_slug, $args );

  //ニュースカテゴリー
  register_taxonomy(
    $post_type_slug.'_category',
    $post_type_slug,
    array(
      'hierarchical' => false,
      'update_count_callback' => '_update_post_term_count',
      'label' => 'ニュースカテゴリー',
      'singular_label' => 'ニュースカテゴリー',
      'public' => true,
      'meta_box_cb' => 'post_categories_meta_box',
      'show_in_rest' => false,
    )
  );

  //$_initial_page_listのページが無い場合は作成する
  foreach( $_initial_page_list as $slug => $page ){
    //ページが存在しない場合は作成
    if( !get_page_by_path( $slug ) ){
      $new_page = array(
        'post_title' => $page,
        'post_name' => $slug,
        'post_type' => 'page',
        'post_status' => 'publish',
        'post_content' => '',
      );
      wp_insert_post( $new_page );
    }
  }
}
add_action( 'init', 'add_custom_post_type', 1 );

//アーカイブページでの検索
function search_archive($query){
  //_GETでなければ何もしない
  if( !(isset($_GET) && $_GET) ){ return ; }

  //voiceのアーカイブページでのみ実行

}
add_action( 'pre_get_posts', 'search_archive' );

//1ページに表示する件数を投稿タイプ毎に変更
function post_type_per_page( $query ) {
  // 管理画面のクエリを変更せず、さらにメインクエリだけにする
  if ( ! is_admin() && $query->is_main_query() ) {
    // 無料勉強会のアーカイブ
    if ( is_post_type_archive('company_logo') ) {
      //$query->set( 'posts_per_page', 15 );
    }
    if ( is_post_type_archive('news') ) {
      //年が指定されていない場合はnews記事最新の年を指定
      if( !get_query_var('year') ){
        $newnew_query = new WP_Query( array('post_type' => 'news','posts_per_page' => 1,'order' => 'DESCDESC'));
        $newnew_query->the_post();
        $new_time = get_the_time("Y");
        wp_reset_postdata();
        $query->set( 'year', $new_time );
      }
      //年、カテゴリーが指定されている場合は全件表示
      if( get_query_var('year') || get_query_var('news_category') ){
        $query->set( 'posts_per_page', -1 );
      }
    }
    if ( is_post_type_archive('case') ) {
      $query->set( 'posts_per_page', PER_PAGE_CASE );
    }
    if ( is_post_type_archive('column') ) {
      $query->set( 'posts_per_page', PER_PAGE_COLUMN );
    }
  }
}
add_action( 'pre_get_posts', 'post_type_per_page' );

//アーカイブページでの表示順を変更
function change_archive_order($query){
  if ( is_post_type_archive('company_logo') && !is_admin() && $query->is_main_query() ) {
    $query->set('custom_orderby', true);
  }
}
add_action( 'pre_get_posts', 'change_archive_order' );

//Custom Orderby
add_filter( 'posts_orderby', function( $orderby, $query ) {
  if ( $query->get( 'custom_orderby' ) ) {
    //並び順を変更
    //1.m3開催終了日が過ぎているものを下位表示
    //2.m1受付終了日が過ぎているものを下位表示
    $_current_time = current_time( 'Y-m-d H:i:s' );
    $orderby = "
    CASE
      WHEN '{$_current_time}' >= m3.meta_value THEN 1
      ELSE  0
    END ASC ,
    CASE
      WHEN '{$_current_time}' >= m1.meta_value THEN 1
      WHEN m1.meta_value = '' OR m1.meta_value IS NULL THEN 1
      ELSE  0
    END ASC ,
    CASE
      WHEN '{$_current_time}' <= m1.meta_value AND '{$_current_time}' >= m0.meta_value THEN 2
      WHEN '{$_current_time}' <= m1.meta_value AND '{$_current_time}' <= m0.meta_value THEN 1
      WHEN m1.meta_value = '' OR m1.meta_value IS NULL THEN 2
      ELSE  0
    END DESC ,
    m1.meta_value ASC
    ";
  }
  return $orderby;
}, 10, 2);

add_filter( 'posts_join', function( $join, $query ) {
  if ( $query->get( 'custom_orderby' ) ) {
    global $wpdb;
    $join .= " INNER JOIN $wpdb->postmeta AS m0 ON m0.post_id = $wpdb->posts.ID AND m0.meta_key = 'info_recept_start'";
    $join .= " INNER JOIN $wpdb->postmeta AS m1 ON m1.post_id = $wpdb->posts.ID AND m1.meta_key = 'info_recept_end'";
    $join .= " INNER JOIN $wpdb->postmeta AS m2 ON m2.post_id = $wpdb->posts.ID AND m2.meta_key = 'info_event_start'";
    $join .= " INNER JOIN $wpdb->postmeta AS m3 ON m3.post_id = $wpdb->posts.ID AND m3.meta_key = 'info_event_end'";
    return $join;
  }
  return $join;
}, 10, 2);

//URL書き換え
function custom_post_type_link( $link, $post ){
  $post_type = $post->post_type;
  if( $post_type == "news" ){
    //news/をnews/articlet-に書き換え
    $link = str_replace( "/news/", "/news/article-", $link );
  }
  return $link;
}
add_filter( "post_type_link", "custom_post_type_link", 1, 2 );

//ページャの文字を実態参照に修正
if ( function_exists( "wp_pagenavi" ) ) {
  function fix_wp_pagenavi( $output ) {
    //アクセスしているのがios15の場合
    if ( strpos( $_SERVER['HTTP_USER_AGENT'], 'iPhone OS 15' ) !== false ) {
      $output = str_replace( "start", " &laquo; ", $output );
      $output = str_replace( "end", " &raquo; ", $output );
    }else{
      $output = str_replace( "start", " &laquo; ", $output );
      $output = str_replace( "end", " &raquo; ", $output );
    }
    return $output;
  }
  add_filter( "wp_pagenavi","fix_wp_pagenavi" );
}


function add_my_query_vars( $vars ) {
	$vars[] = 'case_product';
  $vars[] = 'year';
	return $vars;
}
add_filter( 'query_vars', 'add_my_query_vars' );

//case絞り込みpre_get_posts
function case_filter( $query ) {
  if ( is_admin() || !$query->is_main_query() ) {
    return;
  }
  $_case_product = get_query_var('case_product');
  if ( is_post_type_archive('case') && $_case_product ) {
    if( $_case_product ){
      //$_case_productがスラッグのproducsの記事IDを取得
      $_case_product = get_page_by_path($_case_product, OBJECT, 'products');
      if( !$_case_product ){
        //caseトップへリダイレクト
        wp_redirect( get_post_type_archive_link('case') );
      }
      //meta_queryを取得
      $meta_query = (array)$query->get('meta_query');
      $_add_meta_query = array(
        'key' => 'products',
        'value' => $_case_product->ID,
        'compare' => 'LIKE',
      );
      $meta_query[] = $_add_meta_query;
      $query->set('meta_query', $meta_query);
    }
  }
  //プレビューは除外
  if ( !$query->is_preview ) {
    //公開記事のみ表示
    $query->set('post_status', 'publish');
  }
}
add_action( 'pre_get_posts', 'case_filter' );

