<?php
/*
バナーリンク

el_a_7
*/
$_cols = get_sub_field('column');
$_text_style = "";
if( $_cols == "type_1" ){
  $_cols = "tw-grid-cols-1 md:tw-grid-cols-2 tw-gap-5 md:tw-gap-10";
  $_text_style = "tw-text-4 md:tw-text-5";
}elseif( $_cols == "type_2" ){
  $_cols = "tw-grid-cols-1 md:tw-grid-cols-3 tw-gap-5 md:tw-gap-8";
  $_text_style = "tw-text-4 md:tw-text-5";
}elseif( $_cols == "type_3" ){
  $_cols = "tw-grid-cols-1 md:tw-grid-cols-4 tw-gap-5 md:tw-gap-5";
  $_text_style = "tw-text-4 md:tw-text-4";
}
?>
<?php if( have_rows("list") ): ?>
            <div class="o-relation">
              <ul class="tw-grid <?php echo $_cols; ?>">
                <?php while( have_rows("list") ): the_row(); ?>
                <?php
                  $_text = get_sub_field('text') ? get_sub_field('text') : "";
                  $_url = get_sub_field('url') ? get_sub_field('url') : "";
                  $_target = get_sub_field('target') ? "_blank" : "_self";
                ?>
                <li>
                  <a href="<?php echo $_url ?>" class="o-relation_link anime-scale" target="<?php echo $_target ?>">
                    <?php if( $_image_id = get_sub_field('image') ): ?>
                    <?php
                      $_image = wp_get_attachment_image_src($_image_id, "full");
                      $_image_alt = get_post_meta( $_image_id, '_wp_attachment_image_alt', true );
                      $_alt = $_image_alt ? $_image_alt : 'イメージ画像';
                    ?>
                    <div class="a-image tw-overflow-hidden tw-rounded-[var(--border-radius-m)] is-aspect-16-9">
                      <picture>
                        <img src="<?php echo $_image[0]; ?>" class="tw-w-full" width="<?php echo $_image[1]; ?>" height="<?php echo $_image[2]; ?>" alt="<?php echo $_alt; ?>" loading="lazy" decoding="async">
                      </picture>
                    </div>
                    <?php endif; ?>
                    <p class="o-relation_text tw-px-3">
                      <span class="<?php echo $_text_style ?>"><?php echo $_text; ?></span>
                      <?php if( $_target == "_blank" ): ?>
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z" />
                        <rect width="14" height="14" style="fill:none;" />
                      </svg>
                      <?php else: ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14">
                        <path d="M3.33,12.7c-.39-.32-.45-.9-.12-1.29,.04-.04,.08-.08,.12-.12l4.91-4.31L3.33,2.66c-.36-.36-.37-.94-.01-1.3,.04-.04,.09-.08,.14-.12,.44-.32,1.04-.32,1.49,0l5.72,5.03c.39,.32,.45,.9,.12,1.29-.04,.04-.08,.09-.12,.12l-5.72,5.04c-.47,.38-1.15,.38-1.61-.02Z" />
                        <rect width="14" height="14" style="fill:none;" />
                      </svg>
                      <?php endif; ?>
                    </p>
                  </a>
                </li>
                <?php endwhile; ?>
              </ul>
            </div>
<?php endif; ?>

