<?php
require 'db.php';

$unit_id = $_GET['unit_id'] ?? 0;

// Get polling unit information
$stmt = $pdo->prepare("
    SELECT polling_unit_name, lga_id
    FROM polling_unit
    WHERE uniqueid = ?
");

$stmt->execute([$unit_id]);
$unit = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$unit) {
    die("Polling unit not found.");
}

// Get election results
$stmt = $pdo->prepare("
    SELECT party_abbreviation, party_score
    FROM announced_pu_results
    WHERE polling_unit_uniqueid = ?
    ORDER BY party_score DESC
");

$stmt->execute([$unit_id]);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_votes = 0;

foreach ($results as $result) {
    $total_votes += $result['party_score'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Polling Unit Results</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="page-container">

    <a href="polling_units.php?lga_id=<?= $unit['lga_id'] ?>" class="back-link">
    ← Back to Polling Units
</a>

    <div class="page-heading">
        <h1>Polling Unit Results</h1>
        <p><?= htmlspecialchars($unit['polling_unit_name']) ?></p>
    </div>

    <?php if (empty($results)): ?>

        <div class="empty-state">
            No election results have been announced for this polling unit.
        </div>

    <?php else: ?>

        <div class="result-summary">
            <p>TOTAL VOTES RECORDED</p>
            <h2><?= number_format($total_votes) ?></h2>
        </div>

        <div class="table-container">

            <table class="results-table">
                <thead>
                    <tr>
                        <th>Political Party</th>
                        <th>Votes Received</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($results as $result): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($result['party_abbreviation']) ?></strong>
                            </td>

                            <td>
                                <?= number_format($result['party_score']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>

            </table>

        </div>

    <?php endif; ?>

</div>

</body>
</html>