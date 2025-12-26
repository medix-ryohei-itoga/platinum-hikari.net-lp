<?php
/*
CTA固定
el_a_11
*/
$_cta = get_sub_field('cta');
?>
<?php if( $_cta ): ?>
<div class="o-common-middle-cta">
  <div class="o-common-middle-cta_inner">
    <div class="o-common-middle-cta_text">
      <h2 class="a-heading tw-text-center md:tw-text-left">
        <span class="a-heading_text-one  tw-text-7.5 md:tw-text-7 tw-font-bold tw-leading-snug">お問い合わせ・<br class="sp-only">無料相談はこちら</span>
      </h2>
      <div class="tw-grid tw-grid-cols-1 tw-gap-4 md:tw-gap-5 tw-mt-3">
        <p class="a-text tw-text-4">
          お気軽にお問い合わせください。
        </p>
      </div>
    </div>
    <div class="o-common-middle-cta_button">
      <a href="/contact/" class="a-button is-design-capsule is-type-cv-gradation01 tw-font-bold is-right-arrow" target="_blank">
        <span class="a-button_inner ">
          <span class="a-button_text ">お問い合わせ</span><svg class="arrow" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
            <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z"></path>
            <rect width="14" height="14" style="fill:none;"></rect>
          </svg>
        </span>
      </a>
    </div>
  </div>
  <div class="o-common-middle-cta_bg">
    <div class="a-image is-fit">
      <picture>
        <source media="(min-width: 751px)" type="image/webp" srcset="/assets/img/common/middle_cv_bg.webp" width="1000" height="188">
        <source media="(max-width: 750px)" type="image/webp" srcset="/assets/img/common/middle_cv_bg_sp.webp" width="" height="">
        <source media="(min-width: 751px)" type="image/png" srcset="/assets/img/common/middle_cv_bg.png" width="1000" height="188">
        <source media="(max-width: 750px)" type="image/png" srcset="/assets/img/common/middle_cv_bg_sp.png" width="" height="">
        <img src="/assets/img/common/middle_cv_bg.png" class="" width="1000" height="188" alt="" loading="lazy" decoding="async">
      </picture>
    </div>
  </div>
</div>
<?php endif; ?>