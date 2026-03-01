# Incident Management System

Une application web simple développée avec Laravel pour gérer des incidents (tickets).  
Ce projet illustre les opérations CRUD, l'utilisation du pattern Repository et une architecture propre.

## Fonctionnalités

- Lister tous les incidents
- Créer un nouvel incident
- Voir les détails d'un incident
- Modifier un incident
- Supprimer un incident (avec confirmation)
- Validation via Form Request
- Pattern Repository avec implémentation PDO

## Technologies utilisées

- PHP 8.1+
- Laravel 10
- MySQL (via PDO)
- Tailwind CSS (CDN)

## Prérequis

Avant de commencer, assure-toi d'avoir installé :

- [PHP](https://www.php.net/) (version 8.1 ou supérieure)
- [Composer](https://getcomposer.org/)
- Un serveur de base de données MySQL (par exemple [XAMPP](https://www.apachefriends.org/fr/index.html), [WAMP](http://www.wampserver.com/), ou [MAMP](https://www.mamp.info/))
- [Git](https://git-scm.com/) (optionnel, pour cloner le dépôt)

## Installation

1. **Clone le dépôt** (ou télécharge les fichiers) :
   ```bash
   git clone https://github.com/ton-utilisateur/Incident-Management-System.git
   cd Incident-Management-System

2. **Installe les dépendances PHP avec Composer** 
   ```bash
   composer install
   
3. **Crée le fichier d'environnement** 
   ```bash
   cp .env.example .env

4. **Génère la clé de l'application** 
   ```bash
   php artisan key:generate

5. **Configure la base de données dans le fichier .env** 
   Ouvre .env et modifie les lignes suivantes avec tes informations :

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=incidents_db   # Nom de ta base de données
   DB_USERNAME=root            # Utilisateur MySQL (souvent "root")
   DB_PASSWORD=                # Mot de passe (vide par défaut sous XAMPP)

6. **Démarre MySQL** 
   Si tu utilises XAMPP, ouvre le panneau de contrôle et clique sur Start pour MySQL.

   Si tu utilises WAMP, l'icône doit devenir verte.

   Si tu as installé MySQL séparément, assure-toi que le service est lancé.
   
7. **Crée la base de données** (si elle n'existe pas encore) :
   ```bash
   mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS incidents_db"

8. **Exécute les migrations pour créer les tables**
   ```bash
   php artisan migrate
   
9. **Lance le serveur de développement**
   ```bash
   php artisan serve

10. **Ouvrir l'app**
   Ouvre ton navigateur à l'adresse : http://localhost:8000
