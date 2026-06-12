<?php
$table_title = get_sub_field( 'table_section_title' );
?>

<?php if ( $table_title ) : ?>
    <div class="container">
    <h2 class="section-heading"><?php echo $table_title; ?></h2>
</div>
<?php endif; ?>

<section class="c-comparison">
    <div class="container">

        <?php if ( have_rows( 'advisors_list' ) ) : ?>
            <div class="c-comparison__wrapper">
                <table class="c-comparison__table">
                    
                    <thead>
                        <tr>
                            <th scope="col" class="u-align-left">Firm &amp; Location</th>
                            <th scope="col" class="u-align-left">
                                Services &amp; Specialty
                                <span class="c-tooltip" tabindex="0" role="button" aria-label="More info about services and specialty">
                                    <svg class="c-tooltip__icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
                                        <path fill="currentColor" fill-rule="evenodd" d="M12 20.5a8.5 8.5 0 1 0 0-17 8.5 8.5 0 0 0 0 17Zm0 1.5c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10Z" clip-rule="evenodd"></path>
                                        <path fill="currentColor" fill-rule="evenodd" d="M12 10.25a.75.75 0 0 1 .75.75v5a.75.75 0 0 1-1.5 0v-5a.75.75 0 0 1 .75-.75Z" clip-rule="evenodd"></path>
                                        <path fill="currentColor" d="M13 8a1 1 0 1 1-2 0 1 1 0 0 1 2 0Z"></path>
                                    </svg>
                                    <span class="c-tooltip__bubble" role="tooltip">The financial services each firm offers and the client niche they focus on.</span>
                                </span>
                            </th>
                            <th scope="col">
                                Fees
                                <span class="c-tooltip" tabindex="0" role="button" aria-label="More info about fees">
                                    <svg class="c-tooltip__icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
                                        <path fill="currentColor" fill-rule="evenodd" d="M12 20.5a8.5 8.5 0 1 0 0-17 8.5 8.5 0 0 0 0 17Zm0 1.5c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10Z" clip-rule="evenodd"></path>
                                        <path fill="currentColor" fill-rule="evenodd" d="M12 10.25a.75.75 0 0 1 .75.75v5a.75.75 0 0 1-1.5 0v-5a.75.75 0 0 1 .75-.75Z" clip-rule="evenodd"></path>
                                        <path fill="currentColor" d="M13 8a1 1 0 1 1-2 0 1 1 0 0 1 2 0Z"></path>
                                    </svg>
                                    <span class="c-tooltip__bubble" role="tooltip">Typical cost structure, e.g. a percentage of assets under management (AUM) or a flat fee.</span>
                                </span>
                            </th>
                            <th scope="col">
                                Rating
                                <span class="c-tooltip" tabindex="0" role="button" aria-label="More info about rating">
                                    <svg class="c-tooltip__icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
                                        <path fill="currentColor" fill-rule="evenodd" d="M12 20.5a8.5 8.5 0 1 0 0-17 8.5 8.5 0 0 0 0 17Zm0 1.5c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10Z" clip-rule="evenodd"></path>
                                        <path fill="currentColor" fill-rule="evenodd" d="M12 10.25a.75.75 0 0 1 .75.75v5a.75.75 0 0 1-1.5 0v-5a.75.75 0 0 1 .75-.75Z" clip-rule="evenodd"></path>
                                        <path fill="currentColor" d="M13 8a1 1 0 1 1-2 0 1 1 0 0 1 2 0Z"></path>
                                    </svg>
                                    <span class="c-tooltip__bubble" role="tooltip">Our editorial score out of 5, based on fiduciary status, credentials, and client reviews.</span>
                                </span>
                            </th>
                            <th scope="col" class="u-align-right">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php while ( have_rows( 'advisors_list' ) ) : the_row(); 
                            $name      = get_sub_field( 'firm_name' );
                            $location  = get_sub_field( 'location' );
                            $services  = get_sub_field( 'services' );
                            $specialty = get_sub_field( 'specialty' );
                            $fees      = get_sub_field( 'fees' );
                            $rating    = get_sub_field( 'rating_score' );
                            $cta_url   = get_sub_field( 'cta_url' );
                            
                            $formatted_rating = $rating ? number_format( (float)$rating, 1, '.', '' ) : '0.0';
                        ?>
                            <tr class="c-comparison__row">
                                
                                <td class="c-comparison__cell c-comparison__cell--identity u-align-left" data-label="Firm">
                                    <div class="c-comparison__identity">
                                        <div class="c-comparison__name"><?php echo esc_html( $name ); ?></div>
                                        <div class="c-comparison__meta"><?php echo esc_html( $location ); ?></div>
                                    </div>
                                </td>

                                <td class="c-comparison__cell c-comparison__cell--offerings u-align-left" data-label="Offerings">
                                    <div class="c-comparison__services"><?php echo esc_html( $services ); ?></div>
                                    <?php if ( $specialty ) : ?>
                                        <div class="c-comparison__badge"><?php echo esc_html( $specialty ); ?></div>
                                    <?php endif; ?>
                                </td>

                                <td class="c-comparison__cell c-comparison__cell--fees" data-label="Fees">
                                    <span class="c-comparison__fee-value"><?php echo esc_html( $fees ); ?></span>
                                </td>

                                <td class="c-comparison__cell c-comparison__cell--rating" data-label="Rating">
                                    <div class="c-comparison__rating-lockup">
                                        <span class="c-comparison__score"><?php echo esc_html( $formatted_rating ); ?></span>
                                        <div class="c-comparison__stars" aria-hidden="true">
                                            <div class="c-comparison__stars-fill" style="width: <?php echo (float)$rating * 20; ?>%;">★★★★★</div>
                                            <div class="c-comparison__stars-empty">★★★★★</div>
                                        </div>
                                    </div>
                                </td>

                                <td class="c-comparison__cell c-comparison__cell--action" data-label="Action">
                                    <?php if ( $cta_url ) : ?>
                                        <a href="<?php echo esc_url( $cta_url ); ?>" class="btn small" target="_blank" rel="noopener noreferrer">
                                            Visit Site
                                        </a>
                                    <?php else : ?>
                                        <span class="c-comparison__placeholder-btn">View Options</span>
                                    <?php endif; ?>
                                </td>

                            </tr>
                        <?php endwhile; ?>
                    </tbody>

                </table>
            </div>
        <?php endif; ?>

    </div>
</section>