<?php

/*
Plugin Name: CNLP API
Description: This is not just a plugin, it symbolizes the hope and enthusiasm of an entire generation summed up in two words sung most famously by Louis Armstrong: Hello, Dolly. When activated you will randomly see a lyric from <cite>Hello, Dolly</cite> in the upper right of your admin screen on every page.
Version: 1.0
*/

define('PLUGIN_DIR_PATH', plugin_dir_path(__FILE__));

/**
 * Create CPT - Authors
 */
require_once plugin_dir_path(__FILE__) . '/core/CPT/authors.php';

function create_rest_routes()

{
    register_rest_route('acf/v1', '/get_field', array(
        'methods' => 'GET',
        'callback' => "get_my_acf__callback",
        'permission_callback' => false,
    ));
    register_rest_route('users/v1', '/get_posts_by_authors', array(
        'methods' => 'GET',
        'callback' => "get_my_user_role__callback",
        'permission_callback' => false,
    ));
    register_rest_route('tags/v1', 'get-by-tag/(?P<slug>[a-z0-9]+(?:-[a-z0-9]+)*)', array(
        'methods' => 'GET',
        'callback' => 'myscope_get_posts_by_tag',
        'permission_callback' => false,
        'args' => array(
            'slug' => array(
                'required' => false
            ),

        )
    ));
    // register_rest_route('role/v1/', 'get-author-role', array(
    //     'methods' => 'GET',
    //     'callback' => 'myscope_get_author_role',
    //     'permission_callback' => false,
    //     'args' => array(
    //         'slug' => array(
    //             'required' => false
    //         ),

    //     )
    // ));
    register_rest_route('meta/v1', '/get_all_authors', array(
        'methods' => 'GET',
        'callback' => "myscope_get_all_authors",
        'permission_callback' => false,
        'args' => array(
            'slug' => array(
                'required' => false
            ),

        )
    ));
    register_rest_route('likes', '/update_post_likes', array(
        'methods' => 'POST',
        'callback' => "update_post_likes",
        'permission_callback' => false,
        'args' => array(
            'slug' => array(
                'required' => false
            ),

        )
    ));
}

add_action('rest_api_init', 'create_rest_routes');

function create_rest_fields()
{
    register_rest_field(
        'authors',
        'author-img',
        array(
            'get_callback' => 'get_author_img_api',
            'update_callback' => null,
            'schema' => null,
        )
    );
    register_rest_field(
        'post',
        'author-name',
        array(
            'get_callback' => 'get_author_name_api',
            'update_callback' => null,
            'schema' => null,
        )
    );
    register_rest_field(
        'post',
        'suggested-articles',
        array(
            'get_callback' => 'get_suggested_posts_api',
            'update_callback' => null,
            'schema' => null,
        )
    );
    register_rest_field(
        'post',
        'likes',
        array(
            'get_callback' => 'get_posts_like',
            'update_callback' => null,
            'schema' => null,
        )
    );
}

add_action('rest_api_init', 'create_rest_fields');

function get_author_name_api()
{
    $author = '';
    $author = get_the_author();
    return $author;
}

function get_suggested_posts_api()
{
    $args = array(
        'numberposts' => 3,
        'orderby' => 'rand',
        'post__not_in'   => array(get_the_ID())
    );
    $posts_by_random = get_posts($args);
    return $posts_by_random;
}

// function get_author_img_api($test)
// {
//     // $author_img = '';
//     $img = get_field('author_img', 'user_' . $test['author']);
//     $author_img = $img['sizes'];
//     // echo '<pre>';
//     // print_r($img);
//     // echo '</pre>';
//     // var_dump($test);
//     return $author_img;
// }

function get_posts_like($request)
{
    $likes = get_post_meta($request['id'], 'like', true) !== '' ? get_post_meta($request['id'], 'like', true) : '0';
    return $likes;
}

add_action('graphql_register_types', function () {
    register_graphql_field('Post', 'likes', [
        'type' => 'String',
        'description' => __('The likes of the post', 'wp-graphql'),
        'resolve' => function ($post) {
            $likes = get_post_meta($post['id'], 'like', true) !== '' ? get_post_meta($post['id'], 'like', true) : '0';
            return $likes;
        }
    ]);
});


function get_author_img_api($author_data)
{
    $term_image = get_field('author_img', 'term_' . $author_data['id']);
    $author_img = $term_image['sizes'];
    return $author_img;
}


function get_my_acf__callback($request_example)
{

    $param__featured = $request_example->get_param('featured');
    $param__highlighted = $request_example->get_param('highlighted');

    $get_posts = get_posts(
        array(
            'numberposts' => -1,

        )

    );
    $succeful_validate_posts = [];
    foreach ($get_posts as $post) {
        $post_id = $post->ID;
        $featuredArticles = get_field("show_as_featured_articles", $post_id);
        $highlightedArticles = get_field("show_as_highlighted", $post_id);
        if (is_null($featuredArticles)) {
            $featuredArticles = false;
        };
        if (is_null($highlightedArticles)) {
            $highlightedArticles = false;
        };
        if (isset($param__featured) && !isset($param__highlighted)) {
            if ($featuredArticles == $param__featured) {
                $succeful_validate_posts[] = $post;
            }
        }
        if (isset($param__highlighted) && !isset($param__featured)) {
            if ($highlightedArticles == $param__highlighted) {
                $succeful_validate_posts[] = $post;
            }
        }
        if (isset($param__featured) && isset($param__highlighted)) {
            if ($featuredArticles == $param__featured && $highlightedArticles == $param__highlighted) {
                $succeful_validate_posts[] = $post;
            }
        }
    }
    if (!$succeful_validate_posts) {
        return new WP_Error('no_such_post', 'No such post founded by your ID', array('status' => 404));
    } else {
        return $succeful_validate_posts;
    }
}

function get_my_user_role__callback($request_example)
{
    $param__role = $request_example->get_param('role');
    $users_authors = get_users([
        'role'         => 'author',
    ]);
    $get_posts = get_posts(
        array(
            'numberposts' => -1,

        )
    );
    $validate_posts_by_authors = [];
    foreach ($get_posts as $post) {
        $post_id = $post->ID;
        foreach ($users_authors as $author) {
            $users_author_id = $author->ID;
        }
        if ($users_author_id == $param__role) {
            $validate_posts_by_authors[] = $post;
            return $post;
        }
    }
    if (!$validate_posts_by_authors) {
        return new WP_Error('no_such_post', 'No such post founded by your ID', array('status' => 404));
    } else {
        return $validate_posts_by_authors;
    }
    echo '<pre>';
    print_r($post_id == $users_author_id && $post_id == $param__role);
    echo '</pre>';
}
function myscope_get_posts_by_tag(WP_REST_Request $request)
{

    $slug = $request['slug'];

    // get tag object
    $term = get_term_by('slug', $slug, 'post_tag');

    // let's get posts by this tag
    $args = array(
        'numberposts' => 5,
        'tag__in' => $term->term_id
    );
    $posts_by_tag = get_posts($args);

    //return posts to api
    $response = new WP_REST_Response($posts_by_tag);

    return $response;
}

function myscope_get_all_authors(WP_REST_Request $request)
{
    $param__authorID = $request->get_param('authorID');
    if (empty($param__authorID)) {
        // let's get posts by this tag
        $args = array(
            'role'         => 'author',
        );
        $author_role = get_users($args);
        $results = [];

        foreach ($author_role as $author) {
            $author_id = $author->ID;
            $args = array(
                'author' => $author_id,
            );
            $posts = get_posts($args);
            $results[$author_id] = get_user_meta($author_id);
            $results[$author_id]['count_of_author_posts'] = count($posts);
            $results[$author_id]['author_posts'] = $posts;
        }
    } else {
        $author_obj = get_user_by('id', $param__authorID);
        $results = [];
        if ($author_obj) {
            $args = array(
                'author' => $param__authorID,
            );
            $posts = get_posts($args);
            $results[$param__authorID] = get_user_meta($param__authorID);
            $results[$param__authorID]['count_of_author_posts'] = count($posts);
            $results[$param__authorID]['author_posts'] = $posts;
        } else {
            $results['error'] = 'No such author by this ID';
        }
    }
    $response = new WP_REST_Response($results);

    return $response;
}



function update_post_likes($request_example)
{
    // update_post_meta();
    // get_post_meta();
    $param__post_id = $request_example->get_param('postID');
    $param__type = $request_example->get_param('type');
    if ($param__post_id && $param__type) {
        if (!is_null(get_post($param__post_id))) {
            if ($param__type == 'like') {
                // Кол-во лайков поста

                $count_likes = get_post_meta($param__post_id, 'like', true) !== '' ? get_post_meta($param__post_id, 'like', true) : '0';
                $count_likes++;
                update_post_meta($param__post_id, 'like', $count_likes);
            } else if ($param__type == 'dislike') {
                $count_likes = get_post_meta($param__post_id, 'like', true) !== '' ? get_post_meta($param__post_id, 'like', true) : '0';
                $count_likes--;
                update_post_meta($param__post_id, 'like', $count_likes);
            } else {
                return ['Error' => 'Wrong parameter type'];
            }
            return ['Success' => 'Successfully updated'];
        } else {
            return ['Error' => 'No such post by post ID'];
        }
    } else {
        return ['Error' => 'No found request parameters'];
    }
}

function add_meta_like__onCreatePost($post_id, $post, $update)
{

    if (wp_is_post_revision($post_id)) {
        return;
    }
    if ((get_post_meta($post_id, 'like', true) == '')) {
        add_post_meta($post_id, 'like', 0);
    }
}
add_action('wp_insert_post', 'add_meta_like__onCreatePost', 10, 3);
