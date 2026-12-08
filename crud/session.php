<?php

    function getSession($conn, $activite_id, $session_id) {
        $activite_id = (int) $activite_id;
        $session_id = (int) $session_id;

        $sql = "SELECT s.id, s.date, s.heure_debut, s.id_salle, e.num_ens, e.prenom, e.nom
                FROM `Session` s
                JOIN Enseignant e ON e.num_ens = s.num_ens
                WHERE s.id = $session_id AND s.id_activite = $activite_id";

        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);

        if (!$row) {
            http_response_code(404);
            return ["error" => "Session introuvable pour cette activité"];
        }

        $salle = explode("-", $row["id_salle"]);
        $numero = array_pop($salle);

        return [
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


?>