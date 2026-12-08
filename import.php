<?php
// Indispensable pour que le CRON trouve les fichiers CSV dans le même dossier
chdir(__DIR__);

$mysqli = new mysqli('141.95.191.245', 'info_gr12', '7Lf', 'info_gr12');
$mysqli->set_charset('utf8mb4');

if ($mysqli->connect_error) {
    error_log('[' . date('Y-m-d H:i:s') . '] Erreur BDD : ' . $mysqli->connect_error);
    exit(1);
}

// =========================================================
// 1. LECTURE DE data2.csv (Etat et Competence)
// =========================================================
$lignesData2 = file('data2.csv', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$etatsVus = [];
$etatParEleve = [];
$competencesIds = [];

foreach ($lignesData2 as $index => $ligne) {
    $colonnes = explode("\t", $ligne);
    if (count($colonnes) < 9) continue;

    $nom = trim($colonnes[0]);
    $prenom = trim($colonnes[1]);
    if ($index === 0 && in_array(strtolower($nom), ['nom', 'lastname'])) continue;

    $competence = trim($colonnes[3]);
    $etatTitre = trim($colonnes[6]);
    $etatCouleur = trim($colonnes[7]);
    $etatIcone = trim($colonnes[8]);

    // Insérer ou mettre à jour l'état dans la table Etat
    if ($etatTitre !== '' && !isset($etatsVus[$etatTitre])) {
        $stmt = $mysqli->prepare("
            INSERT INTO Etat (titre, couleur, icone) VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE couleur = VALUES(couleur), icone = VALUES(icone)
        ");
        $stmt->bind_param("sss", $etatTitre, $etatCouleur, $etatIcone);
        $stmt->execute();
        $etatsVus[$etatTitre] = true;
    }

    if ($etatTitre !== '') {
        $etatParEleve[$nom . " " . $prenom] = $etatTitre;
    }

    // Insérer la compétence dans la table Competence
    if ($competence !== '' && $competence !== 'NULL' && !isset($competencesIds[$competence])) {
        $stmt = $mysqli->prepare("
            INSERT INTO Competence (nom) VALUES (?)
            ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)
        ");
        $stmt->bind_param("s", $competence);
        $stmt->execute();
        $competencesIds[$competence] = $mysqli->insert_id;
    }
}

// =========================================================
// 2. LECTURE DE apprenant_equipe.csv (Groupe et Etudiant)
// =========================================================
$lignesApprenants = file('apprenant_equipe.csv', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$groupesAjoutes = [];
$elevesParMail = [];
$elevesParNom = [];
$mdpDefaut = password_hash('1234', PASSWORD_DEFAULT);

for ($i = 1; $i < count($lignesApprenants); $i++) {
    $colonnes = explode("\t", $lignesApprenants[$i]);
    if (count($colonnes) < 7) continue;

    $numEtu = (int)$colonnes[0];
    $nom = trim($colonnes[1]);
    $prenom = trim($colonnes[2]);
    $mail = trim($colonnes[3]);
    $numGrp = (int)$colonnes[4];
    $nomGrp = trim($colonnes[5]);
    $credits = (int)$colonnes[6];

    // Table Groupe (clé primaire : num_grp)
    if (!isset($groupesAjoutes[$numGrp])) {
        $stmt = $mysqli->prepare("
            INSERT INTO Groupe (num_grp, nom, credits) VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE nom = VALUES(nom)
        ");
        $stmt->bind_param("isi", $numGrp, $nomGrp, $credits);
        $stmt->execute();
        $groupesAjoutes[$numGrp] = true;
    }

    // Etudiant.etat stocke le titre de l'état (cohérent avec updateLearnerState)
    $nomComplet = $nom . " " . $prenom;
    $etat = $etatParEleve[$nomComplet] ?? 'Disponible';

    // Table Etudiant (clé primaire : num_etu) - on n'écrase pas mot_de_passe s'il existe déjà
    $stmt = $mysqli->prepare("
        INSERT INTO Etudiant (num_etu, nom, prenom, mail, mot_de_passe, num_grp, etat)
        VALUES (?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            nom = VALUES(nom),
            prenom = VALUES(prenom),
            mail = VALUES(mail),
            num_grp = VALUES(num_grp),
            etat = VALUES(etat)
    ");
    $stmt->bind_param("issssis", $numEtu, $nom, $prenom, $mail, $mdpDefaut, $numGrp, $etat);
    $stmt->execute();

    $elevesParMail[$mail] = $numEtu;
    $elevesParNom[$nomComplet] = $numEtu;
}

// =========================================================
// 3. LIAISON Etudiant <-> Competence (data2.csv)
// =========================================================
foreach ($lignesData2 as $index => $ligne) {
    $colonnes = explode("\t", $ligne);
    if (count($colonnes) < 5) continue;

    $nom = trim($colonnes[0]);
    if ($index === 0 && in_array(strtolower($nom), ['nom', 'lastname'])) continue;

    $nomComplet = $nom . " " . trim($colonnes[1]);
    $competence = trim($colonnes[3]);
    $couleurNiveau = trim($colonnes[4]);

    if ($competence !== '' && $competence !== 'NULL' && isset($elevesParNom[$nomComplet], $competencesIds[$competence])) {
        $numEtu = $elevesParNom[$nomComplet];
        $idCompetence = $competencesIds[$competence];

        $niveau = 1;
        if ($couleurNiveau === 'grey') {
            $niveau = 2;
        } elseif ($couleurNiveau === 'amber') {
            $niveau = 3;
        }

        $stmt = $mysqli->prepare("
            INSERT INTO Etudiant_Competence (num_etu, id_competence, niveau) VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE niveau = GREATEST(niveau, VALUES(niveau))
        ");
        $stmt->bind_param("iii", $numEtu, $idCompetence, $niveau);
        $stmt->execute();
    }
}

// =========================================================
// 4. LECTURE DE data3.csv (Role, Periode, Activite, Session, Commentaire)
// =========================================================
$lignesData3 = file('data3.csv', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$rolesIds = [];
$periodesIds = [];
$activitesIds = [];

for ($i = 0; $i < count($lignesData3); $i++) {
    $ligne = $lignesData3[$i];
    $colonnes = explode("\t", $ligne);

    while (count($colonnes) < 16 && isset($lignesData3[$i + 1])) {
        $i++;
        $ligne .= " " . $lignesData3[$i];
        $colonnes = explode("\t", $ligne);
    }
    if (count($colonnes) < 16) continue;

    $nomActivite = trim($colonnes[0]);
    if ($i === 0 && in_array(strtolower($nomActivite), ['activite', 'activity', 'name', 'nom'])) continue;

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

    // Table Role
    if (!isset($rolesIds[$nomRole])) {
        $stmt = $mysqli->prepare("
            INSERT INTO Role (nom) VALUES (?)
            ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)
        ");
        $stmt->bind_param("s", $nomRole);
        $stmt->execute();
        $rolesIds[$nomRole] = $mysqli->insert_id;
    }

    // Table Periode (colonnes : nom, date_debut, date_fin, couleur)
    $idPeriode = null;
    if ($nomPeriode !== '' && $nomPeriode !== 'NULL') {
        if (!isset($periodesIds[$nomPeriode])) {
            $stmt = $mysqli->prepare("
                INSERT INTO Periode (nom, date_debut, date_fin, couleur) VALUES (?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE date_debut = VALUES(date_debut), date_fin = VALUES(date_fin), couleur = VALUES(couleur), id = LAST_INSERT_ID(id)
            ");
            $stmt->bind_param("ssss", $nomPeriode, $dateDebut, $dateFin, $couleurPeriode);
            $stmt->execute();
            $periodesIds[$nomPeriode] = $mysqli->insert_id;
        }
        $idPeriode = $periodesIds[$nomPeriode];
    }

    // Compétence associée à l'activité
    $idCompetenceActivite = null;
    if ($competence !== '' && $competence !== 'NULL') {
        if (!isset($competencesIds[$competence])) {
            $stmt = $mysqli->prepare("
                INSERT INTO Competence (nom) VALUES (?)
                ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)
            ");
            $stmt->bind_param("s", $competence);
            $stmt->execute();
            $competencesIds[$competence] = $mysqli->insert_id;
        }
        $idCompetenceActivite = $competencesIds[$competence];
    }

    // Table Activite (colonnes : nom, syllabus, niveau, cout, id_role, id_periode, id_competence)
    if (!isset($activitesIds[$nomActivite])) {
        $idRole = $rolesIds[$nomRole];
        $stmt = $mysqli->prepare("
            INSERT INTO Activite (nom, syllabus, niveau, cout, id_role, id_periode, id_competence)
            VALUES (?, ?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
                syllabus = VALUES(syllabus),
                niveau = VALUES(niveau),
                cout = VALUES(cout),
                id_role = VALUES(id_role),
                id_periode = VALUES(id_periode),
                id_competence = VALUES(id_competence),
                id = LAST_INSERT_ID(id)
        ");
        $stmt->bind_param("ssiiiii", $nomActivite, $syllabus, $niveau, $cout, $idRole, $idPeriode, $idCompetenceActivite);
        $stmt->execute();
        $activitesIds[$nomActivite] = $mysqli->insert_id;
    }
    $idActivite = $activitesIds[$nomActivite];

    // Table Session (colonnes : id_activite, date_session, salle)
    $salleComplete = $batiment . "-" . $salle;
    $stmt = $mysqli->prepare("
        INSERT IGNORE INTO Session (id_activite, date_session, salle)
        VALUES (?, ?, ?)
    ");
    $stmt->bind_param("iss", $idActivite, $dateSession, $salleComplete);
    $stmt->execute();

    // Table Commentaire (colonnes : id_activite, num_etu, contenu, date_commentaire)
    if (isset($elevesParMail[$mailAuteur]) && $commentaire !== '') {
        $numEtu = $elevesParMail[$mailAuteur];
        $stmt = $mysqli->prepare("
            INSERT IGNORE INTO Commentaire (id_activite, num_etu, contenu, date_commentaire)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param("iiss", $idActivite, $numEtu, $commentaire, $dateCommentaire);
        $stmt->execute();
    }
}

echo "[" . date('Y-m-d H:i:s') . "] Importation terminée avec succès !\n";
$mysqli->close();

?>
