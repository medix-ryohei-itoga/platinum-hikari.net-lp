<?php

//URL書き換え
function custom_url_rewite(){
  //ニュース /%year%%monthnum%%day%/%post_id%/
  add_rewrite_rule("news/article-(.+)/?$"            , 'index.php?post_type=news&news=$matches[1]', "top");
  add_rewrite_rule("news/all/year-(.+)/page/([0-9]+)?$"  , 'index.php?post_type=news&year=$matches[1]&paged=$matches[2]', "top"); //年別ページページネーション
  add_rewrite_rule("news/all/year-(.+)/?$"               , 'index.php?post_type=news&year=$matches[1]', "top"); //年別ページ
  add_rewrite_rule("news/(.+)/year-(.+)/page/([0-9]+)?$" , 'index.php?post_type=news&year=$matches[2]&news_category=$matches[1]&paged=$matches[3]', "top"); //年別ページページネーション
  add_rewrite_rule("news/(.+)/year-(.+)/?$"              , 'index.php?post_type=news&year=$matches[2]&news_category=$matches[1]', "top"); //年別ページ
  add_rewrite_rule("news/(.+)/page/([0-9]+)?$"           , 'index.php?post_type=news&news_category=$matches[1]&paged=$matches[2]', "top"); //カテゴリページページネーション
  add_rewrite_rule("news/(.+)/?$"                        , 'index.php?post_type=news&news_category=$matches[1]', "top");
  add_rewrite_rule("news/?$"                             , 'index.php?post_type=news', "top");


  //case
  //industry
  add_rewrite_rule("case/(.+)-ind/page/([0-9]+)?$" , 'index.php?post_type=case&industry=$matches[1]&paged=$matches[2]', "top");
  add_rewrite_rule("case/(.+)-ind/?$"              , 'index.php?post_type=case&industry=$matches[1]', "top");
  //place
  add_rewrite_rule("case/(.+)-loc/page/([0-9]+)?$" , 'index.php?post_type=case&place=$matches[1]&paged=$matches[2]', "top");
  add_rewrite_rule("case/(.+)-loc/?$"              , 'index.php?post_type=case&place=$matches[1]', "top");
  //procedure
  add_rewrite_rule("case/(.+)-met/page/([0-9]+)?$" , 'index.php?post_type=case&procedure=$matches[1]&paged=$matches[2]', "top");
  add_rewrite_rule("case/(.+)-met/?$"              , 'index.php?post_type=case&procedure=$matches[1]', "top");
  //issue
  add_rewrite_rule("case/(.+)-iss/page/([0-9]+)?$" , 'index.php?post_type=case&issue=$matches[1]&paged=$matches[2]', "top");
  add_rewrite_rule("case/(.+)-iss/?$"              , 'index.php?post_type=case&issue=$matches[1]', "top");

  //product
  add_rewrite_rule("case/(.+)-pro/page/([0-9]+)?$" , 'index.php?post_type=case&case_product=$matches[1]&paged=$matches[2]', "top");
  add_rewrite_rule("case/(.+)-pro/?$"              , 'index.php?post_type=case&case_product=$matches[1]', "top");

  //knowledge
  add_rewrite_rule("knowledge/(.+)_type/page/([0-9]+)?$" , 'index.php?post_type=column&column_type=$matches[1]&paged=$matches[2]', "top");
  add_rewrite_rule("knowledge/(.+)_type/?$"              , 'index.php?post_type=column&column_type=$matches[1]', "top");
  add_rewrite_rule("knowledge/(.+)_tag/page/([0-9]+)?$" , 'index.php?post_type=column&column_tag=$matches[1]&paged=$matches[2]', "top");
  add_rewrite_rule("knowledge/(.+)_tag/?$"              , 'index.php?post_type=column&column_tag=$matches[1]', "top");
}
add_action("init", "custom_url_rewite");

//ニュース記事保存時、カテゴリが未選択の場合はinfoが設定される
function save_make_url( $post_id, $post ) {
  if( $post->post_type == "news" ){
    $term = get_the_terms($post_id, "news_category");
    if(!$term){
      $_term = get_term_by('slug', "info" , 'news_category');
      wp_set_post_terms($post_id, $_term->term_id , "news_category" , true );
    }
  }
}
//add_action( 'save_post', 'save_make_url', 10, 2 );

//caseのタクソノミー、termURL書き換え
function custom_term_url_rewrite($termlink, $term, $taxonomy){
  if( $taxonomy == 'industry' ){
    $termlink = '/case/'.$term->slug.'-ind/';
  }
  if( $taxonomy == 'place' ){
    $termlink = '/case/'.$term->slug.'-loc/';
  }
  if( $taxonomy == 'procedure' ){
    $termlink = '/case/'.$term->slug.'-met/';
  }
  if( $taxonomy == 'issue' ){
    $termlink = '/case/'.$term->slug.'-iss/';
  }
  if($taxonomy == "column_type"){
    $termlink = home_url("/knowledge/". $term->slug."_type/");
  }
  if($taxonomy == "column_tag"){
    $termlink = home_url("/knowledge/". $term->slug."_tag/");
  }
  return $termlink;
}
add_filter("term_link", "custom_term_url_rewrite", 10, 3);