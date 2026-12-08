<?php

    function getAllActivities($conn, $params = []) {
        $sql = "SELECT a.id, a.nom, a.syllabus, a.cout, a.max_teams,
                    p.nom AS titre_periode, p.date_debut, p.date_fin, p.couleur
                FROM Activite a
                JOIN Periode p ON p.id = a.id_periode";

        $colonnesTri = [
            "date" => "p.date_debut",
            "coin" => "a.cout",
            "name" => "a.nom"
        ];

        $tri = "a.id";
        foreach ($colonnesTri as $param => $colonne) {
            if (isset($params[$param])) {
                $sens = ($params[$param] === "false") ? "DESC" : "ASC";
                $tri = "$colonne $sens, a.id";
                break;
            }
        }

        $sql .= " ORDER BY $tri";

        $offset = max(0, (int) ($params["offset"] ?? 0));

        if (isset($params["limit"])) {
            $limit = max(0, (int) $params["limit"]);
            $sql .= " LIMIT $limit OFFSET $offset";
        } elseif ($offset > 0) {
            $sql .= " LIMIT 18446744073709551615 OFFSET $offset";
        }

        $result = mysqli_query($conn, $sql);
        $activites = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $activites[] = [
                "id" => (int) $row["id"],
                "name" => $row["nom"],
                "syllabus" => $row["syllabus"],
                "coin" => (int) $row["cout"],
                "maxTeams" => (int) $row["max_teams"],
                "period" => [
                    "title" => $row["titre_periode"],
                    "startDate" => $row["date_debut"],
                    "endDate" => $row["date_fin"],
                    "color" => $row["couleur"]
                ]
            ];
        }

        return $activites;
    }

    function getActivitie($conn, $activite_id){
        $sql = "SELECT * FROM Activite WHERE id = $activite_id";
        $result = mysqli_query($conn, $sql);
        return mysqli_fetch_assoc($result);
    }

    function deleteActivitie($conn, $id){
        $sql="DELETE FROM Activite WHERE id = $id";
        $result = mysqli_query($conn, $sql);
        return $result;
    }

    function updateActivite($conn, $id, $nom, $cout, $syllabus){
		$sql="UPDATE `recettes` SET `nom`='$nom', `cout`='$cout', `syllabus`='$syllabus WHERE id = $id"; 
		$result=mysqli_query($conn, $sql) ; 
		return $result ; 
	}
    
    // function addActivitie($conn, $user_id, $category, $title, $message){
    //     $sql = "INSERT INTO tickets (user_id, category, titre, message) VALUES ('$user_id', '$category', '$title', '$message')";
    //     return mysqli_query($conn, $sql);
    // }

?>