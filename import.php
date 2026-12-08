<?php
// Indispensable pour que cron trouve les fichiers CSV dans le même dossier que ce script
chdir(__DIR__);

$mysqli = new mysqli('141.95.191.245', 'info_gr12', '7Lf', 'info_gr12');
$mysqli->set_charset('utf8mb4');

if ($mysqli->connect_error) {
    error_log('[' . date('Y-m-d H:i:s') . '] Erreur BDD : ' . $mysqli->connect_error);
    exit(1);
}

// =========================================================
// 1. LECTURE DE data2.csv (Statuts et Compétences)
// =========================================================
$lignesData2 = file('data2.csv', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$statutsIds = [];
$statutParEleve = [];
$competencesIds = [];

foreach ($lignesData2 as $index => $ligne) {
    $colonnes = explode("\t", $ligne);
    if (count($colonnes) < 9) continue;

    $nom = trim($colonnes[0]);
    $prenom = trim($colonnes[1]);
    // Ignorer la ligne d'en-tête si présente
    if ($index === 0 && in_array(strtolower($nom), ['nom', 'lastname'])) continue;

    $competence = trim($colonnes[3]);
    $statutNom = trim($colonnes[6]);
    $statutCouleur = trim($colonnes[7]);
    $statutIcone = trim($colonnes[8]);

    // Insérer ou mettre à jour le statut et récupérer son ID
    if ($statutNom !== '' && !isset($statutsIds[$statutNom])) {
        $stmt = $mysqli->prepare("
            INSERT INTO states (name, color, icon) VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE color = VALUES(color), icon = VALUES(icon), id = LAST_INSERT_ID(id)
        ");
        $stmt->bind_param("sss", $statutNom, $statutCouleur, $statutIcone);
        $stmt->execute();
        $statutsIds[$statutNom] = $mysqli->insert_id;
    }

    if (isset($statutsIds[$statutNom])) {
        $nomComplet = $nom . " " . $prenom;
        $statutParEleve[$nomComplet] = $statutsIds[$statutNom];
    }

    // Insérer la compétence si elle n'est pas 'NULL'
    if ($competence !== '' && $competence !== 'NULL' && !isset($competencesIds[$competence])) {
        $stmt = $mysqli->prepare("
            INSERT INTO skills (name) VALUES (?)
            ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)
        ");
        $stmt->bind_param("s", $competence);
        $stmt->execute();
        $competencesIds[$competence] = $mysqli->insert_id;
    }
}

// =========================================================
// 2. LECTURE DE apprenant_equipe.csv (Équipes et Élèves)
// =========================================================
$lignesApprenants = file('apprenant_equipe.csv', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$equipesAjoutees = [];
$elevesParMail = [];
$elevesParNom = [];
$mdpDefaut = password_hash('1234', PASSWORD_DEFAULT);

for ($i = 1; $i < count($lignesApprenants); $i++) {
    $colonnes = explode("\t", $lignesApprenants[$i]);
    if (count($colonnes) < 7) continue;

    $idEleve = (int)$colonnes[0];
    $nom = trim($colonnes[1]);
    $prenom = trim($colonnes[2]);
    $mail = trim($colonnes[3]);
    $idEquipe = (int)$colonnes[4];
    $nomEquipe = trim($colonnes[5]);
    $credits = (int)$colonnes[6];

    if (!isset($equipesAjoutees[$idEquipe])) {
        $stmt = $mysqli->prepare("
            INSERT INTO teams (id, name, coins) VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE name = VALUES(name)
        ");
        $stmt->bind_param("isi", $idEquipe, $nomEquipe, $credits);
        $stmt->execute();
        $equipesAjoutees[$idEquipe] = true;
    }

    $nomComplet = $nom . " " . $prenom;
    $idStatut = $statutParEleve[$nomComplet] ?? 1;

    // On ne met PAS à jour 'password' si l'élève existe déjà pour ne pas écraser son mdp modifié
    $stmt = $mysqli->prepare("
        INSERT INTO learners (id, firstname, lastname, mail, password, team_id, state_id)
        VALUES (?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            firstname = VALUES(firstname),
            lastname = VALUES(lastname),
            mail = VALUES(mail),
            team_id = VALUES(team_id),
            state_id = VALUES(state_id)
    ");
    $stmt->bind_param("issssii", $idEleve, $prenom, $nom, $mail, $mdpDefaut, $idEquipe, $idStatut);
    $stmt->execute();

    $elevesParMail[$mail] = $idEleve;
    $elevesParNom[$nomComplet] = $idEleve;
}

// =========================================================
// 3. LIAISON COMPÉTENCES <-> ÉLÈVES (data2.csv)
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
        $idEleve = $elevesParNom[$nomComplet];
        $idCompetence = $competencesIds[$competence];

        $niveau = 1;
        if ($couleurNiveau === 'grey') {
            $niveau = 2;
        } elseif ($couleurNiveau === 'amber') {
            $niveau = 3;
        }

        // Conserve le niveau le plus élevé si l'élève a progressé via une activité
        $stmt = $mysqli->prepare("
            INSERT INTO learner_skills (learner_id, skill_id, level) VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE level = GREATEST(level, VALUES(level))
        ");
        $stmt->bind_param("iii", $idEleve, $idCompetence, $niveau);
        $stmt->execute();
    }
}

// =========================================================
// 4. LECTURE DE data3.csv (Rôles, Périodes, Activités, Sessions, Commentaires)
// =========================================================
$lignesData3 = file('data3.csv', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$rolesIds = [];
$periodesIds = [];
$activitesIds = [];

for ($i = 0; $i < count($lignesData3); $i++) {
    $ligne = $lignesData3[$i];
    $colonnes = explode("\t", $ligne);

    // Reconstitue les lignes coupées par un saut de ligne dans un commentaire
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

    // Rôle
    if (!isset($rolesIds[$nomRole])) {
        $stmt = $mysqli->prepare("
            INSERT INTO roles (name) VALUES (?)
            ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)
        ");
        $stmt->bind_param("s", $nomRole);
        $stmt->execute();
        $rolesIds[$nomRole] = $mysqli->insert_id;
    }

    // Période
    $idPeriode = null;
    if ($nomPeriode !== '' && $nomPeriode !== 'NULL') {
        if (!isset($periodesIds[$nomPeriode])) {
            $stmt = $mysqli->prepare("
                INSERT INTO periods (name, start_date, end_date, color) VALUES (?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE start_date = VALUES(start_date), end_date = VALUES(end_date), color = VALUES(color), id = LAST_INSERT_ID(id)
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
                INSERT INTO skills (name) VALUES (?)
                ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)
            ");
            $stmt->bind_param("s", $competence);
            $stmt->execute();
            $competencesIds[$competence] = $mysqli->insert_id;
        }
        $idCompetenceActivite = $competencesIds[$competence];
    }

    // Activité (avec lien vers skill_id)
    if (!isset($activitesIds[$nomActivite])) {
        $idRole = $rolesIds[$nomRole];
        $stmt = $mysqli->prepare("
            INSERT INTO activities (name, syllabus, level, cost, role_id, skill_id)
            VALUES (?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
                syllabus = VALUES(syllabus),
                level = VALUES(level),
                cost = VALUES(cost),
                role_id = VALUES(role_id),
                skill_id = VALUES(skill_id),
                id = LAST_INSERT_ID(id)
        ");
        $stmt->bind_param("ssiiii", $nomActivite, $syllabus, $niveau, $cout, $idRole, $idCompetenceActivite);
        $stmt->execute();
        $activitesIds[$nomActivite] = $mysqli->insert_id;
    }
    $idActivite = $activitesIds[$nomActivite];

    // Session
    $salleComplete = $batiment . "-" . $salle;
    $stmt = $mysqli->prepare("
        INSERT IGNORE INTO sessions (activity_id, period_id, session_date, room)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->bind_param("iiss", $idActivite, $idPeriode, $dateSession, $salleComplete);
    $stmt->execute();

    // Commentaire
    if (isset($elevesParMail[$mailAuteur]) && $commentaire !== '') {
        $idAuteur = $elevesParMail[$mailAuteur];
        $stmt = $mysqli->prepare("
            INSERT IGNORE INTO comments (activity_id, learner_id, content, created_at)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param("iiss", $idActivite, $idAuteur, $commentaire, $dateCommentaire);
        $stmt->execute();
    }
}

echo "[" . date('Y-m-d H:i:s') . "] Importation terminée avec succès !\n";
$mysqli->close();