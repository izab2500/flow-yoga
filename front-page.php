<?php
/**
 * Front page template.
 *
 * @package FlowYoga
 */

get_header();
?>

<main id="primary" class="site-main">

    <!-- Hero section -->
    <section class="home-hero">
        <div class="home-hero__inner">

            <div class="home-hero__content">
                <p class="home-hero__eyebrow">
                    Välkommen till FLOW YOGA
                </p>

                <h1 class="home-hero__title">
                    Finn din balans.
                    <span>Finn ditt flow.</span>
                </h1>

                <p class="home-hero__text">
                    Upptäck yoga, välmående och inspiration för en mer balanserad vardag.
                </p>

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
                <h2 class="yoga-styles__title">Hitta din yogastil</h2>
                <p class="yoga-styles__intro">
                    Utforska våra klasser och hitta den yogaform som passar dig.
                </p>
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
        <h3 class="yoga-card__title">Hatha Yoga</h3>
        <p class="yoga-card__text">
            Lugn yoga med fokus på grundpositioner och andning.
        </p>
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
        <h3 class="yoga-card__title">Vinyasa Yoga</h3>
        <p class="yoga-card__text">
            Dynamiska rörelser i takt med andningen.
        </p>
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
        <h3 class="yoga-card__title">Yin Yoga</h3>
        <p class="yoga-card__text">
            Återhämtande yoga med mjuka, längre positioner.
        </p>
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
                <h2 class="home-about__title">
                    Yoga med plats för hela dig
                </h2>

                <p class="home-about__text">
                    En plats för återhämtning, rörelse och balans. Hos
                    Flow Yoga möts du av en varm och välkomnande miljö
                    där du får utvecklas i din egen takt.
                </p>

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
                    <h2 class="home-events__title">
                        Aktuellt på Flow Yoga
                    </h2>

                    <p class="home-events__intro">
                        Upptäck våra kommande workshops, evenemang och yogaupplevelser
                    </p>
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

            <h2 class="home-booking__title">
                Hitta en tid som passar dig
            </h2>

            <p class="home-booking__text">
                Ge dig tid för rörelse och återhämtning. Utforska
                vårt schema och boka din nästa yogaklass hos oss.
            </p>

            <a class="button button--primary" href="<?php echo esc_url( home_url( '/schema-bokning/' ) ); ?>">
                Se schema &amp; boka
            </a>

        </div>
    </section>

    
    <!-- Community section -->
    <section class="home-community">
        <div class="home-community__inner">

            <h2 class="home-community__title">
                Bli en del av Flow Yoga
            </h2>

            <p class="home-community__text">
                Vi ser fram emot att träffa dig! Oavsett om du är
                nybörjare eller erfaren yogi är du varmt välkommen till
                vår gemenskap.
            </p>

            <a class="button button--primary" href="<?php echo esc_url( home_url( '/kontakt/' ) ); ?>">
                Kontakta oss
            </a>

        </div>
    </section>


</main>

<?php
get_footer();