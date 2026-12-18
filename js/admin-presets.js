/* =========================================================
   Gestionnaires d'événements
   ========================================================= */

// --- Recherche : filtre les lignes des deux tableaux (presets et communauté) pendant la saisie ---
function surSaisieRecherche(e) {
  const texte = e.currentTarget.value.trim().toLowerCase();
  let visibles = 0;

  document.querySelectorAll('[data-liste-tutoriels]').forEach((liste) => {
    let visiblesListe = 0;
    liste.querySelectorAll('tr').forEach((ligne) => {
      const correspond = ligne.dataset.nom.includes(texte);
      ligne.hidden = !correspond;
      if (correspond) visiblesListe++;
    });
    // Message « aucun résultat » propre à chaque tableau
    liste.closest('.tableau-admin').querySelector('[data-aucun-resultat]').hidden = visiblesListe > 0;
    visibles += visiblesListe;
  });

  // Annonce le résultat aux lecteurs d'écran
  document.getElementById('resultatRecherche').textContent =
    `${visibles} tutoriel${visibles > 1 ? 's' : ''} affiché${visibles > 1 ? 's' : ''}`;
}

// --- La touche Entrée ne recharge pas la page : le filtre est déjà appliqué ---
function surEnvoiRecherche(e) {
  e.preventDefault();
}

// --- Suppression : demande de confirmation ---
function surEnvoiSuppression(e) {
  if (!window.confirm(e.currentTarget.dataset.confirmer)) {
    e.preventDefault();
  }
}

/* =========================================================
   Mise en place des écouteurs
   ========================================================= */
function setupListeners() {
  // Le filtre en direct n'a de sens que si au moins un tableau est affiché
  if (document.querySelector('[data-liste-tutoriels]')) {
    document.getElementById('recherchePreset').addEventListener('input', surSaisieRecherche);
    document.querySelector('.recherche-admin').addEventListener('submit', surEnvoiRecherche);
  }
  document.querySelectorAll('form[data-confirmer]').forEach((formulaire) => {
    formulaire.addEventListener('submit', surEnvoiSuppression);
  });
}

window.addEventListener('load', setupListeners);
