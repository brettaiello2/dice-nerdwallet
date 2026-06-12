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
}
add_action( 'wp_enqueue_scripts', 'dice_nerdwallet_enqueue_styles', 999 );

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
