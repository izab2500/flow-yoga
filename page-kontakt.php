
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
                $contact_hero = preg_replace(
                    '/<p\b/',
                    '<p class="contact-hero__eyebrow"',
                    $contact_hero,
                    1
                );

                $contact_hero = preg_replace(
                    '/<h1\b/',
                    '<h1 class="contact-hero__title"',
                    $contact_hero,
                    1
                );

                $contact_hero = preg_replace(
                    '/<p\b/',
                    '<p class="contact-hero__text"',
                    $contact_hero,
                    1
                );

                echo $contact_hero; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                ?>

            </div>
        </div>
    </section>

    <section class="contact-form">
        <div class="contact-form__inner">

            <?php
            $contact_heading = preg_replace(
                '/<p\b/',
                '<p class="contact-form__signature"',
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
