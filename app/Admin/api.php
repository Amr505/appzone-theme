<?php

    /**
     * Grab latest apps!
     *
     * @param array $data Options for the function.
     * @return string|null Post title for the latest, * or null if none.
     */
    function soft_apps( WP_REST_Request $request ) {
        $args = [
            "post_type" => soft_option('enable_soft_info') ? ["post", "software"] : ["software"],
            "numberposts"  => 15,
            'meta_query' => [
                [
                    'key'		=>	'soft_post_type',
                    'value'		=>	'software',
                    'compare'	=>	'='
                ]
            ]
        ];
        $param = $request->get_param( 'search' );

        if(!empty($param)){
            $args["s"] = $param;
        }
        $posts = get_posts($args);
        if ( empty( $posts ) ) {
            return [];
        }

        return array_map(function($post){
            return [
                "id"    => $post->ID,
                "title" => $post->post_title
            ];
        }, $posts);
    }

    /**
     * Grab latest post title by an author!
     *
     * @param array $data Options for the function.
     * @return string|null Post title for the latest, * or null if none.
     */
    function soft_posts( WP_REST_Request $request ) {
        $args = [
            "post_type" => ["post"],
            "numberposts"  => 15,
            'meta_query' => [
                [
                    'key'		=>	'soft_post_type',
                    'compare'   => 'NOT EXISTS'
                ]
            ]
        ];
        $param = $request->get_param( 'search' );

        if(!empty($param)){
            $args["s"] = $param;
        }
        $posts = get_posts($args);
        if ( empty( $posts ) ) {
            return [];
        }

        return array_map(function($post){
            return [
                "id"    => $post->ID,
                "title" => $post->post_title
            ];
        }, $posts);
    }

    /**
     * Grab apps categories!
     *
     * @param array $data Options for the function.
     * @return string|null Post title for the latest, * or null if none.
     */
    function soft_categories( WP_REST_Request $request ) {
        $args = [
            "number"  => 15
        ];
        $query = $request->get_param( 'search' );
        $postID = $request->get_param( 'post_id' );

        if(!empty($query)){
            $args["s"] = $query;
        }
        $terms = wp_get_post_terms($postID, "categories", $args);
        if ( empty( $terms ) ) {
            return [];
        }

        return array_map(function($term){
            return [
                "id"    => $term->term_id,
                "title" => $term->name
            ];
        }, $terms);
    }

    /**
     * Grab developers!
     *
     * @param array $data Options for the function.
     * @return string|null Post title for the latest, * or null if none.
     */
    function soft_developer( WP_REST_Request $request ) {
        $args = [
            "number"  => 15
        ];
        $query = $request->get_param( 'search' );
        $postID = $request->get_param( 'post_id' );

        if(!empty($query)){
            $args["s"] = $query;
        }
        $terms = empty($postID) ? get_terms(['taxonomy' => 'developer','hide_empty' => false] ) : wp_get_post_terms($postID, "developer", $args);
        if ( empty( $terms ) ) {
            return [];
        }

        return array_map(function($term){
            return [
                "id"    => $term->term_id,
                "title" => $term->name
            ];
        }, $terms);
    }

    /**
     * Grab tags!
     *
     * @param array $data Options for the function.
     * @return string|null Post title for the latest, * or null if none.
     */
    function soft_tags( WP_REST_Request $request ) {
        $args = [
            "number"  => 15
        ];
        $query = $request->get_param( 'search' );
        $postID = $request->get_param( 'post_id' );

        if(!empty($query)){
            $args["s"] = $query;
        }
        $terms = wp_get_post_terms($postID, "post_tag", $args);
        if ( empty( $terms ) ) {
            return [];
        }

        return array_map(function($term){
            return [
                "id"    => $term->term_id,
                "title" => $term->name
            ];
        }, $terms);
    }

    /**
     * Grab categories!
     *
     * @param array $data Options for the function.
     * @return string|null Post title for the latest, * or null if none.
     */
    function soft_category( WP_REST_Request $request ) {
        $args = [
            "number"  => 15
        ];
        $query = $request->get_param( 'search' );
        $postID = $request->get_param( 'post_id' );

        if(!empty($query)){
            $args["s"] = $query;
        }
        $terms = wp_get_post_terms($postID, "category", $args);
        if ( empty( $terms ) ) {
            return [];
        }

        return array_map(function($term){
            return [
                "id"    => $term->term_id,
                "title" => $term->name
            ];
        }, $terms);
    }

    add_action( 'rest_api_init', function () {
        register_rest_route( 'softdown/v2', '/apps/', array(
            'methods' => 'GET',
            'callback' => 'soft_apps',
            'permission_callback' => "__return_true"
        ) );
        register_rest_route( 'softdown/v2', '/posts/', array(
            'methods' => 'GET',
            'callback' => 'soft_posts',
            'permission_callback' => "__return_true"
        ) );
        register_rest_route( 'softdown/v2', '/category/', array(
            'methods' => 'GET',
            'callback' => 'soft_category',
            'permission_callback' => "__return_true"
        ) );
        register_rest_route( 'softdown/v2', '/tags/', array(
            'methods' => 'GET',
            'callback' => 'soft_tags',
            'permission_callback' => "__return_true"
        ) );
        register_rest_route( 'softdown/v2', '/developer/', array(
            'methods' => 'GET',
            'callback' => 'soft_developer',
            'permission_callback' => "__return_true"
        ) );
        register_rest_route( 'softdown/v2', '/categories/', array(
            'methods' => 'GET',
            'callback' => 'soft_categories',
            'permission_callback' => "__return_true"
        ) );
    } );
    