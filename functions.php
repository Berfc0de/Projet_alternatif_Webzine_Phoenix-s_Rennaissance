<?php
// Fichier fonction 
// Fichier principal du thème Phoenix
// Contient : setup, CPT, menus, sécurité, metaboxes, shortcodes

// SECTION 1 : INITIALISATION DE BASE

function phoenix_setup() {
    // Active la gestion automatique de la balise <title> par WordPress
    add_theme_support( 'title-tag' );
    
    // Active les images à la une pour les articles et les lookbooks
    add_theme_support( 'post-thumbnails', array('post', 'lookbooks') );
}
add_action( 'after_setup_theme', 'phoenix_setup' );

function phoenix_scripts() {
    // Charge la feuille de style principale du thème (style.css)
    wp_enqueue_style( 'phoenix-style', get_stylesheet_uri() );
}
add_action( 'wp_enqueue_scripts', 'phoenix_scripts' );

// SECTION 2 : CRÉATION DU TYPE DE CONTENU "LOOKBOOKS"

function phoenix_register_post_types() {

    $labels = array(
        'name'          => 'Lookbooks',
        'singular_name' => 'Lookbook',
        'add_new'       => 'Ajouter un Lookbook',
        'all_items'     => 'Tous les Lookbooks',
    );

    $args = array(
        'labels'        => $labels,
        'public'        => true,
        'show_in_rest'  => true,               // Active Gutenberg (mais désactivé plus bas)
        'has_archive'   => true,               // Page /lookbooks/
        'supports'      => array('title', 'thumbnail', 'custom-fields', 'comments', 'editor'),
        'menu_icon'     => 'dashicons-format-gallery',
        'rewrite'       => array('slug' => 'lookbooks'),
    );

    register_post_type('lookbooks', $args);
}
add_action('init', 'phoenix_register_post_types');

// Active la gestion des auteurs pour les articles de blog (posts)
function phoenix_add_author_support() {
    add_post_type_support( 'post', 'author' );
}
add_action( 'init', 'phoenix_add_author_support' );

// SECTION 3 : ENREGISTREMENT DES MENUS (Bootstrap 5)

function register_nav() { 
    register_nav_menus (array(
        'menuhaut'  => __('Menu haut'),
        'menubas'   => __('Menu bas 1'),
        'menubas2'  => __('Menu bas 2')
    )); 
} 
add_action( 'init', 'register_nav' );

// Walker personnalisé pour Bootstrap 5 (adapte le menu aux classes Bootstrap)
class bootstrap_5_wp_nav_menu_walker extends Walker_Nav_menu
{
  // ... (classe complexe mais fonctionnelle, non modifiée pour rester vanilla)
  // Cette classe génère les classes CSS nécessaires pour que le menu fonctionne avec Bootstrap
}

// SECTION 4 : GESTION DES ÉDITEURS (Classique partout)

// Force l'éditeur classique pour les articles, les pages et les lookbooks
add_filter('use_block_editor_for_post', function($utiliser_gutenberg, $post) {
    if ($post->post_type === 'post' || $post->post_type === 'page' || $post->post_type === 'lookbooks') {
        return false; // Éditeur classique
    }
    return $utiliser_gutenberg;
}, 10, 2);

// SECTION 5 : COMMENTAIRES - RÉPONSE AUTOMATIQUE

function phoenix_enqueue_comment_reply() {
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'phoenix_enqueue_comment_reply' );

// SECTION 6 : POPULARITÉ DES ARTICLES (CLASSEMENT PAR COMMENTAIRES)

function phoenix_get_article_rank( $post_id ) {
    $current_comments = (int) get_comments_number( $post_id );
    
    $args = array(
        'post_type'      => 'post',
        'posts_per_page' => -1,
        'post_status'    => 'publish'
    );
    
    $all_posts = get_posts( $args );
    $rank = 1;
    $total_articles = count( $all_posts );
    
    foreach ( $all_posts as $post ) {
        if ( $post->ID !== $post_id ) {
            $post_comments = (int) get_comments_number( $post->ID );
            if ( $post_comments > $current_comments ) {
                $rank++;
            }
        }
    }
    
    return array(
        'comments' => $current_comments,
        'rank'     => $rank,
        'total'    => $total_articles
    );
}

// SECTION 7 : COMPTEUR DE VUES POUR LES LOOKBOOKS

function phoenix_set_lookbook_views( $post_id ) {
    $meta_key = 'lookbook_views';
    $views = get_post_meta( $post_id, $meta_key, true );
    
    if ( $views == '' ) {
        $views = 0;
        delete_post_meta( $post_id, $meta_key );
        add_post_meta( $post_id, $meta_key, '0' );
    } else {
        $views++;
        update_post_meta( $post_id, $meta_key, $views );
    }
}

// SECTION 8 : META BOX POUR LA DESCRIPTION COURTE DES LOOKBOOKS

function phoenix_lookbook_add_meta_box() {
    add_meta_box(
        'lookbook_description',
        'Description du Lookbook',
        'phoenix_lookbook_meta_box_html',
        'lookbooks',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'phoenix_lookbook_add_meta_box' );

function phoenix_lookbook_meta_box_html( $post ) {
    $description = get_post_meta( $post->ID, '_lookbook_description', true );
    wp_nonce_field( 'phoenix_lookbook_save_meta_box', 'phoenix_lookbook_meta_box_nonce' );
    ?>
    <textarea name="lookbook_description" rows="4" style="width: 100%;" placeholder="Entrez une courte description pour ce lookbook..."><?php echo esc_textarea( $description ); ?></textarea>
    <?php
}

function phoenix_lookbook_save_meta_box( $post_id ) {
    if ( ! isset( $_POST['phoenix_lookbook_meta_box_nonce'] ) || ! wp_verify_nonce( $_POST['phoenix_lookbook_meta_box_nonce'], 'phoenix_lookbook_save_meta_box' ) ) {
        return $post_id;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return $post_id;
    }
    if ( isset( $_POST['post_type'] ) && 'lookbooks' == $_POST['post_type'] ) {
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return $post_id;
        }
    }
    
    if ( isset( $_POST['lookbook_description'] ) ) {
        $my_data = sanitize_text_field( $_POST['lookbook_description'] );
        update_post_meta( $post_id, '_lookbook_description', $my_data );
    }
}
add_action( 'save_post', 'phoenix_lookbook_save_meta_box', 10, 2 );

// SECTION 9 : RÉCUPÉRATION DU TOP 3 DES LOOKBOOKS (pour page d'accueil)

function get_top3_viewed_lookbooks() {
    $args = array(
        'post_type'      => 'lookbooks',
        'posts_per_page' => 3,
        'meta_key'       => 'lookbook_views',
        'orderby'        => 'meta_value_num',
        'order'          => 'DESC',
        'post_status'    => 'publish'
    );
    return new WP_Query( $args );
}

// SECTION 10 : META BOX POUR LA GALERIE D'IMAGES (wp.media)

function lookbook_gallery_metabox() {
    add_meta_box(
        'lookbook_gallery_metabox',
        'Galerie d\'images',
        'lookbook_gallery_metabox_html',
        'lookbooks',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'lookbook_gallery_metabox');

function lookbook_gallery_metabox_html($post) {
    $images = get_post_meta($post->ID, '_lookbook_gallery_ids', true);
    wp_nonce_field('save_lookbook_gallery', 'lookbook_gallery_nonce');
    ?>
    <div>
        <button type="button" id="lookbook_select_images" class="button">Sélectionner des images</button>
        <input type="hidden" id="lookbook_gallery_ids" name="lookbook_gallery_ids" value="<?php echo esc_attr($images); ?>">
        <div id="lookbook_gallery_preview" style="margin-top: 15px; display: flex; gap: 10px; flex-wrap: wrap;">
            <?php
            if ($images) {
                $ids = explode(',', $images);
                foreach ($ids as $id) {
                    $img = wp_get_attachment_image_url(trim($id), 'thumbnail');
                    if ($img) {
                        echo '<img src="' . esc_url($img) . '" style="width: 80px; height: 80px; object-fit: cover;">';
                    }
                }
            }
            ?>
        </div>
    </div>
    <script>
    jQuery(document).ready(function($) {
        $('#lookbook_select_images').click(function(e) {
            e.preventDefault();
            var frame = wp.media({ title: 'Sélectionner des images', button: { text: 'Ajouter' }, multiple: true });
            frame.on('select', function() {
                var ids = [];
                var preview = '';
                frame.state().get('selection').each(function(attachment) {
                    ids.push(attachment.id);
                    preview += '<img src="' + attachment.attributes.sizes.thumbnail.url + '" style="width: 80px; height: 80px; object-fit: cover;">';
                });
                $('#lookbook_gallery_ids').val(ids.join(','));
                $('#lookbook_gallery_preview').html(preview);
            });
            frame.open();
        });
    });
    </script>
    <?php
}

function lookbook_gallery_save($post_id) {
    if (!isset($_POST['lookbook_gallery_nonce']) || !wp_verify_nonce($_POST['lookbook_gallery_nonce'], 'save_lookbook_gallery')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (isset($_POST['lookbook_gallery_ids'])) {
        update_post_meta($post_id, '_lookbook_gallery_ids', sanitize_text_field($_POST['lookbook_gallery_ids']));
    }
}
add_action('save_post', 'lookbook_gallery_save');

function lookbook_enqueue_media($hook) {
    global $post;
    if (isset($post->post_type) && $post->post_type === 'lookbooks') {
        wp_enqueue_media();
    }
}
add_action('admin_enqueue_scripts', 'lookbook_enqueue_media');

// SECTION 11 : SHORTCODE POUR AFFICHER LA GALERIE

function lookbook_gallery_shortcode() {
    global $post;
    $images = get_post_meta($post->ID, '_lookbook_gallery_ids', true);
    if (empty($images)) return '';
    
    $ids = explode(',', $images);
    $html = '<div class="lookbook-gallery row">';
    foreach ($ids as $id) {
        $url = wp_get_attachment_image_url(trim($id), 'large');
        if ($url) {
            $html .= '<div class="col-md-4 mb-3"><img src="' . esc_url($url) . '" class="img-fluid rounded shadow-sm" style="width:100%; height:250px; object-fit:cover;"></div>';
        }
    }
    $html .= '</div>';
    return $html;
}
add_shortcode('lookbook_gallery', 'lookbook_gallery_shortcode');

// Ajoute automatiquement la galerie à la fin du contenu du lookbook
function lookbook_auto_gallery($content) {
    if (get_post_type() === 'lookbooks' && !is_admin()) {
        $content .= do_shortcode('[lookbook_gallery]');
    }
    return $content;
}
add_filter('the_content', 'lookbook_auto_gallery');

// SECTION 121 : SUPPORT DES CATÉGORIES POUR LES LOOKBOOKS

function lookbook_add_categories() {
    register_taxonomy_for_object_type('category', 'lookbooks');
}
add_action('init', 'lookbook_add_categories');

?>