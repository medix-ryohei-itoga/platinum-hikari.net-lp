<?php
/*
ポイント
el_a_14
*/
$_title = get_sub_field('title') ? get_sub_field('title') : "";
$_type = get_sub_field('type') ? get_sub_field('type') : "";
$_content = get_sub_field('content') ? get_sub_field('content') : "";
//自動整形、ショートコードの実行
$_content = apply_filters('the_content', $_content);

?>
<?php if( $_type == "type_1" ): ?>
  <div class="tw-bg-[--color-bg] tw-rounded-2 tw-px-6 tw-py-8 md:tw-p-10">
    <div class="o-media-column tw-gap-5 md:tw-gap-8">
      <?php if( $_image_id = get_sub_field('image_1') ): ?>
      <?php
        $_image = wp_get_attachment_image_src($_image_id, "full");
        $_image_alt = get_post_meta( $_image_id, '_wp_attachment_image_alt', true );
        $_alt = $_image_alt ? $_image_alt : 'イメージ画像';
      ?>
      <div class="o-media-column_visual md:tw-w-[calc(325/1000*100%)]">
        <div class="a-image tw-overflow-hidden tw-rounded-[--border-radius-m]">
          <picture>
            <img src="<?php echo $_image[0]; ?>" class="tw-w-full" width="<?php echo $_image[1]; ?>" height="<?php echo $_image[2]; ?>" alt="<?php echo $_alt; ?>" loading="lazy" decoding="async">
          </picture>
        </div>
      </div>
      <?php endif; ?>
      <div class="o-media-column_content tw-flex-1">
        <?php if( $_title = get_sub_field('title') ): ?>
        <h2 class="a-heading ">
          <span class="a-heading_text-one  tw-text-5 md:tw-text-5 tw-text-[--color-primary] tw-font-bold tw-leading-relaxed tw-tracking-normal"><?php echo $_title; ?></span>
        </h2>
        <?php endif; ?>
        <?php if( $_text = get_sub_field('text') ): ?>
        <div class="tw-grid tw-grid-cols-1 tw-gap-4 tw-mt-4">
          <p class="a-text tw-text-4">
            <?php echo $_text; ?>
          </p>
        </div>
        <?php endif; ?>
        <?php if( $_note = get_sub_field('note') ): ?>
        <div class="tw-grid tw-grid-cols-1 tw-gap-4 tw-mt-2 md:tw-mt-3">
          <p class="a-text tw-text-3">
            <?php echo $_note; ?>
          </p>
        </div>
        <?php endif; ?>
        <?php if( have_rows('buttons') ): ?>
        <div class="tw-grid tw-grid-cols-1 tw-gap-3 tw-mt-7">
          <?php while( have_rows('buttons') ): the_row(); ?>
          <?php
            $_text = get_sub_field('button') ? get_sub_field('button') : "";
            $_url = get_sub_field('url') ? get_sub_field('url') : "";
            $_target = get_sub_field('target') ? "_blank" : "_self";
          ?>
          <div class="p-articles-content_button-item">
            <p class="a-text">
              <a href="<?php echo $_url  ?>" class="a-button is-design-none is-type-text" target="<?php echo $_target; ?>">
                <span class="a-button_inner">
                  <span class="a-button_text anime-text-line"><?php echo $_text; ?></span>
                  <?php if( $_target == "_self" ): ?>
                  <svg xmlns="http://www.w3.org/2000/svg" width="18" height="19" viewBox="0 0 18 19" fill="none"><path d="M17.9984 9.97217C17.9984 5.00391 13.9687 0.974609 8.99768 0.974609C4.02783 0.974609 -0.00195312 5.00391 -0.00195312 9.97217C-0.00195312 14.9448 4.02783 18.9731 8.99768 18.9731C13.9687 18.9731 17.9984 14.9448 17.9984 9.97217ZM6.89734 14.2886C6.60394 13.9937 6.60394 13.5146 6.89734 13.2212L10.1396 9.9834L6.89734 6.73877C6.62604 6.42236 6.66345 5.94531 6.97968 5.67627C7.26208 5.43359 7.68018 5.43359 7.96259 5.67627L11.7413 9.45264C12.0348 9.75049 12.0348 10.2227 11.7413 10.5161L7.96259 14.2998C7.66608 14.5845 7.18958 14.5825 6.89734 14.2886Z"></path></svg>
                  <?php endif; ?>
                </span>
              </a>
            </p>
          </div>
          <?php endwhile; ?>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
<?php elseif( $_type == "type_2" ): ?>
  <div class="tw-bg-[--color-bg] tw-rounded-2 tw-px-6 tw-py-8 md:tw-p-10">
    <?php if( $_title ): ?>
    <h3 class="a-heading">
      <span class="a-heading_text-one  tw-text-5 md:tw-text-5 tw-text-[--color-primary] tw-font-bold leading-loose md:tw-leading-normal tw-tracking-normal"><?php echo $_title; ?></span>
    </h3>
    <?php endif; ?>
    <div class="tw-grid tw-grid-cols-1 md:tw-grid-cols-2 tw-gap-5.5 tw-mt-5 md:tw-mt-6">
      <?php if( $_image_id = get_sub_field('image_1') ): ?>
      <?php
        $_image = wp_get_attachment_image_src($_image_id, "full");
        $_image_alt = get_post_meta( $_image_id, '_wp_attachment_image_alt', true );
        $_alt = $_image_alt ? $_image_alt : 'イメージ画像';
      ?>
      <div class="a-image tw-overflow-hidden tw-rounded-[--border-radius-m] is-aspect-3-2">
        <picture>
          <img src="<?php echo $_image[0]; ?>" class="tw-w-full" width="<?php echo $_image[1]; ?>" height="<?php echo $_image[2]; ?>" alt="<?php echo $_alt; ?>" loading="lazy" decoding="async">
        </picture>
      </div>
      <?php endif; ?>
      <?php if( $_image_id = get_sub_field('image_2') ): ?>
      <?php
        $_image = wp_get_attachment_image_src($_image_id, "full");
        $_image_alt = get_post_meta( $_image_id, '_wp_attachment_image_alt', true );
        $_alt = $_image_alt ? $_image_alt : 'イメージ画像';
      ?>
      <div class="a-image tw-overflow-hidden tw-rounded-[--border-radius-m] is-aspect-3-2">
        <picture>
          <img src="<?php echo $_image[0]; ?>" class="tw-w-full" width="<?php echo $_image[1]; ?>" height="<?php echo $_image[2]; ?>" alt="<?php echo $_alt; ?>" loading="lazy" decoding="async">
        </picture>
      </div>
      <?php endif; ?>
    </div>
    <?php if( $_content ): ?>
    <div class="tw-mt-4 md:tw-mt-5">
      <div class="p-articles_body">
        <?php echo $_content; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
<?php endif; ?>
