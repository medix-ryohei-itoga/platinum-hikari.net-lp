<?php
global $data;
$_post_type = "news";
$_selected_year = get_query_var('year') ? get_query_var('year') : "all";
$_selected_cate = get_query_var('news_category') ? get_query_var('news_category') : "all";

$_post_type_title       = get_post_type_tdk($_post_type,"title");
$_post_type_description = get_post_type_tdk($_post_type,"description");
$_post_type_keywords    = get_post_type_tdk($_post_type,"keyword");
$_post_type_ogp_image   = get_post_type_tdk($_post_type,"ogp");

$_title       = $_post_type_title ? $_post_type_title : "ニュース";
$_h1_title    = $_title;
$_desctiption = $_post_type_description ? $_post_type_description : "ニュースの一覧をご紹介します。";
$_keywords    = $_post_type_keywords ? $_post_type_keywords : $title;
$_ogp_image  = $_post_type_ogp_image ? $_post_type_ogp_image : "";

$_canonical_url = url_to_path(get_post_type_archive_link($_post_type));
$_base_news_archive_url = $_canonical_url;

$_breadcrumb = array();
$_breadcrumb[] = array("url" => "/", "name" => "HOME");
$_breadcrumb[] = array("url" => $_canonical_url, "name" => $_title);

//ターム一覧の場合
if( is_tax() ){
  //現在指定されているtaxonomyを取得
  $_term = get_queried_object();
  $_seo_term_title = get_field("seo_term_title", $_term);
  $_seo_term_description = get_field("seo_term_description", $_term);
  $_seo_term_keywords = get_field("seo_term_keywords", $_term);

  $_title    = $_seo_term_title ? $_seo_term_title : "ニュース（".$_term->name."）";
  $_h1_title = $_title;
  $_desctiption = $_seo_term_description ? $_seo_term_description : "ニュースの".$_term->name."一覧をご紹介します。";
  $_keywords = $_seo_term_keywords ? $_seo_term_keywords : $_term->name.",ニュース";

  $_breadcrumb[] = array(
    "name"  => $_term->name,
    "url"   => get_term_link($_term)
  );
}

$data = array(
  "id" =>"index_news",
  "title" => $_title,
  "description" => $_desctiption,
  "keywords" => $_keywords,
  "url" => $_canonical_url,
  "ogp_image" => $_ogp_image,
  "styles" => array("/assets/css/articles/index.css"),
  "breadcrumb" => $_breadcrumb,
);
get_header();
?>
  <main class="l-main">
    <?php include( $_SERVER['DOCUMENT_ROOT'] . '/assets/inc/common/breadcrumb.php'); ?>
    <section class="l-section">
      <div class="l-wrap">
        <div class="l-content is-w-full">
          <div class="l-inner">
            <div class="o-mainvisual is-single ">
              <div class="o-mainvisual_content">
                <div class="o-mainvisual_content-inner">
                  <div class="o-mainvisual_content-main">
                    <h1 class="a-heading ">
                      <span class="a-heading_text-one  tw-text-6.5 md:tw-text-6.5 tw-font-bold tw-text-left tw-tracking-widest"><?php echo $_h1_title ?></span>
                    </h1>
                  </div>
                </div>
              </div>
              <div class="o-mainvisual_bg">
                <div class="o-mainvisual_bg-inner">
                  <div class="a-image is-fit">
                    <picture>
                      <source media="(min-width: 751px)" type="image/webp" srcset="/assets/img/common/mv_single.webp" width="1920" height="755">
                      <source media="(max-width: 750px)" type="image/webp" srcset="/assets/img/common/mv_single_sp.webp" width="" height="">
                      <source media="(min-width: 751px)" type="image/png" srcset="/assets/img/common/mv_single.png" width="1920" height="755">
                      <source media="(max-width: 750px)" type="image/png" srcset="/assets/img/common/mv_single_sp.png" width="" height="">
                      <img src="/assets/img/common/mv_single.png" class="" width="1920" height="755" alt=""  decoding="async">
                    </picture>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- /section -->

    <section class="l-section tw-bg-[--color-bg02] tw-pt-10 is-heel-top">
      <div class="l-wrap">
        <div class="l-content is-w-1200">
          <div class="l-inner is-pd-x-double">
            <div class="tw-flex tw-flex-col md:tw-flex-row md:tw-justify-between md:tw-items-center tw-gap-6">
              <div class="a-select-wrap">
                <?php
                //一番古いNewsを取得
                $old_query = new WP_Query( array('post_type' => 'news','posts_per_page' => 1,'order' => 'ASC'));
                $old_query->the_post();
                $old_time = get_the_time("Y");
                wp_reset_postdata();
                if( !$old_time ){ $old_time = date("Y") ; }
                //一番新しいNewsを取得
                $new_query = new WP_Query( array('post_type' => 'news','posts_per_page' => 1,'order' => 'DESC'));
                $new_query->the_post();
                $new_time = get_the_time("Y");
                wp_reset_postdata();
                if( !$new_time ){ $new_time = date("Y") ; }
                ?>
                <select name="" id="" class="js-year-select">
                <?php
                  for( $i=$new_time; $i>=$old_time ; $i-- ):
                ?>
                  <option data-url="<?php echo $_base_news_archive_url.$_selected_cate."/year-".$i."/"; ?>" value="<?php echo $i; ?>"<?php echo $_selected_year == $i ? " selected" : "" ?>><?php echo $i; ?></option>
                <?php endfor; ?>
                </select>
              </div>
            </div>

            <?php
              $terms = get_terms( 'news_category' );
              if( $terms ):
            ?>
            <ul class="tw-grid tw-grid-cols-2 md:tw-grid-auto-cols-46 tw-text-center tw-gap-y-2 tw-gap-x-3 tw-mt-8 md:tw-mt-10">
              <li><a href="<?php echo $_selected_year == "all" ? $_base_news_archive_url : $_base_news_archive_url."all/year-".$_selected_year."/" ; ?>" class="a-box-link tw-rounded-2 tw-text-3.5 tw-py-1<?php echo $_selected_cate == "all" ? " is-current" : "" ?>">すべて</a></li>
              <?php foreach( $terms as $term ): ?>
              <li class="is-<?php echo $term->slug; ?>"><a href="<?php echo $_selected_year == "all" ? $_base_news_archive_url.$term->slug."/" : $_base_news_archive_url.$term->slug."/year-".$_selected_year."/" ; ?>" class="a-box-link tw-rounded-2 tw-text-3.5 tw-py-1<?php echo $_selected_cate == $term->slug ? " is-current" : "" ?>"><?php echo $term->name; ?></a></li>
              <?php endforeach; ?>
            </ul>
            <?php endif; ?>
          </div>
          <?php if( have_posts() ): ?>
          <div class="l-inner tw-mt-8 md:tw-mt-8 is-pd-x-double">
            <ul class="o-news-index">
              <?php while( have_posts() ): the_post(); ?>
              <?php get_template_part("parts/item_card_top_news"); ?>
              <?php endwhile; ?>
            </ul>
          </div>
          <div class="l-inner tw-mt-10 md:tw-mt-15 is-pd-x-double">
          <?php
            if( function_exists('wp_pagenavi') ){
              wp_pagenavi();
            }
          ?>
          </div>
          <?php else: ?>
          <div class="l-inner tw-mt-10 md:tw-mt-15 is-pd-x-double">
            <p>対象の記事がありません</p>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </section>
    <!-- /section -->
  </main>
  <script>
    const selectbox = document.querySelectorAll('.js-year-select');
    var url = "";
    document.addEventListener('DOMContentLoaded', (event) => {
      selectbox.forEach((selectItem) => {
        console.log(selectItem);
        selectItem.addEventListener('change', onChangeItemSelect);
      });
    });
    function onChangeItemSelect(event) {
      //選択されたoptionのdata-url属性を取得
      const url = event.target.selectedOptions[0].dataset.url;
      console.log(url);
      window.location.href = url.toString();
    }
  </script>
  <?php get_footer(); ?>