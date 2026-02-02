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
    <title>Master History & Archive | ABC System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; margin: 0; }
        .main-content { margin-left: 280px; padding: 40px; }
        
        .archive-header {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: white; padding: 45px; border-radius: 35px; margin-bottom: 30px;
            display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 15px 35px rgba(15, 23, 42, 0.2);
        }

        .search-wrapper { position: relative; width: 400px; margin-bottom: 30px; }
        .search-wrapper i { position: absolute; left: 20px; top: 18px; color: #94a3b8; }
        .search-input {
            width: 100%; padding: 15px 15px 15px 55px; border-radius: 20px;
            border: 2px solid #e2e8f0; outline: none; font-size: 14px; transition: 0.3s;
        }
        .search-input:focus { border-color: #0f172a; }

        .history-card {
            background: white; border-radius: 35px; padding: 35px;
            border: 1px solid #f1f5f9; box-shadow: 0 10px 40px rgba(0,0,0,0.03);
        }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; color: #94a3b8; font-size: 11px; text-transform: uppercase; padding: 18px; border-bottom: 2px solid #f8fafc; }
        td { padding: 20px 18px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }

        .badge { padding: 5px 12px; border-radius: 8px; font-size: 10px; font-weight: 800; text-transform: uppercase; display: inline-flex; align-items: center; gap: 5px; }
        .badge-completed { background: #dcfce7; color: #16a34a; }
        .badge-archived { background: #fef2f2; color: #dc143c; } /* Red for Archived Patients */
        .badge-billing-archived { background: #f1f5f9; color: #64748b; }

        .btn-tool {
            padding: 10px 15px; border-radius: 12px; text-decoration: none; 
            font-size: 11px; transition: 0.3s; display: inline-flex; align-items: center; gap: 8px; border: none; cursor: pointer;
        }
        .btn-print { background: #dc143c; color: white; font-weight: 700; }
        .btn-restore { background: #f0fdf4; color: #16a34a; font-weight: 700; border: 1px solid #bbf7d0; }
        .btn-tool:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="archive-header">
            <div>
                <h1 style="font-size: 38px; font-weight: 800; margin: 0; letter-spacing: -1px;">History & Archives</h1>
                <p style="opacity: 0.8; margin: 5px 0 0 0;">View all medical records, including archived patients and completed cases.</p>
            </div>
            <i class="fa-solid fa-clock-rotate-left" style="font-size: 55px; opacity: 0.2;"></i>
        </div>

        <div class="search-wrapper">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="archiveSearch" class="search-input" onkeyup="filterHistory()" placeholder="Search patient name or status...">
        </div>

        <div class="history-card">
            <table id="historyTable">
                <thead>
                    <tr>
                        <th>Case ID</th>
                        <th>Patient Name</th>
                        <th>Status Type</th>
                        <th>Animal / Bite Site</th>
                        <th style="text-align: right;">Management</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    /**
                     * Pinagsamang Query: 
                     * Ipinapakita lahat ng patients, at kung may tracking sila, lalabas din.
                     * Kasama ang mga patients na status = 1 (Archived)
                     */
                    $sql = "SELECT p.id as p_id, p.patient_name, p.status as p_status, 
                                   t.id as t_id, t.status as t_status, t.animal_type, t.bite_site,
                                   pay.is_deleted as pay_archived
                            FROM patients p
                            LEFT JOIN tracking t ON p.id = t.patient_id
                            LEFT JOIN payments pay ON t.id = pay.track_id
                            ORDER BY p.id DESC";
                    
                    $res = mysqli_query($conn, $sql);
                    if(mysqli_num_rows($res) > 0) {
                        while($row = mysqli_fetch_assoc($res)) {
                            $isPatientArchived = ($row['p_status'] == 1);
                            $isCaseCompleted = ($row['t_status'] == 'Completed');
                            $isBillArchived = ($row['pay_archived'] == 1);
                            
                            echo "<tr>
                                    <td><b style='color: #64748b;'>#P-".$row['p_id']."</b></td>
                                    <td>
                                        <div style='font-weight: 700; color: #0f172a;'>".$row['patient_name']."</div>
                                        <div style='font-size: 11px; color: #94a3b8;'>Record Reference</div>
                                    </td>
                                    <td>";
                                        if($isPatientArchived) echo "<span class='badge badge-archived'><i class='fa-solid fa-user-slash'></i> Patient Archived</span> ";
                                        if($isCaseCompleted) echo "<span class='badge badge-completed'><i class='fa-solid fa-check-circle'></i> Medical Done</span> ";
                                        if($isBillArchived) echo "<span class='badge badge-billing-archived'><i class='fa-solid fa-box-archive'></i> Bill Archived</span>";
                                        if(!$isPatientArchived && !$isCaseCompleted && !$isBillArchived) echo "<span style='color:#94a3b8; font-size:12px;'>Active / Ongoing</span>";
                            echo "  </td>
                                    <td>
                                        <div style='font-weight: 600; color: #475569;'>".($row['animal_type'] ? $row['animal_type'] : '---')."</div>
                                        <div style='font-size: 11px; color: #94a3b8;'>".($row['bite_site'] ? $row['bite_site'] : 'No record')."</div>
                                    </td>
                                    <td style='text-align: right;'>
                                        <div style='display: flex; gap: 8px; justify-content: flex-end;'>";
                                        
                                        // Print Cert if medical is done
                                        if($isCaseCompleted) {
                                            echo "<button onclick=\"printPopup('print_cert.php?id=".$row['t_id']."')\" class='btn-tool btn-print' title='Print Certificate'>
                                                    <i class='fa-solid fa-file-medical'></i> CERT
                                                  </button>";
                                        }

                                        // Restore Patient if Archived
                                        if($isPatientArchived) {
                                            echo "<button onclick=\"confirmRestorePatient(".$row['p_id'].")\" class='btn-tool btn-restore' title='Restore Patient to List'>
                                                    <i class='fa-solid fa-user-plus'></i> RESTORE
                                                  </button>";
                                        }
                            echo "      </div>
                                    </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align: center; padding: 100px; color: #94a3b8;'>No history found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
    function printPopup(url) {
        var width = 900; var height = 700;
        var left = (screen.width - width) / 2; var top = (screen.height - height) / 2;
        var printWin = window.open(url, 'PrintWindow', 'width=' + width + ',height=' + height + ',top=' + top + ',left=' + left + ',scrollbars=yes');
        printWin.focus();
    }

    // Restore logic for Patient
    function confirmRestorePatient(id) {
        Swal.fire({
            title: 'Restore Patient?',
            text: "This will bring the patient back to your Active Patient Records list.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#16a34a',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, restore record!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                // Gagawin mo dapat itong file na ito: restore_patient.php
                window.location.href = 'restore_patient.php?id=' + id;
            }
        })
    }

    function filterHistory() {
        let input = document.getElementById("archiveSearch").value.toUpperCase();
        let tr = document.getElementById("historyTable").getElementsByTagName("tr");
        for (let i = 1; i < tr.length; i++) {
            tr[i].style.display = tr[i].innerText.toUpperCase().indexOf(input) > -1 ? "" : "none";
        }
    }

    // Success Alerts
    const urlParams = new URLSearchParams(window.location.search);
    if(urlParams.get('restored') === 'success') {
        Swal.fire({ title: 'Restored!', text: 'Record is now back in the active list.', icon: 'success', timer: 2000, showConfirmButton: false });
    }
    </script>
</body>
</html>