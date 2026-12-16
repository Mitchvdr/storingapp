<?php

require_once __DIR__ . '/../../../config/conn.php';

//Variabelen vullen
$attractie = $_POST['attractie'];
$type = $_POST['type'];
$capaciteit = $_POST['capaciteit'];
$melder = $_POST['melder'];

echo $attractie . " / " . $capaciteit . " / " . $melder;

//1. Verbinding
require_once '../../../config/conn.php';

//2. Query
$query = 'INSERT INTO meldingen
    (attractie, type, capaciteit, melder)
    VALUES
    (:attractie, :type, :capaciteit, :melder)';

//3. Prepare
$statement = $conn->prepare($query);

$statement->execute([
    ':attractie' => $attractie,
    ':type' => $type,
    ':capaciteit' => $capaciteit,
    ':melder' => $melder,
]);

//4. Execute
$items = $statement->fetchAll(PDO::FETCH_ASSOC);

// header('Location: ../../resources/views/meldingen/index.php');
// exit;