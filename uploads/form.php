<?php include("db_connect.php"); ?>
<?php include("header.php"); ?>

<?php
if (isset($_POST['add_resident'])) {
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $last_name = $conn->real_escape_string($_POST['last_name']);
    $location = $conn->real_escape_string($_POST['location']);
    $contact_number = $conn->real_escape_string($_POST['contact_number']);
    $email = $conn->real_escape_string($_POST['email']);
    $household_size = intval($_POST['household_size']);

    $sql = "INSERT INTO resident (first_name, last_name, location, contact_number, email, household_size, status)
            VALUES ('$first_name', '$last_name', '$location', '$contact_number', '$email', $household_size, 'active')";

    if ($conn->query($sql) === TRUE) {
        $success_message = "✅ Resident added successfully!";
        echo "<script>
            setTimeout(function() {
                window.location.href = 'resident.php';
            }, 2000);
        </script>";
    } else {
        $error_message = "❌ Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add New Resident</title>
<style>
    body {
        margin: 0;
        padding: 0;
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
        min-height: 100vh;
    }
    
    .form-container {
        max-width: 700px;
        margin: 60px auto;
        background-color: #fff;
        border-radius: 20px;
        padding: 50px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    }
    
    h2 {
        color: #2e7d32;
        font-size: 2rem;
        margin-bottom: 10px;
        text-align: center;
        font-weight: 700;
    }
    
    .subtitle {
        text-align: center;
        color: #666;
        margin-bottom: 35px;
        font-size: 1rem;
    }
    
    .alert {
        padding: 15px 20px;
        border-radius: 10px;
        margin-bottom: 25px;
        font-weight: 600;
        text-align: center;
    }
    
    .alert-success {
        background: #c8e6c9;
        color: #2e7d32;
    }
    
    .alert-error {
        background: #ffcdd2;
        color: #c62828;
    }
    
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    label {
        display: block;
        text-align: left;
        color: #2e7d32;
        margin-bottom: 8px;
        font-weight: 600;
        font-size: 0.95rem;
    }
    
    input[type="text"],
    input[type="email"],
    input[type="number"] {
        width: 100%;
        padding: 14px;
        border: 2px solid #c8e6c9;
        border-radius: 10px;
        font-size: 15px;
        font-family: 'Poppins', sans-serif;
        transition: all 0.3s ease;
    }
    
    input:focus {
        outline: none;
        border-color: #43a047;
        box-shadow: 0 0 0 3px rgba(67, 160, 71, 0.1);
    }
    
    .btn-submit {
        background: linear-gradient(135deg, #43a047 0%, #2e7d32 100%);
        color: white;
        border: none;
        padding: 16px 30px;
        border-radius: 12px;
        cursor: pointer;
        font-size: 1.1rem;
        font-weight: 600;
        width: 100%;
        transition: all 0.3s ease;
        margin-top: 10px;
    }
    
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(67, 160, 71, 0.3);
    }
    
    .btn-back {
        display: block;
        text-align: center;
        color: #43a047;
        text-decoration: none;
        margin-top: 20px;
        font-weight: 600;
        transition: color 0.3s ease;
    }
    
    .btn-back:hover {
        color: #2e7d32;
    }
    
    @media (max-width: 768px) {
        .form-container {
            margin: 20px;
            padding: 30px 25px;
        }
        
        .form-row {
            grid-template-columns: 1fr;
        }
        
        h2 {
            font-size: 1.6rem;
        }
    }
</style>
</head>
<body>

<div class="form-container">
    <h2>🏡 Add New Resident</h2>
    <p class="subtitle">Register a new resident in the waste management system</p>

    <?php if (isset($success_message)): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>
    
    <?php if (isset($error_message)): ?>
        <div class="alert alert-error"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <form action="form.php" method="POST">
        <div class="form-row">
            <div class="form-group">
                <label for="first_name">First Name *</label>
                <input type="text" name="first_name" id="first_name" placeholder="Juan" required>
            </div>

            <div class="form-group">
                <label for="last_name">Last Name *</label>
                <input type="text" name="last_name" id="last_name" placeholder="Dela Cruz" required>
            </div>
        </div>

        <div class="form-group">
            <label for="location">Address/Location *</label>
            <input type="text" name="location" id="location" placeholder="123 Mabini St, Dalipuga" required>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="contact_number">Contact Number *</label>
                <input type="text" name="contact_number" id="contact_number" placeholder="09171234567" required>
            </div>

            <div class="form-group">
                <label for="household_size">Household Size *</label>
                <input type="number" name="household_size" id="household_size" min="1" value="1" required>
            </div>
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" name="email" id="email" placeholder="juan.delacruz@email.com">
        </div>

        <button type="submit" name="add_resident" class="btn-submit">✅ Add Resident</button>
    </form>

    <a href="resident.php" class="btn-back">← Back to Residents List</a>
</div>

</body>
</html>

<?php include("footer.php"); ?>
