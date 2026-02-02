<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'dbconn.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php"); 
    exit();
}

// SQL Query to fetch active billing records
$query = "SELECT 
            t.id AS track_id, 
            p.patient_name, 
            i.brand_name, 
            i.price, 
            t.day_0 AS date_administered,
            IFNULL(pay.status, 'Pending') AS pay_status
          FROM tracking t 
          LEFT JOIN patients p ON t.patient_id = p.id 
          LEFT JOIN inventory i ON t.vaccine_id = i.id 
          LEFT JOIN payments pay ON t.id = pay.track_id
          WHERE (pay.is_deleted = 0 OR pay.is_deleted IS NULL)
          ORDER BY t.day_0 DESC";

$result = mysqli_query($conn, $query);

// Calculate Total Revenue
$rev_query = "SELECT SUM(amount_paid) as total FROM payments WHERE status = 'Paid'";
$rev_res = mysqli_query($conn, $rev_query);
$rev_row = mysqli_fetch_assoc($rev_res);
$total_revenue = $rev_row['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Billing & Revenue | ABC System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', 'Segoe UI', sans-serif; }
        body { display: flex; background-color: #f8fafc; min-height: 100vh; }
        .main-content { margin-left: 280px; width: calc(100% - 280px); padding: 40px; flex-grow: 1; }
        
        .billing-header-card {
            background: linear-gradient(135deg, #ffffff 0%, #f1f5f9 100%); 
            padding: 30px; border-radius: 25px; display: flex; justify-content: space-between; 
            align-items: center; margin-bottom: 30px; box-shadow: 0 10px 25px rgba(0,0,0,0.03);
            border: 1px solid white;
        }
        .revenue-box { background: white; padding: 20px 30px; border-radius: 20px; border: 1px solid #e2e8f0; text-align: right; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
        
        .table-wrapper { background: white; border-radius: 25px; padding: 30px; box-shadow: 0 10px 40px rgba(0,0,0,0.03); border: 1px solid #f1f5f9; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; color: #94a3b8; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; border-bottom: 2px solid #f8fafc; }
        td { padding: 20px 15px; border-bottom: 1px solid #f8fafc; color: #1e293b; font-size: 14px; }
        
        .status-badge { padding: 6px 14px; border-radius: 12px; font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; }
        .status-paid { background: #dcfce7; color: #15803d; }
        .status-pending { background: #fff7ed; color: #c2410c; }
        
        .btn-action { text-decoration: none; padding: 10px 15px; border-radius: 10px; font-size: 11px; font-weight: 800; display: inline-flex; align-items: center; gap: 8px; transition: 0.3s; border: none; cursor: pointer; }
        .btn-pay { background: #0f172a; color: white !important; }
        .btn-print { background: #dc143c; color: white !important; }
        .btn-archive { background: #f1f5f9; color: #94a3b8 !important; border: 1px solid #e2e8f0; }
        .btn-archive:hover { background: #fee2e2; color: #dc143c !important; border-color: #fecaca; }
        .btn-action:hover { transform: translateY(-2px); }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="billing-header-card">
            <div>
                <h1 style="color: #0f172a; font-size: 32px; font-weight: 900; letter-spacing: -1px;">Financial Overview</h1>
                <p style="color: #64748b; font-weight: 500;">Real-time payment tracking and record management.</p>
            </div>
            <div class="revenue-box">
                <span style="font-size: 10px; font-weight: 800; color: #dc143c; text-transform: uppercase; letter-spacing: 1.5px;">Total Collections</span>
                <div style="font-size: 28px; font-weight: 900; color: #0f172a; margin-top: 5px;">
                    ₱ <?php echo number_format($total_revenue, 2); ?>
                </div>
            </div>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Patient Details</th>
                        <th>Vaccine Brand</th>
                        <th>Status</th>
                        <th>Amount</th>
                        <th style="text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): 
                            $status = $row['pay_status'];
                            $statusClass = ($status == 'Paid') ? 'status-paid' : 'status-pending';
                            $date = (!empty($row['date_administered'])) ? date('M d, Y', strtotime($row['date_administered'])) : 'N/A';
                        ?>
                        <tr>
                            <td style="color: #64748b; font-weight: 600;"><?php echo $date; ?></td>
                            <td>
                                <div style="font-weight: 800; color: #0f172a;"><?php echo htmlspecialchars($row['patient_name'] ?? 'Unknown'); ?></div>
                                <div style="font-size: 11px; color: #94a3b8;">Case ID #<?php echo $row['track_id']; ?></div>
                            </td>
                            <td>
                                <div style="font-weight: 600;"><?php echo htmlspecialchars($row['brand_name'] ?? 'Not Assigned'); ?></div>
                            </td>
                            <td><span class="status-badge <?php echo $statusClass; ?>"><?php echo $status; ?></span></td>
                            <td style="font-weight: 900; color: #0f172a;">₱ <?php echo number_format($row['price'] ?? 0, 2); ?></td>
                            <td style="text-align: center; display: flex; justify-content: center; gap: 8px;">
                                <?php if($status == 'Paid'): ?>
                                    <a href="print_receipt.php?id=<?php echo $row['track_id']; ?>" class="btn-action btn-print" title="Print Receipt">
                                        <i class="fa-solid fa-print"></i>
                                    </a>
                                <?php else: ?>
                                    <button onclick="confirmPayment(<?php echo $row['track_id']; ?>, <?php echo $row['price']; ?>)" class="btn-action btn-pay">
                                        SETTLE
                                    </button>
                                <?php endif; ?>

                                <button onclick="confirmArchive(<?php echo $row['track_id']; ?>)" class="btn-action btn-archive" title="Archive Record">
                                    <i class="fa-solid fa-box-archive"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align:center; padding: 100px;">
                                <div style="opacity: 0.2; margin-bottom: 20px;"><i class="fa-solid fa-file-invoice-dollar" style="font-size: 60px;"></i></div>
                                <div style="color: #94a3b8; font-weight: 600;">No billing records found.</div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
    // SweetAlert for Archiving
    function confirmArchive(id) {
        Swal.fire({
            title: 'Archive Record?',
            text: "This will be hidden from the billing list but kept in the Master History.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc143c',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, archive it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'archive_billing.php?id=' + id;
            }
        })
    }

    // SweetAlert for Settle Payment
    function confirmPayment(id, amount) {
        Swal.fire({
            title: 'Confirm Payment',
            text: "Mark Case #" + id + " as PAID for ₱" + amount.toLocaleString() + "?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#0f172a',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Confirm Settle',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'process_payment.php?id=' + id + '&amt=' + amount;
            }
        })
    }

    // Handle Success Notifications from URL
    const urlParams = new URLSearchParams(window.location.search);
    if(urlParams.get('msg') === 'archived') {
        Swal.fire({ title: 'Archived!', text: 'Record moved to history.', icon: 'success', timer: 2000, showConfirmButton: false });
    }
    if(urlParams.get('payment') === 'success') {
        Swal.fire({ title: 'Payment Successful!', text: 'The transaction has been recorded.', icon: 'success', timer: 2000, showConfirmButton: false });
    }
    </script>
</body>
</html>