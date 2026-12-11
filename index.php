<?php get_header(); ?>

<main class="container">

    <!-- Visar en lista med publicerade inlägg, exempelvis på arkivsidor. -->
    <section class="archive-results roboto">

        <h1>Inlägg</h1>

        <?php if (have_posts()) : ?>

            <?php
            // Kontrollerar om det finns inlägg att visa och hämtar dem ett i taget.
            while (have_posts()) : the_post(); ?>

                <article class="archive-result">

                    <h2>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_title(); ?>
                        </a>
                    </h2>

                    <?php the_excerpt(); ?>

                </article>

            <?php endwhile; ?>

            <?php the_posts_pagination(); ?>

        <?php else : ?>

            <p>Det finns inga inlägg att visa.</p>

        <?php endif; ?>

    </section>

</main>

<?php get_footer(); ?>