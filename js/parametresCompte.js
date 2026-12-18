/* =========================================================
   Réglages
   ========================================================= */
const TYPES_IMAGE = ['image/jpeg', 'image/png', 'image/webp'];

/* =========================================================
   Fonctions utilitaires
   ========================================================= */

// Ouvre ou ferme le formulaire contrôlé par un bouton « Modifier »
function basculerFormulaire(bouton, ouvrir) {
  const formulaire = document.getElementById(bouton.getAttribute('aria-controls'));
  formulaire.hidden = !ouvrir;
  bouton.setAttribute('aria-expanded', String(ouvrir));

  if (ouvrir) {
    formulaire.querySelector('input:not([type="hidden"]), select')?.focus();
  } else {
    bouton.focus();
  }
}

function afficherErreurPhoto(message) {
  const champ = document.getElementById('photo');
  document.getElementById('erreur-photo').textContent = message ? `✕ ${message}` : '';
  if (message) {
    champ.setAttribute('aria-invalid', 'true');
  } else {
    champ.removeAttribute('aria-invalid');
  }
}

/* =========================================================
   Gestionnaires d'événements
   ========================================================= */

// --- Boutons « Modifier » / « Supprimer mon compte » ---
function surClicOuvrir(e) {
  const bouton = e.currentTarget;
  basculerFormulaire(bouton, bouton.getAttribute('aria-expanded') !== 'true');
}

// --- Boutons « Annuler » ---
function surClicAnnuler(e) {
  const formulaire = e.currentTarget.closest('form');
  const bouton = document.querySelector(`[aria-controls="${formulaire.id}"]`);
  formulaire.reset();
  basculerFormulaire(bouton, false);
}

// --- Confirmation du nouveau mot de passe ---
function surSaisieConfirmation() {
  const nouveau = document.getElementById('mdp-nouveau');
  const confirmation = document.getElementById('mdp-confirmation');
  confirmation.setCustomValidity(
    confirmation.value && confirmation.value !== nouveau.value
      ? 'Les deux mots de passe ne sont pas identiques.'
      : ''
  );
}

// --- Image de profil : contrôle, aperçu puis envoi automatique ---
function surChoixPhoto(e) {
  const champ = e.currentTarget;
  const fichier = champ.files[0];
  if (!fichier) return;

  if (!TYPES_IMAGE.includes(fichier.type)) {
    champ.value = '';
    afficherErreurPhoto('Seules les images JPG, PNG et WebP sont acceptées.');
    return;
  }
  if (fichier.size > Number(champ.dataset.tailleMax)) {
    champ.value = '';
    afficherErreurPhoto('L\'image dépasse 5 Mo.');
    return;
  }
  afficherErreurPhoto('');

  // Aperçu immédiat à la place de l'avatar actuel
  const ancien = document.getElementById('apercuAvatar');
  const apercu = document.createElement('img');
  apercu.src = URL.createObjectURL(fichier);
  apercu.alt = 'Nouvelle image de profil';
  apercu.className = 'profil__avatar';
  apercu.id = 'apercuAvatar';
  ancien.replaceWith(apercu);

  // La nouvelle image apparaît aussi, grisée, dans le cadre « Changer l'image de profil »
  let fond = document.getElementById('photoActuelle');
  if (!fond) {
    fond = document.createElement('img');
    fond.alt = '';
    fond.className = 'pc-photo__actuelle';
    fond.id = 'photoActuelle';
    document.querySelector('.pc-photo__boite').prepend(fond);
  }
  fond.src = apercu.src;

  document.getElementById('formPhoto').requestSubmit();
}

// --- Suppression du compte : dernière confirmation ---
function surEnvoiSuppression(e) {
  const confirme = window.confirm(
    'Supprimer définitivement ton compte ?\nTes tutoriels, likes et favoris seront effacés. Cette action est irréversible.'
  );
  if (!confirme) {
    e.preventDefault();
  }
}

/* =========================================================
   Mise en place des écouteurs
   ========================================================= */
function setupListeners() {
  // « main » : la cloche de l'en-tête a aussi un aria-controls, elle garde son propre script
  document.querySelectorAll('main button[aria-controls]').forEach((bouton) => {
    bouton.addEventListener('click', surClicOuvrir);
  });
  document.querySelectorAll('[data-annuler]').forEach((bouton) => {
    bouton.addEventListener('click', surClicAnnuler);
  });
  document.getElementById('mdp-nouveau').addEventListener('input', surSaisieConfirmation);
  document.getElementById('mdp-confirmation').addEventListener('input', surSaisieConfirmation);
  document.getElementById('photo').addEventListener('change', surChoixPhoto);
  document.getElementById('form-supprimer').addEventListener('submit', surEnvoiSuppression);
}

window.addEventListener('load', setupListeners);
