<?php
/**
 * Template Part: Comparison Table Horizontal
 *
 * Layout Slug: comparison_table_horizontal
 */

$table_title = get_sub_field( 'table_section_title' );

$advisors = array();
if ( have_rows( 'advisors_list' ) ) {
    $i = 0;
    while ( have_rows( 'advisors_list' ) ) : the_row();
        $i++;
        $rating = get_sub_field( 'rating_score' );
        $advisors[] = array(
            'id'        => $i,
            'name'      => (string) get_sub_field( 'firm_name' ),
            'location'  => (string) get_sub_field( 'location' ),
            'services'  => (string) get_sub_field( 'services' ),
            'specialty' => (string) get_sub_field( 'specialty' ),
            'fees'      => (string) get_sub_field( 'fees' ),
            'rating'    => $rating ? number_format( (float) $rating, 1, '.', '' ) : '0.0',
            'cta_url'   => (string) get_sub_field( 'cta_url' ),
        );
    endwhile;
}

if ( empty( $advisors ) ) {
    return;
}

$visible_limit = 3;

if ( ! function_exists( 'dice_firm_initials' ) ) {
    function dice_firm_initials( $name ) {
        $name  = trim( $name );
        if ( '' === $name ) {
            return '?';
        }
        $words = preg_split( '/\s+/', $name );
        if ( count( $words ) >= 2 ) {
            return strtoupper( mb_substr( $words[0], 0, 1 ) . mb_substr( $words[1], 0, 1 ) );
        }
        return strtoupper( mb_substr( $name, 0, 2 ) );
    }
}

if ( ! function_exists( 'dice_platform_cell_class' ) ) {
    function dice_platform_cell_class( $index, $visible_limit ) {
        return $index >= $visible_limit ? 'is-hidden' : '';
    }
}

$info_icon = function ( $tip, $label = 'More info' ) {
    ob_start(); ?>
    <span class="c-tooltip" tabindex="0" role="button" aria-label="<?php echo esc_attr( $label ); ?>">
        <svg class="c-tooltip__icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
            <path fill="currentColor" fill-rule="evenodd" d="M12 20.5a8.5 8.5 0 1 0 0-17 8.5 8.5 0 0 0 0 17Zm0 1.5c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10Z" clip-rule="evenodd"></path>
            <path fill="currentColor" fill-rule="evenodd" d="M12 10.25a.75.75 0 0 1 .75.75v5a.75.75 0 0 1-1.5 0v-5a.75.75 0 0 1 .75-.75Z" clip-rule="evenodd"></path>
            <path fill="currentColor" d="M13 8a1 1 0 1 1-2 0 1 1 0 0 1 2 0Z"></path>
        </svg>
        <span class="c-tooltip__bubble" role="tooltip"><?php echo esc_html( $tip ); ?></span>
    </span>
    <?php
    return ob_get_clean();
};
?>

<section class="c-comparison-horizontal">
    <div class="container">

        <?php if ( $table_title ) : ?>
            <h2 class="section-heading"><?php echo $table_title; ?></h2>
        <?php endif; ?>

        <div class="promo-compare-wrap">
            <div class="comparison-table-scroll-container">
                <div class="comparison-table-scroll-wrap">
                    <div class="table-responsive">
                        <table class="comparison-table table" role="table" aria-label="Firm comparison table">

                            <colgroup>
                                <col class="col-label">
                                <?php foreach ( $advisors as $index => $advisor ) : ?>
                                    <col class="col-p <?php echo esc_attr( dice_platform_cell_class( $index, $visible_limit ) ); ?>" data-platform-col="<?php echo esc_attr( $advisor['id'] ); ?>">
                                <?php endforeach; ?>
                            </colgroup>

                            <thead>
                                <tr class="platform-row">
                                    <th class="label-th" scope="col">
                                        <div class="label-th-inner">
                                            <button class="label-add-btn" type="button" aria-haspopup="true" aria-expanded="false" aria-label="Add advisor to compare">
                                                <span class="label-add-icon"><span>+</span></span>
                                                <span class="label-add-text">Add Advisor</span>
                                            </button>
                                        </div>
                                    </th>
                                    <?php foreach ( $advisors as $index => $advisor ) : ?>
                                        <th scope="col" data-platform="<?php echo esc_attr( $advisor['id'] ); ?>" class="advisor-name-cell <?php echo esc_attr( dice_platform_cell_class( $index, $visible_limit ) ); ?>">
                                            <div class="ph-card">
                                                <div class="ph-logo">
                                                    <span class="ph-logo-custom-name"><?php echo esc_html( dice_firm_initials( $advisor['name'] ) ); ?></span>
                                                </div>
                                                <span class="ph-sublabel"><?php echo esc_html( $advisor['name'] ); ?></span>
                                                <button class="ph-remove-btn" type="button" data-remove="<?php echo esc_attr( $advisor['id'] ); ?>" title="Remove <?php echo esc_attr( $advisor['name'] ); ?>" aria-label="Remove <?php echo esc_attr( $advisor['name'] ); ?>">&#10005;</button>
                                            </div>
                                        </th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>

                            <tbody>

                                <tr data-row="compare">
                                    <td class="row-label"><div class="row-label-inner">Compare</div></td>
                                    <?php foreach ( $advisors as $index => $advisor ) : ?>
                                        <td data-platform="<?php echo esc_attr( $advisor['id'] ); ?>" class="<?php echo esc_attr( dice_platform_cell_class( $index, $visible_limit ) ); ?>">
                                            <label class="pin-wrap">
                                                <input type="checkbox" class="pin-cb" data-platform="<?php echo esc_attr( $advisor['id'] ); ?>" aria-label="Pin <?php echo esc_attr( $advisor['name'] ); ?>">
                                                <span>Pin</span>
                                            </label>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>

                                <tr data-row="location">
                                    <td class="row-label"><div class="row-label-inner">Location</div></td>
                                    <?php foreach ( $advisors as $index => $advisor ) : ?>
                                        <td data-platform="<?php echo esc_attr( $advisor['id'] ); ?>" class="<?php echo esc_attr( dice_platform_cell_class( $index, $visible_limit ) ); ?>">
                                            <?php if ( $advisor['location'] ) : ?>
                                                <?php echo esc_html( $advisor['location'] ); ?>
                                            <?php else : ?>
                                                <span class="cell-dash">&mdash;</span>
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>

                                <tr data-row="services">
                                    <td class="row-label">
                                        <div class="row-label-inner">
                                            Services
                                            <?php echo $info_icon( 'The financial services each firm offers and the client niche they focus on.' ); ?>
                                        </div>
                                    </td>
                                    <?php foreach ( $advisors as $index => $advisor ) : ?>
                                        <td data-platform="<?php echo esc_attr( $advisor['id'] ); ?>" class="<?php echo esc_attr( dice_platform_cell_class( $index, $visible_limit ) ); ?>">
                                            <?php if ( $advisor['services'] ) : ?>
                                                <?php echo esc_html( $advisor['services'] ); ?>
                                            <?php else : ?>
                                                <span class="cell-dash">&mdash;</span>
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>

                                <tr data-row="specialty">
                                    <td class="row-label"><div class="row-label-inner">Specialty</div></td>
                                    <?php foreach ( $advisors as $index => $advisor ) : ?>
                                        <td data-platform="<?php echo esc_attr( $advisor['id'] ); ?>" class="<?php echo esc_attr( dice_platform_cell_class( $index, $visible_limit ) ); ?>">
                                            <?php if ( $advisor['specialty'] ) : ?>
                                                <?php echo esc_html( $advisor['specialty'] ); ?>
                                            <?php else : ?>
                                                <span class="cell-dash">&mdash;</span>
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>

                                <tr data-row="fees">
                                    <td class="row-label">
                                        <div class="row-label-inner">
                                            Fees
                                            <?php echo $info_icon( 'Typical cost structure, e.g. a percentage of assets under management (AUM) or a flat fee.' ); ?>
                                        </div>
                                    </td>
                                    <?php foreach ( $advisors as $index => $advisor ) : ?>
                                        <td data-platform="<?php echo esc_attr( $advisor['id'] ); ?>" class="<?php echo esc_attr( dice_platform_cell_class( $index, $visible_limit ) ); ?>">
                                            <?php if ( $advisor['fees'] ) : ?>
                                                <?php echo esc_html( $advisor['fees'] ); ?>
                                            <?php else : ?>
                                                <span class="cell-dash">&mdash;</span>
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>

                                <tr data-row="rating">
                                    <td class="row-label">
                                        <div class="row-label-inner">
                                            Rating
                                            <?php echo $info_icon( 'Our editorial score out of 5, based on fiduciary status, credentials, and client reviews.' ); ?>
                                        </div>
                                    </td>
                                    <?php foreach ( $advisors as $index => $advisor ) : ?>
                                        <td data-platform="<?php echo esc_attr( $advisor['id'] ); ?>" class="<?php echo esc_attr( dice_platform_cell_class( $index, $visible_limit ) ); ?>">
                                            <div class="star-rating">
                                                <span class="star-icon">&#9733;</span>
                                                <?php echo esc_html( $advisor['rating'] ); ?>/5
                                            </div>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>

                                <tr data-row="cta" class="cta-row">
                                    <td class="row-label"></td>
                                    <?php foreach ( $advisors as $index => $advisor ) : ?>
                                        <td data-platform="<?php echo esc_attr( $advisor['id'] ); ?>" class="<?php echo esc_attr( dice_platform_cell_class( $index, $visible_limit ) ); ?>">
                                            <?php if ( $advisor['cta_url'] ) : ?>
                                                <div>
                                                    <a href="<?php echo esc_url( $advisor['cta_url'] ); ?>" class="btn small" rel="nofollow noopener noreferrer" target="_blank">Visit Site</a>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>

                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
