<?php
$headline   = get_sub_field( 'headline' ) ?: 'Find Your Advisor Today';
$trust_note = get_sub_field( 'trust_note' ) ?: 'Free. No obligation. We never share your info without consent.';
?>

<section class="c-conversion-banner">


    <div class="container container--wide">
        
        <div class="c-conversion-banner__card">
            
            <?php
            $banner_src = '/wp-content/uploads/2026/06/pl-c-banner2.png';
            $banner     = function_exists( 'dice_img_meta' ) ? dice_img_meta( $banner_src ) : array( 'width' => 0, 'height' => 0 );
            ?>
            <div class="c-conversion-banner__ls-image">
                <img
                    src="<?php echo esc_url( $banner_src ); ?>"
                    alt="Financial advisor meeting with a client"
                    <?php if ( $banner['width'] && $banner['height'] ) : ?>
                    width="<?php echo esc_attr( $banner['width'] ); ?>"
                    height="<?php echo esc_attr( $banner['height'] ); ?>"
                    <?php endif; ?>
                    loading="lazy"
                    decoding="async"
                />
            </div>


            <header class="c-conversion-banner__header">
                <h2 class="section-heading"><?php echo $headline; ?></h2>
            </header>

            <form action="" method="POST" class="c-conversion-form" autocomplete="on">
                <div class="c-conversion-form__grid">
                    
                    <div class="c-conversion-form__group">
                        <label for="lead_name" class="screen-reader-text">Full Name</label>
                        <input type="text" id="lead_name" name="lead_name" class="c-conversion-form__input" placeholder="Full Name" required autocomplete="name">
                    </div>

                    <div class="c-conversion-form__group">
                        <label for="lead_zip" class="screen-reader-text">Zip Code</label>
                        <input type="text" id="lead_zip" name="lead_zip" class="c-conversion-form__input" placeholder="Zip Code" required inputmode="numeric" pattern="[0-9]{5}" maxlength="5" autocomplete="postal-code">
                    </div>

                    <div class="c-conversion-form__group">
                        <label for="lead_email" class="screen-reader-text">Email Address</label>
                        <input type="email" id="lead_email" name="lead_email" class="c-conversion-form__input" placeholder="Email Address" required autocomplete="email">
                    </div>

                    <div class="c-conversion-form__group">
                        <label for="lead_phone" class="screen-reader-text">Phone Number</label>
                        <input type="tel" id="lead_phone" name="lead_phone" class="c-conversion-form__input" placeholder="Phone Number" required autocomplete="tel">
                    </div>

                    <div class="c-conversion-form__group c-conversion-form__group--submit">
                        <button type="submit" class="btn large c-conversion-form__submit">
                            Get Free Matches
                        </button>
                    </div>

                </div>
            </form>

            <?php if ( $trust_note ) : ?>
                <footer class="c-conversion-banner__footer">
                    <p class="c-conversion-banner__trust-note">
                        <svg class="c-conversion-banner__lock-icon" aria-hidden="true" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                        <?php echo esc_html( $trust_note ); ?>
                    </p>
                </footer>
            <?php endif; ?>

        </div>

    </div>
</section>