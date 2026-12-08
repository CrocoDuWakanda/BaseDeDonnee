# ActiviDreams — Groupe 12

ActiviDreams est un projet de L2 Informatique réalisé dans le cadre du module INFO306 à l’Université Savoie Mont Blanc.

Ce dépôt contient l’API de l’application, développée en PHP procédural avec MySQL et `mysqli`. Les étudiants peuvent consulter les activités, les noter et les commenter. Chaque groupe dispose de crédits pour s’inscrire à des séances. Une inscription débite le groupe du coût de l’activité et une désinscription lui rembourse le montant payé.



## Routes de l’API

Les chemins ci-dessous sont relatifs à `/info306/gr12/`. Les paramètres envoyés dans le corps d’une requête utilisent le format `application/x-www-form-urlencoded`. Les structures JSON attendues sont détaillées dans la [documentation Swagger](http://141.95.191.245/info306/documentation/).

| Méthode | Route | Description |
|----|----|----|
| POST | `/learners` | Se connecter avec `mail` et `password`. |
| GET | `/learners/{learner_id}` | Consulter le profil d’un étudiant. |
| PUT | `/learners/{learner_id}` | Modifier son propre mot de passe avec `password`. |
| PUT | `/learners/{learner_id}/state` | Changer l’état d’un étudiant avec `state_id`. |
| GET | `/states` | Lister les états disponibles. |
| GET | `/teams/{team_id}` | Consulter les crédits, les membres et les séances d’un groupe. |
| GET | `/trainers/{trainer_id}` | Consulter un enseignant, ses rôles et ses séances. |
| GET | `/activities` | Lister les activités, avec tri par `date`, `coin` ou `name` et pagination par `limit` et `offset`. |
| GET | `/activities/{activity_id}` | Consulter une activité, ses compétences, sa note moyenne, ses commentaires et ses séances. |
| POST | `/activities/{activity_id}/marks` | Ajouter ou modifier une note avec `learner_id` et `mark`. |
| DELETE | `/activities/{activity_id}/marks` | Supprimer la note de l’étudiant indiqué par `learner_id`. |
| POST | `/activities/{activity_id}/comments` | Publier un commentaire avec `learner_id` et `message`. |
| DELETE | `/activities/{activity_id}/comments/{comment_id}` | Supprimer un commentaire de l’activité. |
| GET | `/activities/{activity_id}/sessions/{session_id}` | Consulter la date, la salle et l’enseignant d’une séance. |
| POST | `/activities/{activity_id}/sessions/{session_id}` | Inscrire un groupe à une séance avec `team_id`. |
| DELETE | `/activities/{activity_id}/sessions/{session_id}` | Désinscrire un groupe d’une séance avec `team_id`. |



## Organisation du dépôt

| Fichier ou dossier | Rôle |
|----|----|
| `index.php` | Point d’entrée de l’API. Charge les fichiers PHP nécessaires. |
| `utility.php` | Associe la méthode HTTP et l’URL à la route correspondante. |
| `routes/` | Définit les routes, lit les paramètres et appelle les fonctions du CRUD. |
| `crud/` | Contient les fonctions qui interrogent et modifient la base de données. |
| `bdd.php` | Configuration locale de la connexion MySQL. Ce fichier est exclu de Git. |
| `info306_tp_info_gr12.sql` | Export de référence pour la structure et les données de la base. |


