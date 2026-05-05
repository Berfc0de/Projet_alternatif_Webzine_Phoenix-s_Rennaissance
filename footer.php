<?php
// Fichier Footer 
// Pied de page du site avec menu, copyright et scripts
?>

<!-- Pied de page avec fond sombre et texte blanc centré -->
<footer class="bg-dark text-white text-center py-4 mt-5">
    <p>&copy; 2026 - Phoenix's Rennaissance</p>
    
    <!-- Menu du footer (emplacement "menubas") -->
    <nav>
        <?php wp_nav_menu (array (
            'theme_location' => 'menubas'
        )); ?>
    </nav>
</footer>

<!-- Scripts Bootstrap (nécessaire pour le menu hamburger et les composants interactifs) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Script Leaflet (pour les cartes, si utilisées quelque part) -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

// Effet sticky header (le header reste collé en haut quand on descend)
// Source : https://developer.mozilla.org/fr/docs/Web/API/Element/classList

<script>
    // Récupération de l'élément header
    var header = document.getElementById("stlogo");

    // Création d'un espaceur pour éviter un saut visuel quand le header devient sticky
    var spacer = document.createElement("div");
    spacer.id = "stlogo-spacer";
    spacer.style.display = "none";
    header.parentNode.insertBefore(spacer, header.nextSibling);

    function add_class_on_scroll() { 
        header.classList.add("sticky"); 
        spacer.style.height = header.offsetHeight + 'px';
        spacer.style.display = 'block';
    } 
    
    function remove_class_on_scroll() { 
        header.classList.remove("sticky"); 
        spacer.style.display = 'none';
    }

    var ticking = false;

    // Écouteur d'événement scroll
    window.addEventListener('scroll', function(){ 
        if(!ticking) {
            window.requestAnimationFrame(function() {
                var scrollpos = window.scrollY;
                if (scrollpos > 10) { 
                    add_class_on_scroll(); 
                } else { 
                    remove_class_on_scroll(); 
                }
                ticking = false; 
            });
            ticking = true;
        }
    });
</script>

<!-- Point d'ancrage obligatoire pour que WordPress et les plugins ajoutent leurs scripts -->
<?php wp_footer(); ?>

</body>
</html>