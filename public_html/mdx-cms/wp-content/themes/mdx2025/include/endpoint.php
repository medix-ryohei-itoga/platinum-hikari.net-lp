<?php
//エンドポイントを追加
add_action( 'rest_api_init', 'products_register_route' );
function products_register_route() {
  register_rest_route( 'aioi/v1', '/products/', array(
    'methods' => 'GET',
    'callback' => 'products_endpoint',
  ) );
}
function products_endpoint( $request ) {
  $_return = array();
  $_args = array(
    'post_type' => 'products',
    'posts_per_page' => PER_PAGE_PRODUCT,
  );
  $query = new WP_Query( $_args );
  if( $query->have_posts() ){
    $data = array();
    while( $query->have_posts() ){
      $query->the_post();
      $data[] = array(
        'id' => get_the_ID(),
        'title' => get_the_title(),
        'content' => get_the_content(),
      );
    }
    wp_reset_postdata();
  }
  $_return['data'] = $data;
  return $_return;
}


add_action( 'rest_api_init', 'cases_register_route' );
function cases_register_route() {
  register_rest_route( 'aioi/v1', '/case/', array(
    'methods' => 'GET',
    'callback' => 'cases_endpoint',
  ) );
}
function cases_endpoint( $request ) {
  $seo_settings_page_id  = get_page_by_path('seo-settings')->ID;
  $_seo_base_title       = get_field('seo_base_title', $seo_settings_page_id);
  $_seo_base_description = get_field('seo_base_description', $seo_settings_page_id);

  //Wordpress の投稿表示数を取得
  $_per_page = PER_PAGE_CASE ? PER_PAGE_CASE : get_option('posts_per_page') ;
  $_return = array();
  $_return['mode'] = "replace";
  $_return['url'] = "";
  $_return['value'] = array(
    'industry' => "",
    'place' => "",
    'procedure' => "",
    'issue' => "",
    'product' => "",
  );
  if(isset($_GET["pager_form"]) && $_GET["pager_form"]){
    //ページャーからのリクエスト
    //$_GETがカンマ区切りなので配列に直す
    if( isset($_GET['industry']) && $_GET['industry'] ){
      $_GET['industry'] = explode(",", $_GET['industry']);
    }
    if( isset($_GET['place']) && $_GET['place'] ){
      $_GET['place'] = explode(",", $_GET['place']);
    }
    if( isset($_GET['procedure']) && $_GET['procedure'] ){
      $_GET['procedure'] = explode(",", $_GET['procedure']);
    }
    if( isset($_GET['issue']) && $_GET['issue'] ){
      $_GET['issue'] = explode(",", $_GET['issue']);
    }
    if( isset($_GET['product']) && $_GET['product'] ){
      $_GET['product'] = explode(",", $_GET['product']);
    }
    $_return['mode'] = "append";
  }
  $_args = array(
    'post_type' => 'case',
    'posts_per_page' => $_per_page,
  );

  $_param_count = 0;
  $_param_url = "/";
  $_param_query = array();

  $_tax_query = array();
  $_meta_query = array();

  $_term = array();

  if( isset($_GET['industry']) && $_GET['industry'] ){
    $_search_key = array();
    foreach( (array) $_GET['industry'] as $_key ){
      $_search_key[] = htmlspecialchars($_key);
    }
    $_tax_query[] = array(
      'taxonomy' => 'industry',
      'field' => 'slug',
      'terms' => $_search_key,
    );
    $_return['value']['industry'] = htmlspecialchars(implode(",", (array)$_GET['industry']));
    $_param_count = $_param_count + count( (array)$_GET['industry'] );
    $_param_url = $_return['value']['industry']."-ind";
    $_param_query[] = "industry=" . $_return['value']['industry'];

    foreach( (array) $_GET['industry'] as $_key ){
      $_term_data = get_term_by('slug', $_key, 'industry');
      $_seo_term_title = get_field("seo_term_title", $_term_data);
      $_seo_term_description = get_field("seo_term_description", $_term_data);
      $_seo_term_keywords = get_field("seo_term_keywords", $_term_data);
      $_term[] = array(
        "title"       => $_seo_term_title ? $_seo_term_title : $_term_data->name . "の導入事例",
        "keywords"    => $_seo_term_keywords ? $_seo_term_keywords : $_term_data->name . "の導入事例",
        "description" => $_seo_term_description ? $_seo_term_description : $_term_data->name . "の導入事例",
        "h1"          => $_term_data->name,
      );
    }
  }
  //place
  if( isset($_GET['place']) && $_GET['place'] ){
    $_search_key = array();
    foreach( (array) $_GET['place'] as $_key ){
      $_search_key[] = htmlspecialchars($_key);
    }
    $_tax_query[] = array(
      'taxonomy' => 'place',
      'field' => 'slug',
      'terms' => $_search_key,
    );
    $_return['value']['place'] = htmlspecialchars(implode(",", $_GET['place']));
    $_param_count = $_param_count + count( (array)$_GET['place'] );
    $_param_url = $_return['value']['place']."-loc";
    $_param_query[] = "place=" . $_return['value']['place'];

    foreach( (array) $_GET['place'] as $_key ){
      $_term_data = get_term_by('slug', $_key, 'place');
      $_seo_term_title = get_field("seo_term_title", $_term_data);
      $_seo_term_description = get_field("seo_term_description", $_term_data);
      $_seo_term_keywords = get_field("seo_term_keywords", $_term_data);
      $_term[] = array(
        "title"       => $_seo_term_title ? $_seo_term_title : $_term_data->name . "の導入事例",
        "keywords"    => $_seo_term_keywords ? $_seo_term_keywords : $_term_data->name . "の導入事例",
        "description" => $_seo_term_description ? $_seo_term_description : $_term_data->name . "の導入事例",
        "h1"          => $_term_data->name,
      );
    }
  }

  //procedure
  if( isset($_GET['procedure']) && $_GET['procedure'] ){
    $_search_key = array();
    foreach( (array) $_GET['procedure'] as $_key ){
      $_search_key[] = htmlspecialchars($_key);
    }
    $_tax_query[] = array(
      'taxonomy' => 'procedure',
      'field' => 'slug',
      'terms' => $_search_key,
    );
    $_return['value']['procedure'] = htmlspecialchars(implode(",", $_GET['procedure']));
    $_param_count = $_param_count + count( (array)$_GET['procedure'] );
    $_param_url = $_return['value']['procedure']."-met";
    $_param_query[] = "procedure=" . $_return['value']['procedure'];

    foreach( (array) $_GET['procedure'] as $_key ){
      $_term_data = get_term_by('slug', $_key, 'procedure');
      $_seo_term_title = get_field("seo_term_title", $_term_data);
      $_seo_term_description = get_field("seo_term_description", $_term_data);
      $_seo_term_keywords = get_field("seo_term_keywords", $_term_data);
      $_term[] = array(
        "title"       => $_seo_term_title ? $_seo_term_title : $_term_data->name . "の導入事例",
        "keywords"    => $_seo_term_keywords ? $_seo_term_keywords : $_term_data->name . "の導入事例",
        "description" => $_seo_term_description ? $_seo_term_description : $_term_data->name . "の導入事例",
        "h1"          => $_term_data->name,
      );
    }
  }

  //issue
  if( isset($_GET['issue']) && $_GET['issue'] ){
    $_search_key = array();
    foreach( (array) $_GET['issue'] as $_key ){
      $_search_key[] = htmlspecialchars($_key);
    }
    $_tax_query[] = array(
      'taxonomy' => 'issue',
      'field' => 'slug',
      'terms' => $_search_key,
    );
    $_return['value']['issue'] = htmlspecialchars(implode(",", $_GET['issue']));
    $_param_count = $_param_count + count( (array)$_GET['issue'] );
    $_param_url = $_return['value']['issue']."-iss";
    $_param_query[] = "issue=" . $_return['value']['issue'];

    foreach( (array) $_GET['issue'] as $_key ){
      $_term_data = get_term_by('slug', $_key, 'issue');
      $_seo_term_title = get_field("seo_term_title", $_term_data);
      $_seo_term_description = get_field("seo_term_description", $_term_data);
      $_seo_term_keywords = get_field("seo_term_keywords", $_term_data);
      $_term[] = array(
        "title"       => $_seo_term_title ? $_seo_term_title : $_term_data->name . "の導入事例",
        "keywords"    => $_seo_term_keywords ? $_seo_term_keywords : $_term_data->name . "の導入事例",
        "description" => $_seo_term_description ? $_seo_term_description : $_term_data->name . "の導入事例",
        "h1"          => $_term_data->name,
      );
    }
  }

  //product
  if( isset($_GET['product']) && $_GET['product'] ){
    $_search_key = array();
    foreach( (array) $_GET['product'] as $_key ){
      $_search_key[] = htmlspecialchars($_key);
    }
    $_meta_query[] = array(

    );
    $_return['value']['product'] = htmlspecialchars(implode(",", $_GET['product']));
    $_param_count = $_param_count + count( (array)$_GET['product'] );
    $_param_url = $_return['value']['product']."-pro";
    $_param_query[] = "product=" . $_return['value']['product'];

    $_add_meta_query = array();
    foreach( (array) $_GET['product'] as $_key ){
      //slugからpostを取得
      $_post = get_page_by_path($_key, OBJECT, 'products');
      $_seo_term_title       = get_the_title($_post) . "の導入事例";
      $_seo_term_description = get_field("seo_detail_description", $_post);
      $_seo_term_keywords    = get_field("seo_detail_keyword", $_post);
      $_term[] = array(
        "title"       => $_seo_term_title ? $_seo_term_title : $_seo_term_title,
        "keywords"    => $_seo_term_keywords ? $_seo_term_keywords : $_seo_term_title,
        "description" => $_seo_term_description ? $_seo_term_description : $_seo_term_title,
        "h1"          => get_the_title($_post),
      );
      $_add_meta_query[] = array(
        'key' => 'products',
        'value' => $_post->ID,
        'compare' => 'LIKE',
      );
    }
    $_meta_query[] = $_add_meta_query;
  }

  if( $_tax_query ){
    $_args['tax_query'] = $_tax_query;
  }
  if( $_meta_query ){
    $_args['meta_query'] = $_meta_query;
  }

  //page
    $_args['paged'] = 1;
  if( isset($_GET['paged']) && $_GET['paged'] ){
    $_args['paged'] = $_GET['paged'];
  }
  $query = new WP_Query( $_args );
  $_post_data = array();
  if( $query->have_posts() ){
    while( $query->have_posts() ){
      $query->the_post();
      $_post_data[] = array(
        'id' => get_the_ID(),
        'title' => get_the_title(),
        'content' => get_the_content(),
      );
    }
    wp_reset_postdata();
  }
  //caseのアーカイブページURLを取得
  $_case_url = get_post_type_archive_link('case');
  $new_url = $_case_url;
  if( $_param_count == 1 ){
    $new_url .= $_param_url."/";
  }else{
    $new_url .= "?" . implode("&", $_param_query);
  }
  $_return['url'] = $new_url;

  //$_return['args'] = $_args;
  //$_return['data'] = $_post_data;
  $_return['html'] = make_case_html($_post_data);
  $_return['count'] = $query->found_posts;
  $_return['max_num_pages'] = $query->max_num_pages;
  $_return['last'] = $query->max_num_pages <= $_args['paged'] ? true : false;

  $_h1_title = "導入事例";

  if( $_term && count($_term) == 1 ){
    $_return["description"] = $_term[0]["description"] ? $_term[0]["description"].$_seo_base_description : $_term[0]["title"].$_seo_base_description;
    $_return["keywords"]    = $_term[0]["keywords"] ? $_term[0]["keywords"].",導入事例" : $_term[0]["title"].",導入事例";
    $_return["title"]       = $_term[0]["title"]."｜".$_seo_base_title;
    $_return["h1"]          = $_term[0]["title"];
    $_return["bread"]       = $_term[0]["h1"];
  }else{
    $_return["description"] = "導入事例をご紹介します。".$_seo_base_description;
    $_return["keywords"]    = "導入事例";
    $_return["title"]       = "導入事例".$_seo_base_title;
    $_return["h1"]          = "導入事例一覧";
    $_return["bread"]       = "導入事例一覧";
  }


  return $_return;
}

function make_case_html( $_post_data ){
  $_html = "";
  ob_start();
  global $post;
  foreach( $_post_data as $_data ){
    $post = get_post($_data['id']);
    setup_postdata($post);
    get_template_part( "template_card_list_case");
  }
  wp_reset_postdata();
  $_html .= ob_get_clean();
  return $_html;
}

//エンドポイントを追加
add_action( 'rest_api_init', 'column_register_route' );
function column_register_route() {
  register_rest_route( 'aioi/v1', '/column/', array(
    'methods' => 'GET',
    'callback' => 'column_endpoint',
  ) );
}
function column_endpoint( $request ) {
  //Wordpress の投稿表示数を取得
  $_per_page = PER_PAGE_COLUMN ? PER_PAGE_COLUMN : get_option('posts_per_page') ;
  $_return = array();
  $_return['mode'] = "replace";
  $_return['value'] = array(
    'industry' => "",
  );
  if(isset($_GET["pager_form"]) && $_GET["pager_form"]){
    //ページャーからのリクエスト
    //$_GETがカンマ区切りなので配列に直す
    if( isset($_GET['industry']) && $_GET['industry'] ){
      $_GET['industry'] = explode(",", $_GET['industry']);
    }
    $_return['mode'] = "append";
  }
  $_args = array(
    'post_type' => 'column',
    'posts_per_page' => $_per_page,
  );
  $_tax_query = array();
  $_meta_query = array();
  if( isset($_GET['industry']) && $_GET['industry'] ){
    $_search_key = array();
    foreach( (array) $_GET['industry'] as $_key ){
      $_search_key[] = htmlspecialchars($_key);
    }
    $_tax_query[] = array(
      'taxonomy' => 'industry',
      'field' => 'slug',
      'terms' => $_search_key,
    );
    $_return['value']['industry'] = htmlspecialchars(implode(",", $_GET['industry']));
  }
  if( $_tax_query ){
    $_args['tax_query'] = $_tax_query;
  }
  if( $_meta_query ){
    $_args['meta_query'] = $_meta_query;
  }

  //page
    $_args['paged'] = 1;
  if( isset($_GET['paged']) && $_GET['paged'] ){
    $_args['paged'] = $_GET['paged'];
  }
  $query = new WP_Query( $_args );
  $_post_data = array();
  if( $query->have_posts() ){
    while( $query->have_posts() ){
      $query->the_post();
      $_post_data[] = array(
        'id' => get_the_ID(),
        'title' => get_the_title(),
        'content' => get_the_content(),
      );
    }
    wp_reset_postdata();
  }
  $_return['args'] = $_args;
  $_return['data'] = $_post_data;
  $_return['html'] = make_column_html($_post_data);
  $_return['count'] = $query->found_posts;
  $_return['max_num_pages'] = $query->max_num_pages;
  $_return['last'] = $query->max_num_pages <= $_args['paged'] ? true : false;
  return $_return;
}
function make_column_html( $_post_data ){
  $_html = "";
  ob_start();
  global $post;
  foreach( $_post_data as $_data ){
    $post = get_post($_data['id']);
    setup_postdata($post);
    get_template_part( "template_card_list_column");
  }
  wp_reset_postdata();
  $_html .= ob_get_clean();
  return $_html;
}