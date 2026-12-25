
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
                    $shop_hero = preg_replace_callback(
                        '/<(p|h1)\b([^>]*)>/',
                        function ( $matches ) {
                            $class = 'p' === $matches[1]
                                ? 'shop-hero__eyebrow'
                                : 'shop-hero__title';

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
                        $shop_hero
                    );

                    echo $shop_hero; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
?>

            </div>

        </div>
    </section>

    <section class="shop-products">
        <div class="shop-products__inner">

            <?php
                $shop_heading = preg_replace_callback(
                    '/<h2\b([^>]*)>/',
                    function ( $matches ) {
                        $attributes = $matches[1];

                        if ( preg_match( '/\bclass=(["\'])(.*?)\1/', $attributes, $class_match ) ) {
                            $new_class = trim( 'shop-products__title ' . $class_match[2] );

                            $attributes = preg_replace(
                                '/\bclass=(["\']).*?\1/',
                                'class="' . esc_attr( $new_class ) . '"',
                                $attributes,
                                1
                            );
                        } else {
                            $attributes .= ' class="shop-products__title"';
                        }

                        return '<h2' . $attributes . '>';
                    },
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
