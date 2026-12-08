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


    function inscrireGroupeSession($conn, $activite_id, $session_id, $groupe_id) {
        $activite_id = (int) $activite_id;
        $session_id = (int) $session_id;
        $groupe_id = (int) $groupe_id;

        mysqli_begin_transaction($conn);

        try {
            $sql = "SELECT credit FROM Groupe
                    WHERE num = $groupe_id
                    FOR UPDATE";
            $groupe = mysqli_fetch_assoc(mysqli_query($conn, $sql));

            $sql = "SELECT a.cout, a.max_teams
                    FROM `Session` s
                    JOIN Activite a ON a.id = s.id_activite
                    WHERE s.id = $session_id AND a.id = $activite_id
                    FOR UPDATE";
            $activite = mysqli_fetch_assoc(mysqli_query($conn, $sql));

            if (!$groupe || !$activite) {
                mysqli_rollback($conn);
                return "introuvable";
            }

            $sql = "SELECT i.id_session
                    FROM Inscription i
                    JOIN `Session` s ON s.id = i.id_session
                    WHERE i.num_grp = $groupe_id AND s.id_activite = $activite_id";
            $inscription = mysqli_fetch_assoc(mysqli_query($conn, $sql));

            if ($inscription) {
                mysqli_rollback($conn);
                return "deja_inscrit";
            }

            $cout = (int) $activite["cout"];

            if ((int) $groupe["credit"] < $cout) {
                mysqli_rollback($conn);
                return "credit_insuffisant";
            }

            $sql = "SELECT COUNT(*) AS nb_groupes
                    FROM Inscription
                    WHERE id_session = $session_id";
            $places = mysqli_fetch_assoc(mysqli_query($conn, $sql));

            if ((int) $places["nb_groupes"] >= (int) $activite["max_teams"]) {
                mysqli_rollback($conn);
                return "session_complete";
            }

            $sql = "INSERT INTO Inscription (num_grp, id_session, montant_paye)
                VALUES ($groupe_id, $session_id, $cout)";
            mysqli_query($conn, $sql);

            $sql = "UPDATE Groupe SET credit = credit - $cout
                    WHERE num = $groupe_id";
            mysqli_query($conn, $sql);

            mysqli_commit($conn);
            return "ok";
        } catch (mysqli_sql_exception $erreur) {
            mysqli_rollback($conn);
            throw $erreur;
        }
    }


    function desinscrireGroupeSession($conn, $activite_id, $session_id, $groupe_id) {
        $activite_id = (int) $activite_id;
        $session_id = (int) $session_id;
        $groupe_id = (int) $groupe_id;

        mysqli_begin_transaction($conn);

        try {
            $sql = "SELECT num FROM Groupe
                    WHERE num = $groupe_id
                    FOR UPDATE";
            mysqli_query($conn, $sql);

            $sql = "SELECT i.montant_paye
                    FROM Inscription i
                    JOIN `Session` s ON s.id = i.id_session
                    WHERE i.num_grp = $groupe_id
                    AND i.id_session = $session_id
                    AND s.id_activite = $activite_id
                    FOR UPDATE";
            $inscription = mysqli_fetch_assoc(mysqli_query($conn, $sql));

            if (!$inscription) {
                mysqli_rollback($conn);
                return 0;
            }

            $montant = (int) $inscription["montant_paye"];

            $sql = "DELETE FROM Inscription
                    WHERE num_grp = $groupe_id AND id_session = $session_id";
            mysqli_query($conn, $sql);

            $sql = "UPDATE Groupe SET credit = credit + $montant
                    WHERE num = $groupe_id";
            mysqli_query($conn, $sql);

            mysqli_commit($conn);
            return 1;
        } catch (mysqli_sql_exception $erreur) {
            mysqli_rollback($conn);
            throw $erreur;
        }
    }

?>