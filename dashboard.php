<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get user statistics
$user_id = $_SESSION['user_id'];

// Total recycling records
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM recycling_records WHERE user_id = ?");
$stmt->execute([$user_id]);
$total_recycling = $stmt->fetch()['total'];

// Total batteries recycled
$stmt = $pdo->prepare("SELECT SUM(quantity) as total_batteries FROM recycling_records WHERE user_id = ?");
$stmt->execute([$user_id]);
$total_batteries = $stmt->fetch()['total_batteries'] ?? 0;

// Recent recycling records
$stmt = $pdo->prepare("SELECT r.*, a.area_name, bt.type_name 
                       FROM recycling_records r
                       LEFT JOIN recycling_areas a ON r.area_id = a.id
                       LEFT JOIN battery_types bt ON r.battery_type_id = bt.id
                       WHERE r.user_id = ?
                       ORDER BY r.created_at DESC LIMIT 5");
$stmt->execute([$user_id]);
$recent_records = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Battery Recycling System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']); ?>!</h1>
            <nav>
                <a href="index.php">Home</a>
                <a href="dashboard.php">Dashboard</a>
                <a href="recycling.php">New Recycling</a>
                <a href="areas.php">Recycling Areas</a>
                <a href="wastage.php">Wastage</a>
                <a href="logout.php">Logout</a>
            </nav>
        </header>

        <main>
            <div class="dashboard-stats">
                <div class="stat-card">
                    <h3>Total Recycling Records</h3>
                    <p class="stat-number"><?php echo $total_recycling; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Batteries Recycled</h3>
                    <p class="stat-number"><?php echo $total_batteries; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Environmental Impact</h3>
                    <p class="stat-number">🌍</p>
                    <p>Contamination prevented: <?php echo $total_batteries * 1000; ?> liters of water</p>
                </div>
            </div>

            <section class="recent-activity">
                <h2>Recent Recycling Activity</h2>
                <?php if(count($recent_records) > 0): ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Battery Type</th>
                                <th>Area</th>
                                <th>Quantity</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_records as $record): ?>
                            <tr>
                                <td><?php echo date('Y-m-d', strtotime($record['recycling_date'])); ?></td>
                                <td><?php echo htmlspecialchars($record['type_name']); ?></td>
                                <td><?php echo htmlspecialchars($record['area_name']); ?></td>
                                <td><?php echo $record['quantity']; ?></td>
                                <td>
                                    <span class="status <?php echo $record['status']; ?>">
                                        <?php echo $record['status']; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No recycling records yet. <a href="recycling.php">Start recycling now!</a></p>
                <?php endif; ?>
            </section>

            <div class="quick-actions">
                <a href="recycling.php" class="btn">Schedule New Recycling</a>
                <a href="areas.php" class="btn btn-secondary">Find Recycling Centers</a>
            </div>
        </main>
    </div>
</body>
</html>