<?php
$data = array(
  "id" =>"index",
  "title" => "TOP",
  "description" => "説明文",
  "keywords" => "キーワード",
  "url" => "/",
  "url" => "/",
  "ogp_image" => "",
  "styles" => array("/assets/css/top/index.css"),
  "breadcrumb" => array(
    array("url" => "/", "name" => "HOME"),
  ),
);
?>
<?php get_header(); ?>
  <main class="l-main">
    <section class="l-section p-top-hero">
      <div class="l-wrap">
        <div class="l-content is-w-full">
          <div class="l-inner">
            <div class="p-hero">
              <section class="splide js-hero-slide" aria-label="メインビジュアルカルーセル">
                <div class="splide__track">
                  <ul class="splide__list">
                    <li class="splide__slide">
                      <div class="p-hero_slide is-slide01">
                        <div class="p-hero_bg">
                          <div class="a-image p-hero_bg_image is-fit">
                            <picture>
                              <source media="(min-width: 751px)" type="image/webp" srcset="/assets/img/top/hero_fig01.webp" width="1490" height="560">
                              <source media="(max-width: 750px)" type="image/webp" srcset="/assets/img/top/hero_fig01_sp.webp" width="" height="">
                              <source media="(min-width: 751px)" type="image/png" srcset="/assets/img/top/hero_fig01.png" width="1490" height="560">
                              <source media="(max-width: 750px)" type="image/png" srcset="/assets/img/top/hero_fig01_sp.png" width="" height="">
                              <img src="/assets/img/top/hero_fig01.png" class="" width="1720" height="560" alt="イメージ"  decoding="async">
                            </picture>
                          </div>
                        </div>
                        <div class="p-hero_content">
                          <div class="p-hero_content-inner">
                            <h2 class="p-hero_heading"><span>ダミーテキスト</span><br><span>ダミーテキスト<strong class="a-text-gradient">ダミーテキスト</strong></span><br><span>ダミーテキスト</span></h2>
                          </div>
                        </div>
                      </div>
                    </li>
                  </ul>
                </div>
              </section>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- /section -->
    <?php
    $args = array(
      'post_type' => 'news',
      'posts_per_page' => 5,
      'orderby' => 'date',
      'order' => 'DESC',
    );
    $the_query = new WP_Query($args);
    if( $the_query->have_posts() ):
    ?>
    <section class="l-section p-top-news">
      <div class="l-wrap">
        <div class="l-content is-w-1200 is-pd-x-double">
          <div class="l-separate is-top-news">
            <div class="l-separete_left">
              <div class="l-inner">
                <h2 class="a-heading ">
                  <span class="a-heading_text-one  tw-text-6 md:tw-text-6 tw-font-medium tw-text-left">ニュース</span>
                </h2>
              </div>
            </div>
            <div class="l-separete_right">
              <div class="l-inner">
                <ul class="o-news-index">
                  <?php while( $the_query->have_posts() ): $the_query->the_post(); ?>
                  <li>
                    <a href="<?php the_permalink(); ?>" class="o-news-index_link" aria-label="News"></a>
                    <div class="o-news-index_head">
                      <div class="o-news-index_head-date"><?php the_time('Y.m.d'); ?></div>
                      <?php
                      $_taxonomy = 'news_category';
                      $_news_category = get_the_terms($post->ID, $_taxonomy);
                      if( $_news_category ): ?>
                      <div class="o-news-index_head-category">
                        <a href="<?php echo get_term_link($_news_category[0]); ?>"><?php echo $_news_category[0]->name; ?></a>
                      </div>
                      <?php endif; ?>
                    </div>
                    <div class="o-news-index_content">
                      <p class="o-news-index_headline">
                        <span class="anime-text-line-reverse"><?php the_title(); ?></span>
                      </p>
                    </div>
                  </li>
                  <?php endwhile; ?>
                </ul>
              </div>
            </div>
          </div>
          <div class="l-inner tw-mt-10 md:tw-mt-15 is-pd-x-double">
            <div class="tw-flex tw-justify-center tw-gap-3">
              <a href="/news/" class="a-button is-content-fit is-design-capsule is-type-solid is-shadow tw-font-bold">
                <span class="a-button_inner ">
                  <span class="a-button_text">一覧を見る</span>
                </span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- /section -->
    <?php endif; wp_reset_postdata(); ?>
    <section class="l-section p-top-company">
      <div class="l-wrap">
        <div class="l-content is-w-1200">
          <div class="l-inner is-pd-x-double">
            <div class="p-grid">
              <div class="p-grid_1">
                <h2 class="a-heading ">
                  <span class="a-heading_text-one  tw-text-6 md:tw-text-6 tw-font-medium tw-text-left">企業情報</span>
                </h2>
                <div class="tw-grid tw-grid-cols-1 tw-gap-4 md:tw-gap-5 tw-mt-5 md:tw-mt-6">
                  <p class="tw-text-4 tw-leading-loose">
                    ダミーサービス専門店として、国内最大規模の店舗数を誇るダミーコーポレーション。日本で培ったサポートを成長著しいアジア各地域でも積極的に店舗展開し、高い評価をいただいております。
                  </p>
                </div>
              </div>
              <div class="p-grid_2">
                <div class="tw-grid tw-grid-cols-1 md:tw-grid-cols-3 tw-gap-5">
                  <a href="/company/message/" class="o-relation_link anime-scale">
                    <div class="a-image tw-overflow-hidden tw-rounded-[--border-radius-m]">
                      <picture>
                        <source media="(min-width: 751px)" type="image/webp" srcset="/assets/img/top/company_fig01.webp" width="250" height="166">
                        <source media="(max-width: 750px)" type="image/webp" srcset="/assets/img/top/company_fig01_sp.webp" width="" height="">
                        <source media="(min-width: 751px)" type="image/png" srcset="/assets/img/top/company_fig01.png" width="250" height="166">
                        <source media="(max-width: 750px)" type="image/png" srcset="/assets/img/top/company_fig01_sp.png" width="" height="">
                        <img src="/assets/img/top/company_fig01.png" class="tw-w-full" width="250" height="166" alt="" loading="lazy" decoding="async">
                      </picture>
                    </div>
                    <p class="o-relation_text tw-px-3">
                      <span class="tw-text-4">トップメッセージ</span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z"></path>
                        <rect width="14" height="14" style="fill:none;"></rect>
                      </svg>
                    </p>
                  </a>
                  <a href="/company/philosophy/" class="o-relation_link anime-scale">
                    <div class="a-image tw-overflow-hidden tw-rounded-[--border-radius-m]">
                      <picture>
                        <source media="(min-width: 751px)" type="image/webp" srcset="/assets/img/top/company_fig02.webp" width="250" height="166">
                        <source media="(max-width: 750px)" type="image/webp" srcset="/assets/img/top/company_fig02_sp.webp" width="" height="">
                        <source media="(min-width: 751px)" type="image/png" srcset="/assets/img/top/company_fig02.png" width="250" height="166">
                        <source media="(max-width: 750px)" type="image/png" srcset="/assets/img/top/company_fig02_sp.png" width="" height="">
                        <img src="/assets/img/top/company_fig02.png" class="tw-w-full" width="250" height="166" alt="" loading="lazy" decoding="async">
                      </picture>
                    </div>
                    <p class="o-relation_text tw-px-3">
                      <span class="tw-text-4">企業理念・行動指針</span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z"></path>
                        <rect width="14" height="14" style="fill:none;"></rect>
                      </svg>
                    </p>
                  </a>
                  <a href="/company/outline/" class="o-relation_link anime-scale">
                    <div class="a-image tw-overflow-hidden tw-rounded-[--border-radius-m]">
                      <picture>
                        <source media="(min-width: 751px)" type="image/webp" srcset="/assets/img/top/company_fig03.webp" width="250" height="166">
                        <source media="(max-width: 750px)" type="image/webp" srcset="/assets/img/top/company_fig03_sp.webp" width="" height="">
                        <source media="(min-width: 751px)" type="image/png" srcset="/assets/img/top/company_fig03.png" width="250" height="166">
                        <source media="(max-width: 750px)" type="image/png" srcset="/assets/img/top/company_fig03_sp.png" width="" height="">
                        <img src="/assets/img/top/company_fig03.png" class="tw-w-full" width="250" height="166" alt="" loading="lazy" decoding="async">
                      </picture>
                    </div>
                    <p class="o-relation_text tw-px-3">
                      <span class="tw-text-4">会社概要</span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z"></path>
                        <rect width="14" height="14" style="fill:none;"></rect>
                      </svg>
                    </p>
                  </a>
                  <a href="/company/group/" class="o-relation_link anime-scale">
                    <div class="a-image tw-overflow-hidden tw-rounded-[--border-radius-m]">
                      <picture>
                        <source media="(min-width: 751px)" type="image/webp" srcset="/assets/img/top/company_fig04.webp" width="250" height="166">
                        <source media="(max-width: 750px)" type="image/webp" srcset="/assets/img/top/company_fig04_sp.webp" width="" height="">
                        <source media="(min-width: 751px)" type="image/png" srcset="/assets/img/top/company_fig04.png" width="250" height="166">
                        <source media="(max-width: 750px)" type="image/png" srcset="/assets/img/top/company_fig04_sp.png" width="" height="">
                        <img src="/assets/img/top/company_fig04.png" class="tw-w-full" width="250" height="166" alt="" loading="lazy" decoding="async">
                      </picture>
                    </div>
                    <p class="o-relation_text tw-px-3">
                      <span class="tw-text-4">グループ会社</span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z"></path>
                        <rect width="14" height="14" style="fill:none;"></rect>
                      </svg>
                    </p>
                  </a>
                  <a href="/company/executives/" class="o-relation_link anime-scale">
                    <div class="a-image tw-overflow-hidden tw-rounded-[--border-radius-m]">
                      <picture>
                        <source media="(min-width: 751px)" type="image/webp" srcset="/assets/img/top/company_fig05.webp" width="250" height="166">
                        <source media="(max-width: 750px)" type="image/webp" srcset="/assets/img/top/company_fig05_sp.webp" width="" height="">
                        <source media="(min-width: 751px)" type="image/png" srcset="/assets/img/top/company_fig05.png" width="250" height="166">
                        <source media="(max-width: 750px)" type="image/png" srcset="/assets/img/top/company_fig05_sp.png" width="" height="">
                        <img src="/assets/img/top/company_fig05.png" class="tw-w-full" width="250" height="166" alt="" loading="lazy" decoding="async">
                      </picture>
                    </div>
                    <p class="o-relation_text tw-px-3">
                      <span class="tw-text-4">役員体制</span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z"></path>
                        <rect width="14" height="14" style="fill:none;"></rect>
                      </svg>
                    </p>
                  </a>
                  <a href="/company/history/" class="o-relation_link anime-scale">
                    <div class="a-image tw-overflow-hidden tw-rounded-[--border-radius-m]">
                      <picture>
                        <source media="(min-width: 751px)" type="image/webp" srcset="/assets/img/top/company_fig06.webp" width="250" height="166">
                        <source media="(max-width: 750px)" type="image/webp" srcset="/assets/img/top/company_fig06_sp.webp" width="" height="">
                        <source media="(min-width: 751px)" type="image/png" srcset="/assets/img/top/company_fig06.png" width="250" height="166">
                        <source media="(max-width: 750px)" type="image/png" srcset="/assets/img/top/company_fig06_sp.png" width="" height="">
                        <img src="/assets/img/top/company_fig06.png" class="tw-w-full" width="250" height="166" alt="" loading="lazy" decoding="async">
                      </picture>
                    </div>
                    <p class="o-relation_text tw-px-3">
                      <span class="tw-text-4">沿革</span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z"></path>
                        <rect width="14" height="14" style="fill:none;"></rect>
                      </svg>
                    </p>
                  </a>
                </div>
              </div>
              <div class="p-grid_3">
                <div class="tw-flex tw-justify-center md:tw-justify-start tw-gap-3">
                  <a href="/company/" class="a-button is-content-fit is-design-capsule is-type-solid is-shadow tw-font-bold">
                    <span class="a-button_inner ">
                      <span class="a-button_text">企業情報を見る</span>
                    </span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- /section -->
    <section class="l-section p-top-business">
      <div class="l-wrap">
        <div class="l-content is-w-1200">
          <div class="l-inner is-pd-x-double">
            <div class="p-grid">
              <div class="p-grid_1">
                <h2 class="a-heading ">
                  <span class="a-heading_text-one  tw-text-6 md:tw-text-6 tw-font-medium tw-text-left">事業紹介</span>
                </h2>
                <div class="tw-grid tw-grid-cols-1 tw-gap-4 md:tw-gap-5 tw-mt-5 md:tw-mt-6">
                  <p class="tw-text-4 tw-leading-loose">
                    最高の顧客体験を提供したい。私たちは、ダミーサービスという「商品」を販売することにとどまらず、お客様の「ご要望」に寄り添い、一生の記念として「かたち」にすることを事業の柱としております。
                  </p>
                </div>
              </div>
              <div class="p-grid_2">
                <div class="tw-grid tw-grid-cols-1 md:tw-grid-cols-3 tw-gap-5">
                  <a href="/business/brand/" class="o-relation_link anime-scale">
                    <div class="a-image tw-overflow-hidden tw-rounded-[--border-radius-m]">
                      <picture>
                        <source media="(min-width: 751px)" type="image/webp" srcset="/assets/img/top/business_fig01.webp" width="250" height="166">
                        <source media="(max-width: 750px)" type="image/webp" srcset="/assets/img/top/business_fig01_sp.webp" width="" height="">
                        <source media="(min-width: 751px)" type="image/png" srcset="/assets/img/top/business_fig01.png" width="250" height="166">
                        <source media="(max-width: 750px)" type="image/png" srcset="/assets/img/top/business_fig01_sp.png" width="" height="">
                        <img src="/assets/img/top/business_fig01.png" class="tw-w-full" width="250" height="166" alt="" loading="lazy" decoding="async">
                      </picture>
                    </div>
                    <p class="o-relation_text tw-px-3">
                      <span class="tw-text-4">ブランド紹介</span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z"></path>
                        <rect width="14" height="14" style="fill:none;"></rect>
                      </svg>
                    </p>
                  </a>
                  <a href="/business/features/" class="o-relation_link anime-scale">
                    <div class="a-image tw-overflow-hidden tw-rounded-[--border-radius-m]">
                      <picture>
                        <source media="(min-width: 751px)" type="image/webp" srcset="/assets/img/top/business_fig02.webp" width="250" height="166">
                        <source media="(max-width: 750px)" type="image/webp" srcset="/assets/img/top/business_fig02_sp.webp" width="" height="">
                        <source media="(min-width: 751px)" type="image/png" srcset="/assets/img/top/business_fig02.png" width="250" height="166">
                        <source media="(max-width: 750px)" type="image/png" srcset="/assets/img/top/business_fig02_sp.png" width="" height="">
                        <img src="/assets/img/top/business_fig02.png" class="tw-w-full" width="250" height="166" alt="" loading="lazy" decoding="async">
                      </picture>
                    </div>
                    <p class="o-relation_text tw-px-3">
                      <span class="tw-text-4">事業の特長</span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z"></path>
                        <rect width="14" height="14" style="fill:none;"></rect>
                      </svg>
                    </p>
                  </a>
                  <a href="/business/global/" class="o-relation_link anime-scale">
                    <div class="a-image tw-overflow-hidden tw-rounded-[--border-radius-m]">
                      <picture>
                        <source media="(min-width: 751px)" type="image/webp" srcset="/assets/img/top/business_fig03.webp" width="250" height="166">
                        <source media="(max-width: 750px)" type="image/webp" srcset="/assets/img/top/business_fig03_sp.webp" width="" height="">
                        <source media="(min-width: 751px)" type="image/png" srcset="/assets/img/top/business_fig03.png" width="250" height="166">
                        <source media="(max-width: 750px)" type="image/png" srcset="/assets/img/top/business_fig03_sp.png" width="" height="">
                        <img src="/assets/img/top/business_fig03.png" class="tw-w-full" width="250" height="166" alt="" loading="lazy" decoding="async">
                      </picture>
                    </div>
                    <p class="o-relation_text tw-px-3">
                      <span class="tw-text-4">海外事業について</span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z"></path>
                        <rect width="14" height="14" style="fill:none;"></rect>
                      </svg>
                    </p>
                  </a>
                  <a href="/business/resource/" class="o-relation_link anime-scale">
                    <div class="a-image tw-overflow-hidden tw-rounded-[--border-radius-m]">
                      <picture>
                        <source media="(min-width: 751px)" type="image/webp" srcset="/assets/img/top/business_fig04.webp" width="250" height="166">
                        <source media="(max-width: 750px)" type="image/webp" srcset="/assets/img/top/business_fig04_sp.webp" width="" height="">
                        <source media="(min-width: 751px)" type="image/png" srcset="/assets/img/top/business_fig04.png" width="250" height="166">
                        <source media="(max-width: 750px)" type="image/png" srcset="/assets/img/top/business_fig04_sp.png" width="" height="">
                        <img src="/assets/img/top/business_fig04.png" class="tw-w-full" width="250" height="166" alt="" loading="lazy" decoding="async">
                      </picture>
                    </div>
                    <p class="o-relation_text tw-px-3">
                      <span class="tw-text-4">人財力について</span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z"></path>
                        <rect width="14" height="14" style="fill:none;"></rect>
                      </svg>
                    </p>
                  </a>
                </div>
              </div>
              <div class="p-grid_3">
                <div class="tw-flex tw-justify-center md:tw-justify-start tw-gap-3">
                  <a href="/business/" class="a-button is-content-fit is-design-capsule is-type-solid is-shadow tw-font-bold">
                    <span class="a-button_inner ">
                      <span class="a-button_text">事業紹介を見る</span>
                    </span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- /section -->
    <section class="l-section p-top-sustainability">
      <div class="l-wrap">
        <div class="l-content is-w-1200">
          <div class="l-inner is-pd-x-double">
            <h2 class="a-heading ">
              <span class="a-heading_text-one  tw-text-6 md:tw-text-6 tw-font-medium tw-text-left">サステナビリティ</span>
            </h2>
            <div class="tw-grid tw-grid-cols-1 tw-gap-4 md:tw-gap-5 tw-mt-5 md:tw-mt-6">
              <p class="tw-text-4 tw-leading-loose">
                持続可能な社会の実現に向けて環境・社会・ガバナンスの3つの観点から、さまざまな取り組みを行っています。
              </p>
            </div>
          </div>
          <div class="l-inner tw-mt-10 md:tw-mt-10 is-pd-x-double">
            <div class="tw-grid tw-grid-cols-1 md:tw-grid-cols-3 tw-gap-5">
              <a href="/sustainability/materiality/" class="p-media-card-bg anime-scale">
                <div class="p-media-card-bg_visual">
                  <div class="a-image tw-overflow-hidden tw-rounded-[--border-radius-m]">
                    <picture>
                      <source media="(min-width: 751px)" type="image/webp" srcset="/assets/img/top/sustainability_fig01.webp" width="350" height="224">
                      <source media="(max-width: 750px)" type="image/webp" srcset="/assets/img/top/sustainability_fig01_sp.webp" width="" height="">
                      <source media="(min-width: 751px)" type="image/png" srcset="/assets/img/top/sustainability_fig01.png" width="350" height="224">
                      <source media="(max-width: 750px)" type="image/png" srcset="/assets/img/top/sustainability_fig01_sp.png" width="" height="">
                      <img src="/assets/img/top/sustainability_fig01.png" class="tw-w-full" width="350" height="224" alt="" loading="lazy" decoding="async">
                    </picture>
                  </div>
                </div>
                <div class="p-media-card-bg_content">
                  <h3 class="a-heading ">
                    <span class="a-heading_text-one  tw-text-5 tw-text-[--color-primary] tw-font-medium tw-text-left">マテリアリティ</span>
                  </h3>
                  <div class="tw-grid tw-grid-cols-1 tw-gap-4 md:tw-gap-5 tw-mt-3">
                    <p class="tw-text-4 tw-leading-normal">
                      5つのマテリアリティ（重点課題）を特定し、持続可能な社会に貢献します。
                    </p>
                  </div>
                </div>
              </a>
              <a href="/sustainability/#esg" class="p-media-card-bg anime-scale">
                <div class="p-media-card-bg_visual">
                  <div class="a-image tw-overflow-hidden tw-rounded-[--border-radius-m]">
                    <picture>
                      <source media="(min-width: 751px)" type="image/webp" srcset="/assets/img/top/sustainability_fig02.webp" width="350" height="224">
                      <source media="(max-width: 750px)" type="image/webp" srcset="/assets/img/top/sustainability_fig02_sp.webp" width="" height="">
                      <source media="(min-width: 751px)" type="image/png" srcset="/assets/img/top/sustainability_fig02.png" width="350" height="224">
                      <source media="(max-width: 750px)" type="image/png" srcset="/assets/img/top/sustainability_fig02_sp.png" width="" height="">
                      <img src="/assets/img/top/sustainability_fig02.png" class="tw-w-full" width="350" height="224" alt="" loading="lazy" decoding="async">
                    </picture>
                  </div>
                </div>
                <div class="p-media-card-bg_content">
                  <h3 class="a-heading ">
                    <span class="a-heading_text-one  tw-text-5 tw-text-[--color-primary] tw-font-medium tw-text-left">ESGへの取り組み</span>
                  </h3>
                  <div class="tw-grid tw-grid-cols-1 tw-gap-4 md:tw-gap-5 tw-mt-3">
                    <p class="tw-text-4 tw-leading-normal">
                      環境・社会・ガバナンスの観点で、持続可能な社会の実現に向けて取り組んでいます。
                    </p>
                  </div>
                </div>
              </a>
              <a href="/sustainability/project/" class="p-media-card-bg anime-scale">
                <div class="p-media-card-bg_visual">
                  <div class="a-image tw-overflow-hidden tw-rounded-[--border-radius-m]">
                    <picture>
                      <source media="(min-width: 751px)" type="image/webp" srcset="/assets/img/top/sustainability_fig03.webp" width="350" height="224">
                      <source media="(max-width: 750px)" type="image/webp" srcset="/assets/img/top/sustainability_fig03_sp.webp" width="" height="">
                      <source media="(min-width: 751px)" type="image/png" srcset="/assets/img/top/sustainability_fig03.png" width="350" height="224">
                      <source media="(max-width: 750px)" type="image/png" srcset="/assets/img/top/sustainability_fig03_sp.png" width="" height="">
                      <img src="/assets/img/top/sustainability_fig03.png" class="tw-w-full" width="350" height="224" alt="" loading="lazy" decoding="async">
                    </picture>
                  </div>
                </div>
                <div class="p-media-card-bg_content">
                  <h3 class="a-heading ">
                    <span class="a-heading_text-one  tw-text-5 tw-text-[--color-primary] tw-font-medium tw-text-left">ダミープロジェクト</span>
                  </h3>
                  <div class="tw-grid tw-grid-cols-1 tw-gap-4 md:tw-gap-5 tw-mt-3">
                    <p class="tw-text-4 tw-leading-normal">
                      CSR活動を通して、一人でも多くの方々の夢を叶え、幸せを形にします。
                    </p>
                  </div>
                </div>
              </a>
            </div>
          </div>
          <div class="l-inner tw-mt-10 md:tw-mt-15 is-pd-x-double">
            <div class="tw-flex tw-justify-center tw-gap-3">
              <a href="/sustainability/" class="a-button is-content-fit is-design-capsule is-type-solid is-shadow tw-font-bold">
                <span class="a-button_inner ">
                  <span class="a-button_text">サステナビリティを見る</span>
                </span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- /section -->
  </main>
<?php get_footer(); ?>