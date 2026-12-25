
<?php
/**
 * Schema and booking page template.
 *
 * @package FlowYoga
 */

get_header();

$blocks = parse_blocks( get_post_field( 'post_content', get_queried_object_id() ) );
$booking_hero = '';

foreach ( $blocks as $block ) {
    if ( ( $block['attrs']['anchor'] ?? '' ) === 'booking-hero-content' ) {
        foreach ( $block['innerBlocks'] as $inner_block ) {
            $booking_hero .= render_block( $inner_block );
        }
        break;
    }
}
?>

<main id="primary" class="site-main">

    <!-- Booking hero section -->
    <section class="booking-hero">
        <div class="booking-hero__inner">

           <?php
            $booking_hero = preg_replace_callback(
                '/<(p|h1)\b([^>]*)>/',
                function ( $matches ) {
                    static $paragraph_count = 0;

                    if ( 'h1' === $matches[1] ) {
                        $class = 'booking-hero__title';
                    } else {
                        $class = 0 === $paragraph_count
                            ? 'booking-hero__eyebrow'
                            : 'booking-hero__text';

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
                $booking_hero
            );

            echo $booking_hero; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        ?>

        </div>
    </section>

    
    <div class="booking-timetable">
        <?php
        $timetable_content = '';

        foreach ( $blocks as $block ) {
            if ( ( $block['attrs']['anchor'] ?? '' ) !== 'booking-hero-content' ) {
                $timetable_content .= render_block( $block );
            }
        }

        $timetable_content = preg_replace( '/<p>\s*(\[gbclass\b.*?\])\s*<\/p>/s', '$1', $timetable_content );

        echo do_shortcode( $timetable_content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        ?>
    </div>

</main>

<?php get_footer(); ?>
