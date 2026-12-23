
<?php
/**
 * Template Name: Undersida med bild
 * Template Post Type: page
 *
 * @package FlowYoga
 */

get_header();
?>

<main id="primary" class="site-main">

    <?php
    while ( have_posts() ) :
        the_post();
    ?>

        <article <?php post_class( 'page-content' ); ?>>

            <header class="page-content__header">
                <h1><?php the_title(); ?></h1>
            </header>

            <?php if ( has_post_thumbnail() ) : ?>
                <div class="page-content__image">
                    <?php the_post_thumbnail( 'large' ); ?>
                </div>
            <?php endif; ?>

            <div class="page-content__body">
                <?php the_content(); ?>
            </div>

        </article>

    <?php endwhile; ?>

</main>

<?php get_footer(); ?>
