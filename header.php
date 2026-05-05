<!DOCTYPE html>

<!-- Fichier Header -->

<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php wp_title( '|', true, 'right' ); ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Feuille de style personnalisée du thème -->
    <link rel="stylesheet" type="text/css" href="<?php echo esc_url( get_stylesheet_uri() ); ?>">
    
    <?php wp_head(); ?>
</head>
<body id="haut" <?php body_class(); ?>>
<header id="stlogo">
    
    <!-- Titre et description du site -->
    <div class="px-3 pt-2 pb-1">
        <h2 class="h4 mb-0"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h2>
        <?php if ( get_bloginfo( 'description' ) ) : ?>
            <p class="small text-muted mb-0"><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
        <?php endif; ?>
    </div>

    <!-- Barre de navigation (menu + logo + recherche) -->

    <nav class="navbar navbar-expand-md navbar-light bg-light py-0">
        <div class="container-fluid py-0 px-2 d-flex align-items-center">
            
            <!-- Logo cliquable -->
            <a class="navbar-brand" href="/">
                <img src="https://g-edunivers.great-site.net/wp-content/uploads/2026/02/cropped-cropped-dessin.jpg" width="65" height="65" alt="Logo">
            </a>
            
            <!-- Bouton hamburger (affiché sur mobile) -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main-menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <!-- Menu principal + formulaire de recherche -->
            <div class="collapse navbar-collapse" id="main-menu">
                <?php
                // Menu WordPress avec le walker Bootstrap 5
                wp_nav_menu(array(
                    'theme_location' => 'menuhaut',
                    'container' => false,
                    'menu_class' => '',
                    'fallback_cb' => '__return_false',
                    'items_wrap' => '<ul id="%1$s" class="navbar-nav me-auto mb-2 mb-md-0 %2$s">%3$s</ul>',
                    'depth' => 2,
                    'walker' => new bootstrap_5_wp_nav_menu_walker()
                ));
                ?>
                
                <!-- Formulaire de recherche (sécurisé) -->
                <form method="get" class="d-flex ms-md-3 mt-2 mt-md-0" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <input type="text" class="form-control form-control-sm" value="<?php echo esc_attr( get_search_query() ); ?>" name="s" placeholder="Chercher">
                </form>
            </div>
            
        </div>
    </nav>
</header>