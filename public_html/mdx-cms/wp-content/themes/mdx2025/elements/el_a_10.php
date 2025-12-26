<?php
/*
カード
el_a_10
*/

$_cols = get_sub_field('column');
if( $_cols == "type_1" ){
  $_cols = "tw-grid-cols-1 md:tw-grid-cols-1";
}elseif( $_cols == "type_2" ){
  $_cols = "tw-grid-cols-1 md:tw-grid-cols-2";
}
?>
<?php if( have_rows('list') ): ?>
              <div class="tw-grid tw-gap-5 md:tw-gap-5 <?php echo $_cols; ?>">
  <?php while( have_rows('list') ): the_row(); ?>
                <div class="tw-bg-[--color-bg] tw-rounded-2 tw-px-6 tw-py-8 md:tw-p-10">
                  <?php if( $_title = get_sub_field('title') ): ?>
                  <h4 class="tw-font-bold tw-text-5 tw-text-[--color-primary]"><?php echo $_title; ?></h4>
                  <?php endif; ?>
                  <?php if( $_text = get_sub_field('text') ): ?>
                  <div class="tw-grid tw-grid-cols-1 tw-gap-4 md:tw-gap-5 tw-mt-4">
                    <p class="a-text tw-text-4 tw-text-justify">
                      <?php echo $_text; ?>
                    </p>
                  </div>
                  <?php endif; ?>
                </div>
  <?php endwhile; ?>
              </div>
<?php endif; ?>