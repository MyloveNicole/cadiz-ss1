<?php include("uploads/db_connect.php"); ?>
<?php include("uploads/header.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Dalipuga Waste Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
            min-height: 100vh;
            padding-bottom: 40px;
        }

        .dashboard-container {
            max-width: 1400px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .welcome-section {
            background: linear-gradient(135deg, #43a047 0%, #2e7d32 100%);
            color: white;
            padding: 40px;
            border-radius: 20px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .welcome-section h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .welcome-section p {
            font-size: 1.1rem;
            opacity: 0.95;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-left: 5px solid;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .stat-card.residents {
            border-left-color: #1e88e5;
        }

        .stat-card.collections {
            border-left-color: #43a047;
        }

        .stat-card.waste {
            border-left-color: #fb8c00;
        }

        .stat-card.recyclable {
            border-left-color: #00acc1;
        }

        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2e7d32;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 0.95rem;
            color: #666;
            font-weight: 500;
        }

        .content-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .card h3 {
            color: #2e7d32;
            margin-bottom: 20px;
            font-size: 1.4rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .recent-item {
            padding: 15px;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .recent-item:last-child {
            border-bottom: none;
        }

        .recent-item:hover {
            background: #f5f5f5;
            border-radius: 8px;
        }

        .item-info h4 {
            font-size: 1rem;
            color: #333;
            margin-bottom: 5px;
        }

        .item-info p {
            font-size: 0.85rem;
            color: #666;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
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

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .action-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 30px 20px;
            background: linear-gradient(135deg, #43a047 0%, #2e7d32 100%);
            color: white;
            text-decoration: none;
            border-radius: 15px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(67, 160, 71, 0.3);
        }

        .action-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(67, 160, 71, 0.4);
            color: white;
        }

        .action-btn .icon {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .action-btn span {
            font-weight: 600;
            font-size: 1rem;
        }

        @media (max-width: 768px) {
            .welcome-section h1 {
                font-size: 1.8rem;
            }
            
            .content-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="dashboard-container">
    <!-- Welcome Section -->
    <div class="welcome-section">
        <h1>🌿 Welcome to Dalipuga Waste Management System</h1>
        <p>Monitor and manage waste collection activities in your barangay efficiently</p>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <?php
        // Get total residents
        $residents_query = "SELECT COUNT(*) as total FROM resident WHERE status='active'";
        $residents_result = $conn->query($residents_query);
        $total_residents = $residents_result ? $residents_result->fetch_assoc()['total'] : 0;

        // Get total collections this month
        $collections_query = "SELECT COUNT(*) as total FROM waste_collection WHERE MONTH(Collection_Date) = MONTH(CURRENT_DATE()) AND YEAR(Collection_Date) = YEAR(CURRENT_DATE())";
        $collections_result = $conn->query($collections_query);
        $total_collections = $collections_result ? $collections_result->fetch_assoc()['total'] : 0;

        // Get total waste collected this month (kg)
        $waste_query = "SELECT SUM(Weight_Kg) as total FROM waste_collection WHERE MONTH(Collection_Date) = MONTH(CURRENT_DATE()) AND YEAR(Collection_Date) = YEAR(CURRENT_DATE())";
        $waste_result = $conn->query($waste_query);
        $total_waste = $waste_result ? $waste_result->fetch_assoc()['total'] : 0;
        $total_waste = $total_waste ? number_format($total_waste, 2) : '0.00';

        // Get recyclable waste this month
        $recyclable_query = "SELECT SUM(Weight_Kg) as total FROM waste_collection WHERE Waste_Type='recyclable' AND MONTH(Collection_Date) = MONTH(CURRENT_DATE()) AND YEAR(Collection_Date) = YEAR(CURRENT_DATE())";
        $recyclable_result = $conn->query($recyclable_query);
        $total_recyclable = $recyclable_result ? $recyclable_result->fetch_assoc()['total'] : 0;
        $total_recyclable = $total_recyclable ? number_format($total_recyclable, 2) : '0.00';
        ?>

        <div class="stat-card residents">
            <div class="stat-icon">👥</div>
            <div class="stat-value"><?php echo $total_residents; ?></div>
            <div class="stat-label">Active Residents</div>
        </div>

        <div class="stat-card collections">
            <div class="stat-icon">🗑️</div>
            <div class="stat-value"><?php echo $total_collections; ?></div>
            <div class="stat-label">Collections This Month</div>
        </div>

        <div class="stat-card waste">
            <div class="stat-icon">⚖️</div>
            <div class="stat-value"><?php echo $total_waste; ?> kg</div>
            <div class="stat-label">Total Waste Collected</div>
        </div>

        <div class="stat-card recyclable">
            <div class="stat-icon">♻️</div>
            <div class="stat-value"><?php echo $total_recyclable; ?> kg</div>
            <div class="stat-label">Recyclable Waste</div>
        </div>
    </div>

    <!-- Content Grid -->
    <div class="content-grid">
        <!-- Recent Collections -->
        <div class="card">
            <h3>📋 Recent Collections</h3>
            <?php
            $recent_collections = "SELECT wc.*, CONCAT(r.first_name, ' ', r.last_name) as resident_name 
                                  FROM waste_collection wc 
                                  JOIN resident r ON wc.Resident_Id = r.Resident_Id 
                                  ORDER BY wc.Collection_Date DESC, wc.Collection_Time DESC 
                                  LIMIT 5";
            $collections_result = $conn->query($recent_collections);
            
            if ($collections_result && $collections_result->num_rows > 0) {
                while ($row = $collections_result->fetch_assoc()) {
                    $waste_type = ucfirst($row['Waste_Type']);
                    $badge_class = strtolower(str_replace('-', '', $row['Waste_Type']));
                    echo "<div class='recent-item'>
                            <div class='item-info'>
                                <h4>{$row['resident_name']}</h4>
                                <p>{$row['Collection_Date']} • {$row['Weight_Kg']} kg</p>
                            </div>
                            <span class='badge {$badge_class}'>{$waste_type}</span>
                          </div>";
                }
            } else {
                echo "<p style='text-align:center; color:#999;'>No recent collections</p>";
            }
            ?>
        </div>

        <!-- Collection Schedule -->
        <div class="card">
            <h3>📅 This Week's Schedule</h3>
            <?php
            $schedule_query = "SELECT * FROM collection_schedule WHERE Active=1 ORDER BY FIELD(Day_Of_Week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday') LIMIT 5";
            $schedule_result = $conn->query($schedule_query);
            
            if ($schedule_result && $schedule_result->num_rows > 0) {
                while ($row = $schedule_result->fetch_assoc()) {
                    $waste_type = ucfirst($row['Waste_Type']);
                    $badge_class = strtolower(str_replace('-', '', $row['Waste_Type']));
                    echo "<div class='recent-item'>
                            <div class='item-info'>
                                <h4>{$row['Day_Of_Week']} - {$row['Area']}</h4>
                                <p>{$row['Collection_Time']} • {$row['Collector_Team']}</p>
                            </div>
                            <span class='badge {$badge_class}'>{$waste_type}</span>
                          </div>";
                }
            } else {
                echo "<p style='text-align:center; color:#999;'>No schedules available</p>";
            }
            ?>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card">
        <h3>⚡ Quick Actions</h3>
        <div class="quick-actions">
            <a href="uploads/resident.php" class="action-btn">
                <span class="icon">👥</span>
                <span>View Residents</span>
            </a>
            <a href="uploads/waste_tracking.php" class="action-btn">
                <span class="icon">📝</span>
                <span>Log Collection</span>
            </a>
            <a href="uploads/reports.php" class="action-btn">
                <span class="icon">📊</span>
                <span>View Reports</span>
            </a>
            <a href="uploads/form.php" class="action-btn">
                <span class="icon">➕</span>
                <span>Add Resident</span>
            </a>
        </div>
    </div>
</div>

</body>
</html>

<?php include("uploads/footer.php"); ?>
