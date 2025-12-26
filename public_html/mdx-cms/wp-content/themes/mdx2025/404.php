<?php
global $data , $post;

//404の応答コードを返す
header("HTTP/1.0 404 Not Found");

//スラッグがnotfoundの固定ページを取得する
$post = get_page_by_path('notfound', OBJECT, 'page');
$_page_content = "";
if( $post ){
  setup_postdata($post);

  $_page_content = $post->post_content;

  $_slug = $post->post_name;
  $_title = get_the_title();
  $_url   = get_permalink();
  $_url = str_replace(get_home_url(), "", $_url);
  $data = array(
    "id" => $_slug,
    "title" => $_title,
    "keywords" => $_title,
    "url" => $_url,
    "ogp_image" => "",
    "styles" => array(
      "/assets/css/articles/index.css",
      "/assets/css/other/index.css"
    ),
    "breadcrumb" => array(
      array("url" => "/", "name" => "HOME"),    array("url" => $_url, "name" => $_title),
    ),
  );
}
get_header();
?>
  <main class="l-main">
    <div class="l-section o-breadcrumb_section tw-pt-4 md:tw-pt-0 js-breadcrumb ">
      <div class="l-wrap">
        <div class="l-content is-w-1200">
          <div class="l-inner is-pd-x-double">
            <div class="o-breadcrumb">
              <ul class="o-breadcrumb_list">
                <li>
                  <a href="/" class="o-breadcrumb_link">
                    <span>ホーム</span>
                  </a>
                </li>
                <li>
                  <a href="/" class="o-breadcrumb_link">
                    <span>お探しのページが見つかりません</span>
                  </a>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
    <section class="l-section tw-mt-11 md:tw-mt-10">
      <div class="l-wrap">
        <div class="l-content is-w-1200 is-pd-x-double">
          <div class="l-inner">
            <h1 class="a-heading tw-text-center">
              <span class="a-heading_text-one  tw-text-6 md:tw-text-8 tw-font-bold tw-leading-snug">お探しのページが<br class="sp-only">見つかりません</span>
            </h1>
          </div>
          <div class="l-inner tw-mt-5 md:tw-mt-8 is-pd-x-double">
            <div class="tw-grid tw-grid-cols-1 tw-gap-4">
              <p class="a-text tw-text-left md:tw-text-center">URLが間違っているか、ページが削除された可能性があります。</p>
              <p class="a-text tw-text-left md:tw-text-center">ご不便をおかけいたしますが、上部のメニュー、サイトマップをご利用いただき<br class="pc-only">該当のページをお探し下さい。</p>
            </div>
          </div>
          <div class="l-inner tw-mt-10 md:tw-mt-15 is-pd-x-double">
            <div class="tw-flex tw-justify-center tw-gap-3 tw-flex-wrap">
              <a href="/sitemap/" class="a-button is-content-fit is-design-capsule is-type-solid is-shadow tw-font-bold">
                <span class="a-button_inner ">
                  <span class="a-button_text">サイトマップはこちら</span>
                </span>
              </a>
              <a href="/" class="a-button is-content-fit is-design-capsule is-type-solid is-shadow tw-font-bold">
                <span class="a-button_inner ">
                  <span class="a-button_text">トップページはこちら</span>
                </span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- /section -->
  </main>
<?php
echo apply_filters('the_content', $_page_content );
?>
<?php get_footer(); ?>