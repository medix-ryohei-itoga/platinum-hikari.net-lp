<?php
/*
画像+テキスト
el_a_5

type
type0 : 画像単体1カラム
type1_1 : 画像+テキスト横組み（画像サイズ大）
type1_2 : 画像+テキスト横組み（画像サイズ中）
type1_3 : 画像+テキスト横組み（画像サイズ小）
type2_1 : ナンバリング 画像＋テキスト横組み
type2_2 : ナンバリング ３カラム
type3_1 : 画像＋テキスト縦組み（2カラム）
type3_2 : 画像＋テキスト縦組み（3カラム）
type3_3 : 画像＋テキスト縦組み（4カラム）

list
  image
  position
  title
  text
  note
  caption
  button
  url
  target

list_type6
  image
  title
  text
  note
  button_1
  url_1
  target_1
  button_2
  url_2
  target_2

*/
$_type = get_sub_field('type');
?>
<?php if( $_type == "type0" ): //画像単体1カラム ?>
  <?php if( have_rows('list') ): ?>
    <div class="tw-grid tw-grid-cols-1 tw-gap-10 md:tw-gap-15">
    <?php while( have_rows('list') ): the_row(); ?>
      <?php if( $_image_id = get_sub_field('image') ): ?>
            <?php
              $_image = wp_get_attachment_image_src($_image_id, "full");
              $_image_alt = get_post_meta( $_image_id, '_wp_attachment_image_alt', true );
              $_alt = $_image_alt ? $_image_alt : 'イメージ画像';
            ?>
              <div class="p-articles-content_image">
                <div class="p-articles-content_image-inner">
                  <div class="a-image ">
                    <picture>
                      <img src="<?php echo $_image[0]; ?>" class="" width="<?php echo $_image[1]; ?>" height="<?php echo $_image[2]; ?>" alt="<?php echo $_alt; ?>" loading="lazy" decoding="async">
                    </picture>
                  </div>
                  <?php if( $_caption = get_sub_field('caption') ): ?>
                  <p class="tw-text-3 tw-mt-3">
                    <?php echo $_caption; ?>
                  </p>
                  <?php endif; ?>
                </div>
              </div>
      <?php endif; ?>
    <?php endwhile; ?>
    </div>
  <?php endif; ?>
<?php elseif( $_type == "type1_1" ): //画像+テキスト横組み（画像サイズ大） ?>
  <?php if( have_rows('list') ): ?>
    <div class="tw-grid tw-grid-cols-1 tw-gap-10 md:tw-gap-15">
    <?php while( have_rows('list') ): the_row(); ?>
    <?php $_reverse = get_sub_field('reverse') ? "is-reverse" : ""; ?>
              <div class="o-media-column tw-gap-5 md:tw-gap-10 <?php echo $_reverse ?>">
                <?php if( $_image_id = get_sub_field('image') ): ?>
                <?php
                  $_image = wp_get_attachment_image_src($_image_id, "full");
                  $_image_alt = get_post_meta( $_image_id, '_wp_attachment_image_alt', true );
                  $_alt = $_image_alt ? $_image_alt : 'イメージ画像';
                ?>
                <div class="o-media-column_visual md:tw-w-[calc(500/1000*100%)]">
                  <div class="a-image tw-overflow-hidden tw-rounded-[--border-radius-m]">
                    <picture>
                      <img src="<?php echo $_image[0]; ?>" class="tw-w-full" width="<?php echo $_image[1]; ?>" height="<?php echo $_image[2]; ?>" alt="<?php echo $_alt; ?>" loading="lazy" decoding="async">
                    </picture>
                  </div>
                </div>
                <?php endif; ?>
                <div class="o-media-column_content tw-flex-1">
                  <?php if( $_title = get_sub_field('title') ): ?>
                  <h2 class="a-heading tw-mb-5 md:tw-mb-6">
                    <span class="a-heading_text-one  tw-text-6 md:tw-text-6 tw-font-normal tw-leading-relaxed tw-tracking-normal"><?php echo $_title; ?></span>
                  </h2>
                  <?php endif; ?>
                  <?php if( $_text = get_sub_field('text') ): ?>
                  <div class="tw-grid tw-grid-cols-1 tw-gap-4">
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
                    <div class="p-articles-content_button-item tw-flex tw-items-center tw-flex-col tw-flex-wrap tw-gap-5">
                      <a href="<?php echo $_url  ?>" class="a-button is-content-fit is-design-capsule is-type-border" target="<?php echo $_target; ?>">
                        <span class="a-button_inner ">
                          <span class="a-button_text"><?php echo $_text; ?></span>
                        </span>
                      </a>
                    </div>
                    <?php endwhile; ?>
                  </div>
                  <?php endif; ?>
                </div>
              </div>
    <?php endwhile; ?>
    </div>
  <?php endif; ?>
<?php elseif( $_type == "type1_2" ): //画像+テキスト横組み（画像サイズ中） ?>
  <?php if( have_rows('list') ): ?>
    <div class="tw-grid tw-grid-cols-1 tw-gap-10 md:tw-gap-15">
    <?php while( have_rows('list') ): the_row(); ?>
    <?php $_reverse = get_sub_field('reverse') ? "is-reverse" : ""; ?>
              <div class="o-media-column tw-gap-5 md:tw-gap-10 <?php echo $_reverse ?>">
                <?php if( $_image_id = get_sub_field('image') ): ?>
                <?php
                  $_image = wp_get_attachment_image_src($_image_id, "full");
                  $_image_alt = get_post_meta( $_image_id, '_wp_attachment_image_alt', true );
                  $_alt = $_image_alt ? $_image_alt : 'イメージ画像';
                ?>
                <div class="o-media-column_visual md:tw-w-[calc(460/1000*100%)]">
                  <div class="a-image tw-overflow-hidden tw-rounded-[--border-radius-m]">
                    <picture>
                      <img src="<?php echo $_image[0]; ?>" class="tw-w-full" width="<?php echo $_image[1]; ?>" height="<?php echo $_image[2]; ?>" alt="<?php echo $_alt; ?>" loading="lazy" decoding="async">
                    </picture>
                  </div>
                </div>
                <?php endif; ?>
                <div class="o-media-column_content tw-flex-1">
                  <?php if( $_title = get_sub_field('title') ): ?>
                  <h2 class="a-heading tw-mb-5 md:tw-mb-6">
                    <span class="a-heading_text-one  tw-text-6 md:tw-text-6 tw-font-normal tw-leading-relaxed tw-tracking-normal"><?php echo $_title; ?></span>
                  </h2>
                  <?php endif; ?>
                  <?php if( $_text = get_sub_field('text') ): ?>
                  <div class="tw-grid tw-grid-cols-1 tw-gap-4">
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
                    <div class="p-articles-content_button-item tw-flex tw-items-center tw-flex-col tw-flex-wrap tw-gap-5">
                      <a href="<?php echo $_url  ?>" class="a-button is-content-fit is-design-capsule is-type-border" target="<?php echo $_target; ?>">
                        <span class="a-button_inner ">
                          <span class="a-button_text"><?php echo $_text; ?></span>
                        </span>
                      </a>
                    </div>
                    <?php endwhile; ?>
                  </div>
                  <?php endif; ?>
                </div>
              </div>
    <?php endwhile; ?>
    </div>
  <?php endif; ?>
<?php elseif( $_type == "type1_3" ): //画像+テキスト横組み（画像サイズ小） ?>
  <?php if( have_rows('list') ): ?>
    <div class="tw-grid tw-grid-cols-1 tw-gap-10 md:tw-gap-15">
    <?php while( have_rows('list') ): the_row(); ?>
    <?php $_reverse = get_sub_field('reverse') ? "is-reverse" : ""; ?>
              <div class="o-media-column tw-gap-5 md:tw-gap-10 <?php echo $_reverse ?>">
                <?php if( $_image_id = get_sub_field('image') ): ?>
                <?php
                  $_image = wp_get_attachment_image_src($_image_id, "full");
                  $_image_alt = get_post_meta( $_image_id, '_wp_attachment_image_alt', true );
                  $_alt = $_image_alt ? $_image_alt : 'イメージ画像';
                ?>
                <div class="o-media-column_visual md:tw-w-[calc(350/1000*100%)]">
                  <div class="a-image tw-overflow-hidden tw-rounded-[--border-radius-m]">
                    <picture>
                      <img src="<?php echo $_image[0]; ?>" class="tw-w-full" width="<?php echo $_image[1]; ?>" height="<?php echo $_image[2]; ?>" alt="<?php echo $_alt; ?>" loading="lazy" decoding="async">
                    </picture>
                  </div>
                </div>
                <?php endif; ?>
                <div class="o-media-column_content tw-flex-1">
                  <?php if( $_title = get_sub_field('title') ): ?>
                  <h2 class="a-heading tw-mb-5 md:tw-mb-6">
                    <span class="a-heading_text-one  tw-text-6 md:tw-text-6 tw-font-normal tw-leading-relaxed tw-tracking-normal"><?php echo $_title; ?></span>
                  </h2>
                  <?php endif; ?>
                  <?php if( $_text = get_sub_field('text') ): ?>
                  <div class="tw-grid tw-grid-cols-1 tw-gap-4">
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
    <?php endwhile; ?>
    </div>
  <?php endif; ?>

<?php elseif( $_type == "type2_1" ): //ナンバリング 画像＋テキスト横組み ?>
  <?php $_slide_count = 0; ?>
  <?php if( have_rows('list') ): ?>
            <div class="tw-grid tw-grid-cols-1 tw-gap-10">
              <?php while( have_rows('list') ): the_row(); ?>
              <?php $_reverse = get_sub_field('reverse') ? "is-reverse" : ""; ?>
              <?php $_slide_count++; ?>
                <div class="o-media-column tw-gap-6 md:tw-gap-10 is-reverse">
                  <?php if( $_image_id = get_sub_field('image') ): ?>
                  <?php
                    $_image = wp_get_attachment_image_src($_image_id, "full");
                    $_image_alt = get_post_meta( $_image_id, '_wp_attachment_image_alt', true );
                    $_alt = $_image_alt ? $_image_alt : 'イメージ画像';
                  ?>
                  <div class="o-media-column_visual md:tw-w-[calc(350/1000*100%)]">
                    <div class="a-image tw-overflow-hidden tw-rounded-[--border-radius-m]">
                      <picture>
                        <img src="<?php echo $_image[0]; ?>" class="tw-w-full" width="<?php echo $_image[1]; ?>" height="<?php echo $_image[2]; ?>" alt="<?php echo $_alt; ?>" loading="lazy" decoding="async">
                      </picture>
                    </div>
                  </div>
                  <?php endif; ?>
                  <div class="o-media-column_content tw-flex-1">
                    <div class="tw-flex tw-gap-3 tw-items-start">
                      <div class="p-articles-content_point-balloon">
                        <div class="p-articles-content_point-balloon-inner">
                          <p class="is-en"><strong><?php echo str_pad($_slide_count, 2, 0, STR_PAD_LEFT); ?></strong></p>
                        </div>
                      </div>
                      <div class="p-articles-content_point-content">
                        <?php if( $_title = get_sub_field('title') ): ?>
                        <h3 class="a-heading tw-pt-1">
                          <span class="a-heading_text-one  tw-text-4.5 md:tw-text-5 tw-font-bold tw-leading-normal"><?php echo $_title; ?></span>
                        </h3>
                        <?php endif; ?>
                        <?php if( $_text = get_sub_field('text') ): ?>
                        <div class="tw-grid tw-grid-cols-1 tw-gap-4 md:tw-gap-5 tw-mt-3 md:tw-mt-4">
                          <p class="tw-text-4">
                            <?php echo $_text; ?>
                          </p>
                        </div>
                        <?php endif; ?>
                        <?php if( $_note = get_sub_field('note') ): ?>
                        <div class="tw-grid tw-grid-cols-1 tw-gap-2 md:tw-gap-2 tw-mt-3 md:tw-mt-4">
                          <p class="tw-text-3">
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
                </div>
              <?php endwhile; ?>
              </div>
  <?php endif; ?>
<?php elseif( $_type == "type2_2" ): //画像+テキスト　ナンバリングあり（3カラム） ?>
  <?php $_slide_count = 0; ?>
  <?php if( have_rows('list') ): ?>
            <div class="tw-grid tw-grid-cols-1 md:tw-grid-cols-3 tw-gap-6">
              <?php while( have_rows('list') ): the_row(); ?>
              <?php $_slide_count++; ?>
                <div class="o-media-card">
                  <?php if( $_image_id = get_sub_field('image') ): ?>
                  <?php
                    $_image = wp_get_attachment_image_src($_image_id, "full");
                    $_image_alt = get_post_meta( $_image_id, '_wp_attachment_image_alt', true );
                    $_alt = $_image_alt ? $_image_alt : 'イメージ画像';
                  ?>
                  <div class="o-media-card_visual">
                    <div class="a-image tw-overflow-hidden tw-rounded-[--border-radius-m]">
                      <picture>
                        <img src="<?php echo $_image[0]; ?>" class="tw-w-full" width="<?php echo $_image[1]; ?>" height="<?php echo $_image[2]; ?>" alt="<?php echo $_alt; ?>" loading="lazy" decoding="async">
                      </picture>
                    </div>
                  </div>
                  <?php endif; ?>
                  <div class="o-media-card_content">
                  <div class="tw-flex tw-gap-3 tw-items-start">
                      <div class="p-articles-content_point-balloon">
                        <div class="p-articles-content_point-balloon-inner">
                          <p class="is-en"><strong><?php echo str_pad($_slide_count, 2, 0, STR_PAD_LEFT); ?></strong></p>
                        </div>
                      </div>
                      <div class="p-articles-content_point-content">
                        <?php if( $_title = get_sub_field('title') ): ?>
                        <h3 class="a-heading tw-pt-1">
                          <span class="a-heading_text-one  tw-text-4.5 md:tw-text-5 tw-font-bold tw-leading-normal"><?php echo $_title; ?></span>
                        </h3>
                        <?php endif; ?>
                        <?php if( $_text = get_sub_field('text') ): ?>
                        <div class="tw-grid tw-grid-cols-1 tw-gap-4 md:tw-gap-5 tw-mt-3 md:tw-mt-3">
                          <p class="tw-text-4">
                            <?php echo $_text; ?>
                          </p>
                        </div>
                        <?php endif; ?>
                        <?php if( $_note = get_sub_field('note') ): ?>
                        <div class="tw-grid tw-grid-cols-1 tw-gap-2 md:tw-gap-2 tw-mt-2 md:tw-mt-2">
                          <p class="tw-text-3">
                            <?php echo $_note; ?>
                          </p>
                        </div>
                        <?php endif; ?>
                        <?php if( have_rows('buttons') ): ?>
                        <div class="tw-grid tw-grid-cols-1 tw-gap-2 tw-mt-3">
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
                </div>
              <?php endwhile; ?>
            </div>
  <?php endif; ?>

<?php elseif( $_type == "type3_1" ): //画像＋テキスト縦組み（2カラム） ?>
  <?php if( have_rows('list') ): ?>
              <div class="tw-grid tw-grid-cols-1 md:tw-grid-cols-2 tw-gap-10">
    <?php while( have_rows('list') ): the_row(); ?>
                <div class="o-media-card">
                  <?php if( $_image_id = get_sub_field('image') ): ?>
                  <?php
                    $_image = wp_get_attachment_image_src($_image_id, "full");
                    $_image_alt = get_post_meta( $_image_id, '_wp_attachment_image_alt', true );
                    $_alt = $_image_alt ? $_image_alt : 'イメージ画像';
                  ?>
                  <div class="o-media-card_visual">
                    <div class="a-image tw-overflow-hidden tw-rounded-[--border-radius-m]">
                      <picture>
                        <img src="<?php echo $_image[0]; ?>" class="tw-w-full" width="<?php echo $_image[1]; ?>" height="<?php echo $_image[2]; ?>" alt="<?php echo $_alt; ?>" loading="lazy" decoding="async">
                      </picture>
                    </div>
                  </div>
                  <?php endif; ?>
                  <div class="o-media-card_content">
                    <div class="o-media-card_content-inner">
                      <?php if( $_title = get_sub_field('title') ): ?>
                      <h3 class="a-heading ">
                        <span class="a-heading_text-one  tw-text-5 tw-font-bold tw-leading-snug"><?php echo $_title; ?></span>
                      </h3>
                      <?php endif; ?>
                      <?php if( $_text = get_sub_field('text') ): ?>
                      <div class="tw-grid tw-grid-cols-1 tw-gap-4 md:tw-gap-5">
                        <p class="a-text tw-text-4">
                          <?php echo $_text; ?>
                        </p>
                      </div>
                      <?php endif; ?>
                      <?php if( $_note = get_sub_field('note') ): ?>
                      <div class="tw-grid tw-grid-cols-1 tw-gap-2 md:tw-gap-2 tw-mt-[-0.25rem]">
                        <p class="tw-text-3">
                          <?php echo $_note; ?>
                        </p>
                      </div>
                      <?php endif; ?>
                      <?php if( have_rows('buttons') ): ?>
                      <div class="tw-flex tw-gap-2 tw-flex-wrap tw-justify-end tw-mt-3">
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
    <?php endwhile; ?>
              </div>
  <?php endif; ?>
<?php elseif( $_type == "type3_2" ): //画像＋テキスト縦組み（3カラム） ?>
  <?php if( have_rows('list') ): ?>
            <ul class="tw-grid tw-grid-cols-1 md:tw-grid-cols-3 tw-gap-8">
              <?php while( have_rows('list') ): the_row(); ?>
                  <li class="tw-min-w-0">
                    <div class="o-media-card">
                      <?php if( $_image_id = get_sub_field('image') ): ?>
                      <?php
                        $_image = wp_get_attachment_image_src($_image_id, "full");
                        $_image_alt = get_post_meta( $_image_id, '_wp_attachment_image_alt', true );
                        $_alt = $_image_alt ? $_image_alt : 'イメージ画像';
                      ?>
                      <div class="o-media-card_visual">
                        <div class="a-image tw-overflow-hidden tw-rounded-[--border-radius-m]">
                          <picture>
                            <img src="<?php echo $_image[0]; ?>" class="tw-w-full" width="<?php echo $_image[1]; ?>" height="<?php echo $_image[2]; ?>" alt="<?php echo $_alt; ?>" loading="lazy" decoding="async">
                          </picture>
                        </div>
                      </div>
                      <?php endif; ?>
                      <div class="o-media-card_content">
                        <div class="o-media-card_content-inner">
                          <?php if( $_title = get_sub_field('title') ): ?>
                          <h4 class="a-heading ">
                            <span class="a-heading_text-one  tw-text-4 tw-font-bold tw-leading-snug"><?php echo $_title; ?></span>
                          </h4>
                          <?php endif; ?>
                          <?php if( $_text = get_sub_field('text') ): ?>
                          <div class="tw-grid tw-grid-cols-1 tw-gap-4 md:tw-gap-5">
                            <p class="a-text tw-text-4 tw-text-justify">
                              <?php echo $_text; ?>
                            </p>
                          </div>
                          <?php endif; ?>
                          <?php if( $_note = get_sub_field('note') ): ?>
                          <div class="tw-grid tw-grid-cols-1 tw-gap-2 md:tw-gap-2 tw-mt-[-0.25rem]">
                            <p class="tw-text-3">
                              <?php echo $_note; ?>
                            </p>
                          </div>
                          <?php endif; ?>
                          <?php if( have_rows('buttons') ): ?>
                          <div class="tw-flex tw-gap-2 tw-flex-wrap tw-justify-end tw-mt-1">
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
                  </li>
            <?php endwhile; ?>
                </ul>
  <?php endif; ?>
<?php elseif( $_type == "type3_3" ): //画像＋テキスト縦組み（4カラム） ?>
  <?php $_slide_count = 0; ?>
  <?php if( have_rows('list') ): ?>
          <ul class="tw-grid tw-grid-cols-1 md:tw-grid-cols-4 tw-gap-8">
            <?php while( have_rows('list') ): the_row(); ?>
              <li class="tw-min-w-0">
                <div class="o-media-card">
                  <?php if( $_image_id = get_sub_field('image') ): ?>
                  <?php
                    $_image = wp_get_attachment_image_src($_image_id, "full");
                    $_image_alt = get_post_meta( $_image_id, '_wp_attachment_image_alt', true );
                    $_alt = $_image_alt ? $_image_alt : 'イメージ画像';
                  ?>
                  <div class="o-media-card_visual">
                    <div class="a-image tw-overflow-hidden tw-rounded-[--border-radius-m]">
                      <picture>
                        <img src="<?php echo $_image[0]; ?>" class="tw-w-full" width="<?php echo $_image[1]; ?>" height="<?php echo $_image[2]; ?>" alt="<?php echo $_alt; ?>" loading="lazy" decoding="async">
                      </picture>
                    </div>
                  </div>
                  <?php endif; ?>
                  <div class="o-media-card_content">
                    <div class="o-media-card_content-inner">
                      <?php if( $_title = get_sub_field('title') ): ?>
                      <h4 class="a-heading ">
                        <span class="a-heading_text-one  tw-text-4 tw-font-bold tw-leading-snug"><?php echo $_title; ?></span>
                      </h4>
                      <?php endif; ?>
                      <?php if( $_text = get_sub_field('text') ): ?>
                      <div class="tw-grid tw-grid-cols-1 tw-gap-4 md:tw-gap-5">
                        <p class="a-text tw-text-3.5 tw-text-justify">
                          <?php echo $_text; ?>
                        </p>
                      </div>
                      <?php endif; ?>
                      <?php if( $_note = get_sub_field('note') ): ?>
                      <div class="tw-grid tw-grid-cols-1 tw-gap-2 md:tw-gap-2 tw-mt-[-0.25rem]">
                        <p class="tw-text-3">
                          <?php echo $_note; ?>
                        </p>
                      </div>
                      <?php endif; ?>
                      <?php if( have_rows('buttons') ): ?>
                      <div class="tw-flex tw-gap-2 tw-flex-wrap tw-justify-end tw-mt-1">
                        <?php while( have_rows('buttons') ): the_row(); ?>
                        <?php
                          $_text = get_sub_field('button') ? get_sub_field('button') : "";
                          $_url = get_sub_field('url') ? get_sub_field('url') : "";
                          $_target = get_sub_field('target') ? "_blank" : "_self";
                        ?>
                        <div class="p-articles-content_button-item">
                          <p class="a-text">
                            <a href="<?php echo $_url  ?>" class="a-button is-design-none is-type-text tw-text-3.5" target="<?php echo $_target; ?>">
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
              </li>
            <?php endwhile; ?>
          </ul>
  <?php endif; ?>

<?php endif; ?>