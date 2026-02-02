<?php
session_start();
include 'dbconn.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patients | ABC System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; margin: 0; }
        .main-content { margin-left: 280px; padding: 40px; }
        
        .search-box { position: relative; width: 350px; margin-bottom: 25px; }
        .search-box i { position: absolute; left: 18px; top: 18px; color: #94a3b8; }
        .search-input { width: 100%; padding: 15px 15px 15px 50px; border-radius: 20px; border: 1px solid #e2e8f0; outline: none; transition: 0.3s; }

        .patient-card { background: white; border-radius: 30px; padding: 30px; border: 1px solid #f1f5f9; box-shadow: 0 10px 40px rgba(0,0,0,0.03); }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { color: #94a3b8; font-size: 11px; text-transform: uppercase; padding: 15px; border-bottom: 2px solid #fff5f5; }
        td { padding: 20px 15px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }

        .btn-action { padding: 8px 16px; border-radius: 12px; text-decoration: none; transition: 0.3s; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; border: none; cursor: pointer; }
        .btn-edit { color: #3b82f6; background: #eff6ff; }
        .btn-delete { color: #dc143c; background: #fef2f2; }
        
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.8); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(8px); }
        .modal-content { background: white; width: 500px; padding: 40px; border-radius: 35px; border-top: 12px solid #dc143c; }
        
        /* Status Badge Style */
        .status-badge { padding: 4px 10px; border-radius: 8px; font-size: 10px; font-weight: 800; display: inline-block; margin-top: 5px; }
        .status-completed { background: #dcfce7; color: #16a34a; }
        .status-ongoing { background: #fef2f2; color: #dc143c; }
        
        .btn-main { background: #dc143c; color: white; border: none; padding: 15px 30px; border-radius: 15px; font-weight: 800; cursor: pointer; }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <div>
                <h1 style="font-weight: 800; color: #0f172a; margin: 0; font-size: 32px; letter-spacing: -1px;">Patient Records</h1>
                <p style="color: #64748b; margin-top: 5px;">Manage clinic patients and active records.</p>
            </div>
            <button onclick="document.getElementById('patientModal').style.display='flex'" class="btn-main">
                <i class="fa-solid fa-plus-circle"></i> ADD NEW PATIENT
            </button>
        </div>

        <div class="search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="pSearch" class="search-input" onkeyup="filterPatients()" placeholder="Search by name, contact or address...">
        </div>

        <div class="patient-card">
            <table id="pTable">
                <thead>
                    <tr>
                        <th>Patient Name & Status</th>
                        <th>Details</th>
                        <th>Contact</th>
                        <th>Address</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // SQL JOIN: Kinukuha ang status mula sa tracking table
                    $sql = "SELECT p.*, t.status AS track_status 
                            FROM patients p 
                            LEFT JOIN tracking t ON p.id = t.patient_id 
                            WHERE p.status = 0 
                            ORDER BY p.id DESC";
                    
                    $res = mysqli_query($conn, $sql);
                    if(mysqli_num_rows($res) > 0) {
                        while($row = mysqli_fetch_assoc($res)) {
                            // Logic para sa status badge
                            $isDone = ($row['track_status'] == 'Completed');
                            $badgeClass = $isDone ? 'status-completed' : 'status-ongoing';
                            $statusText = $row['track_status'] ? strtoupper($row['track_status']) : 'PENDING';
                            ?>
                            <tr>
                                <td>
                                    <div style="font-weight: 700; color: #0f172a;"><?php echo $row['patient_name']; ?></div>
                                    <span class="status-badge <?php echo $badgeClass; ?>">
                                        <i class="fa-solid <?php echo $isDone ? 'fa-check-circle' : 'fa-clock'; ?>"></i> 
                                        <?php echo $statusText; ?>
                                    </span>
                                </td>
                                <td style="font-size: 13px;"><?php echo $row['age']; ?> yrs / <span style="color:#64748b;"><?php echo $row['gender']; ?></span></td>
                                <td><?php echo $row['contact_number']; ?></td>
                                <td style="color: #64748b; font-size: 12px;"><?php echo $row['address']; ?></td>
                                <td style="text-align: right;">
                                    <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                        <a href="edit_patient.php?id=<?php echo $row['id']; ?>" class="btn-action btn-edit">
                                            <i class="fa-solid fa-pen"></i> EDIT
                                        </a>
                                        <button type="button" class="btn-action btn-delete" onclick="confirmArchive(<?php echo $row['id']; ?>)">
                                            <i class="fa-solid fa-box-archive"></i> DELETE
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center; padding: 40px; color: #94a3b8;'>No active records found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="patientModal" class="modal">
        <div class="modal-content" style="padding: 40px; border-radius: 35px;">
            <h2 style="margin-top:0; font-weight:800; color: #0f172a;">Register Patient</h2>
            <form action="process_patient.php" method="POST">
                <input type="hidden" name="apt_id" value="<?php echo isset($_GET['apt_id']) ? htmlspecialchars($_GET['apt_id']) : ''; ?>">
                <label style="font-size:10px; font-weight:800; color:#dc143c;">FULL NAME</label>
                <input type="text" name="patient_name" value="<?php echo isset($_GET['name']) ? htmlspecialchars($_GET['name']) : ''; ?>" placeholder="Enter Full Name" required>
                
                <div style="display: flex; gap: 10px;">
                    <div style="flex: 1;">
                        <label style="font-size:10px; font-weight:800;">AGE</label>
                        <input type="number" name="age" required>
                    </div>
                    <div style="flex: 1;">
                        <label style="font-size:10px; font-weight:800;">GENDER</label>
                        <select name="gender">
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                </div>

                <label style="font-size:10px; font-weight:800;">CONTACT</label>
                <input type="text" name="contact_number" value="<?php echo isset($_GET['contact']) ? htmlspecialchars($_GET['contact']) : ''; ?>" required>

                <label style="font-size:10px; font-weight:800;">ADDRESS</label>
                <textarea name="address" rows="3" required style="width:100%; border: 2px solid #f1f5f9; border-radius:12px;"></textarea>

                <div style="display: flex; gap: 10px; margin-top: 15px;">
                    <button type="submit" class="btn-main" style="flex: 2;">SAVE RECORD</button>
                    <button type="button" onclick="closeModal()" style="flex: 1; background:#f1f5f9; border:none; border-radius:15px; font-weight:700; cursor:pointer;">CANCEL</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    function confirmArchive(id) {
        Swal.fire({
            title: 'Archive Record?',
            text: "Sigurado ka ba? Malilipat ito sa History list.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc143c',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Yes, archive it!',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'archive_patient.php?id=' + id;
            }
        })
    }

    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('msg') === 'archived') {
        Swal.fire({ icon: 'success', title: 'Archived!', text: 'Patient moved to history.', timer: 2000, showConfirmButton: false });
    }

    function filterPatients() {
        let input = document.getElementById("pSearch").value.toUpperCase();
        let tr = document.getElementById("pTable").getElementsByTagName("tr");
        for (let i = 1; i < tr.length; i++) {
            tr[i].style.display = tr[i].innerText.toUpperCase().indexOf(input) > -1 ? "" : "none";
        }
    }

    function closeModal() {
        document.getElementById('patientModal').style.display = 'none';
        window.history.replaceState({}, document.title, "patients.php");
    }
    </script>
</body>
</html>