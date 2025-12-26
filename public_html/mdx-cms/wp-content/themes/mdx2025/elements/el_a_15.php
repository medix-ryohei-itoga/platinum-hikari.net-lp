<?php
/*
背景切り替え
el_a_15
*/
?>
<?php if( $_type = get_sub_field('layout') ): ?>
  <?php if( $_type == "type1" ): //背景切り替え開始 ?>
  <div class="p-articles-content_bg">
    <div class="p-articles-content_bg-inner">
  <?php elseif( $_type == "type2" ): //背景切り替え終了 ?>
    </div>
  </div>
  <?php endif; ?>
<?php endif; ?>