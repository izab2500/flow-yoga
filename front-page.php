
<?php
/**
 * Front page template.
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
 * Add a CSS class to a specific occurrence of an HTML tag.
 */
$add_class = static function ( $html, $tag, $class, $occurrence = 1 ) {
    $count = 0;

    return preg_replace_callback(
        '/<' . preg_quote( $tag, '/' ) . '\b([^>]*)>/',
        static function ( $matches ) use ( $tag, $class, $occurrence, &$count ) {
            $count++;

            if ( $count !== $occurrence ) {
                return $matches[0];
            }

            $attributes = $matches[1];

            if ( preg_match( '/\bclass=(["\'])(.*?)\1/', $attributes, $class_match ) ) {
                $existing_classes = $class_match[2];
                $new_classes      = trim( $existing_classes . ' ' . $class );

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

    <!-- Hero section -->
    <section class="home-hero">
        <div class="home-hero__inner">

            <div class="home-hero__content">
                <?php
                $hero_content = $content['home-hero-content'] ?? '';

                $hero_content = $add_class( $hero_content, 'p', 'home-hero__eyebrow', 1 );
                $hero_content = $add_class( $hero_content, 'h1', 'home-hero__title' );
                $hero_content = $add_class( $hero_content, 'p', 'home-hero__text', 2 );

                $hero_content = preg_replace(
                    '/Finn din balans\.\s*Finn ditt flow\./',
                    'Finn din balans.<span>Finn ditt flow.</span>',
                    $hero_content,
                    1
                );

                echo $hero_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                ?>

                <div class="home-hero__actions">
                    <a class="button button--primary" href="<?php echo esc_url( home_url( '/schema-bokning/' ) ); ?>">
                        Boka en klass
                    </a>

                    <a class="button button--secondary" href="<?php echo esc_url( home_url( '/yoga-klasser/' ) ); ?>">
                        Utforska yoga
                    </a>
                </div>
            </div>

            <div class="home-hero__media">
                <?php
                echo wp_get_attachment_image(
                    31,
                    'large',
                    false,
                    array(
                        'class' => 'home-hero__image',
                    )
                );
                ?>
            </div>

        </div>
    </section>


    <!-- Yoga styles section -->
    <section class="yoga-styles">
        <div class="yoga-styles__inner">

            <div class="yoga-styles__heading">
                <?php
                $yoga_heading = $content['home-yoga-heading'] ?? '';

                $yoga_heading = $add_class( $yoga_heading, 'h2', 'yoga-styles__title' );
                $yoga_heading = $add_class( $yoga_heading, 'p', 'yoga-styles__intro' );

                echo $yoga_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                ?>
            </div>

            <div class="yoga-styles__grid">

                <article class="yoga-card">
                    <?php
                    echo wp_get_attachment_image(
                        32,
                        'large',
                        false,
                        array(
                            'class' => 'yoga-card__image',
                        )
                    );
                    ?>

                    <?php
                    $hatha_content = $content['home-yoga-hatha'] ?? '';

                    $hatha_content = $add_class( $hatha_content, 'h3', 'yoga-card__title' );
                    $hatha_content = $add_class( $hatha_content, 'p', 'yoga-card__text' );

                    echo $hatha_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    ?>

                    <a class="yoga-card__link" href="<?php echo esc_url( home_url( '/yoga-klasser/' ) ); ?>">
                        Läs mer <span aria-hidden="true">→</span>
                    </a>
                </article>

                <article class="yoga-card">
                    <?php
                    echo wp_get_attachment_image(
                        33,
                        'large',
                        false,
                        array(
                            'class' => 'yoga-card__image',
                        )
                    );
                    ?>

                    <?php
                    $vinyasa_content = $content['home-yoga-vinyasa'] ?? '';

                    $vinyasa_content = $add_class( $vinyasa_content, 'h3', 'yoga-card__title' );
                    $vinyasa_content = $add_class( $vinyasa_content, 'p', 'yoga-card__text' );

                    echo $vinyasa_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    ?>

                    <a class="yoga-card__link" href="<?php echo esc_url( home_url( '/yoga-klasser/' ) ); ?>">
                        Läs mer <span aria-hidden="true">→</span>
                    </a>
                </article>

                <article class="yoga-card">
                    <?php
                    echo wp_get_attachment_image(
                        34,
                        'large',
                        false,
                        array(
                            'class' => 'yoga-card__image',
                        )
                    );
                    ?>

                    <?php
                    $yin_content = $content['home-yoga-yin'] ?? '';

                    $yin_content = $add_class( $yin_content, 'h3', 'yoga-card__title' );
                    $yin_content = $add_class( $yin_content, 'p', 'yoga-card__text' );

                    echo $yin_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    ?>

                    <a class="yoga-card__link" href="<?php echo esc_url( home_url( '/yoga-klasser/' ) ); ?>">
                        Läs mer <span aria-hidden="true">→</span>
                    </a>
                </article>

            </div>

        </div>
    </section>


    <!-- About section -->
    <section class="home-about">
        <div class="home-about__inner">

            <div class="home-about__image">
                <?php
                echo wp_get_attachment_image(
                    35,
                    'large',
                    false,
                    array(
                        'class' => 'home-about__photo',
                    )
                );
                ?>
            </div>

            <div class="home-about__content">
                <?php
                $about_content = $content['home-about-content'] ?? '';

                $about_content = $add_class( $about_content, 'h2', 'home-about__title' );
                $about_content = $add_class( $about_content, 'p', 'home-about__text' );

                echo $about_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                ?>

                <a class="button button--primary" href="<?php echo esc_url( home_url( '/om-oss/' ) ); ?>">
                    Läs mer om oss
                </a>
            </div>

        </div>
    </section>


    <!-- Events section -->
    <?php
    $events_query = new WP_Query(
        array(
            'post_type'      => 'post',
            'posts_per_page' => 3,
            'category_name'  => 'evenemang',
            'meta_key'       => '_flow_yoga_event_date',
            'orderby'        => 'meta_value',
            'meta_type'      => 'DATE',
            'order'          => 'ASC',
        )
    );
    ?>

    <?php if ( $events_query->have_posts() ) : ?>
        <section class="home-events">
            <div class="home-events__inner">

                <div class="home-events__heading">
                    <?php
                    $events_heading = $content['home-events-heading'] ?? '';

                    $events_heading = $add_class( $events_heading, 'h2', 'home-events__title' );
                    $events_heading = $add_class( $events_heading, 'p', 'home-events__intro' );

                    echo $events_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    ?>
                </div>

                <div class="home-events__grid">
                    <?php while ( $events_query->have_posts() ) : ?>
                        <?php
                        $events_query->the_post();

                        $event_date = get_post_meta(
                            get_the_ID(),
                            '_flow_yoga_event_date',
                            true
                        );
                        ?>

                        <article class="event-card">

                            <?php
                            if ( has_post_thumbnail() ) {
                                the_post_thumbnail(
                                    'large',
                                    array(
                                        'class' => 'event-card__image',
                                    )
                                );
                            }
                            ?>

                            <div class="event-card__content">
                                <h3 class="event-card__title">
                                    <?php the_title(); ?>
                                </h3>

                                <?php if ( $event_date ) : ?>
                                    <p class="event-card__date">
                                        <?php
                                        echo esc_html(
                                            wp_date(
                                                'j F Y',
                                                strtotime( $event_date )
                                            )
                                        );
                                        ?>
                                    </p>
                                <?php endif; ?>

                                <a
                                    class="button button--primary"
                                    href="<?php echo esc_url( get_permalink() ); ?>"
                                >
                                    Se evenemang
                                </a>
                            </div>

                        </article>
                    <?php endwhile; ?>
                </div>

            </div>
        </section>
    <?php endif; ?>

    <?php wp_reset_postdata(); ?>


    <!-- Booking section -->
    <section class="home-booking">
        <div class="home-booking__inner">

            <?php
            $booking_content = $content['home-booking-content'] ?? '';

            $booking_content = $add_class( $booking_content, 'h2', 'home-booking__title' );
            $booking_content = $add_class( $booking_content, 'p', 'home-booking__text' );

            echo $booking_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            ?>

            <a class="button button--primary" href="<?php echo esc_url( home_url( '/schema-bokning/' ) ); ?>">
                Se schema &amp; boka
            </a>

        </div>
    </section>


    <!-- Community section -->
    <section class="home-community">
        <div class="home-community__inner">

            <?php
            $community_content = $content['home-community-content'] ?? '';

            $community_content = $add_class( $community_content, 'h2', 'home-community__title' );
            $community_content = $add_class( $community_content, 'p', 'home-community__text' );

            echo $community_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            ?>

            <a class="button button--primary" href="<?php echo esc_url( home_url( '/kontakt/' ) ); ?>">
                Kontakta oss
            </a>

        </div>
    </section>

</main>

<?php
get_footer();
