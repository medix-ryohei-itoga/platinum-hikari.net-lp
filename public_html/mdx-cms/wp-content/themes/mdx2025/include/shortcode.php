<?php
//ショートコードでカスタムフィールドの値を取得して返す
//[field key="カスタムフィールドのキー" id="投稿ID"]
add_shortcode("field","get_field_setting_data");

add_shortcode("breadcrumb","get_breadcrumb_shortcode");
function get_breadcrumb_shortcode(){
  ob_start();
  include( $_SERVER['DOCUMENT_ROOT'] . '/assets/inc/common/breadcrumb.php');
  return ob_get_clean();
}

add_shortcode("aioi-detail","get_aioi_detail_shortcode");
function get_aioi_detail_shortcode(){
  ob_start();
  get_template_part("template_product_aioidetail");
  return ob_get_clean();
}

add_shortcode("top_news","get_top_news_shortcode");
function get_top_news_shortcode(){
  //template_top_news.phpの内容を取得
  ob_start();
  get_template_part("template_top_news");
  return ob_get_clean();
}

add_shortcode("top_case","get_top_case_shortcode");
function get_top_case_shortcode(){
  //template_top_case.phpの内容を取得
  ob_start();
  get_template_part("template_top_case");
  return ob_get_clean();
}

add_shortcode("top_logo","get_top_logo_shortcode");
function get_top_logo_shortcode(){
  //template_top_logo.phpの内容を取得
  ob_start();
  get_template_part("template_top_logo");
  return ob_get_clean();
}

add_shortcode("company-relation","get_company_relation");
function get_company_relation(){
  //company-relation.phpの内容を取得
  ob_start();
  $_class = "l-section tw-mt-18 md:tw-mt-20";
  if( !is_page("company") ){
    $_class = "l-section is-border-t-1000 tw-pt-18 md:tw-pt-20 tw-mt-20 md:tw-mt-25";
  }
  echo <<<EOD
  <section class="{$_class}">
  <div class="l-wrap">
  EOD;
  include( $_SERVER['DOCUMENT_ROOT'] . '/assets/inc/common/company-relation.php');
  echo <<<EOD
  </div>
  </section>
  <!-- /section -->
  EOD;
  return ob_get_clean();
}

add_shortcode("company-history","get_company_history");
function get_company_history(){
  //histories
  $_history_list = array();
  $_histories = get_field("histories");
  if( have_rows("histories") ){
    while( have_rows("histories") ){
      the_row();
      $_year  = get_sub_field("year");
      $_month = get_sub_field("month");
      $_text  = get_sub_field("text");
      if( $_year && $_month && $_text ){
        if( !isset($_history_list[$_year][$_month]) ){ $_history_list[$_year][$_month] = array(); }
        $_history_list[$_year][$_month][] = $_text;
      }
    }
  }
  ob_start();
  echo <<<EOD
              <ol class="p-timeline_list">
  EOD;
  foreach($_history_list as $_year => $_month_list){
    echo <<<EOD
                <li>
                  <div class="p-timeline_year">
                    <span class="is-en">{$_year}</span>
                  </div>
                  <div class="p-timeline_monthes">
    EOD;
    foreach($_month_list as $_month => $_text_list){
    echo <<<EOD
                    <div class="p-timeline_monthes-inner">
                      <dt class="p-timeline_month">{$_month}月</dt>
                      <dd class="p-timeline_text">
    EOD;
    foreach($_text_list as $_text){
      echo <<<EOD
      <p>
      {$_text}
      </p>
      EOD;
    }
    echo <<<EOD
                      </dd>
                    </div>
    EOD;
    }
    echo <<<EOD
            </div>
    EOD;
  }
  echo <<<EOD
              </ol>
  EOD;
  return ob_get_clean();
}

add_shortcode("company-branch","get_company_branch");
function get_company_branch(){
  $_branch_list = array();
  $_area_list = array();
  $_tmp_areas = get_terms("area");
  foreach( $_tmp_areas as $_tmp_area ){
    $_area_list[$_tmp_area->term_id] = $_tmp_area->name;
  }
  $_branch = get_field("branch");
  if( have_rows("branch") ){
    while( have_rows("branch") ){
      the_row();
      $_areas = get_sub_field("area");
      $_term_area = array();
      foreach( $_areas as $_area ){
        $_area_data = get_term($_area , "area");
        $_term_area[$_area_data->term_id] = $_area_data->name;
      }
      $_url_html = "";
      if( get_sub_field("url") ){
        $_url = get_sub_field("url");
        if( strpos($_url,"http") === false ){
        $_url_html = <<<EOD
                  <dt>WEB</dt>
                  <dd>
                    <p class="a-text">
                      <a href="{$_url}" class="a-button-text js-scroll"><span class="anime-text-line-reverse">企業情報を見る</span><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14"><path d="M1.3,3.33c.32-.39,.9-.45,1.29-.12l.12,.12,4.31,4.91L11.34,3.33c.36-.36,.94-.37,1.3,0,.04,.04,.08,.09,.12,.14,.32,.44,.32,1.04,0,1.49l-5.03,5.72c-.32,.39-.9,.45-1.29,.12-.04-.04-.09-.08-.12-.12L1.28,4.95c-.38-.47-.38-1.15,.02-1.61h0Z"></path><rect width="14" height="14" style="fill:none;"></rect></svg></a>
                    </p>
                  </dd>
        EOD;
        } else {
        $_url_html = <<<EOD
                  <dt>WEB</dt>
                  <dd>
                    <p class="a-text">
                      <a href="{$_url}" class="a-text-link" target="_blank"><span class="anime-text-line-reverse">ホームページを見る</span></a>
                    </p>
                  </dd>
        EOD;

        }
      }
      $_image_id = get_sub_field("image");
      $_image_data = wp_get_attachment_image_src($_image_id,"full");
      $_image_html = "";
      if($_image_id){
        $_image_html = <<<EOD
        <div class="p-branch-box_batch">
          <div class="a-image ">
            <picture>
              <img src="{$_image_data[0]}" class="" width="{$_image_data[1]}" height="{$_image_data[2]}" alt="" loading="lazy" decoding="async">
            </picture>
          </div>
        </div>
        EOD;
      }
      $_base_data= array(
        "area" => $_term_area,
        "name" => get_sub_field("name"),
        "address" => get_sub_field("address"),
        "tel" => get_sub_field("tel"),
        "fax" => get_sub_field("fax"),
        "email" => get_sub_field("email"),
        "url" => $_url_html,
        "image" =>$_image_html
      );
      foreach( $_base_data["area"] as $_area_id => $_tmp ){
        if( !isset($_branch_list[$_area_id]) ){ $_branch_list[$_area_id] = array(); }
        $_branch_list[$_area_id][] = $_base_data;
      }
    }

    ob_start();
    if( $_branch_list ){
      echo <<<EOD
      EOD;
      foreach( $_area_list as $_area_key => $_area_item ){
        echo <<<EOD
                <h4 class="a-heading tw-text-6 md:tw-text-6 tw-leading-normal tw-text-left tw-font-normal tw-mt-8"><span>{$_area_item}</span></h4>
                <div class="tw-grid tw-grid-cols-1 tw-gap-5 tw-mt-5">
        EOD;
        if( $_branch_list[$_area_key] ){
          foreach( $_branch_list[$_area_key] as $_branch_item ){
            echo <<<EOD
              <div class="p-branch-box">
                <h3 class="a-heading ">
                  <span class="a-heading_text-one  tw-text-5 tw-font-bold tw-leading-snug tw-tracking-normal">{$_branch_item["name"]}</span>
                </h3>
                <dl class="p-branch-box_info">
            EOD;
            if( $_branch_item["address"] ){
              echo <<<EOD
                  <dt>住所</dt>
                  <dd>
                    <p>{$_branch_item["address"]}</p>
                  </dd>
              EOD;
            }
            if( $_branch_item["tel"] ){
              echo <<<EOD
                    <dt>TEL</dt>
                    <dd>
                      <p>{$_branch_item["tel"]}</p>
                    </dd>
              EOD;
            }
            if( $_branch_item["fax"] ){
              echo <<<EOD
                    <dt>FAX</dt>
                    <dd>
                      <p>{$_branch_item["fax"]}</p>
                    </dd>
              EOD;
            }
            echo <<<EOD
                  {$_branch_item["url"]}
                </dl>
                {$_branch_item["image"]}
              </div>
            EOD;
          }
        }
        echo <<<EOD
                </div>
        EOD;
      }
      echo <<<EOD
      EOD;
    }
  }
  return ob_get_clean();
}

add_shortcode("company-executives","get_company_executives");
function get_company_executives(){
  $_executives_list = array();
  $_area_list = array();

  $_executives = get_field("exe_list");
  if( have_rows("exe_list") ){
    while( have_rows("exe_list") ){
      the_row();
      $_open     = get_sub_field("open");
      $_close    = get_sub_field("image") || get_sub_field("text") ? false : true;
      $_image_id = get_sub_field("image");
      $_image_data = wp_get_attachment_image_src($_image_id,"full");
      $_image_html = "";
      if($_image_id){
        $_image_html = <<<EOD
        <div class="o-media-column_visual md:tw-w-[calc(200/904*100%)]">
          <div class="a-image tw-overflow-hidden is-aspect-1-1 tw-rounded-[--border-radius-m]">
            <img src="{$_image_data[0]}" class="" width="{$_image_data[1]}" height="{$_image_data[2]}" alt="" loading="lazy" decoding="async">
          </div>
        </div>
        EOD;
      }
      $_base_data= array(
        "title"=> get_sub_field("title"),
        "text" => get_sub_field("text"),
        "image"=>$_image_html,
        "open" => $_open,
        "close"=> $_close,
      );
      $_executives_list[] = $_base_data;
    }

    ob_start();
    if( $_executives_list ){
      echo <<<EOD
      EOD;
      foreach( $_executives_list as $_index => $_executives_item ){
        $_accordion_class = "js-accordion";
        $_class = "";
        if( $_executives_item["close"] ){
          $_class = "is-closed";
          $_accordion_class = "";
        }else if( $_executives_item["open"] ){
          $_class = "is-opened";
        }
        echo <<<EOD
              <dl class="o-accordion_list {$_accordion_class} {$_class}">
                <dt class="o-accordion_list-heading js-accordion__button">
                  {$_executives_item["title"]}
                  <span class="o-accordion_list-heading-icon"></span>
                </dt>
                <dd class="o-accordion_list-content js-accordion__content">
                  <div class="o-accordion_list-content-inner">
                    <div class="o-media-column tw-gap-5 md:tw-gap-10 ">
                      {$_executives_item["image"]}
                      <div class="o-media-column_content tw-flex-1">
                        <h2 class="a-heading tw-mb-3 md:tw-mb-3">
                          <span class="a-heading_text-one  tw-text-4 tw-text-[--color-primary] tw-font-bold tw-leading-relaxed tw-tracking-normal">PROFILE</span>
                        </h2>
                        <div class="tw-grid tw-grid-cols-1 tw-gap-4">
                          <p class="a-text tw-text-4">
                            {$_executives_item["text"]}
                          </p>
                        </div>
                      </div>
                    </div>
                  </div>
                </dd>
              </dl>
        EOD;
      }
      echo <<<EOD
      EOD;
    }
  }
  return ob_get_clean();
}

add_shortcode("company-csr","get_company_csr");
function get_company_csr(){
  $_args = array(
    "post_type" => "csr",
    "posts_per_page" => -1,
    "orderby" => "date",
    "order" => "DESC"
  );
  $_csr_query = new WP_Query($_args);
  ob_start();
  if( $_csr_query->have_posts() ){
    echo <<<EOD
          <div class="l-inner">
            <h2 class="a-heading is-type-bottom-border">
              <span class="a-heading_text-one  tw-text-6 md:tw-text-8 tw-font-bold tw-leading-relaxed tw-tracking-normal">CSR 社会貢献活動</span>
            </h2>
          </div>
          <div class="l-inner tw-mt-10 md:tw-mt-12">
            <div class="tw-grid tw-grid-cols-1 tw-gap-15 md:tw-gap-20">
    EOD;
    while( $_csr_query->have_posts() ){
      $_csr_query->the_post();
      $_company_name = get_the_title();
      $_permalink = get_permalink();
      $_genre = get_field("list_title");
      $_lead = get_field("list_lead");
      $_image_html = array();
      if( get_field("header_image") ){
        $_image_id = get_field("header_image");
        $_image_data = wp_get_attachment_image_src( $_image_id , "full" );
        if($_image_data){
          $_image_html = <<<EOD
                <div class="o-media-column_visual">
                  <div class="a-image tw-overflow-hidden tw-rounded-[--border-radius-m]">
                    <picture>
                      <img src="{$_image_data[0]}" class="" width="{$_image_data[1]}" height="{$_image_data[2]}" alt="" loading="lazy" decoding="async">
                    </picture>
                  </div>
                </div>
          EOD;
        }
      }
      echo <<<EOD
              <div class="o-media-column is-one-third">
                {$_image_html}
                <div class="o-media-column_content">
                  <h3 class="a-heading tw-gap-1">
                    <span class="a-heading_text-one  tw-text-4 tw-text-[--color-primary] tw-font-bold tw-leading-snug">{$_company_name}様</span>
                    <span class="a-heading_text-two  tw-text-6 tw-font-bold tw-leading-snug">{$_genre}</span>
                  </h3>
                  <div class="tw-grid tw-grid-cols-1 tw-gap-4 tw-mt-4 md:tw-mt-6">
                    <p class="a-text tw-text-4">{$_lead}</p>
                  </div>
                  <div class="tw-flex tw-justify-end tw-gap-3 tw-mt-8 md:tw-mt-8">
                    <a href="{$_permalink}" class="a-button is-design-none is-type-text tw-font-bold">
                      <span class="a-button_inner ">
                        <span class="a-button_text anime-text-line-reverse">詳しく見る</span><svg xmlns="http://www.w3.org/2000/svg" width="18px" height="19px" viewBox="0 0 18 19">
                          <path fill="#3955fd" d="M17.999,9.977 C17.999,5.6 13.969,0.977 8.999,0.977 C4.28,0.977 0.0,5.6 0.0,9.977 C0.0,14.948 4.28,18.976 8.999,18.976 C13.969,18.976 17.999,14.948 17.999,9.977 ZM6.898,14.290 C6.605,13.997 6.605,13.518 6.898,13.225 L10.140,9.986 L6.898,6.740 C6.626,6.425 6.664,5.947 6.980,5.679 C7.263,5.436 7.681,5.436 7.963,5.679 L11.742,9.454 C12.35,9.752 12.35,10.224 11.742,10.520 L7.963,14.301 C7.666,14.588 7.190,14.586 6.898,14.290 Z" />
                        </svg>
                      </span>
                    </a>
                  </div>
                </div>
              </div>
      EOD;
    }
    echo <<<EOD
            </div>
          </div>
    EOD;
  }
  return ob_get_clean();
}

add_shortcode("faq-list","get_faq_list");
function get_faq_list( $_code_args = array() ){
  $_faq_products = array();
  $_args = array(
    "post_type" => "faq",
    "posts_per_page" => -1,
  );
  $_item_flg = false;
  if( isset($_code_args["item"]) && $_code_args["item"] ){
    $_item_flg = true;
  }

  if( $_item_flg ){
    ob_start();
    $_args = array(
      "post_type" => "faq",
      "posts_per_page" => -1,
      "orderby" => "date",
      "order" => "ASC",
    );
    if( isset($_code_args["category"]) && $_code_args["category"] ){
      $_args["tax_query"] = array(
        array(
          "taxonomy" => "faq_category",
          "field" => "slug",
          "terms" => $_code_args["category"]
        )
      );
    }
    if( isset($_code_args["per_page"]) && $_code_args["per_page"] ){
      $_args["posts_per_page"] = $_code_args["per_page"];
    }
    $_faq_query = new WP_Query($_args);
    if( $_faq_query->have_posts() ){
      while( $_faq_query->have_posts() ){
      $_faq_query->the_post();
      $_faq_title = get_the_title();
      $_faq_content = wpautop( get_the_content() );
      echo <<<EOD
              <dl class="o-faq_list js-accordion">
                <dt class="o-faq_list-heading js-accordion__button">
                  {$_faq_title}
                  <span class="o-faq_list-heading-icon"></span>
                </dt>
                <dd class="o-faq_list-content js-accordion__content">
                  <div class="o-faq_list-content-inner p-articles_body">
                    {$_faq_content}
                  </div>
                </dd>
              </dl>
      EOD;
      }
    }
    wp_reset_postdata();
  }else{
    $_faq_query = new WP_Query($_args);
    if( $_faq_query->have_posts() ){
      while( $_faq_query->have_posts() ){
        $_faq_query->the_post();
        $_faq_item_products = get_field("products");
        if( !$_faq_item_products ){ continue; }
        foreach($_faq_item_products as $_faq_item_product){
          //$_faq_productsに存在しなければ追加
          if( !in_array($_faq_item_product,$_faq_products) ){
            $_faq_products[] = $_faq_item_product;
          }
        }
      }
    }
    wp_reset_postdata();
    //カスタム投稿productsを取得
    $_args = array(
      "post_type" => "products",
      "posts_per_page" => -1,
      "orderby" => "menu_order",
      "order" => "ASC",
      "post__in" => $_faq_products
    );
    $_products_query = new WP_Query($_args);
    $_products_list = array();
    if( $_products_query->have_posts() ){
      while( $_products_query->have_posts() ){
        $_products_query->the_post();
        $_products_list[get_the_ID()] = get_the_title();
      }
    }
    wp_reset_postdata();
    ob_start();
    $_faq_categories = get_terms("faq_category",array("hide_empty" => false));
    $_faq_list = array();
    if($_faq_categories){
      echo <<<EOD
      <section class="l-section tw-bg-white tw-pt-15 md:tw-pt-20  is-heel-top is-shadow">
        <div class="l-wrap">
          <div class="l-content is-w-1000 is-pd-x-double">
            <div class="l-inner">
              <section class="o-anchor splide js-anchor-slide" aria-label="ANCHOR">
                <div class="splide__track">
                  <ul class="splide__list o-anchor_list">
      EOD;
      foreach($_faq_categories as $_faq_category){
        $_category_slug = $_faq_category->slug;
        $_category_name = $_faq_category->name;
        echo <<<EOD
                    <li class="splide__slide">
                      <a href="#{$_category_slug}" class="a-button is-design-none is-type-text js-scroll">
                        <span class="a-button_inner ">
                          <span class="a-button_text anime-text-line-reverse tw-font-bold">{$_category_name}</span><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                            <path d="M1.3,3.33c.32-.39,.9-.45,1.29-.12l.12,.12,4.31,4.91L11.34,3.33c.36-.36,.94-.37,1.3,0,.04,.04,.08,.09,.12,.14,.32,.44,.32,1.04,0,1.49l-5.03,5.72c-.32,.39-.9,.45-1.29,.12-.04-.04-.09-.08-.12-.12L1.28,4.95c-.38-.47-.38-1.15,.02-1.61h0Z" />
                            <rect width="14" height="14" style="fill:none;" />
                          </svg>
                        </span>
                      </a>
                    </li>
        EOD;
      }
      foreach( $_products_list as $_product_id => $_product_name ){
        echo <<<EOD
                    <li class="splide__slide">
                      <a href="#product_{$_product_id}" class="a-button is-design-none is-type-text js-scroll">
                        <span class="a-button_inner ">
                          <span class="a-button_text anime-text-line-reverse tw-font-bold">{$_product_name}</span><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                            <path d="M1.3,3.33c.32-.39,.9-.45,1.29-.12l.12,.12,4.31,4.91L11.34,3.33c.36-.36,.94-.37,1.3,0,.04,.04,.08,.09,.12,.14,.32,.44,.32,1.04,0,1.49l-5.03,5.72c-.32,.39-.9,.45-1.29,.12-.04-.04-.09-.08-.12-.12L1.28,4.95c-.38-.47-.38-1.15,.02-1.61h0Z" />
                            <rect width="14" height="14" style="fill:none;" />
                          </svg>
                        </span>
                      </a>
                    </li>
        EOD;
      }
      echo <<<EOD
                  </ul>
                </div>
                <div class="splide__arrows"></div>
              </section>
            </div>
          </div>
        </div>
      </section>
      <!-- /section -->
      EOD;
      foreach($_faq_categories as $_faq_category){
        $_category_slug = $_faq_category->slug;
        $_category_name = $_faq_category->name;
        echo <<<EOD
        <section class="l-section tw-mt-15 md:tw-mt-20" id="{$_category_slug}">
          <div class="l-wrap">
            <div class="l-content is-w-1000">
              <div class="l-inner is-pd-x-double">
                <h2 class="a-heading ">
                  <span class="a-heading_text-one  tw-text-6 md:tw-text-8 tw-font-bold tw-leading-relaxed tw-tracking-normal">{$_category_name}</span>
                </h2>
              </div>
              <div class="l-inner tw-mt-8 md:tw-mt-10 is-pd-x-double">
                <div class="o-faq">
        EOD;
        $_args = array(
          "post_type" => "faq",
          "posts_per_page" => -1,
          "orderby" => "date",
          "order" => "ASC",
          "tax_query" => array(
            array(
              "taxonomy" => "faq_category",
              "field" => "slug",
              "terms" => $_faq_category->slug
            )
          )
        );
        $_faq_query = new WP_Query($_args);
        if( $_faq_query->have_posts() ){
          while( $_faq_query->have_posts() ){
          $_faq_query->the_post();
          $_faq_title = get_the_title();
          $_faq_content = wpautop( get_the_content() );
          echo <<<EOD
                  <dl class="o-faq_list js-accordion">
                    <dt class="o-faq_list-heading js-accordion__button">
                      {$_faq_title}
                      <span class="o-faq_list-heading-icon"></span>
                    </dt>
                    <dd class="o-faq_list-content js-accordion__content">
                      <div class="o-faq_list-content-inner p-articles_body">
                        {$_faq_content}
                      </div>
                    </dd>
                  </dl>
          EOD;
          }
        }
        wp_reset_postdata();
        echo <<<EOD
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- /section -->
        EOD;
      }
      foreach( $_products_list as $_product_id => $_product_name ){
        echo <<<EOD
        <section class="l-section tw-mt-15 md:tw-mt-20" id="product_{$_product_id}">
          <div class="l-wrap">
            <div class="l-content is-w-1000">
              <div class="l-inner is-pd-x-double">
                <h2 class="a-heading ">
                  <span class="a-heading_text-one  tw-text-6 md:tw-text-8 tw-font-bold tw-leading-relaxed tw-tracking-normal">{$_product_name}</span>
                </h2>
              </div>
              <div class="l-inner tw-mt-8 md:tw-mt-10 is-pd-x-double">
                <div class="o-faq">
        EOD;
        $_args = array(
          "post_type" => "faq",
          "posts_per_page" => -1,
          "orderby" => "date",
          "order" => "ASC",
          "meta_query" => array(
            array(
              "key" => "products",
              "value" => $_product_id,
              "compare" => "LIKE"
            )
          )
        );
        $_faq_query = new WP_Query($_args);
        if( $_faq_query->have_posts() ){
          while( $_faq_query->have_posts() ){
          $_faq_query->the_post();
          $_faq_title = get_the_title();
          $_faq_content = wpautop( get_the_content() );
          echo <<<EOD
                  <dl class="o-faq_list js-accordion">
                    <dt class="o-faq_list-heading js-accordion__button">
                      {$_faq_title}
                      <span class="o-faq_list-heading-icon"></span>
                    </dt>
                    <dd class="o-faq_list-content js-accordion__content">
                      <div class="o-faq_list-content-inner">
                        {$_faq_content}
                      </div>
                    </dd>
                  </dl>
          EOD;
          }
        }
        wp_reset_postdata();
        echo <<<EOD
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- /section -->
        EOD;
      }
    }
  }
  return ob_get_clean();
}

add_shortcode("solution-list","get_solution_list");
function get_solution_list(){
  global $post;
  //スラッグがtopのカスタム投稿solutionの記事を取得
  $_total_solution = get_page_by_path("total","OBJECT","solution");
  $_total_solution_id = "";
  if( $_total_solution ){
    $_total_solution_id = $_total_solution->ID;
  }
  $_args = array(
    "post_type" => "solution",
    "posts_per_page" => -1,
    "orderby" => "menu_order",
    "order" => "ASC",
    "post_status" => "publish",
    "post__not_in" => array($_total_solution_id)
  );
  $_solution_query = new WP_Query($_args);
  if( $_solution_query->have_posts() ){
  ob_start();
    echo <<<EOD
    <section class="l-section tw-bg-[--color-bg] tw-pt-15 md:tw-pt-30 tw-pb-20 md:tw-pb-30 is-heel-top" id="solution">
      <div class="l-wrap">
        <div class="l-content is-w-1000">
          <div class="l-inner is-pd-x-double">
            <h2 class="a-heading is-type-bottom-border">
              <span class="a-heading_text-one  tw-text-6 md:tw-text-8 tw-font-bold tw-leading-relaxed tw-tracking-normal">その他ソリューション</span>
            </h2>
          </div>
          <div class="l-inner tw-mt-10 md:tw-mt-12 is-pd-x-double">
            <div class="o-anchor-button">
              <ul class="tw-flex tw-flex-wrap tw-gap-x-2 tw-gap-y-3">
    EOD;
    while( $_solution_query->have_posts() ):
      $_solution_query->the_post();
      $_title = get_the_title();
      $_slug = $post->post_name;
      echo <<<EOD
                <li>
                  <a href="#solution{$_slug}" class="a-button is-design-capsule is-type-solid03 tw-font-bold tw-h-12 tw-px-4 md:tw-px-6 js-scroll">
                    <span class="a-button_inner ">
                      <span class="a-button_text">{$_title}</span>
                    </span>
                  </a>
                </li>
      EOD;
      endwhile;
      echo <<<EOD
              </ul>
            </div>
          </div>
          <div class="l-inner tw-mt-10 md:tw-mt-20 is-pd-x-double">
            <div class="tw-grid tw-grid-cols-1 tw-gap-15 md:tw-gap-30">
      EOD;
      while( $_solution_query->have_posts() ):
        $_solution_query->the_post();
        $_title = get_the_title();
        $_slug = $post->post_name;
        $_link = get_permalink();
        $_list_lead = get_field("list_lead");
        $_image_html = "";
        if( has_post_thumbnail() ){
          $_image_id = get_post_thumbnail_id();
          $_image_data = wp_get_attachment_image_src( $_image_id , "full" );
          if($_image_data){
            $_image_html = <<<EOD
                  <div class="o-media-column_visual">
                    <div class="a-image tw-overflow-hidden tw-rounded-[--border-radius-m]">
                      <picture>
                        <img src="{$_image_data[0]}" class="tw-w-full" width="{$_image_data[1]}" height="{$_image_data[2]}" alt="" loading="lazy" decoding="async">
                      </picture>
                    </div>
                  </div>
            EOD;
          }
        }
        echo <<<EOD
              <div class="o-media-column is-quarter tw-gap-6 md:tw-gap-8" id="solution{$_slug}">
                {$_image_html}
                <div class="o-media-column_content">
                  <h3 class="a-heading ">
                    <span class="a-heading_text-one  tw-text-5 md:tw-text-6 tw-font-bold tw-leading-snug">{$_title}</span>
                  </h3>
                  <div class="tw-grid tw-grid-cols-1 tw-gap-4 tw-mt-4 md:tw-mt-6">
                    <p class="a-text tw-text-4">
                      {$_list_lead}
                    </p>
                  </div>
                  <div class="tw-flex tw-justify-center md:tw-justify-end tw-gap-3 tw-mt-6 md:tw-mt-6">
                    <a href="{$_link}" class="a-button is-content-fit is-design-capsule is-type-flex is-shadow tw-font-bold">
                      <span class="a-button_inner ">
                        <span class="a-button_text">{$_title}を詳しく見る</span><svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32">
                          <path d="M30.74,9.76c-1.62-3.83-4.67-6.88-8.5-8.5C20.27,.42,18.14-.01,16,0c-2.14-.01-4.27,.42-6.24,1.26C5.93,2.88,2.88,5.93,1.26,9.76c-1.68,3.99-1.68,8.49,0,12.48,1.62,3.83,4.67,6.88,8.5,8.5,3.99,1.68,8.49,1.68,12.48,0,3.83-1.62,6.88-4.67,8.5-8.5,1.68-3.99,1.68-8.49,0-12.48Zm-10.96,6.78s-.01,.01-.02,.02l-4.3,4.19c-.34,.32-.88,.32-1.21-.01-.33-.32-.33-.84-.02-1.16,0,0,.01-.01,.02-.02l3.69-3.59-3.69-3.6c-.3-.34-.27-.85,.07-1.15,0,0,.02-.01,.02-.02,.32-.27,.79-.27,1.12,0l4.3,4.18c.33,.31,.34,.83,.02,1.16Z" />
                        </svg>
                      </span>
                    </a>
                  </div>
                </div>
              </div>
      EOD;
      endwhile;
      echo <<<EOD
            </div>
          </div>
        </div>
      </div>
    </section>
    EOD;

  }
  return ob_get_clean();
}

add_shortcode("solution-total","get_solution_total");
function get_solution_total(){
  global $post;
  //スラッグがtopのカスタム投稿solutionの記事を取得
  $_total_solution = get_page_by_path("total","OBJECT","solution");
  if( $_total_solution ){
  ob_start();
  $_title = $_total_solution->post_title;
  $_link = get_permalink($_total_solution);
  $_list_lead = get_field("list_lead",$_total_solution);
  $_image_id = get_post_thumbnail_id($_total_solution);
  $_image_data = wp_get_attachment_image_src( $_image_id , "full" );
  $_image_html = "";
  if($_image_data){
    $_image_url = $_image_data[0];
    $_image_width = $_image_data[1];
    $_image_height = $_image_data[2];
    $_image_html = <<<EOD
              <div class="o-media-column_visual">
                <div class="a-image tw-overflow-hidden tw-rounded-[--border-radius-m]">
                  <picture>
                    <img src="{$_image_url}" class="" width="{$_image_width}" height="{$_image_height}" alt="{$_title}" loading="lazy" decoding="async">
                  </picture>
                </div>
              </div>
    EOD;
  }
  echo <<<EOD
    <section class="l-section tw-bg-white tw-pt-15 md:tw-pt-20  is-heel-top is-shadow tw-pb-25 md:tw-pb-45" id="total">
      <div class="l-wrap">
        <div class="l-content is-w-1000">
          <div class="l-inner is-pd-x-double">
            <h2 class="a-heading is-type-bottom-border">
              <span class="a-heading_text-one  tw-text-6 md:tw-text-8 tw-font-bold tw-leading-relaxed tw-tracking-normal">{$_title}</span>
            </h2>
          </div>
          <div class="l-inner tw-mt-10 md:tw-mt-12 is-pd-x-double">
            <div class="o-media-column is-half tw-gap-6 md:tw-gap-8">
              {$_image_html}
              <div class="o-media-column_content">
                <div class="tw-grid tw-grid-cols-1 tw-gap-4">
                  <p class="a-text tw-text-4">
                  {$_list_lead}
                  </p>
                </div>
              </div>
            </div>
          </div>
          <div class="l-inner tw-mt-10 md:tw-mt-15 is-pd-x-double">
            <div class="tw-flex tw-justify-center tw-gap-3">
              <a href="{$_link}" class="a-button is-content-fit is-design-capsule is-type-flex is-shadow tw-font-bold">
                <span class="a-button_inner ">
                  <span class="a-button_text">{$_title}を<br class="sp-only">詳しく見る</span><svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32">
                    <path d="M30.74,9.76c-1.62-3.83-4.67-6.88-8.5-8.5C20.27,.42,18.14-.01,16,0c-2.14-.01-4.27,.42-6.24,1.26C5.93,2.88,2.88,5.93,1.26,9.76c-1.68,3.99-1.68,8.49,0,12.48,1.62,3.83,4.67,6.88,8.5,8.5,3.99,1.68,8.49,1.68,12.48,0,3.83-1.62,6.88-4.67,8.5-8.5,1.68-3.99,1.68-8.49,0-12.48Zm-10.96,6.78s-.01,.01-.02,.02l-4.3,4.19c-.34,.32-.88,.32-1.21-.01-.33-.32-.33-.84-.02-1.16,0,0,.01-.01,.02-.02l3.69-3.59-3.69-3.6c-.3-.34-.27-.85,.07-1.15,0,0,.02-.01,.02-.02,.32-.27,.79-.27,1.12,0l4.3,4.18c.33,.31,.34,.83,.02,1.16Z" />
                  </svg>
                </span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- /section -->
  EOD;
  }
  return ob_get_clean();
}

//case-list
add_shortcode("case-list","get_case_list");
function get_case_list(){
  global $post;
  $_args = array(
    "post_type" => "case",
    "posts_per_page" => 3,
    "orderby" => "date",
    "order" => "DESC"
  );
  $_case_query = new WP_Query($_args);
  if( $_case_query->have_posts() ){
      ob_start();
        echo <<<EOD
        <section class="l-section tw-mt-20 md:tw-mt-25">
          <div class="l-wrap">
            <div class="l-content is-w-1000 is-pd-x-double">
              <div class="l-inner is-pd-x-double">
                <h2 class="a-heading is-type-bottom-border">
                  <span class="a-heading_text-one  tw-text-6 md:tw-text-8 tw-font-bold tw-leading-relaxed tw-tracking-normal">導入事例</span>
                </h2>
              </div>
              <div class="l-inner tw-mt-10 md:tw-mt-12">
                <div class="p-related-index">
        EOD;
        while( $_case_query->have_posts() ):
          $_case_query->the_post();
          get_template_part("template_card_relay_case");
        endwhile;
        echo <<<EOD
              </div>
            </div>
            <div class="l-inner tw-mt-10 md:tw-mt-15 is-pd-x-double">
              <div class="tw-flex tw-justify-center tw-gap-3">
                <a href="/case/" class="a-button is-content-fit is-design-capsule is-type-flex is-shadow tw-font-bold">
                  <span class="a-button_inner ">
                    <span class="a-button_text">導入事例を見る</span><svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32">
                      <path d="M30.74,9.76c-1.62-3.83-4.67-6.88-8.5-8.5C20.27,.42,18.14-.01,16,0c-2.14-.01-4.27,.42-6.24,1.26C5.93,2.88,2.88,5.93,1.26,9.76c-1.68,3.99-1.68,8.49,0,12.48,1.62,3.83,4.67,6.88,8.5,8.5,3.99,1.68,8.49,1.68,12.48,0,3.83-1.62,6.88-4.67,8.5-8.5,1.68-3.99,1.68-8.49,0-12.48Zm-10.96,6.78s-.01,.01-.02,.02l-4.3,4.19c-.34,.32-.88,.32-1.21-.01-.33-.32-.33-.84-.02-1.16,0,0,.01-.01,.02-.02l3.69-3.59-3.69-3.6c-.3-.34-.27-.85,.07-1.15,0,0,.02-.01,.02-.02,.32-.27,.79-.27,1.12,0l4.3,4.18c.33,.31,.34,.83,.02,1.16Z" />
                    </svg>
                  </span>
                </a>
              </div>
            </div>
          </div>
        </div>
      </section>
      EOD;
  }
  return ob_get_clean();
}

add_shortcode("top-mv_news","get_top_mv_news");
function get_top_mv_news(){
  ob_start();
  //最新のnewsを一件取得
  $_args = array(
    "post_type" => "news",
    "posts_per_page" => 1,
    "orderby" => "date",
    "order" => "DESC",
    "post_status" => "publish"
  );
  $_news_query = new WP_Query($_args);
  if( $_news_query->have_posts() ){
    while( $_news_query->have_posts() ){
      $_news_query->the_post();
      $_title = get_the_title();
      $_url = get_permalink();
      $_date = get_the_date("Y.m.d");
      echo <<<EOD
                  <div class="p-hero_news">
                    <a href="{$_url}">
                      <span class="p-hero_news-date">{$_date}</span>
                      <div class="p-hero_news-text"><span class="anime-text-line">{$_title}</span></div>
                    </a>
                  </div>
      EOD;
    }
    wp_reset_postdata();
  }
  return ob_get_clean();
}

add_shortcode("top-products","get_top_products");
function get_top_products(){
  ob_start();
  get_template_part("template_top_products");
  return ob_get_clean();
}

add_shortcode("top-solution","get_top_solution");
function get_top_solution(){
  ob_start();
  get_template_part("template_top_solution");
  return ob_get_clean();
}

add_shortcode("sitemap-solution","get_sitemap_solution");
function get_sitemap_solution(){
  ob_start();
  get_template_part("template_sitemap_solution");
  return ob_get_clean();
}

add_shortcode("sitemap-products","get_sitemap_products");
function get_sitemap_products(){
  ob_start();
  get_template_part("template_sitemap_products");
  return ob_get_clean();
}

add_shortcode("download-list","get_download_list");
function get_download_list(){
  ob_start();
  get_template_part("template_get_download_list");
  return ob_get_clean();
}

add_shortcode("hubspot","get_hubspot");
function get_hubspot(){
  $_field_type = get_field_object("hubspot");

  $_html = '';
  $langs = explode(',', $_SERVER['HTTP_ACCEPT_LANGUAGE']);
  if(isset($_field_type["type"]) && $_field_type["type"] == "group"){
    $_code = get_field("hubspot_code");
    $_code_en = get_field("hubspot_code_en");
    //ブラウザ設定が日本語以外の場合、$_codeを$_code_enで上書き
    $langs = explode(',', $_SERVER['HTTP_ACCEPT_LANGUAGE']);
    if ( $_code_en && $langs && strpos($langs[0], 'ja') === false) {
      $_code = $_code_en;
    }
    return $_html.$_code;
  }else{
    $_count=0;
    foreach ($langs as $lang) {
      $lang = substr($lang, 0, 2);
      $use_lng = "";
      if( have_rows("hubspot") ){
        while( have_rows("hubspot") ){
          the_row();
          $_lng = get_sub_field("lng");
          $_code = get_sub_field("code");
          if( $_lng == $lang && $_code ){
            $_count++;
            return $_html.$_code;
          }
        }
      }
    }
    echo $use_lng;
    if(!$_count){
      if( have_rows("hubspot") ){
        while( have_rows("hubspot") ){
          the_row();
          $_lng = get_sub_field("lng");
          $_code = get_sub_field("code");
          if($_code){
            return $_html.$_code;
          }
        }
      }
    }
    return "";
  }
}

add_shortcode("seo_base_title","get_seo_base_title");
function get_seo_base_title(){
  $_seo_settings = get_page_by_path("seo-settings","OBJECT","page");
  $_seo_base_title = get_field("seo_base_title",$_seo_settings->ID);
  return $_seo_base_title;
}

//optionページのseo_base_descriptionを取得
add_shortcode("seo_base_description","get_seo_base_description");
function get_seo_base_description(){
  $_seo_settings = get_page_by_path("seo-settings","OBJECT","page");
  $_seo_base_description = get_field("seo_base_description",$_seo_settings->ID);
  return $_seo_base_description;
}