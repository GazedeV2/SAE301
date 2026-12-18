# Cubarium

Site de tutoriels de construction Minecraft en 3D, réalisé dans le cadre de la **SAE 301**.

On y explore en 3D des structures officielles du jeu (les « presets ») et les créations de la communauté, couche par couche, pour les reproduire dans son propre monde sans lancer le jeu.

Projet étudiant non commercial, non affilié à Mojang ni à Microsoft.

**Équipe** : Mathéo Lapierre, Mathys Herrero, Lilou Terris, Lenny Baremond et Loane Besson.

---

## Fonctionnalités

- **Accueil** (`index.php`) : présentation du site et accès rapides (compte, tutoriels, paramètres).
- **Tutoriels** (`tutos.php`) : liste des tutoriels avec recherche et filtres (dimension, difficulté, taille, temps de construction), recommandations et favoris pour les membres connectés.
- **Tutoriel en 3D** (`tuto3D.php`) :
  - vue 3D de la structure, à faire tourner et zoomer ;
  - mode tutoriel couche par couche, avec la liste des matériaux en piles de 64 ;
  - vue Minecraft à la première personne (déplacements, vol, no clip avec la touche N) ;
  - description, vidéo YouTube (facultative), captures, « J'aime », favoris et signalement.
- **Publier** (`publier.php`) : envoi d'un fichier `.nbt` de bloc de structure, analysé dans le navigateur (dimensions, nombre et types de blocs), avec captures, description et vidéo. Brouillons possibles. Un guide en 6 étapes explique la marche à suivre.
- **Compte** :
  - `connexion.php` : connexion et inscription ;
  - `compte.php` : mes tutoriels publiés et mes brouillons ;
  - `parametresCompte.php` : pseudo, e-mail, mot de passe, image de profil, niveau, thèmes favoris, suppression du compte ;
  - `parametres.php` : accessibilité et affichage (mode nuit, contraste élevé, police pour la dyslexie, taille du texte, animations réduites…), notifications et confidentialité.
- **Notifications** : cloche dans l'en-tête de toutes les pages.
- **Espace admin** (`admin/`) : tableau de bord et statistiques, signalements et historique des décisions, tutoriels (presets officiels et tutoriels de la communauté, modifiables par l'admin), utilisateurs (suspension), catégories.
- **Pages du pied de page** : règlement, mentions légales, CGU, confidentialité, à propos, contact, et page 404.

---

## Installation en local (XAMPP)

1. Installer [XAMPP](https://www.apachefriends.org/) avec PHP 8.2 ou plus récent.
2. Placer le projet dans `C:\xampp\htdocs\SAE301\SAE301`.
3. Démarrer **Apache** et **MySQL** depuis le panneau XAMPP.
4. Dans phpMyAdmin (`http://localhost/phpmyadmin`), créer une base `cubariumbdd` en `utf8mb4_unicode_ci`, puis y importer `BDD/cubariumbdd.sql`.
5. Vérifier les accès à la base dans `config/config.php` (par défaut : `root`, sans mot de passe, port 3306).
6. Ouvrir `http://localhost/SAE301/SAE301/`.

**Compte admin de test** (présent dans `BDD/cubariumbdd.sql`, pour le développement local uniquement) : e-mail `admin@cubarium.test`, mot de passe `admin`.

Une connexion Internet est nécessaire : les bibliothèques JavaScript et les textures Minecraft sont chargées depuis des CDN (voir plus bas).

---

## Arborescence

```
├── index.php, tutos.php, tuto3D.php, publier.php…   Pages du site
├── admin/          Pages de l'espace admin
├── actions/        Adresses sans page : déconnexion, appels du JavaScript (pseudo disponible, notifications lues)
├── fonctions/      Une fonction PHP par fichier (requêtes, affichage, validation…)
├── js/             Scripts des pages (un fichier par page, plus des modules pour la 3D)
├── css/style.css   La feuille de style unique du site
├── config/         Connexion à la base ($pdo, config.php) et constantes partagées (constantes.php)
├── BDD/            Script SQL de la base
├── donnees/        Données des blocs Minecraft (noms, piles)
├── fonts/          Polices (Poppins, Pixelify Sans, OpenDyslexic) et leurs licences
├── images/         Images en .webp et icônes SVG
└── uploads/        Fichiers envoyés par les membres (.nbt, captures, avatars)
```

L'en-tête et le pied de page sont communs à toutes les pages : `fonctions/afficherEnTete.php` et `fonctions/afficherPiedDePage.php`.

---

## Technologies

- **PHP 8** avec PDO, sessions, jetons anti-CSRF et mots de passe hachés (`password_hash`).
- **MySQL / MariaDB** (base `cubariumbdd`, en `utf8mb4`).
- **HTML, CSS et JavaScript** sans framework.
- [**NBTify**](https://github.com/Offroaders123/NBTify) : lecture des fichiers `.nbt` sur la page de publication.
- [**Deepslate**](https://github.com/misode/deepslate) : affichage 3D des structures (avec gl-matrix).
- **Textures Minecraft** : chargées depuis [misode/mcmeta](https://github.com/misode/mcmeta).

Les adresses des bibliothèques 3D sont regroupées dans `js/bibliotheques3d.js`.

Fichiers `.nbt` acceptés : blocs de structure Java Edition, à l'ancien format (`Name` / `Properties`) comme au format des versions récentes (`id` / `properties`, voir `js/normaliserStructure.js`). Taille maximale : 2 Mo.

---

## Règles de travail de l'équipe

- **Git** : travailler sur une branche au nom explicite (ex. `ajoutPageAccueil`), puis fusionner dans la branche commune `Dev`.
- **Nommage** : camelCase pour les fichiers, fonctions et classes. Les classes CSS suivent le préfixe de leur page (`accueil-`, `tuto3d-`, `pc-`…).
- **PHP** : une fonction par fichier dans `fonctions/`, et chaque texte affiché passe par `e()` (échappement HTML).
- **CSS** : un seul fichier, `css/style.css`, découpé en parties par page.
- **JavaScript** : camelCase et programmation événementielle. Les écouteurs sont posés dans une fonction `setupListeners`, lancée après le chargement de la page.
- **Cache** : charger les CSS et JS avec `urlVersionnee()` pour que les navigateurs prennent toujours la dernière version. Pour les modules JS importés (`import … from './x.js?v=1'`), augmenter le numéro `?v=` quand le fichier change, avec le même numéro dans tous les fichiers qui l'importent.
- **Accessibilité** : textes alternatifs en français pour les images, navigation au clavier, réglages d'accessibilité respectés (mode nuit, contraste, dyslexie, animations réduites).
- **Responsive** : flexbox ou grid d'abord, puis media queries.
- **Médias** : images en `.webp`, vidéos en liens YouTube.
- **Design** : suivre la maquette. Les marges, boutons, cartes et couleurs communs sont définis par des variables CSS (`--marge-cote`, `--bouton-rayon`, `--titre-1`…), à partir de la page `parametresCompte.php`.
