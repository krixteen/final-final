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
    <title>Vaccine Inventory | ABC System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; margin: 0; padding: 0; }
        .main-content { margin-left: 280px; padding: 40px; min-height: 100vh; position: relative; z-index: 1; }
        
        /* Modal - High Z-Index to stay on top */
        .modal { 
            display: none; 
            position: fixed; 
            z-index: 9999999; /* Higher than everything else */
            left: 0; top: 0; width: 100%; height: 100%; 
            background: rgba(0, 0, 0, 0.6); 
            backdrop-filter: blur(5px);
            align-items: center; justify-content: center; 
        }
        .modal-content { 
            background: white; 
            padding: 30px; 
            border-radius: 25px; 
            width: 100%; 
            max-width: 400px; 
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            position: relative;
        }

        input[type="number"], input[type="text"], input[type="date"] { 
            width: 100%; 
            padding: 14px; 
            margin: 10px 0 20px 0; 
            border: 2px solid #e2e8f0; 
            border-radius: 12px; 
            box-sizing: border-box; 
            font-size: 16px; /* Larger font so it's easy to click/type */
            outline: none;
            transition: border-color 0.2s;
        }
        input:focus { border-color: #dc143c; }
        
        label { font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; }

        .btn-save { background: #dc143c; color: white; border: none; padding: 16px; width: 100%; border-radius: 12px; font-weight: 700; cursor: pointer; font-size: 16px; }
        .btn-save:hover { background: #b91c1c; }
        
        .inv-table { width: 100%; border-collapse: collapse; }
        .inv-table td { padding: 20px 15px; border-bottom: 1px solid #f1f5f9; }
        .btn-edit { background: #f1f5f9; color: #475569; border: none; padding: 10px 20px; border-radius: 10px; cursor: pointer; font-weight: 700; }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div style="background: linear-gradient(135deg, #dc143c 0%, #8b0000 100%); color: white; padding: 45px; border-radius: 35px; margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center;">
            <h1 style="margin: 0; font-size: 34px;">Vaccine Inventory</h1>
            <button class="btn-edit" style="background:white; color:#dc143c; height:50px;" onclick="toggleModal('addModal', true)">+ ADD NEW</button>
        </div>

        <div style="background: white; border-radius: 30px; padding: 35px; box-shadow: 0 10px 40px rgba(0,0,0,0.03);">
            <table class="inv-table">
                <thead>
                    <tr style="text-align:left; color:#94a3b8; font-size:11px; text-transform:uppercase;">
                        <th>Brand Name</th>
                        <th>Current Stock</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = mysqli_query($conn, "SELECT id, brand_name, SUM(stock_count) as total_stock, price FROM inventory GROUP BY brand_name ORDER BY brand_name ASC");
                    while($row = mysqli_fetch_assoc($res)) {
                        echo "<tr>
                                <td style='font-weight:700;'>".$row['brand_name']."</td>
                                <td style='font-weight:800;'>".$row['total_stock']." Units</td>
                                <td>₱".number_format($row['price'], 2)."</td>
                                <td>
                                    <button class='btn-edit' onclick=\"openRestockModal('".$row['id']."', '".$row['brand_name']."')\">
                                        <i class='fa-solid fa-plus'></i> RESTOCK
                                    </button>
                                </td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="restockModal" class="modal">
        <div class="modal-content">
            <h2 style="margin-top:0; font-weight:800;">Restock Vaccine</h2>
            <form action="process_inventory.php" method="POST">
                <input type="hidden" name="action" value="restock">
                <input type="hidden" name="vaccine_id" id="restock_id">
                
                <label>Vaccine Brand</label>
                <input type="text" id="restock_name" readonly style="background:#f8fafc; color:#94a3b8; border-style:dashed;">
                
                <label>Quantity to Add</label>
                <input type="number" name="added_qty" id="added_qty" placeholder="0" required min="1">
                
                <button type="submit" class="btn-save">CONFIRM RESTOCK</button>
                <button type="button" onclick="toggleModal('restockModal', false)" style="width:100%; background:none; border:none; color:gray; cursor:pointer; margin-top:10px;">Cancel</button>
            </form>
        </div>
    </div>

    <div id="addModal" class="modal">
        <div class="modal-content">
            <h2 style="margin-top:0;">New Entry</h2>
            <form action="process_inventory.php" method="POST">
                <input type="hidden" name="action" value="add">
                <label>Brand Name</label>
                <input type="text" name="brand_name" required>
                <label>Initial Stock</label>
                <input type="number" name="stock_count" required>
                <label>Price</label>
                <input type="number" name="price" step="0.01" required>
                <label>Expiration</label>
                <input type="date" name="expiration_date" required>
                <button type="submit" class="btn-save">SAVE VACCINE</button>
                <button type="button" onclick="toggleModal('addModal', false)" style="width:100%; background:none; border:none; color:gray; cursor:pointer; margin-top:10px;">Cancel</button>
            </form>
        </div>
    </div>

    <script>
        function toggleModal(modalId, show) {
            const modal = document.getElementById(modalId);
            modal.style.display = show ? 'flex' : 'none';
            
            // Focus on the input field automatically when opened
            if(show && modalId === 'restockModal') {
                setTimeout(() => {
                    document.getElementById('added_qty').focus();
                }, 100);
            }
        }

        function openRestockModal(id, name) {
            document.getElementById('restock_id').value = id;
            document.getElementById('restock_name').value = name;
            toggleModal('restockModal', true);
        }

        window.onclick = function(event) {
            if (event.target.className === 'modal') {
                event.target.style.display = "none";
            }
        }
    </script>
</body>
</html>