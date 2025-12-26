<?php
///wp-admin/admin-post.php?action=acf_sync にアクセスして書き出し
add_action( 'admin_post_acf_sync', function () {
  $field_groups = acf_get_field_groups();
  // Apply our callback to all field groups
  array_map( function ( $field_group ) {
  // Load up the fields on the field group.
  $field_group['fields'] = acf_get_fields( $field_group );
  // Write the local JSON file for the field group.
  acf_write_json_field_group( $field_group );
  }, $field_groups );
  echo 'done!';
} );

function my_json_save_groups( $path ) {
  $path = get_stylesheet_directory() . '/acf-json';
  return $path;
}
add_filter( 'acf/settings/save_json', 'my_json_save_groups' );

//オプションページ、
add_action( 'acf/include_fields', function() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
  $_seo_settings_page = get_page_by_path( 'seo-settings' );
  if ( ! $_seo_settings_page ) {
    return;
  }

  //設定されているカスタム投稿タイプを取得
  $_cpt_list = get_post_types( array(
    'public' => true,
    '_builtin' => false,
  ), 'objects' );

  $_name = "サイト全体";
  $_slug = "basic";
  $_key_base = "field_".$_slug."_";
  $_base_acf_set = array(
    'key' => $_key_base."_tdk",
    'label' => $_name,
    'name' => 'seo_tdk_basic',
    'aria-label' => '',
    'type' => 'group',
    'instructions' => '',
    'required' => 0,
    'conditional_logic' => 0,
    'wrapper' => array(
      'width' => '',
      'class' => '',
      'id' => '',
    ),
    'layout' => 'block',
    'sub_fields' => array(
      array(
        'key' => $_key_base."_tdk_title",
        'label' => 'タイトル',
        'name' => 'title',
        'aria-label' => '',
        'type' => 'text',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'default_value' => '',
        'maxlength' => '',
        'allow_in_bindings' => 0,
        'placeholder' => '',
        'prepend' => '',
        'append' => '',
      ),
      array(
        'key' => $_key_base."_tdk_description",
        'label' => 'デスクリプション',
        'name' => 'description',
        'aria-label' => '',
        'type' => 'text',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'default_value' => '',
        'maxlength' => '',
        'allow_in_bindings' => 0,
        'placeholder' => '',
        'prepend' => '',
        'append' => '',
      ),
      array(
        'key' => $_key_base."_tdk_keyword",
        'label' => 'キーワード',
        'name' => 'keyword',
        'aria-label' => '',
        'type' => 'text',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'default_value' => '',
        'maxlength' => '',
        'allow_in_bindings' => 0,
        'placeholder' => '',
        'prepend' => '',
        'append' => '',
      ),
      array(
        'key' => $_key_base."_tdk_ogp",
        'label' => 'OGP',
        'name' => 'ogp',
        'aria-label' => '',
        'type' => 'image',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'return_format' => 'id',
        'library' => 'all',
        'min_width' => '',
        'min_height' => '',
        'min_size' => '',
        'max_width' => '',
        'max_height' => '',
        'max_size' => '',
        'mime_types' => '',
        'allow_in_bindings' => 0,
        'preview_size' => 'medium',
      ),
    ),
  );
  $_acf_set_array = array();
  $_acf_set_array[] = $_base_acf_set;
  if($_cpt_list){
    foreach($_cpt_list as $_cpt){
      $_name = $_cpt->label;
      $_slug = $_cpt->name;
      $_key_base = "field_".$_slug."_";
      $_acf_set_array[] = array(
        'key' => $_key_base."_tdk",
        'label' => $_name,
        'name' => "seo_tdk_".$_slug,
        'aria-label' => '',
        'type' => 'group',
        'instructions' => '',
        'required' => 0,
        'conditional_logic' => 0,
        'wrapper' => array(
          'width' => '',
          'class' => '',
          'id' => '',
        ),
        'layout' => 'block',
        'sub_fields' => array(
          array(
            'key' => $_key_base."_tdk_title",
            'label' => 'タイトル',
            'name' => 'title',
            'aria-label' => '',
            'type' => 'text',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => '',
              'class' => '',
              'id' => '',
            ),
            'default_value' => '',
            'maxlength' => '',
            'allow_in_bindings' => 0,
            'placeholder' => '',
            'prepend' => '',
            'append' => '',
          ),
          array(
            'key' => $_key_base."_tdk_description",
            'label' => 'デスクリプション',
            'name' => 'description',
            'aria-label' => '',
            'type' => 'text',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => '',
              'class' => '',
              'id' => '',
            ),
            'default_value' => '',
            'maxlength' => '',
            'allow_in_bindings' => 0,
            'placeholder' => '',
            'prepend' => '',
            'append' => '',
          ),
          array(
            'key' => $_key_base."_tdk_keyword",
            'label' => 'キーワード',
            'name' => 'keyword',
            'aria-label' => '',
            'type' => 'text',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => '',
              'class' => '',
              'id' => '',
            ),
            'default_value' => '',
            'maxlength' => '',
            'allow_in_bindings' => 0,
            'placeholder' => '',
            'prepend' => '',
            'append' => '',
          ),
          array(
            'key' => $_key_base."_tdk_ogp",
            'label' => 'OGP',
            'name' => 'ogp',
            'aria-label' => '',
            'type' => 'image',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => 0,
            'wrapper' => array(
              'width' => '',
              'class' => '',
              'id' => '',
            ),
            'return_format' => 'id',
            'library' => 'all',
            'min_width' => '',
            'min_height' => '',
            'min_size' => '',
            'max_width' => '',
            'max_height' => '',
            'max_size' => '',
            'mime_types' => '',
            'allow_in_bindings' => 0,
            'preview_size' => 'medium',
          ),
        ),
      );
    }
  }
  acf_add_local_field_group(
    array(
      'key' => 'site_tdk',
      'title' => 'TDK設定',
      'fields' => $_acf_set_array,
      'location' => array(
        array(
          array(
            'param' => 'page',
            'operator' => '==',
            'value' => $_seo_settings_page->ID,
          ),
        ),
      ),
      'menu_order' => 0,
      'position' => 'normal',
      'style' => 'default',
      'label_placement' => 'top',
      'instruction_placement' => 'label',
      'hide_on_screen' => '',
      'active' => true,
      'description' => '',
      'show_in_rest' => 0,
    )
  );
} );

