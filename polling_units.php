<?php

require 'db.php';

$lga_id = $_GET['lga_id'] ?? 0;

$stmt = $pdo->prepare("
    SELECT
        polling_unit.uniqueid AS unit_id,
        polling_unit.polling_unit_name,
        ward.ward_name,
        lga.lga_name
    FROM polling_unit
    JOIN ward
        ON polling_unit.uniquewardid = ward.uniqueid
    JOIN lga
        ON polling_unit.lga_id = lga.lga_id
    WHERE polling_unit.lga_id = ?
");

$stmt->execute([$lga_id]);

$units = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($units as $unit) {

    echo '<a href="results.php?unit_id=' . $unit['unit_id'] . '">';

    echo htmlspecialchars($unit['lga_name']) . " - ";
    echo htmlspecialchars($unit['ward_name']) . " - ";
    echo htmlspecialchars($unit['polling_unit_name']);

    echo '</a><br>';
}