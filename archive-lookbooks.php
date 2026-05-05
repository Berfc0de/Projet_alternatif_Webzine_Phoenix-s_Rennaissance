<?php
// Fichier archives lookbook. 

// Page qui affiche tous les lookbooks sous forme de grille


get_header();
?>

<main class="container my-5">
    
    <!-- En-tête de la page -->
    <header class="mb-5">
        <h1 class="display-4 font-weight-bold">Tous les Lookbooks</h1>
        <p class="lead">Découvrez nos derniers éditos et séries de mode.</p>
    </header>

    <!-- Grille des lookbooks (3 par ligne sur desktop) -->
    <div class="row">
        <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
            <div class="col-md-4 mb-4">
                <article class="card h-100 shadow-sm">
                    
                    <!-- Image mise en avant (si présente) -->
                    <?php if ( has_post_thumbnail() ) : ?>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail( 'medium', array( 'class' => 'card-img-top' ) ); ?>
                        </a>
                    <?php endif; ?>
                    
                    <!-- Titre et extrait du lookbook -->
                    <div class="card-body">
                        <h2 class="h5 card-title">
                            <a href="<?php the_permalink(); ?>" class="text-dark text-decoration-none">
                                <?php the_title(); ?>
                            </a>
                        </h2>
                        <div class="card-text">
                            <?php the_excerpt(); ?>
                        </div>
                    </div>
                    
                    <!-- Bouton "Lire la suite" -->
                    <div class="card-footer bg-transparent border-top-0">
                        <a href="<?php the_permalink(); ?>" class="btn btn-outline-dark btn-sm">
                            Lire la suite
                        </a>
                    </div>
                </article>
            </div>
        <?php endwhile; else : ?>
            <p>Aucun lookbook trouvé pour le moment.</p>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>