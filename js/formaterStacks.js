/**
 * Exprime une quantité en stacks : 512 → « 8 », 96 → « 1 + 32 », 12 → « 12 ».
 * (même calcul que fonctions/formaterStacks.php)
 */
export function formaterStacks(quantite, tailleStack) {
  const taille = Math.max(1, tailleStack);

  if (quantite < taille) {
    return String(quantite);
  }
  const stacks = Math.floor(quantite / taille);
  const reste = quantite % taille;

  return reste ? `${stacks} + ${reste}` : String(stacks);
}
