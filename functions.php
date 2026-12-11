
<?php

// Grundinställningar för temat
function furnitura_theme_setup()
{
    // Aktivera menyer
    register_nav_menus([
        "main-menu" => __("Huvudmeny", "furnitura")
    ]);

    // Aktivera stöd för dynamisk hero-bild
    add_theme_support("custom-header", [
        "flex-width" => true,
        "flex-height" => true
    ]);

    // Aktivera stöd för utvald bild
    add_theme_support("post-thumbnails");
}

add_action("after_setup_theme", "furnitura_theme_setup");


// Ladda CSS-filer
function furnitura_enqueue_styles()
{
    $theme_uri = get_template_directory_uri();

    wp_enqueue_style("main-style", $theme_uri . "/css/main.css");
    wp_enqueue_style("header-style", $theme_uri . "/css/header.css");
    wp_enqueue_style("footer-style", $theme_uri . "/css/footer.css");
    wp_enqueue_style("products-style", $theme_uri . "/css/products.css");
    wp_enqueue_style("news-style", $theme_uri . "/css/news.css");
    wp_enqueue_style("about-style", $theme_uri . "/css/about.css");
    wp_enqueue_style("search-style", $theme_uri . "/css/search.css");

    if (is_front_page()) {
        wp_enqueue_style("home-style", $theme_uri . "/css/home.css");
    }

    if (is_single()) {
        wp_enqueue_style("single-style", $theme_uri . "/css/single.css");
    }

    // Ladda CSS endast för standardmallen page.php
    if (is_page() && !is_front_page() && basename(get_page_template()) === "page.php") {
        wp_enqueue_style("page-style", $theme_uri . "/css/page.css");
    }
}

add_action("wp_enqueue_scripts", "furnitura_enqueue_styles");


// Registrera egen innehållstyp för produkter
function furnitura_register_products()
{
    register_post_type("product", [
        "labels" => [
            "name" => "Produkter",
            "singular_name" => "Produkt",
            "add_new_item" => "Lägg till ny produkt",
            "edit_item" => "Redigera produkt"
        ],
        "public" => true,
        "has_archive" => false,
        "menu_icon" => "dashicons-cart",
        "supports" => ["title", "editor", "thumbnail"],
        "show_in_rest" => true
    ]);
}

add_action("init", "furnitura_register_products");


// Registrera kategorier för produkter
function furnitura_register_product_categories()
{
    register_taxonomy("product_category", "product", [
        "labels" => [
            "name" => "Produktkategorier",
            "singular_name" => "Produktkategori",
            "add_new_item" => "Lägg till ny produktkategori"
        ],
        "hierarchical" => true,
        "show_in_rest" => true
    ]);
}

add_action("init", "furnitura_register_product_categories");


// Registrera widgetområde för sökfunktion i headern
function furnitura_widgets_init()
{
    register_sidebar([
        "name" => "Header - Sökfunktion",
        "id" => "header-search",
        "description" => "Widgetområde för sökfunktionen i headern.",
        "before_widget" => '<div class="header-search-widget">',
        "after_widget" => '</div>'
    ]);
}

add_action("widgets_init", "furnitura_widgets_init");


// Utöka sökfunktionen så att den även söker bland produktkategorier
function furnitura_search_product_categories($search, $query)
{
    global $wpdb;

    // Gäller endast sökningar på webbplatsens framsida
    if (is_admin() || !$query->is_main_query() || !$query->is_search()) {
        return $search;
    }

    $search_term = $query->get("s");

    if (empty($search_term)) {
        return $search;
    }

    // Sök efter matchande kategorinamn
    $category_search = $wpdb->prepare(
        "EXISTS (
            SELECT 1
            FROM {$wpdb->term_relationships} AS tr
            INNER JOIN {$wpdb->term_taxonomy} AS tt
                ON tr.term_taxonomy_id = tt.term_taxonomy_id
            INNER JOIN {$wpdb->terms} AS t
                ON tt.term_id = t.term_id
            WHERE tr.object_id = {$wpdb->posts}.ID
            AND tt.taxonomy = 'product_category'
            AND t.name LIKE %s
        )",
        "%" . $wpdb->esc_like($search_term) . "%"
    );

    // Kombinera den vanliga sökningen med kategorisökningen
    $search = preg_replace('/^\s*AND\s*/', '', $search);

    return " AND ( {$search} OR {$category_search} )";
}

add_filter("posts_search", "furnitura_search_product_categories", 10, 2);
