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

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Polling Unit</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="page-container">

    <a href="index.php" class="back-link">
        ← Back to Dashboard
    </a>

    <div class="page-heading">
        <h1>Register New Polling Unit</h1>
        <p>Add a polling unit and enter its election results.</p>
    </div>

    <div class="form-card">

        <form method="POST" action="save_polling_unit.php">

            <div class="form-group">
                <label>Polling Unit Name</label>
                <input type="text" name="polling_unit_name" required>
            </div>

            <div class="form-group">
                <label>Select Ward</label>

                <select name="ward_uniqueid" required>
                    <option value="">Choose a ward</option>

                    <?php foreach ($wards as $ward): ?>
                        <option value="<?= $ward['uniqueid'] ?>">
                            <?= htmlspecialchars($ward['ward_name'] . ' - ' . $ward['lga_name']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <h3 class="form-section-title">Enter Party Votes</h3>

            <div class="party-grid">

                <?php foreach ($parties as $party): ?>

                    <div class="form-group">
                        <label>
                            <?= htmlspecialchars($party['partyname']) ?>
                        </label>

                        <input
                            type="number"
                            name="votes[<?= htmlspecialchars($party['partyid']) ?>]"
                            min="0"
                            required
                        >
                    </div>

                <?php endforeach; ?>

            </div>

            <button type="submit">Save Polling Unit</button>

        </form>

    </div>

</div>

</body>
</html>