<?php include("db_connect.php"); ?>
<?php include("header.php"); ?>

<?php
// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $delete_sql = "DELETE FROM resident WHERE Resident_Id = $id";
    $conn->query($delete_sql);
    header("Location: resident.php");
    exit();
}

// Handle Update
if (isset($_POST['update_resident'])) {
    $id = intval($_POST['resident_id']);
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $last_name = $conn->real_escape_string($_POST['last_name']);
    $location = $conn->real_escape_string($_POST['location']);
    $contact_number = $conn->real_escape_string($_POST['contact_number']);
    $email = $conn->real_escape_string($_POST['email']);
    $household_size = intval($_POST['household_size']);
    
    $update_sql = "UPDATE resident SET 
                   first_name='$first_name', 
                   last_name='$last_name', 
                   location='$location', 
                   contact_number='$contact_number',
                   email='$email',
                   household_size=$household_size
                   WHERE Resident_Id=$id";
    $conn->query($update_sql);
    header("Location: resident.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Residents Management</title>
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
        background: #fff;
        margin: 40px auto;
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    }
    
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 20px;
    }
    
    .page-header h2 {
        color: #2e7d32;
        font-size: 2rem;
        font-weight: 700;
        margin: 0;
    }
    
    .search-box {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        align-items: center;
    }
    
    .search-input {
        padding: 12px 20px;
        border: 2px solid #c8e6c9;
        border-radius: 10px;
        font-size: 15px;
        width: 300px;
        transition: all 0.3s ease;
    }
    
    .search-input:focus {
        outline: none;
        border-color: #43a047;
        box-shadow: 0 0 0 3px rgba(67, 160, 71, 0.1);
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #43a047 0%, #2e7d32 100%);
        color: white;
        padding: 12px 25px;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(67, 160, 71, 0.3);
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
        padding: 18px 15px;
        text-align: left;
        font-weight: 600;
        font-size: 0.95rem;
    }
    
    td {
        padding: 15px;
        border-bottom: 1px solid #f0f0f0;
        color: #333;
    }
    
    tbody tr {
        transition: all 0.3s ease;
    }
    
    tbody tr:hover {
        background-color: #f1f8e9;
        transform: scale(1.01);
    }
    
    .action-buttons {
        display: flex;
        gap: 10px;
    }
    
    .btn-edit, .btn-delete {
        padding: 8px 15px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.3s ease;
    }
    
    .btn-edit {
        background: #1e88e5;
        color: white;
    }
    
    .btn-edit:hover {
        background: #1565c0;
        transform: translateY(-2px);
    }
    
    .btn-delete {
        background: #e53935;
        color: white;
    }
    
    .btn-delete:hover {
        background: #c62828;
        transform: translateY(-2px);
    }
    
    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    
    .status-active {
        background: #c8e6c9;
        color: #2e7d32;
    }
    
    .status-inactive {
        background: #ffcdd2;
        color: #c62828;
    }
    
    /* Modal Styles */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.5);
        animation: fadeIn 0.3s ease;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    .modal-content {
        background-color: white;
        margin: 5% auto;
        padding: 40px;
        border-radius: 20px;
        width: 90%;
        max-width: 600px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        animation: slideDown 0.3s ease;
    }
    
    @keyframes slideDown {
        from {
            transform: translateY(-50px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
    
    .close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
        transition: color 0.3s ease;
    }
    
    .close:hover {
        color: #000;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #2e7d32;
        font-weight: 600;
    }
    
    .form-group input {
        width: 100%;
        padding: 12px;
        border: 2px solid #c8e6c9;
        border-radius: 10px;
        font-size: 15px;
        transition: all 0.3s ease;
    }
    
    .form-group input:focus {
        outline: none;
        border-color: #43a047;
        box-shadow: 0 0 0 3px rgba(67, 160, 71, 0.1);
    }
    
    .no-results {
        text-align: center;
        padding: 40px;
        color: #999;
        font-size: 1.1rem;
    }
    
    @media (max-width: 768px) {
        .container-custom {
            padding: 20px;
            margin: 20px;
        }
        
        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .search-input {
            width: 100%;
        }
        
        .table-container {
            font-size: 0.85rem;
        }
        
        th, td {
            padding: 10px 8px;
        }
        
        .action-buttons {
            flex-direction: column;
        }
    }
</style>
</head>
<body>

<div class="container-custom">
    <div class="page-header">
        <h2>👥 Residents Management</h2>
        <div class="search-box">
            <input type="text" id="searchInput" class="search-input" placeholder="🔍 Search residents...">
            <a href="form.php" class="btn-primary">➕ Add New Resident</a>
        </div>
    </div>

    <div class="table-container">
        <table id="residentsTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Address</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Household</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $sql = "SELECT * FROM resident ORDER BY Resident_Id DESC";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $status_class = $row['status'] == 'active' ? 'status-active' : 'status-inactive';
                    $status_text = ucfirst($row['status']);
                    $email = $row['email'] ?? 'N/A';
                    $household = $row['household_size'] ?? 1;
                    
                    echo "<tr>
                            <td>" . htmlspecialchars($row['Resident_Id']) . "</td>
                            <td><strong>" . htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) . "</strong></td>
                            <td>" . htmlspecialchars($row['location']) . "</td>
                            <td>" . htmlspecialchars($row['contact_number']) . "</td>
                            <td>" . htmlspecialchars($email) . "</td>
                            <td>" . htmlspecialchars($household) . " members</td>
                            <td><span class='status-badge {$status_class}'>{$status_text}</span></td>
                            <td>
                                <div class='action-buttons'>
                                    <button class='btn-edit' onclick='openEditModal(" . json_encode($row) . ")'>✏️ Edit</button>
                                    <button class='btn-delete' onclick='confirmDelete(" . $row['Resident_Id'] . ")'>🗑️ Delete</button>
                                </div>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='8' class='no-results'>No residents found.</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeEditModal()">&times;</span>
        <h2 style="color: #2e7d32; margin-bottom: 25px;">✏️ Edit Resident</h2>
        <form method="POST" action="resident.php">
            <input type="hidden" name="resident_id" id="edit_resident_id">
            
            <div class="form-group">
                <label>First Name</label>
                <input type="text" name="first_name" id="edit_first_name" required>
            </div>
            
            <div class="form-group">
                <label>Last Name</label>
                <input type="text" name="last_name" id="edit_last_name" required>
            </div>
            
            <div class="form-group">
                <label>Location</label>
                <input type="text" name="location" id="edit_location" required>
            </div>
            
            <div class="form-group">
                <label>Contact Number</label>
                <input type="text" name="contact_number" id="edit_contact_number" required>
            </div>
            
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" id="edit_email">
            </div>
            
            <div class="form-group">
                <label>Household Size</label>
                <input type="number" name="household_size" id="edit_household_size" min="1" value="1">
            </div>
            
            <button type="submit" name="update_resident" class="btn-primary" style="width: 100%;">💾 Update Resident</button>
        </form>
    </div>
</div>

<script>
// Search functionality
document.getElementById('searchInput').addEventListener('keyup', function() {
    const searchValue = this.value.toLowerCase();
    const table = document.getElementById('residentsTable');
    const rows = table.getElementsByTagName('tr');
    
    for (let i = 1; i < rows.length; i++) {
        const row = rows[i];
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchValue) ? '' : 'none';
    }
});

// Edit Modal Functions
function openEditModal(resident) {
    document.getElementById('edit_resident_id').value = resident.Resident_Id;
    document.getElementById('edit_first_name').value = resident.first_name;
    document.getElementById('edit_last_name').value = resident.last_name;
    document.getElementById('edit_location').value = resident.location;
    document.getElementById('edit_contact_number').value = resident.contact_number;
    document.getElementById('edit_email').value = resident.email || '';
    document.getElementById('edit_household_size').value = resident.household_size || 1;
    document.getElementById('editModal').style.display = 'block';
}

function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}

function confirmDelete(id) {
    if (confirm('Are you sure you want to delete this resident? This action cannot be undone.')) {
        window.location.href = 'resident.php?delete=' + id;
    }
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('editModal');
    if (event.target == modal) {
        closeEditModal();
    }
}
</script>

</body>
</html>

<?php include("footer.php"); ?>
