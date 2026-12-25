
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
        $news_hero = preg_replace_callback(
            '/<(p|h1)\b([^>]*)>/',
            function ( $matches ) {
                static $paragraph_count = 0;

                if ( 'h1' === $matches[1] ) {
                    $class = 'news-hero__title';
                } else {
                    $class = 0 === $paragraph_count
                        ? 'news-hero__eyebrow'
                        : 'news-hero__text';

                    $paragraph_count++;
                }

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
            $news_hero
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
                $news_heading = preg_replace_callback(
                    '/<(p|h2)\b([^>]*)>/',
                    function ( $matches ) {
                        $class = 'p' === $matches[1]
                            ? 'news-posts__eyebrow'
                            : 'news-posts__title';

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
                    $news_heading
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
