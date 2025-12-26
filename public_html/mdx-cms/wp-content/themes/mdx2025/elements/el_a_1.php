<?php
/*
見出し
el_a_1
*/
$_id = get_sub_field('anchor') ? get_sub_field('anchor') : "";
// $_alignを設定
$_align = get_sub_field('align') ? get_sub_field('align') : "";
if( $_align == "type_1" ){
  $_align = "tw-text-left";
  if( get_sub_field('size') == "type_h2_1" ){
    $_align = "tw-text-left tw-font-normal";
  }
}elseif( $_align == "type_2" ){
  $_align = "tw-text-center";
  if( get_sub_field('size') == "type_h2_1" ){
    $_align = "tw-text-center tw-font-bold";
  }
}elseif( $_align == "type_3" ){
  $_align = "tw-text-right";
}
?>
<?php if( $_text = get_sub_field('text') ): ?>
  <?php
    $_text = nl2br($_text);
  ?>
  <?php if( $_type = get_sub_field('size') ): ?>
    <?php if( $_type == "type_h2_1" ): //H2 大見出し ?>
      <h2 id="<?php echo $_id; ?>" class="a-heading tw-text-6 md:tw-text-6 tw-leading-normal <?php echo $_align ?>"><span><?php echo $_text; ?></span></h2>
    <?php elseif( $_type == "type_h3_1" ): //H3 中見出し ?>
      <h3 id="<?php echo $_id; ?>" class="tw-text-5 md:tw-text-5 tw-font-bold <?php echo $_align ?>"><?php echo $_text; ?></h3>
    <?php elseif( $_type == "type_h4_1" ): //H4 小見出し ?>
      <h4 id="<?php echo $_id; ?>" class="tw-text-4.5 tw-font-bold <?php echo $_align ?>"><?php echo $_text; ?></h4>
    <?php elseif( $_type == "type_h5_1" ): //H5 極小見出し ?>
      <h5 id="<?php echo $_id; ?>" class="tw-text-4 tw-font-bold <?php echo $_align ?>"><?php echo $_text; ?></h5>
    <?php endif; ?>
  <?php endif; ?>
<?php endif; ?>