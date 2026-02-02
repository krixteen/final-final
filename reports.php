<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }
include_once 'dbconn.php';

$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-t');
?>
<!DOCTYPE html>
<html lang="en" style="overflow-y: scroll;"> <head>
    <meta charset="UTF-8">
    <title>Reports & Analytics | ABC System</title>
    <style>
        :root { --primary: #dc143c; --primary-dark: #8b0000; --bg: #f8fafc; --glass: rgba(255, 255, 255, 0.9); }
        * { box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        
        body { background: var(--bg); margin: 0; color: #1e293b; display: flex; width: 100%; }
        
        /* FIXED CONTENT AREA */
        .main-content { 
            margin-left: 280px; 
            padding: 40px; 
            width: calc(100% - 280px);
            min-height: 100vh;
            display: block;
        }

        /* MODERN HEADER */
        .header-box { 
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); 
            color: white; padding: 50px; border-radius: 40px; margin-bottom: -60px;
            box-shadow: 0 20px 40px rgba(220, 20, 60, 0.15);
        }

        /* FLOATING FILTER */
        .filter-container {
            background: var(--glass); backdrop-filter: blur(10px);
            padding: 20px 30px; border-radius: 20px; margin: 0 40px 40px 40px;
            display: flex; align-items: center; gap: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: 1px solid rgba(255,255,255,0.8);
            position: relative; z-index: 10;
        }

        .filter-group { display: flex; flex-direction: column; gap: 4px; }
        .filter-group label { font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase; }

        input[type="date"] {
            padding: 10px 15px; border: 1px solid #e2e8f0; border-radius: 10px;
            font-size: 13px; font-weight: 600; color: #334155; outline: none;
        }

        .btn-update {
            background: var(--primary); color: white; border: none; padding: 12px 20px;
            border-radius: 12px; cursor: pointer; font-weight: 700; font-size: 13px;
            display: flex; align-items: center; gap: 8px; transition: 0.3s;
        }

        .btn-export {
            background: #0f172a; color: white; border: none; padding: 12px 20px;
            border-radius: 12px; cursor: pointer; font-weight: 700; font-size: 13px; margin-left: auto;
        }

        /* STATS & TABLE */
        .financial-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .fin-card { background: white; padding: 25px; border-radius: 25px; border: 1px solid #f1f5f9; transition: 0.3s; }
        .fin-card h3 { font-size: 11px; color: #64748b; text-transform: uppercase; margin: 0; }
        .fin-card p { font-size: 28px; font-weight: 800; margin: 8px 0 0 0; color: #0f172a; }

        .report-card { background: white; border-radius: 30px; padding: 35px; border: 1px solid #f1f5f9; box-shadow: 0 4px 20px rgba(0,0,0,0.02); }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; color: #94a3b8; font-size: 10px; text-transform: uppercase; padding: 15px; border-bottom: 2px solid #f8fafc; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; font-size: 13px; }

        @media print {
            #mySidebar, .filter-container, .btn-export, .header-box p { display: none !important; }
            .main-content { margin-left: 0 !important; width: 100% !important; padding: 0 !important; }
            .header-box { background: white !important; color: black !important; padding: 0; border-bottom: 2px solid #000; border-radius: 0; box-shadow: none; }
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <div class="main-content">
        <div class="header-box">
            <h1 style="margin:0; font-size: 32px; letter-spacing: -1px;">Analytics Report</h1>
            <p style="opacity:0.8; font-size: 14px;">Real-time system overview and financial tracking.</p>
        </div>

        <form class="filter-container" method="GET">
            <div class="filter-group">
                <label>From</label>
                <input type="date" name="start_date" value="<?php echo $start_date; ?>">
            </div>
            <div class="filter-group">
                <label>To</label>
                <input type="date" name="end_date" value="<?php echo $end_date; ?>">
            </div>
            <button type="submit" class="btn-update"><i class="fa-solid fa-arrows-rotate"></i> Update</button>
            <button type="button" onclick="window.print()" class="btn-export"><i class="fa-solid fa-file-pdf"></i> Export PDF</button>
        </form>

        <div class="financial-grid">
            <div class="fin-card" style="border-top: 4px solid var(--primary);">
                <h3>Total Revenue</h3>
                <p>₱ <?php 
                    $rev_res = mysqli_query($conn, "SELECT COUNT(*) as doses FROM tracking WHERE status='Completed'");
                    $doses = mysqli_fetch_assoc($rev_res)['doses'] ?? 0;
                    echo number_format($doses * 500, 2); 
                ?></p>
            </div>
            <div class="fin-card" style="border-top: 4px solid #3b82f6;">
                <h3>Vaccines Used</h3>
                <p><?php echo $doses; ?> Vials</p>
            </div>
            <div class="fin-card" style="border-top: 4px solid #8b5cf6;">
                <h3>Audit Logs</h3>
                <p><?php 
                    $log_count = mysqli_query($conn, "SELECT COUNT(*) as total FROM audit_logs");
                    echo mysqli_fetch_assoc($log_count)['total'] ?? 0;
                ?> Recs</p>
            </div>
        </div>

        <div class="report-card">
            <h2 style="font-size: 20px; margin:0 0 20px 0; font-weight:800;">Recent Transactions</h2>
            <table>
                <thead>
                    <tr><th>Date</th><th>Patient Name</th><th>Status</th><th>Amount</th></tr>
                </thead>
                <tbody>
                    <?php
                    $trans_sql = "SELECT t.*, p.patient_name FROM tracking t 
                                 JOIN patients p ON t.patient_id = p.id 
                                 WHERE t.status='Completed' 
                                 ORDER BY t.id DESC LIMIT 8";
                    $trans_res = mysqli_query($conn, $trans_sql);
                    while($row = mysqli_fetch_assoc($trans_res)) {
                        echo "<tr>
                                <td style='color:#64748b;'>".date('M d, Y', strtotime($row['day_28']))."</td>
                                <td style='font-weight:700;'>".$row['patient_name']."</td>
                                <td><span style='background:#dcfce7; color:#16a34a; padding:4px 10px; border-radius:8px; font-size:10px; font-weight:800;'>PAID</span></td>
                                <td style='font-weight:800; color:var(--primary);'>₱ 500.00</td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>