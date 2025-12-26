<?php
global $data;
//このテンプレートではWYSWIGの自動整形を有効にする
add_filter('the_content', 'wpautop');
add_filter('the_excerpt', 'wpautop');

$_title = get_the_title();
$_site_url = get_home_url();
$_url   = get_permalink();
$_page_url = $_url;
$_url = str_replace(get_home_url(), "", $_url);
$data = array(
  "id" =>"detail_case",
  "title" => $_title,
  "description" => $_title."記事ページです。",
  "keywords" => $_title,
  "url" => $_url,
  "ogp_image" => "",
  "styles" => array("/assets/css/articles/index.css"),
  "breadcrumb" => array(
    array("url" => "/", "name" => "HOME"),
    array("url" => "/news/", "name" => "ニュース"),
    array("url" => $_url, "name" => $_title),
  ),
);
get_header();
?>
<?php if (have_posts()) : ?>
  <?php while (have_posts()) : the_post(); ?>
  <main class="l-main">
    <?php include( $_SERVER['DOCUMENT_ROOT'] . '/assets/inc/common/breadcrumb.php'); ?>
    <section class="l-section tw-mt-6 md:tw-mt-10">
      <div class="l-wrap">
        <div class="l-content is-w-820 is-pd-x-double">
          <div class="l-inner">
            <div class="p-articles">
              <div class="p-articles_wrap">
                <div class="l-inner">
                  <div class="o-articles-head-ui">
                    <div class="o-articles-head-ui_right">
                      <?php
                      $_taxonomy = 'news_category';
                      $_news_category = get_the_terms($post->ID, $_taxonomy);
                      if( $_news_category && !is_wp_error($_news_category) ):
                      ?>
                      <div class="o-articles-head-ui_item">
                        <?php foreach($_news_category as $_category): ?>
                        <div class="a-articles-category is-capsule">
                          <span><?php echo $_category->name; ?></span>
                        </div>
                        <?php endforeach; ?>
                      </div>
                      <?php endif; ?>
                      <div class="o-articles-head-ui_item">
                        <div class="a-articles-date is-detail">
                          <svg class="a-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16">
                            <path d="M8,15a7,7,0,1,1,7-7,7,7,0,0,1-7,7M8,2a6,6,0,1,0,6,6A6,6,0,0,0,8,2" />
                            <path d="M11,10.83l-3-3V4.33H7V8.21l3.3,3.33Z" />
                            <rect width="16" height="16" fill="none" />
                          </svg>
                          <span class="a-articles-date_release"><?php the_time('Y年m月d日'); ?></span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="l-inner tw-mt-3 md:tw-mt-4">
                  <div class="p-articles_title">
                    <h1 class="a-heading ">
                      <span class="a-heading_text-one  tw-text-6 md:tw-text-8 tw-font-bold tw-leading-normal tw-tracking-normal">
                        <?php the_title(); ?>
                      </span>
                    </h1>
                  </div>
                </div>
                <div class="l-inner tw-mt-10 md:tw-mt-15">
                  <?php get_template_part( 'elements/elements' , null , array('name'=>'elements_element') ); ?>
                </div>
              </div>
            </div>
          </div>
          <div class="l-inner tw-mt-15 md:tw-mt-25">
            <?php 
              set_query_var('title', $_title);
              set_query_var('permalink', $_page_url);
              get_template_part('include/article_social');
            ?>
          </div>
          <div class="l-inner tw-mt-10 md:tw-mt-15">
            <div class="tw-flex tw-justify-center tw-gap-3">
              <a href="/news/" class="a-button is-content-fit is-design-capsule is-type-solid tw-font-bold">
                <span class="a-button_inner ">
                  <span class="a-button_text">ニュース一覧に戻る</span>
                </span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- /section -->
  </main>
<?php endwhile; ?>
<?php endif; ?>
<?php get_footer(); ?>