/* =========================================================
   Données partagées entre les gestionnaires
   ========================================================= */
let modifie = false; // des changements n'ont pas encore été enregistrés

/* =========================================================
   Aperçu immédiat : on applique les réglages sur <html>
   (mêmes attributs que attributsPreferences() côté PHP)
   ========================================================= */
function appliquerApercu() {
  const html = document.documentElement;
  const coche = (id) => document.getElementById(id).checked;

  html.dataset.animations = coche('reduireAnimations') ? 'reduites' : 'normales';
  html.dataset.contraste = coche('contrasteEleve') ? 'eleve' : 'normal';
  html.dataset.police = coche('policeDyslexie') ? 'dyslexie' : 'normale';
  html.dataset.tailleTexte = document.getElementById('tailleTexte').value;
  html.dataset.mode = document.getElementById('modeNuit').value === '1' ? 'nuit' : 'jour';
  html.lang = document.getElementById('langue').value;
}

function marquerModifie() {
  modifie = true;
  appliquerApercu();
}

/* =========================================================
   Gestionnaires d'événements
   ========================================================= */

// --- Interrupteurs : met à jour le texte « Activé / Désactivé » ---
function surChangementInterrupteur(e) {
  const interrupteur = e.currentTarget;
  const etat = interrupteur.closest('.reglage').querySelector('.reglage__etat');
  etat.textContent = interrupteur.checked ? etat.dataset.texteActif : etat.dataset.texteInactif;
  marquerModifie();
}

// --- Listes déroulantes ---
function surChangementListe() {
  marquerModifie();
}

function surClicModifierListe(e) {
  const liste = document.getElementById(e.currentTarget.dataset.ouvrirListe);
  liste.focus();
  try {
    liste.showPicker(); // ouvre la liste (navigateurs récents)
  } catch {
    // Navigateur plus ancien : la liste a au moins reçu le focus
  }
}

// --- Mode jour / nuit ---
function surClicMode(e) {
  const bouton = e.currentTarget;
  const champ = document.getElementById('modeNuit');
  const nuit = champ.value !== '1';

  champ.value = nuit ? '1' : '0';
  bouton.textContent = nuit ? 'Passer en jour' : 'Passer en nuit';
  bouton.setAttribute('aria-pressed', String(nuit));
  document.getElementById('etatMode').textContent = nuit ? 'Nuit 🌙' : 'Jour ☀️';
  marquerModifie();
}

// --- Envoi du formulaire ---
function surEnvoiFormulaire(e) {
  if (e.submitter?.value === 'reinitialiser') {
    const confirme = window.confirm('Remettre tous les réglages par défaut ?');
    if (!confirme) {
      e.preventDefault();
      return;
    }
  }
  modifie = false; // pas d'alerte « changements non enregistrés » en partant
}

// --- Alerte si l'on quitte la page sans enregistrer ---
function surDepartPage(e) {
  if (modifie) {
    e.preventDefault();
    e.returnValue = ''; // nécessaire pour certains navigateurs
  }
}

/* =========================================================
   Mise en place des écouteurs
   ========================================================= */
function setupListeners() {
  document.querySelectorAll('.interrupteur').forEach((interrupteur) => {
    interrupteur.addEventListener('change', surChangementInterrupteur);
  });
  document.querySelectorAll('.reglage__liste').forEach((liste) => {
    liste.addEventListener('change', surChangementListe);
  });
  document.querySelectorAll('[data-ouvrir-liste]').forEach((bouton) => {
    bouton.addEventListener('click', surClicModifierListe);
  });
  document.getElementById('btnMode').addEventListener('click', surClicMode);
  document.getElementById('formParametres').addEventListener('submit', surEnvoiFormulaire);
  window.addEventListener('beforeunload', surDepartPage);
}

window.addEventListener('load', setupListeners);
