/**
 * Vue « Minecraft » : garde le joueur dans une zone autour de la structure,
 * pour qu'il ne puisse pas s'en éloigner à l'infini et se perdre
 * (comme la bordure du monde dans Minecraft).
 *
 * joueur : { x, y, z (position des pieds), vitesseY… }
 * taille : [x, y, z] de la structure
 * marge  : nombre de blocs autorisés autour de la structure, dans chaque direction
 *
 * Renvoie true si le joueur a été arrêté par la limite.
 */
export function limiterEloignement(joueur, taille, marge) {
  let bloque = false;

  // On ramène une coordonnée entre min et max, et on note si elle a été corrigée
  const borner = (valeur, min, max) => {
    const corrigee = Math.min(max, Math.max(min, valeur));
    if (corrigee !== valeur) bloque = true;
    return corrigee;
  };

  joueur.x = borner(joueur.x, -marge, taille[0] + marge);
  joueur.z = borner(joueur.z, -marge, taille[2] + marge);

  const y = borner(joueur.y, -marge, taille[1] + marge); // sous le sol : seulement en no clip
  if (y !== joueur.y) {
    joueur.y = y;
    joueur.vitesseY = 0;
  }
  return bloque;
}
