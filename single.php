
<?php
/**
 * Template for displaying single posts.
 *
 * @package FlowYoga
 */

get_header();
?>

<main id="primary" class="site-main">

    <?php while ( have_posts() ) : ?>
        <?php
        the_post();

        $event_date = get_post_meta(
            get_the_ID(),
            '_flow_yoga_event_date',
            true
        );
        ?>

        <article class="single-event">

            <div class="single-event__inner">

                <a class="single-event__back" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                    ← Tillbaka till startsidan
                </a>

                <header class="single-event__header">
                    <h1 class="single-event__title">
                        <?php the_title(); ?>
                    </h1>

                    <?php if ( $event_date ) : ?>
                        <p class="single-event__date">
                            <?php
                            echo esc_html(
                                wp_date( 'j F Y', strtotime( $event_date ) )
                            );
                            ?>
                        </p>
                    <?php endif; ?>
                </header>

                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="single-event__image">
                        <?php the_post_thumbnail( 'large' ); ?>
                    </div>
                <?php endif; ?>

                <div class="single-event__content">
                    <?php the_content(); ?>
                </div>

            </div>

        </article>

    <?php endwhile; ?>

</main>

<?php get_footer(); ?>
