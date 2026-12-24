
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
            $booking_hero = preg_replace(
                '/<p\b/',
                '<p class="booking-hero__eyebrow"',
                $booking_hero,
                1
            );

            $booking_hero = preg_replace(
                '/<h1\b/',
                '<h1 class="booking-hero__title"',
                $booking_hero,
                1
            );

            $booking_hero = preg_replace(
                '/<p\b/',
                '<p class="booking-hero__text"',
                $booking_hero,
                1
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

        echo do_shortcode( $timetable_content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        ?>
    </div>


</main>

<?php get_footer(); ?>
