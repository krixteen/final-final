<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
include 'dbconn.php';

// --- Fetch Stats for Dashboard with Error Handling ---

// 1. Total Patients
$q1 = mysqli_query($conn, "SELECT COUNT(*) as total FROM patients");
$total_patients = ($q1) ? mysqli_fetch_assoc($q1)['total'] : 0;

// 2. Active Cases (Tinitingnan kung may 'Ongoing' na status sa tracking)
$q2 = mysqli_query($conn, "SELECT COUNT(*) as total FROM tracking WHERE status = 'Ongoing'");
$active_cases = ($q2) ? mysqli_fetch_assoc($q2)['total'] : 0;

// 3. Vials in Stock (Inayos ang column name base sa database natin)
$q3 = mysqli_query($conn, "SELECT SUM(stock_quantity) as total FROM inventory");
$total_vials = ($q3) ? mysqli_fetch_assoc($q3)['total'] : 0;

// 4. Today's Appointments
$q4 = mysqli_query($conn, "SELECT COUNT(*) as total FROM tracking WHERE day_3=CURDATE() OR day_7=CURDATE() OR day_28=CURDATE()");
$today_apps = ($q4) ? mysqli_fetch_assoc($q4)['total'] : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | ABC System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="style.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; margin: 0; }
        .main-content { margin-left: 280px; padding: 40px; }
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { 
            background: white; padding: 25px; border-radius: 30px; 
            border: 1px solid #f1f5f9; box-shadow: 0 10px 30px rgba(0,0,0,0.02);
            transition: 0.3s;
        }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(220, 20, 60, 0.1); }
        .stat-card i { font-size: 24px; color: #dc143c; margin-bottom: 15px; display: block; }
        .stat-card h3 { font-size: 12px; color: #94a3b8; text-transform: uppercase; margin: 0; letter-spacing: 1px; }
        .stat-card p { font-size: 32px; font-weight: 800; color: #0f172a; margin: 10px 0 0 0; }
        .dashboard-row { display: grid; grid-template-columns: 2fr 1fr; gap: 25px; }
        .chart-container { background: white; padding: 35px; border-radius: 35px; border: 1px solid #f1f5f9; box-shadow: 0 10px 40px rgba(0,0,0,0.03); }
        .activity-card { background: white; padding: 30px; border-radius: 35px; border: 1px solid #f1f5f9; box-shadow: 0 10px 40px rgba(0,0,0,0.03); }
        .activity-item { padding: 15px 0; border-bottom: 1px solid #f8fafc; display: flex; align-items: center; gap: 15px; }
        .activity-icon { width: 40px; height: 40px; border-radius: 12px; background: #fff1f2; color: #dc143c; display: flex; align-items: center; justify-content: center; font-size: 14px; }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div style="margin-bottom: 40px;">
            <h1 style="font-weight: 800; color: #0f172a; font-size: 32px; margin: 0;">System Overview</h1>
            <p style="color: #64748b;">Welcome back, <?php echo $_SESSION['full_name']; ?>! Here's what's happening today.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <i class="fa-solid fa-users"></i>
                <h3>Total Patients</h3>
                <p><?php echo $total_patients; ?></p>
            </div>
            <div class="stat-card">
                <i class="fa-solid fa-virus-covid"></i>
                <h3>Active Cases</h3>
                <p><?php echo $active_cases; ?></p>
            </div>
            <div class="stat-card">
                <i class="fa-solid fa-vial"></i>
                <h3>Vials in Stock</h3>
                <p><?php echo ($total_vials > 0) ? $total_vials : 0; ?></p>
            </div>
            <div class="stat-card" style="background: #dc143c; border: none;">
                <i class="fa-solid fa-calendar-check" style="color: white;"></i>
                <h3 style="color: rgba(255,255,255,0.7);">Today's Apps</h3>
                <p style="color: white;"><?php echo $today_apps; ?></p>
            </div>
        </div>

        <div class="dashboard-row">
            <div class="chart-container">
                <h2 style="font-size: 18px; font-weight: 800; margin-bottom: 25px;">Monthly Patient Trends</h2>
                <canvas id="patientChart" height="150"></canvas>
            </div>

            <div class="activity-card">
                <h2 style="font-size: 18px; font-weight: 800; margin-bottom: 25px;">New Registrations</h2>
                <?php 
                $recent = mysqli_query($conn, "SELECT * FROM patients ORDER BY id DESC LIMIT 5");
                if ($recent && mysqli_num_rows($recent) > 0) {
                    while($rp = mysqli_fetch_assoc($recent)) {
                        echo "<div class='activity-item'>
                                <div class='activity-icon'><i class='fa-solid fa-user-plus'></i></div>
                                <div>
                                    <div style='font-weight: 700; font-size: 14px;'>".$rp['patient_name']."</div>
                                    <div style='font-size: 11px; color: #94a3b8;'>Registered ".date('M d, Y', strtotime($rp['created_at']))."</div>
                                </div>
                              </div>";
                    }
                } else {
                    echo "<p style='color: #94a3b8; font-size: 13px;'>No recent registrations.</p>";
                }
                ?>
                <a href="patients.php" style="display: block; text-align: center; margin-top: 20px; color: #dc143c; text-decoration: none; font-weight: 800; font-size: 12px;">VIEW ALL PATIENTS</a>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('patientChart').getContext('2d');
        const patientChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'New Patients',
                    data: [0, 0, 0, 0, 0, <?php echo $total_patients; ?>], 
                    borderColor: '#dc143c',
                    backgroundColor: 'rgba(220, 20, 60, 0.1)',
                    borderWidth: 4,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#dc143c',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 6
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { display: false } },
                    x: { grid: { display: false } }
                }
            }
        });
    </script>
</body>
</html>