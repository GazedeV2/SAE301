<?php
/**
 * Constantes partagées par toutes les pages.
 */

// Valeurs de `creation.statut`
const STATUT_PUBLIE    = 'publie';
const STATUT_BROUILLON = 'brouillon';
const STATUT_MASQUE    = 'masque';   // masqué après des signalements

// Envois de fichiers
const TAILLE_MAX_NBT     = 2 * 1024 * 1024;  // 2 Mo
const TAILLE_MAX_IMAGE   = 3 * 1024 * 1024;  // 3 Mo par capture
const NB_MAX_CAPTURES    = 12;               // miniature comprise
const DOSSIER_NBT        = 'uploads/nbt';
const DOSSIER_CAPTURES   = 'uploads/captures';
const TAILLE_MAX_AVATAR   = 5 * 1024 * 1024;  // 5 Mo pour l'image de profil
const DOSSIER_AVATARS    = 'uploads/avatars';

// Espace admin
const ROLE_ADMIN = 'admin';            // valeur de `utilisateur.role`
const ETAT_SIGNALEMENT_ATTENTE = 'en_attente'; // valeur de `signalement.etat`
const ETAT_SIGNALEMENT_TRAITE = 'traite';
const ETAT_SIGNALEMENT_IGNORE = 'ignore';
const SEUIL_MASQUAGE = 3;            // signalements avant masquage automatique
// Motifs proposés dans la fenêtre « Signaler » d'un tutoriel (tuto3D.php)
const MOTIFS_SIGNALEMENT = [
    'Contenu inapproprié ou choquant',
    'Spam ou publicité',
    'Construction copiée (plagiat)',
    'Fichier .nbt cassé ou trompeur',
    'Autre',
];

// Sécurité des connexions
const ESSAIS_MAX_COMPTE      = 5;    // échecs sur un même compte avant blocage
const ESSAIS_MAX_IP          = 20;   // échecs depuis une même adresse IP (plus large : réseau du lycée, de l'IUT…)
const ATTENTE_APRES_ECHECS   = 60;   // secondes de blocage après le dernier échec
const FENETRE_ECHECS         = 900;  // les échecs de plus de 15 minutes ne comptent plus
const DUREE_INACTIVITE_ADMIN = 1800; // espace admin : déconnexion après 30 minutes sans activité

// Notifications : nombres de vues qui préviennent l'auteur d'une création
const PALIERS_VUES = [10, 50, 100, 250, 500, 1000, 2500, 5000, 10000];
