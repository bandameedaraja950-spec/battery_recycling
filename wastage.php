<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Only admin can add wastage records
$is_admin = ($_SESSION['user_type'] == 'admin');

// Get wastage records
$stmt = $pdo->query("SELECT w.*, a.area_name, bt.type_name, u.username 
                     FROM wastage_tracking w
                     LEFT JOIN recycling_areas a ON w.area_id = a.id
                     LEFT JOIN battery_types bt ON w.battery_type_id = bt.id
                     LEFT JOIN users u ON w.recorded_by = u.id
                     ORDER BY w.collection_date DESC LIMIT 20");
$wastage_records = $stmt->fetchAll();

// Get areas and battery types for admin form
if ($is_admin) {
    $areas = $pdo->query("SELECT * FROM recycling_areas WHERE status = 'active'")->fetchAll();
    $battery_types = $pdo->query("SELECT * FROM battery_types")->fetchAll();
}

$success = '';
$error = '';

if ($is_admin && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $area_id = $_POST['area_id'];
    $battery_type_id = $_POST['battery_type_id'];
    $wastage_kg = $_POST['wastage_kg'];
    $collection_date = $_POST['collection_date'];
    $disposal_method = $_POST['disposal_method'];
    $notes = $_POST['notes'];
    
    $stmt = $pdo->prepare("INSERT INTO wastage_tracking (area_id, battery_type_id, wastage_kg, collection_date, disposal_method, notes, recorded_by) 
                           VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    if ($stmt->execute([$area_id, $battery_type_id, $wastage_kg, $collection_date, $disposal_method, $notes, $_SESSION['user_id']])) {
        $success = "Wastage record added successfully!";
    } else {
        $error = "Failed to add record.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wastage Tracking - Battery Recycling System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>♻️ Battery Wastage Tracking</h1>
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
            <?php if($is_admin): ?>
            <section class="form-container">
                <h2>Record Battery Wastage</h2>
                
                <?php if($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <?php if($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="area_id">Recycling Area *</label>
                        <select id="area_id" name="area_id" required>
                            <option value="">Select area</option>
                            <?php foreach($areas as $area): ?>
                            <option value="<?php echo $area['id']; ?>"><?php echo htmlspecialchars($area['area_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="battery_type_id">Battery Type *</label>
                        <select id="battery_type_id" name="battery_type_id" required>
                            <option value="">Select type</option>
                            <?php foreach($battery_types as $type): ?>
                            <option value="<?php echo $type['id']; ?>"><?php echo htmlspecialchars($type['type_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="wastage_kg">Wastage (kg) *</label>
                        <input type="number" id="wastage_kg" name="wastage_kg" step="0.01" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="collection_date">Collection Date *</label>
                        <input type="date" id="collection_date" name="collection_date" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="disposal_method">Disposal Method</label>
                        <select id="disposal_method" name="disposal_method">
                            <option value="">Select method</option>
                            <option value="landfill">Landfill</option>
                            <option value="incineration">Incineration</option>
                            <option value="special_treatment">Special Treatment</option>
                            <option value="export">Export for Recycling</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea id="notes" name="notes" rows="2"></textarea>
                    </div>
                    
                    <button type="submit" class="btn">Record Wastage</button>
                </form>
            </section>
            <?php endif; ?>
            
            <section class="wastage-records">
                <h2>Recent Wastage Records</h2>
                <?php if(count($wastage_records) > 0): ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Area</th>
                                <th>Battery Type</th>
                                <th>Wastage (kg)</th>
                                <th>Disposal Method</th>
                                <th>Recorded By</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($wastage_records as $record): ?>
                            <tr>
                                <td><?php echo date('Y-m-d', strtotime($record['collection_date'])); ?></td>
                                <td><?php echo htmlspecialchars($record['area_name']); ?></td>
                                <td><?php echo htmlspecialchars($record['type_name']); ?></td>
                                <td><?php echo $record['wastage_kg']; ?></td>
                                <td><?php echo htmlspecialchars($record['disposal_method'] ?: 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($record['username']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No wastage records found.</p>
                <?php endif; ?>
            </section>
        </main>
    </div>
</body>
</html>