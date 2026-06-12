<?php
$section_title = get_sub_field( 'section_title' );
$faq_items     = get_sub_field( 'faq_items' );

if ( ! empty( $faq_items ) ) : 
    $schema_questions = [];
?>

<section class="c-faq">

    <div class="container container--narrow">
        
        <?php if ( $section_title ) : ?>
            <h2 class="section-heading"><?php echo $section_title; ?></h2>
        <?php endif; ?>

        <div class="c-faq__accordion-group">
            <?php 
            foreach ( $faq_items as $item ) : 
                $question = $item['question'];
                $answer   = $item['answer'];
                
                if ( empty( $question ) || empty( $answer ) ) {
                    continue;
                }

                $schema_questions[] = [
                    '@type'          => 'Question',
                    'name'           => strip_tags( $question ),
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text'  => wp_strip_all_tags( $answer )
                    ]
                ];
            ?>
                <details class="c-faq__item">
                    <summary class="c-faq__trigger">
                        <span class="c-faq__question-text"><?php echo esc_html( $question ); ?></span>
                        <span class="c-faq__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                        </span>
                    </summary>
                    <div class="c-faq__content">
                        <div class="c-faq__body text-block">
                            <?php echo wp_kses_post( $answer ); ?>
                        </div>
                    </div>
                </details>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<?php 
    if ( ! empty( $schema_questions ) ) :
        $faq_schema = [
            '@context'   => 'https://schema.org',
            '@type'      => 'FAQPage',
            'mainEntity' => $schema_questions
        ];
        ?>
        <script type="application/ld+json">
        <?php echo json_encode( $faq_schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ); ?>
        </script>
        <?php 
    endif; 

endif; ?>