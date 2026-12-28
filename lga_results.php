<?php
require 'db.php';

$lga_id = $_GET['lga_id'] ?? 0;

$stmt = $pdo->prepare("
    SELECT
        apr.party_abbreviation,
        SUM(apr.party_score) AS total_votes
    FROM announced_pu_results apr
    JOIN polling_unit pu
        ON apr.polling_unit_uniqueid = pu.uniqueid
    WHERE pu.lga_id = ?
    GROUP BY apr.party_abbreviation
    ORDER BY total_votes DESC
");

$stmt->execute([$lga_id]);

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$results) {
    ?>
        <div class="page-container">
            <a href="index.php" class="back-link">← Back to Dashboard</a>

            <div class="empty-state">
                <div class="empty-icon">📊</div>
                <h2>No Results Yet</h2>
                <p>
                    Election results have not been submitted for this LGA.
                    Please check back once results are available.
                </p>
                <a href="index.php" class="action-button">Return to Dashboard</a>
            </div>
        </div>
    <?php
exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LGA Election Results</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="page-container">

    <a href="index.php" class="back-link">
        ← Back to Dashboard
    </a>

    <div class="page-heading">
        <h1>LGA Election Results</h1>
        <p>Aggregated election results by political party.</p>
    </div>

    <div class="table-container">

        <table class="results-table">

            <thead>
                <tr>
                    <th>Political Party</th>
                    <th>Total Votes</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($results as $result): ?>
                    <tr>
                        <td>
                            <strong><?= htmlspecialchars($result['party_abbreviation']) ?></strong>
                        </td>

                        <td>
                            <?= number_format($result['total_votes']) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>