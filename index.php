<?php
require 'db.php';

$stmt = $pdo->query("SELECT * FROM lga ORDER BY lga_name");
$lgas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Election Results Management System</h1>

<h2>1. View Polling Unit Results</h2>

<form action="polling_units.php" method="GET">
    <label>Select LGA:</label>

    <select name="lga_id" required>
        <?php foreach ($lgas as $lga): ?>
            <option value="<?= $lga['lga_id'] ?>">
                <?= htmlspecialchars($lga['lga_name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">View Polling Units</button>
</form>

<hr>

<h2>2. View Total LGA Results</h2>

<form action="lga_results.php" method="GET">
    <label>Select LGA:</label>

    <select name="lga_id" required>
        <?php foreach ($lgas as $lga): ?>
            <option value="<?= $lga['lga_id'] ?>">
                <?= htmlspecialchars($lga['lga_name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">View LGA Results</button>
</form>

<hr>

<h2>3. Register a New Polling Unit</h2>

<a href="add_polling_unit.php">Add New Polling Unit</a>