# Projet AirBnB - Système de réservation de vacances

## 📋 Description du projet

Site de réservation de vacances inspiré d'Airbnb, développé en PHP/MySQL dans le cadre de l'évaluation 2.

### Fonctionnalités principales

- **Affichage en liste** : Affichage de 10 logements par page avec toutes les informations (nom, ville, prix, hôte, note, photos)
- **Pagination** : Navigation entre les pages avec page précédente, numérotation et page suivante
- **Tri dynamique** : Tri des résultats par nom, ville, prix ou propriétaire (ordre croissant/décroissant)
- **Ajout de logement** : Formulaire pour ajouter une nouvelle annonce (sans upload d'image, via URL)
- **Fonction avancée** : Conservation du tri lors du changement de page
- **Design moderne** : Interface inspirée du design officiel d'Airbnb

## 🛠️ Technologies utilisées

- PHP 7.4+
- MySQL 5.7+
- PDO pour la connexion à la base de données
- HTML5 / CSS3

## 📦 Installation

### Prérequis

- Serveur local (MAMP, XAMPP, WAMP, ou autre)
- PHP 7.4 ou supérieur
- MySQL 5.7 ou supérieur

### Étapes d'installation

1. Cloner le repository
```bash
git clone https://github.com/VOTRE_USERNAME/tp-airbnb.git
cd tp-airbnb
```

2. Importer la base de données
- Ouvrir phpMyAdmin
- Créer une nouvelle base de données nommée `airbnb-db`
- Importer le fichier SQL fourni avec les données

3. Configurer la connexion à la base de données
- Ouvrir le fichier `config.php`
- Modifier les paramètres de connexion si nécessaire :
```php
$host = '127.0.0.1';
$dbname = 'airbnb-db';
$username = 'root';
$password = '';
```

4. Lancer le serveur local et accéder au projet
```
http://localhost/tp-airbnb/index.php
```

## 📁 Structure du projet
```
tp-airbnb/
├── index.php           # Page principale avec affichage et formulaire
├── config.php          # Configuration de la base de données
└── README.md          # Documentation du projet
```

## 🗄️ Structure de la base de données

La table `listings` contient les colonnes suivantes :
- `id` : Identifiant unique
- `name` : Nom du logement
- `picture_url` : URL de l'image du logement
- `host_name` : Nom de l'hôte
- `host_thumbnail_url` : URL de la photo de l'hôte
- `price` : Prix par nuit (en €)
- `neighbourhood_group_cleansed` : Ville/quartier
- `review_scores_value` : Note moyenne (sur 5)

## 🎯 Fonctionnalités détaillées

### Affichage (/5)
- Affichage de 10 logements par page
- Informations complètes : nom, ville, prix, hôte, note, images
- Design responsive inspiré d'Airbnb

### Pagination (/3)
- Navigation entre les pages
- Affichage du numéro de page actuelle
- Boutons "Précédent" et "Suivant"
- Numérotation des pages

### Tri (/3)
- Tri par nom (ordre alphabétique)
- Tri par ville (ordre alphabétique)
- Tri par prix (croissant/décroissant)
- Tri par propriétaire (ordre alphabétique)
- Indicateurs visuels (↑/↓) pour l'ordre de tri

### Ajout (/4)
- Formulaire avec validation des champs obligatoires
- Ajout de logement via URL d'image
- Message de confirmation après ajout
- Redirection automatique

### Fonction avancée (/3)
- Conservation du tri actif lors du changement de page
- Persistance des paramètres de tri dans l'URL
- Synchronisation pagination + tri

### Bonus (+3)
- Design moderne inspiré d'Airbnb
- Interface responsive
- Effets hover et transitions fluides
- Typographie et couleurs officielles d'Airbnb

## 👥 Auteur

**Nom des participants**
- [Votre nom]
- [Nom du binôme si applicable]

## 📝 Notes

Projet réalisé dans le cadre de l'évaluation 2 - Développement et Sécurité Réseau
Établissement : [Nom de votre école]
Date : Novembre 2025