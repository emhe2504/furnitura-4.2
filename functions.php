<?php

//Aktivera menyer
add_action("init", "register_my_menus");

function register_my_menus()
{
    register_nav_menus(
        array(
            "main-menu" => __("Huvudmeny")
        )
    );
}

// Aktivera dynamisk hero-bild
add_theme_support("custom-header", [
    "flex-width" => true,
    "flex-height" => true
]);

// Aktivera stöd för utvald bild
add_theme_support("post-thumbnails");