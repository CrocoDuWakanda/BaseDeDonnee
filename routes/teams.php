<?php

    get("/teams/:teamId", function ($param) {
        header('Content-Type: application/json; charset=utf-8');
        $id = filter_var($param['teamId'], FILTER_VALIDATE_INT);
        if ($id === false || $id < 1) {
            http_response_code(400);
            return ["error" => "Identifiant de groupe invalide"];
        }
        $team = getTeamById(db(), $id);
        if ($team === null) {
            http_response_code(404);
            return ["error" => "Groupe introuvable"];
        }
        return [$team];
    });



?>