<?php
/*
ボタン複数
el_a_3a

design
type1 : ボタン（CV大）
type2 : ボタン（大）
type3 : ボタン（CV小）
type4 : テキストボタン（サイト内）
type5 : テキストボタン（外部）

position
left : 左
center : 中央
right : 右

catch
text
url
target

*/

$_text_class = "";
$_type = get_sub_field('design') ? get_sub_field('design') : "";
if( $_type == "type2" ){
  $_text_class = "tw-text-3 md:tw-text-3";
}else{
  $_text_class = "tw-text-4 md:tw-text-4";
}

?>

<?php if( have_rows("buttons") ): ?>
<div class="p-articles-content_button tw-flex tw-items-center tw-justify-center tw-flex-col md:tw-flex-row tw-flex-wrap tw-gap-5">

<?php 
  while( have_rows("buttons") ): the_row();
    $_text = get_sub_field('text') ? get_sub_field('text') : "";
    $_catch = get_sub_field('catch') ? get_sub_field('catch') : "";
    $_url = get_sub_field('url') ? get_sub_field('url') : "";
    $_target = get_sub_field('target') ? "_blank" : "_self";
?>

<?php if( $_type == "type1" ): // ボタン（大） ?>
                  <div class="p-articles-content_button-item tw-flex tw-items-center tw-flex-col tw-flex-wrap tw-gap-5">
                    <a href="<?php echo $_url  ?>" class="a-button is-content-fit is-design-capsule is-type-solid tw-font-bold" target="<?php echo $_target; ?>">
                      <span class="a-button_inner ">
                        <span class="a-button_text"><?php echo $_text; ?></span>
                      </span>
                    </a>
                  </div>
<?php endif; ?>

<?php if( $_type == "type2" ): // ボタン（ボーダー） ?>
              <div class="p-articles-content_button-item tw-flex tw-items-center tw-flex-col tw-flex-wrap tw-gap-5">
                <a href="<?php echo $_url  ?>" class="a-button is-content-fit is-design-capsule is-type-border tw-font-bold" target="<?php echo $_target; ?>">
                  <span class="a-button_inner ">
                    <span class="a-button_text"><?php echo $_text; ?></span>
                  </span>
                </a>
              </div>
<?php endif; ?>

<?php if( $_type == "type3" ): //テキストボタン ?>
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
<?php endif; ?>

<?php endwhile; ?>
</div>
<?php endif; ?> 
