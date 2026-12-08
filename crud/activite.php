<?php

    function getAllActivities($conn, $params = []) {
        $sql = "SELECT a.id, a.nom, a.syllabus, a.cout, a.max_teams, p.nom AS titre_periode, p.date_debut, p.date_fin, p.couleur
                FROM Activite a
                JOIN Periode p ON p.id = a.id_periode";

        $colonnesTri = [
            "date" => "p.date_debut",
            "coin" => "a.cout",
            "name" => "a.nom"
        ];

        $tri = "a.id";
        foreach ($colonnesTri as $param => $colonne) {
            if (isset($params[$param])) {
                $sens = ($params[$param] === "false") ? "DESC" : "ASC";
                $tri = "$colonne $sens, a.id";
                break;
            }
        }

        $sql .= " ORDER BY $tri";

        $offset = max(0, (int) ($params["offset"] ?? 0));

        if (isset($params["limit"])) {
            $limit = max(0, (int) $params["limit"]);
            $sql .= " LIMIT $limit OFFSET $offset";
        } elseif ($offset > 0) {
            $sql .= " LIMIT 10000000000000000000 OFFSET $offset";
        }

        $result = mysqli_query($conn, $sql);

        $activites = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $activites[] = [
                "id" => (int) $row["id"],
                "name" => $row["nom"],
                "syllabus" => $row["syllabus"],
                "coin" => (int) $row["cout"],
                "maxTeams" => (int) $row["max_teams"],
                "period" => [
                    "title" => $row["titre_periode"],
                    "startDate" => $row["date_debut"],
                    "endDate" => $row["date_fin"],
                    "color" => $row["couleur"]
                ]
            ];
        }

        return $activites;
    }


    function getActivitie($conn, $activite_id) {
        $activite_id = (int) $activite_id;

        $sql = "SELECT a.id, a.nom, a.syllabus, a.cout, a.max_teams, p.nom AS titre_periode, p.date_debut, p.date_fin, p.couleur, AVG(n.note) AS moyenne
                FROM Activite a
                JOIN Periode p ON p.id = a.id_periode
                LEFT JOIN Note n ON n.id_activite = a.id
                WHERE a.id = $activite_id
                GROUP BY a.id, a.nom, a.syllabus, a.cout, a.max_teams, p.nom, p.date_debut, p.date_fin, p.couleur";

        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);

        if (!$row) {
            http_response_code(404);
            return ["error" => "Activité introuvable"];
        }

        $activite = [
            "id" => (int) $row["id"],
            "name" => $row["nom"],
            "syllabus" => $row["syllabus"],
            "maxTeams" => (int) $row["max_teams"],
            "coin" => (int) $row["cout"],
            "period" => [
                "title" => $row["titre_periode"],
                "startDate" => $row["date_debut"],
                "endDate" => $row["date_fin"],
                "color" => $row["couleur"]
            ],
            "mark" => (float) $row["moyenne"],
            "sessions" => [],
            "comments" => [],
            "skills" => []
        ];

        $sql = "SELECT s.id, s.date, s.heure_debut, s.id_salle, e.num_ens, e.prenom, e.nom
                FROM `Session` s
                JOIN Enseignant e ON e.num_ens = s.num_ens
                WHERE s.id_activite = $activite_id
                ORDER BY s.date, s.heure_debut, s.id";

        $result = mysqli_query($conn, $sql);

        while ($row = mysqli_fetch_assoc($result)) {
            $salle = explode("-", $row["id_salle"]);
            $numero = array_pop($salle);

            $activite["sessions"][] = [
                "id" => (int) $row["id"],
                "date" => $row["date"] . " " . $row["heure_debut"],
                "trainer" => [
                    "id" => (int) $row["num_ens"],
                    "firstName" => $row["prenom"],
                    "lastName" => $row["nom"]
                ],
                "room" => [
                    "building" => implode("-", $salle),
                    "number" => (int) $numero
                ]
            ];
        }

        $sql = "SELECT c.id, c.date_creation, c.message, e.num_etu, e.prenom, e.nom
                FROM Commentaire c
                JOIN Etudiant e ON e.num_etu = c.num_etu
                WHERE c.id_activite = $activite_id
                ORDER BY c.date_creation, c.id";

        $result = mysqli_query($conn, $sql);

        while ($row = mysqli_fetch_assoc($result)) {
            $activite["comments"][] = [
                "id" => (int) $row["id"],
                "learner" => [
                    "id" => (int) $row["num_etu"],
                    "firstName" => $row["prenom"],
                    "lastName" => $row["nom"]
                ],
                "date" => $row["date_creation"],
                "message" => $row["message"]
            ];
        }

        $sql = "SELECT nom_competence
                FROM Activite_Competence
                WHERE id_activite = $activite_id
                ORDER BY nom_competence";

        $result = mysqli_query($conn, $sql);

        while ($row = mysqli_fetch_assoc($result)) {
            $activite["skills"][] = $row["nom_competence"];
        }

        return $activite;
    }


    function setActivityMark($conn, $activite_id, $num_etu, $note) {
        $activite_id = (int) $activite_id;
        $num_etu = (int) $num_etu;
        $note = (int) $note;

        $sql = "INSERT INTO Note (num_etu, id_activite, note)
                VALUES ($num_etu, $activite_id, $note)
                ON DUPLICATE KEY UPDATE note = $note";

        mysqli_query($conn, $sql);
    }


    function deleteActivityMark($conn, $activite_id, $num_etu) {
        $activite_id = (int) $activite_id;
        $num_etu = (int) $num_etu;

        $sql = "DELETE FROM Note
                WHERE id_activite = $activite_id AND num_etu = $num_etu";

        mysqli_query($conn, $sql);
    }


    function addActivityComment($conn, $activite_id, $num_etu, $message) {
        $activite_id = (int) $activite_id;
        $num_etu = (int) $num_etu;
        $message = mysqli_real_escape_string($conn, $message);

        $sql = "INSERT INTO Commentaire (id_activite, num_etu, message)
                VALUES ($activite_id, $num_etu, '$message')";

        mysqli_query($conn, $sql);
    }

    
    function deleteActivityComment($conn, $activite_id, $commentaire_id) {
        $activite_id = (int) $activite_id;
        $commentaire_id = (int) $commentaire_id;

        $sql = "DELETE FROM Commentaire
                WHERE id = $commentaire_id AND id_activite = $activite_id";

        mysqli_query($conn, $sql);
        return mysqli_affected_rows($conn);
    }


?>