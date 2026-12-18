// ?v= sur les imports : augmenter le numéro quand le fichier importé change (cache), le même partout où il est importé
import { mat4 } from './bibliotheques3d.js?v=1';

/**
 * Calcule la matrice de vue d'une caméra qui tourne autour du centre de la structure.
 *
 * camera : { inclinaison, rotation, distance } (angles en radians)
 * taille : [x, y, z] de la structure
 */
export function creerMatriceVue(camera, taille) {
  const vue = mat4.create();
  mat4.translate(vue, vue, [0, 0, -camera.distance]);
  mat4.rotateX(vue, vue, camera.inclinaison);
  mat4.rotateY(vue, vue, camera.rotation);
  mat4.translate(vue, vue, [-taille[0] / 2, -taille[1] / 2, -taille[2] / 2]);
  return vue;
}
