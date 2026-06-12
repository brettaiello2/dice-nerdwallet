<?php
/**
 * Template Name: Front Page Demo
 * Template Post Type: page
 *
 * @package dice-nerdwallet
 */

get_header(); ?>

<main id="primary" class="site-main c-landing-page">

    <?php
    if ( have_rows( 'page_components' ) ) :

        $printed_component_styles = array();

        while ( have_rows( 'page_components' ) ) : the_row();

            $layout_name = get_row_layout();
            $layout_slug = str_replace( '_', '-', $layout_name );

            $component_css_path = "/assets/css/section-{$layout_slug}.css";
            $absolute_css_path  = get_theme_file_path( $component_css_path );

            if ( ! in_array( $layout_slug, $printed_component_styles ) && file_exists( $absolute_css_path ) ) {
                echo '<style>';
                include $absolute_css_path;
                echo '</style>';

                $printed_component_styles[] = $layout_slug;
            }

            get_template_part( 'template-parts/section', $layout_slug );

        endwhile;

    else :
        get_template_part( 'template-parts/content', 'none' );
    endif;
    ?>

</main>

<?php get_footer(); ?>
