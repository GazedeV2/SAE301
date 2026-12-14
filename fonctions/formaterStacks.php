<?php
/**
 * Exprime une quantité en stacks : 512 → « 8 », 96 → « 1 + 32 », 12 → « 12 ».
 * (même calcul que js/formaterStacks.js)
 */
function formaterStacks(int $quantite, int $tailleStack): string
{
    $tailleStack = max(1, $tailleStack);

    if ($quantite < $tailleStack) {
        return (string) $quantite;
    }
    $stacks = intdiv($quantite, $tailleStack);
    $reste  = $quantite % $tailleStack;

    return $reste ? "$stacks + $reste" : (string) $stacks;
}
