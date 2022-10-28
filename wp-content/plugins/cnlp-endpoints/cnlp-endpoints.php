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
    register_rest_route('users/v1', '/get_role', array(
        'methods' => 'GET',
        'callback' => "get_my_user_role__callback",
        'permission_callback' => false,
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


        // echo '<pre>';
        // print_r(gettype($featuredArticles));
        // print_r(gettype($param__featured));
        // print_r(gettype($highlightedArticles));
        // print_r(gettype($param__highlighted));
        // print_r(!$featuredArticles == $param__featured || $highlightedArticles == $param__highlighted);
        // echo '</pre>';
        // echo $featuredArticles;
        // if ($featuredArticles) {
        //     echo '<pre>';
        //     print_r(gettype($featuredArticles));
        //     print_r(gettype($param__featured));
        //     print_r($featuredArticles == $param__featured);
        //     echo '</pre>';
        //     if ($featuredArticles == $param__featured) {
        //         // echo '<pre>';
        //         // print_r($featuredArticles);
        //         // print_r($param__featured);
        //         // print_r($featuredArticles === $param__featured);
        //         // echo '</pre>';
        //         $succeful_validate_posts[] = $post;
        //         // return $post;
        //     }
        // }
        // if ($featuredArticles == $param__featured) {
        //     // echo '<pre>';
        //     // print_r($featuredArticles);
        //     // print_r($param__featured);
        //     // print_r($featuredArticles === $param__featured);
        //     // echo '</pre>';
        //     $succeful_validate_posts[] = $post;
        //     // return $post;
        // }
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

    /* Get all users (get_users or wp_query)*/
    /* Get filter by role ПОсмотреть что выводит и лишнее убрать (if user_role = author) засунуть это все в переменную и сделать либо var_dump либо print_r*/
    /* Как убрать филды в массиве array_clean() эту переменную по ключу всмысле его убрать*/
    /* И вернуть новый массив с юзерами return как на 108*/
}
