<?php

    post("/learners", function () {
        $mail = $_POST['mail'] ?? '';
        $password = $_POST['password'] ?? '';
        if (!is_string($mail) || !is_string($password) || trim($mail) === '' || $password === '') {
            http_response_code(400);
            return ["error" => "Mail et mot de passe obligatoires"];
        }
        $profil = connecterLearner(db(), trim($mail), $password);
        if ($profil === null) {
            http_response_code(401);
            return ["error" => "Mail ou mot de passe incorrect"];
        }

        session_start();
        session_regenerate_id(true);
        $_SESSION["learner_id"] = (int) $profil["id"];
        return $profil;
    });


    get("/learners/:learnerId", function ($param) {
        header('Content-Type: application/json; charset=utf-8');
        $id = filter_var($param['learnerId'], FILTER_VALIDATE_INT);
        if ($id === false || $id < 1) {
            http_response_code(400);
            return ["error" => "Identifiant étudiant invalide"];
        }
        $learner = getLearnerById(db(), $id);
        if ($learner === null) {
            http_response_code(404);
            return ["error" => "Étudiant introuvable"];
        }
        return $learner;
    });


    put("/learners/:learnerId", function ($param) {
        $id = filter_var($param['learnerId'], FILTER_VALIDATE_INT);
        if ($id === false || $id < 1) {
            http_response_code(400);
            return ["erreur" => "Identifiant étudiant invalide"];
        }

        session_start();

        if (!isset($_SESSION["learner_id"])) {
            http_response_code(401);
            return ["erreur" => "Connexion requise"];
        }
        if ($_SESSION["learner_id"] !== $id) {
            http_response_code(403);
            return ["erreur" => "Tu peux uniquement modifier ton propre mot de passe"];
        }

        $data = read_put();
        $motDePasse = $data['password'] ?? null;
        if (!is_string($motDePasse) || $motDePasse === '') {
            http_response_code(400);
            return ["erreur" => "Mot de passe manquant"];
        }
        if (!updateLearnerPassword(db(), $id, $motDePasse)) {
            http_response_code(404);
            return ["erreur" => "Étudiant introuvable"];
        }
        return ["status" => "ok"];
    });

    
    put("/learners/:learnerId/state", function ($param) {
        $data = read_put();
        $id = filter_var($param['learnerId'], FILTER_VALIDATE_INT);
        $etat = filter_var($data['state_id'] ?? null, FILTER_VALIDATE_INT);
        if ($id < 1 || $etat < 1) {
            http_response_code(400);
            return ["erreur" => "Identifiant étudiant ou état invalide"];
        }
        if (!updateLearnerState(db(), $id, $etat)) {
            http_response_code(404);
            return ["erreur" => "Étudiant ou état introuvable"];
        }
        return ["status" => "ok"];
    });

?>