<?php get_header(); ?>

<main class="container">

    <div id="news-starttext" class="roboto">
        <h1>Nyheter</h1>

        <?php
        while (have_posts()) {
            the_post();
            the_content();
        }
        ?>
    </div>

    <?php
    // Hämtar alla produkter som tillhör kategorin Bästsäljare
    $args = [
        "post_type" => "product",
        "posts_per_page" => -1,
        "tax_query" => [
            [
                "taxonomy" => "product_category",
                "field" => "slug",
                "terms" => "bastsaljare"
            ]
        ]
    ];

    $products = new WP_Query($args);
    ?>

    <!-- Visar bästsäljande produkter med produktnamn och utvald bild -->
    <section id="mostBought-section">
        <h2 class="section-head roboto">Produkterna som säljer bäst just nu</h2>

        <?php if ($products->have_posts()) : ?>

            <div class="mostSold-grid">

                <?php while ($products->have_posts()) : $products->the_post(); ?>

                    <article class="mostSold-card roboto">
                        <h3><?php echo esc_html(get_the_title()); ?></h3>

                        <div class="product-image">
                            <?php the_post_thumbnail("medium"); ?>
                        </div>
                    </article>

                <?php endwhile; ?>

            </div>

        <?php else : ?>

            <p class="roboto">Det finns inga bästsäljande produkter att visa just nu.</p>

        <?php endif; ?>

        <?php wp_reset_postdata(); ?>

    </section>

    <h2 class="currentNews-head roboto">Aktuella inredningstrender</h2>

    <section id="news-trends">

        <?php
        // Hämtar de tre senaste publicerade nyhetsinläggen
        $args = [
            "post_type" => "post",
            "posts_per_page" => 3,
            "post_status" => "publish",
            "category_name" => "furnitura-nyheter",
            "orderby" => "date",
            "order" => "DESC"
        ];

        $news = new WP_Query($args);
        ?>

        <?php
        //Kontrollerar om det finns nyhetsinlägg att visa
        if ($news->have_posts()) : ?>

            <?php while ($news->have_posts()) : $news->the_post(); ?>

                <article class="news-article roboto">

                    <h3><?php echo esc_html(get_the_title()); ?></h3>

                    <?php the_post_thumbnail("medium"); ?>

                    <?php the_excerpt(); ?>

                    <a href="<?php echo esc_url(get_permalink()); ?>">Läs mer</a>

                </article>

            <?php endwhile; ?>

        <?php else : ?>

            <p class="roboto">Det finns inga nyheter att visa just nu.</p>

        <?php endif; ?>

        <?php wp_reset_postdata(); ?>

    </section>

</main>

<?php get_footer(); ?>