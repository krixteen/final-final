<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
include 'dbconn.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vaccination Tracking | ABC System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; margin: 0; }
        .main-content { margin-left: 280px; padding: 40px; }
        
        .header-box {
            background: linear-gradient(135deg, #dc143c 0%, #8b0000 100%);
            color: white; padding: 45px; border-radius: 35px; margin-bottom: 30px;
            display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 15px 35px rgba(220, 20, 60, 0.25);
        }

        .modal { 
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
            background: rgba(15, 23, 42, 0.85); z-index: 9999; align-items: center; 
            justify-content: center; backdrop-filter: blur(10px); 
        }
        .modal-content { 
            background: white; width: 900px; padding: 0; border-radius: 35px; 
            position: relative; overflow: hidden; box-shadow: 0 25px 50px rgba(0,0,0,0.3);
        }

        .modal-header {
            background: #f8fafc; padding: 25px 40px; border-bottom: 1px solid #e2e8f0;
            display: flex; justify-content: space-between; align-items: center;
        }
        .btn-exit {
            background: #fee2e2; color: #dc143c; border: none; width: 40px; height: 40px;
            border-radius: 12px; cursor: pointer; font-size: 18px; transition: 0.3s;
        }
        .btn-exit:hover { background: #dc143c; color: white; transform: rotate(90deg); }

        .modal-body { padding: 40px; }

        label { display: block; font-size: 11px; font-weight: 800; color: #64748b; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
        input, select { width: 100%; padding: 14px; border: 2px solid #f1f5f9; border-radius: 15px; margin-bottom: 20px; font-size: 14px; transition: 0.3s; }
        input:focus, select:focus { border-color: #dc143c; outline: none; background: #fff; }

        .btn-save-proceed {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            color: white; border: none; padding: 20px; border-radius: 20px;
            font-weight: 800; font-size: 16px; cursor: pointer; width: 100%;
            display: flex; align-items: center; justify-content: center; gap: 12px;
            box-shadow: 0 10px 20px rgba(22, 163, 74, 0.2); transition: 0.3s;
        }
        .btn-save-proceed:hover { transform: translateY(-3px); box-shadow: 0 15px 30px rgba(22, 163, 74, 0.4); }

        .schedule-preview {
            background: #fff5f5; padding: 20px; border-radius: 25px; border: 2px dashed #fecaca;
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 30px;
        }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="header-box">
            <div>
                <h1 style="font-size: 38px; font-weight: 800; margin: 0;">Vaccination Tracking</h1>
                <p style="opacity: 0.9;">Manage active patient schedules and dosage protocols.</p>
            </div>
            <button onclick="document.getElementById('trackModal').style.display='flex'" style="background: white; color: #dc143c; border: none; padding: 18px 35px; border-radius: 20px; font-weight: 800; cursor: pointer; box-shadow: 0 10px 20px rgba(0,0,0,0.1);">
                <i class="fa-solid fa-plus-circle"></i> ADD NEW RECORD
            </button>
        </div>

        <div style="margin-bottom: 25px; position: relative; width: 350px;">
            <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 18px; top: 18px; color: #94a3b8;"></i>
            <input type="text" id="liveSearch" onkeyup="filterTable()" placeholder="Search patient name..." style="width: 100%; padding: 15px 15px 15px 50px; border-radius: 20px; border: 1px solid #e2e8f0; outline: none;">
        </div>

        <div style="background: white; border-radius: 35px; padding: 35px; border: 1px solid #f1f5f9; box-shadow: 0 10px 40px rgba(0,0,0,0.03);">
            <table id="trackTable" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; color: #94a3b8; font-size: 11px; text-transform: uppercase;">
                        <th style="padding: 15px;">Patient & Category</th>
                        <th style="padding: 15px;">Exposure Details</th>
                        <th style="padding: 15px;">Next Due Date</th>
                        <th style="padding: 15px; text-align: right;">Status</th>
                    </tr>
                </thead>
                <tbody id="tableData">
                    <?php
                    $sql = "SELECT t.*, p.patient_name FROM tracking t JOIN patients p ON t.patient_id = p.id WHERE t.status = 'Ongoing' ORDER BY t.day_0 DESC";
                    $res = mysqli_query($conn, $sql);
                    while($row = mysqli_fetch_assoc($res)) {
                        echo "<tr style='border-bottom: 1px solid #f1f5f9;'>
                                <td style='padding: 20px 15px;'>
                                    <div style='font-weight: 700; color: #0f172a;'>".$row['patient_name']."</div>
                                    <div style='font-size: 11px; color: #dc143c;'>".$row['category']."</div>
                                </td>
                                <td style='padding: 15px;'>".$row['animal_type']." - ".$row['bite_site']."</td>
                                <td style='padding: 15px; font-weight: 800;'>".date('M d, Y', strtotime($row['day_28']))."</td>
                                <td style='padding: 15px; text-align: right;'>
                                    <a href='complete_tracking.php?id=".$row['id']."' style='background: #f0fdf4; color: #16a34a; padding: 8px 15px; border-radius: 10px; text-decoration: none; font-weight: 800; font-size: 11px;'>MARK DONE</a>
                                </td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="trackModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 style="margin: 0; font-weight: 800; color: #0f172a;">New Vaccination Record</h2>
                <button type="button" class="btn-exit" onclick="document.getElementById('trackModal').style.display='none'">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            
            <div class="modal-body">
                <form action="process_tracking.php" method="POST">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                        <div>
                            <label>Patient Name</label>
                            <select name="patient_id" required>
                                <option value="">-- Select Registered Patient --</option>
                                <?php
                                $pats = mysqli_query($conn, "SELECT id, patient_name FROM patients ORDER BY patient_name ASC");
                                while($p = mysqli_fetch_assoc($pats)) echo "<option value='".$p['id']."'>".$p['patient_name']."</option>";
                                ?>
                            </select>

                            <label>Animal Type & Bite Site</label>
                            <div style="display: flex; gap: 10px;">
                                <select name="animal_type" style="flex: 1;"><option>Dog</option><option>Cat</option></select>
                                <input type="text" name="bite_site" placeholder="Location (e.g. Left Leg)" style="flex: 2;" required>
                            </div>

                            <label>Category</label>
                            <select name="category" id="catInput" onchange="calculateDosage()" required>
                                <option value="Category II">Category II</option>
                                <option value="Category III">Category III</option>
                            </select>
                        </div>

                        <div>
                            <label>Vaccine Brand</label>
                            <select name="vaccine_id" required>
                                <option value="">-- Choose Brand --</option>
                                <?php
                                // MAHALAGA: Ang value ay dapat $v['id']
                                $vax = mysqli_query($conn, "SELECT id, brand_name, stock_count FROM inventory WHERE stock_count > 0");
                                while($v = mysqli_fetch_assoc($vax)) {
                                    echo "<option value='".$v['id']."'>".$v['brand_name']." (".$v['stock_count']." left)</option>";
                                }
                                ?>
                            </select>

                            <label>Weight (kg) & Start Date</label>
                            <div style="display: flex; gap: 10px;">
                                <input type="number" step="0.01" name="weight" id="weightInput" oninput="calculateDosage()" placeholder="Weight" required>
                                <input type="date" name="day_0" id="day0input" onchange="calculateDates()" required>
                            </div>

                            <div id="dosageGuide" style="display: none; background: #0f172a; color: white; padding: 15px; border-radius: 15px; margin-top: -10px;">
                                <small style="opacity: 0.7; text-transform: uppercase; font-weight: 800; font-size: 9px;">Calculated RIG Dose</small>
                                <div id="dosageResult" style="font-size: 20px; font-weight: 900; color: #ff4d4d;">0 ml</div>
                            </div>
                        </div>
                    </div>

                    <label style="margin-top: 20px;">Auto-Generated Schedule Preview</label>
                    <div class="schedule-preview">
                        <div><small>Day 3</small><input type="text" id="day3" name="day_3" readonly style="margin: 0; padding: 8px; font-size: 12px; background: white;"></div>
                        <div><small>Day 7</small><input type="text" id="day7" name="day_7" readonly style="margin: 0; padding: 8px; font-size: 12px; background: white;"></div>
                        <div><small>Day 28</small><input type="text" id="day28" name="day_28" readonly style="margin: 0; padding: 8px; font-size: 12px; background: white;"></div>
                    </div>

                    <button type="submit" name="save_tracking" class="btn-save-proceed">
                        <i class="fa-solid fa-circle-check"></i> SAVE & PROCEED TO TRACKING
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
    function filterTable() {
        let input = document.getElementById("liveSearch").value.toUpperCase();
        let tr = document.getElementById("trackTable").getElementsByTagName("tr");
        for (let i = 1; i < tr.length; i++) {
            tr[i].style.display = tr[i].innerText.toUpperCase().indexOf(input) > -1 ? "" : "none";
        }
    }

    function calculateDosage() {
        let w = document.getElementById('weightInput').value;
        let c = document.getElementById('catInput').value;
        let g = document.getElementById('dosageGuide');
        let r = document.getElementById('dosageResult');
        if(c === "Category III" && w > 0) {
            g.style.display = "block";
            r.innerHTML = ((w * 40) / 200).toFixed(2) + " ml (ERIG)";
        } else { g.style.display = "none"; }
    }

    function calculateDates() {
        let d0_val = document.getElementById('day0input').value;
        if(d0_val) {
            let d0 = new Date(d0_val);
            
            let d3 = new Date(d0); d3.setDate(d0.getDate() + 3);
            let d7 = new Date(d0); d7.setDate(d0.getDate() + 7);
            let d28 = new Date(d0); d28.setDate(d0.getDate() + 28);
            
            document.getElementById('day3').value = d3.toISOString().split('T')[0];
            document.getElementById('day7').value = d7.toISOString().split('T')[0];
            document.getElementById('day28').value = d28.toISOString().split('T')[0];
        }
    }

    window.onclick = function(e) { if (e.target == document.getElementById('trackModal')) document.getElementById('trackModal').style.display = "none"; }
    </script>
</body>
</html>