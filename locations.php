<?php

require 'db.php';

$sql = "SELECT
            lga.lga_name,
            ward.ward_name,
            polling_unit.polling_unit_name
        FROM polling_unit
        JOIN lga
            ON polling_unit.lga_id = lga.lga_id
        JOIN ward
            ON polling_unit.uniquewardid = ward.uniqueid
        LIMIT 10";

$stmt = $pdo->query($sql);

$locations = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($locations as $location) {
    echo $location['lga_name'] . " - ";
    echo $location['ward_name'] . " - ";
    echo $location['polling_unit_name'] . "<br>";
}