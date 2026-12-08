# ActiviDreams — Guide de développement

## Objectif

Projet INFO306 de L2 Informatique à l'USMB.

Développer le backend PHP de l'application ActiviDreams en respectant les 16 routes REST définies dans le Swagger. Le frontend est déjà fourni.

## Sources de référence

* Dépôt : <https://github.com/CrocoDuWakanda/BaseDeDonnee>
* Swagger : <http://141.95.191.245/info306/documentation/>
* Base de données : dernier fichier SQL exporté présent dans le dépôt.

Le Swagger est la référence pour les routes, les paramètres et les réponses JSON. Le fichier SQL est la référence pour la structure de la base de données.

## Architecture

* `index.php` : point d'entrée de l'API.
* `bdd.php` : connexion à la base de données.
* `utility.php` : système de routage fourni par les enseignants.
* `misc.php` : fonctions utilitaires.
* `routes/` : définition des routes et récupération des paramètres.
* `crud/` : requêtes SQL et construction des résultats.

## Conventions de développement

* Utiliser PHP et mysqli, en conservant une programmation procédurale simple.
* Conserver l'architecture et le style du code existant.
* Éviter les abstractions et les dépendances inutiles.
* Utiliser les fonctions `get()`, `post()`, `put()` et `delete()` existantes.
* Utiliser `db()` pour récupérer la connexion SQL.
* Utiliser `$_GET` pour les paramètres de requête.
* Utiliser `$_POST` pour les corps des requêtes POST.
* Utiliser `read_put()` et `read_delete()` pour les autres corps de requête.
* Utiliser `$param` pour récupérer les paramètres présents dans les URL.
* Retourner des tableaux PHP depuis les callbacks. Le routeur se charge de l'encodage JSON.
* Respecter exactement les noms, types et structures JSON du Swagger.
* Convertir explicitement les valeurs numériques en `int` ou `float` lorsque nécessaire.
* Sécuriser les requêtes SQL avec des requêtes préparées pour les valeurs provenant des utilisateurs.
* Utiliser `password_hash()` et `password_verify()` pour les mots de passe.
* Ne jamais retourner les mots de passe dans les réponses JSON.
* Utiliser des transactions SQL lorsque plusieurs opérations doivent réussir ensemble.

## Base de données

La structure de la BDD a été mise à jour le 8 décembre 2026.

Tables disponibles :

* Activite
* Activite_Competence
* Commentaire
* Competence
* Enseignant
* Enseignant_Role
* Etat
* Etudiant
* Groupe
* Inscription
* Note
* Periode
* Role
* Salle
* Session

Consulter le fichier SQL pour connaître les colonnes, leurs types, les clés primaires et les clés étrangères.

Ne pas modifier la structure de la BDD sans en informer Baptiste.

## Répartition du développement

### Baptiste — Activités et sessions

Routes :

* GET /activities
* GET /activities/{activity_id}
* POST /activities/{activity_id}/marks
* DELETE /activities/{activity_id}/marks
* POST /activities/{activity_id}/comments
* DELETE /activities/{activity_id}/comments/{comment_id}
* GET /activities/{activity_id}/sessions/{session_id}
* POST /activities/{activity_id}/sessions/{session_id}
* DELETE /activities/{activity_id}/sessions/{session_id}

Fichiers :

* routes/activite.php
* routes/session.php
* crud/activite.php
* crud/session.php

### Développeur 2 — Étudiants, équipes, états et enseignants

Routes :

* POST /learners
* GET /learners/{learner_id}
* PUT /learners/{learner_id}
* PUT /learners/{learner_id}/state
* GET /states
* GET /teams/{team_id}
* GET /trainers/{trainer_id}

Fichiers :

* routes/learner.php
* routes/state.php
* routes/teams.php
* routes/trainer.php
* crud/learner.php
* crud/state.php (à créer)
* crud/teams.php (à créer)
* crud/trainer.php

## Fichiers communs

Baptiste est responsable des modifications de :

* index.php
* utility.php
* misc.php
* Structure SQL

Chaque développeur conserve sa propre configuration locale de bdd.php.

Si une fonction commune est nécessaire, se concerter avant de la créer ou de modifier sa signature.

## Règles Git

* main : version finale stable.
* dev : branche commune de développement.
* Branches personnelles : développement individuel.

Chaque développeur travaille sur sa propre branche et ne modifie que les fichiers qui lui sont attribués.

Les fusions dans dev sont gérées par Baptiste.

Ne jamais versionner les identifiants de connexion à la BDD.

## Méthode de travail

* Développer une route à la fois.
* Vérifier le Swagger et la structure SQL avant chaque route.
* Expliquer brièvement la logique du code.
* Fournir les modifications fichier par fichier.
* Tester les routes dès que possible.
* Ne pas considérer une route comme fonctionnelle simplement parce que son code existe.
* Signaler les incohérences du Swagger et les règles métier ambiguës plutôt que d'inventer silencieusement leur fonctionnement.


