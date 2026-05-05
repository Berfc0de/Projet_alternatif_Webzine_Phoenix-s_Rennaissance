<?php 
// Fichier Search 
// Page affichant les résultats d'une recherche

get_header(); 
?>

<main>
    <div class="container">
        
        <!-- Titre de la page de recherche (terme recherché sécurisé) -->
        <h1>Recherche pour <?php echo esc_html( get_search_query() ); ?></h1>
        
        <!-- Nombre total de résultats (sécurisé) -->
        <p><?php global $wp_query; echo esc_html( $wp_query->found_posts ); ?> résultat(s) trouvé(s).</p>
        
        <ul>
            <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

                <li>
                    <a href="<?php the_permalink(); ?>">
                        <?php the_title(); ?>
                    </a>    
                </li>

            <?php endwhile; ?>
            
            <!-- Pagination des résultats -->
            <?php the_posts_pagination( array( 
                'prev_text' => __( '<<' ),
                'next_text' => __( '>>' ), 
            ) ); ?>
            
            <?php else: ?>
                <p>Pas de résultats</p>
            <?php endif; ?>
        </ul>
        
    </div>
</main>

<?php get_footer(); ?>