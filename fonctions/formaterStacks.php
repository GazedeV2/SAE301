<?php
/**
 * Exprime une quantité en stacks : 512 → « 8 », 96 → « 1 + 32 blocs », 65 → « 1 + 1 bloc »,
 * 12 → « 0 » (moins d'un stack : le nombre de blocs est déjà dans la colonne « Qté »).
 * (même calcul que js/formaterStacks.js)
 */
function formaterStacks(int $quantite, int $tailleStack): string
{
    $tailleStack = max(1, $tailleStack);

    $stacks = intdiv($quantite, $tailleStack);
    $reste  = $quantite % $tailleStack;

    if ($stacks === 0 || $reste === 0) {
        return (string) $stacks;
    }
    return "$stacks + $reste " . ($reste > 1 ? 'blocs' : 'bloc');
}
