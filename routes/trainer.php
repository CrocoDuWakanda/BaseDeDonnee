<?php

    get("/trainers/:trainerId", function ($param) {
        header('Content-Type: application/json; charset=utf-8');
        $id = filter_var($param['trainerId'], FILTER_VALIDATE_INT);
        if ($id === false || $id < 1) {
            http_response_code(400);
            return ["error" => "Identifiant enseignant invalide"];
        }
        $trainer = getTrainerById(db(), $id);
        if ($trainer === null) {
            http_response_code(404);
            return ["error" => "Enseignant introuvable"];
        }
        return $trainer;
    });

?>