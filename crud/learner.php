<?php

//ELEVES

//creer un eleve

post("/learners", function () use ($baseDeDonnee) {
    $data = json_decode(file_get_contents("php://input"), true);
    $learner_nom = (string) $data['nom'];
    $learner_prenom = (string) $data['prenom'];
    $learner_groupe = (int) $data['num_grp'];

    addLearner(db(), $learner_nom, $learner_prenom, $learner_groupe);

    return ["status" => "ok"];

});

//avoir un eleve avec son id

get("/learners/:learnerId", function ($param) use ($baseDeDonnee) {
    $learner_id = (int) $param['learnerId'];
    return getLearner(db(), $learner_id);
});

//modifier le mdp de l'eleve

put("/learners/:learnerId", function ($param) use ($baseDeDonnee) {
    $_PUT = read_put();

    $learner_id = (int) $param['learnerId'];
    $user_pwd = (string) $_PUT['learnerMdp'];
    updateLearnerPassword(db(), $learner_id, $user_pwd);
    return ["status" => "ok"];
});

//modifier l'etat d'un eleve

put("/learners/:learnerId/:state", function ($param) use ($baseDeDonnee) { 

    $learner_id = (int) $param['learnerId'];
    $user_etat = (string) $_PUT['learnerEtat'];
    
    updateLearnerState(db(), $learner_id, $user_etat);

    return ["status" => "ok"];

});


?>
