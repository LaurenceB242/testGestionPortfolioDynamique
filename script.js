const filterInput = document.getElementById('techFilter');
const toggleBtn = document.getElementById('toggleSuggestions');
const suggestionsMenu = document.getElementById('suggestionsMenu');
const suggestionItems = document.querySelectorAll('.suggestion-item');
const cards = document.querySelectorAll('.card-link');

// 1. Fonction principale de filtrage (réutilisable)
function executerFiltre(valeurRecherche) {
    const searchWord = valeurRecherche.toLowerCase().trim();

    cards.forEach(card => {
        const cardTechs = card.getAttribute('data-tech') || "";

        if (searchWord === "" || cardTechs.includes(searchWord)) {
            card.style.display = "block";
        } else {
            card.style.display = "none";
        }
    });
}

// 2. Événement clavier d'origine (Amélioré)
filterInput.addEventListener('input', function(e) {
    executerFiltre(e.target.value);
});

// 3. Ouvrir / Fermer le menu via le bouton flèche
toggleBtn.addEventListener('click', function(e) {
    e.stopPropagation();
    const estOuvert = suggestionsMenu.style.display === 'block';
    suggestionsMenu.style.display = estOuvert ? 'none' : 'block';

    // Optionnel : fait pivoter légèrement le triangle quand c'est ouvert
    toggleBtn.style.transform = estOuvert ? 'rotate(0deg)' : 'rotate(180deg)';
});

// 4. Si on clique sur une suggestion de la liste
suggestionItems.forEach(item => {
    item.addEventListener('click', function() {
        const valeurId = this.getAttribute('data-value');

        // On remplit le champ de texte avec la valeur choisie
        filterInput.value = valeurId;

        // On lance le filtrage
        executerFiltre(valeurId);

        // On referme le menu
        suggestionsMenu.style.display = 'none';
        toggleBtn.style.transform = 'rotate(0deg)';
    });
});

// 5. Fermer la liste si on clique n'importe où ailleurs sur la page
document.addEventListener('click', function() {
    suggestionsMenu.style.display = 'none';
    toggleBtn.style.transform = 'rotate(0deg)';
});