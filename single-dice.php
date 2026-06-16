<?php
/**
 * The template for displaying the single Dice CPT page
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package dice-nerdwallet
 */

get_header();
?>

<main id="primary" class="site-main c-dice-single">


        <?php
        while ( have_posts() ) :
            the_post();

            $author_id  = get_the_author_meta( 'ID' );
            $author_bio = get_the_author_meta( 'description' );
            $campaigns  = get_the_term_list( get_the_ID(), 'campaign', '', '' );
            $featured_image = get_the_post_thumbnail_url( get_the_ID(), 'full' );

        ?>


            <div class="c-dice-single__layout">

                <header class="c-dice-single__header"  style="background-image: url(<?php echo esc_url( $featured_image ); ?>);">

                    <div class="grad"></div>

                    <div class="container">

                        <nav class="c-breadcrumbs" aria-label="Breadcrumb">
                            <ol class="c-breadcrumbs__list">
                                <li class="c-breadcrumbs__item">
                                    <a class="c-breadcrumbs__link" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                                        <svg class="c-breadcrumbs__home-icon" focusable="false" aria-hidden="true" viewBox="0 0 24 24"><path fill="currentColor" d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"></path></svg>
                                        <span class="screen-reader-text">Home</span>
                                    </a>
                                </li>
                                <li class="c-breadcrumbs__item">
                                    <a class="c-breadcrumbs__link" href="<?php echo esc_url( home_url( '/dice/' ) ); ?>">Dice</a>
                                </li>
                                <li class="c-breadcrumbs__item">
                                    <span class="c-breadcrumbs__current" aria-current="page"><?php the_title(); ?></span>
                                </li>
                            </ol>
                        </nav>

                        <?php the_title( '<h1 class="c-dice-single__title">', '</h1>' ); ?>


                        <div class="c-dice-single__excerpt">
                            <?php echo get_the_excerpt(); ?>
                        </div>

                        <div class="c-dice-single__meta">

                            <div class="c-dice-single__byline">
                                <?php echo get_avatar( $author_id, 36, '', '', array( 'class' => 'c-dice-single__byline-avatar' ) ); ?>
                                <span class="c-dice-single__byline-name">Written By: <?php the_author(); ?></span>
                                
                               
                            </div>

                            <div class="c-dice-single__published">

                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" id="calendar">
            <path d="M12,14a1,1,0,1,0-1-1A1,1,0,0,0,12,14Zm5,0a1,1,0,1,0-1-1A1,1,0,0,0,17,14Zm-5,4a1,1,0,1,0-1-1A1,1,0,0,0,12,18Zm5,0a1,1,0,1,0-1-1A1,1,0,0,0,17,18ZM7,14a1,1,0,1,0-1-1A1,1,0,0,0,7,14ZM19,4H18V3a1,1,0,0,0-2,0V4H8V3A1,1,0,0,0,6,3V4H5A3,3,0,0,0,2,7V19a3,3,0,0,0,3,3H19a3,3,0,0,0,3-3V7A3,3,0,0,0,19,4Zm1,15a1,1,0,0,1-1,1H5a1,1,0,0,1-1-1V10H20ZM20,8H4V7A1,1,0,0,1,5,6H19a1,1,0,0,1,1,1ZM7,18a1,1,0,1,0-1-1A1,1,0,0,0,7,18Z"></path>
        </svg>

        Published:  <time class="c-dice-single__byline-date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>

        <span class="c-dice-single__byline-sep" aria-hidden="true">&bull;</span>

        Updated:  <time class="c-dice-single__byline-date" datetime="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>"><?php echo esc_html( get_the_modified_date() ); ?></time>
                             

                            </div>

                        </div>

                    </div>

                </header>


                <script>
                    
                    // 1. On page load, check if the 'green-mode' cookie is set to 'enabled'
                    document.addEventListener('DOMContentLoaded', function() {
                      const header = document.querySelector('.c-dice-single__header');
                      const greenModeCookie = getCookie('green-mode');

                      if (header && greenModeCookie === 'enabled') {
                        header.classList.add('green');
                      }
                    });

                    // 2. Listen for the 'g' keypress to toggle the class and update the cookie
                    document.addEventListener('keydown', function(event) {
                      if (event.key.toLowerCase() === 'g') {
                        const header = document.querySelector('.c-dice-single__header');
                        
                        if (header) {
                          const isGreen = header.classList.toggle('green');
                          
                          // If it's green, set the cookie. If not, expire/delete it.
                          if (isGreen) {
                            setCookie('green-mode', 'enabled', 7); // Stores for 7 days
                          } else {
                            setCookie('green-mode', '', -1); // Deletes the cookie
                          }
                        }
                      }
                    });

                    // --- Helper Functions to Handle Cookies ---

                    function setCookie(name, value, days) {
                      let expires = "";
                      if (days) {
                        const date = new Date();
                        date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
                        expires = "; expires=" + date.toUTCString();
                      }
                      // SameSite=Lax is standard practice for basic UI preferences
                      document.cookie = name + "=" + (value || "") + expires + "; path=/; SameSite=Lax";
                    }

                    function getCookie(name) {
                      const nameEQ = name + "=";
                      const ca = document.cookie.split(';');
                      for (let i = 0; i < ca.length; i++) {
                        let c = ca[i];
                        while (c.charAt(0) === ' ') c = c.substring(1, c.length);
                        if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
                      }
                      return null;
}

                </script>

                <div class="c-dice-single__wrap container">

                <article id="post-<?php the_ID(); ?>" <?php post_class( 'c-dice-single__main' ); ?>>

                    <div class="c-dice-single__content entry-content">

                    <?php if ( $campaigns && ! is_wp_error( $campaigns ) ) : ?>
                        <div class="c-dice-single__campaigns"><?php echo $campaigns; ?></div>
                    <?php endif; ?>
                        
                        <?php the_content(); ?>

                        <section class="c-dice-single__author" aria-label="About the author">
                            <div class="c-dice-single__author-avatar">
                                <?php echo get_avatar( $author_id, 72 ); ?>
                            </div>
                            <div class="c-dice-single__author-meta">
                                <span class="c-dice-single__author-eyebrow">Written by</span>
                                <h2 class="c-dice-single__author-name"><?php the_author(); ?></h2>
                                <?php if ( $author_bio ) : ?>
                                    <p class="c-dice-single__author-bio"><?php echo esc_html( $author_bio ); ?></p>
                                <?php endif; ?>
                            </div>
                        </section>

                    </div>

                </article>

                <aside class="c-dice-single__sidebar" aria-label="Sidebar">


                    <section class="c-dice-widget">
                        <h2 class="c-dice-widget__title">Campaigns</h2>
                        <ul class="c-dice-widget__list c-dice-widget__list--terms">
                            <?php
                            wp_list_categories( array(
                                'taxonomy'   => 'campaign',
                                'title_li'   => '',
                                'show_count' => true,
                            ) );
                            ?>
                        </ul>
                    </section>


                    <section class="c-dice-widget recent-posts">
                        <h2 class="c-dice-widget__title">Recent Dice</h2>
                        <?php
                        $recent_dice = new WP_Query( array(
                            'post_type'           => 'dice',
                            'posts_per_page'      => 5,
                            'post__not_in'        => array( get_the_ID() ),
                            'ignore_sticky_posts' => true,
                            'no_found_rows'       => true,
                        ) );
                        if ( $recent_dice->have_posts() ) :
                            ?>
                            <ul class="c-dice-widget__list">
                                <?php
                                while ( $recent_dice->have_posts() ) :
                                    $recent_dice->the_post();
                                    ?>
                                    <li class="c-dice-widget__item">
                                        <a class="c-dice-widget__link" href="<?php the_permalink(); ?>">
                                            <?php if ( has_post_thumbnail() ) : ?>
                                                <span class="c-dice-widget__thumb"><?php the_post_thumbnail( 'thumbnail' ); ?></span>
                                            <?php endif; ?>
                                            <span class="c-dice-widget__text"><?php the_title(); ?></span>
                                        </a>
                                    </li>
                                <?php endwhile; ?>
                            </ul>
                            <?php
                        else :
                            ?>
                            <p class="c-dice-widget__empty">No other dice yet.</p>
                            <?php
                        endif;
                        wp_reset_postdata();
                        ?>
                    </section>


                </aside>

            </div><!-- .c-dice-single__layout -->

        <?php endwhile; ?>

 
</main>

<?php
get_footer();
