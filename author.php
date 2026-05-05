<?php
// Fichier au Auteur
// Page qui affiche les informations d'un auteur + ses articles et lookbooks
//

get_header();
?>

<main class="container my-5">
    <?php 
    // Récupération des informations de l'auteur (nom, bio, etc.)
    $curauth = (get_query_var('author_name')) ? get_user_by('slug', get_query_var('author_name')) : get_userdata(get_query_var('author'));
    ?>
    
    <!-- Titre de la page auteur -->
    <h1 class="mb-4">Articles et lookbooks de <?php echo esc_html($curauth->display_name); ?></h1>

    <!-- Biographie de l'auteur (remplie dans son profil) -->
    <?php if ($curauth->description) : ?>
        <div class="author-bio mb-4 p-3 bg-light rounded">
            <p class="mb-0"><?php echo esc_html($curauth->description); ?></p>
        </div>
    <?php endif; ?>

    <!-- SECTION : ARTICLES DE L'AUTEUR (boucle WordPress classique) -->
    <section class="author-posts">
        <h2 class="h4 mb-4">📝 Articles récents</h2>
        
        <div class="row">
            <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
                <article class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="h5 card-title">
                                <a href="<?php the_permalink(); ?>" class="text-dark">
                                    <?php the_title(); ?>
                                </a>
                            </h3>
                            <p class="card-text text-muted small">
                                <em>Publié le :</em> <?php echo get_the_date(); ?>
                            </p>
                        </div>
                    </div>
                </article>
            <?php endwhile; else: ?>
                <p>Aucun article trouvé pour cet auteur.</p>
            <?php endif; ?>
        </div>
    </section>

   
    <!-- SECTION : LOOKBOOKS DE L'AUTEUR (requête personnalisée) -->
    
    <section class="author-lookbooks mb-5">
        <h2 class="h4 mb-4 border-bottom pb-2">📸 Lookbooks récents</h2>
        
        <?php
        // Requête pour récupérer les lookbooks écrits par cet auteur
        $lookbooks_query = new WP_Query(array(
            'post_type'      => 'lookbooks',
            'author'         => $curauth->ID,
            'posts_per_page' => 6,
            'post_status'    => 'publish'
        ));
        
        if ( $lookbooks_query->have_posts() ) : ?>
            <div class="row">
                <?php while ( $lookbooks_query->have_posts() ) : $lookbooks_query->the_post(); ?>
                    <article class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <img src="<?php echo esc_url( get_the_post_thumbnail_url( get_the_ID(), 'medium' ) ); ?>" class="card-img-top" style="height: 200px; object-fit: cover;" alt="<?php echo esc_attr( get_the_title() ); ?>">
                            <?php endif; ?>
                            <div class="card-body">
                                <h3 class="h5 card-title">
                                    <a href="<?php the_permalink(); ?>" class="text-dark text-decoration-none">
                                        <?php the_title(); ?>
                                    </a>
                                </h3>
                                <p class="card-text text-muted small">
                                    <em>Publié le :</em> <?php echo get_the_date(); ?>
                                </p>
                                <?php $views = get_post_meta(get_the_ID(), 'lookbook_views', true); ?>
                                <p class="card-text small text-muted">
                                    👁️ Vu <?php echo !empty($views) ? intval($views) : 0; ?> fois
                                </p>
                            </div>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
            <?php wp_reset_postdata(); ?>
        <?php else : ?>
            <p class="text-muted">Aucun lookbook trouvé pour cet auteur.</p>
        <?php endif; ?>
    </section>
</main>

<?php get_footer(); ?>