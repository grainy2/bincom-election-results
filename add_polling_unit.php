<?php
require 'db.php';

$stmt = $pdo->query("
    SELECT
        ward.uniqueid,
        ward.ward_id,
        ward.ward_name,
        ward.lga_id,
        lga.lga_name
    FROM ward
    JOIN lga ON ward.lga_id = lga.lga_id
    ORDER BY lga.lga_name, ward.ward_name
");

$wards = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->query("SELECT * FROM party");
$parties = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Register New Polling Unit</h2>

<form method="POST" action="save_polling_unit.php">

    <label>Polling Unit Name:</label><br>
    <input type="text" name="polling_unit_name" required>

    <br><br>

    <label>Select Ward:</label><br>
    <select name="ward_uniqueid" required>
        <?php foreach ($wards as $ward): ?>
            <option value="<?= $ward['uniqueid'] ?>">
                <?= htmlspecialchars($ward['ward_name'] . ' - ' . $ward['lga_name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>

    <h3>Enter Party Votes</h3>

    <?php foreach ($parties as $party): ?>
        <label>
            <?= htmlspecialchars($party['partyname']) ?>:
        </label>

        <input
            type="number"
            name="votes[<?= htmlspecialchars($party['partyid']) ?>]"
            min="0"
            required
        >

        <br><br>
    <?php endforeach; ?>

    <button type="submit">Save Polling Unit</button>

</form>