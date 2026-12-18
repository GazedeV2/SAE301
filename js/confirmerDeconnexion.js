/* =========================================================
   Bouton « Se déconnecter » de l'en-tête (toutes les pages) :
   demande une confirmation avant d'envoyer le formulaire
   ========================================================= */
function surEnvoiDeconnexion(e) {
  const confirme = window.confirm('Es-tu sûr de vouloir te déconnecter ?');
  if (!confirme) {
    e.preventDefault(); // on reste connecté
  }
}

function setupListenersDeconnexion() {
  const formulaire = document.querySelector('.site-entete__deconnexion');
  if (!formulaire) {
    return; // visiteur non connecté : pas de bouton
  }
  formulaire.addEventListener('submit', surEnvoiDeconnexion);
}

window.addEventListener('DOMContentLoaded', setupListenersDeconnexion);
