<?php 
include 'dbconn.php';
$id = mysqli_real_escape_string($conn, $_GET['id']);

$query = "SELECT b.*, p.patient_name, p.address FROM billing b 
          JOIN patients p ON b.patient_id = p.id 
          WHERE b.id = '$id'";
$res = mysqli_query($conn, $query);
$bill = mysqli_fetch_assoc($res);

if (!$bill) { die("Transaction not found."); }
$or_no = "OR-" . str_pad($bill['id'], 6, "0", STR_PAD_LEFT);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt_<?php echo $or_no; ?></title>
    <style>
        body { 
            font-family: 'Courier New', Courier, monospace; 
            background: #f1f1f1; 
            display: flex; 
            justify-content: center; 
            padding: 20px;
        }
        .receipt-container { 
            width: 320px; /* Inadjust ko ng konti para mas fit */
            background: white; 
            padding: 25px; 
            border: 1px solid #eee;
        }
        .text-center { text-align: center; }
        .divider { border-top: 1px dashed #000; margin: 10px 0; }
        .bold { font-weight: bold; }
        .info-row { display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 5px; }
        
        /* FIXED BARCODE STYLE */
        .barcode-area { 
            text-align: center; 
            margin-top: 15px;
            overflow: hidden; /* Para hindi lumampas ang guhit */
        }
        .barcode-lines { 
            letter-spacing: 2px; /* Binawasan ko para hindi humaba */
            font-size: 14px;
            font-weight: normal;
        }

        @media print {
            body { background: white; padding: 0; }
            .receipt-container { width: 100%; border: none; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

<div class="receipt-container">
    <div class="text-center">
        <h2 style="margin: 0; font-size: 18px;">ABC STO. TOMAS</h2>
        <p style="margin: 0; font-size: 11px;">Animal Bite Center</p>
        <p style="margin: 0; font-size: 10px;">Sto. Tomas City, Batangas | (043) 123-4567</p>
    </div>

    <div class="divider"></div>
    <div class="text-center bold" style="font-size: 13px;">OFFICIAL RECEIPT</div>

    <div class="info-row" style="margin-top:10px;"><span>OR No:</span> <span class="bold"><?php echo $or_no; ?></span></div>
    <div class="info-row"><span>Date:</span> <span><?php echo date('M d, Y h:i A', strtotime($bill['created_at'])); ?></span></div>
    
    <div class="divider"></div>
    <div class="info-row"><span class="bold">PATIENT:</span></div>
    <div style="font-size: 13px; margin-bottom: 5px;"><?php echo strtoupper($bill['patient_name']); ?></div>
    
    <div class="divider"></div>
    <table width="100%" style="font-size: 12px;">
        <tr style="border-bottom: 1px solid #000;">
            <th align="left">Description</th>
            <th align="right">Amount</th>
        </tr>
        <tr>
            <td style="padding: 10px 0;"><?php echo $bill['service_description']; ?></td>
            <td align="right">P <?php echo number_format($bill['amount'], 2); ?></td>
        </tr>
    </table>

    <div class="divider"></div>
    <div class="info-row" style="font-size: 15px;">
        <span class="bold">TOTAL DUE:</span>
        <span class="bold">P <?php echo number_format($bill['amount'], 2); ?></span>
    </div>
    <div class="divider"></div>

    <div class="text-center" style="font-size: 10px; margin-top: 10px;">
        <p>THIS SERVES AS YOUR OFFICIAL RECEIPT</p>
        <p class="bold">THANK YOU AND KEEP SAFE!</p>
        
        <div class="barcode-area">
            <div class="barcode-lines">||||||||||||||||||||||||||</div>
            <div style="font-size: 9px;"><?php echo $or_no; ?></div>
        </div>
    </div>

    <div class="no-print" style="margin-top: 20px; display: flex; gap: 5px;">
        <button onclick="window.print()" style="flex: 1; padding: 10px; background: #dc143c; color: white; border: none; cursor: pointer; font-weight: bold; border-radius: 5px;">PRINT</button>
        <button onclick="window.close()" style="flex: 1; padding: 10px; background: #ddd; border: none; cursor: pointer; border-radius: 5px;">CLOSE</button>
    </div>
</div>

</body>
</html>