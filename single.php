<?php
// Fichier single 

// Affiche un article de blog (post) individuel

get_header(); 
?>

<main class="container my-5 pt-5">
    <?php while ( have_posts() ) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            
            <!-- Titre de l'article -->
            <h1 class="display-4 font-weight-bold"><?php the_title(); ?></h1>
            
            <!-- Image à la une -->
            <div class="mb-4">
                <?php 
                if ( has_post_thumbnail() ) {
                    the_post_thumbnail('large', array('class' => 'img-fluid rounded shadow-sm'));
                }
                ?>
            </div>

            <!-- Auteur (via ACF) avec fallback -->
            <?php 
            $auteur_genre = get_field('auteur'); 
            $auteur_id = get_field('nom_auteur');
            $nom_auteur = '';

            if ( $auteur_id ) {
                $user_info = get_userdata( $auteur_id );
                if ( $user_info ) {
                    $nom_auteur = $user_info->display_name;
                }
            }

            if( $auteur_genre || $nom_auteur ) {
                if ($auteur_genre === 'autrice') {
                    $libelle = "l'autrice";
                } else {
                    $libelle = "l'auteur";
                }
                
                $lien_auteur = get_author_posts_url( $auteur_id );
                echo '<p class="text-muted mb-3"><strong>Rédigé par :</strong> ' . ucfirst(esc_html($libelle)) . ' <a href="' . esc_url( $lien_auteur ) . '">' . esc_html($nom_auteur) . '</a></p>';
            } else {
                // Fallback si les champs ACF sont vides (sécurisé)
                ?>
                <p class="text-muted mb-3"><strong>Rédigé par :</strong> <?php echo esc_html( get_the_author() ); ?></p>
                <?php
            }
            ?>

            <!-- Dates de publication et modification -->
            <div class="post-dates mb-4">
                <p class="text-muted small">
                    <em>Publié le :</em> <?php echo get_the_date(); ?> à <?php echo get_the_time(); ?>
                    <br>
                    <em>Dernière modification :</em> <?php echo get_the_modified_date(); ?> à <?php echo get_the_modified_time(); ?>
                </p>
            </div>

            <!-- Contenu de l'article -->
            <div class="entry-content mb-5">
                <?php the_content(); ?>
            </div>
        </article>
    <?php endwhile; ?>
    
    <hr class="my-4">

    <!-- Popularité (classement par commentaires) -->
    <div class="popularity-badge p-3 mb-4 bg-light border rounded">
        <?php
        $post_id = get_the_ID();
        $stats = phoenix_get_article_rank( $post_id );
        
        if ( $stats ) {
            echo '<p class="mb-0"><strong>Popularité :</strong> Cet article compte <strong>' . esc_html( $stats['comments'] ) . ' commentaire(s)</strong>.</p>';
            echo '<p class="mb-0">Il est classé <strong>n°' . esc_html( $stats['rank'] ) . '</strong> parmi les ' . esc_html( $stats['total'] ) . ' articles du site.</p>';
        } else {
            echo '<p class="mb-0">Aucun classement disponible.</p>';
        }
        ?>
    </div>

    <!-- Section des commentaires -->
    <div class="comments-section mb-5">
        <?php comments_template(); ?>
    </div>

    <!-- Navigation entre articles précédent/suivant -->
    <div class="post-navigation d-flex justify-content-between align-items-center">
        <div class="prev-post">
            &laquo; Article précédent : <?php previous_post_link(); ?>
        </div>
        <div class="next-post">
            Article suivant : <?php next_post_link(); ?> &raquo;
        </div>
    </div>
</main>

<?php get_footer(); ?>