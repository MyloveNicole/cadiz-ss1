<?php include("db_connect.php"); ?>
<?php include("header.php"); ?>

<?php
// Handle form submission
if (isset($_POST['add_collection'])) {
    $resident_id = intval($_POST['resident_id']);
    $collection_date = $conn->real_escape_string($_POST['collection_date']);
    $collection_time = $conn->real_escape_string($_POST['collection_time']);
    $waste_type = $conn->real_escape_string($_POST['waste_type']);
    $weight_kg = floatval($_POST['weight_kg']);
    $volume_liters = floatval($_POST['volume_liters']);
    $collector_name = $conn->real_escape_string($_POST['collector_name']);
    $notes = $conn->real_escape_string($_POST['notes']);
    $status = $conn->real_escape_string($_POST['status']);
    
    $sql = "INSERT INTO waste_collection (Resident_Id, Collection_Date, Collection_Time, Waste_Type, Weight_Kg, Volume_Liters, Collector_Name, Notes, Status) 
            VALUES ($resident_id, '$collection_date', '$collection_time', '$waste_type', $weight_kg, $volume_liters, '$collector_name', '$notes', '$status')";
    
    if ($conn->query($sql) === TRUE) {
        $success_message = "✅ Waste collection logged successfully!";
    } else {
        $error_message = "❌ Error: " . $conn->error;
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $delete_sql = "DELETE FROM waste_collection WHERE Collection_Id = $id";
    $conn->query($delete_sql);
    header("Location: waste_tracking.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Waste Collection Tracking</title>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
        margin: 0;
        padding: 0;
        min-height: 100vh;
    }
    
    .container-custom {
        max-width: 1400px;
        margin: 40px auto;
        padding: 0 20px;
    }
    
    .grid-layout {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 30px;
        margin-bottom: 40px;
    }
    
    .card {
        background: white;
        padding: 35px;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    }
    
    .card h2 {
        color: #2e7d32;
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #2e7d32;
        font-weight: 600;
        font-size: 0.95rem;
    }
    
    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border: 2px solid #c8e6c9;
        border-radius: 10px;
        font-size: 15px;
        font-family: 'Poppins', sans-serif;
        transition: all 0.3s ease;
    }
    
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #43a047;
        box-shadow: 0 0 0 3px rgba(67, 160, 71, 0.1);
    }
    
    .form-group textarea {
        resize: vertical;
        min-height: 80px;
    }
    
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }
    
    .btn-submit {
        background: linear-gradient(135deg, #43a047 0%, #2e7d32 100%);
        color: white;
        padding: 14px 30px;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        width: 100%;
        transition: all 0.3s ease;
    }
    
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(67, 160, 71, 0.3);
    }
    
    .alert {
        padding: 15px 20px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-weight: 600;
    }
    
    .alert-success {
        background: #c8e6c9;
        color: #2e7d32;
    }
    
    .alert-error {
        background: #ffcdd2;
        color: #c62828;
    }
    
    .table-container {
        overflow-x: auto;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }
    
    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }
    
    thead {
        background: linear-gradient(135deg, #43a047 0%, #2e7d32 100%);
        color: white;
    }
    
    th {
        padding: 15px 12px;
        text-align: left;
        font-weight: 600;
        font-size: 0.9rem;
    }
    
    td {
        padding: 12px;
        border-bottom: 1px solid #f0f0f0;
        color: #333;
        font-size: 0.9rem;
    }
    
    tbody tr {
        transition: all 0.3s ease;
    }
    
    tbody tr:hover {
        background-color: #f1f8e9;
    }
    
    .badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
    }
    
    .badge.biodegradable {
        background: #c8e6c9;
        color: #2e7d32;
    }
    
    .badge.recyclable {
        background: #b2ebf2;
        color: #00695c;
    }
    
    .badge.non-biodegradable {
        background: #ffccbc;
        color: #d84315;
    }
    
    .badge.hazardous {
        background: #ffcdd2;
        color: #c62828;
    }
    
    .badge.mixed {
        background: #e1bee7;
        color: #6a1b9a;
    }
    
    .badge.collected {
        background: #c8e6c9;
        color: #2e7d32;
    }
    
    .badge.pending {
        background: #fff9c4;
        color: #f57f17;
    }
    
    .badge.missed {
        background: #ffcdd2;
        color: #c62828;
    }
    
    .btn-delete {
        background: #e53935;
        color: white;
        padding: 6px 12px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 0.8rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-delete:hover {
        background: #c62828;
        transform: translateY(-2px);
    }
    
    .search-box {
        margin-bottom: 20px;
    }
    
    .search-input {
        width: 100%;
        padding: 12px 20px;
        border: 2px solid #c8e6c9;
        border-radius: 10px;
        font-size: 15px;
        transition: all 0.3s ease;
    }
    
    .search-input:focus {
        outline: none;
        border-color: #43a047;
        box-shadow: 0 0 0 3px rgba(67, 160, 71, 0.1);
    }
    
    @media (max-width: 1024px) {
        .grid-layout {
            grid-template-columns: 1fr;
        }
        
        .form-row {
            grid-template-columns: 1fr;
        }
    }
    
    @media (max-width: 768px) {
        .container-custom {
            padding: 10px;
        }
        
        .card {
            padding: 20px;
        }
        
        .card h2 {
            font-size: 1.4rem;
        }
        
        table {
            font-size: 0.8rem;
        }
        
        th, td {
            padding: 8px 6px;
        }
    }
</style>
</head>
<body>

<div class="container-custom">
    <div class="grid-layout">
        <!-- Form Section -->
        <div class="card">
            <h2>📝 Log Waste Collection</h2>
            
            <?php if (isset($success_message)): ?>
                <div class="alert alert-success"><?php echo $success_message; ?></div>
            <?php endif; ?>
            
            <?php if (isset($error_message)): ?>
                <div class="alert alert-error"><?php echo $error_message; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="waste_tracking.php">
                <div class="form-group">
                    <label>Resident</label>
                    <select name="resident_id" required>
                        <option value="">Select Resident</option>
                        <?php
                        $residents = $conn->query("SELECT Resident_Id, first_name, last_name FROM resident WHERE status='active' ORDER BY first_name");
                        while ($resident = $residents->fetch_assoc()) {
                            echo "<option value='{$resident['Resident_Id']}'>{$resident['first_name']} {$resident['last_name']}</option>";
                        }
                        ?>
                    </select>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Collection Date</label>
                        <input type="date" name="collection_date" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Collection Time</label>
                        <input type="time" name="collection_time" value="<?php echo date('H:i'); ?>" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Waste Type</label>
                    <select name="waste_type" required>
                        <option value="">Select Type</option>
                        <option value="biodegradable">Biodegradable</option>
                        <option value="non-biodegradable">Non-Biodegradable</option>
                        <option value="recyclable">Recyclable</option>
                        <option value="hazardous">Hazardous</option>
                        <option value="mixed">Mixed</option>
                    </select>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Weight (kg)</label>
                        <input type="number" name="weight_kg" step="0.01" min="0" placeholder="0.00" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Volume (liters)</label>
                        <input type="number" name="volume_liters" step="0.01" min="0" placeholder="0.00">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Collector Name</label>
                    <input type="text" name="collector_name" placeholder="e.g., Team A" required>
                </div>
                
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" required>
                        <option value="collected">Collected</option>
                        <option value="pending">Pending</option>
                        <option value="missed">Missed</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Notes</label>
                    <textarea name="notes" placeholder="Additional notes..."></textarea>
                </div>
                
                <button type="submit" name="add_collection" class="btn-submit">✅ Log Collection</button>
            </form>
        </div>
        
        <!-- Recent Collections -->
        <div class="card">
            <h2>🗑️ Recent Collections</h2>
            
            <div class="search-box">
                <input type="text" id="searchInput" class="search-input" placeholder="🔍 Search collections...">
            </div>
            
            <div class="table-container">
                <table id="collectionsTable">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Resident</th>
                            <th>Type</th>
                            <th>Weight</th>
                            <th>Collector</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $sql = "SELECT wc.*, CONCAT(r.first_name, ' ', r.last_name) as resident_name 
                            FROM waste_collection wc 
                            JOIN resident r ON wc.Resident_Id = r.Resident_Id 
                            ORDER BY wc.Collection_Date DESC, wc.Collection_Time DESC 
                            LIMIT 50";
                    $result = $conn->query($sql);

                    if ($result && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $waste_type = ucfirst($row['Waste_Type']);
                            $waste_badge = strtolower(str_replace('-', '', $row['Waste_Type']));
                            $status_badge = strtolower($row['Status']);
                            
                            echo "<tr>
                                    <td>" . date('M d, Y', strtotime($row['Collection_Date'])) . "</td>
                                    <td><strong>" . htmlspecialchars($row['resident_name']) . "</strong></td>
                                    <td><span class='badge {$waste_badge}'>{$waste_type}</span></td>
                                    <td>" . number_format($row['Weight_Kg'], 2) . " kg</td>
                                    <td>" . htmlspecialchars($row['Collector_Name']) . "</td>
                                    <td><span class='badge {$status_badge}'>" . ucfirst($row['Status']) . "</span></td>
                                    <td>
                                        <button class='btn-delete' onclick='confirmDelete(" . $row['Collection_Id'] . ")'>🗑️</button>
                                    </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7' style='text-align:center; padding: 30px; color: #999;'>No collections found.</td></tr>";
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
// Search functionality
document.getElementById('searchInput').addEventListener('keyup', function() {
    const searchValue = this.value.toLowerCase();
    const table = document.getElementById('collectionsTable');
    const rows = table.getElementsByTagName('tr');
    
    for (let i = 1; i < rows.length; i++) {
        const row = rows[i];
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchValue) ? '' : 'none';
    }
});

function confirmDelete(id) {
    if (confirm('Are you sure you want to delete this collection record?')) {
        window.location.href = 'waste_tracking.php?delete=' + id;
    }
}
</script>

</body>
</html>

<?php include("footer.php"); ?>
