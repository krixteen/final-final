<?php 
include 'dbconn.php';

// 1. Check kung may ID na galing sa URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("<div style='text-align:center; padding:50px; font-family:sans-serif;'>
            <h2 style='color:red;'>Error: No Patient ID provided.</h2>
            <p>Bumalik sa Patients list at i-click uli ang Print Cert.</p>
         </div>");
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

// 2. Kunin ang data ng Pasyente
$p_query = "SELECT * FROM patients WHERE id = '$id'";
$p_res = mysqli_query($conn, $p_query);
$patient = mysqli_fetch_assoc($p_res);

if (!$patient) {
    die("<h2 style='text-align:center; margin-top:50px;'>Error: Patient record not found.</h2>");
}

// 3. Kunin ang Vaccination Data (Tracking) - Nilagyan ng error handle para iwas Fatal Error
$t_query = "SELECT * FROM tracking WHERE patient_id = '$id' LIMIT 1";
$t_res = mysqli_query($conn, $t_query);
$tracking = ($t_res && mysqli_num_rows($t_res) > 0) ? mysqli_fetch_assoc($t_res) : null;

// Function para sa malinis na date
function formatDate($date) {
    if (empty($date) || $date == "0000-00-00") return "---";
    return date('F d, Y', strtotime($date));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MedCert - <?php echo $patient['patient_name']; ?></title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f2f5; padding: 30px; }
        .cert-container { 
            width: 750px; 
            background: white; 
            padding: 60px; 
            margin: auto; 
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            border-top: 15px solid #dc143c;
        }
        .header { display: flex; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 20px; margin-bottom: 30px; }
        .logo { width: 100px; height: 100px; object-fit: contain; margin-right: 20px; }
        .header-text { flex: 1; text-align: center; margin-right: 100px; /* balance the logo space */ }
        .content { line-height: 1.8; color: #333; }
        .dose-table { width: 100%; border-collapse: collapse; margin: 25px 0; }
        .dose-table th, .dose-table td { border: 1px solid #dee2e6; padding: 12px; text-align: left; }
        .dose-table th { background-color: #f8f9fa; font-size: 13px; text-transform: uppercase; color: #666; }
        .signature-grid { display: flex; justify-content: space-between; margin-top: 60px; }
        .sig-box { text-align: center; width: 250px; }
        .no-print-zone { text-align: center; margin-top: 30px; }
        @media print { 
            .no-print-zone { display: none; } 
            body { background: white; padding: 0; }
            .cert-container { box-shadow: none; width: 100%; border-top: none; }
        }
    </style>
</head>
<body>

    <div class="cert-container">
        <div class="header">
            <img src="logo.png" class="logo" alt="ABC Logo" onerror="this.style.display='none'">
            <div class="header-text">
                <h1 style="margin:0; color:#dc143c; font-size: 28px;">ABC STO. TOMAS</h1>
                <p style="margin:0; font-weight: bold; font-size: 18px;">ANIMAL BITE CENTER</p>
                <p style="margin:0; font-size: 13px; color: #666;">Sto. Tomas City, Batangas | Contact: (043) 123-4567</p>
            </div>
        </div>

        <h2 style="text-align: center; text-decoration: underline; margin-bottom: 40px;">MEDICAL CERTIFICATION</h2>

        <div class="content">
            <p>To whom it may concern,</p>
            <p>This is to certify that <strong><?php echo strtoupper($patient['patient_name']); ?></strong>, 
               <?php echo $patient['age']; ?> years old, residing at <strong><?php echo $patient['address']; ?></strong>, 
               has completed the prescribed course of <strong>Post-Exposure Prophylaxis (PEP)</strong> for Rabies.</p>

            <div style="background: #fffafa; padding: 15px; border-radius: 8px; border: 1px solid #fecaca; margin: 20px 0;">
                <strong>EXPOSURE DETAILS:</strong><br>
                Animal Type: <?php echo $tracking['animal_type'] ?? '---'; ?><br>
                Bite Site: <?php echo $tracking['bite_site'] ?? '---'; ?><br>
                Category: <?php echo $tracking['category'] ?? '---'; ?>
            </div>

            <p>The patient was administered with <strong><?php echo $tracking['vaccine_name'] ?? 'Rabies Vaccine'; ?></strong> on the following dates:</p>

            <table class="dose-table">
                <thead>
                    <tr>
                        <th>DOSE TYPE</th>
                        <th>DATE ADMINISTERED</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>Day 0</td><td><?php echo formatDate($tracking['day0'] ?? ''); ?></td><td>✓ Completed</td></tr>
                    <tr><td>Day 3</td><td><?php echo formatDate($tracking['day3'] ?? ''); ?></td><td>✓ Completed</td></tr>
                    <tr><td>Day 7</td><td><?php echo formatDate($tracking['day7'] ?? ''); ?></td><td>✓ Completed</td></tr>
                    <tr><td>Day 28</td><td><?php echo formatDate($tracking['day28'] ?? ''); ?></td><td>✓ Completed</td></tr>
                </tbody>
            </table>

            <p>Based on medical records, the patient has shown no adverse reactions and is considered to have completed the full vaccination protocol as of <strong><?php echo formatDate($tracking['day28'] ?? ''); ?></strong>.</p>
        </div>

        <div class="signature-grid">
            <div class="sig-box">
                <p style="margin-bottom: 0;">__________________________</p>
                <strong>Attending Nurse / Staff</strong><br>
                <small>License No: ___________</small>
            </div>
            <div class="sig-box">
                <p style="margin-bottom: 0;">__________________________</p>
                <strong>Medical Officer</strong><br>
                <small>License No: ___________</small>
            </div>
        </div>
    </div>

    <div class="no-print-zone">
        <button onclick="window.print()" style="background: #dc143c; color: white; border: none; padding: 15px 30px; border-radius: 10px; font-weight: bold; cursor: pointer; font-size: 16px;">
            <i class="fa-solid fa-print"></i> PRINT MEDICAL CERTIFICATE
        </button>
        <p style="font-size: 12px; color: #666; margin-top: 10px;">Shortcut: Ctrl + P to print</p>
    </div>

</body>
</html>