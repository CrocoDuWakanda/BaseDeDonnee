<?php

    function connecterLearner($conn, $mail, $password) {
        $mailHex = bin2hex($mail);
        $sql = "SELECT num_etu, mot_de_passe 
                FROM Etudiant 
                WHERE email = CONVERT(X'$mailHex' USING utf8mb4)";
        $resultat = mysqli_query($conn, $sql);
        $etudiant = mysqli_fetch_assoc($resultat);

        if (!$etudiant) {
            return null;
        }
        if (!password_verify($password, $etudiant['mot_de_passe'])) {
            return null;
        }
        return getProfilLearner($conn, $etudiant['num_etu']);
    }

    function getProfilLearner($conn, $id) {
        $id = (int) $id;
        $sql = "SELECT e.num_etu, e.prenom, e.nom, e.email, e.num_grp, e.id_etat, et.titre, et.couleur, et.icone 
                FROM Etudiant e
                JOIN Etat et ON et.id = e.id_etat 
                WHERE e.num_etu = $id";
        $resultat = mysqli_query($conn, $sql);
        $etudiant = mysqli_fetch_assoc($resultat);

        if (!$etudiant) {
            return null;
        }

        $groupe = (int) $etudiant['num_grp'];
        $sql = "SELECT c.nom AS name, MAX(ac.niveau) AS level, c.couleur AS color, c.icone AS icon 
                FROM Inscription i
                JOIN `Session` s ON s.id = i.id_session
                JOIN Activite_Competence ac ON ac.id_activite = s.id_activite
                JOIN Competence c ON c.nom = ac.nom_competence
                WHERE i.num_grp = $groupe
                AND TIMESTAMP(s.date, s.heure_fin) <= NOW()
                GROUP BY c.nom, c.couleur, c.icone
                ORDER BY c.nom";
        $resultat = mysqli_query($conn, $sql);
        $skills = rsToAssoc($resultat);

        for ($i = 0; $i < count($skills); $i++) {
            $skills[$i]['level'] = (int) $skills[$i]['level'];
        }

        $sql = "SELECT id_activite AS activityId, note AS mark 
                FROM Note 
                WHERE num_etu = $id 
                ORDER BY id_activite";
        $resultat = mysqli_query($conn, $sql);
        $marks = rsToAssoc($resultat);

        for ($i = 0; $i < count($marks); $i++) {
            $marks[$i]['activityId'] = (int) $marks[$i]['activityId'];
            $marks[$i]['mark'] = (int) $marks[$i]['mark'];
        }

        return [
            "id"        => (int) $etudiant['num_etu'],
            "firstName" => $etudiant['prenom'],
            "lastName"  => $etudiant['nom'],
            "email"     => $etudiant['email'],
            "team"      => $groupe,
            "state"     => [
                "id"    => (int) $etudiant['id_etat'],
                "title" => $etudiant['titre'],
                "color" => $etudiant['couleur'],
                "icon"  => $etudiant['icone']
            ],
            "skills"    => $skills,
            "marks"     => $marks
        ];
    }

    function getLearner($conn, $id) {
        $id = (int) $id;
        $sql = "SELECT nom, prenom, num_etu, num_grp 
                FROM Etudiant 
                WHERE num_etu = $id";
        $resultat = mysqli_query($conn, $sql);
        return mysqli_fetch_assoc($resultat);
    }

    
    function updateLearnerPassword($conn, $id, $password){
        $id = (int) $id;
        $sql = "SELECT num_etu 
                FROM Etudiant 
                WHERE num_etu = $id";
        $resultat = mysqli_query($conn, $sql);
        $etudiant = mysqli_fetch_assoc($resultat);
        if ($etudiant === null) {
            return false;
        }
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $sql = "UPDATE Etudiant 
                SET mot_de_passe = '$hash' 
                WHERE num_etu = $id";
        mysqli_query($conn, $sql);

        return true;
    }
    

    function updateLearnerState($conn, $id, $etat){
        $id = (int) $id;
        $etat = (int) $etat;
        $sql = "SELECT e.num_etu 
                FROM Etudiant e 
                JOIN Etat ON Etat.id = $etat 
                WHERE e.num_etu = $id";
        $resultat = mysqli_query($conn, $sql);
        if (!mysqli_fetch_assoc($resultat)) {
            return false;
        }
        $sql = "UPDATE Etudiant 
                SET id_etat = $etat 
                WHERE num_etu = $id";
        return mysqli_query($conn, $sql);
    }

?>