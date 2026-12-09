<?php get_header(); ?>

<main class="container">

    <h1 class="roboto">Vårt sortiment</h1>

    <nav class="category-nav roboto" aria-label="Produktkategorier">
        <ul>
            <?php
            $categories = get_terms([
                "taxonomy" => "product_category",
                "hide_empty" => true,
                "exclude" => [get_term_by("slug", "bastsaljare", "product_category")->term_id]
            ]);

            if (!is_wp_error($categories)) {
                foreach ($categories as $category) {
            ?>
                    <li>
                        <a href="#<?php echo esc_attr($category->slug); ?>">
                            <?php echo esc_html($category->name); ?>
                        </a>
                    </li>
            <?php
                }
            }
            ?>
        </ul>
    </nav>

    <?php

    // Hämta alla produktkategorier
    $categories = get_terms([
        "taxonomy" => "product_category",
        "hide_empty" => true,
        "orderby" => "name",
        "order" => "DESC"
    ]);

    if (!is_wp_error($categories)) {
        foreach ($categories as $category) {
            $category_slug = $category->slug;
    ?>

            <section>
                <h2 class="section-head roboto"><?php echo esc_html($category->name); ?></h2>

                <?php
                // Hämta produkter som tillhör kategorin
                $args = [
                    "post_type" => "product",
                    "posts_per_page" => -1,
                    "orderby" => "date",
                    "order" => "ASC",
                    "tax_query" => [
                        [
                            "taxonomy" => "product_category",
                            "field" => "slug",
                            "terms" => $category_slug
                        ]
                    ]
                ];

                $products = new WP_Query($args);

                if ($products->have_posts()) {
                ?>
                    <div class="product-grid">

                        <?php
                        while ($products->have_posts()) {
                            $products->the_post();
                        ?>

                            <article class="product-card roboto">
                                <h3><?php the_title(); ?></h3>

                                <div class="product-image <?php echo ($category_slug === "lampor") ? "lamp-image" : ""; ?>">
                                    <?php the_post_thumbnail("medium"); ?>
                                </div>

                                <div class="product-description">
                                    <?php the_content(); ?>
                                </div>
                            </article>

                        <?php
                        }
                        ?>

                    </div>
                <?php
                    wp_reset_postdata();
                }
                ?>
            </section>

    <?php
        }
    }
    ?>

</main>

<?php get_footer(); ?>