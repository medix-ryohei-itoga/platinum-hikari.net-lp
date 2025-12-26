<?php
/*
テキスト
el_a_2

type
type1 : 本文
type2 : 注釈

position
left : 左
center : 中央
right : 右

text
*/
$_text = get_sub_field('text') ? get_sub_field('text') : "";

$_text_class = "";
$_type = get_sub_field('type') ? get_sub_field('type') : "";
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



?>
<p class="a-text <?php echo $_text_class; ?> <?php echo $_pos_class; ?>"><?php echo $_text; ?></p>