/* =========================================================
   Gestionnaires d'événements
   ========================================================= */

// --- Recherche : chaque barre filtre les lignes du tableau de sa section pendant la saisie ---
function surSaisieRecherche(e) {
  const champ = e.currentTarget;
  const texte = champ.value.trim().toLowerCase();
  const section = champ.closest('.presets__section');
  const liste = section.querySelector('[data-liste-tutoriels]');
  let visibles = 0;

  liste.querySelectorAll('tr').forEach((ligne) => {
    const correspond = ligne.dataset.nom.includes(texte);
    ligne.hidden = !correspond;
    if (correspond) visibles++;
  });

  section.querySelector('[data-aucun-resultat]').hidden = visibles > 0;
  // Annonce le résultat aux lecteurs d'écran
  document.getElementById(champ.getAttribute('aria-describedby')).textContent =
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
  // Le filtre en direct n'a de sens que si le tableau de la section est affiché
  document.querySelectorAll('[data-recherche]').forEach((champ) => {
    if (champ.closest('.presets__section').querySelector('[data-liste-tutoriels]')) {
      champ.addEventListener('input', surSaisieRecherche);
      champ.form.addEventListener('submit', surEnvoiRecherche);
    }
  });
  document.querySelectorAll('form[data-confirmer]').forEach((formulaire) => {
    formulaire.addEventListener('submit', surEnvoiSuppression);
  });
}

window.addEventListener('load', setupListeners);
