<?php
require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Battery Recycling System - Home</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>♻️ Battery Recycling Management System</h1>
            <p>Limited Battery Recycling Infrastructure - Let's Make a Difference</p>
        </header>
        
        <nav>
            <a href="index.php">Home</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="recycling.php">Recycling</a>
                <a href="areas.php">Recycling Areas</a>
                <a href="wastage.php">Wastage Tracking</a>
                <a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </nav>

        <main>
            <section class="hero">
                <h2>Proper Battery Disposal Matters</h2>
                <p>With limited recycling infrastructure, every battery properly recycled makes a huge impact on our environment.</p>
                <div class="stats">
                    <div class="stat-box">
                        <h3>🌍 Environmental Impact</h3>
                        <p>1 battery can contaminate 1 million liters of water</p>
                    </div>
                    <div class="stat-box">
                        <h3>♻️ Resources Recovered</h3>
                        <p>99% of battery materials can be recycled</p>
                    </div>
                    <div class="stat-box">
                        <h3>🏭 Limited Infrastructure</h3>
                        <p>Help us optimize the available recycling facilities</p>
                    </div>
                </div>
            </section>

            <section class="info">
                <h2>Why Recycle Batteries?</h2>
                <ul>
                    <li>Prevents toxic chemicals from entering landfills</li>
                    <li>Conserves natural resources</li>
                    <li>Reduces greenhouse gas emissions</li>
                    <li>Creates jobs in the recycling industry</li>
                </ul>
                
                <div class="cta">
                    <h3>Ready to recycle your batteries?</h3>
                    <?php if(!isset($_SESSION['user_id'])): ?>
                        <a href="register.php" class="btn">Get Started</a>
                        <a href="login.php" class="btn btn-secondary">Login</a>
                    <?php else: ?>
                        <a href="recycling.php" class="btn">Schedule Recycling</a>
                    <?php endif; ?>
                </div>
            </section>
        </main>

        <footer>
            <p>&copy; 2024 Battery Recycling Management System | Promoting Sustainable Battery Disposal</p>
        </footer>
    </div>
</body>
</html>