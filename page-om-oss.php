
<?php
/**
 * Template for the About page.
 *
 * @package FlowYoga
 */

get_header();

while ( have_posts() ) :
    the_post();

    $blocks = parse_blocks( get_the_content() );
    $content = array();

    foreach ( $blocks as $block ) {
        $anchor = $block['attrs']['anchor'] ?? '';

        if ( $anchor ) {
            $content[ $anchor ] = render_block( $block );
        }
    }
?>

<main id="primary" class="site-main">

    <!-- About hero section -->
    <section class="about-hero">
        <div class="about-hero__inner">

            <div class="about-hero__content">
                <?php echo $content['about-hero'] ?? ''; ?>
            </div>

            <div class="about-hero__image">
                <?php
                echo wp_get_attachment_image(
                    47,
                    'large',
                    false,
                    array(
                        'class' => 'about-hero__photo',
                    )
                );
                ?>
            </div>

        </div>
    </section>

    <!-- Values section -->
    <section class="about-values">
        <div class="about-values__inner">
            <?php echo $content['about-values'] ?? ''; ?>
        </div>
    </section>

    <!-- Team section -->
    <section class="about-team">
        <div class="about-team__inner">

            <div class="about-team__heading">
            <?php
                $team_heading = $content['about-team-heading'] ?? '';

                $team_heading = preg_replace_callback(
                    '/<(h2|p)\b([^>]*)>/',
                    function ( $matches ) {
                        $class = 'h2' === $matches[1]
                            ? 'about-team__title'
                            : 'about-team__intro';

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
                    $team_heading
                );

                echo $team_heading;
            ?>
        </div>

            <div class="about-team__grid">

                <article class="team-card">
                    <div class="team-card__image">
                        <?php
                        echo wp_get_attachment_image(
                            48,
                            'large',
                            false,
                            array(
                                'class' => 'team-card__photo',
                            )
                        );
                        ?>
                    </div>

                    <div class="team-card__content">
                         <h3 class="team-card__name">Emma Andersson</h3>
                        <p class="team-card__role">Hatha- och stärkande yoga</p>
                    </div>
                </article>

                <article class="team-card">
                    <div class="team-card__image">
                        <?php
                        echo wp_get_attachment_image(
                            49,
                            'large',
                            false,
                            array(
                                'class' => 'team-card__photo',
                            )
                        );
                        ?>
                    </div>

                    <div class="team-card__content">
                        <h3 class="team-card__name">Sara Svensson</h3>
                        <p class="team-card__role">Vinyasa- och yin yoga</p>
                    </div>
                </article>

            </div>
        </div>
    </section>

    <!-- Studio section -->
    <section class="about-studio">
        <div class="about-studio__inner">

            <div class="about-studio__content">
                <?php echo $content['about-studio'] ?? ''; ?>
            </div>

            <div class="about-studio__image">
                <?php
                echo wp_get_attachment_image(
                    50,
                    'large',
                    false,
                    array(
                        'class' => 'about-studio__photo',
                    )
                );
                ?>
            </div>

        </div>
    </section>

</main>

<?php
endwhile;

get_footer();
