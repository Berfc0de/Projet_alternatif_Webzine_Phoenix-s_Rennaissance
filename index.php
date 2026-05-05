<?php get_header(); 
?>
<!-- Fichier Index  -->
 
<main>
    <div class="container my-5">
        
       
        
        <!-- SECTION 1 : TOP 3 DES LOOKBOOKS LES PLUS VUS -->
        
        <div class="top-section mb-5">
            <h2 class="mb-4">👗 Top 3 des lookbooks les plus vus</h2>
            
            <div class="row">
                <?php

                $top_lookbooks = get_top3_viewed_lookbooks();
                if ( $top_lookbooks->have_posts() ) :
                    while ( $top_lookbooks->have_posts() ) : $top_lookbooks->the_post();
                        // Récupération du nom de l'auteur via ACF
                        $auteur_id = get_field('nom_auteur');
                        $nom_auteur = '';
                        if ( $auteur_id ) {
                            $user_info = get_userdata( $auteur_id );
                            if ( $user_info ) {
                                $nom_auteur = $user_info->display_name;
                            }
                        }
                        $vues = get_post_meta( get_the_ID(), 'lookbook_views', true );
                        // On utilise simplement l'image mise en avant (image à la une)
$premiere_image = '';
if ( has_post_thumbnail() ) {
    $premiere_image = get_the_post_thumbnail_url( get_the_ID(), 'medium' );
}
                        
                ?>
                    <article class="col-md-4 mb-4">
    <div class="card h-100 shadow-sm">
        <div class="row g-0 h-100">
            <!-- Colonne image (1/4 de la largeur) -->
            <div class="col-4">
                <?php if ( $premiere_image ) : ?>
                    <img src="<?php echo esc_url( $premiere_image ); ?>" class="img-fluid rounded-start h-100 w-100" style="object-fit: cover;" alt="<?php the_title(); ?>">
                <?php else : ?>
                    <div class="bg-light h-100 w-100 d-flex align-items-center justify-content-center">
                        <span class="text-muted small">Pas d'image</span>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Colonne texte (3/4 de la largeur) -->
            <div class="col-8">
                <div class="card-body">
                    <h3 class="h5 card-title">
                        <a href="<?php the_permalink(); ?>" class="text-dark text-decoration-none">
                            <?php the_title(); ?>
                        </a>
                    </h3>
                    <p class="card-text text-muted small my-1">
                        <em>Publié le :</em> <?php echo get_the_date(); ?>
                    </p>
                    <?php if ( $nom_auteur ) : ?>
                        <p class="card-text text-muted small my-1">
                            <em>Auteur :</em> 
                            <a href="<?php echo esc_url( get_author_posts_url( $auteur_id ) ); ?>">
                                <?php echo esc_html( $nom_auteur ); ?>
                            </a>
                        </p>
                    <?php endif; ?>
                    <p class="card-text text-muted small">
                        👁️ Vu <?php echo !empty($vues) ? esc_html($vues) : 0; ?> fois
                    </p>
                    <p class="card-text small d-none d-md-block">
                        <?php 
                        // Récupère la description personnalisée du lookbook
                        $description = get_post_meta( get_the_ID(), '_lookbook_description', true );
                        if ( ! empty( $description ) ) {
                            echo esc_html( wp_trim_words( $description, 15, '...' ) );
                        } else {
                            echo esc_html('Aucune description.');
                        }
                        ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</article>
                <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                    echo '<p class="text-muted">Aucun lookbook trouvé.</p>';
                endif;
                ?>
            </div>
        </div>

        <!-- SECTION 2 : TOUS LES ARTICLES (derniers articles) -->
        <h2 class="mb-4 mt-5">📰 Derniers articles</h2>
        
        <div class="row">
            <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

                    <article class="col-xl-3 col-lg-6 mb-4">
                        <div class="p-4 shadow rounded border h-100">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('medium', array('class' => 'img-fluid')); ?>
                                <h2><?php the_title(); ?></h2>
                                <?php the_excerpt(); ?>         
                            </a>    
                        </div>  
                    </article>

                <?php endwhile; else: ?>
                    <p>Pas de résultats</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>    
<?php get_footer(); ?>