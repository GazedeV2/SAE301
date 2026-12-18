/* =========================================================
   Réglages et données partagées
   ========================================================= */
const DELAI_VERIFICATION = 400; // ms d'attente après la dernière frappe
const REGLE_PSEUDO = /^[A-Za-z0-9_]{3,20}$/;

let minuteurPseudo = null;
let pseudoPris = false;    // dernière réponse du serveur pour le pseudo saisi
let requeteEnCours = null; // pour annuler une vérification devenue inutile

/* =========================================================
   Fonctions utilitaires
   ========================================================= */
function afficherErreur(champ, message) {
  const zone = document.getElementById(champ.dataset.erreur);
  zone.textContent = message ? `✕ ${message}` : '';
  if (message) {
    champ.setAttribute('aria-invalid', 'true');
  } else {
    champ.removeAttribute('aria-invalid');
  }
}

// Même règle que fonctions/estMotDePasseValide.php
function estMotDePasseValide(motDePasse) {
  return motDePasse.length >= 8 && /\p{L}/u.test(motDePasse) && /\d/.test(motDePasse);
}

async function verifierPseudo(champ) {
  const pseudo = champ.value.trim();
  pseudoPris = false;

  if (pseudo === '') {
    afficherErreur(champ, '');
    return;
  }
  if (!REGLE_PSEUDO.test(pseudo)) {
    afficherErreur(champ, '3 à 20 caractères : lettres sans accent, chiffres et _ uniquement.');
    return;
  }

  requeteEnCours?.abort();
  requeteEnCours = new AbortController();
  try {
    const reponse = await fetch(`actions/verifierPseudo.php?pseudo=${encodeURIComponent(pseudo)}`,
                                { signal: requeteEnCours.signal });
    const resultat = await reponse.json();
    pseudoPris = !resultat.disponible;
    afficherErreur(champ, pseudoPris ? 'Ce pseudo est déjà pris. Essaie-en un autre.' : '');
  } catch (erreur) {
    // Requête annulée ou serveur injoignable : le serveur vérifiera à l'envoi
  }
}

/* =========================================================
   Gestionnaires d'événements
   ========================================================= */

// --- Pseudo : vérification pendant la saisie ---
function surSaisiePseudo(e) {
  const champ = e.currentTarget;
  clearTimeout(minuteurPseudo);
  minuteurPseudo = setTimeout(() => verifierPseudo(champ), DELAI_VERIFICATION);
}

// --- Mot de passe : l'aide devient verte quand la règle est respectée ---
function surSaisieMotDePasse(e) {
  const champ = e.currentTarget;
  const valide = estMotDePasseValide(champ.value);
  document.getElementById('aide-mdp').classList.toggle('champ__aide--valide', valide);
  if (valide) afficherErreur(champ, '');
}

function surSortieMotDePasse(e) {
  const champ = e.currentTarget;
  if (champ.value !== '' && !estMotDePasseValide(champ.value)) {
    afficherErreur(champ, '8 caractères minimum, avec au moins une lettre et un chiffre.');
  }
}

// --- Envoi de l'inscription : on bloque si le pseudo est déjà pris ---
function surEnvoiInscription(e) {
  const champPseudo = document.getElementById('inscription-pseudo');
  if (pseudoPris) {
    e.preventDefault();
    champPseudo.focus();
  }
}

// --- Lien « Inscris-toi à droite » : place le curseur dans le formulaire ---
function surClicLienInscription(e) {
  e.preventDefault();
  document.getElementById('inscription-email').focus();
}

/* =========================================================
   Mise en place des écouteurs
   ========================================================= */
function setupListeners() {
  const champPseudo = document.getElementById('inscription-pseudo');
  const champMdp = document.getElementById('inscription-mdp');

  // Chaque champ connaît sa zone d'erreur
  champPseudo.dataset.erreur = 'erreur-pseudo';
  champMdp.dataset.erreur = 'erreur-mdp';

  champPseudo.addEventListener('input', surSaisiePseudo);
  champMdp.addEventListener('input', surSaisieMotDePasse);
  champMdp.addEventListener('blur', surSortieMotDePasse);
  document.getElementById('formInscription').addEventListener('submit', surEnvoiInscription);
  document.querySelector('a[href="#inscription-email"]').addEventListener('click', surClicLienInscription);
}

window.addEventListener('load', setupListeners);
