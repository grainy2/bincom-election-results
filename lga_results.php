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

if (empty($results)) {
    echo "No election results found for this LGA.";
    exit;
}

?>

<h2>LGA Election Results</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Party</th>
        <th>Total Votes</th>
    </tr>

    <?php foreach ($results as $result): ?>
        <tr>
            <td><?= htmlspecialchars($result['party_abbreviation']) ?></td>
            <td><?= $result['total_votes'] ?></td>
        </tr>
    <?php endforeach; ?>

</table>