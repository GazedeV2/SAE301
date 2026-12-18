/**
 * Exprime une quantité en stacks : 512 → « 8 », 96 → « 1 + 32 blocs », 65 → « 1 + 1 bloc »,
 * 12 → « 0 » (moins d'un stack : le nombre de blocs est déjà dans la colonne « Qté »).
 * (même calcul que fonctions/formaterStacks.php)
 */
export function formaterStacks(quantite, tailleStack) {
  const taille = Math.max(1, tailleStack);
  const stacks = Math.floor(quantite / taille);
  const reste = quantite % taille;

  if (stacks === 0 || reste === 0) {
    return String(stacks);
  }
  return `${stacks} + ${reste} ${reste > 1 ? 'blocs' : 'bloc'}`;
}
