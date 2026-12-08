<?php

    function getTeamById($conn, $id){
        $id = (int) $id;
        $sql = "SELECT num, nom, credit
                FROM Groupe
                WHERE num = $id";
        $resultat = mysqli_query($conn, $sql);
        $ligne = mysqli_fetch_assoc($resultat);
        if ($ligne === null) {
            return null;
        }
        $team = [
            'id'       => (int) $ligne['num'],
            'name'     => $ligne['nom'],
            'credit'   => (int) $ligne['credit'],
            'learners' => [],
            'sessions' => []
        ];
        $sql = "SELECT num_etu
                FROM Etudiant
                WHERE num_grp = $id
                ORDER BY num_etu";

        $resultat = mysqli_query($conn, $sql);
        while ($ligne = mysqli_fetch_assoc($resultat)) {
            $team['learners'][] = getLearnerById($conn, $ligne['num_etu']);
        }
        $sql = "SELECT s.id AS session_id, s.num_ens,
                    a.id AS activite_id, a.nom AS activite_nom,
                    a.syllabus, a.cout, a.max_teams,
                    p.nom AS periode_nom, p.date_debut, p.date_fin, p.couleur
                FROM Inscription i
                JOIN `Session` s ON s.id = i.id_session
                JOIN Activite a ON a.id = s.id_activite
                JOIN Periode p ON p.id = a.id_periode
                WHERE i.num_grp = $id
                ORDER BY s.date, s.heure_debut, s.id";
        $resultat = mysqli_query($conn, $sql);
        while ($ligne = mysqli_fetch_assoc($resultat)) {
            $team['sessions'][] = [
                'id'        => (int) $ligne['session_id'],
                'trainerId' => (int) $ligne['num_ens'],
                'activity'  => [
                    'id'       => (int) $ligne['activite_id'],
                    'name'     => $ligne['activite_nom'],
                    'syllabus' => $ligne['syllabus'],
                    'coin'     => (int) $ligne['cout'],
                    'maxTeams' => (int) $ligne['max_teams']
                ],
                'period' => [
                    'title'     => $ligne['periode_nom'],
                    'startDate' => $ligne['date_debut'],
                    'endDate'   => $ligne['date_fin'],
                    'color'     => $ligne['couleur']
                ]
            ];
        }
        return $team;
    }

?>