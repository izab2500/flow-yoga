
<?php
/**
 * Template for the Yoga & Classes page.
 *
 * @package FlowYoga
 */

get_header();

/**
 * Get Gutenberg content by HTML anchor.
 */
$blocks = parse_blocks( get_post_field( 'post_content', get_queried_object_id() ) );
$content = array();

foreach ( $blocks as $block ) {
    $anchor = $block['attrs']['anchor'] ?? '';

    if ( $anchor ) {
        $content[ $anchor ] = render_block( $block );
    }
}

/**
 * Add a CSS class to a specific HTML tag.
 */
$add_class = static function ( $html, $tag, $class ) {
    return preg_replace_callback(
        '/<' . preg_quote( $tag, '/' ) . '\b([^>]*)>/',
        static function ( $matches ) use ( $tag, $class ) {
            $attributes = $matches[1];

            if ( preg_match( '/\bclass=(["\'])(.*?)\1/', $attributes, $class_match ) ) {
                $new_classes = trim( $class_match[2] . ' ' . $class );

                $attributes = preg_replace(
                    '/\bclass=(["\'])(.*?)\1/',
                    'class="' . esc_attr( $new_classes ) . '"',
                    $attributes,
                    1
                );
            } else {
                $attributes .= ' class="' . esc_attr( $class ) . '"';
            }

            return '<' . $tag . $attributes . '>';
        },
        $html
    );
};
?>

<main id="primary" class="site-main">

    <!-- Yoga classes hero section -->
    <section class="yoga-hero">
        <div class="yoga-hero__inner">

            <div class="yoga-hero__content">

                <?php
                $hero_content = $content['yoga-hero-content'] ?? '';

                $hero_content = $add_class( $hero_content, 'p', 'yoga-hero__eyebrow' );
                $hero_content = $add_class( $hero_content, 'h1', 'yoga-hero__title' );
                $hero_content = $add_class( $hero_content, 'p', 'yoga-hero__text' );

                echo $hero_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                ?>

                <a class="button button--primary" href="<?php echo esc_url( home_url( '/schema-bokning/' ) ); ?>">
                    Se schema &amp; boka
                </a>

            </div>

        </div>
    </section>


    <!-- Yoga styles section -->
    <section class="yoga-classes">
        <div class="yoga-classes__inner">

            <div class="yoga-classes__heading">
                <?php
                $classes_heading = $content['yoga-classes-heading'] ?? '';

                $classes_heading = $add_class( $classes_heading, 'p', 'yoga-classes__eyebrow' );
                $classes_heading = $add_class( $classes_heading, 'h2', 'yoga-classes__title' );

                echo $classes_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                ?>
            </div>

            <div class="yoga-classes__grid">

                <article class="yoga-class-card">
                    <div class="yoga-class-card__image">
                        <?php
                        echo wp_get_attachment_image(
                            51,
                            'large',
                            false,
                            array( 'class' => 'yoga-class-card__photo' )
                        );
                        ?>
                    </div>

                    <div class="yoga-class-card__content">
                        <?php
                        $hatha_content = $content['yoga-class-hatha'] ?? '';

                        $hatha_content = $add_class( $hatha_content, 'h3', 'yoga-class-card__title' );
                        $hatha_content = $add_class( $hatha_content, 'p', 'yoga-class-card__text' );

                        echo $hatha_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                        ?>
                    </div>
                </article>

                <article class="yoga-class-card">
                    <div class="yoga-class-card__image">
                        <?php
                        echo wp_get_attachment_image(
                            52,
                            'large',
                            false,
                            array( 'class' => 'yoga-class-card__photo' )
                        );
                        ?>
                    </div>

                    <div class="yoga-class-card__content">
                        <?php
                        $vinyasa_content = $content['yoga-class-vinyasa'] ?? '';

                        $vinyasa_content = $add_class( $vinyasa_content, 'h3', 'yoga-class-card__title' );
                        $vinyasa_content = $add_class( $vinyasa_content, 'p', 'yoga-class-card__text' );

                        echo $vinyasa_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                        ?>
                    </div>
                </article>

                <article class="yoga-class-card">
                    <div class="yoga-class-card__image">
                        <?php
                        echo wp_get_attachment_image(
                            53,
                            'large',
                            false,
                            array( 'class' => 'yoga-class-card__photo' )
                        );
                        ?>
                    </div>

                    <div class="yoga-class-card__content">
                        <?php
                        $yin_content = $content['yoga-class-yin'] ?? '';

                        $yin_content = $add_class( $yin_content, 'h3', 'yoga-class-card__title' );
                        $yin_content = $add_class( $yin_content, 'p', 'yoga-class-card__text' );

                        echo $yin_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                        ?>
                    </div>
                </article>

            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>
