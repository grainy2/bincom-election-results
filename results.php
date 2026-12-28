<?php

require 'db.php';

$unit_id = $_GET['unit_id'] ?? 8;

$stmt = $pdo->prepare("
    SELECT party_abbreviation, party_score
    FROM announced_pu_results
    WHERE polling_unit_uniqueid = ?
");

$stmt->execute([$unit_id]);

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($results)) {
    echo "No election results have been announced for this polling unit.";
    exit;
}

?>

<h2>Polling Unit Election Results</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Party</th>
        <th>Votes</th>
    </tr>

    <?php foreach ($results as $result): ?>
        <tr>
            <td><?= htmlspecialchars($result['party_abbreviation']) ?></td>
            <td><?= $result['party_score'] ?></td>
        </tr>
    <?php endforeach; ?>

</table>