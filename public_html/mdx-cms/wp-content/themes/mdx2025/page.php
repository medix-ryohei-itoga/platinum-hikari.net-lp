<?php
global $data;
$_slug = $post->post_name;
$_title = get_the_title();
$_url   = get_permalink();
$_url = str_replace(get_home_url(), "", $_url);

$_breadcrumb = array(
  array("url" => "/", "name" => "HOME")
);
//記事に親ページがある場合
if($post->post_parent){
  $parent = get_post($post->post_parent);
  $_p_url   = get_permalink($post->post_parent);
  $_p_url = str_replace(get_home_url(), "", $_p_url);
  $_breadcrumb[] = array("url" => $_p_url, "name" => $parent->post_title);
}
$_breadcrumb[] = array("url" => $_url, "name" => $_title);

$data = array(
  "id" => $_slug,
  "title" => $_title,
  "description" => $_title."をご紹介します。",
  "keywords" => $_title,
  "url" => $_url,
  "ogp_image" => "",
  "styles" => array("/assets/css/articles/index.css"),
  "breadcrumb" => $_breadcrumb,
);
get_header();
?>
<?php if (have_posts()) : ?>
<?php while (have_posts()) : the_post(); ?>
  <?php if( get_field('use_element') ): ?>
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
                      <span class="a-heading_text-one  tw-text-6.5 md:tw-text-6.5 tw-font-bold tw-text-left tw-tracking-widest"><?php echo $_title ?></span>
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
        <div class="l-content is-w-1000">
          <div class="l-inner is-pd-x-double">
            <?php get_template_part( 'elements/elements' , null , array('name'=>'elements_element') ); ?>
          </div>
        </div>
      </div>
    </section>
    <!-- /section -->

    <?php if (is_page('company') || is_parent_slug() === 'company'): ?>
    <section class="l-section is-border-t-1000 tw-pt-18 md:tw-pt-20 tw-mt-20 md:tw-mt-25">
      <div class="l-wrap">
        <div class="l-content is-w-1000">
          <div class="l-inner is-pd-x-double">
            <h2 class="a-heading tw-text-center">
              <span class="a-heading_text-one tw-text-5 tw-font-bold">
                企業情報をもっと知る
              </span>
            </h2>
          </div>
          <div class="l-inner tw-mt-6 md:tw-mt-9 is-pd-x-double">
            <div class="o-relation">
              <ul class="tw-grid tw-grid-cols-1 md:tw-grid-cols-4 tw-gap-5 md:tw-gap-8">
                <li>
                  <a href="/company/" class="o-relation_link anime-scale">
                    <div class="a-image tw-overflow-hidden tw-rounded-[var(--border-radius-m)] is-shadow is-aspect-relation">
                      <img src="/assets/img/common/relation_company_fig01.png" class="" width="235" height="100" alt="イメージ" loading="lazy" decoding="async">
                    </div>
                    <p class="o-relation_text tw-px-2">
                      <span class="tw-text-4">企業情報TOP</span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z"></path>
                        <rect width="14" height="14" style="fill:none;"></rect>
                      </svg>
                    </p>
                  </a>
                </li>
                <li>
                  <a href="/company/message/" class="o-relation_link anime-scale">
                    <div class="a-image tw-overflow-hidden tw-rounded-[var(--border-radius-m)] is-shadow is-aspect-relation">
                      <img src="/assets/img/common/relation_company_fig02.png" class="" width="235" height="100" alt="イメージ" loading="lazy" decoding="async">
                    </div>
                    <p class="o-relation_text tw-px-2">
                      <span class="tw-text-4">トップメッセージ</span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z"></path>
                        <rect width="14" height="14" style="fill:none;"></rect>
                      </svg>
                    </p>
                  </a>
                </li>
                <li>
                  <a href="/company/philosophy/" class="o-relation_link anime-scale">
                    <div class="a-image tw-overflow-hidden tw-rounded-[var(--border-radius-m)] is-shadow is-aspect-relation">
                      <img src="/assets/img/common/relation_company_fig03.png" class="" width="235" height="100" alt="イメージ" loading="lazy" decoding="async">
                    </div>
                    <p class="o-relation_text tw-px-2">
                      <span class="tw-text-4">企業理念</span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z"></path>
                        <rect width="14" height="14" style="fill:none;"></rect>
                      </svg>
                    </p>
                  </a>
                </li>
                <li>
                  <a href="/company/outline/" class="o-relation_link anime-scale">
                    <div class="a-image tw-overflow-hidden tw-rounded-[var(--border-radius-m)] is-shadow is-aspect-relation">
                      <img src="/assets/img/common/relation_company_fig04.png" class="" width="235" height="100" alt="イメージ" loading="lazy" decoding="async">
                    </div>
                    <p class="o-relation_text tw-px-2">
                      <span class="tw-text-4">会社概要</span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z"></path>
                        <rect width="14" height="14" style="fill:none;"></rect>
                      </svg>
                    </p>
                  </a>
                </li>
                <li>
                  <a href="/company/group/" class="o-relation_link anime-scale">
                    <div class="a-image tw-overflow-hidden tw-rounded-[var(--border-radius-m)] is-shadow is-aspect-relation">
                      <img src="/assets/img/common/relation_company_fig05.png" class="" width="235" height="100" alt="イメージ" loading="lazy" decoding="async">
                    </div>
                    <p class="o-relation_text tw-px-2">
                      <span class="tw-text-4">グループ会社</span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z"></path>
                        <rect width="14" height="14" style="fill:none;"></rect>
                      </svg>
                    </p>
                  </a>
                </li>
                <li>
                  <a href="/company/executives/" class="o-relation_link anime-scale">
                    <div class="a-image tw-overflow-hidden tw-rounded-[var(--border-radius-m)] is-shadow is-aspect-relation">
                      <img src="/assets/img/common/relation_company_fig06.png" class="" width="235" height="100" alt="イメージ" loading="lazy" decoding="async">
                    </div>
                    <p class="o-relation_text tw-px-2">
                      <span class="tw-text-4">役員体制</span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z"></path>
                        <rect width="14" height="14" style="fill:none;"></rect>
                      </svg>
                    </p>
                  </a>
                </li>
                <li>
                  <a href="/company/history/" class="o-relation_link anime-scale">
                    <div class="a-image tw-overflow-hidden tw-rounded-[var(--border-radius-m)] is-shadow is-aspect-relation">
                      <img src="/assets/img/common/relation_company_fig07.png" class="" width="235" height="100" alt="イメージ" loading="lazy" decoding="async">
                    </div>
                    <p class="o-relation_text tw-px-2">
                      <span class="tw-text-4">沿革</span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z"></path>
                        <rect width="14" height="14" style="fill:none;"></rect>
                      </svg>
                    </p>
                  </a>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- /section -->
    <?php elseif (is_page('sustainability') || is_parent_slug() === 'sustainability'): ?>
    <section class="l-section is-border-t-1000 tw-pt-18 md:tw-pt-20 tw-mt-20 md:tw-mt-25">
      <div class="l-wrap">
        <div class="l-content is-w-1000">
          <div class="l-inner is-pd-x-double">
            <h2 class="a-heading tw-text-center">
              <span class="a-heading_text-one tw-text-5 tw-font-bold">
                サステナビリティをもっと知る
              </span>
            </h2>
          </div>
          <div class="l-inner tw-mt-6 md:tw-mt-9 is-pd-x-double">
            <div class="o-relation">
              <ul class="tw-grid tw-grid-cols-1 md:tw-grid-cols-4 tw-gap-5 md:tw-gap-8">
                <li>
                  <a href="/sustainability/" class="o-relation_link anime-scale">
                    <div class="a-image tw-overflow-hidden tw-rounded-[var(--border-radius-m)] is-shadow is-aspect-relation">
                      <img src="/assets/img/common/relation_sustainability_fig01.png" class="" width="235" height="100" alt="イメージ" loading="lazy" decoding="async">
                    </div>
                    <p class="o-relation_text tw-px-2">
                      <span class="tw-text-4">サステナビリティTOP</span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z"></path>
                        <rect width="14" height="14" style="fill:none;"></rect>
                      </svg>
                    </p>
                  </a>
                </li>
                <li>
                  <a href="/sustainability/policy/" class="o-relation_link anime-scale">
                    <div class="a-image tw-overflow-hidden tw-rounded-[var(--border-radius-m)] is-shadow is-aspect-relation">
                      <img src="/assets/img/common/relation_sustainability_fig02.png" class="" width="235" height="100" alt="イメージ" loading="lazy" decoding="async">
                    </div>
                    <p class="o-relation_text tw-px-2">
                      <span class="tw-text-4">トップメッセージ</span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z"></path>
                        <rect width="14" height="14" style="fill:none;"></rect>
                      </svg>
                    </p>
                  </a>
                </li>
                <li>
                  <a href="/sustainability/policy/#su-policy" class="o-relation_link anime-scale">
                    <div class="a-image tw-overflow-hidden tw-rounded-[var(--border-radius-m)] is-shadow is-aspect-relation">
                      <img src="/assets/img/common/relation_sustainability_fig03.png" class="" width="235" height="100" alt="イメージ" loading="lazy" decoding="async">
                    </div>
                    <p class="o-relation_text tw-px-2">
                      <span class="tw-text-4">サステナビリティ方針</span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z"></path>
                        <rect width="14" height="14" style="fill:none;"></rect>
                      </svg>
                    </p>
                  </a>
                </li>
                <li>
                  <a href="/sustainability/materiality/" class="o-relation_link anime-scale">
                    <div class="a-image tw-overflow-hidden tw-rounded-[var(--border-radius-m)] is-shadow is-aspect-relation">
                      <img src="/assets/img/common/relation_sustainability_fig04.png" class="" width="235" height="100" alt="イメージ" loading="lazy" decoding="async">
                    </div>
                    <p class="o-relation_text tw-px-2">
                      <span class="tw-text-4">マテリアリティ</span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z"></path>
                        <rect width="14" height="14" style="fill:none;"></rect>
                      </svg>
                    </p>
                  </a>
                </li>
                <li>
                  <a href="/sustainability/environment/" class="o-relation_link anime-scale">
                    <div class="a-image tw-overflow-hidden tw-rounded-[var(--border-radius-m)] is-shadow is-aspect-relation">
                      <img src="/assets/img/common/relation_sustainability_fig05.png" class="" width="235" height="100" alt="イメージ" loading="lazy" decoding="async">
                    </div>
                    <p class="o-relation_text tw-px-2">
                      <span class="tw-text-4">環境</span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z"></path>
                        <rect width="14" height="14" style="fill:none;"></rect>
                      </svg>
                    </p>
                  </a>
                </li>
                <li>
                  <a href="/sustainability/social/" class="o-relation_link anime-scale">
                    <div class="a-image tw-overflow-hidden tw-rounded-[var(--border-radius-m)] is-shadow is-aspect-relation">
                      <img src="/assets/img/common/relation_sustainability_fig06.png" class="" width="235" height="100" alt="イメージ" loading="lazy" decoding="async">
                    </div>
                    <p class="o-relation_text tw-px-2">
                      <span class="tw-text-4">社会</span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z"></path>
                        <rect width="14" height="14" style="fill:none;"></rect>
                      </svg>
                    </p>
                  </a>
                </li>
                <li>
                  <a href="/sustainability/governance/" class="o-relation_link anime-scale">
                    <div class="a-image tw-overflow-hidden tw-rounded-[var(--border-radius-m)] is-shadow is-aspect-relation">
                      <img src="/assets/img/common/relation_sustainability_fig07.png" class="" width="235" height="100" alt="イメージ" loading="lazy" decoding="async">
                    </div>
                    <p class="o-relation_text tw-px-2">
                      <span class="tw-text-4">ガバナンス</span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z"></path>
                        <rect width="14" height="14" style="fill:none;"></rect>
                      </svg>
                    </p>
                  </a>
                </li>
                <li>
                  <a href="/sustainability/project/" class="o-relation_link anime-scale">
                    <div class="a-image tw-overflow-hidden tw-rounded-[var(--border-radius-m)] is-shadow is-aspect-relation">
                      <img src="/assets/img/common/relation_sustainability_fig08.png" class="" width="235" height="100" alt="イメージ" loading="lazy" decoding="async">
                    </div>
                    <p class="o-relation_text tw-px-2">
                      <span class="tw-text-4">〇〇〇〇 PROJECT</span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z"></path>
                        <rect width="14" height="14" style="fill:none;"></rect>
                      </svg>
                    </p>
                  </a>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- /section -->
    <?php elseif (is_page('business') || is_parent_slug() === 'business'): ?>
    <section class="l-section is-border-t-1000 tw-pt-18 md:tw-pt-20 tw-mt-20 md:tw-mt-25">
      <div class="l-wrap">
        <div class="l-content is-w-1000">
          <div class="l-inner is-pd-x-double">
            <h2 class="a-heading tw-text-center">
              <span class="a-heading_text-one tw-text-5 tw-font-bold">
                事業紹介をもっと知る
              </span>
            </h2>
          </div>
          <div class="l-inner tw-mt-6 md:tw-mt-9 is-pd-x-double">
            <div class="o-relation">
              <ul class="tw-grid tw-grid-cols-1 md:tw-grid-cols-4 tw-gap-5 md:tw-gap-8">
                <li>
                  <a href="/business/" class="o-relation_link anime-scale">
                    <div class="a-image tw-overflow-hidden tw-rounded-[var(--border-radius-m)] is-shadow is-aspect-relation">
                      <img src="/assets/img/common/relation_business_fig01.png" class="" width="235" height="100" alt="イメージ" loading="lazy" decoding="async">
                    </div>
                    <p class="o-relation_text tw-px-2">
                      <span class="tw-text-4">事業紹介TOP</span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z"></path>
                        <rect width="14" height="14" style="fill:none;"></rect>
                      </svg>
                    </p>
                  </a>
                </li>
                <li>
                  <a href="/business/brand/" class="o-relation_link anime-scale">
                    <div class="a-image tw-overflow-hidden tw-rounded-[var(--border-radius-m)] is-shadow is-aspect-relation">
                      <img src="/assets/img/common/relation_business_fig02.png" class="" width="235" height="100" alt="イメージ" loading="lazy" decoding="async">
                    </div>
                    <p class="o-relation_text tw-px-2">
                      <span class="tw-text-4">ブランド紹介</span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z"></path>
                        <rect width="14" height="14" style="fill:none;"></rect>
                      </svg>
                    </p>
                  </a>
                </li>
                <li>
                  <a href="/business/features/" class="o-relation_link anime-scale">
                    <div class="a-image tw-overflow-hidden tw-rounded-[var(--border-radius-m)] is-shadow is-aspect-relation">
                      <img src="/assets/img/common/relation_business_fig03.png" class="" width="235" height="100" alt="イメージ" loading="lazy" decoding="async">
                    </div>
                    <p class="o-relation_text tw-px-2">
                      <span class="tw-text-4">事業の特長</span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z"></path>
                        <rect width="14" height="14" style="fill:none;"></rect>
                      </svg>
                    </p>
                  </a>
                </li>
                <li>
                  <a href="/business/global/" class="o-relation_link anime-scale">
                    <div class="a-image tw-overflow-hidden tw-rounded-[var(--border-radius-m)] is-shadow is-aspect-relation">
                      <img src="/assets/img/common/relation_business_fig04.png" class="" width="235" height="100" alt="イメージ" loading="lazy" decoding="async">
                    </div>
                    <p class="o-relation_text tw-px-2">
                      <span class="tw-text-4">海外事業について</span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z"></path>
                        <rect width="14" height="14" style="fill:none;"></rect>
                      </svg>
                    </p>
                  </a>
                </li>
                <li>
                  <a href="/business/resource/" class="o-relation_link anime-scale">
                    <div class="a-image tw-overflow-hidden tw-rounded-[var(--border-radius-m)] is-shadow is-aspect-relation">
                      <img src="/assets/img/common/relation_business_fig05.png" class="" width="235" height="100" alt="イメージ" loading="lazy" decoding="async">
                    </div>
                    <p class="o-relation_text tw-px-2">
                      <span class="tw-text-4">人財力について</span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z"></path>
                        <rect width="14" height="14" style="fill:none;"></rect>
                      </svg>
                    </p>
                  </a>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- /section -->
    <?php endif; ?>
  </main>
  <?php else: ?>
    <?php if( get_field('content') ): ?>
      <?php echo get_field('content'); ?>
    <?php endif; ?>
  <?php endif; ?>
<?php endwhile; ?>
<?php endif; ?>
<?php get_footer(); ?>