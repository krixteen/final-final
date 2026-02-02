<?php
session_start();
include 'dbconn.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Patient | ABC System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; margin: 0; display: flex; }
        .main-content { margin-left: 280px; padding: 40px; width: 100%; }
        .form-container { background: white; padding: 40px; border-radius: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); max-width: 800px; }
        .form-header { margin-bottom: 30px; border-bottom: 2px solid #f1f5f9; padding-bottom: 20px; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .input-group { margin-bottom: 20px; }
        label { display: block; font-weight: 700; font-size: 13px; margin-bottom: 8px; color: #64748b; }
        input, select, textarea { width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 12px; font-size: 15px; box-sizing: border-box; }
        .bite-section { background: #fff5f5; padding: 25px; border-radius: 20px; border: 1px solid #fecaca; margin-top: 20px; }
        .btn-save { background: #dc143c; color: white; border: none; padding: 15px 30px; border-radius: 15px; font-weight: 800; cursor: pointer; width: 100%; margin-top: 20px; transition: 0.3s; }
        .btn-save:hover { background: #8b0000; transform: translateY(-2px); }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="form-container">
            <div class="form-header">
                <h1 style="margin:0; color:#0f172a; letter-spacing:-1px;">Register New Patient</h1>
                <p style="color:#64748b; margin:5px 0 0 0;">Create record and auto-calculate vaccine schedule.</p>
            </div>

            <form action="save_patient_full.php" method="POST">
                <div class="grid-2">
                    <div class="input-group">
                        <label>FULL NAME</label>
                        <input type="text" name="patient_name" placeholder="Juan Dela Cruz" required>
                    </div>
                    <div class="input-group">
                        <label>AGE</label>
                        <input type="number" name="age" placeholder="Ex. 25" required>
                    </div>
                </div>

                <div class="input-group">
                    <label>COMPLETE ADDRESS</label>
                    <textarea name="address" rows="2" placeholder="Street, Brgy, City" required></textarea>
                </div>

                <div class="bite-section">
                    <h3 style="margin-top:0; color:#dc143c; font-size:16px;"><i class="fa-solid fa-hand-dots"></i> BITE INCIDENT DETAILS</h3>
                    <div class="grid-2">
                        <div class="input-group">
                            <label>DATE OF BITE</label>
                            <input type="date" name="bite_date" required>
                        </div>
                        <div class="input-group">
                            <label>EXPOSURE CATEGORY</label>
                            <select name="category">
                                <option value="Category 2">Category 2 (Minor/Scratches)</option>
                                <option value="Category 3">Category 3 (Deep/Bleeding)</option>
                            </select>
                        </div>
                    </div>
                    <div class="input-group">
                        <label>BODY PART BITTEN / LOCATION</label>
                        <input type="text" name="body_part" placeholder="e.g., Right Calf, Left Index Finger" required>
                    </div>
                </div>

                <button type="submit" class="btn-save">REGISTER & START TRACKING</button>
            </form>
        </div>
    </div>
</body>
</html>