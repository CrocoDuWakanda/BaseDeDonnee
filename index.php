<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/bdd.php';
require_once __DIR__ . '/utility.php';
require_once __DIR__ . '/misc.php';

require_once __DIR__ . '/crud/activite.php';
require_once __DIR__ . '/crud/session.php';
require_once __DIR__ . '/crud/learner.php';
require_once __DIR__ . '/crud/trainer.php';
require_once __DIR__ . '/crud/state.php';
require_once __DIR__ . '/crud/teams.php';

require_once __DIR__ . '/routes/activite.php';
require_once __DIR__ . '/routes/session.php';
require_once __DIR__ . '/routes/learner.php';
require_once __DIR__ . '/routes/state.php';
require_once __DIR__ . '/routes/teams.php';
require_once __DIR__ . '/routes/trainer.php';

header("HTTP/1.0 404");