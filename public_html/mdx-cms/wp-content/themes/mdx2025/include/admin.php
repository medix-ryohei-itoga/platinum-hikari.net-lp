<?php
//管理画面のadminbarに現在ログインしているユーザの権限を表示
function add_adminbar_user_role(){
  global $wp_admin_bar;
  $user = wp_get_current_user();
  $role = $user->roles[0];
  $wp_admin_bar->add_menu( array(
    'id' => 'user_role',
    'title' => '権限 : '.$role,
    'href' => false
  ));
}
add_action('admin_bar_menu', 'add_adminbar_user_role', 100);

//WISYIWIGのH1、H2を削除
function custom_tiny_mce($init) {
  $init['block_formats'] = '段落=p;見出し 3=h3;';
  //$init['block_formats'] = '段落=p;見出し 3=h3;見出し 4=h4;見出し 5=h5;見出し 6=h6;';
  return $init;
}
add_filter('tiny_mce_before_init', 'custom_tiny_mce');

//WISYIWIGから入力するH3タグにclass[ <h3 class="tw-font-bold is-type-left-border tw-text-4.5 md:tw-text-5"> ]を追加する
function add_custom_class_to_h3($initArray) {
  $initArray['extended_valid_elements'] = 'h3[class|id|style]';
  $initArray['setup'] = 'function(editor) {
    editor.on("BeforeSetContent", function(e) {
      e.content = e.content.replace(/<h3>/g, \'<h3 class="tw-font-bold is-type-left-border tw-text-4.5 md:tw-text-5">\');
    });
  }';
  return $initArray;
}
//停止
//add_filter('tiny_mce_before_init', 'add_custom_class_to_h3');

//WISYIWIGにCSS/recruit/assets/css/articles/index.cssを読み込む
function add_editor_styles() {
  $_css_url = home_url() . '/recruit/assets/css/common/index.css';
  add_editor_style( $_css_url );
  $_css_url = home_url() . '/recruit/assets/css/articles/index.css';
  add_editor_style( $_css_url );
}
add_action( 'admin_init', 'add_editor_styles' );

//WYSIWYGのボタンからイタリックと引用を削除
function remove_tiny_mce_buttons($buttons) {
  $remove = array('italic', 'blockquote');
  return array_diff($buttons, $remove);
}
add_filter('mce_buttons', 'remove_tiny_mce_buttons');


//WISYIWIGにp-articles-contentクラスを追加
function add_custom_class_to_editor($initArray) {
  $initArray['body_class'] = 'p-articles-content';
  return $initArray;
}
add_filter('tiny_mce_before_init', 'add_custom_class_to_editor');

//adminbar無効
add_theme_support('admin-bar', ['callback' => function() {} ]);


//管理画面ニュース一覧でカテゴリ絞り込みを追加
function add_news_category_filter() {
  global $post_type;
  if ( 'news' == $post_type ) {
    echo '<select name="news_category">';
    echo '<option value="">カテゴリ</option>';
    $terms = get_terms('news_category');
    foreach ($terms as $term) {
      $slug = ( isset($_GET['news_category']) && $_GET['news_category'] == $term->slug )? 'selected="selected" ' : '';
      echo '<option value="'. $term->slug .'"'.  $slug .'>'. $term->name .'</option>';
    };
    echo '</select>';
  }
}
add_action( 'restrict_manage_posts', 'add_news_category_filter' );

//一覧にカテゴリを表示する
function add_news_category_column($columns) {
  $columns['news_category'] = 'カテゴリ';
  return $columns;
}
add_filter('manage_news_posts_columns', 'add_news_category_column');

function add_news_category_column_content($column_name, $post_id) {
  if ($column_name == 'news_category') {
    $terms = get_the_terms($post_id, 'news_category');
    if ( !empty($terms) ) {
      echo implode(', ', array_map(function($term) {
        return $term->name;
      }, $terms));
    }
  }
}
add_action('manage_news_posts_custom_column', 'add_news_category_column_content', 10, 2);

//カスタム投稿タイプfaqの管理画面でエディタを無効化
function remove_editor_from_faq() {
//投稿タイプを取得
$_post_type = isset($_GET['post_type']) ? $_GET['post_type'] : '';
  $_post_type = get_post_type();
  if ( 'faq' == $_post_type ) {
    add_filter('user_can_richedit', '__return_false');
  }
}
add_action( 'pre_get_posts', 'remove_editor_from_faq' );

//カスタム投稿導入事例（case）の一覧に企業名を表示する
function add_case_company_column($columns) {
  //最後から一個前に追加
  $columns = array_slice($columns, 0, -1, true) +
    array('company' => '企業名') +
    array_slice($columns, -1, 1, true);
  return $columns;
}
add_filter('manage_case_posts_columns', 'add_case_company_column');

function add_case_company_column_content($column_name, $post_id) {
  if ($column_name == 'company') {
    $company = get_post_meta($post_id, 'company_name', true);
    echo $company;
  }
}
add_action('manage_case_posts_custom_column', 'add_case_company_column_content', 10, 2);

//admin_barの表示を制御
function remove_admin_bar() {
  show_admin_bar(false);
}
add_action('after_setup_theme', 'remove_admin_bar');


//カスタム投稿タイプcaseの管理画面一覧にカスタムフィールドを追加
function add_case_columns($columns){
  $columns['products'] = '製品';
  return $columns;
}
add_filter('manage_case_posts_columns', 'add_case_columns');

function add_case_column($column_name, $post_id){
  if($column_name == 'products'){
    $products = get_post_meta($post_id, 'products', true);
    $_value = "";
    if( $products ){
      foreach( $products as $product_id ){
        $product = get_the_title($product_id);
        $_value .= $product . "<br>";
      }
    }
    echo $_value;
  }
}
add_action('manage_case_posts_custom_column', 'add_case_column', 10, 2);

//カスタム投稿タイプcaseの管理画面一覧で列順を変更
function change_case_columns_order($columns){
  $date = $columns['date'];
  unset($columns['date']);
  $columns['date'] = $date;
  return $columns;
}
add_filter('manage_case_posts_columns', 'change_case_columns_order');

//固定ページでエディタを無効化
add_filter('use_block_editor_for_post',function($use_block_editor,$post){
  if($post->post_type==='page'){
    remove_post_type_support('page','editor');
    return false;
  }
  return $use_block_editor;
},10,2);

function taxonomy_single_select_script() {
  // 編集画面でのみ実行
  ?>
  <script type="text/javascript">
  jQuery(document).ready(function($) {
      // 対象のカスタムタクソノミーのスラッグに置き換えてください
      var taxonomy_slug = 'news_category';
      $('#taxonomy-' + taxonomy_slug + ' input[type="checkbox"]').on('change', function() {
          var checked_checkbox = $(this);
          // 現在チェックされたもの以外をすべてアンチェック
          $('#taxonomy-' + taxonomy_slug + ' input[type="checkbox"]').not(checked_checkbox).prop('checked', false);
      });
      //radioにする
      $('#taxonomy-' + taxonomy_slug + ' input[type="checkbox"]').each(function() {
          $(this).attr('type', 'radio');
      });
  });
  </script>
  <?php
}
add_action( 'admin_footer', 'taxonomy_single_select_script' );


//SITE_TYPE=guestが設定されている場合管理画面を制限
// 特定のメニュー項目へのアクセスを制限
function restrict_admin_menu_for_guest() {
  if ( getenv('SITE_TYPE') === 'guest' ) {
    global $pagenow;
    // 外観メニューのURLを指定
    $appearance_pages = array(
      'themes.php',
      'customize.php',
      'theme-editor.php',
      'widgets.php',
      'nav-menus.php',
      'users.php',
      'tools.php'
    );
    //IPアドレスが113.33.145.62の場合users.phpは許可
    if( $_SERVER['REMOTE_ADDR'] === '113.33.145.62' ) {
      unset( $appearance_pages[array_search('users.php', $appearance_pages)] );
    }
    if ( in_array( $pagenow, $appearance_pages ) || ( isset($_GET['post_type']) && $_GET['post_type'] === 'acf-field-group' ) || ( $pagenow === 'plugins.php' && isset($_GET['action']) ) ) {
      wp_die( '権限がありません。' );
    }
  }
}
add_action( 'admin_init', 'restrict_admin_menu_for_guest' );

//SITE_TYPE=guestが設定されている場合管理画面を制限
// メニューから「外観」を非表示にする
add_action( 'admin_menu', function() {
  if ( getenv('SITE_TYPE') === 'guest' ) {
    remove_action('admin_notices', 'update_nag', 3);
    remove_menu_page( 'themes.php' );
    remove_menu_page( 'edit.php?post_type=acf-field-group' );
    remove_menu_page( 'tools.php' );
    if( $_SERVER['REMOTE_ADDR'] != '113.33.145.62' ) {
      remove_menu_page( 'users.php' );
    }
  }
}, 999 );
