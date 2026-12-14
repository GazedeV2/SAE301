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
const SEUIL_MASQUAGE = 3;            // signalements avant masquage automatique
