
<?php
$section_title = get_sub_field( 'section_title' );
$editorial_policy = get_sub_field('editorial_policy');
?>

<section class="c-author-section">
    <div class="container">
        
        <?php if ( $section_title ) : ?>
            <h2 class="section-heading"><?php echo $section_title; ?></h2>
        <?php endif; ?>
        
        <?php if ( have_rows( 'authors' ) ) : ?>
            <div class="c-author-grid">
                
                <?php while ( have_rows( 'authors' ) ) : the_row(); 

                    $author_name     = get_sub_field( 'author_name' );
                    $author_image    = get_sub_field( 'author_image' );
                    $author_role     = get_sub_field( 'author_role' );
                    $author_email    = get_sub_field( 'author_email' );
                    $author_linkedin = get_sub_field( 'author_linkedin' );
                    $author_url      = get_sub_field( 'author_url' );
                    $author_bio      = get_sub_field( 'author_bio' );
                ?>
                    
                    <div class="c-author-box" role="region" aria-label="Author Box">
                        
                        <div class="c-author-box__header">
                            <div class="c-author-box__profile">
                                <div class="c-author-box__avatar-wrap">
                                    <?php if ( $author_image ) : ?>
                                        <img
                                            src="<?php echo esc_url( $author_image ); ?>"
                                            alt="<?php echo esc_attr( $author_name ? 'Headshot of ' . $author_name : 'Author headshot' ); ?>"
                                            class="c-author-box__avatar"
                                            width="60"
                                            height="60"
                                            loading="lazy"
                                            decoding="async"
                                        />
                                    <?php else : ?>
                                        <div class="c-author-box__avatar-placeholder" aria-hidden="true"></div>
                                    <?php endif; ?>
                                </div>
                                <div class="c-author-box__meta">
                                    <h4 class="c-author-box__name"><?php echo esc_html( $author_name ); ?></h4>
                                    <span class="c-author-box__role"><?php echo esc_html( $author_role ); ?></span>
                                </div>
                            </div>
                            
                            <div class="c-author-box__socials">
                                <?php if ( $author_email ) : ?>
                                    <a class="c-author-box__social-link" href="mailto:<?php echo antispambot( $author_email ); ?>" aria-label="Email">
                                        <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2m0 4-8 5-8-5V6l8 5 8-5z"></path></svg>
                                    </a>
                                <?php endif; ?>
                                
                                <?php if ( $author_linkedin ) : ?>
                                    <a class="c-author-box__social-link" href="<?php echo esc_url( $author_linkedin ); ?>" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
                                        <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.32 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.79M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"></path></svg>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>

                        <hr class="c-author-box__divider">

                        <div class="c-author-box__body">
                            <?php if ( $author_bio ) : ?>
                                <p class="c-author-box__bio-text"><?php echo esc_html( $author_bio ); ?></p>
                            <?php endif; ?>
                            
                            <?php if ( $author_url ) : ?>
                                <div class="c-author-box__foot">
                                    <a class="c-author-box__bio-link" href="<?php echo esc_url( $author_url ); ?>">
                                        See full bio
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                    </div>

                <?php endwhile; ?>
                
            </div>
        <?php endif; ?>

        <div class="c-editorial-policy-wrap">
            <div class="c-editorial-policy">
                <svg xmlns="http://www.w3.org/2000/svg" id="trust" viewBox="0 0 64 64">
                  <path d="m50.84,11.27c-6.58-.8-12.02-5.05-13.53-6.33-1.47-1.25-3.36-1.94-5.31-1.94s-3.84.69-5.31,1.94c-1.51,1.28-6.95,5.53-13.53,6.33-4.08.5-7.16,3.95-7.16,8.02v10.31c0,20.33,18.48,29.18,22.18,30.75,1.02.43,2.1.65,3.21.65h1.21c1.11,0,2.19-.22,3.22-.65,3.7-1.57,22.18-10.41,22.18-30.75v-10.31c0-4.07-3.08-7.52-7.16-8.02Zm5.16,18.33c0,19.08-17.46,27.43-20.95,28.91-.78.33-1.6.5-2.44.5h-1.21c-.84,0-1.66-.17-2.43-.49-3.5-1.48-20.96-9.84-20.96-28.91v-10.31c0-3.06,2.32-5.66,5.4-6.04,7.13-.87,12.96-5.42,14.58-6.79,1.11-.94,2.54-1.46,4.02-1.46s2.91.52,4.02,1.46c1.62,1.37,7.45,5.92,14.58,6.79,3.08.38,5.4,2.97,5.4,6.04v10.31Z" fill="#008236" class="color000000 svgShape"></path>
                  <path d="m50.35,15.24c-7.47-.91-13.42-5.38-15.63-7.25-1.5-1.27-3.95-1.27-5.45,0-2.21,1.88-8.16,6.34-15.63,7.25-2.08.25-3.65,2-3.65,4.05v10.31c0,17.81,16.44,25.67,19.74,27.07.53.22,1.09.33,1.66.33h1.21c.57,0,1.13-.11,1.66-.34,3.3-1.39,19.74-9.25,19.74-27.06v-10.31c0-2.05-1.57-3.8-3.65-4.05Zm1.65,14.36c0,16.55-15.42,23.92-18.51,25.22-.28.12-.58.18-.88.18h-1.21c-.3,0-.6-.06-.88-.18-3.09-1.31-18.51-8.67-18.51-25.22v-10.31c0-1.05.81-1.93,1.89-2.07,8.01-.98,14.33-5.72,16.68-7.71.39-.33.9-.51,1.43-.51s1.04.18,1.43.51c2.35,1.99,8.68,6.73,16.68,7.71,1.08.13,1.89,1.02,1.89,2.07v10.31Z" fill="#008236" class="color000000 svgShape"></path>
                  <path d="m32,18c-7.17,0-13,5.83-13,13s5.83,13,13,13,13-5.83,13-13-5.83-13-13-13Zm0,24c-6.07,0-11-4.93-11-11s4.93-11,11-11,11,4.93,11,11-4.93,11-11,11Z" fill="#008236" class="color000000 svgShape"></path>
                  <path d="m37.29,26.29l-7.29,7.29-3.29-3.29c-.39-.39-1.02-.39-1.41,0s-.39,1.02,0,1.41l4,4c.2.2.45.29.71.29s.51-.1.71-.29l8-8c.39-.39.39-1.02,0-1.41s-1.02-.39-1.41,0Z" fill="#008236" class="color000000 svgShape"></path>
                </svg>
                <div><?php echo $editorial_policy; ?></div>
            </div>
        </div>

    </div>
</section>