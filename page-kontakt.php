
<?php
/**
 * Template Name: Kontakt
 *
 * @package FlowYoga
 */

get_header();
?>

<main id="primary" class="site-main">

    <section class="contact-hero">
        <div class="contact-hero__inner">

            <div class="contact-hero__content">

                <p class="contact-hero__eyebrow">
                    Kontakta oss
                </p>

                <h1 class="contact-hero__title">
                    Vi vill gärna höra från dig
                </h1>

                <p class="contact-hero__text">
                    Har du frågor om våra klasser, bokningar eller Flow Yoga?
                    Hör gärna av dig till oss.
                </p>

            </div>

        </div>
    </section>

        <section class="contact-form">
        <div class="contact-form__inner">

            <p class="contact-form__signature">
                Flow Yoga – Kontaktformulär
            </p>

            <?php echo do_shortcode('[wpforms id="78" title="false"]'); ?>
             
        </div>
    </section>

</main>

<?php get_footer(); ?>
