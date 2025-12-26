<?php
$_element_name = isset($args["name"]) && $args["name"] ? $args["name"] : "element";
?>
<?php if(have_rows($_element_name)): ?>
  <div class="p-articles-content">
  <?php while(have_rows($_element_name)): the_row(); ?>
  <?php
  $_type = get_row_layout();
  get_template_part( "elements/".$_type );
  ?>
  <?php endwhile; ?>
  </div>
<?php endif; ?>