<?php
global $data;
// if( $_add_css = get_field("add_css") ){
//   //一行ずつCSSを読み込む
//   $css_array = explode("\n",$_add_css);
//   foreach( $css_array as $css ){
//     if( $css ){
//       $data["styles"][] = $css;
//     }
//   }
// }

if( !( isset($data["keywords"]) && $data["keywords"] ) ){
  $data["keywords"] = "";
}

$_slug = isset($data["id"]) && $data["id"] ? $data["id"] : "";
if($_slug == "top"){
  $_slug = "index";
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
  <?php include( $_SERVER['DOCUMENT_ROOT'] . '/assets/inc/meta/meta.php'); ?>
  <?php include( $_SERVER['DOCUMENT_ROOT'] . '/assets/inc/tags/tag-head.php'); ?>
  <?php
    wp_head();
  ?>
</head>

<body id="<?php echo $_slug; ?>" class="p-<?php echo $_slug; ?>" ontouchstart="">
  <?php include( $_SERVER['DOCUMENT_ROOT'] . '/assets/inc/tags/tag-top.php'); ?>
  <?php include( $_SERVER['DOCUMENT_ROOT'] . '/assets/inc/common/header.php'); ?>