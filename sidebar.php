<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include_once 'dbconn.php'; 

$user_name = isset($_SESSION['full_name']) ? $_SESSION['full_name'] : (isset($_SESSION['username']) ? $_SESSION['username'] : 'User');
$user_role = isset($_SESSION['role']) ? $_SESSION['role'] : 'Staff';

$has_alerts = false;
$check_alerts = mysqli_query($conn, "SELECT id FROM inventory WHERE stock_count <= min_stock_level OR expiration_date <= DATE_ADD(CURDATE(), INTERVAL 30 DAY) LIMIT 1");
if ($check_alerts && mysqli_num_rows($check_alerts) > 0) { $has_alerts = true; }
?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<style>
    #mySidebar, #mySidebar * { box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
    .sidebar-link:hover { background: rgba(255,255,255,0.05) !important; color: white !important; }
    
    /* Scrollbar Style */
    #mySidebar::-webkit-scrollbar { width: 4px; }
    #mySidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
    
    /* ICON FIX: Pinupuwersa nating lumabas ang font-family ng icons */
    .sidebar-link i, .fa-solid {
        font-family: "Font Awesome 6 Free" !important;
        font-weight: 900 !important;
        width: 20px;
        text-align: center;
        display: inline-block;
        font-size: 16px;
        font-style: normal;
    }
</style>

<div id="mySidebar" style="width: 280px; min-width: 280px; max-width: 280px; background: #0f172a; height: 100vh; position: fixed; left: 0; top: 0; display: flex; flex-direction: column; z-index: 9999; color: white;">
    
    <div style="display: flex; align-items: center; gap: 15px; padding: 25px; border-bottom: 1px solid rgba(255,255,255,0.05);">
        <div style="background: white; padding: 5px; border-radius: 10px; flex-shrink: 0;">
            <img src="logo.png" style="width: 35px; height: 35px; object-fit: contain;">
        </div>
        <div style="overflow: hidden;">
            <h2 style="font-size: 14px; font-weight: 800; margin: 0; line-height: 1.2; white-space: nowrap;">ANIMAL BITE CENTER</h2>
            <span style="color: #dc143c; font-size: 9px; font-weight: 800;">STO. TOMAS</span>
        </div>
    </div>

    <div style="padding: 20px;">
        <div style="display: flex; align-items: center; gap: 10px; background: rgba(255,255,255,0.03); padding: 12px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.05);">
            <div style="width: 30px; height: 30px; background: #dc143c; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <i class="fa-solid fa-user" style="font-size: 12px; color: white;"></i>
            </div>
            <div style="overflow: hidden;">
                <strong style="display: block; font-size: 11px; white-space: nowrap; text-overflow: ellipsis; overflow: hidden;"><?php echo htmlspecialchars($user_name); ?></strong>
                <span style="display: block; font-size: 9px; color: #94a3b8; text-transform: uppercase; font-weight: bold;"><?php echo htmlspecialchars($user_role); ?></span>
            </div>
        </div>
    </div>

    <div style="flex-grow: 1; padding: 0 15px; display: flex; flex-direction: column; gap: 4px; overflow-y: auto;">
        <?php 
            $current = basename($_SERVER['PHP_SELF']); 
            $menuItems = [
                ['dashboard.php', 'fa-solid fa-border-all', 'Dashboard', 'Both'],
                ['patients.php', 'fa-solid fa-user-group', 'Patients', 'Both'],
                ['appointments.php', 'fa-solid fa-calendar-check', 'Appointments', 'Both'],
                ['tracking.php', 'fa-solid fa-syringe', 'Vaccine Tracking', 'Both'],
                ['billing_list.php', 'fa-solid fa-file-invoice-dollar', 'Billing/Receipts', 'Both'],
                ['inventory.php', 'fa-solid fa-boxes-stacked', 'Inventory', 'Both'],
                ['history.php', 'fa-solid fa-clock-rotate-left', 'Medical History', 'Both'],
                ['reports.php', 'fa-solid fa-file-lines', 'Reports', 'Admin'], 
                ['user_management.php', 'fa-solid fa-user-gear', 'User Management', 'Admin'] 
            ];

            foreach ($menuItems as $item) {
                if ($item[3] == 'Admin' && strtolower($user_role) != 'admin') continue;
                $isActive = ($current == $item[0]);
                $itemStyle = $isActive ? 'background: #dc143c; color: white; box-shadow: 0 5px 15px rgba(220,20,60,0.2);' : 'color: #94a3b8;';
                $inventoryAlert = ($item[0] == 'inventory.php' && $has_alerts) ? '<i class="fa-solid fa-circle" style="color: #f59e0b; font-size: 8px; margin-left: auto;"></i>' : '';

                echo "<a href='{$item[0]}' class='sidebar-link' style='text-decoration: none; {$itemStyle} padding: 12px 15px; border-radius: 12px; display: flex; align-items: center; gap: 12px; font-size: 13px; font-weight: 600; transition: 0.2s;'>
                        <i class='{$item[1]}'></i>
                        <span style='white-space: nowrap;'>{$item[2]}</span>
                        $inventoryAlert
                      </a>";
            }
        ?>
    </div>

    <div style="padding: 15px; border-top: 1px solid rgba(255,255,255,0.05);">
        <a href="logout.php" style="text-decoration: none; color: #94a3b8; display: flex; align-items: center; gap: 12px; padding: 12px 15px; font-size: 13px; font-weight: 700; transition: 0.2s; border-radius: 12px;" onmouseover="this.style.background='rgba(220,20,60,0.1)'; this.style.color='#dc143c';" onmouseout="this.style.background='transparent'; this.style.color='#94a3b8';">
            <i class="fa-solid fa-power-off"></i>
            <span>Logout</span>
        </a>
    </div>
</div>