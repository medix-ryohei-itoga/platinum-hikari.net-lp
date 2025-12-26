<?php
/*
リストボックス
el_a_4

type
type_1 : 2カラム（見出し）
type_2 : 3カラム（見出し）

*/
$_title = get_sub_field('title') ? get_sub_field('title') : "";
$_type = get_sub_field('type') ? get_sub_field('type') : "";

?>
<?php if( $_type == "type_1" ): ?>
            <?php if( have_rows("list") ): ?>
                <div class="tw-bg-[--color-bg] tw-rounded-2 tw-px-6 tw-py-8 md:tw-p-10">
                  <?php if( $_title ): ?>
                  <h3 class="a-heading">
                    <span class="a-heading_text-one  tw-text-5 md:tw-text-5 tw-text-[--color-primary] tw-font-bold leading-loose md:tw-leading-normal tw-tracking-normal"><?php echo $_title; ?></span>
                  </h3>
                  <?php endif; ?>
                  <div class="tw-mt-5 md:tw-mt-5">
                    <ul class="o-list-dot tw-grid tw-grid-cols-1 md:tw-grid-cols-2 tw-gap-2 md:tw-gap-x-10 md:tw-gap-y-2">
                      <?php while( have_rows("list") ): the_row(); ?>
                      <?php if( $_text = get_sub_field('text') ): ?>
                      <li>
                        <p class="a-text tw-text-4"><?php echo $_text; ?></p>
                      </li>
                      <?php endif; ?>
                      <?php endwhile; ?>
                    </ul>
                  </div>
                </div>
            <?php endif; ?>
<?php elseif( $_type == "type_2" ): ?>
            <?php if( have_rows("list") ): ?>
                <div class="tw-bg-[--color-bg] tw-rounded-2 tw-px-6 tw-py-8 md:tw-p-10">
                  <?php if( $_title ): ?>
                  <h3 class="a-heading">
                    <span class="a-heading_text-one  tw-text-5 md:tw-text-5 tw-text-[--color-primary] tw-font-bold leading-loose md:tw-leading-normal tw-tracking-normal"><?php echo $_title; ?></span>
                  </h3>
                  <?php endif; ?>
                  <div class="tw-mt-5 md:tw-mt-5">
                    <ul class="o-list-dot tw-grid tw-grid-cols-1 md:tw-grid-cols-3 tw-gap-2 md:tw-gap-2">
                      <?php while( have_rows("list") ): the_row(); ?>
                      <?php if( $_text = get_sub_field('text') ): ?>
                      <li>
                        <p class="a-text tw-text-4"><?php echo $_text; ?></p>
                      </li>
                      <?php endif; ?>
                      <?php endwhile; ?>
                    </ul>
                  </div>
                </div>
            <?php endif; ?>
<?php endif; ?>