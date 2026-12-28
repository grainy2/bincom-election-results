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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Polling Units</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="page-container">

    <a href="index.php" class="back-link">← Back to Dashboard</a>

    <div class="page-heading">
        <h1>Polling Units</h1>
        <p>Select a polling unit to view its election results.</p>
    </div>

    <?php if (empty($units)): ?>

        <div class="empty-state">
            No polling units found for this LGA.
        </div>

    <?php else: ?>

        <div class="unit-grid">

            <?php foreach ($units as $unit): ?>

                <a href="results.php?unit_id=<?= $unit['unit_id'] ?>"
                   class="unit-card">

                    <span class="unit-label">POLLING UNIT</span>

                    <h3>
                        <?= htmlspecialchars($unit['polling_unit_name']) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($unit['ward_name']) ?>
                    </p>

                    <small>
                        <?= htmlspecialchars($unit['lga_name']) ?>
                    </small>

                    <span class="unit-arrow">→</span>

                </a>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>

</body>
</html>