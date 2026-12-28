<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request.");
}

$polling_unit_name = trim($_POST['polling_unit_name'] ?? '');
$ward_uniqueid = $_POST['ward_uniqueid'] ?? '';
$votes = $_POST['votes'] ?? [];

$party_mapping = [
    'PDP' => 'PDP',
    'DPP' => 'DPP',
    'ACN' => 'ACN',
    'PPA' => 'PPA',
    'CDC' => 'CDC',
    'JP' => 'JP',
    'ANPP' => 'ANPP',
    'LABOUR' => 'LABOUR',
    'CPP' => 'CPP'
];

// Validate polling unit name
if ($polling_unit_name === '' || strlen($polling_unit_name) > 50) {
    die("Invalid polling unit name.");
}

// Validate ward
if (!filter_var($ward_uniqueid, FILTER_VALIDATE_INT)) {
    die("Invalid ward selected.");
}

// Validate all nine vote entries
foreach ($party_mapping as $party_id => $abbreviation) {
    if (
        !isset($votes[$party_id]) ||
        filter_var($votes[$party_id], FILTER_VALIDATE_INT) === false ||
        (int)$votes[$party_id] < 0
    ) {
        die("Invalid vote count for $party_id.");
    }
}

try {
    $pdo->beginTransaction();

    // Retrieve selected ward
    $stmt = $pdo->prepare("
        SELECT * FROM ward WHERE uniqueid = ?
    ");
    $stmt->execute([$ward_uniqueid]);

    $ward = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$ward) {
        throw new Exception("Ward not found.");
    }

    // Generate next polling unit number
    $stmt = $pdo->prepare("
        SELECT COALESCE(MAX(polling_unit_id), 0) + 1
        FROM polling_unit
        WHERE ward_id = ? AND lga_id = ?
    ");

    $stmt->execute([
        $ward['ward_id'],
        $ward['lga_id']
    ]);

    $next_polling_unit_id = $stmt->fetchColumn();

    // Insert polling unit
    $stmt = $pdo->prepare("
        INSERT INTO polling_unit (
            polling_unit_id,
            ward_id,
            lga_id,
            uniquewardid,
            polling_unit_name,
            entered_by_user,
            date_entered,
            user_ip_address
        ) VALUES (?, ?, ?, ?, ?, ?, NOW(), ?)
    ");

    $stmt->execute([
        $next_polling_unit_id,
        $ward['ward_id'],
        $ward['lga_id'],
        $ward['uniqueid'],
        $polling_unit_name,
        'Abdul',
        $_SERVER['REMOTE_ADDR']
    ]);

    $new_unit_id = $pdo->lastInsertId();

    // Prepare vote insertion
    $stmt = $pdo->prepare("
        INSERT INTO announced_pu_results (
            polling_unit_uniqueid,
            party_abbreviation,
            party_score,
            entered_by_user,
            date_entered,
            user_ip_address
        ) VALUES (?, ?, ?, ?, NOW(), ?)
    ");

    // Insert all nine party results
    foreach ($party_mapping as $party_id => $abbreviation) {
        $stmt->execute([
            $new_unit_id,
            $abbreviation,
            (int)$votes[$party_id],
            'Abdul',
            $_SERVER['REMOTE_ADDR']
        ]);
    }

    // Save everything together
    $pdo->commit();

    echo "Polling unit and all nine party results saved successfully!";

} catch (Exception $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    echo "Error: " . htmlspecialchars($e->getMessage());
}