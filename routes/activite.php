<?php

    get("/activities", function ($param) {
        return getAllActivities(db(), $_GET); 
    });


    get("/activities/:activitieId", function ($param) {
        $activite_id = $param["activitieId"];

        if (!ctype_digit($activite_id)) {
            http_response_code(400);
            return ["error" => "Identifiant activité invalide"];
        }

        return getActivitie(db(), $activite_id);
    });


    get("/activities/:activitieId/sessions/:sessionId", function ($param) {
        $activite_id = $param["activitieId"];
        $session_id = $param["sessionId"];

        if (!ctype_digit($activite_id) || !ctype_digit($session_id)) {
            http_response_code(400);
            return ["error" => "Identifiant invalide"];
        }

        return getSession(db(), $activite_id, $session_id);
    });





    post("/activities/:activitieId/marks", function ($param) {
        $activite_id = $param["activitieId"];
        $num_etu = $_POST["learner_id"] ?? "";
        $note = $_POST["mark"] ?? "";

        if (!ctype_digit($activite_id) || !is_string($num_etu) || !ctype_digit($num_etu)) {
            http_response_code(400);
            return ["error" => "Identifiant invalide"];
        }

        $note = filter_var($note, FILTER_VALIDATE_INT, [
            "options" => ["min_range" => -2147483648, "max_range" => 2147483647]
        ]);

        if ($note === false) {
            http_response_code(400);
            return ["error" => "La note doit être un entier"];
        }

        try {
            setActivityMark(db(), $activite_id, $num_etu, $note);
        } catch (mysqli_sql_exception $erreur) {
            if ($erreur->getCode() == 1452) {
                http_response_code(404);
                return ["error" => "Activité ou étudiant introuvable"];
            }
            throw $erreur;
        }

        exit;
    });

    post("/activities/:activitieId/comments", function ($param) {
        $activite_id = $param["activitieId"];
        $num_etu = $_POST["learner_id"] ?? "";
        $message = $_POST["message"] ?? "";

        if (!ctype_digit($activite_id) || !is_string($num_etu) || !ctype_digit($num_etu)) {
            http_response_code(400);
            return ["error" => "Identifiant invalide"];
        }

        if (!is_string($message) || trim($message) === "") {
            http_response_code(400);
            return ["error" => "Message vide ou invalide"];
        }

        try {
            addActivityComment(db(), $activite_id, $num_etu, $message);
        } catch (mysqli_sql_exception $erreur) {
            if ($erreur->getCode() == 1452) {
                http_response_code(404);
                return ["error" => "Activité ou étudiant introuvable"];
            }
            throw $erreur;
        }

        exit;
    });

    post("/activities/:activitieId/sessions/:sessionId", function ($param) {
        $activite_id = $param["activitieId"];
        $session_id = $param["sessionId"];
        $groupe_id = $_POST["team_id"] ?? "";

        if (!ctype_digit($activite_id) || !ctype_digit($session_id)
            || !is_string($groupe_id) || !ctype_digit($groupe_id)) {
            http_response_code(400);
            return ["error" => "Identifiant invalide"];
        }

        $resultat = inscrireGroupeSession(db(), $activite_id, $session_id, $groupe_id);
        if ($resultat === "introuvable") {
            http_response_code(404);
            return ["error" => "Groupe ou session introuvable pour cette activité"];
        }

        if ($resultat !== "ok") {
            $messages = [
                "deja_inscrit" => "Groupe déjà inscrit à cette activité",
                "credit_insuffisant" => "Crédits insuffisants",
                "session_complete" => "Session complète"
            ];

            http_response_code(409);
            return ["error" => $messages[$resultat]];
        }

        exit;
    });





    delete("/activities/:activitieId/marks", function ($param) {
        $data = read_delete();
        $activite_id = $param["activitieId"];
        $num_etu = $data["learner_id"] ?? "";

        if (!ctype_digit($activite_id) || !is_string($num_etu) || !ctype_digit($num_etu)) {
            http_response_code(400);
            return ["error" => "Identifiant invalide"];
        }

        deleteActivityMark(db(), $activite_id, $num_etu);
        exit;
    });

    delete("/activities/:activitieId/comments/:commentId", function ($param) {
        $activite_id = $param["activitieId"];
        $commentaire_id = $param["commentId"];

        if (!ctype_digit($activite_id) || !ctype_digit($commentaire_id)) {
            http_response_code(400);
            return ["error" => "Identifiant invalide"];
        }

        $nb_supprimes = deleteActivityComment(db(), $activite_id, $commentaire_id);

        if ($nb_supprimes === 0) {
            http_response_code(404);
            return ["error" => "Commentaire introuvable pour cette activité"];
        }

        exit;
    });

    delete("/activities/:activitieId/sessions/:sessionId", function ($param) {
        $data = read_delete();
        $activite_id = $param["activitieId"];
        $session_id = $param["sessionId"];
        $groupe_id = $data["team_id"] ?? "";

        if (!ctype_digit($activite_id) || !ctype_digit($session_id)
            || !is_string($groupe_id) || !ctype_digit($groupe_id)) {
            http_response_code(400);
            return ["error" => "Identifiant invalide"];
        }

        $nb_supprimees = desinscrireGroupeSession(db(), $activite_id, $session_id, $groupe_id);

        if ($nb_supprimees === 0) {
            http_response_code(404);
            return ["error" => "Inscription introuvable pour ce groupe et cette session"];
        }

        exit;
    });


?>