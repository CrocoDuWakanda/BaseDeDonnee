<?php

    function getStates($conn){
        $sql = "SELECT id, titre AS title, couleur AS color, icone AS icon
                FROM Etat
                ORDER BY id";
        $resultat = mysqli_query($conn, $sql);
        $etats = [];
        while ($ligne = mysqli_fetch_assoc($resultat)) {
            $ligne['id'] = (int) $ligne['id'];
            $etats[] = $ligne;
        }
        return $etats;
    }

?>