<?php

    function getTrainerById($conn, $id){
        $id = (int) $id;
        $sql = "SELECT num_ens AS id, prenom AS firstName, nom AS lastName, mail
                FROM Enseignant
                WHERE num_ens = $id";
        $resultat = mysqli_query($conn, $sql);
        $trainer = mysqli_fetch_assoc($resultat);
        if ($trainer === null) {
            return null;
        }
        $trainer['id'] = (int) $trainer['id'];
        $sql = "SELECT r.nom
                FROM Enseignant_Role er
                JOIN `Role` r ON r.id = er.id_role
                WHERE er.num_ens = $id
                ORDER BY r.nom";
        $resultat = mysqli_query($conn, $sql);
        $roles = [];
        while ($ligne = mysqli_fetch_assoc($resultat)) {
            $roles[] = $ligne['nom'];
        }
        $trainer['roles'] = [];
        if ($roles !== []) {
            $trainer['roles'][] = $roles;
        }
        $sql = "SELECT s.id, s.date, s.heure_debut, s.id_salle, a.id AS id_activite, a.nom AS nom_activite
                FROM `Session` s
                JOIN Activite a ON a.id = s.id_activite
                WHERE s.num_ens = $id
                ORDER BY s.date, s.heure_debut, s.id";
        $resultat = mysqli_query($conn, $sql);
        $trainer['sessions'] = [];
        while ($ligne = mysqli_fetch_assoc($resultat)) {
            $salle = explode('-', $ligne['id_salle'], 2);
            $trainer['sessions'][] = [
                'id' => (int) $ligne['id'],
                'date' => $ligne['date'] . ' ' . $ligne['heure_debut'],
                'room' => [
                    'building' => $salle[0],
                    'number' => (int) $salle[1]
                ],
                'activity' => [
                    'id' => (int) $ligne['id_activite'],
                    'name' => $ligne['nom_activite']
                ]
            ];
        }
        return $trainer;
    }

?>