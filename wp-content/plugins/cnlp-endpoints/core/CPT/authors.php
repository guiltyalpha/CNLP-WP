<?php

add_action('init', 'register_post_types');
function register_post_types()
{
    $authorLabels = array(
        'name' => _x('Author of Post', 'taxonomy general name'),
        'singular_name' => _x('Author', 'taxonomy singular name'),
        'search_items' =>  __('Search Authors'),
        'all_items' => __('All Authors'),
        'parent_item' => __('Parent Author'),
        'parent_item_colon' => __('Parent Author:'),
        'edit_item' => __('Edit Author'),
        'update_item' => __('Update Author'),
        'add_new_item' => __('Add New Author'),
        'new_item_name' => __('New Author Name'),
        'menu_name' => __('Authors'),
    );
    register_taxonomy('authors', array('post'), array(
        'hierarchical' => true,
        'labels' => $authorLabels,
        'show_ui' => true,
        'show_in_rest' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'author'),
        'show_in_graphql' => true,
        'graphql_single_name' => 'customAuthor',
        'graphql_plural_name' => 'customAuthors',
    ));
}
