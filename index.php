<?php
require 'db.php';

$stmt = $pdo->query("SELECT * FROM lga ORDER BY lga_name");
$lgas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Election Results Dashboard</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="dashboard">

    <aside class="sidebar">
        <h2>Electra<span>.</span></h2>

        <p class="sidebar-label">MAIN MENU</p>

        <a href="index.php" class="active">Dashboard</a>
        <a href="#polling">Polling Unit Results</a>
        <a href="#lga">LGA Results</a>
        <a href="add_polling_unit.php">Add Polling Unit</a>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <div>
                <h1>Election Dashboard</h1>
                <p>Manage and monitor election results</p>
            </div>

            <div class="admin-badge">
                Administrator
            </div>
        </header>

        <section class="welcome">
            <h2>Welcome to the Election Results Portal</h2>
            <p>Access polling unit results, analyse LGA performance and manage polling unit records.</p>
        </section>

        <section class="stats-grid">

            <div class="stat-card">
                <p>Platform</p>
                <h3>Election Management</h3>
                <span>System status: Active</span>
            </div>

            <div class="stat-card">
                <p>Database</p>
                <h3>Connected</h3>
                <span>MySQL database</span>
            </div>

            <div class="stat-card">
                <p>Coverage</p>
                <h3>Nigeria</h3>
                <span>Election results portal</span>
            </div>

        </section>

        <section class="action-section">

            <div class="section-heading">
                <h2>Election Operations</h2>
                <p>Select an operation to continue.</p>
            </div>

            <div class="action-grid">

                <div class="action-card" id="polling">
                    <h3>Polling Unit Results</h3>
                    <p>View announced election results for individual polling units.</p>

                    <form action="polling_units.php" method="GET">

                        <select name="lga_id" required>
                            <option value="">Select LGA</option>

                            <?php foreach ($lgas as $lga): ?>
                                <option value="<?= $lga['lga_id'] ?>">
                                    <?= htmlspecialchars($lga['lga_name']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>

                        <button type="submit">View Polling Units →</button>

                    </form>
                </div>

                <div class="action-card" id="lga">
                    <h3>LGA Election Results</h3>
                    <p>View aggregated votes for political parties within an LGA.</p>

                    <form action="lga_results.php" method="GET">

                        <select name="lga_id" required>
                            <option value="">Select LGA</option>

                            <?php foreach ($lgas as $lga): ?>
                                <option value="<?= $lga['lga_id'] ?>">
                                    <?= htmlspecialchars($lga['lga_name']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>

                        <button type="submit">View LGA Results →</button>

                    </form>
                </div>

                <div class="action-card">
                    <h3>Register Polling Unit</h3>
                    <p>Add a new polling unit and record votes for all political parties.</p>

                    <a href="add_polling_unit.php" class="action-button">
                        Register Polling Unit →
                    </a>
                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>