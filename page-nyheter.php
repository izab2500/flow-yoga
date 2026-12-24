
<?php
/**
 * Template Name: Nyheter
 *
 * @package FlowYoga
 */

get_header();

$blocks = parse_blocks( get_post_field( 'post_content', get_queried_object_id() ) );

$news_hero = '';
$news_heading = '';

foreach ( $blocks as $block ) {
    $anchor = $block['attrs']['anchor'] ?? '';

    if ( 'news-hero-content' === $anchor ) {
        foreach ( $block['innerBlocks'] as $inner_block ) {
            $news_hero .= render_block( $inner_block );
        }
    }

    if ( 'news-posts-heading' === $anchor ) {
        foreach ( $block['innerBlocks'] as $inner_block ) {
            $news_heading .= render_block( $inner_block );
        }
    }
}
?>

<main id="primary" class="site-main">

    <section class="news-hero">
        <div class="news-hero__inner">
            <div class="news-hero__content">

                <?php
                $news_hero = preg_replace(
                    '/<p\b/',
                    '<p class="news-hero__eyebrow"',
                    $news_hero,
                    1
                );

                $news_hero = preg_replace(
                    '/<h1\b/',
                    '<h1 class="news-hero__title"',
                    $news_hero,
                    1
                );

                $news_hero = preg_replace(
                    '/<p\b/',
                    '<p class="news-hero__text"',
                    $news_hero,
                    1
                );

                echo $news_hero; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                ?>

            </div>
        </div>
    </section>

    <section class="news-posts">
        <div class="news-posts__inner">

            <div class="news-posts__header">

                <?php
                $news_heading = preg_replace(
                    '/<p\b/',
                    '<p class="news-posts__eyebrow"',
                    $news_heading,
                    1
                );

                $news_heading = preg_replace(
                    '/<h2\b/',
                    '<h2 class="news-posts__title"',
                    $news_heading,
                    1
                );

                echo $news_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                ?>

            </div>

            <?php
            $news_query = new WP_Query(array(
                'post_type'      => 'post',
                'posts_per_page' => 6,
                'post_status'    => 'publish',
            ));
            ?>

            <?php if ($news_query->have_posts()) : ?>

                <div class="news-posts__grid">

                    <?php while ($news_query->have_posts()) : $news_query->the_post(); ?>

                        <article <?php post_class('news-card'); ?>>

                            <a class="news-card__link" href="<?php the_permalink(); ?>">

                                <?php if (has_post_thumbnail()) : ?>
                                    <div class="news-card__image">
                                        <?php the_post_thumbnail('large'); ?>
                                    </div>
                                <?php endif; ?>

                                <div class="news-card__content">

                                    <div class="news-card__meta">
                                        <?php
                                        $categories = get_the_category();

                                        if (!empty($categories)) :
                                            ?>
                                            <span class="news-card__category">
                                                <?php echo esc_html($categories[0]->name); ?>
                                            </span>
                                        <?php endif; ?>

                                        <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                                            <?php echo esc_html(get_the_date()); ?>
                                        </time>
                                    </div>

                                    <h3 class="news-card__title">
                                        <?php the_title(); ?>
                                    </h3>

                                    <p class="news-card__excerpt">
                                        <?php echo esc_html(get_the_excerpt()); ?>
                                    </p>

                                    <span class="news-card__read-more">
                                        Läs mer
                                    </span>

                                </div>

                            </a>

                        </article>

                    <?php endwhile; ?>

                </div>

            <?php else : ?>

                <p class="news-posts__empty">
                    Just nu finns det inga publicerade nyheter.
                    Titta gärna in igen snart!
                </p>

            <?php endif; ?>

            <?php wp_reset_postdata(); ?>

        </div>
    </section>

</main>

<?php get_footer(); ?>
