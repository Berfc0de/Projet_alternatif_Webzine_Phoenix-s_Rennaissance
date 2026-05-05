<?php
// Fichier Commentaire 


// Affiche la section des commentaires sous les articles et lookbooks

if ( post_password_required() ) {
    return;
}
?>

<div id="comments" class="comments-area">
    <?php if ( have_comments() ) : ?>
        
        <!-- Titre de la section commentaires (avec le nombre de commentaires) -->
        <h2 class="comments-title">
            <?php
            $comments_number = get_comments_number();
            if ( '1' === $comments_number ) {
                printf( _x( 'One thought on &ldquo;%s&rdquo;', 'comments title' ), esc_html( get_the_title() ) );
            } else {
                printf(
                    _nx(
                        '%1$s thought on &ldquo;%2$s&rdquo;',
                        '%1$s thoughts on &ldquo;%2$s&rdquo;',
                        $comments_number,
                        'comments title'
                    ),
                    number_format_i18n( $comments_number ),
                    esc_html( get_the_title() )
                );
            }
            ?>
        </h2>

        <!-- Liste des commentaires existants -->
        <ol class="comment-list">
            <?php
            wp_list_comments( array(
                'style'       => 'ol',
                'short_ping'  => true,
            ) );
            ?>
        </ol>

    <?php endif; ?>

    <!-- Message si les commentaires sont fermés -->
    <?php
    if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) :
    ?>
        <p class="no-comments"><?php _e( 'Comments are closed.' ); ?></p>
    <?php endif; ?>

    <!-- Formulaire d'ajout de commentaire -->
    <?php comment_form(); ?>
</div>