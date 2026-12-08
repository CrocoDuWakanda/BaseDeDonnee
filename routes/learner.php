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
        return $profil;
    });


    get("/learners/:learnerId", function ($param) {
        $id = (int) $param['learnerId'];
        return getLearner(db(), $id);
    });


    put("/learners/:learnerId", function ($param) {
        $id = (int) $param['learnerId'];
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

    
    put("/learners/:learnerId/:state", function ($param) {
        $id = (int) $param['learnerId'];
        $etat = $param['state'];

        updateLearnerState(db(), $id, $etat);
        return ["status" => "ok"];
    });

?>