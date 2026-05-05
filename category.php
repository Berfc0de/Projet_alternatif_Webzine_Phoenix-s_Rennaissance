<?php
// Fichier catégorie 
// Page qui affiche tous les articles ET lookbooks d'une catégorie

get_header();
?>

<main>
    <div class="container">

        <!-- Titre de la catégorie (sécurisé) -->
        <h1><?php echo esc_html( single_cat_title( '', false ) ); ?></h1>
        
        <!-- Description de la catégorie (sécurisée) -->
        <?php echo esc_html( category_description() ); ?>

        <!-- Grille des résultats (articles + lookbooks) -->
        <div class="row">
            <?php
            // Requête personnalisée pour inclure les lookbooks dans les catégories
            $id_categorie = get_queried_object_id();
            $args = array(
                'post_type' => array('post', 'lookbooks'),
                'posts_per_page' => -1,
                'tax_query' => array(
                    array(
                        'taxonomy' => 'category',
                        'field' => 'term_id',
                        'terms' => $id_categorie,
                    )
                )
            );
            $query_categorie = new WP_Query($args);
            
            if ( $query_categorie->have_posts() ) : 
                while ( $query_categorie->have_posts() ) : $query_categorie->the_post(); 
            ?>

                <article class="col-xl-3 col-lg-6 mb-4">
                    <div class="p-4 shadow rounded border h-100">
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail('medium', array('class' => 'img-fluid')); ?>
                            <h2><?php the_title(); ?></h2>
                            <?php the_excerpt(); ?>         
                        </a>    
                    </div>  
                </article>

            <?php 
                endwhile; 
                wp_reset_postdata();
            else : 
            ?>
                <p>Pas de résultats</p>
            <?php endif; ?>
        </div>

    </div>
</main>

<?php get_footer(); ?>