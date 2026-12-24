
<?php
/**
 * Template Name: Webbshop
 *
 * @package FlowYoga
 */

get_header();

$blocks = parse_blocks( get_post_field( 'post_content', get_queried_object_id() ) );

$shop_hero = '';
$shop_heading = '';

foreach ( $blocks as $block ) {
    $anchor = $block['attrs']['anchor'] ?? '';

    if ( 'shop-hero-content' === $anchor ) {
        foreach ( $block['innerBlocks'] as $inner_block ) {
            $shop_hero .= render_block( $inner_block );
        }
    }

    if ( 'shop-products-heading' === $anchor ) {
        foreach ( $block['innerBlocks'] as $inner_block ) {
            $shop_heading .= render_block( $inner_block );
        }
    }
}
?>

<main id="primary" class="site-main">

    <section class="shop-hero">
        <div class="shop-hero__inner">

            <div class="shop-hero__content">

                <?php
                $shop_hero = preg_replace(
                    '/<p\b/',
                    '<p class="shop-hero__eyebrow"',
                    $shop_hero,
                    1
                );

                $shop_hero = preg_replace(
                    '/<h1\b/',
                    '<h1 class="shop-hero__title"',
                    $shop_hero,
                    1
                );

                echo $shop_hero; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                ?>

            </div>

        </div>
    </section>

    <section class="shop-products">
        <div class="shop-products__inner">

            <?php
            $shop_heading = preg_replace(
                '/<h2\b/',
                '<h2 class="shop-products__title"',
                $shop_heading,
                1
            );

            echo $shop_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            ?>

            <?php
            echo do_shortcode('[products limit="4" columns="4" category="yogautrustning" orderby="date" order="ASC"]');
            ?>

        </div>
    </section>

</main>

<?php get_footer(); ?>
