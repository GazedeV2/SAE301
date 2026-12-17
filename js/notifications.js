/* =========================================================
   Fenêtre des notifications de l'en-tête (toutes les pages)
   Les noms sont suffixés « Notifications » pour ne pas gêner
   le script propre à chaque page (qui a aussi son setupListeners).
   ========================================================= */

/* =========================================================
   Fonctions utilitaires
   ========================================================= */
function fenetreNotificationsOuverte() {
  return !document.getElementById('fenetreNotifications').hidden;
}

// Le chevron n'est utile que s'il reste des notifications plus bas
function majChevronNotifications() {
  const liste = document.getElementById('listeNotifications');
  const chevron = document.getElementById('btnSuiteNotifications');
  if (!liste || !chevron) {
    return;
  }
  const resteEnBas = liste.scrollTop + liste.clientHeight < liste.scrollHeight - 4;
  chevron.hidden = !resteEnBas;
}

// Prévient le serveur que tout a été lu, puis retire la pastille rouge
function marquerNotificationsCommeLues() {
  const fenetre = document.getElementById('fenetreNotifications');
  if (fenetre.dataset.nonLues === '0') {
    return;
  }

  const donnees = new FormData();
  donnees.append('jeton', fenetre.dataset.jeton);

  fetch(fenetre.dataset.url, { method: 'POST', body: donnees })
    .then((reponse) => {
      if (reponse.ok) {
        fenetre.dataset.nonLues = '0';
        document.getElementById('pastilleNotifications').hidden = true;
      }
    })
    .catch(() => {
      // Pas grave : elles seront marquées lues à la prochaine ouverture
    });
}

function ouvrirNotifications() {
  const fenetre = document.getElementById('fenetreNotifications');
  fenetre.hidden = false;
  document.getElementById('btnNotifications').setAttribute('aria-expanded', 'true');
  document.getElementById('titreNotifications').focus();
  majChevronNotifications();
  marquerNotificationsCommeLues();
}

function fermerNotifications(rendreFocus) {
  document.getElementById('fenetreNotifications').hidden = true;
  const cloche = document.getElementById('btnNotifications');
  cloche.setAttribute('aria-expanded', 'false');
  if (rendreFocus) {
    cloche.focus();
  }
}

/* =========================================================
   Gestionnaires d'événements
   ========================================================= */

// --- Clic sur la cloche : ouvre ou ferme la fenêtre ---
function surClicCloche() {
  if (fenetreNotificationsOuverte()) {
    fermerNotifications(false);
  } else {
    ouvrirNotifications();
  }
}

// --- Bouton × ---
function surClicFermerNotifications() {
  fermerNotifications(true);
}

// --- Chevron : descend d'une hauteur de liste ---
function surClicSuiteNotifications() {
  const liste = document.getElementById('listeNotifications');
  liste.scrollBy({ top: liste.clientHeight * 0.8, behavior: 'smooth' });
}

// --- Défilement de la liste ---
function surDefilementNotifications() {
  majChevronNotifications();
}

// --- Clic ailleurs sur la page : ferme la fenêtre ---
function surClicDocumentNotifications(e) {
  if (!fenetreNotificationsOuverte()) {
    return;
  }
  const zone = document.querySelector('.site-notifications');
  if (!zone.contains(e.target)) {
    fermerNotifications(false);
  }
}

// --- Touche Échap : ferme la fenêtre ---
function surToucheNotifications(e) {
  if (e.key === 'Escape' && fenetreNotificationsOuverte()) {
    fermerNotifications(true);
  }
}

/* =========================================================
   Mise en place des écouteurs
   ========================================================= */
function setupListenersNotifications() {
  const cloche = document.getElementById('btnNotifications');
  if (!cloche) {
    return;
  }

  cloche.addEventListener('click', surClicCloche);
  document.getElementById('btnFermerNotifications').addEventListener('click', surClicFermerNotifications);
  document.addEventListener('click', surClicDocumentNotifications);
  document.addEventListener('keydown', surToucheNotifications);

  const liste = document.getElementById('listeNotifications');
  if (liste) {
    liste.addEventListener('scroll', surDefilementNotifications);
    document.getElementById('btnSuiteNotifications').addEventListener('click', surClicSuiteNotifications);
  }
}

window.addEventListener('load', setupListenersNotifications);
