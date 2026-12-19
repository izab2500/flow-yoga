
<?php
/**
 * Schema and booking page template.
 *
 * @package FlowYoga
 */

get_header();
?>

<main id="primary" class="site-main">

    <!-- Booking hero section -->
    <section class="booking-hero">
        <div class="booking-hero__inner">

            <p class="booking-hero__eyebrow">
                SCHEMA &amp; BOKNING
            </p>

            <h1 class="booking-hero__title">
                Hitta en tid som passar dig
            </h1>

            <p class="booking-hero__text">
                Utforska veckans yogaklasser och boka din plats.
                Vi ser fram emot att träffa dig på mattan!
            </p>

        </div>
    </section>

   <div class="booking-timetable">
        <?php
        while ( have_posts() ) :
            the_post();
            the_content();
        endwhile;
        ?>
</div>

</main>

<?php get_footer(); ?>
