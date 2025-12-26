<?php
//slug seo-settingsのページのページIDを取得
$seo_settings_page_id  = get_page_by_path('seo-settings')->ID;
$_seo_top_title        = get_field('seo_top_title', $seo_settings_page_id);
$_seo_base_title       = get_field('seo_base_title', $seo_settings_page_id);
$_seo_top_description  = get_field('seo_top_description', $seo_settings_page_id);
$_seo_base_description = get_field('seo_base_description', $seo_settings_page_id);

global $data;
$_title = get_the_title();
$_url   = get_permalink();
$_url = str_replace(get_home_url(), "", $_url);
$data = array(
  "id" =>"",
  "title" => $_title,
  "description" => "説明文",
  "keywords" => "キーワード",
  "url" => $_url,
  "ogp_image" => "",
  "styles" => array("/assets/css/articles/index.css"),
  "breadcrumb" => array(
    array("url" => "/", "name" => "HOME"),    array("url" => $_url, "name" => $_title),
  ),
);

get_header();

//固定ページの内容を表示
the_content();

get_footer();