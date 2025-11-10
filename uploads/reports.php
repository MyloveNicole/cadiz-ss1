<?php include("db_connect.php"); ?>
<?php include("header.php"); ?>

<?php
// Get statistics
$total_collections = $conn->query("SELECT COUNT(*) as total FROM waste_collection")->fetch_assoc()['total'];
$total_weight = $conn->query("SELECT SUM(Weight_Kg) as total FROM waste_collection")->fetch_assoc()['total'] ?? 0;
$total_residents = $conn->query("SELECT COUNT(*) as total FROM resident WHERE status='active'")->fetch_assoc()['total'];

// Waste by type
$waste_by_type = [];
$type_query = $conn->query("SELECT Waste_Type, SUM(Weight_Kg) as total_weight FROM waste_collection GROUP BY Waste_Type");
while ($row = $type_query->fetch_assoc()) {
    $waste_by_type[$row['Waste_Type']] = $row['total_weight'];
}

// Monthly collections
$monthly_data = [];
$monthly_query = $conn->query("SELECT DATE_FORMAT(Collection_Date, '%Y-%m') as month, SUM(Weight_Kg) as total_weight, COUNT(*) as count 
                               FROM waste_collection 
                               GROUP BY month 
                               ORDER BY month DESC 
                               LIMIT 12");
while ($row = $monthly_query->fetch_assoc()) {
    $monthly_data[] = $row;
}
$monthly_data = array_reverse($monthly_data);

// Top collectors
$top_collectors = [];
$collector_query = $conn->query("SELECT Collector_Name, COUNT(*) as collections, SUM(Weight_Kg) as total_weight 
                                 FROM waste_collection 
                                 GROUP BY Collector_Name 
                                 ORDER BY collections DESC 
                                 LIMIT 5");
while ($row = $collector_query->fetch_assoc()) {
    $top_collectors[] = $row;
}

// Recent activity
$recent_activity = [];
$activity_query = $conn->query("SELECT wc.*, CONCAT(r.first_name, ' ', r.last_name) as resident_name 
                                FROM waste_collection wc 
                                JOIN resident r ON wc.Resident_Id = r.Resident_Id 
                                ORDER BY wc.Collection_Date DESC, wc.Collection_Time DESC 
                                LIMIT 10");
while ($row = $activity_query->fetch_assoc()) {
    $recent_activity[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reports & Analytics</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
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
    
    .page-header {
        background: linear-gradient(135deg, #43a047 0%, #2e7d32 100%);
        color: white;
        padding: 40px;
        border-radius: 20px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }
    
    .page-header h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin: 0 0 10px 0;
    }
    
    .page-header p {
        font-size: 1.1rem;
        opacity: 0.95;
        margin: 0;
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
        transition: transform 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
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
    
    .charts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
        gap: 30px;
        margin-bottom: 40px;
    }
    
    .chart-card {
        background: white;
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    }
    
    .chart-card h3 {
        color: #2e7d32;
        font-size: 1.4rem;
        font-weight: 600;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .chart-container {
        position: relative;
        height: 300px;
    }
    
    .table-card {
        background: white;
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        margin-bottom: 30px;
    }
    
    .table-card h3 {
        color: #2e7d32;
        font-size: 1.4rem;
        font-weight: 600;
        margin-bottom: 20px;
    }
    
    table {
        width: 100%;
        border-collapse: collapse;
    }
    
    thead {
        background: linear-gradient(135deg, #43a047 0%, #2e7d32 100%);
        color: white;
    }
    
    th {
        padding: 15px;
        text-align: left;
        font-weight: 600;
    }
    
    td {
        padding: 12px 15px;
        border-bottom: 1px solid #f0f0f0;
        color: #333;
    }
    
    tbody tr:hover {
        background-color: #f1f8e9;
    }
    
    .badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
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
    
    @media (max-width: 1024px) {
        .charts-grid {
            grid-template-columns: 1fr;
        }
    }
    
    @media (max-width: 768px) {
        .container-custom {
            padding: 10px;
        }
        
        .page-header {
            padding: 25px;
        }
        
        .page-header h1 {
            font-size: 1.8rem;
        }
        
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .chart-card, .table-card {
            padding: 20px;
        }
    }
</style>
</head>
<body>

<div class="container-custom">
    <!-- Page Header -->
    <div class="page-header">
        <h1>📊 Reports & Analytics</h1>
        <p>Comprehensive waste management insights and statistics</p>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">🗑️</div>
            <div class="stat-value"><?php echo number_format($total_collections); ?></div>
            <div class="stat-label">Total Collections</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">⚖️</div>
            <div class="stat-value"><?php echo number_format($total_weight, 2); ?> kg</div>
            <div class="stat-label">Total Waste Collected</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">👥</div>
            <div class="stat-value"><?php echo number_format($total_residents); ?></div>
            <div class="stat-label">Active Residents</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">📈</div>
            <div class="stat-value"><?php echo $total_residents > 0 ? number_format($total_weight / $total_residents, 2) : '0.00'; ?> kg</div>
            <div class="stat-label">Avg per Resident</div>
        </div>
    </div>

    <!-- Charts -->
    <div class="charts-grid">
        <!-- Waste by Type Chart -->
        <div class="chart-card">
            <h3>📊 Waste Distribution by Type</h3>
            <div class="chart-container">
                <canvas id="wasteTypeChart"></canvas>
            </div>
        </div>

        <!-- Monthly Trend Chart -->
        <div class="chart-card">
            <h3>📈 Monthly Collection Trends</h3>
            <div class="chart-container">
                <canvas id="monthlyTrendChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Top Collectors Table -->
    <div class="table-card">
        <h3>🏆 Top Collectors Performance</h3>
        <table>
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Collector Name</th>
                    <th>Total Collections</th>
                    <th>Total Weight (kg)</th>
                    <th>Average per Collection</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $rank = 1;
                foreach ($top_collectors as $collector) {
                    $avg = $collector['collections'] > 0 ? $collector['total_weight'] / $collector['collections'] : 0;
                    echo "<tr>
                            <td><strong>#{$rank}</strong></td>
                            <td><strong>" . htmlspecialchars($collector['Collector_Name']) . "</strong></td>
                            <td>" . number_format($collector['collections']) . "</td>
                            <td>" . number_format($collector['total_weight'], 2) . " kg</td>
                            <td>" . number_format($avg, 2) . " kg</td>
                          </tr>";
                    $rank++;
                }
                if (empty($top_collectors)) {
                    echo "<tr><td colspan='5' style='text-align:center; padding: 30px; color: #999;'>No data available</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Recent Activity -->
    <div class="table-card">
        <h3>🕒 Recent Collection Activity</h3>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Resident</th>
                    <th>Waste Type</th>
                    <th>Weight (kg)</th>
                    <th>Collector</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($recent_activity as $activity) {
                    $waste_type = ucfirst($activity['Waste_Type']);
                    $badge_class = strtolower(str_replace('-', '', $activity['Waste_Type']));
                    
                    echo "<tr>
                            <td>" . date('M d, Y', strtotime($activity['Collection_Date'])) . "</td>
                            <td>" . date('h:i A', strtotime($activity['Collection_Time'])) . "</td>
                            <td><strong>" . htmlspecialchars($activity['resident_name']) . "</strong></td>
                            <td><span class='badge {$badge_class}'>{$waste_type}</span></td>
                            <td>" . number_format($activity['Weight_Kg'], 2) . " kg</td>
                            <td>" . htmlspecialchars($activity['Collector_Name']) . "</td>
                          </tr>";
                }
                if (empty($recent_activity)) {
                    echo "<tr><td colspan='6' style='text-align:center; padding: 30px; color: #999;'>No recent activity</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script>
// Waste Type Chart
const wasteTypeCtx = document.getElementById('wasteTypeChart').getContext('2d');
const wasteTypeData = <?php echo json_encode($waste_by_type); ?>;

new Chart(wasteTypeCtx, {
    type: 'doughnut',
    data: {
        labels: Object.keys(wasteTypeData).map(key => key.charAt(0).toUpperCase() + key.slice(1)),
        datasets: [{
            data: Object.values(wasteTypeData),
            backgroundColor: [
                '#66bb6a',
                '#42a5f5',
                '#ff7043',
                '#ef5350',
                '#ab47bc'
            ],
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 15,
                    font: {
                        size: 12,
                        family: 'Poppins'
                    }
                }
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return context.label + ': ' + context.parsed.toFixed(2) + ' kg';
                    }
                }
            }
        }
    }
});

// Monthly Trend Chart
const monthlyTrendCtx = document.getElementById('monthlyTrendChart').getContext('2d');
const monthlyData = <?php echo json_encode($monthly_data); ?>;

new Chart(monthlyTrendCtx, {
    type: 'line',
    data: {
        labels: monthlyData.map(item => {
            const date = new Date(item.month + '-01');
            return date.toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
        }),
        datasets: [{
            label: 'Weight (kg)',
            data: monthlyData.map(item => parseFloat(item.total_weight)),
            borderColor: '#43a047',
            backgroundColor: 'rgba(67, 160, 71, 0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointRadius: 5,
            pointBackgroundColor: '#43a047',
            pointBorderColor: '#fff',
            pointBorderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return 'Total: ' + context.parsed.y.toFixed(2) + ' kg';
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return value + ' kg';
                    }
                },
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)'
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        }
    }
});
</script>

</body>
</html>

<?php include("footer.php"); ?>
