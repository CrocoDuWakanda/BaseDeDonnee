<?php
//connexion base de donnees
$mysqli = new mysqli('141.95.191.245', 'info_gr12', '7Lf', 'info_gr12');
$mysqli -> set_charset('utf8mb4');

if($mysqli -> connect_error) {
    die('Erreur de connexion : ' . $mysqli -> connect_error);
}

//lecture de data2.csv

$ligneData2 = file('data2.csv', FILE_IGNORE_NEW_LINES);

$statusIds = [];
$statusParEleve = [];
$competencesIds = [];    

foreach ($lignesData2 as $ligne) {
    $colonnes = explode("\t", $ligne);

    $nom = trim($colonnes[0]);
    $prenom = trim($colonnes[1]);
    $competence = trim($colonnes[3]);
    $statutNom = trim($colonnes[6]);
    $statutCouleur = trim($colonnes[7]);
    $statutIcone = trim($colonnes[8]);

    //Ajouter le statut s'il n'existe pas encore
    if (!isset($statutsIds[$statutNom])) {
        $stmt = $mysqli->prepare("INSERT INTO states (name, color, icon) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $statutNom, $statutCouleur, $statutIcone);
        $stmt->execute();
        $statutsIds[$statutNom] = $mysqli->insert_id;
    }

    //Mémoriser le statut de cet élève
    $nomComplet = $nom . " " . $prenom;
    $statutParEleve[$nomComplet] = $statutsIds[$statutNom];

    //Ajouter la compétence si elle n'est pas 'NULL'
    if ($competence != 'NULL' && !isset($competencesIds[$competence])) {
        $stmt = $mysqli->prepare("INSERT INTO skills (name) VALUES (?)");
        $stmt->bind_param("s", $competence);
        $stmt->execute();
        $competencesIds[$competence] = $mysqli->insert_id;
    }
}


//lecture de apprenant_equipe.csv

$lignesApprenants = file('apprenant_equipe.csv', FILE_IGNORE_NEW_LINES);

$equipesAjoutees = [];
$elevesParMail = [];     
$elevesParNom = [];      

// On commence à $i = 1 pour sauter la ligne d'en-tête (ligne 0)
for ($i = 1; $i < count($lignesApprenants); $i++) {
    $colonnes = explode("\t", $lignesApprenants[$i]);

    $idEleve = (int)$colonnes[0];
    $nom = trim($colonnes[1]);       
    $prenom = trim($colonnes[2]);    
    $mail = trim($colonnes[3]);
    $idEquipe = (int)$colonnes[4];
    $nomEquipe = trim($colonnes[5]);
    $credits = (int)$colonnes[6];

    //Ajouter l'équipe si pas encore ajoutée
    if (!isset($equipesAjoutees[$idEquipe])) {
        $stmt = $mysqli->prepare("INSERT INTO teams (id, name, coins) VALUES (?, ?, ?)");
        $stmt->bind_param("isi", $idEquipe, $nomEquipe, $credits);
        $stmt->execute();
        $equipesAjoutees[$idEquipe] = true;
    }

    //Récupérer l'ID du statut de l'élève (par défaut 1)
    $nomComplet = $nom . " " . $prenom;
    $idStatut = 1;
    if (isset($statutParEleve[$nomComplet])) {
        $idStatut = $statutParEleve[$nomComplet];
    }

    //Ajouter l'étudiant (mot de passe par défaut : '1234')
    $mdp = password_hash('1234', PASSWORD_DEFAULT);
    $stmt = $mysqli->prepare("INSERT INTO learners (id, firstname, lastname, mail, password, team_id, state_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssii", $idEleve, $prenom, $nom, $mail, $mdp, $idEquipe, $idStatut);
    $stmt->execute();

    //Mémoriser l'ID de l'élève pour les étapes suivantes
    $elevesParMail[$mail] = $idEleve;
    $elevesParNom[$nomComplet] = $idEleve;
}


// data2.csv lier les compétences aux eleves

foreach ($lignesData2 as $ligne) {
    $colonnes = explode("\t", $ligne);

    $nomComplet = trim($colonnes[0]) . " " . trim($colonnes[1]);
    $competence = trim($colonnes[3]);
    $couleurNiveau = trim($colonnes[4]); 

    if ($competence != 'NULL' && isset($elevesParNom[$nomComplet])) {
        $idEleve = $elevesParNom[$nomComplet];
        $idCompetence = $competencesIds[$competence];

        $niveau = 1;
        if ($couleurNiveau == 'grey') {
            $niveau = 2;
        } else if ($couleurNiveau == 'amber') {
            $niveau = 3;
        }

        $stmt = $mysqli->prepare("INSERT INTO learner_skills (learner_id, skill_id, level) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $idEleve, $idCompetence, $niveau);
        $stmt->execute();
    }
}


// 4. lecture de data3.csv 

$lignesData3 = file('data3.csv', FILE_IGNORE_NEW_LINES);

$rolesIds = [];
$periodesIds = [];
$activitesIds = [];
$sessionsAjoutees = [];
$commentairesAjoutes = [];

for ($i = 0; $i < count($lignesData3); $i++) {
    $ligne = $lignesData3[$i];
    $colonnes = explode("\t", $ligne);

    // Certaines lignes ont un retour à la ligne dans le commentaire (11 colonnes au lieu de 16)
    // Si c'est le cas, on colle simplement la ligne suivante au bout
    if (count($colonnes) == 11) {
        $ligne = $ligne . " " . $lignesData3[$i + 1];
        $colonnes = explode("\t", $ligne);
        $i++; // On passe la ligne suivante puisqu'on vient de la coller
    }

    $nomActivite = trim($colonnes[0]);
    $syllabus = trim($colonnes[1]);
    $niveau = (int)$colonnes[2];
    $nomRole = trim($colonnes[3]);
    $cout = (int)$colonnes[4];
    $nomPeriode = trim($colonnes[5]);
    $dateDebut = trim($colonnes[6]);
    $dateFin = trim($colonnes[7]);
    $couleurPeriode = trim($colonnes[8]);
    $competence = trim($colonnes[9]);
    $commentaire = trim($colonnes[10]);
    $dateCommentaire = trim($colonnes[11]);
    $mailAuteur = trim($colonnes[12]);
    $dateSession = trim($colonnes[13]);
    $batiment = trim($colonnes[14]);
    $salle = trim($colonnes[15]);

    //Ajouter le rôle
    if (!isset($rolesIds[$nomRole])) {
        $stmt = $mysqli->prepare("INSERT INTO roles (name) VALUES (?)");
        $stmt->bind_param("s", $nomRole);
        $stmt->execute();
        $rolesIds[$nomRole] = $mysqli->insert_id;
    }

    //Ajouter la période 
    $idPeriode = null;
    if ($nomPeriode != 'NULL') {
        if (!isset($periodesIds[$nomPeriode])) {
            $stmt = $mysqli->prepare("INSERT INTO periods (name, start_date, end_date, color) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $nomPeriode, $dateDebut, $dateFin, $couleurPeriode);
            $stmt->execute();
            $periodesIds[$nomPeriode] = $mysqli->insert_id;
        }
        $idPeriode = $periodesIds[$nomPeriode];
    }

    //Ajouter l'activité
    if (!isset($activitesIds[$nomActivite])) {
        $idRole = $rolesIds[$nomRole];
        $stmt = $mysqli->prepare("INSERT INTO activities (name, syllabus, level, cost, role_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiii", $nomActivite, $syllabus, $niveau, $cout, $idRole);
        $stmt->execute();
        $activitesIds[$nomActivite] = $mysqli->insert_id;
    }
    $idActivite = $activitesIds[$nomActivite];

    //Ajouter la session 
    $cleSession = $nomActivite . "|" . $dateSession . "|" . $batiment . "|" . $salle;
    if (!isset($sessionsAjoutees[$cleSession])) {
        $salleComplete = $batiment . "-" . $salle;
        $stmt = $mysqli->prepare("INSERT INTO sessions (activity_id, period_id, session_date, room) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $idActivite, $idPeriode, $dateSession, $salleComplete);
        $stmt->execute();
        $sessionsAjoutees[$cleSession] = true;
    }

    //Ajouter le commentaire de l'étudiant 
    $cleCommentaire = $nomActivite . "|" . $mailAuteur . "|" . $dateCommentaire;
    if (isset($elevesParMail[$mailAuteur]) && !isset($commentairesAjoutes[$cleCommentaire])) {
        $idAuteur = $elevesParMail[$mailAuteur];
        $stmt = $mysqli->prepare("INSERT INTO comments (activity_id, learner_id, content, created_at) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $idActivite, $idAuteur, $commentaire, $dateCommentaire);
        $stmt->execute();
        $commentairesAjoutes[$cleCommentaire] = true;
    }
}

echo "Importation terminée avec succès !";
?>