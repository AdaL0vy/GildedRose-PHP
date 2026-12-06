# Gilded Rose — PHP

Refactoring du kata [Gilded Rose](https://github.com/emilybache/GildedRose-Refactoring-Kata)
(version PHP) selon les principes du clean code : nommer, découper en
fonctions, maîtriser les effets de bord, préférer l'immuable, traiter les
erreurs, éviter la duplication. Les règles métier sont décrites dans
[GildedRoseRequirements_fr.md](GildedRoseRequirements_fr.md).

## Démarche (voir `git log`)

1. **Code d'origine** : le kata tel quel.
2. **Tests de caractérisation** : ils figent le comportement existant (verts sur le code d'origine).
3. **Refactoring** : un *updater* par type d'article, choisi par une fabrique. Aucun changement de comportement.
4. **Nouvelle règle** : les articles `Conjured` se dégradent deux fois plus vite.

## Architecture

```
src/
├── GildedRose.php          boucle sur l'inventaire, délègue
├── ItemUpdaterFactory.php  choisit l'updater selon le nom
├── ItemUpdater.php         contrat : update(Item)
├── BaseItemUpdater.php     déroulé d'une journée + bornes 0 et 50 (un seul endroit)
├── DegradingItemUpdater.php articles normaux (taux 1) et Conjured (taux 2)
├── AgedBrieUpdater.php
├── BackstagePassUpdater.php
├── SulfurasUpdater.php
└── Item.php                inchangé : simple conteneur de données
```

Ajouter un nouveau type d'article = ajouter une classe et une ligne dans la fabrique.
Les entrées invalides (élément `null`, inventaire qui n'est pas un tableau) sont
refusées par le typage strict (`TypeError`).

## Lancer le projet

Prérequis : PHP 8.1+ et [Composer](https://getcomposer.org).

```sh
composer install
composer tests              # tests PHPUnit
composer phpstan            # analyse statique
composer check-cs           # style de code
php fixtures/texttest_fixture.php 5   # évolution du stock sur 5 jours
```
