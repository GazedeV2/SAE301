// ?v= sur les imports : augmenter le numéro quand le fichier importé change (cache), le même partout où il est importé
import { mat4 } from './bibliotheques3d.js?v=1';

const HAUTEUR_YEUX = 1.62; // comme dans Minecraft

/**
 * Calcule la matrice de vue « à la première personne » du joueur.
 * lacet : rotation gauche / droite ; tangage : regard haut / bas (en radians).
 */
export function creerMatriceVuePremierePersonne(joueur) {
  const vue = mat4.create();
  mat4.rotateX(vue, vue, joueur.tangage);
  mat4.rotateY(vue, vue, joueur.lacet);
  mat4.translate(vue, vue, [-joueur.x, -(joueur.y + HAUTEUR_YEUX), -joueur.z]);
  return vue;
}
