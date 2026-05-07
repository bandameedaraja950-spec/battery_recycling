<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$success = '';
$error = '';

// Get battery types and recycling areas
$battery_types = $pdo->query("SELECT * FROM battery_types")->fetchAll();
$recycling_areas = $pdo->query("SELECT * FROM recycling_areas WHERE status = 'active'")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $area_id = $_POST['area_id'];
    $battery_type_id = $_POST['battery_type_id'];
    $quantity = $_POST['quantity'];
    $weight_kg = $_POST['weight_kg'];
    $recycling_date = $_POST['recycling_date'];
    $notes = $_POST['notes'];
    
    $stmt = $pdo->prepare("INSERT INTO recycling_records (user_id, area_id, battery_type_id, quantity, weight_kg, recycling_date, notes) 
                           VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    if ($stmt->execute([$_SESSION['user_id'], $area_id, $battery_type_id, $quantity, $weight_kg, $recycling_date, $notes])) {
        $success = "Recycling request submitted successfully!";
    } else {
        $error = "Failed to submit request. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Battery Recycling - Battery Recycling System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>♻️ Submit Batteries for Recycling</h1>
            <nav>
                <a href="index.php">Home</a>
                <a href="dashboard.php">Dashboard</a>
                <a href="recycling.php">Recycling</a>
                <a href="areas.php">Areas</a>
                <a href="wastage.php">Wastage</a>
                <a href="logout.php">Logout</a>
            </nav>
        </header>

        <main class="form-container">
            <h2>Recycling Request Form</h2>
            
            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="area_id">Recycling Center *</label>
                    <select id="area_id" name="area_id" required>
                        <option value="">Select a recycling center</option>
                        <?php foreach($recycling_areas as $area): ?>
                        <option value="<?php echo $area['id']; ?>">
                            <?php echo htmlspecialchars($area['area_name'] . ' - ' . $area['city']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="battery_type_id">Battery Type *</label>
                    <select id="battery_type_id" name="battery_type_id" required>
                        <option value="">Select battery type</option>
                        <?php foreach($battery_types as $type): ?>
                        <option value="<?php echo $type['id']; ?>">
                            <?php echo htmlspecialchars($type['type_name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="quantity">Quantity (number of batteries) *</label>
                    <input type="number" id="quantity" name="quantity" min="1" required>
                </div>
                
                <div class="form-group">
                    <label for="weight_kg">Weight (kg)</label>
                    <input type="number" id="weight_kg" name="weight_kg" step="0.01">
                </div>
                
                <div class="form-group">
                    <label for="recycling_date">Recycling Date *</label>
                    <input type="date" id="recycling_date" name="recycling_date" required>
                </div>
                
                <div class="form-group">
                    <label for="notes">Additional Notes</label>
                    <textarea id="notes" name="notes" rows="3"></textarea>
                </div>
                
                <button type="submit" class="btn">Submit Recycling Request</button>
            </form>
        </main>
    </div>
</body>
</html>