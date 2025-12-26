  <div class="o-sort_overlay">
    <div class="o-sort_overlay-bg js-sort-close"></div>
    <div class="o-sort_overlay-inner">
      <div class="o-sort_overlay-close js-sort-close">
        <div class="a-image">
          <img src="/assets/img/common/icon/icon_close.svg" width="32" height="32" alt="close" loading="lazy">
        </div>
      </div>
      <div class="o-sort_overlay-list"></div>
    </div>
  </div>
  <?php include( $_SERVER['DOCUMENT_ROOT'] . '/assets/inc/common/footer-relation.php'); ?>
  <?php include( $_SERVER['DOCUMENT_ROOT'] . '/assets/inc/common/footer.php'); ?>
  <noscript>
    <div class="noscript">
      <div class="content">
        当サイトを最適な状態で閲覧していただくにはブラウザの<span>JavaScriptを有効</span>にしてご利用下さい。<br />
        JavaScriptを無効のままご覧いただいた場合には一部機能がご利用頂けない場合や正しい情報を取得できない場合がございます。
      </div>
    </div>
  </noscript>
  <!-- / .noscript -->
  <?php include( $_SERVER['DOCUMENT_ROOT'] . '/assets/inc/tags/tag-bottom.php'); ?>
  <?php
    wp_footer();
    global $template;
    $template_name = basename($template, '.php');
    echo "<!-- ".$template_name." -->" ;
  ?>
</body>

</html>