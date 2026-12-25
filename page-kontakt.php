
<?php
/**
 * Template Name: Kontakt
 *
 * @package FlowYoga
 */

get_header();

$blocks = parse_blocks( get_post_field( 'post_content', get_queried_object_id() ) );

$contact_hero = '';
$contact_heading = '';

foreach ( $blocks as $block ) {
    $anchor = $block['attrs']['anchor'] ?? '';

    if ( 'contact-hero-content' === $anchor ) {
        foreach ( $block['innerBlocks'] as $inner_block ) {
            $contact_hero .= render_block( $inner_block );
        }
    }

    if ( 'contact-form-heading' === $anchor ) {
        foreach ( $block['innerBlocks'] as $inner_block ) {
            $contact_heading .= render_block( $inner_block );
        }
    }
}
?>

<main id="primary" class="site-main">

    <section class="contact-hero">
        <div class="contact-hero__inner">
            <div class="contact-hero__content">

        <?php
            $contact_hero = preg_replace_callback(
                '/<(p|h1)\b([^>]*)>/',
                function ( $matches ) {
                    static $paragraph_count = 0;

                    if ( 'h1' === $matches[1] ) {
                        $class = 'contact-hero__title';
                    } else {
                        $class = 0 === $paragraph_count
                            ? 'contact-hero__eyebrow'
                            : 'contact-hero__text';

                        $paragraph_count++;
                    }

                    $attributes = $matches[2];

                    if ( preg_match( '/\bclass=(["\'])(.*?)\1/', $attributes, $class_match ) ) {
                        $new_class = trim( $class . ' ' . $class_match[2] );

                        $attributes = preg_replace(
                            '/\bclass=(["\']).*?\1/',
                            'class="' . esc_attr( $new_class ) . '"',
                            $attributes,
                            1
                        );
                    } else {
                        $attributes .= ' class="' . esc_attr( $class ) . '"';
                    }

                    return '<' . $matches[1] . $attributes . '>';
                },
                $contact_hero
            );

            echo $contact_hero; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        ?>

            </div>
        </div>
    </section>

    <section class="contact-form">
        <div class="contact-form__inner">

           <?php
            $contact_heading = preg_replace_callback(
                '/<p\b([^>]*)>/',
                function ( $matches ) {
                    $attributes = $matches[1];

                    if ( preg_match( '/\bclass=(["\'])(.*?)\1/', $attributes, $class_match ) ) {
                        $new_class = trim( 'contact-form__signature ' . $class_match[2] );

                        $attributes = preg_replace(
                            '/\bclass=(["\']).*?\1/',
                            'class="' . esc_attr( $new_class ) . '"',
                            $attributes,
                            1
                        );
                    } else {
                        $attributes .= ' class="contact-form__signature"';
                    }

                    return '<p' . $attributes . '>';
                },
                $contact_heading,
                1
            );

            echo $contact_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            ?>

            <?php echo do_shortcode('[wpforms id="78" title="false"]'); ?>

        </div>
    </section>

</main>

<?php get_footer(); ?>
