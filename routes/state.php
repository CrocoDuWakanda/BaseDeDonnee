<?php

    get("/states", function () {
        header('Content-Type: application/json; charset=utf-8');
        return getStates(db());
    });

?>