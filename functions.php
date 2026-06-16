<?php

function dice_nerdwallet_enqueue_styles() {

    wp_dequeue_style( 'dice-style' );
    wp_deregister_style( 'dice-style' );

    $parent_style_path   = get_template_directory() . '/style.css';
    $parent_cache_buster = file_exists( $parent_style_path )
        ? filemtime( $parent_style_path )
        : '7.0';

    wp_enqueue_style(
        'parent-style',
        get_template_directory_uri() . '/style.css',
        array(),
        $parent_cache_buster
    );

    $child_style_path = get_stylesheet_directory() . '/style.css';
    $child_style_uri  = get_stylesheet_directory_uri() . '/style.css';
    $cache_buster     = file_exists( $child_style_path ) ? filemtime( $child_style_path ) : wp_get_theme()->get('Version');

    wp_enqueue_style(
        'child-style',
        $child_style_uri,
        array( 'parent-style' ),
        $cache_buster
    );

    $cmp_js_path = get_stylesheet_directory() . '/assets/js/comparison-table-horizontal.js';
    $cmp_js_uri  = get_stylesheet_directory_uri() . '/assets/js/comparison-table-horizontal.js';
    if ( file_exists( $cmp_js_path ) ) {
        wp_enqueue_script(
            'dice-comparison-table-horizontal',
            $cmp_js_uri,
            array(),
            filemtime( $cmp_js_path ),
            true
        );
    }

    if ( is_page_template( 'template-dice-loop.php' ) ) {
        $loop_js_path = get_stylesheet_directory() . '/assets/js/dice-loop.js';
        if ( file_exists( $loop_js_path ) ) {
            wp_enqueue_script(
                'dice-loop',
                get_stylesheet_directory_uri() . '/assets/js/dice-loop.js',
                array(),
                filemtime( $loop_js_path ),
                true
            );
            wp_localize_script( 'dice-loop', 'diceLoop', array(
                'ajaxUrl' => admin_url( 'admin-ajax.php' ),
                'nonce'   => wp_create_nonce( 'dice_load_more' ),
            ) );
        }
    }
}
add_action( 'wp_enqueue_scripts', 'dice_nerdwallet_enqueue_styles', 999 );


// Add excerpts to pages
add_action('init', 'wpdocs_add_excerpts_to_pages');

function wpdocs_add_excerpts_to_pages() {
    add_post_type_support('page', 'excerpt');
}


function dice_load_more_handler() {
    check_ajax_referer( 'dice_load_more', 'nonce' );

    $page     = isset( $_POST['page'] ) ? max( 1, (int) $_POST['page'] ) : 1;
    $per_page = isset( $_POST['per_page'] ) ? (int) $_POST['per_page'] : 6;
    if ( $per_page < 1 || $per_page > 50 ) {
        $per_page = 6;
    }

    $query = new WP_Query( array(
        'post_type'      => 'dice',
        'post_status'    => 'publish',
        'posts_per_page' => $per_page,
        'paged'          => $page,
    ) );

    ob_start();
    if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();
            get_template_part( 'template-parts/element-dice-card' );
        }
    }
    wp_reset_postdata();

    wp_send_json_success( array(
        'html'      => ob_get_clean(),
        'page'      => $page,
        'max_pages' => (int) $query->max_num_pages,
    ) );
}
add_action( 'wp_ajax_dice_load_more', 'dice_load_more_handler' );
add_action( 'wp_ajax_nopriv_dice_load_more', 'dice_load_more_handler' );

if ( ! function_exists( 'dice_img_meta' ) ) {
    function dice_img_meta( $url ) {
        $out = array( 'width' => 0, 'height' => 0, 'alt' => '' );

        if ( empty( $url ) ) {
            return $out;
        }

        $id = attachment_url_to_postid( $url );
        if ( $id ) {
            $meta = wp_get_attachment_metadata( $id );
            if ( ! empty( $meta['width'] ) ) {
                $out['width'] = (int) $meta['width'];
            }
            if ( ! empty( $meta['height'] ) ) {
                $out['height'] = (int) $meta['height'];
            }
            $out['alt'] = (string) get_post_meta( $id, '_wp_attachment_image_alt', true );
        }

        if ( ! $out['width'] || ! $out['height'] ) {
            $path = '';
            if ( 0 === strpos( $url, '/' ) && 0 !== strpos( $url, '//' ) ) {
                $path = ABSPATH . ltrim( $url, '/' );
            } else {
                $uploads = wp_get_upload_dir();
                if ( ! empty( $uploads['baseurl'] ) && 0 === strpos( $url, $uploads['baseurl'] ) ) {
                    $path = $uploads['basedir'] . substr( $url, strlen( $uploads['baseurl'] ) );
                }
            }
            if ( $path && file_exists( $path ) ) {
                $size = @getimagesize( $path );
                if ( $size ) {
                    $out['width']  = $size[0];
                    $out['height'] = $size[1];
                }
            }
        }

        return $out;
    }
}

/**
 * ACF Local JSON — keep field group definitions portable inside the child theme.
 * Save edits to /acf-json and load from there so the fields travel with the theme.
 */
add_filter( 'acf/settings/save_json', 'dice_acf_json_save_point' );
function dice_acf_json_save_point( $path ) {
    return get_stylesheet_directory() . '/acf-json';
}

add_filter( 'acf/settings/load_json', 'dice_acf_json_load_point' );
function dice_acf_json_load_point( $paths ) {
    $paths[] = get_stylesheet_directory() . '/acf-json';
    return $paths;
}

/**
 * Override the Gravatar for a specific author with a custom image (no plugin).
 * Applies to every get_avatar() output for that user.
 */
add_filter( 'pre_get_avatar_data', 'dice_custom_author_avatar', 10, 2 );
function dice_custom_author_avatar( $args, $id_or_email ) {

    // 1. The author's user ID to override.
    $target_user_id = 2;

    // 2. The image to use (theme asset keeps it portable; or paste a Media Library URL).
    $avatar_url = get_stylesheet_directory_uri() . '/assets/img/author-avatar.jpg';

    // Resolve whatever WordPress passed into a user ID.
    $user_id = 0;
    if ( is_numeric( $id_or_email ) ) {
        $user_id = (int) $id_or_email;
    } elseif ( $id_or_email instanceof WP_User ) {
        $user_id = $id_or_email->ID;
    } elseif ( $id_or_email instanceof WP_Post ) {
        $user_id = (int) $id_or_email->post_author;
    } elseif ( $id_or_email instanceof WP_Comment ) {
        $user_id = (int) $id_or_email->user_id;
    } elseif ( is_string( $id_or_email ) ) {
        $user = get_user_by( 'email', $id_or_email );
        if ( $user ) {
            $user_id = $user->ID;
        }
    }

    if ( $user_id === $target_user_id ) {
        $args['url']          = $avatar_url;
        $args['found_avatar'] = true;
    }

    return $args;
}
