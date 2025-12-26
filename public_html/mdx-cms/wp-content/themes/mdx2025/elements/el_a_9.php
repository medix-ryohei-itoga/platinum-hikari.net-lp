<?php
/*
テーブル
el_a_9
*/
$_type = get_sub_field('type') ? get_sub_field('type') : "";
?>
<?php if( $_type == "type_1" ): ?>
        <div class="m-table-separate">
          <table class="m-table-separate_item">
            <?php
              $_thead = get_sub_field('thead') ? get_sub_field('thead') : "";
              if( $_thead  && !empty(array_filter($_thead)) ):
            ?>
            <thead>
              <tr>
                <th class="m-table-separate_head"><?php echo $_thead['text_l'] ?></th>
                <th class="m-table-separate_head"><?php echo $_thead['text_r'] ?></th>
              </tr>
            </thead>
            <?php endif; ?>
            <?php
              $_tbody = get_sub_field('tbody') ? get_sub_field('tbody') : "";
              if( $_tbody  && !empty(array_filter($_tbody)) ):
            ?>
            <tbody>
              <?php while( have_rows('tbody') ): the_row(); ?>
              <tr>
                <th><?php echo get_sub_field('title') ?></th>
                <td>
                  <div class="p-articles_body">
                    <p><?php echo get_sub_field('text') ?></p>
                  </div>
                </td>
              </tr>
              <?php endwhile; ?>
            </tbody>
            <?php endif; ?>
          </table>
        </div>
<?php elseif( $_type == "type_2" ): ?>
        <div class="m-table-definition">
          <table class="m-table-definition_item">
            <?php
              $_tbody = get_sub_field('tbody') ? get_sub_field('tbody') : "";
              if( $_tbody  && !empty(array_filter($_tbody)) ):
            ?>
            <tbody>
              <?php while( have_rows('tbody') ): the_row(); ?>
              <tr>
                <th><?php echo get_sub_field('title') ?></th>
                <td>
                  <div class="p-articles_body">
                    <p><?php echo get_sub_field('text') ?></p>
                  </div>
                </td>
              </tr>
              <?php endwhile; ?>
            </tbody>
            <?php endif; ?>
          </table>
        </div>
<?php endif; ?>
