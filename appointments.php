<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
include 'dbconn.php';

if (!$conn) { die("Database Connection Failed: " . mysqli_connect_error()); }
$today = date('Y-m-d');

// --- 1. COUNT LOGIC ---
$track_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM tracking WHERE (day_3='$today' AND d3_status='Pending') OR (day_7='$today' AND d7_status='Pending') OR (day_28='$today' AND d28_status='Pending')");
$total_track = ($track_res && mysqli_num_rows($track_res) > 0) ? mysqli_fetch_assoc($track_res)['total'] : 0;

// Bilangin lang ang Pending at Scheduled for Today (Hindi kasama ang Visited)
$manual_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM appointments WHERE (appointment_date='$today' AND status='Scheduled') OR status='Pending'");
$total_manual = ($manual_res && mysqli_num_rows($manual_res) > 0) ? mysqli_fetch_assoc($manual_res)['total'] : 0;

$total_today = $total_track + $total_manual;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Appointments | ABC System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; margin: 0; color: #1e293b; }
        .main-content { margin-left: 280px; padding: 40px; }
        .header-box { background: linear-gradient(135deg, #dc143c 0%, #8b0000 100%); color: white; padding: 45px; border-radius: 35px; margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 15px 35px rgba(220, 20, 60, 0.25); }
        .btn-add-manual { background: white; color: #dc143c; border: none; padding: 15px 30px; border-radius: 18px; cursor: pointer; font-weight: 800; transition: all 0.3s ease; text-decoration: none; box-shadow: 0 10px 20px rgba(0,0,0,0.1); display: flex; align-items: center; gap: 10px; }
        .app-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 25px; border-radius: 25px; border: 1px solid #f1f5f9; position: relative; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.02); }
        .stat-card::after { content: ''; position: absolute; left: 0; top: 0; height: 100%; width: 5px; background: #dc143c; }
        .stat-card h3 { font-size: 11px; color: #94a3b8; text-transform: uppercase; margin: 0; letter-spacing: 1px; }
        .stat-card p { font-size: 28px; font-weight: 800; margin: 10px 0 0 0; color: #0f172a; }
        .table-card { background: white; border-radius: 35px; padding: 35px; margin-bottom: 30px; border: 1px solid #f1f5f9; box-shadow: 0 10px 40px rgba(0,0,0,0.03); }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; color: #94a3b8; font-size: 11px; text-transform: uppercase; padding: 15px; border-bottom: 2px solid #fff5f5; }
        td { padding: 20px 15px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
        .dose-badge { padding: 6px 14px; border-radius: 10px; font-size: 11px; font-weight: 800; display: inline-block; }
        .btn-confirm { background: #dc143c; color: white; padding: 10px 18px; border-radius: 12px; font-weight: 800; font-size: 11px; border: none; cursor: pointer; text-decoration: none; }
        .btn-approve { background: #16a34a; color: white; padding: 10px 18px; border-radius: 12px; font-weight: 800; font-size: 11px; border: none; cursor: pointer; }
        .btn-reg { background: #0284c7; color: white; padding: 10px 18px; border-radius: 12px; font-weight: 800; font-size: 11px; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; }
        .section-title { font-size: 18px; font-weight: 800; color: #0f172a; margin: 40px 0 20px 0; display: flex; align-items: center; gap: 10px; }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="header-box">
            <div>
                <h1 style="font-size: 38px; font-weight: 800; margin: 0; letter-spacing: -1.5px;">Appointments</h1>
                <p style="opacity: 0.9; margin: 5px 0 0 0;">Today is <?php echo date('F d, Y'); ?></p>
            </div>
            <button onclick="showAddForm()" class="btn-add-manual">
                <i class="fa-solid fa-plus-circle"></i> NEW APPOINTMENT
            </button>
        </div>

        <div class="app-stats">
            <div class="stat-card"><h3>Total Tasks Today</h3><p><?php echo $total_today; ?></p></div>
            <div class="stat-card"><h3>Urgency</h3><p style="color: <?php echo ($total_today > 3) ? '#dc143c' : '#16a34a'; ?>;"><?php echo ($total_today > 3) ? 'High' : 'Low'; ?></p></div>
            <div class="stat-card"><h3>Status</h3><p style="color: #16a34a;">Live</p></div>
        </div>

        <div class="section-title"><i class="fa-solid fa-bell" style="color: #dc143c;"></i> Today's Priority & New Requests</div>
        <div class="table-card">
            <table>
                <thead>
                    <tr><th>Patient Name</th><th>Dose / Purpose</th><th>Category</th><th style="text-align: right;">Action</th></tr>
                </thead>
                <tbody>
                    <?php
                    // Tracking Query
                    $track_q = "SELECT t.*, p.patient_name FROM tracking t JOIN patients p ON t.patient_id = p.id WHERE (t.day_3 = '$today' AND t.d3_status = 'Pending') OR (t.day_7 = '$today' AND t.d7_status = 'Pending') OR (t.day_28 = '$today' AND t.d28_status = 'Pending')";
                    $track_list = mysqli_query($conn, $track_q);
                    
                    if($track_list) {
                        while($row = mysqli_fetch_assoc($track_list)) {
                            $label = ($row['day_3'] == $today) ? "Day 3 Dose" : (($row['day_7'] == $today) ? "Day 7 Dose" : "Day 28 Booster");
                            $field = ($row['day_3'] == $today) ? "d3_status" : (($row['day_7'] == $today) ? "d7_status" : "d28_status");
                            echo "<tr><td><strong>{$row['patient_name']}</strong><br><small style='color:red'>PROTOCOL</small></td><td><span class='dose-badge' style='background:#fee2e2; color:#dc143c;'>$label</span></td><td>Vaccination</td><td align='right'><button onclick=\"confirmDose({$row['id']}, '$field')\" class='btn-confirm'>DONE</button></td></tr>";
                        }
                    }

                    // Manual/Public Appointments Query
                    $manual_list = mysqli_query($conn, "SELECT * FROM appointments WHERE (appointment_date = '$today' AND status = 'Scheduled') OR status = 'Pending' ORDER BY status DESC");
                    while($row_m = mysqli_fetch_assoc($manual_list)) {
                        $isPending = ($row_m['status'] == 'Pending');
                        echo "<tr>
                                <td><strong>{$row_m['patient_name']}</strong><br><small style='color:".($isPending ? "#f59e0b":"#3b82f6")."'>".($isPending ? "NEW REQUEST" : "TODAY'S VISIT")."</small></td>
                                <td><span class='dose-badge' style='background:".($isPending ? "#fffbeb":"#eff6ff")."; color:".($isPending ? "#92400e":"#1d4ed8").";'>{$row_m['reason']}</span></td>
                                <td>General</td>
                                <td align='right'>";
                        if($isPending) {
                            echo "<button onclick=\"approvePublic({$row_m['id']})\" class='btn-approve'>APPROVE</button>";
                        } else {
                            echo "<div style='display:flex; gap:8px; justify-content:flex-end;'>
                                    <button onclick=\"markVisited({$row_m['id']})\" class='btn-confirm' style='background:#1e293b;'>VISITED</button>
                                    <a href='patients.php?action=add&name=".urlencode($row_m['patient_name'])."&contact=".urlencode($row_m['contact_number'] ?? '')."&apt_id=".$row_m['id']."' class='btn-reg'><i class='fa-solid fa-user-plus'></i> REGISTER</a>
                                  </div>";
                        }
                        echo "</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div class="section-title"><i class="fa-solid fa-calendar-days" style="color: #3b82f6;"></i> Upcoming Approved Appointments</div>
        <div class="table-card">
            <table>
                <thead>
                    <tr><th>Patient Name</th><th>Scheduled Date</th><th>Purpose</th><th style="text-align: right;">Action</th></tr>
                </thead>
                <tbody>
                    <?php
                    $upcoming = mysqli_query($conn, "SELECT * FROM appointments WHERE status = 'Scheduled' AND appointment_date > '$today' ORDER BY appointment_date ASC");
                    if(mysqli_num_rows($upcoming) > 0) {
                        while($up = mysqli_fetch_assoc($upcoming)) {
                            echo "<tr>
                                    <td><strong>{$up['patient_name']}</strong></td>
                                    <td><i class='fa-regular fa-clock'></i> ".date('M d, Y', strtotime($up['appointment_date']))."</td>
                                    <td>{$up['reason']}</td>
                                    <td align='right'>
                                        <a href='patients.php?action=add&name=".urlencode($up['patient_name'])."&contact=".urlencode($up['contact_number'] ?? '')."&apt_id=".$up['id']."' class='btn-reg' style='background:#64748b;'><i class='fa-solid fa-user-plus'></i> PRE-REGISTER</a>
                                    </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' align='center' style='padding:30px; color:#94a3b8;'>No upcoming approved schedules.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
    function approvePublic(id) {
        Swal.fire({ title: 'Approve Request?', text: "This will move to scheduled appointments.", icon: 'question', showCancelButton: true, confirmButtonColor: '#16a34a', confirmButtonText: 'Yes, Approve' })
        .then((r) => { if (r.isConfirmed) window.location.href = 'approve_apt.php?id=' + id; });
    }

    function markVisited(id) {
        Swal.fire({ title: 'Mark as Visited?', icon: 'info', showCancelButton: true, confirmButtonColor: '#1e293b', confirmButtonText: 'Yes' })
        .then((r) => { if (r.isConfirmed) window.location.href = 'update_appointment_status.php?id=' + id; });
    }

    function confirmDose(id, dose) {
        Swal.fire({ title: 'Confirm Shot?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#dc143c', confirmButtonText: 'Yes' })
        .then((r) => { if (r.isConfirmed) window.location.href = 'confirm_dose.php?id=' + id + '&dose=' + dose; });
    }
    
    function showAddForm() {
        // I-add mo dito yung dati mong SweetAlert Form para sa New Appointment
        Swal.fire({
            title: 'New Appointment',
            html: `<input id="p_name" class="swal2-input" placeholder="Patient Name">
                   <input id="p_date" type="date" class="swal2-input">
                   <input id="p_reason" class="swal2-input" placeholder="Reason">`,
            showCancelButton: true,
            confirmButtonText: 'Save',
            preConfirm: () => {
                const name = document.getElementById('p_name').value;
                const date = document.getElementById('p_date').value;
                const reason = document.getElementById('p_reason').value;
                if (!name || !date) { Swal.showValidationMessage('Name and Date are required'); }
                return { name: name, date: date, reason: reason }
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // I-send sa save script mo
                window.location.href = `save_manual_apt.php?name=${result.value.name}&date=${result.value.date}&reason=${result.value.reason}`;
            }
        });
    }
    </script>
</body>
</html>