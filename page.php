    <?php
 get_header(); 
 // Fichier page 
 //Page statique ex mentions légales
?>
<main>
        <div class="container">
    
            <?php while ( have_posts() ) : the_post(); ?>

                <article>
                    <div class=" p-4 shadow rounded border">
                
            
                        <h1><?php the_title(); ?></h1>
                
                        <?php the_content(); ?>     

                    
                    </div>  
                </article>

                <?php endwhile; ?>
        


        </div>
</main>
<?php get_footer(); ?>
