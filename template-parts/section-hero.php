<?php
$hero_title        = get_sub_field( 'hero_headline' );
$hero_subheadline  = get_sub_field( 'hero_subheadline' );
$hero_cta_text     = get_sub_field( 'cta_button_text' );
$hero_cta_url      = get_sub_field( 'cta_destination_url' );
$hero_image        = get_sub_field( 'hero_image' ); 
?>

<section class="c-hero">

    <div class="c-hero__media">
        <?php if ( ! empty( $hero_image ) ) : ?>
            <img
                src="<?php echo esc_url( $hero_image['url'] ); ?>"
                alt="<?php echo esc_attr( $hero_image['alt'] ?: $hero_title ); ?>"
                class="c-hero__img"
                <?php if ( ! empty( $hero_image['width'] ) && ! empty( $hero_image['height'] ) ) : ?>
                width="<?php echo esc_attr( $hero_image['width'] ); ?>"
                height="<?php echo esc_attr( $hero_image['height'] ); ?>"
                <?php endif; ?>
                decoding="async"
                loading="eager"
            />
        <?php else : ?>
            <div class="c-hero__placeholder"></div>
        <?php endif; ?>
    </div>

    
        
        <div class="c-hero__layout">
            
            <div class="container">

                <div class="c-hero__content">

                    <?php
                    $breadcrumbs = array(
                        array( 'label' => 'Home',                          'url' => home_url( '/' ) ),
                        array( 'label' => 'Personal Finance',              'url' => home_url( '#' ) ),
                        array( 'label' => 'Financial Advisors California',  'url' => false ),
                    );
                    ?>

                    <nav class="c-breadcrumbs" aria-label="Breadcrumb">
                        <ol class="c-breadcrumbs__list">
                            <?php foreach ( $breadcrumbs as $i => $crumb ) : ?>
                                <li class="c-breadcrumbs__item">
                                    <?php if ( $crumb['url'] ) : ?>
                                        <a class="c-breadcrumbs__link" href="<?php echo esc_url( $crumb['url'] ); ?>">
                                            <?php if ( 0 === $i ) : ?>
                                                <svg class="c-breadcrumbs__home-icon" focusable="false" aria-hidden="true" viewBox="0 0 24 24"><path fill="currentColor" d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"></path></svg>
                                                <span class="screen-reader-text"><?php echo esc_html( $crumb['label'] ); ?></span>
                                            <?php else : ?>
                                                <?php echo esc_html( $crumb['label'] ); ?>
                                            <?php endif; ?>
                                        </a>
                                    <?php else : ?>
                                        <span class="c-breadcrumbs__current" aria-current="page"><?php echo esc_html( $crumb['label'] ); ?></span>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    </nav>

                    <?php
                    $breadcrumb_schema = array(
                        '@context'        => 'https://schema.org',
                        '@type'           => 'BreadcrumbList',
                        'itemListElement' => array(),
                    );

                    foreach ( $breadcrumbs as $i => $crumb ) {
                        $list_item = array(
                            '@type'    => 'ListItem',
                            'position' => $i + 1,
                            'name'     => $crumb['label'],
                        );

                        if ( $crumb['url'] ) {
                            $list_item['item'] = $crumb['url'];
                        }

                        $breadcrumb_schema['itemListElement'][] = $list_item;
                    }
                    ?>
                    <script type="application/ld+json">
                    <?php echo wp_json_encode( $breadcrumb_schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ); ?>
                    </script>

                    <?php if ( $hero_title ) : ?>
                        <h1 class="c-hero__title"><?php echo esc_html( $hero_title ); ?></h1>
                    <?php endif; ?>

                    <?php if ( $hero_subheadline ) : ?>
                        <p class="c-hero__subheadline"><?php echo esc_html( $hero_subheadline ); ?></p>
                    <?php endif; ?>

                    <?php if ( $hero_cta_text && $hero_cta_url ) : ?>
                        <div class="c-hero__cta-wrapper">
                            <a href="<?php echo esc_url( $hero_cta_url ); ?>" class="btn inverse c-hero__button">
                                <?php echo esc_html( $hero_cta_text ); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

            </div>

        </div>


   
</section>