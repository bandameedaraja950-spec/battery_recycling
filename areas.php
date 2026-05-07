<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$areas = $pdo->query("SELECT * FROM recycling_areas WHERE status = 'active' ORDER BY area_name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recycling Areas - Battery Recycling System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>♻️ Battery Recycling Centers</h1>
            <nav>
                <a href="index.php">Home</a>
                <a href="dashboard.php">Dashboard</a>
                <a href="recycling.php">Recycling</a>
                <a href="areas.php">Areas</a>
                <a href="wastage.php">Wastage</a>
                <a href="logout.php">Logout</a>
            </nav>
        </header>

        <main>
            <div class="info-box">
                <p><strong>Note:</strong> Due to limited battery recycling infrastructure, please contact centers before visiting to confirm battery acceptance.</p>
            </div>
            
            <div class="areas-grid">
                <?php foreach($areas as $area): ?>
                <div class="area-card">
                    <h3><?php echo htmlspecialchars($area['area_name']); ?></h3>
                    <p><strong>📍 Location:</strong> <?php echo htmlspecialchars($area['city']); ?></p>
                    <p><strong>🏢 Address:</strong> <?php echo htmlspecialchars($area['address']); ?></p>
                    <p><strong>👤 Contact:</strong> <?php echo htmlspecialchars($area['contact_person']); ?></p>
                    <p><strong>📞 Phone:</strong> <?php echo htmlspecialchars($area['phone']); ?></p>
                    <p><strong>📧 Email:</strong> <?php echo htmlspecialchars($area['email']); ?></p>
                    <p><strong>⏰ Hours:</strong> <?php echo htmlspecialchars($area['operating_hours']); ?></p>
                    
                    <?php if($_SESSION['user_type'] == 'admin'): ?>
                    <div class="admin-actions">
                        <button class="btn-small">Edit</button>
                        <button class="btn-small btn-danger">Deactivate</button>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            
            <?php if(count($areas) == 0): ?>
            <p class="text-center">No recycling centers found in your area yet. Please check back later.</p>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>