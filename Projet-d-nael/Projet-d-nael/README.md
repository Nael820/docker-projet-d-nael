# Table des matières

- [Objectif du projet](#objectif-du-projet)
- [Structure du projet](#structure-du-projet)
- [Description des services Docker](#description-des-services-docker)
  - [1 Base de données MySQL](#base-de-données-mysql)
  - [2 Application Web PHP](#application-web-php)
  - [3 Adminer](#adminer)
- [Fichier env](#fichier-env)
- [Instructions pour lancer le projet](#instructions-pour-lancer-le-projet)
- [Accès aux services](#accès-aux-services)
  - [1 Application web PHP](#application-web-php-1)
  - [2 Adminer](#adminer-1)
- [Construire l’image en production](#construire-image-en-production)
- [Conclusion](#conclusion)

# Objectif du projet

Ce projet met en place une application web permettant :

- de vérifier la connexion à une base MySQL,
- de générer automatiquement 10 noms de groupes au format :
  **The {adjective} {noun}**,
- en utilisant des valeurs stockées dans une base MySQL initialisée grâce au fichier `init.sql`.

Technologies utilisées :

- PHP 8 + Apache  
- MySQL 8  
- Adminer  
- Docker Compose

# Structure du projet

```
.
├─ compose.yaml
├─ .env
├─ README.md
├─ web/
│  ├─ Dockerfile
│  └─ index.php
└─ db/
   └─ init.sql
```

# Description des services Docker

## Base de données MySQL

- Basée sur l'image officielle `mysql:8.0`.
- Les tables et données sont créées automatiquement via `db/init.sql`.
- Contient au minimum 10 adjectifs et 10 noms.
- Stockage persistant via le volume `db_data`.
- Aucun port n’est exposé sur la machine hôte pour plus de sécurité.

## Application Web PHP

- Construite grâce au Dockerfile présent dans `web/`.
- Repose sur l'image `php:8.2-apache`.
- Communication avec MySQL via PDO.
- L'application propose :
  - un bouton pour tester la connexion MySQL,
  - un bouton pour générer 10 noms de groupes.
- Accessible via :  
  **http://localhost:8085**

## Adminer

- Interface SQL simplifiée accessible via navigateur.
- Connectée automatiquement au service `db`.
- Disponible à :  
  **http://localhost:8086**

# Fichier env

Ce fichier regroupe toutes les variables d’environnement nécessaires.

⚠️ **Ne jamais versionner ce fichier dans Git** (informations sensibles).

Exemple :

```
MYSQL_ROOT_PASSWORD=rootpassword
MYSQL_DATABASE=bandnames
MYSQL_USER=banduser
MYSQL_PASSWORD=bandpass

WEB_PORT=80
DB_HOST=db
DB_PORT=3306
DB_NAME=bandnames
DB_USER=banduser
DB_PASSWORD=bandpass
```

# Instructions pour lancer le projet

Tous les éléments ci-dessous fonctionnent en copier-coller.

### 1. Vérifier que Docker est opérationnel

- Docker Desktop doit être lancé.
- Sur WSL2, s’assurer que l’intégration Docker est activée.

### 2. Créer le fichier `.env`

```
nano .env
```

Y insérer :

```
MYSQL_ROOT_PASSWORD=rootpassword
MYSQL_DATABASE=bandnames
MYSQL_USER=banduser
MYSQL_PASSWORD=bandpass

WEB_PORT=80
DB_HOST=db
DB_PORT=3306
DB_NAME=bandnames
DB_USER=banduser
DB_PASSWORD=bandpass
```

Enregistrer :  
`CTRL + O` → Entrée → `CTRL + X`

### 3. Lancer le projet

```
docker compose up --build
```

Une fois MySQL, Apache et Adminer initialisés, l’application est prête.

# Accès aux services

## Application web PHP

http://localhost:8085

Fonctionnalités visibles :

- Bouton **Tester la connexion** :  
  affiche « Communication avec la base de données établie ».
- Bouton **Générer 10 noms** :  
  exemples possibles :
  - The Golden Wolves  
  - The Silent Rockets  
  - The Broken Biscuits  

## Adminer

http://localhost:8086

Paramètres de connexion :

- Serveur : `db`
- Utilisateur : `banduser`
- Mot de passe : `bandpass`
- Base : `bandnames`

Les tables `adjectives` et `nouns` devraient être présentes avec au moins 10 entrées chacune.

# Construire image en production

```
docker build -t bandnamesgenerator-php:1.0.0 ./web
```

L’image obtenue peut ensuite être poussée vers un registre ou utilisée telle quelle.

# Conclusion

Ce projet montre comment :

- initialiser automatiquement une base MySQL,
- développer une petite application PHP,
- créer une image Docker personnalisée,
- orchestrer plusieurs services avec Docker Compose,
- gérer proprement un fichier `.env`.

Le tout constitue une base simple, propre et exploitable pour un environnement de développement ou de démonstration.
