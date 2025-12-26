<?php
//与えられたURLをルート相対パスに変換して返す
function url_to_path($url){
  $url = str_replace( home_url(), "", $url );
  return $url;
}

//与えられたテキストを改行タグで分割して配列にして返す
function text_to_array($text){
  $text = str_replace("\r\n", "\n", $text);
  $text = str_replace("\r", "\n", $text);
  $text = explode("\n", $text);
  return $text;
}

//配列のテキストをspanタグで囲んで返す
function array_to_span($array,$base_class="a-heading_text-"){
  $text = "";
  $_index = 1;
  foreach($array as $value){
    //$_indexを英語に変換して$base_classの後ろにつなげる
    $_class = $base_class.strtolower(num_to_alphabet($_index));
    $text .= "<span class=\"".$_class."\">".$value."</span>";
    $_index++;
  }
  return $text;
}

//数字をアルファベットに変換して返す
function num_to_alphabet($num){
  $num = intval($num);
  $num = $num - 1;
  //アルファベットの配列を作成1～10まで
  $alphabet = array("one","two","three","four","five","six","seven","eight","nine","ten");
  return $alphabet[$num];
}

//post_idから投稿を取得して、カスタムフィールドの値によって受付中かどうかを返す
function is_recept_open($post_id){
  $post = get_post($post_id);
  //受付開始日と終了日を取得
  $recept_start = get_field("info_recept_start",$post_id);
  $recept_end   = get_field("info_recept_end",$post_id);
  //現在日時を取得(日本時間)
  $now = current_time("Y-m-d H:i:s");
  //受付開始日が現在日時より前で、受付終了日が現在日時より後なら受付中
  if( ( $recept_start < $now && $recept_end > $now ) || ( $recept_end == "" ) ){
    return true;
  }else{
    return false;
  }
}

function search_term_to_array(){
  $search_term = "";
  $search_term_array = array();
  if( isset( $_GET["seminar-method-new"] ) && $_GET["seminar-method-new"] ){
    foreach( (array)$_GET["seminar-method-new"] as $value ){
      $term = get_term_by("slug",$value,"seminar-method-new");
      $search_term_array[] = $term->name;
    }
  }
  if( isset( $_GET["seminar-cat-new"] ) && $_GET["seminar-cat-new"] ){
    foreach( (array)$_GET["seminar-cat-new"] as $value ){
      $term = get_term_by("slug",$value,"seminar-cat-new");
      $search_term_array[] = $term->name;
    }
  }
  if( isset( $_GET["news_category"] ) && $_GET["news_category"] ){
    foreach( (array)$_GET["news_category"] as $value ){
      $term = get_term_by("slug",$value,"news_category");
      $search_term_array[] = $term->name;
    }
  }
  if( isset( $_GET["voice-product"] ) && $_GET["voice-product"] ){
    foreach( (array)$_GET["voice-product"] as $value ){
      $term = get_term_by("slug",$value,"voice-product");
      $search_term_array[] = $term->name;
    }
  }
  if( isset( $_GET["voice-scale"] ) && $_GET["voice-scale"] ){
    foreach( (array)$_GET["voice-scale"] as $value ){
      $term = get_term_by("slug",$value,"voice-scale");
      $search_term_array[] = $term->name;
    }
  }
  if( isset( $_GET["voice-cat"] ) && $_GET["voice-cat"] ){
    foreach( (array)$_GET["voice-cat"] as $value ){
      $term = get_term_by("slug",$value,"voice-cat");
      $search_term_array[] = $term->name;
    }
  }
  if( $search_term_array ){
    $search_term = implode("、",$search_term_array)."の検索結果一覧";
  }
  return $search_term;
}

//事例カテゴリ表示
function view_case_category($_args = array()){
  $_style = isset($_args["list"]) ? $_args["list"] : false ;
  $_link_flg = isset($_args["link"]) ? $_args["link"] : false;
  $_taxonomies = array(
    "industry",
    "place",
    "procedure",
    "issue"
  );
  $_return = "";
  foreach($_taxonomies as $_index => $_taxonomy){
    $_terms = get_the_terms(get_the_ID(),$_taxonomy);
    if( $_style ){
      $_li_class   = "tw-text-3.5";
      $_a_class    = "";
      $_span_class = "p-list-tags_category";
    }else{
      $_li_class   = "";
      $_a_class    = "o-tag-list_link is-category tw-text-3.5";
      $_span_class = "";
    }
    if($_terms){
      foreach($_terms as $_term){
        $_term_name = $_term->name;
        $_a_start = "";
        $_a_end   = "";
        if($_link_flg){
          $_term_link = get_term_link($_term);
          $_a_start = "<a href=\"{$_term_link}\" class=\"{$_a_class}\">";
          $_a_end   = "</a>";
        }
        $_return .=<<<EOD
        <li class="{$_li_class}">
          {$_a_start}
          <span class="{$_span_class}">
            {$_term_name}
          </span>
          {$_a_end}
        </li>
        EOD;
      }
    }
  }
  if( $_products = get_field("products") ){
    //IDが$_productsのproducts投稿を取得
    $_products = get_posts(array(
      "post_type" => "products",
      "post__in" => $_products,
      "post_parent" => 0,
      "posts_per_page" => -1
    ));
    if( $_style ){
      $_li_class   = "tw-text-3.5";
      $_a_class    = "";
      $_span_class = "p-list-tags_category";
    }else{
      $_li_class   = "";
      $_a_class    = "o-tag-list_link is-category tw-text-3.5";
      $_span_class = "";
    }
    foreach($_products as $_product){
      $_a_start = "";
      $_a_end   = "";
      if($_link_flg){
        $_permalink = "/case/".$_product->post_name."-pro/";
        $_a_start = "<a href=\"{$_permalink}\" class=\"{$_a_class}\">";
        $_a_end   = "</a>";
      }
      $_return .=<<<EOD
      <li class="{$_li_class}">
        {$_a_start}
        <span class="{$_span_class}">
          {$_product->post_title}
        </span>
        {$_a_end}
      </li>
      EOD;
    }
  }
  return $_return;
}

function get_field_setting_data($atts){
  //site-settingsのページのIDを取得
  $site_settings_page_id = get_page_by_path('site-settings')->ID;
  $atts = shortcode_atts(array(
    "key" => "",
    "id"  => $site_settings_page_id
  ),$atts);
  $field = get_field($atts["key"],$atts["id"]);
  return $field;
}


//
function get_post_type_tdk($post_type, $type = "title"){
  $post_type_object = get_post_type_object($post_type);
  $_seo_settings_page = get_page_by_path( 'seo-settings' );
  if ( ! $_seo_settings_page ) {
    return "";
  }
  $_return = "";
  $_field_key = "seo_tdk_".$post_type . "_" . $type;
  $_return = get_field($_field_key, $_seo_settings_page->ID);
  if( $type == "ogp" ){
    //画像IDからURLを取得
    if( $_return && is_numeric($_return) ){
      $_image_data = wp_get_attachment_image_src($_return, 'full');
      $_return = $_image_data ? $_image_data[0] : "";
    }
  }
  return $_return;
}