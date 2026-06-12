<section class="c-trust-badges">

    <span class="tb-label">As Seen In:</span>

    <?php
    $badges = array();
    if ( have_rows( 'trust_badges_grid' ) ) :
        while ( have_rows( 'trust_badges_grid' ) ) : the_row();
            $badge_logo = get_sub_field( 'image' );
            if ( ! empty( $badge_logo ) ) {
                $badges[] = $badge_logo;
            }
        endwhile;
    endif;
    ?>

    <?php if ( ! empty( $badges ) ) : ?>
        <div class="trust-badge-viewport">
            <div class="trust-badge-track">
                <?php
                for ( $i = 0; $i < 2; $i++ ) :
                    $is_duplicate = ( 1 === $i );
                    foreach ( $badges as $badge_logo ) :
                        $meta = function_exists( 'dice_img_meta' ) ? dice_img_meta( $badge_logo ) : array( 'width' => 0, 'height' => 0, 'alt' => '' );
                        $badge_alt = $is_duplicate ? '' : $meta['alt'];
                        ?>
                        <img
                            src="<?php echo esc_url( $badge_logo ); ?>"
                            class="badge-icon"
                            alt="<?php echo esc_attr( $badge_alt ); ?>"
                            <?php if ( $meta['width'] && $meta['height'] ) : ?>
                            width="<?php echo esc_attr( $meta['width'] ); ?>"
                            height="<?php echo esc_attr( $meta['height'] ); ?>"
                            <?php endif; ?>
                            loading="lazy"
                            decoding="async"
                            aria-hidden="<?php echo $is_duplicate ? 'true' : 'false'; ?>"
                        />
                    <?php endforeach;
                endfor; ?>
            </div>
        </div>
    <?php endif; ?>
</section>
