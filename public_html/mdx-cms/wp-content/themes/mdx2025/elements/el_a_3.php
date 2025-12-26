<?php
/*
ボタン
el_a_3

design
type1 : ボタン（大）
type2 : ボタン（ボーダー）
type3 : テキストボタン

position
left : 左
center : 中央
right : 右

text
url
target

*/
$_text = get_sub_field('text') ? get_sub_field('text') : "";

$_text_class = "";
$_type = get_sub_field('design') ? get_sub_field('design') : "";
if( $_type == "type2" ){
  $_text_class = "tw-text-3 md:tw-text-3";
}else{
  $_text_class = "tw-text-4 md:tw-text-4";
}

$_pos_class= "";
$_position = get_sub_field('position') ? get_sub_field('position') : "";
if($_position == "center"){
  $_pos_class = "tw-text-center";
}elseif($_position == "right"){
  $_pos_class = "tw-text-right";
}else{
  $_pos_class = "tw-text-left";
}

$_url = get_sub_field('url') ? get_sub_field('url') : "";
$_target = get_sub_field('target') ? "_blank" : "_self";

?>

<?php if( $_type == "type1" ): // ボタン（大） ?>
              <div class="p-articles-content_button tw-flex tw-items-center tw-flex-col tw-flex-wrap tw-gap-5">
                <a href="<?php echo $_url  ?>" class="a-button is-content-fit is-design-capsule is-type-solid tw-font-bold" target="<?php echo $_target; ?>">
                  <span class="a-button_inner ">
                    <span class="a-button_text"><?php echo $_text; ?></span>
                  </span>
                </a>
              </div>
<?php endif; ?>

<?php if( $_type == "type2" ): // ボタン（ボーダー） ?>
              <div class="p-articles-content_button tw-flex tw-items-center tw-flex-col tw-flex-wrap tw-gap-5">
                <a href="<?php echo $_url  ?>" class="a-button is-content-fit is-design-capsule is-type-border tw-font-bold" target="<?php echo $_target; ?>">
                  <span class="a-button_inner ">
                    <span class="a-button_text"><?php echo $_text; ?></span>
                  </span>
                </a>
              </div>
<?php endif; ?>

<?php if( $_type == "type3" ): //テキストボタン ?>
            <p class="p-articles-content_button">
              <a href="<?php echo $_url  ?>" class="a-button is-design-none is-type-text" target="<?php echo $_target; ?>">
                <span class="a-button_inner">
                  <span class="a-button_text anime-text-line"><?php echo $_text; ?></span>
                  <?php if( $_target == "_self" ): ?>
                  <svg xmlns="http://www.w3.org/2000/svg" width="18" height="19" viewBox="0 0 18 19" fill="none"><path d="M17.9984 9.97217C17.9984 5.00391 13.9687 0.974609 8.99768 0.974609C4.02783 0.974609 -0.00195312 5.00391 -0.00195312 9.97217C-0.00195312 14.9448 4.02783 18.9731 8.99768 18.9731C13.9687 18.9731 17.9984 14.9448 17.9984 9.97217ZM6.89734 14.2886C6.60394 13.9937 6.60394 13.5146 6.89734 13.2212L10.1396 9.9834L6.89734 6.73877C6.62604 6.42236 6.66345 5.94531 6.97968 5.67627C7.26208 5.43359 7.68018 5.43359 7.96259 5.67627L11.7413 9.45264C12.0348 9.75049 12.0348 10.2227 11.7413 10.5161L7.96259 14.2998C7.66608 14.5845 7.18958 14.5825 6.89734 14.2886Z"></path></svg>
                  <?php endif; ?>
                  <?php if( $_target == "_blank" ): ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M2.7925 15.6905C1.4225 15.6905 0.3125 14.5805 0.3125 13.2105V4.12055C0.3125 2.75055 1.4225 1.64055 2.7925 1.64055H7.7525C8.2125 1.66055 8.5625 2.04055 8.5525 2.49055C8.5425 2.93055 8.1925 3.27055 7.7525 3.29055H2.7925C2.3325 3.29055 1.9625 3.66055 1.9625 4.12055V13.2105C1.9625 13.6705 2.3325 14.0405 2.7925 14.0405H11.8925C12.3525 14.0405 12.7225 13.6705 12.7225 13.2105V8.25055C12.7425 7.79055 13.1225 7.44055 13.5825 7.45055C14.0125 7.46055 14.3625 7.81055 14.3825 8.25055V13.2105C14.3825 14.5805 13.2725 15.6905 11.9025 15.6905H2.7925ZM6.6625 9.34055C6.3425 9.02055 6.3425 8.49055 6.6625 8.17055L12.8825 1.96055H9.9125C9.4525 1.98055 9.0725 1.62055 9.0625 1.16055C9.0425 0.700547 9.4025 0.320547 9.8625 0.310547C9.8825 0.310547 9.9025 0.310547 9.9225 0.310547H14.9025C15.2825 0.310547 15.6125 0.590547 15.6925 0.960547V0.980547V1.00055V1.02055C15.6925 1.02055 15.7025 1.12055 15.6925 1.16055V6.09055C15.6725 6.55055 15.2925 6.90055 14.8325 6.89055C14.4025 6.88055 14.0525 6.53055 14.0325 6.09055V3.13055L7.8225 9.34055C7.5025 9.66055 6.9825 9.66055 6.6525 9.34055H6.6625Z"/></svg>
                  <?php endif; ?>
                </span>
              </a>
            </p>
<?php endif; ?>
