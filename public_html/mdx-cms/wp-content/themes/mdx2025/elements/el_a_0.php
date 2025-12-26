<?php
/*
余白
el_a_0
*/
?>
<?php if( $_type = get_sub_field('design') ): ?>
  <?php if( $_type == "type1" ): //マージン（小） ?>
    <div class="p-articles-content_space-s"></div>
  <?php elseif( $_type == "type2" ): //マージン（中） ?>
    <div class="p-articles-content_space-m"></div>
  <?php elseif( $_type == "type3" ): //マージン（大） ?>
    <div class="p-articles-content_space-l"></div>
  <?php elseif( $_type == "type4" ): //マージン（極小） ?>
    <div class="p-articles-content_space-ss"></div>
  <?php endif; ?>
<?php endif; ?>