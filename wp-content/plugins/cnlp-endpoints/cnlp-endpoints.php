<?php

/*
Plugin Name: CNLP API
Description: This is not just a plugin, it symbolizes the hope and enthusiasm of an entire generation summed up in two words sung most famously by Louis Armstrong: Hello, Dolly. When activated you will randomly see a lyric from <cite>Hello, Dolly</cite> in the upper right of your admin screen on every page.
Version: 1.0
*/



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
    register_rest_route('tags/v1/', 'get-by-tag/(?P<slug>[a-z0-9]+(?:-[a-z0-9]+)*)', array(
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
}

add_action('rest_api_init', 'create_rest_routes');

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
        // echo '<pre>';
        // print_r($post);
        // echo '</pre>';
        // echo $post->ID;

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
    /* Get all users (get_users or wp_query)*/
    /* Get filter by role ПОсмотреть что выводит и лишнее убрать (if user_role = author) засунуть это все в переменную и сделать либо var_dump либо print_r*/
    /* Как убрать филды в массиве array_clean() эту переменную по ключу всмысле его убрать*/
    /* Добавить кол-во постов от этого автора, засовываеться в массив автора. (ключ authors_posts а value кол-во постов) */
    /* И вернуть новый массив с юзерами return как на 108*/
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
            // echo '<pre>';
            // print_r($posts);
            // echo '</pre>';
        }
    } else {
        $author_obj = get_user_by('id', $param__authorID);
        $results = [];
        if ($author_obj) {
            // Автор существует
            $args = array(
                'author' => $param__authorID,
            );
            $posts = get_posts($args);
            $results[$param__authorID] = get_user_meta($param__authorID);
            $results[$param__authorID]['count_of_author_posts'] = count($posts);
        } else {
            $results['error'] = 'No such author by this ID';
        }
    }


    //return posts to api
    $response = new WP_REST_Response($results);

    return $response;
}
