<?php
/*
リッチテキスト（HTML）
el_a_12
*/
$_content = get_sub_field('content',false);
//自動整形、ショートコードの実行
$_content = do_shortcode($_content);
?>
<div class="p-articles_code">
  <?php echo $_content; ?>
</div>