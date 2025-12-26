<?php
/*
リッチテキスト（ビジュアル）

el_a_12
*/
$_content = get_sub_field('content');
//自動整形、ショートコードの実行
$_content = apply_filters('the_content', $_content);
?>
<div class="p-articles_body">
  <?php echo $_content; ?>
</div>