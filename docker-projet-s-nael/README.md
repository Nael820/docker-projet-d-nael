# docker-projet-s-nael


Projet conteneurisé — Générateur de noms de groupes de musique


## Table des matières


- [But du projet](#but-du-projet)
- [Prérequis](#prérequis)
- [Lancer le projet (dev)](#lancer-le-projet-dev)
- [Construire l'image pour production](#construire-limage-pour-production)
- [Structure du dépôt](#structure-du-dépôt)
- [Gestion des environnements](#gestion-des-environnements)
- [Ce qui change entre dev et prod](#ce-qui-change-entre-dev-et-prod)
- [Liens utiles]
- [Remarques]


## But du projet


Application web simple qui :
- teste la connexion à la base de données ;
- génère 10 noms aléatoires sur le template `The {adjective} {noun}` ;
- les noms sont stockés et lus depuis une base MySQL initialisée au démarrage.


## Prérequis


- Docker 24+ et Docker Compose V2
- Unix-like (Linux / macOS) ou Windows avec WSL2 recommandé


## Lancer le projet (dev)


1. Copier le fichier d'exemple d'environnement :


```bash
cp .env.dist .env