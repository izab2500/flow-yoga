
<?php
/**
 * Template Name: Nyheter
 *
 * @package FlowYoga
 */

get_header();
?>

<main id="primary" class="site-main">

    <section class="news-hero">
        <div class="news-hero__inner">
            <div class="news-hero__content">
                <p class="news-hero__eyebrow">Senaste nytt</p>

                <h1 class="news-hero__title">
                    Nyheter &amp; inspiration
                </h1>

                <p class="news-hero__text">
                    Ta del av nyheter, inspiration och tips från Flow Yoga.
                    Här hittar du det senaste från vår yogastudio.
                </p>
            </div>
        </div>
    </section>

    <section class="news-posts">
        <div class="news-posts__inner">

            <div class="news-posts__header">
                <p class="news-posts__eyebrow">Från vår studio</p>
                <h2 class="news-posts__title">Inspiration &amp; nyheter</h2>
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
