# 🏋️ Profilage Sportif - Recommandations Personnalisées

## Description
Cette application web permet aux utilisateurs de recevoir un **programme d'entraînement personnalisé** en fonction de leur profil : âge, genre, fréquence et durée des séances, type de sport, objectif, niveau d'expérience et état de santé. 

Le projet génère automatiquement **3 exercices adaptés**, avec instructions détaillées et tutoriels vidéo YouTube.

---

## Lancer le projet

### Prérequis
- PHP 7.x ou supérieur
- Serveur web local (ex : [XAMPP](https://www.apachefriends.org/fr/index.html), WAMP, MAMP)
- Navigateur moderne (Chrome, Firefox, Edge, Safari)

### Instructions
1. Clonez ou téléchargez le projet dans le répertoire `htdocs` ou `www` de votre serveur local.
2. Démarrez votre serveur Apache et MySQL si nécessaire.
3. Accédez au projet via votre navigateur :  
nuitdelinfo2025.infinityfree.me

4. Remplissez le questionnaire pour obtenir vos **recommandations personnalisées**.

---

## Structure du projet
- `index.php` : Page principale avec le formulaire et l’affichage des résultats.
- `style` : Contient les styles CSS intégrés dans le `<head>` de `index.php`.
- `exercices` : Base de données interne (tableau PHP) regroupant les exercices par catégorie et niveau.
- `videos` : Les exercices contiennent des liens YouTube intégrés pour les tutoriels.

---

## Choix techniques
- **PHP** pour la logique serveur et la génération dynamique des recommandations.
- **HTML/CSS** pour l’interface responsive et moderne.
- **YouTube Embedded** pour intégrer les tutoriels vidéo.
- **Tableau PHP multidimensionnel** pour stocker les exercices et leurs niveaux.
- **Formulaire dynamique** avec POST pour récupérer les réponses et afficher les exercices adaptés.

### Difficultés rencontrées
- Garantir un **minimum de 3 exercices** quel que soit le profil utilisateur.
- Gérer les **différents niveaux** et compléter avec des exercices polyvalents si la catégorie principale n’a pas assez d’options.
- Mise en place d’une interface **responsive et agréable** tout en restant simple et lisible.
- Gestion des cas où certains niveaux ou catégories n’ont pas d’exercices disponibles.

---

## Lien direct vers la page fonctionnelle
[Accéder à la démo du profilage sportif](http://localhost/nom_du_dossier_du_projet/)

---

## Améliorations possibles
- Ajouter une **base de données MySQL** pour stocker dynamiquement les exercices.
- Intégrer un **compteur de progression** ou historique utilisateur.
- Ajouter des **suggestions de séances complètes** par semaine.
- Optimiser la **compatibilité mobile** et améliorer le design UX/UI.

---

**Auteur :** l'équipe **Les n'infomans** 
**Date :** 2025
