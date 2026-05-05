<?php
// Fichier single lookbook  
// Affiche un lookbook individuel



get_header();
?>

<main class="container my-5 pt-5">
    <?php while ( have_posts() ) : the_post(); 
        // Incrémente le compteur de vues pour ce lookbook
        phoenix_set_lookbook_views( get_the_ID() );
    ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            
            <!-- Titre du lookbook -->
            <h1 class="display-4 font-weight-bold"><?php the_title(); ?></h1>

            <!-- Image mise en avant (une seule image principale) -->
            <?php if ( has_post_thumbnail() ) : ?>
                <div class="lookbook-thumbnail mb-4">
                    <?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid rounded w-100' ) ); ?>
                </div>
            <?php endif; ?>

            <!-- Informations sur l'auteur (via ACF) -->
            <?php 
            $auteur_genre = get_field('auteur'); 
            $auteur_id = get_field('nom_auteur');
            $nom_auteur = '';

            if ( $auteur_id ) {
                $user_info = get_userdata( $auteur_id );
                if ( $user_info ) {
                    $nom_auteur = esc_html( $user_info->display_name );
                }
            }

            if( $auteur_genre || $nom_auteur ) {
                if ($auteur_genre === 'autrice') {
                    $libelle = "l'autrice";
                } else {
                    $libelle = "l'auteur";
                }
                
                $lien_auteur = get_author_posts_url( $auteur_id );
                // Affichage du nom de l'auteur avec lien vers sa page
                echo '<p class="text-muted mb-3"><strong>Rédigé par :</strong> ' . esc_html( ucfirst($libelle) ) . ' <a href="' . esc_url( $lien_auteur ) . '">' . $nom_auteur . '</a></p>';
            }
            ?>

            <!-- Dates de publication et de dernière modification -->
            <div class="post-dates mb-4">
                <p class="text-muted small">
                    <em>Publié le :</em> <?php echo get_the_date(); ?> à <?php echo get_the_time(); ?>
                    <br>
                    <em>Dernière modification :</em> <?php echo get_the_modified_date(); ?> à <?php echo get_the_modified_time(); ?>
                </p>
            </div>

            <!-- Description personnalisée (saisie dans l'admin) -->
            <div class="entry-content mb-4">
                <?php 
                $lookbook_desc = get_post_meta( get_the_ID(), '_lookbook_description', true );
                if ( !empty( $lookbook_desc ) ) {
                    echo '<p>' . esc_html( $lookbook_desc ) . '</p>';
                }
                ?>
            </div>

            <!-- Galerie d'images (ajoutée automatiquement via le shortcode) -->
            <?php the_content(); ?>

            <!-- Bouton de partage sur Pinterest -->
            <div class="share-buttons mb-4">
                <?php
                $pinterest_url = 'https://pinterest.com/pin/create/button/?url=' . urlencode( get_permalink() ) . '&media=' . urlencode( get_the_post_thumbnail_url() );
                ?>
                <a href="<?php echo esc_url( $pinterest_url ); ?>" target="_blank" class="btn btn-danger btn-sm">
                    <i class="dashicons dashicons-share"></i> Partager sur Pinterest
                </a>
            </div>

            <!-- Compteur de popularité (nombre de vues) -->
            <div class="popularity-badge p-3 mb-4 bg-light border rounded">
                <?php
                $post_id = get_the_ID();
                $views_count = get_post_meta( $post_id, 'lookbook_views', true );
                $total_views = !empty($views_count) ? (int)$views_count : 0;
                ?>
                <p class="mb-0"><strong>Popularité du lookbook :</strong> Cet article a été vu <strong><?php echo esc_html( $total_views ); ?></strong> fois.</p>
            </div>

            <!-- Navigation : lookbook précédent et suivant -->
            <div class="post-navigation d-flex justify-content-between align-items-center mt-5">
                <div class="prev-post">
                    &laquo; Lookbook précédent : <?php previous_post_link(); ?>
                </div>
                <div class="next-post">
                    Lookbook suivant : <?php next_post_link(); ?> &raquo;
                </div>
            </div>
            
            <!-- Section des commentaires -->
            <div class="comments-section mt-5">
                <?php
                if ( comments_open() || get_comments_number() ) {
                    comments_template();
                }
                ?>
            </div>
        </article>

    <?php endwhile; ?>
</main>

<?php get_footer(); ?>